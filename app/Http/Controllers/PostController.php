<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    \
   
    public function index() {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create() {
        return view('posts.create');
    }

    public function store(){ 
        
    return redirect('/posts');
    }

    public function show($id) {
        $post = $this->posts[$id - 1];
        return view('posts.show', compact('post'));
    }


    public function edit($id){
        $post = $this->posts[$id - 1];
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id) {
        echo "updated";
        return redirect('/posts');
    }

    public function destroy($id) {
        echo "deleted ";
        return redirect('/posts');
    }
}

