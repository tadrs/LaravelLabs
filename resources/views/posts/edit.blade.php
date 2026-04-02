    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<form action="/posts/{{ $post['id'] }}" method="POST" class="mx-auto max-w-md space-y-4 rounded-lg border border-gray-300 bg-gray-100 p-6">
    @csrf
    @method('PUT')
  <div>
    <label class="block text-sm font-medium text-gray-900" for="email">Title</label>

    <input class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:outline-none" value="{{ $post['title'] }}" id="Title" type="text" placeholder="post title">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-900" for="content">Content</label>

    <textarea class="mt-1 w-full resize-none rounded-lg border-gray-300 focus:border-indigo-500 focus:outline-none" value="{{ $post['content'] }}" id="content" rows="4" placeholder="Post content"></textarea>
  </div>

  <button class="block w-full rounded-lg border border-indigo-600 bg-indigo-600 px-12 py-3 text-sm font-medium text-white transition-colors hover:bg-transparent hover:text-indigo-600" type="submit">
    Update Post
  </button>
</form>