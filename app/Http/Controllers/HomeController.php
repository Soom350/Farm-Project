<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'products' => Product::query()->active()->orderBy('id')->get(),
            'posts' => BlogPost::query()->published()->limit(3)->get(),
        ]);
    }
}
