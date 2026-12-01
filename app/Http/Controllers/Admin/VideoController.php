<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VideoRequest;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class VideoController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Video::class);

        $filters = $this->galleryFilters($request);
        $rows = Video::query()
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->when($filters['year'], fn ($query, int $year) => $query->whereYear('event_date', $year))
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/Manage', [
            'resource' => 'videos',
            'rows' => $rows,
            'filters' => $filters,
            'options' => [],
            'can' => ['manageUsers' => $request->user()->role->canManageUsers()],
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.videos.index');
    }

    public function store(VideoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        if ($data['source_type'] === 'upload') {
            $data['file_path'] = $request->file('video_file')?->store('videos', 'public');
            $data['video_url'] = null;
        } else {
            $data['file_path'] = null;
        }

        $data['thumbnail_path'] = $request->file('thumbnail')?->store('videos/thumbnails', 'public');

        Video::query()->create($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil ditambahkan.');
    }

    public function edit(Video $video): RedirectResponse
    {
        return redirect()->route('admin.videos.index');
    }

    public function update(VideoRequest $request, Video $video): RedirectResponse
    {
        $data = $request->validated();

        if ($data['source_type'] === 'upload') {
            if ($request->hasFile('video_file')) {
                $this->deleteFile($video->file_path);
                $data['file_path'] = $request->file('video_file')->store('videos', 'public');
            }
            $data['video_url'] = null;
        } else {
            $this->deleteFile($video->file_path);
            $data['file_path'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $this->deleteFile($video->thumbnail_path);
            $data['thumbnail_path'] = $request->file('thumbnail')->store('videos/thumbnails', 'public');
        }

        $video->update($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        Gate::authorize('delete', $video);

        $this->deleteFile($video->file_path);
        $this->deleteFile($video->thumbnail_path);
        $video->delete();

        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil dihapus.');
    }

    public function show(Video $video): RedirectResponse
    {
        return redirect()->route('admin.videos.index');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'videos/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
