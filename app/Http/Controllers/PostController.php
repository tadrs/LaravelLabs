<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Http\Requests\StorePostRequest;

class PostController extends Controller
{
    public function index() {
        $posts = Post::with('user')->paginate(10);
        $deletedPosts = Post::onlyTrashed()->get();
        return view('posts.posts', compact('posts', 'deletedPosts'));
    }

    public function create() {
        $users = User::all();
        return view('posts.create', compact('users'));
    }

    public function store(StorePostRequest $request) {
        Post::create($request->validated()); 
        return redirect('/posts');
    }

    public function restore($id) {
        Post::withTrashed()->findOrFail($id)->restore();
        return back();
    }

    public function show($id) {
        $post = Post::with('comments')->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id){
        $post = Post::findOrFail($id);
        $users = User::all();
        return view('posts.edit', compact('post', 'users'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'title' => 'required|min:3|unique:posts,title,' . $id,
            'content' => 'required|min:10',
        ]);

        $post = Post::find($id);
        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        
        return redirect('/posts');
    }

    public function destroy($id) {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect('/posts');
    }


    public function storeComment(Request $request, $postId) {
        $request->validate([
            'content' => 'required|min:1'
        ]);

        $post = Post::findOrFail($postId);

        $post->comments()->create([
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comment added successfully!');
    }

    public function destroyComment($id) {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted!');
    }
}