<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 800px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">{{ $post->title }}</h3>
        </div>
        <div class="card-body">
            <p class="lead">{!! nl2br(e($post->body)) !!}</p>

            <div class="text-muted small mt-4">
                Created {{ $post->created_at->diffForHumans() }} • 
                Last updated {{ $post->updated_at->diffForHumans() }}
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">← Back to All Posts</a>
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-secondary float-end">Edit Post</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>