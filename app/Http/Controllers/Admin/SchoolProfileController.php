<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SchoolProfileRequest;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SchoolProfileController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', SchoolProfile::class);

        return Inertia::render('admin/Settings');
    }

    public function update(SchoolProfileRequest $request): RedirectResponse
    {
        Gate::authorize('update', SchoolProfile::current());

        $data = $request->validated();
        $profile = SchoolProfile::query()->firstOrNew(['id' => 1]);

        foreach (['logo', 'hero_image'] as $field) {
            if ($request->hasFile($field)) {
                $this->deleteFile($profile->{$field === 'logo' ? 'logo_path' : 'hero_image_path'});
                $data[$field === 'logo' ? 'logo_path' : 'hero_image_path'] = $request
                    ->file($field)
                    ->store('logos', 'public');
            }

            unset($data[$field]);
        }

        $profile->fill($data);
        $profile->save();

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan sekolah berhasil disimpan.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'logos/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
