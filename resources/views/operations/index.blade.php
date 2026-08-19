@extends('template.mytemp')

@section('content')
<a href="{{ route('blogs.create') }}"> Add Post </a>
<h2>Blog Management Directory</h2>

<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr style="background-color: #f2f2f2; text-align: left;">
            <th>Title</th>
            <th>Excerpt</th>
            <th>Content</th>
            <th colspan="2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $blog)
        <tr>
            <td>
                <a href="{{ route('blogs.show', $blog->id) }}">{{ $blog->title }}</a>
            </td>
            <td>{{ $blog->excerpt }}</td>
            <td>{{ $blog->content }}</td>
            <td>
                <a href="{{ route('blogs.edit', $blog->id) }}">Edit</a>
            </td>
            <td>
                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center;">No blogs found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
