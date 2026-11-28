<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
</head>
<body>

    <p>Congratulations! You are logged in!</p>

    <form action="/logout" method="POST">
        @csrf
        <button name="logout" type="submit">Logout</button>
        <a href = "/membermodule">Member Module</a>
    </form>

    <div style="border: 3px solid black;">
        <h2>Create a New post</h2>
        <form action="/create-post" method="POST">
            @csrf
            <input type="text" name="title" placeholder="post title">
            <textarea name="body" placeholder="body content..."></textarea>
            <button type="submit">Save post</button>
        </form>
    </div>

    <div style="border: 3px solid black;">
        <h2>All posts</h2>
        @foreach ($posts as $post)
            <div style="background-color: gray; padding: 10px; margin: 10px;">
                <h3>{{ $post['title'] }}</h3>
                <p>{{ $post['body'] }}</p>
                <p><a href="/edit-post/{{ $post->id }}">Edit</a></p>
                <form action="/delete-post/{{ $post->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </div>
        @endforeach
    </div>

</body>
</html>