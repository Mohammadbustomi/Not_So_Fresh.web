<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Halaman Beranda
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// Halaman Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses Login
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'admin' && $password === '12345') {
        return redirect()->route('produk');
    } else {
        return back()->with('error', 'Username atau Password salah!');
    }
})->name('login.process');

// Halaman Produk Penjualan
Route::get('/produk', function () {
    $produk = [
        ['id' => 1, 'nama' => 'Produk 1', 'harga' => 'Rp 50.000', 'foto' => 'images/Apple hat.jpg', 'deskripsi' => 'Topi Not So Fresh Apple , warna cerah dan lucu.'],
        ['id' => 2, 'nama' => 'Produk 2', 'harga' => 'Rp 55.000', 'foto' => 'images/Apple Keychain.jpg', 'deskripsi' => 'Keychain dengan desain yang lucu dan lebih segar.'],
        ['id' => 3, 'nama' => 'Produk 3', 'harga' => 'Rp 60.000', 'foto' => 'images/Apple pin.jpg', 'deskripsi' => 'Edisi pin apel merah cerah dan segar.'],
        ['id' => 4, 'nama' => 'Produk 4', 'harga' => 'Rp 65.000', 'foto' => 'images/Apple Pocket.jpg', 'deskripsi' => 'Pocket Gaya playful dengan tema "Munch Munch" dan aksen lucu.'],
        ['id' => 5, 'nama' => 'Produk 5', 'harga' => 'Rp 70.000', 'foto' => 'images/Jumistickey.jpg', 'deskripsi' => 'Sticker berbentuk banyak hal dengan style yang segar.'],
        ['id' => 6, 'nama' => 'Produk 6', 'harga' => 'Rp 75.000', 'foto' => 'images/Sunnyglasses.jpg', 'deskripsi' => 'Edisi glossy dengan hijau segar ala desain fruity fresh.'],
        ['id' => 7, 'nama' => 'Produk 7', 'harga' => 'Rp 80.000', 'foto' => 'images/Tamagochi mato.jpg', 'deskripsi' => 'Tamagoci tomat Not So Fresh ” versi eksklusif, cocok buat gantungan tas.'],
    ];
    return view('produk', compact('produk'));
})->name('produk');

// Halaman Detail Pembelian
Route::get('/produk/{id}', function ($id) {
    $produk = [
        1 => ['nama' => 'Produk 1', 'harga' => 'Rp 50.000', 'foto' => 'images/Apple hat.jpg', 'deskripsi' => 'Topi Not So Fresh Apple , warna cerah dan lucu.'],
        2 => ['nama' => 'Produk 2', 'harga' => 'Rp 55.000', 'foto' => 'images/Apple Keychain.jpg', 'deskripsi' => 'Keychain dengan desain yang lucu dan lebih segar.'],
        3 => ['nama' => 'Produk 3', 'harga' => 'Rp 60.000', 'foto' => 'images/Apple pin.jpg', 'deskripsi' => 'Edisi pin apel merah cerah dan segar.'],
        4 => ['nama' => 'Produk 4', 'harga' => 'Rp 65.000', 'foto' => 'images/Apple Pocket.jpg', 'deskripsi' => 'Pocket Gaya playful dengan tema "Munch Munch" dan aksen lucu.'],
        5 => ['nama' => 'Produk 5', 'harga' => 'Rp 70.000', 'foto' => 'images/Jumistickey.jpg', 'deskripsi' => 'Sticker berbentuk banyak hal dengan style yang segar.'],
        6 => ['nama' => 'Produk 6', 'harga' => 'Rp 75.000', 'foto' => 'images/Sunnyglasses.jpg', 'deskripsi' => 'Edisi glossy dengan hijau segar ala desain fruity fresh.'],
        7 => ['nama' => 'Produk 7', 'harga' => 'Rp 80.000', 'foto' => 'images/Tamagochi mato.jpg', 'deskripsi' => 'Tamagoci tomat Not So Fresh ” versi eksklusif, cocok buat gantungan tas.'],
    ];

    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }

    $detail = $produk[$id];
    return view('detail', compact('detail'));
})->name('produk.detail');

// Logout
Route::get('/logout', function () {
    return redirect()->route('beranda');
})->name('logout');
