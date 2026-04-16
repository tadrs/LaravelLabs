@extends('layouts.app')
@section('title', 'Create Post')
@section('content')

<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded">
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="/posts" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block font-medium">Description</label>
            <textarea name="content" rows="4" class="w-full border p-2 rounded">{{ old('content') }}</textarea>
        </div>

        <div>
            <label class="block font-medium">Post Image</label>
            <input type="file" name="image" class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block font-medium">Post Creator</label>
            <select name="user_id" class="w-full border p-2 rounded">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded">Create Post</button>
    </form>
</div>
@endsection