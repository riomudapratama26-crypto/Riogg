<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Gallery\StoreMultiplePhotos;
use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhotoRequest;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PhotoController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Photo::class);

        $filters = $this->galleryFilters($request);
        $rows = Photo::query()
            ->with('album')
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->when($filters['category'], fn ($query, int $category) => $query->whereHas(
                'album',
                fn ($album) => $album->where('category_id', $category),
            ))
            ->when($filters['year'], fn ($query, int $year) => $query->year($year))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('admin/Manage', [
            'resource' => 'photos',
            'rows' => $rows,
            'filters' => $filters,
            'options' => [
                'albums' => $this->albumOptions(),
                'categories' => $this->categoryOptions(),
            ],
            'can' => ['manageUsers' => $request->user()->role->canManageUsers()],
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.photos.index');
    }

    public function store(PhotoRequest $request, StoreMultiplePhotos $upload): RedirectResponse
    {
        $data = $request->validated();
        $album = Album::query()->findOrFail($data['album_id']);
        $files = Arr::wrap($request->file('photos'));

        $upload->handle($album, $files, Arr::except($data, ['photos', 'album_id']));

        return redirect()->route('admin.photos.index')->with('success', count($files).' foto berhasil diunggah.');
    }

    public function edit(Photo $photo): RedirectResponse
    {
        return redirect()->route('admin.photos.index');
    }

    public function update(PhotoRequest $request, Photo $photo, StoreMultiplePhotos $upload): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['photos']);
        $photo->update($data);

        if ($request->hasFile('photos')) {
            $upload->handle($photo->album, Arr::wrap($request->file('photos')), $data);
        }

        return redirect()->route('admin.photos.index')->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        Gate::authorize('delete', $photo);

        $this->deleteFile($photo->file_path);
        $this->deleteFile($photo->thumbnail_path);
        $photo->delete();

        return redirect()->route('admin.photos.index')->with('success', 'Foto berhasil dihapus.');
    }

    public function show(Photo $photo): RedirectResponse
    {
        return redirect()->route('admin.photos.index');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'albums/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
