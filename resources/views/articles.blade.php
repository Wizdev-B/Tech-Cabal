<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles</title>
</head>
<body>
    @foreach ($posts as $post)
        <div>
        <h2>{{$posts->title}}</h2>
        <h3>{{$posts->content}}</h3>
        <p>{{$posts->created_at}}</p>
    </div>
    @endforeach
    
</body>
</html>