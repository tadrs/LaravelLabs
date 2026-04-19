<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\UserResource;
use App\Http\Resources\PostResource;

class PostController extends Controller
{
    public function index() {
        //$posts = Post::with('user')->paginate(10);
        $posts = Post::with('user')->paginate(10);
        return PostResource::collection($posts);
    }

    public function show($id) {
        $post = Post::with('comments')->findOrFail($id);
        return new PostResource($post);
    }


    public function store(StorePostRequest $request) {

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $image ?? null,
            'user_id' => $request->user_id
        ]);
        return "done";
    }



    public function update(UpdatePostRequest $request, $id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('image')) {

            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return "updated";
    }


    public function destroy($id) {
        $post = Post::findOrFail($id);

        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }      

        $post->delete();
        return "deleted";
    }


}
