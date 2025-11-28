<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Edit Post</h1>
     <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="title"> Title </label>
        <input type="text" id="title" name="title" value="{{ old('title', "$post->title") }}">
        <label for="body"> Body </label>
        <textarea name="body" id="body">{{ old('body', $post->body) }}</textarea>
        <input type="submit" value="Save">
    </form>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    @endif
</body>
</html>