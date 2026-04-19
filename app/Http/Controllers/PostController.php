<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Http\Requests\StorePostRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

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

        if ($request->hasFile('image')) {
            $image= $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $image ?? null,
            'user_id' => Auth::id(),
        ]);
        return redirect('/posts');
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
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $post = Post::findOrFail($id);
        $data = $request->only(['title', 'content']);

        if ($request->hasFile('image')) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);
        return redirect('/posts');
    }

    public function destroy($id) {
        $post = Post::findOrFail($id);

        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }      

        $post->delete();
        return redirect('/posts');
    }

    public function restore($id) {
        Post::withTrashed()->findOrFail($id)->restore();
        return back();
    }

    public function storeComment(Request $request, $postId) {
        $request->validate(['content' => 'required|min:1']);
        $post = Post::findOrFail($postId);
        $post->comments()->create(['content' => $request->content]);
        return back();
    }

    public function destroyComment($id) {
        Comment::findOrFail($id)->delete();
        return back();
    }
}