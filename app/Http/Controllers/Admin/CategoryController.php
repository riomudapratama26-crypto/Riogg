<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Category::class);

        $filters = $this->galleryFilters($request);
        $rows = Category::query()
            ->when($filters['search'], fn ($query, string $search) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/Manage', [
            'resource' => 'categories',
            'rows' => $rows,
            'filters' => $filters,
            'options' => [],
            'can' => ['manageUsers' => $request->user()->role->canManageUsers()],
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.categories.index');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): RedirectResponse
    {
        return redirect()->route('admin.categories.index');
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    public function show(Category $category): RedirectResponse
    {
        return redirect()->route('admin.categories.index');
    }
}
