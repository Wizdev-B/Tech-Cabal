<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class CategoryController extends Controller
{

    public function category($id) {
        $old_post = Post::with('category')->take(2)->where('category_id', $id)->get();
        $find = Post::with('category')->latest()->where('category_id', $id)->get();
        $show_cat = Category::find($id);
        $second = Post::where('id', '!=', $old_post[0]->id)->first();
        return view('category-related.category', compact('find', 'old_post', 'second', 'show_cat'));
    }

    // public function find_category($id) {
    //     return view('find-category');
    // }

    public function add_cat(Request $req) {
       Category::create([
        'name' => $req ->name
       ]);
    }

     
}
