<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use App\Services\PageService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __construct(private PageService $service) {}

    /**
     * Admin: daftar semua halaman.
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Pages/Index', [
            'pages' => $this->service->paginateAdminPages(),
        ]);
    }

    /**
     * Admin: form buat halaman baru.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Pages/Edit', $this->service->createPayload());
    }

    /**
     * Simpan halaman baru.
     */
    public function store(StorePageRequest $request): RedirectResponse
    {
        $page = $this->service->create($request->validated());

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Halaman berhasil dibuat.');
    }

    /**
     * Admin: form edit halaman yang sudah ada.
     */
    public function edit(Page $page): Response
    {
        return Inertia::render('Admin/Pages/Edit', $this->service->editPayload($page));
    }

    /**
     * Update halaman yang sudah ada.
     */
    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $this->service->update($page, $request->validated());

        return back()->with('success', 'Halaman berhasil disimpan.');
    }

    /**
     * Hapus halaman (soft delete).
     */
    public function destroy(Page $page): RedirectResponse
    {
        $this->service->delete($page);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dihapus.');
    }

    /**
     * Public: render halaman berdasarkan slug.
     * Hanya halaman berstatus 'published' yang bisa diakses.
     */
    public function show(string $slug): Response
    {
        return Inertia::render('Public/DynamicPage', [
            'page' => $this->service->getPublishedPage($slug),
        ]);
    }
}
