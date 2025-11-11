<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    /**
     * List posts for a given category slug.
     */
    public function index($category)
    {
        // Ambil posts berdasarkan category_slug dari database
        $posts = DB::table('posts')->where('category_slug', $category)->orderBy('date', 'desc')->get();

        return view('Posts.posts', compact('posts', 'category'));
    }

    /**
     * Show a single post by slug
     */
    public function show($slug)
    {
        // Ambil post berdasarkan slug dari database
        $post = DB::table('posts')->where('slug', $slug)->first();

        if (!$post) {
            abort(404);
        }

        return view('Posts.show', compact('post'));
    }
}
