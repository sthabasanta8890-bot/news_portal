<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class Pagecontroller extends Controller
{
    public function home()
    {
        $technology_news = Article::where('status',true)->latest()->limit(3)->get();
        $category_news = Category::all();

        View::share([
            "category_news"=>$category_news
        ]);
        // above code is the best way to do
        return view("Frontend.home", compact('technology_news', 'category_news'));
    }
}
