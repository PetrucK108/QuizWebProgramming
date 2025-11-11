<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data dari tabel posts
        $posts = DB::table('posts')->orderBy('date', 'desc')->get();

        return view('home', compact('posts'));
    }
}
