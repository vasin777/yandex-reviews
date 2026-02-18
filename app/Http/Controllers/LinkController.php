<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class LinkController extends Controller
{

    public function index()
    {
        $link = Link::first();

        return response()->json([
            'link' => $link ? $link->link : null
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'link' => 'nullable|url'
        ]);

        $link = Link::first();

        if ($link) {
            $link->update(['link' => $request->link]);
        } else {
            $link = Link::create(['link' => $request->link]);
        }

        return response()->json([
            'message' => 'Ссылка сохранена',
            'link' => $link->link
        ]);
    }
}