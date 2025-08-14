<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Menampilkan daftar post terbatas di halaman utama.
     */
    public function index()
    {
        $posts = Post::latest()->take(6)->get();
        return view('posts.index', ['posts' => $posts]);
    }

    /**
     * Menampilkan halaman daftar semua berita (grid layout).
     * INI FUNGSI YANG HILANG.
     */
    public function list()
    {
        $posts = Post::latest()->paginate(12); // Menggunakan paginate untuk banyak berita
        return view('posts.list', ['posts' => $posts]);
    }

    /**
     * Menampilkan satu post berdasarkan slug.
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('posts.show', ['post' => $post]);
    }
}