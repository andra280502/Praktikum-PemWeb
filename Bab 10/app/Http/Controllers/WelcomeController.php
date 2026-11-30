<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('welcome', compact('categories'));
    }
    public function CreateTransaction(Request $request)
    {
        $this->validate($request, [
            'detail-kategori' => 'required',
            'detail-harga' => 'required',
            'detail-nama' => 'required',
            'detail-nomor' => 'required',
            'detail-alamat' => 'required',
        ]);
        $order = Transaction::create([
            'nama' => $request->input('detail-nama'),
            'nomorhp' => $request->input('detail-nomor'),
            'alamat' => $request->input('detail-alamat'),
            'jenis' => $request->input('detail-kategori'),
            'harga' => $request->input('detail-harga'),
            'status' => 'Belum Bayar',
        ]);
        
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;
    
        $params = array(
            'transaction_details' => array(
                'order_id' => $order->id,
                'gross_amount' => $order->harga,
            ),
            'customer_details' => array(
                'first_name' => $order->nama,
                'phone' => $order->nomorhp,
            ),
            'item_details' => array(
                array(
                    'id' => $order->id,
                    'price' => $order->harga,
                    'quantity' => 1,
                    'name' => $order->jenis
                )
            ),
        );

        $snapToken = \Midtrans\Snap::getSnapToken($params);
    
        // Panggil metode index untuk mendapatkan data kategori
        $categories = Category::all();
        return view('transaction.transaction_process', compact('snapToken', 'order', 'categories'));

    }
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
        
        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'settlement') {
                Transaction::find($request->order_id)->update(['status' => 'success']);
            } elseif ($request->transaction_status == 'cancel') {
                Transaction::find($request->order_id)->update(['status' => 'cancelled']);
            } elseif ($request->transaction_status == 'pending') {
                Transaction::find($request->order_id)->update(['status' => 'pending']);
            } else {
                Transaction::find($request->order_id)->update(['status' => 'failed']);
            }
        }
    } 
}
