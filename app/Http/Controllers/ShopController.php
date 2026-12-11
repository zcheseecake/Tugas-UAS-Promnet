<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function katalog(Request $request)
    {
        $search = $request->input('search');

        $books = Book::where('stok', '>', 0)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('judul_buku', 'like', "%{$search}%")
                      ->orWhere('penulis', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('visitor.katalog', compact('books', 'search'));
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('visitor.cart', compact('cart'));
    }

    public function addToCart($id)
    {
        $book = Book::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['qty'] < $book->stok) {
                $cart[$id]['qty']++;
            } else {
                return redirect('/cart')->with('error', 'Jumlah di keranjang sudah mencapai batas stok buku!');
            }
        } else {
            $cart[$id] = [
                'judul_buku' => $book->judul_buku,
                'harga'      => $book->harga,
                'gambar'     => $book->gambar,
                'qty'        => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect('/cart')->with('success', 'Buku berhasil ditambahkan ke keranjang!');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Buku berhasil dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja masih kosong!');
        }

        $totalHarga = 0;
        foreach ($cart as $item) {
            $totalHarga += $item['harga'] * $item['qty'];
        }

        DB::transaction(function () use ($cart, $totalHarga) {
            $transaction = Transaction::create([
                'user_id'           => auth()->id(),
                'tanggal_transaksi' => now(),
                'total_harga'       => $totalHarga,
            ]);

            foreach ($cart as $id => $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'book_id'        => $id,
                    'jumlah'    => $item['qty'],
                    'subtotal'  => $item['harga'],
                ]);

                Book::where('id', $id)->decrement('stok', $item['qty']);
            }

            session()->forget('cart');
        });

        return redirect('/katalog')->with('success', 'Checkout berhasil! Pesanan dicatat dan stok buku otomatis berkurang.');
    }
}