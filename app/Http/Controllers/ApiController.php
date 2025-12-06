<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    // --- FITUR 1: AUTHENTICATION  ---

    // Register User Baru
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    // Login User
    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::where('email', $request['email'])->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    // Logout
    public function logout()
    {
        Auth::user()->tokens()->delete(); 
        return response()->json(['message' => 'Logout berhasil']);
    }


    // --- FITUR 2: CRUD BUKU [cite: 10] ---

    // 1. GET ALL (Lihat semua buku)
    public function getAllBooks()
    {
        $books = Book::all();
        return response()->json(['data' => $books]);
    }

    // 2. CREATE (Tambah buku)
    public function storeBook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string',
            'harga' => 'required|integer',
            'jumlah' => 'required|integer',
            'tanggal_masuk' => 'required|string',
            'volume' => 'required|integer',
            'penulis' => 'required|string',
            'penerbit' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::create($request->all());

        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    // 3. UPDATE (Edit buku)
    public function updateBook(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        $book->update($request->all());

        return response()->json([
            'message' => 'Buku berhasil diupdate',
            'data' => $book
        ]);
    }

    // 4. DELETE (Hapus buku)
    public function deleteBook($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        $book->delete();

        return response()->json(['message' => 'Buku berhasil dihapus']);
    }
}