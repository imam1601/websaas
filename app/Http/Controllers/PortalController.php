<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index()
    {
        // Agregasi berita global dari semua OPD
        $posts = Post::withoutGlobalScope(\App\Models\TenantScope::class)
                    ->where('is_global', true)
                    ->with('opd')
                    ->latest()
                    ->paginate(10);

        return view('portal.index', compact('posts'));
    }
}
