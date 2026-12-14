@extends('template2.main')
@section('title', 'Trash')
@section('content')
<div class="container">
    <h1>Trash</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <hr>

    <h2>Users</h2>
    @if ($trashedUsers->isEmpty())
        <p class="text-muted">No deleted users.</p>
    @else
        <table class="table align-middle">
            <tbody>
                @foreach ($trashedUsers as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            <span class="text-muted">&middot; deleted {{ $user->deleted_ago }}</span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('trash.users.restore', $user->user_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link text-success p-0 me-3 text-decoration-none">Restore</button>
                            </form>
                            <x-delete-confirmation
                                id="delete-trashed-user-{{ $user->user_id }}"
                                :action="route('trash.users.destroy', $user->user_id)"
                                title="Delete User Forever"
                                :message="'User ('.$user->name.') and their blogs/comments will be permanently deleted. This cannot be undone.'"
                                trigger-label="Delete forever"
                                submit-label="Delete forever"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <h2>Blogs</h2>
    @if ($trashedBlogs->isEmpty())
        <p class="text-muted">No deleted blogs.</p>
    @else
        <table class="table align-middle">
            <tbody>
                @foreach ($trashedBlogs as $blog)
                    <tr>
                        <td>
                            <strong>{{ $blog->title }}</strong>
                            <span class="text-muted">
                                &middot; by {{ $blog->author_display_name }} &middot; deleted {{ $blog->deleted_ago }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('trash.blogs.restore', $blog->blog_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link text-success p-0 me-3 text-decoration-none">Restore</button>
                            </form>
                            <x-delete-confirmation
                                id="delete-trashed-blog-{{ $blog->blog_id }}"
                                :action="route('trash.blogs.destroy', $blog->blog_id)"
                                title="Delete Blog Forever"
                                :message="'Blog ('.$blog->title.') will be permanently deleted. This cannot be undone.'"
                                trigger-label="Delete forever"
                                submit-label="Delete forever"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <h2>Comments</h2>
    @if ($trashedComments->isEmpty())
        <p class="text-muted">No deleted comments.</p>
    @else
        <table class="table align-middle">
            <tbody>
                @foreach ($trashedComments as $comment)
                    <tr>
                        <td>
                            <strong>{{ $comment->com_author }}</strong>
                            <span class="text-muted">
                                &middot; on {{ $comment->blog_title ?? 'deleted blog' }}
                                &middot; deleted {{ $comment->deleted_ago }}
                            </span>
                            <p class="mb-0">{{ $comment->body }}</p>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('trash.comments.restore', $comment->comment_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link text-success p-0 me-3 text-decoration-none">Restore</button>
                            </form>
                            <x-delete-confirmation
                                id="delete-trashed-comment-{{ $comment->comment_id }}"
                                :action="route('trash.comments.destroy', $comment->comment_id)"
                                title="Delete Comment Forever"
                                :message="'Comment by ('.$comment->com_author.') will be permanently deleted. This cannot be undone.'"
                                trigger-label="Delete forever"
                                submit-label="Delete forever"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection