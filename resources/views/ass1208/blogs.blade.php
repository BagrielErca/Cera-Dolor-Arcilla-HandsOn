@extends('template2.main')
@section('title', 'Blogs Page')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h1>Blogs</h1>
        <a href="{{ url('newblog') }}" class="btn btn-primary" style="background-color: black; border-color: green;">New blog</a>
    </div>

    <hr>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('blogs.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                style="color:black"
                placeholder="Search title"
            >
        </div>

        <div class="col-md-3">
            <select name="author" class="form-select" style="color:black">
                <option value="">All authors</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->user_id }}" @selected((string) request('author') === (string) $author->user_id)>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="category_id" class="form-select" style="color:black">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                        {{ $category->catDisplay_Name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary" style="background-color: black; border-color: green;">Filter</button>
            @if (request()->hasAny(['q', 'author', 'category_id']))
                <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>

    </form>

    <hr>

    @if ($blogs->isEmpty())
        <p class="text-muted">No blogs found.</p>
    @else
        <div class="row g-4 mb-4">
            @foreach ($blogs as $blog)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                @if ($blog->category_display_name)
                                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis mb-2">
                                        {{ $blog->category_display_name }}
                                    </span>
                                @endif

                                <h5 class="card-title">
                                    <a class="text-decoration-none" href="{{ route('blogs.show', $blog->blog_id) }}">
                                        {{ $blog->title }}
                                    </a>
                                </h5>

                                <p class="card-text text-muted">
                                    {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                                </p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top small text-muted">
                                <span>
                                    {{ $blog->author_name ?? $blog->author ?? 'Unknown' }}
                                    @if ($blog->created)
                                        &middot; {{ date('M j', strtotime($blog->created)) }}
                                    @endif
                                </span>
                                <a href="{{ route('blogs.edit', $blog->blog_id) }}">Edit</a>
                                <x-delete-confirmation
                                    id="delete-blog-{{ $blog->blog_id }}"
                                    :action="route('blogs.destroy', $blog->blog_id)"
                                    title="Delete Blog"
                                    :message="'Blog ('.$blog->title.') will be moved to Trash. Continue?'"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            {{ $blogs->links() }}
        </div>
    @endif
</div>
@endsection
