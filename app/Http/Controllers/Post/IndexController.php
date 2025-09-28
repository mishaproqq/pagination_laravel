<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class IndexController extends Controller
{

    public function __invoke(Request $request)
    {
       $posts = Post::paginate(10);

       if($request->ajax()){
           return view('post.blocks.list', compact('posts'))->render();
       }

       return view('post.index', compact('posts'));

    }
}
