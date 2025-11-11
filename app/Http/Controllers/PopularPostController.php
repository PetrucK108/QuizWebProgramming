<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PopularPostController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->query('page', 1);
        $perPage = 3;
        $allPosts = DB::table('posts')->orderBy('date', 'desc')->get();
        $popularPosts = $allPosts->slice(($page - 1) * $perPage, $perPage);
        $totalPages = ceil($allPosts->count() / $perPage);

        return view('Popular.popular', compact('popularPosts', 'page', 'totalPages'));
    }
}
