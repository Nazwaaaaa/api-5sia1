<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// default endpoint API: http://api-5sia1.test/api

// Product controller: Menampung semua logika dan perintah yang diarahkan dari endpoint url di sini (api.php)
use App\Http\Controllers\ProductController;

/**
 * API Resource untuk tabel produk
 */   
// 1. Ambil semua data produk beserta pemiliknya (user)
// action url = [NamaController::class, 'method(gk hrs index)']
Route::get('/products/semuanya', [ProductController::class, 'index']);
// 2. Cari produk tersedia berdasarkan nama
Route::get('/products/cari', [ProductController::class, 'search']);
// TUGAS CRUD NAZWA FATIKA LUBIS
// 3. CREATE (buat atau tambah produk baru)
Route::post('/products/buat', [ProductController::class, 'store']);  
// 4. READ (ambil produk berdasarkan id)
Route::get('/products/item/{id}', [ProductController::class, 'show']);
// 5. UPDATE (update produk berdasarkan id)
Route::put('/products/update/{id}', [ProductController::class, 'update']);
// 6. DELETE (hapus produk berdasarkan id)
Route::delete('/products/hapus/{id}', [ProductController::class, 'destroy']);

// route ambil semua data user, method:GET
Route::get('/users', function () {
    // Panggil semua data user dan simpan dalam variabel $users
    // Method with() digunakan untuk mengikutsertakan relasi
    //  Relasi yang disebutkan sesuai dengan nama method pada model
    $users = User::query()->with('products')->get();
    // Convert ke dalam format json
    $json_users = json_encode($users);
    // Berikan data(response) json ke aplikasi yang meminta(request)
    return response()->json($users);
});

// route cari user berdasarkan id, method: GET
Route::get('/users/find', function (Request $request) {
    // Cari user
    // $user = User::find($request->id);
    $user = User::query()
        ->where('id',$request->id)
        ->with('products')
        ->get();
        // dd($user); //dump and die
        return response()->json($user);
});

// route cari user berdasarkan kemiripan nama atau email
Route::get('/users/search', function (Request $request) {
    $users = User::where('name', 'like', '%'.$request->nama.'%')
        ->orWhere('email', 'like', '%'.$request->nama.'%')
        ->get();
    return response()->json($users);
});

// route registrasi user
Route::post('/register', function (Request $r) {
    
    try {
        // 
        $validated = $r->validate([
            // params => rules
            'nama' => 'required|max:255',
            'surel' => 'required|email|unique:users,email',
            'telp' => 'required|unique:users,phone',
            'sandi' => 'required|min:6'
        ]);

        // tambah data user baru
        $new_user = User::create([
            // field => params
            'name' => $r->nama,
            'email' => $r->surel,
            'phone' => $r->telp,
            'password' => Hash::make($r->sandi),
        ]);

        // return data user
        return response()->json($new_user);
    } catch (ValidationException $e) {
        return response()->json([
            'errors' => $e->validator->errors()
        ], );
    }
});

    // Ubah data user
    // Parameter nama, surel, telepon, sandi
    // Method PUT atau PATCH
    // Data user yang akan diubah dicari berdasarkan id yang dikirim pada contoh ini, id akan langsung diasosiasikan ke model user
    Route::put('/user/edit/{user}', function (Request $r, User $user) {
        // validasi ubah data
        try{
            $validated = $r->validate([
            'nama' => 'max:255',
            'surel' => 'email|unique:users,email,'.$user->id,
            'telp' => 'unique:users,phone,'.$user->id,
            'sandi' => 'min:6'
        ]);

        // Salin data yang diterima ke variabel baru
        $data = $r->all();
        // jika ada data password pada array $data
        if(array_key_exists('sandi', $data)) {
            // replace isi sandi dengan hasil hash sandi
            $data['sandi'] = Hash::make($data['sandi']);
        }
        // CARA SEDERHANA

        // CARA KOMPLEKS
        // Ubah data user
        $user->update([
            'name' => $data['nama'] ?? $user->name,
            'email' => $data['surel'] ?? $user->email,
            'phone' => $data['telp'] ?? $user->phone,
            'password' => $data['sandi'] ?? $user->password,
        ]);
        // Kembalikan data user yang sudah diubah beserta pesan sukses
        return response()->json([
            'pesan' => 'Sukses diubah!', 'user' => $user
        ]);

        } catch (ValidationException $e) {
            return $e->validator->errors();
        }
    });

        // Hapus data user 
        // Method DELETE
        // Request dilakukan dengan menyertakan id user yang akan di hapus
        Route::delete('/user/delete', function (Request $r)
        {
            // Temukan user berdasarkan id yang dikirim
            $user = User::find($r->id);
            // Respon jika user tidak ditemukan
            if (! $user)
                return response() -> json([
                    'pesan' => 'Gagal! User tidak ditemukan.'
                ]);

                // Hapus data user jika ada
                $user->delete();
                return response( )-> json([
                    'pesan' => 'Sukses! User berhasil dihapus.'
                ]);
        });