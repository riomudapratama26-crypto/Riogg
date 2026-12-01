<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Post::class);

        $filters = $this->galleryFilters($request);
        $rows = Post::query()
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/Manage', [
            'resource' => 'posts',
            'rows' => $rows,
            'filters' => $filters,
            'options' => [],
            'can' => ['manageUsers' => $request->user()->role->canManageUsers()],
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.posts.index');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;
        $data['cover_image_path'] = $request->file('cover_image')?->store('posts', 'public');

        if ($data['is_published'] && blank($data['published_at'])) {
            $data['published_at'] = now();
        }

        Post::query()->create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): RedirectResponse
    {
        return redirect()->route('admin.posts.index');
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $this->deleteFile($post->cover_image_path);
            $data['cover_image_path'] = $request->file('cover_image')->store('posts', 'public');
        }

        if ($data['is_published'] && blank($data['published_at'])) {
            $data['published_at'] = $post->published_at ?? now();
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $this->deleteFile($post->cover_image_path);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function show(Post $post): RedirectResponse
    {
        return redirect()->route('admin.posts.index');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'posts/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
