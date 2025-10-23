<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\User;
use App\Models\Category;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('user','category')->get();
        return view('admin.payment.index', compact('payments'));
    }

    public function create()
    {
        $wargas = User::where('role','warga')->get();
        $categories = Category::all();
        return view('admin.payment.create', compact('wargas','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'=>'required|exists:users,id',
            'category_id'=>'required|exists:categories,id',
            'amount_paid'=>'required|integer|min:0',
            'month'=>'required|date_format:Y-m',
        ]);

        $category = Category::find($request->category_id);
        $status = $request->amount_paid >= $category->amount ? 'lunas' : ($request->amount_paid > 0 ? 'partial' : 'belum');

        Payment::create([
            'user_id'=>$request->user_id,
            'category_id'=>$category->id,
            'amount_due'=>$category->amount,
            'amount_paid'=>$request->amount_paid,
            'status'=>$status,
            'payment_date'=>$request->payment_date ?? now(),
            'month'=>$request->month,
            'note'=>$request->note,
        ]);

        return redirect()->route('payment.index')->with('success','Pembayaran berhasil ditambahkan.');
    }

    public function edit(Payment $payment)
    {
        $wargas = User::where('role','warga')->get();
        $categories = Category::all();
        return view('admin.payment.edit', compact('payment','wargas','categories'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'amount_paid'=>'required|integer|min:0',
        ]);

        $payment->amount_paid = $request->amount_paid;
        $payment->status = $payment->amount_paid >= $payment->amount_due ? 'lunas' : ($payment->amount_paid > 0 ? 'partial' : 'belum');
        $payment->payment_date = $request->payment_date ?? $payment->payment_date;
        $payment->note = $request->note;
        $payment->save();

        return redirect()->route('payment.index')->with('success','Pembayaran berhasil diupdate.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payment.index')->with('success','Pembayaran berhasil dihapus.');
    }
    
}
