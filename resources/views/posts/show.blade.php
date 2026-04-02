<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<div>
    <h1>{{ $post['title'] }}</h1>
    <p>{{ $post['content'] }}</p>

    <a href="/posts/{{ $post['id'] }}/edit"  class="bg-yellow-500 text-white px-3 py-1 rounded">
      Edit
    </a>
    
    <form action="/posts/{{ $post['id'] }}" method="POST" class="mt-4">
        @csrf
        @method('DELETE')

        <button class="bg-red-600 text-white px-3 py-1 rounded">
            Delete
        </button>
    </form>
</div>