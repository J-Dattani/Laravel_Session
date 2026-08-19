<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog Post</title>
</head>
<body>

    <h2>Edit Blog Post</h2>

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}">
        </div>

        <div>
            <label for="slug">Slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $blog->slug) }}">
        </div>

        <div>
            <label for="excerpt">Excerpt</label>
            <input type="text" name="excerpt" id="excerpt" value="{{ old('excerpt', $blog->excerpt) }}">
        </div>

        <div>
            <label for="content">Content</label>
            <textarea name="content" id="content" rows="6">{{ old('content', $blog->content) }}</textarea>
        </div>

        <div>
            <button type="submit">Update Blog</button>
            <a href="{{ route('blogs.index') }}">Cancel</a>
        </div>
    </form>

</body>
</html>
