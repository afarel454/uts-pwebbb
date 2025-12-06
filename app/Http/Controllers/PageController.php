<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // Data produk untuk halaman pengelolaan
    private $products = [
        [
            'id' => 1,
            'nama' => 'Laptop Dell XPS 13',
            'harga' => 'Rp 15.000.000',
            'stok' => 5,
            'kategori' => 'Elektronik'
        ],
        [
            'id' => 2,
            'nama' => 'Mouse Logitech MX Master',
            'harga' => 'Rp 900.000',
            'stok' => 12,
            'kategori' => 'Aksesori'
        ],
        [
            'id' => 3,
            'nama' => 'Keyboard Mechanical RGB',
            'harga' => 'Rp 1.200.000',
            'stok' => 8,
            'kategori' => 'Aksesori'
        ],
        [
            'id' => 4,
            'nama' => 'Monitor LG 27 Inch 4K',
            'harga' => 'Rp 4.500.000',
            'stok' => 3,
            'kategori' => 'Elektronik'
        ],
        [
            'id' => 5,
            'nama' => 'Webcam Logitech C920',
            'harga' => 'Rp 750.000',
            'stok' => 15,
            'kategori' => 'Aksesori'
        ]
    ];

    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        return view('login');
    }

    /**
     * Process form login dan redirect ke dashboard
     */
    public function processLogin()
    {
        $username = request()->input('username');
        $password = request()->input('password');
        
        // Simple validation - just check if username is not empty
        if (empty($username)) {
            return back()->withErrors(['username' => 'Username harus diisi!'])->withInput();
        }

        // Redirect ke dashboard dengan query parameter username
        return redirect()->route('dashboard', ['username' => $username]);
    }

    /**
     * Tampilkan halaman dashboard
     */
    public function dashboard()
    {
        $username = request('username', 'Guest');
        
        return view('dashboard', [
            'username' => $username,
            'totalProducts' => count($this->products),
            'totalStok' => array_sum(array_column($this->products, 'stok'))
        ]);
    }

    /**
     * Tampilkan halaman pengelolaan dengan list produk
     */
    public function pengelolaan()
    {
        $username = request('username', 'Guest');
        
        return view('pengelolaan', [
            'username' => $username,
            'products' => $this->products
        ]);
    }

    /**
     * Tampilkan halaman profile
     */
    public function profile()
    {
        $username = request('username', 'Guest');
        
        return view('profile', [
            'username' => $username,
            'email' => strtolower($username) . '@example.com',
            'joinDate' => '06 Desember 2025',
            'role' => 'Administrator'
        ]);
    }
}
