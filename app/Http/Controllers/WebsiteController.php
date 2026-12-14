<?php

namespace App\Http\Controllers;

use App\Http\Requests\WebsiteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function pageone(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $users = DB::table('busers')
            ->whereNull('deleted_at')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->paginate(10)
            ->withQueryString();

        $blogs = DB::table('blogs')->whereNull('deleted_at')->get();

        foreach ($users as $user) {
            $user->blog_count = 0;

            foreach ($blogs as $blog) {
                if ((string) $blog->author === (string) $user->user_id || $blog->author === $user->name) {
                    $user->blog_count++;
                }
            }
        }

        return view('ass1208.user', compact('users'));
    }

    public function pageonecreate(): View
    {
        $statuses = DB::table('statuses')
            ->select('Id as id', 'Display_Name as name')
            ->orderBy('Id')
            ->get();

        return view('ass1208.editweb', compact('statuses'));
    }

    public function addUsers(WebsiteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::table('busers')->insert([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
            'created_at' => date('Y-m-d'),
        ]);

        return redirect()->route('website.index')->with('success', 'User added successfully.');
    }

    public function pageoneedit(int $userId): View
    {
        $user = DB::table('busers')
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->first();

        abort_if($user === null, 404);

        $statuses = DB::table('statuses')
            ->select('Id as id', 'Display_Name as name')
            ->orderBy('Id')
            ->get();

        return view('ass1208.editweb', compact('user', 'statuses'));
    }

    public function updateUser(WebsiteRequest $request, int $userId): RedirectResponse
    {
        $validated = $request->validated();
        $userExists = DB::table('busers')
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->exists();

        abort_unless($userExists, 404);

        DB::table('busers')
            ->where('user_id', $userId)
            ->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'status' => $validated['status'],
            ]);

        return redirect()->route('website.index')->with('success', 'User updated successfully.');
    }

    public function moveUserToTrash(int $userId): RedirectResponse
    {
        DB::transaction(function () use ($userId): void {
            $user = DB::table('busers')
                ->where('user_id', $userId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            abort_if($user === null, 404);

            $deletedAt = now();

            DB::table('busers')
                ->where('user_id', $userId)
                ->update(['deleted_at' => $deletedAt]);

            DB::table('blogs')
                ->whereNull('deleted_at')
                ->where(function ($query) use ($userId, $user): void {
                    $query->where('author', (string) $userId)
                        ->orWhere('author', $user->name);
                })
                ->update(['deleted_at' => $deletedAt]);
        });

        return redirect()->route('website.index')->with('success', 'User and their blog posts moved to Trash.');
    }

    public function pagetwo(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string'],
            'author' => ['nullable', 'integer', 'exists:busers,user_id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $search = trim($filters['q'] ?? '');
        $authorId = $filters['author'] ?? null;
        $categoryId = $filters['category_id'] ?? null;

        $authorName = $authorId === null
            ? null
            : DB::table('busers')->where('user_id', $authorId)->value('name');

        $authors = DB::table('busers')
            ->select('user_id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        $categories = DB::table('categories')
            ->select('id', 'catDisplay_Name')
            ->orderBy('catDisplay_Name')
            ->get();

        $blogs = DB::table('blogs')
            ->leftJoin('categories', 'blogs.category', '=', 'categories.id')
            ->leftJoin('busers', 'blogs.author', '=', 'busers.user_id')
            ->select('blogs.*', 'categories.catDisplay_Name as category_display_name', 'busers.name as author_name')
            ->whereNull('blogs.deleted_at')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('blogs.title', 'like', "%{$search}%");
            })
            ->when($authorId !== null, function ($query) use ($authorId, $authorName) {
                $query->where(function ($query) use ($authorId, $authorName) {
                    $query->where('blogs.author', (string) $authorId)
                        ->orWhere('blogs.author', $authorName);
                });
            })
            ->when($categoryId !== null, function ($query) use ($categoryId) {
                $query->where('blogs.category', $categoryId);
            })
            ->orderByDesc('blogs.created')
            ->orderByDesc('blogs.blog_id')
            ->paginate(9)
            ->withQueryString();

        return view('ass1208.blogs', compact('blogs', 'authors', 'categories'));
    }

    public function pagetwoedit(int $id): View
    {
        $blog = DB::table('blogs')
            ->where('blog_id', $id)
            ->whereNull('deleted_at')
            ->first();

        abort_if($blog === null, 404);

        $users = DB::table('busers')
            ->select('user_id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        $selectedAuthorId = DB::table('busers')
            ->where('user_id', $blog->author)
            ->value('user_id');

        if ($selectedAuthorId === null) {
            $selectedAuthorId = DB::table('busers')
                ->where('name', $blog->author)
                ->value('user_id');
        }

        $categories = DB::table('categories')
            ->select('id', 'catDisplay_Name')
            ->orderBy('catDisplay_Name')
            ->get();

        $blogTags = DB::table('blog_tag')->where('blog_id', $id)->first();
        $selectedTags = $blogTags === null ? [] : array_values(array_filter([
            $blogTags->tag_1,
            $blogTags->tag_2,
            $blogTags->tag_3,
            $blogTags->tag_4,
            $blogTags->tag_5,
        ], fn (?string $tag): bool => $tag !== null && $tag !== ''));
        $tagOptions = WebsiteRequest::BLOG_TAGS;
        $isEdit = true;

        return view('ass1208.editblog', compact('blog', 'categories', 'users', 'selectedAuthorId', 'selectedTags', 'tagOptions', 'isEdit'));
    }

    public function pagetwoshow(int $id): View
    {
        $blogRecord = DB::table('blogs')
            ->leftJoin('categories', 'blogs.category', '=', 'categories.id')
            ->leftJoin('busers', 'blogs.author', '=', 'busers.user_id')
            ->select('blogs.*', 'categories.catDisplay_Name as category_name', 'busers.name as author_name')
            ->where('blogs.blog_id', $id)
            ->whereNull('blogs.deleted_at')
            ->first();

        abort_if($blogRecord === null, 404);

        $blogRecord->formatted_body = Str::markdown($blogRecord->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        $comments = DB::table('comments')
            ->where('blog_id', $id)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get();

        foreach ($comments as $comment) {
            if ($comment->created_at !== null) {
                $hoursAgo = (int) floor((time() - strtotime($comment->created_at)) / 3600);

                if ($hoursAgo < 1) {
                    $comment->time_ago = 'less than an hour ago';
                } elseif ($hoursAgo === 1) {
                    $comment->time_ago = '1 hour ago';
                } elseif ($hoursAgo < 24) {
                    $comment->time_ago = $hoursAgo.' hours ago';
                } else {
                    $daysAgo = (int) floor($hoursAgo / 24);
                    $comment->time_ago = $daysAgo === 1 ? '1 day ago' : $daysAgo.' days ago';
                }
            }
        }

        $blogTags = DB::table('blog_tag')->where('blog_id', $id)->first();
        $selectedTags = $blogTags === null ? [] : array_values(array_filter([
            $blogTags->tag_1,
            $blogTags->tag_2,
            $blogTags->tag_3,
            $blogTags->tag_4,
            $blogTags->tag_5,
        ], fn (?string $tag): bool => $tag !== null && $tag !== ''));

        $users = DB::table('busers')
            ->select('user_id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return view('ass1208.showblog', compact('blogRecord', 'comments', 'users', 'selectedTags'));
    }

    public function storeComment(WebsiteRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $id): void {
            $commenter = DB::table('busers')
                ->where('user_id', $validated['user_id'])
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            abort_if($commenter === null, 404);

            $blog = DB::table('blogs')
                ->where('blog_id', $id)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            abort_if($blog === null, 404);

            DB::table('comments')->insert([
                'blog_id' => $id,
                'com_author' => $commenter->name,
                'body' => $validated['body'],
                'created_at' => now(),
            ]);
        });

        return redirect()->route('blogs.show', $id)->with('success', 'Comment posted successfully.');
    }

    public function moveCommentToTrash(int $blogId, int $commentId): RedirectResponse
    {
        $deleted = DB::table('comments')
            ->where('comment_id', $commentId)
            ->where('blog_id', $blogId)
            ->whereNull('deleted_at')
            ->update(['deleted_at' => now()]);

        abort_if($deleted === 0, 404);

        return redirect()->route('blogs.show', $blogId)->with('success', 'Comment moved to Trash.');
    }

    public function pagethree(): View
    {
        $users = DB::table('busers')
            ->select('user_id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        $categories = DB::table('categories')
            ->select('id', 'catDisplay_Name')
            ->orderBy('catDisplay_Name')
            ->get();

        $tagOptions = WebsiteRequest::BLOG_TAGS;
        $isEdit = false;
        $selectedAuthorId = null;
        $selectedTags = [];

        return view('ass1208.editblog', compact('users', 'categories', 'tagOptions', 'isEdit', 'selectedAuthorId', 'selectedTags'));
    }

    public function pagefour(): View
    {
        $trashedUsers = DB::table('busers')
            ->whereNotNull('deleted_at')
            ->orderByDesc('deleted_at')
            ->get();

        foreach ($trashedUsers as $user) {
            $user->deleted_ago = $user->deleted_at
                ? Carbon::parse($user->deleted_at)->diffForHumans()
                : '';
        }

        $users = DB::table('busers')
            ->select('user_id', 'name')
            ->get();

        $userNamesById = [];
        $userNamesByName = [];

        foreach ($users as $user) {
            $userNamesById[(string) $user->user_id] = $user->name;
            $userNamesByName[$user->name] = $user->name;
        }

        $trashedBlogs = DB::table('blogs')
            ->whereNotNull('blogs.deleted_at')
            ->orderByDesc('blogs.deleted_at')
            ->get();

        foreach ($trashedBlogs as $blog) {
            $author = (string) $blog->author;
            $blog->author_display_name = $userNamesById[$author]
                ?? $userNamesByName[$author]
                ?? $blog->author;
            $blog->deleted_ago = $blog->deleted_at
                ? Carbon::parse($blog->deleted_at)->diffForHumans()
                : '';
        }

        $trashedComments = DB::table('comments')
            ->leftJoin('blogs', 'comments.blog_id', '=', 'blogs.blog_id')
            ->select('comments.*', 'blogs.title as blog_title')
            ->whereNotNull('comments.deleted_at')
            ->orderByDesc('comments.deleted_at')
            ->get();

        foreach ($trashedComments as $comment) {
            $comment->deleted_ago = $comment->deleted_at
                ? Carbon::parse($comment->deleted_at)->diffForHumans()
                : '';
        }

        return view('ass1208.trash', compact('trashedUsers', 'trashedBlogs', 'trashedComments'));
    }

    public function restoreTrashUser(int $id): RedirectResponse
    {
        $user = DB::table('busers')->where('user_id', $id)->first();
        abort_if($user === null, 404);

        DB::table('busers')
            ->where('user_id', $id)
            ->update(['deleted_at' => null]);

        return redirect()->route('trash.index')->with('success', 'User restored successfully.');
    }

    public function forceDeleteTrashUser(int $id): RedirectResponse
    {
        $user = DB::table('busers')->where('user_id', $id)->first();
        abort_if($user === null, 404);

        DB::transaction(function () use ($id, $user): void {
            $blogIds = DB::table('blogs')
                ->where('author', (string) $id)
                ->orWhere('author', $user->name)
                ->pluck('blog_id');

            if ($blogIds->isNotEmpty()) {
                DB::table('comments')->whereIn('blog_id', $blogIds)->delete();
                DB::table('blog_tag')->whereIn('blog_id', $blogIds)->delete();
                DB::table('blogs')->whereIn('blog_id', $blogIds)->delete();
            }

            DB::table('comments')->where('com_author', $user->name)->delete();
            DB::table('busers')->where('user_id', $id)->delete();
        });

        return redirect()->route('trash.index')->with('success', 'User permanently deleted.');
    }

    public function restoreTrashBlog(int $id): RedirectResponse
    {
        $blog = DB::table('blogs')->where('blog_id', $id)->first();
        abort_if($blog === null, 404);

        DB::table('blogs')
            ->where('blog_id', $id)
            ->update(['deleted_at' => null]);

        return redirect()->route('trash.index')->with('success', 'Blog restored successfully.');
    }

    public function moveBlogToTrash(int $id): RedirectResponse
    {
        $deleted = DB::table('blogs')
            ->where('blog_id', $id)
            ->whereNull('deleted_at')
            ->update(['deleted_at' => now()]);

        abort_if($deleted === 0, 404);

        return redirect()->route('blogs.index')->with('success', 'Blog moved to Trash.');
    }

    public function forceDeleteTrashBlog(int $id): RedirectResponse
    {
        $blog = DB::table('blogs')->where('blog_id', $id)->first();
        abort_if($blog === null, 404);

        DB::transaction(function () use ($id): void {
            DB::table('comments')->where('blog_id', $id)->delete();
            DB::table('blog_tag')->where('blog_id', $id)->delete();
            DB::table('blogs')->where('blog_id', $id)->delete();
        });

        return redirect()->route('trash.index')->with('success', 'Blog permanently deleted.');
    }

    public function restoreTrashComment(int $commentId): RedirectResponse
    {
        $comment = DB::table('comments')
            ->where('comment_id', $commentId)
            ->whereNotNull('deleted_at')
            ->first();

        abort_if($comment === null, 404);

        DB::table('comments')
            ->where('comment_id', $commentId)
            ->update(['deleted_at' => null]);

        return redirect()->route('trash.index')->with('success', 'Comment restored successfully.');
    }

    public function forceDeleteTrashComment(int $commentId): RedirectResponse
    {
        $deleted = DB::table('comments')
            ->where('comment_id', $commentId)
            ->whereNotNull('deleted_at')
            ->delete();

        abort_if($deleted === 0, 404);

        return redirect()->route('trash.index')->with('success', 'Comment permanently deleted.');
    }

    public function addBlog(WebsiteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $blogId = DB::transaction(function () use ($validated): int {
            $blogId = DB::table('blogs')->insertGetId([
                'author' => $validated['author'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'body' => $validated['body'],
                'category' => $validated['category_id'],
                'created' => date('Y-m-d'),
            ], 'blog_id');

            $this->saveBlogTags($blogId, array_values($validated['tags'] ?? []));

            return $blogId;
        });

        return redirect()->route('blogs.show', $blogId)->with('success', 'Blog published successfully.');
    }

    public function updateBlog(WebsiteRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();

        abort_unless(
            DB::table('blogs')
                ->where('blog_id', $id)
                ->whereNull('deleted_at')
                ->exists(),
            404
        );

        DB::transaction(function () use ($validated, $id): void {
            DB::table('blogs')
                ->where('blog_id', $id)
                ->update([
                    'author' => $validated['author'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'body' => $validated['body'],
                    'category' => $validated['category_id'],
                ]);

            $this->saveBlogTags($id, array_values($validated['tags'] ?? []));
        });

        return redirect()->route('blogs.show', $id)->with('success', 'Blog updated successfully.');
    }

    /**
     * @param  list<string>  $tags
     */
    private function saveBlogTags(int $blogId, array $tags): void
    {
        if ($tags === []) {
            DB::table('blog_tag')->where('blog_id', $blogId)->delete();

            return;
        }

        $tagColumns = [
            'tag_1' => null,
            'tag_2' => null,
            'tag_3' => null,
            'tag_4' => null,
            'tag_5' => null,
        ];

        foreach ($tags as $index => $tag) {
            $tagColumns['tag_'.($index + 1)] = $tag;
        }

        DB::table('blog_tag')->updateOrInsert(['blog_id' => $blogId], $tagColumns);
    }
}
