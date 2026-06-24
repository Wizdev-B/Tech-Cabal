<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Side;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;


class PagesController extends Controller
{




     public function cat() 
    {
        return view('category-related.add_category');
    }

    public function home()
    {
        $posts = Post::latest()->with('category')->take(6)->get();
        $posts_limit = Post::latest()->take(1)->get();
        $side_posts = Post::latest()->take(3)->get();

    //     $find_post = Post::with('category')
    // ->whereHas('category', function ($query) {
    //     $query->whereNotIn('name', ['News', 'Updates', 'Tech', 'Features']);
    // })
    // ->latest()
    // ->limit(1)
    // ->get();

        $find_post = Post::whereNotIn('category_id', [2,3,4,5])->take(1)->get();
        $find_side_post = Post::whereNotIn('category_id', [2,3,4,5])->take(3)->get();

        $find_post2 = Post::whereNotIn('category_id', [1,3,4,5])->take(1)->get();
        $find_side_post2 = Post::whereNotIn('category_id', [1,3,4,5])->take(3)->get();

        $find_post3 = Post::whereNotIn('category_id', [1,2,4,5])->take(1)->get();
        $find_side_post3 = Post::whereNotIn('category_id', [1,2,4,5])->take(3)->get();

        $find_post4 = Post::whereNotIn('category_id', [1,2,3,5])->take(1)->get();
        $find_side_post4 = Post::whereNotIn('category_id', [1,2,3,5])->take(3)->get();

        $find_post5 = Post::whereNotIn('category_id', [1,2,3,4])->take(1)->get();
        $find_side_post5 = Post::whereNotIn('category_id', [1,2,3,4])->take(3)->get();

        $category = Category::find(1);
        $category2 = Category::find(2);
        $category3 = Category::find(3);
        $category4 = Category::find(4);
        $category5 = Category::find(5);
        $category6 = Category::find(6);

        
        return view('homepage', compact('posts', 'side_posts', 'posts_limit', 'category', 'find_post', 'find_side_post', 'find_post2',    'find_side_post2', 'find_post3', 'find_side_post3', 'find_post4', 'find_side_post4', 'find_post5', 'find_side_post5', 'category2', 'category3', 'category4', 'category5', 'category6'));
    }

    public function post()
    {
        $categories = Category::all();
        return view('post', compact('categories'));
    }
    public function show_posts()
    {
        $categories = Category::all();
        return view('posts', compact('categories'));
    }

    public function show_side_posts()
    {
        return view('side-post');
    }

    public function show_blogs($id)
    {
         $find_posts = Post::whereNotIn('category_id', [1,2,4,5])->take(1)->inRandomOrder()->get();
         $show = Post::with('category')->take(6)->inRandomOrder()->get();
        $post = Post::find($id);
        $side_post = Post::latest()->with('category')->limit(3)->get();
        return view('blog-related.blogs', compact('post', 'side_post', 'find_posts', 'show'));
    }

    public function show_edit($id) {
        $blog = Post::find($id);
        $categories = Category::all();
        return view('edit', compact('blog', 'categories'));
    }

    function deleteBlog($id) {
    Post::destroy($id);
    return redirect('/admin');
}

public function show_articles() {
    $posts = Post::all();
    return view('articles', compact('posts'));
}


  
}
