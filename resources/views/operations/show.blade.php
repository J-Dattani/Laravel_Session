@extends('template.mytemp')

@section('content')
<a href="{{ route('blogs.index') }}"> Back to Directory </a>

<h2>Blog Details</h2>

<div style="border: 1px solid #ccc; padding: 20px; margin-top: 15px;">
    <h1>{{ $blog->title }}</h1>
    <p><strong>Excerpt:</strong> {{ $blog->excerpt }}</p>
    <hr>
    <div>
        <strong>Content:</strong>
        <p>{{ $blog->content }}</p>
    </div>
</div>

<div style="margin-top: 15px; display: flex; gap: 10px;">
    <a href="{{ route('blogs.edit', $blog->id) }}">Edit Post</a>

    <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog?');">
        @csrf
        @method('DELETE')
        <button type="submit">Delete Post</button>
    </form>
</div>
@endsection
