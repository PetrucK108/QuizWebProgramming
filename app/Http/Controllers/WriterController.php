<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WriterController extends Controller
{
    public function index()
    {
        // Ambil daftar penulis unik dari tabel posts
        $authors = DB::table('posts')->select('author')->distinct()->get();
        $writers = [];
        foreach ($authors as $a) {
            $writers[] = [
                'name' => $a->author,
                'bio' => 'Penulis di EduFun — menyediakan materi berkualitas untuk mahasiswa.'
            ];
        }

        return view('Writers.index', ['writers' => $writers]);
    }

    public function show($id)
    {
        // Ambil semua post dari penulis tertentu
        $posts = DB::table('posts')->where('author', $id)->orderBy('date', 'desc')->get();

        if ($posts->isEmpty()) {
            abort(404);
        }

        return view('Writers.show', ['author' => $id, 'posts' => $posts]);
    }
}
