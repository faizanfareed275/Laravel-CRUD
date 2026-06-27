<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{

    public function index(){
        $posts = Post::all();
        return view('posts.index', [
            'posts' => $posts
         ]);
    }



    public function create(){

    return view('posts/create');
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);
        
        
         $title = $request->input('title');
        $description = $request->input('description');

        Post::create([
            'title' => $title,
            'description' => $description
        ]);
        
        
    }
}
