<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Post</h1>
    <form action="/edit-post/{{$post->id}}" method="POST">
        @csrf
        @method('PUT')
        <input name="title" type="text" value="{{$post->title}}">
        <textarea name="body">{{$post->body}}</textarea>
        <button>Save Changes</button>
    </form>
</body>
</html>