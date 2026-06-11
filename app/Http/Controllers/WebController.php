<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    /**
     * Home page - Platform selector and trending
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Drama detail page
     */
    public function detail(string $platform, string $id)
    {
        return view('detail', [
            'platform' => $platform,
            'dramaId' => $id
        ]);
    }

    /**
     * Watch/Player page
     */
    public function watch(string $platform, string $id)
    {
        return view('watch', [
            'platform' => $platform,
            'dramaId' => $id,
            'episode' => request()->get('ep', 1)
        ]);
    }

    /**
     * Search page
     */
    public function search()
    {
        return view('search', [
            'query' => request()->get('q', '')
        ]);
    }
}
