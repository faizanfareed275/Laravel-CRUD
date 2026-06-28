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

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
        
        
    }

    public function edit($id){
      $post  =  Post::findOrFail($id);
    
      return view('posts.edit',['post'=>$post]);

    }

    public function update(Request $request, $id){
        $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        $post = Post::findOrFail($id);
        $post->title = $request->input('title');
        $post->description = $request->input('description');
        $post->save();

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }
}
