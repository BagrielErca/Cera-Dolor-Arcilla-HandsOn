@extends('template2.main')

@section('title', $isEdit ? 'Edit blog' : 'Create blog')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">{{ $isEdit ? 'Edit blog' : 'Create blog' }}</h1>
        @if ($isEdit)
            <a href="{{ route('blogs.show', $blog->blog_id) }}" class="btn btn-outline-secondary">Back to blog</a>
        @else
            <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Back to blogs</a>
        @endif
    </div>

    <form method="POST" action="{{ $isEdit ? route('blogs.update', $blog->blog_id) : route('blog.submit') }}">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-12">
                <label for="author" class="form-label">Author</label>
                <select id="author" name="author" class="form-select @error('author') is-invalid @enderror" required>
                    <option value="">Choose an author</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->user_id }}" @selected((string) old('author', $selectedAuthorId ?? '') === (string) $user->user_id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label for="category" class="form-label">Category</label>
                <select id="category" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Choose a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $blog->category ?? '') === (string) $category->id)>
                            {{ $category->catDisplay_Name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label for="title" class="form-label">Title</label>
                <input id="title" name="title" maxlength="45" required
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $blog->title ?? '') }}">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label">Description</label>
                <input id="description" name="description" maxlength="45" required
                    class="form-control @error('description') is-invalid @enderror"
                    value="{{ old('description', $blog->description ?? '') }}">
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

             <fieldset class="col-12">
                <legend class="fs-6">Tags</legend>
                @foreach ($tagOptions as $tag)
                    <label class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag }}"
                            @checked(in_array($tag, (array) old('tags', $selectedTags ?? []), true))>
                        <span class="form-check-label">{{ $tag }}</span>
                    </label>
                @endforeach
                @error('tags')<div class="text-danger small">{{ $message }}</div>@enderror
                @error('tags.*')<div class="text-danger small">{{ $message }}</div>@enderror
            </fieldset>

            <div class="col-12">
                <label for="body" class="form-label">Blog body</label>
                <div class="btn-toolbar mb-2" role="toolbar" aria-label="Blog body formatting" data-editor-toolbar="body">
                    <div class="btn-group btn-group-sm flex-wrap" role="group">
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="bold">Bold</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="italic">Italic</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="strikethrough">Strikethrough</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="link">Link</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="heading">Heading</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="quote">Quote</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="bullet-list">Bullet list</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="numbered-list">Numbered list</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="undo" aria-label="Undo">Undo</button>
                        <button type="button" class="btn btn-outline-secondary" data-editor-action="redo" aria-label="Redo">Redo</button>
                    </div>
                </div>
                <textarea id="body" name="body" rows="10" maxlength="1000" required data-markdown-editor
                    class="form-control font-monospace @error('body') is-invalid @enderror">{{ old('body', $blog->body ?? '') }}</textarea>
                <div class="form-text">Select text and choose a button to format it.</div>
                @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Save Changes' : 'Publish' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
