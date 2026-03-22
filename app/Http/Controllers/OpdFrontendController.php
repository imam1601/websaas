<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Page;
use App\Models\Menu;
use Illuminate\Http\Request;

class OpdFrontendController extends Controller
{
    public function index()
    {
        $opd = config('app.current_opd');
        
        // Berita lokal OPD + Berita Global
        $posts = Post::where('opd_id', $opd->id)
                    ->orWhere('is_global', true)
                    ->latest()
                    ->paginate(9);

        $navbars = Menu::where('opd_id', $opd->id)
                    ->whereNull('parent_id')
                    ->with('children')
                    ->orderBy('urutan')
                    ->get();

        return view('opd.index', compact('posts', 'navbars', 'opd'));
    }

    public function showPost($slug)
    {
        $opd = config('app.current_opd');
        $post = Post::where('slug', $slug)->firstOrFail();
        
        $navbars = Menu::where('opd_id', $opd->id)
                    ->whereNull('parent_id')
                    ->with('children')
                    ->orderBy('urutan')
                    ->get();

        return view('opd.post-show', compact('post', 'navbars', 'opd'));
    }

    public function showPage($slug)
    {
        $opd = config('app.current_opd');
        $page = Page::where('slug', $slug)->firstOrFail();
        
        $navbars = Menu::where('opd_id', $opd->id)
                    ->whereNull('parent_id')
                    ->with('children')
                    ->orderBy('urutan')
                    ->get();

        return view('opd.page-show', compact('page', 'navbars', 'opd'));
    }
}
