<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = Cart::with('product.category')->where('user_id', $request->user()->id)->latest()->get();
        $subtotal = $items->sum(fn ($i) => $i->product ? $i->product->harga * $i->jumlah : 0);
        return response()->json(['items' => $items, 'count' => $items->sum('jumlah'), 'subtotal' => $subtotal]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:produk,id',
            'jumlah' => 'nullable|integer|min:1|max:99',
        ]);
        $product = Product::findOrFail($data['product_id']);
        abort_unless($product->status === 'aktif', 404);
        $qty = $data['jumlah'] ?? 1;
        $item = Cart::firstOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            ['jumlah' => 0]
        );
        if ($item->jumlah + $qty > $product->stok) {
            return response()->json(['message' => 'Stok tidak mencukupi. Sisa: ' . $product->stok], 422);
        }
        $item->increment('jumlah', $qty);
        return response()->json(['message' => 'Masuk keranjang.', 'item' => $item->fresh()->load('product')], 201);
    }

    public function update(Request $request, Cart $cart)
    {
        abort_unless((int) $cart->user_id === (int) $request->user()->id, 403);
        $data = $request->validate(['jumlah' => 'required|integer|min:1|max:99']);
        $product = $cart->product;
        if (! $product || $product->status !== 'aktif') {
            return response()->json(['message' => 'Produk tidak tersedia.'], 422);
        }
        if ($data['jumlah'] > $product->stok) {
            return response()->json(['message' => 'Stok tidak mencukupi. Sisa: ' . $product->stok], 422);
        }
        $cart->update(['jumlah' => $data['jumlah']]);
        return response()->json(['message' => 'Jumlah diubah.', 'item' => $cart->fresh()->load('product')]);
    }

    public function destroy(Request $request, Cart $cart)
    {
        abort_unless((int) $cart->user_id === (int) $request->user()->id, 403);
        $cart->delete();
        return response()->json(['message' => 'Dihapus dari keranjang.']);
    }

    public function clear(Request $request)
    {
        Cart::where('user_id', $request->user()->id)->delete();
        return response()->json(['message' => 'Keranjang dikosongkan.']);
    }

    /** Checkout isi keranjang (semua atau yg dicentang) -> N pesanan. */
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'cart_ids' => 'nullable|array',
            'cart_ids.*' => 'integer',
            'alamat' => 'required|string|min:10',
            'no_hp' => 'required|string|max:20',
            'payment_method' => 'required|in:transfer,cod,ewallet,qris,midtrans',
            'pay_channel' => 'nullable|in:transfer,cod,ewallet,qris,kartu',
            'bank' => 'nullable|in:bca,bni,bri,permata',
            'ewallet' => 'nullable|in:gopay,shopeepay',
            'store' => 'nullable|in:alfamart,indomaret',
            'expedition' => 'required|in:jne,jnt,pos,sicepat,gosend',
            'catatan' => 'nullable|string',
        ]);

        $q = Cart::with('product')->where('user_id', $request->user()->id);
        if (! empty($data['cart_ids'])) $q->whereIn('id', $data['cart_ids']);
        $items = $q->get();
        if ($items->isEmpty()) return response()->json(['message' => 'Tidak ada barang terpilih.'], 422);

        foreach ($items as $item) {
            if (! $item->product || $item->product->status !== 'aktif' || $item->product->stok < $item->jumlah) {
                return response()->json(['message' => 'Stok "' . ($item->product->nama ?? '-') . '" tidak mencukupi.'], 422);
            }
        }

        $shipping = Order::EXPEDITIONS[$data['expedition']]['ongkir'];
        $svc = app(\App\Services\MidtransService::class);

        // Fase 1 (transaksi): kunci tiap produk, cek stok ulang, buat semua
        // pesanan + potong stok + hapus keranjang secara atomik. Kalau satu
        // saja stoknya kurang, SEMUA dibatalkan (tidak ada pesanan setengah).
        try {
            $orders = DB::transaction(function () use ($data, $items, $request, $shipping) {
                $shippingCharged = false; // K2: ongkir penuh hanya di order pertama
                $orders = [];
                foreach ($items as $item) {
                    $locked = Product::where('id', $item->product_id)->lockForUpdate()->firstOrFail();
                    if (! $item->product || $locked->status !== 'aktif' || $locked->stok < $item->jumlah) {
                        throw new \RuntimeException('Stok "' . ($item->product->nama ?? '-') . '" tidak mencukupi.');
                    }
                    $order = Order::create([
                        'user_id' => $request->user()->id,
                        'product_id' => $item->product_id,
                        'jumlah' => $item->jumlah,
                        'total_harga' => $item->product->harga * $item->jumlah,
                        'alamat' => $data['alamat'],
                        'no_hp' => $data['no_hp'],
                        'payment_method' => 'midtrans',
                        'expedition' => $data['expedition'],
                        'shipping_cost' => $shippingCharged ? 0 : $shipping,
                        'batas_bayar' => Order::batasBayarDefault(),
                        'catatan' => ($data['catatan'] ?? '') . (isset($data['pay_channel']) ? ' [via:' . $data['pay_channel'] . (isset($data['bank']) ? ':' . $data['bank'] : '') . (isset($data['ewallet']) ? ':' . $data['ewallet'] : '') . (isset($data['store']) ? ':' . $data['store'] : '') . ']' : ''),
                        'status' => 'pending',
                    ]);
                    $shippingCharged = true; // ongkir sudah dibebankan ke order pertama
                    $locked->decrement('stok', $item->jumlah);
                    $order->details()->create([
                        'product_id' => $item->product_id,
                        'jumlah' => $item->jumlah,
                        'harga_satuan' => $item->product->harga,
                        'subtotal' => $item->product->harga * $item->jumlah,
                    ]);
                    $orders[] = $order;
                }
                Cart::where('user_id', $request->user()->id)->whereIn('id', $items->pluck('id')->all())->delete();
                return $orders;
            });
        } catch (\RuntimeException $e) {
            if (str_starts_with($e->getMessage(), 'Stok "')) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            throw $e;
        }

        // Fase 2: charge Midtrans per pesanan (di luar transaksi — panggilan eksternal).
        $snaps = [];
        $directs = [];
        $midtransError = null;
        $channel = $data['pay_channel'] ?? 'qris';
        foreach ($orders as $order) {
            if ($channel === 'kartu') {
                try {
                    $snap = $svc->snapToken($order->fresh(), \App\Services\MidtransService::enabledFor('kartu'));
                    $snaps[] = ['order_id' => $order->id, 'snap_token' => $snap['token']];
                } catch (\RuntimeException $e) {
                    $midtransError = $e->getMessage();
                }
            } else {
                try {
                    $directs[] = ['order_id' => $order->id, 'pay' => $svc->chargeDirect($order->fresh(), $channel, [
                        'bank' => $data['bank'] ?? null,
                        'ewallet' => $data['ewallet'] ?? null,
                        'store' => $data['store'] ?? null,
                    ])];
                } catch (\RuntimeException $e) {
                    $midtransError = $e->getMessage();
                }
            }
        }

        kirim_notifikasi($request->user()->id, 'Checkout berhasil (' . count($orders) . ' pesanan)',
            'Pesananmu sedang diproses admin. Pantau statusnya di dashboard.',
            'pesanan', 'pesanan', $orders[0]->id ?? null);

        return response()->json([
            'message' => 'Checkout berhasil (' . count($orders) . ' pesanan).',
            'orders' => $orders,
            'snaps' => $snaps,
            'directs' => $directs,
            'midtrans_error' => $midtransError,
            'client_key' => config('services.midtrans.client_key'),
            'is_production' => (bool) config('services.midtrans.is_production'),
        ], 201);
    }
}
