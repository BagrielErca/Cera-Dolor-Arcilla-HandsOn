@extends('template2.main')

@section('title', $blogRecord->title)

@section('content')
<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <article class="card mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="h2">{{ $blogRecord->title }}</h1>
                    <p class="text-muted">
                        By {{ $blogRecord->author_name ?? $blogRecord->author }}
                        @if ($blogRecord->category_name)
                            &middot; {{ $blogRecord->category_name }}
                        @endif
                        @if ($blogRecord->created)
                            &middot; {{ date('M j, Y', strtotime($blogRecord->created)) }}
                        @endif
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('blogs.edit', $blogRecord->blog_id) }}">Edit</a>
                    <x-delete-confirmation
                        id="delete-blog-{{ $blogRecord->blog_id }}"
                        :action="route('blogs.destroy', $blogRecord->blog_id)"
                        title="Delete Blog"
                        :message="'Blog ('.$blogRecord->title.') will be moved to Trash. Continue?'"
                        trigger-class="btn btn-outline-danger btn-sm"
                    />
                </div>
            </div>
        
            @if ($blogRecord->description)
                <p class="lead">{{ $blogRecord->description }}</p>
            @endif

            @if ($selectedTags !== [])
                <div class="mb-3">
                    @foreach ($selectedTags as $tag)
                        <span class="badge text-bg-primary me-1">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            <div class="blog-body">{!! $blogRecord->formatted_body !!}</div>

            <div class="mt-4">
                <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Back to blogs</a>
            </div>
        </div>
    </article>

    <section aria-labelledby="comments-heading">
        <h2 id="comments-heading" class="h4">Comments ({{ $comments->count() }})</h2>

        @forelse ($comments as $comment)
            <div class="card mb-2">
                <div class="card-body">
                    <strong>{{ $comment->com_author }}</strong>
                    @if ($comment->created_at)
                        <div class="small text-muted">Posted {{ $comment->time_ago }}</div>
                    @endif
                    
                    <p class="mb-0 mt-2" style="white-space: pre-wrap">{{ $comment->body }}</p>
                    <div class="mt-2 text-end">
                        <x-delete-confirmation
                            id="delete-comment-{{ $comment->comment_id }}"
                            :action="route('blogs.comments.destroy', [$blogRecord->blog_id, $comment->comment_id])"
                            title="Delete Comment"
                            :message="'Comment by ('.$comment->com_author.') will be moved to Trash. Continue?'"
                        />
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No comments yet.</p>
        @endforelse

        <form method="POST" action="{{ route('blogs.comments.store', $blogRecord->blog_id) }}" class="card mt-3">
            @csrf
            <div class="card-body">
                <h3 class="h6">Add a comment</h3>
                <div class="mb-3">
                    <label for="comment-author" class="form-label">Comment as</label>
                    <select id="comment-author" name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="">Choose a user</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->user_id }}" @selected((string) old('user_id') === (string) $user->user_id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="comment-body" class="form-label">Comment</label>
                    <textarea id="comment-body" name="body" rows="3" maxlength="1000" required
                        class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Post comment</button>
            </div>
        </form>
    </section>
</main>
@endsection
