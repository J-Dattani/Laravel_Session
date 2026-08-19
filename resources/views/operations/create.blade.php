<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Blog</title>
</head>
<body>

    <form action="{{ route('blogs.store') }}" method="POST">
        @csrf

        <!-- Title Field -->
        <div>
            <label Sartorial for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}">
            @error('title')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Slug Field -->
        <div>
            <label for="slug">Slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug') }}">
            @error('slug')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Excerpt Field -->
        <div>
            <label for="excerpt">Excerpt</label>
            <input type="text" name="excerpt" id="excerpt" value="{{ old('excerpt') }}">
            @error('excerpt')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Content Field -->
        <div>
            <label for="content">Content</label>
            <textarea name="content" id="content">{{ old('content') }}</textarea>
            @error('content')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit">Submit Blog</button>
        </div>
    </form>

</body>
</html>
