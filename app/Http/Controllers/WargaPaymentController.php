<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\User;

class WargaPaymentController extends Controller
{
    // Histori pembayaran untuk admin (lihat warga tertentu)
    public function history(User $user)
    {
        // Cek role admin langsung di sini
        if(auth()->user()->role !== 'admin'){
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        $payments = Payment::with('category')
            ->where('user_id', $user->id)
            ->orderBy('month','desc')
            ->get();

        return view('warga.payment_history', compact('user','payments'));
    }

    // Histori pembayaran untuk warga sendiri
    public function myHistory()
    {
        $user = auth()->user();

        $payments = Payment::with('category')
            ->where('user_id', $user->id)
            ->orderBy('month','desc')
            ->get();

        return view('warga.payment_history', compact('user','payments'));
    }
}
