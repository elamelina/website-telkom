<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Mengambil semua data user dari database
        $users = User::all();

        // Mengirimkan variabel $users ke file view akun.blade.php
        return view('akun', compact('users'));
    }
}