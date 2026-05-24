<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Gunakan Validator facade, BUKAN $request->validate()
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Jika validasi gagal, kembalikan JSON, BUKAN redirect
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // 2. Cek apakah email dan password cocok
            if (Auth::attempt($request->only('email', 'password'))) {

                // Ambil data user yang berhasil login
                $user = Auth::user();

                // 3. Langsung kembalikan respons JSON sukses
                return response()->json([
                    'success' => true,
                    'message' => 'Login berhasil',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                    'redirect_to' => url('/profile')
                ], 200);
            }

            // 4. Jika Gagal Cocok
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.'
            ], 401);
        } catch (\Exception $e) {
            // Jika sistem eror
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // public function register(Request $request)
    //     {
    //         $request->validate([
    //             'name' => 'required|string|max:255',
    //             'email' => 'required|email|unique:users',
    //             'password' => 'required|min:6|confirmed',
    //         ]);

    //         $user = User::create([
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'password' => Hash::make($request->password),
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'user' => $user
    //         ]);
    //     }

    public function register(Request $request)
    {
        // 1. Validasi Input Data (Menggunakan fasad Validator)
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Mencegah redirect HTML jika pendaftaran tidak sesuai syarat
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data registrasi tidak valid.',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Simpan User Baru ke Database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Otomatis Login setelah berhasil mendaftar
        Auth::login($user);

        // 4. Mengembalikan Respons JSON Murni
        return response()->json([
            'success' => true,
            'message' => 'Register berhasil',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'redirect_to' => url('/profile')
        ], 201);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Catatan: Jika logout dilakukan via API (misal dari Flutter/Frontend),
        // lebih baik mengembalikan JSON juga daripada redirect web.
        return response()->json([
            'success' => true,
            'message' => 'Berhasil logout'
        ], 200);
    }
}
