<!DOCTYPE html>
<html>
<head>
    <title>New Comment Notification</title>
</head>
<body>
    <h2>New Comment on: {{ $blogPost->title }}</h2>
    
    <p><strong>Author:</strong> {{ $comment->author_name }}</p>
    <p><strong>Email:</strong> {{ $comment->author_email }}</p>
    @if($comment->author_website)
        <p><strong>Website:</strong> {{ $comment->author_website }}</p>
    @endif
    
    <p><strong>Comment:</strong></p>
    <p>{{ $comment->content }}</p>
    
    <p><a href="{{ $adminUrl }}">Click here to moderate this comment</a></p>
    
    <hr>
    <p><em>This comment is currently pending approval.</em></p>
</body>
</html>