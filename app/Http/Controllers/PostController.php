<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    private $posts = [
        ['id' => 1, 'title' => 'First Post', 'content' => 'post 1   post 1 post 1 post 1 post 1 post 1 post 1 post 1'],
        ['id' => 2, 'title' => 'Second Post', 'content' => 'post 2   post 2 post 2 post 2 post 2 post 2 post 2 post 2 post 2'],
        ['id' => 3, 'title' => 'Third Post', 'content' => 'post 3  post 3 post 3 post 3 post 3 post 3 post 3 post 3 post 3'],
    ];

   
    public function index() {
        $posts = $this->posts;
        return view('posts.posts', compact('posts'));
    }

    public function create() {
        return view('posts.create');
    }

    public function store(){
        echo "stored";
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

