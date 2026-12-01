<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlbumRequest;
use App\Models\Album;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class AlbumController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Album::class);

        $filters = $this->galleryFilters($request);
        $rows = Album::query()
            ->with('category')
            ->withCount('photos')
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->when($filters['category'], fn ($query, int $category) => $query->where('category_id', $category))
            ->when($filters['year'], fn ($query, int $year) => $query->year($year))
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/Manage', [
            'resource' => 'albums',
            'rows' => $rows,
            'filters' => $filters,
            'options' => ['categories' => $this->categoryOptions()],
            'can' => ['manageUsers' => $request->user()->role->canManageUsers()],
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.albums.index');
    }

    public function store(AlbumRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['cover_photo_path'] = $request->file('cover_image')?->store('albums/covers', 'public');

        Album::query()->create($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil ditambahkan.');
    }

    public function edit(Album $album): RedirectResponse
    {
        return redirect()->route('admin.albums.index');
    }

    public function update(AlbumRequest $request, Album $album): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $this->deleteFile($album->cover_photo_path);
            $data['cover_photo_path'] = $request->file('cover_image')->store('albums/covers', 'public');
        }

        $album->update($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        Gate::authorize('delete', $album);

        $this->deleteFile($album->cover_photo_path);
        $album->delete();

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil dihapus.');
    }

    public function show(Album $album): RedirectResponse
    {
        return redirect()->route('admin.albums.index');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'albums/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
