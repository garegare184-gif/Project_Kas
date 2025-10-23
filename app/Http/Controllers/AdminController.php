<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment;
use App\Models\Category;

class AdminController extends Controller
{
    public function show($id)
{
    $admin = User::where('role', 'admin')->findOrFail($id);
    return view('admin.show', compact('admin'));
}

           public function create() {
    return view('admin.warga.create');
}
    // Dashboard
    public function dashboard() {
        $totalWarga = User::where('role','warga')->count();
        $totalPayment = Payment::count();
        $paid = Payment::where('status','sudah')->count();
        $unpaid = Payment::where('status','belum')->count();

        // Chart data
        $categories = Category::pluck('name');
        $totals = Category::with(['payments' => function($query){
            $query->where('status','sudah');
        }])->get()->map(function($cat){
            return $cat->payments->sum('amount');
        })->toArray();

        $latestPayments = Payment::with('user','category')->latest()->take(5)->get();

        // <-- Baris ini yang mengirim data ke Blade view
        return view('admin.dashboard', compact(
            'totalWarga','totalPayment','paid','unpaid','categories','totals','latestPayments'
        ));
    }

public function store(Request $request) {
    $request->validate([
        'name'=>'required',
        'email'=>'required|email|unique:users,email'
    ]);

    User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>bcrypt('123456'),
        'role'=>'warga'
    ]);

    return redirect()->route('warga.index')->with('success','Warga berhasil ditambahkan');
}
// Daftar warga
public function index() {
    $wargas = User::where('role','warga')->get();
    return view('admin.warga.index', compact('wargas'));
}


}

