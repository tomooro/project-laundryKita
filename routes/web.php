<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ======================
// Landing Page
// ======================
Route::get('/', function () {
    return view('welcome'); // landing page
});

// ======================
// Auth Pages
// ======================
Route::get('/login', function () {
    return view('auth.login'); // halaman login
})->name('login');

Route::get('/register', function () {
    return view('auth.register'); // halaman register
})->name('register');

// ======================
// Proses Login Dummy
// ======================
Route::post('/login', function (Request $request) {
    // Data dummy 3 role
    $users = [
        [
            'email' => 'pemilik@mail.com',
            'password' => '12345',
            'role' => 'pemilik'
        ],
        [
            'email' => 'kasir@mail.com',
            'password' => '12345',
            'role' => 'kasir'
        ],
        [
            'email' => 'user@mail.com',
            'password' => '12345',
            'role' => 'user'
        ],
    ];

    foreach ($users as $user) {
        if ($user['email'] === $request->email && $user['password'] === $request->password) {
            session(['role' => $user['role']]);

            if ($user['role'] === 'pemilik') {
                return redirect('/pemilik');
            } elseif ($user['role'] === 'kasir') {
                return redirect('/kasir');
            } else {
                return redirect('/user');
            }
        }
    }

    return back()->with('error', 'Email atau password salah!');
});

// ======================
// Halaman Role Pemilik
// ======================
Route::prefix('pemilik')->group(function () {
    Route::get('/', function () {
        return view('role.pemilik.pemilik'); // dashboard pemilik
    });

    Route::get('/karyawan', function () {
        return view('role.pemilik.karyawan'); // manajemen karyawan
    });

    Route::get('/layanan', function () {
        return view('role.pemilik.layanan'); // dummy halaman layanan
    });
    
    Route::get('/analitik', function () {
        return view('role.pemilik.analitik'); // dummy halaman analitik
    });
});


// ======================
// Halaman Role Kasir
// ======================

Route::prefix('kasir')->group(function () {
    Route::get('/', function () {
        // Dummy data pesanan untuk dashboard kasir
        $orders = [
            [
                'id' => 'ORD001',
                'customer' => 'Budi',
                'total' => 27500,
                'status' => 'Diproses',
            ],
            [
                'id' => 'ORD002',
                'customer' => 'Siti',
                'total' => 30000,
                'status' => 'Selesai',
            ],
            [
                'id' => 'ORD003',
                'customer' => 'Andi',
                'total' => 45000,
                'status' => 'Siap Diambil',
            ],
        ];

        return view('role.kasir.kasir', compact('orders')); 
    });

    Route::get('/pesanan-baru', function () {
        return view('role.kasir.pesanan-baru');
    });

    Route::get('/pesanan-aktif', function () {
        return view('role.kasir.pesanan-aktif');
    });

    Route::get('/pembayaran', function () {
        return view('role.kasir.pembayaran');
    });
});



// ======================
// Halaman Role User
// ======================
Route::get('/user', function () {
    return view('role.user.user'); // halaman dummy user
});

Route::prefix('user')->group(function () {
    Route::get('/', function () {
        return view('role.user.user'); // dashboard pemilik
    });

    Route::get('/riwayat', function () {
        return view('role.user.riwayat'); // manajemen karyawan
    });

    Route::get('/profile', function () {
        return view('role.user.profile'); // dummy halaman layanan
    });
    
});


