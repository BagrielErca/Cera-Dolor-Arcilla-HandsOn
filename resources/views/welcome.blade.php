<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Edit Blog</h1>
        <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Back to blogs</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('blogs.update', $blog->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input
                type="text"
                id="author"
                name="author"
                value="{{ old('author', $blog->author) }}"
                class="form-control"
                maxlength="45"
                required
            >
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select id="category_id" name="category_id" class="form-select" required>
                <option value="" disabled>Choose a category</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) old('category_id', $blog->category) === (string) $category->id)
                    >
                        {{ $category->catDisplay_Name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $blog->title) }}"
                class="form-control"
                maxlength="45"
                required
            >
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input
                type="text"
                id="description"
                name="description"
                value="{{ old('description', $blog->description) }}"
                class="form-control"
                maxlength="45"
                required
            >
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea
                id="body"
                name="body"
                class="form-control"
                maxlength="100"
                required
            >{{ old('body', $blog->body) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save changes</button>
    </form>
</div>