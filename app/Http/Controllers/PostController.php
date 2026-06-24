<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Side;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
  public function add_post(Request $req) {
     $file = $req->file('image');
    $fileName = $file->getClientOriginalName();
     $file->move(public_path('uploads'), $fileName); 
    $url = url('uploads/' . $fileName);

    Post::create([
        'title' => $req->title,
        'content' => $req->content,
        'image' => $url,
        'category_id' => $req->category_id,
        'category_name' => $req->category_name,
        'author' => $req->author,
    ]);

    // Category::create([
    //     'name' => $req ->name
    // ]);
    return redirect('/');
  }

  public function add_side_post(Request $req) {
    $file = $req->file('side_image');
   $fileName = $file->getClientOriginalName();
    $file->move(public_path('uploads'), $fileName); 
   $url = url('uploads/' . $fileName);

   Side::create([
       'side_title' => $req->side_title,
       'side_content' => $req->side_content,
       'side_image' => $url,
       'side_category_id' => $req->side_category_id,
       'side_author' => $req->side_author,
   ]);
   return redirect('/');
    }

    public function save_edit(Request $req, $id) {
    $blog = Post::find($id);
    $blog -> title = $req -> title;
    $blog -> content = $req -> content;
    $blog -> category_id = $req -> category_id;
    $blog -> image = $req -> image_url;
    $blog -> save();

    return redirect('/admin');
    }
}