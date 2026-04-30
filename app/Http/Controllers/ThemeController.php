<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemeSettingRequest;
use App\Models\Page;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ThemeController extends Controller
{
    public function __construct(private SettingService $settings) {}

    public function show(): Response
    {
        $this->authorizeThemeAccess();

        return Inertia::render('Admin/ThemeSettings', [
            'theme' => $this->settings->getGlobalTheme(),
            'pages' => Page::query()
                ->select('title', 'slug', 'status')
                ->orderBy('title')
                ->get(),
        ]);
    }

    public function update(ThemeSettingRequest $request): RedirectResponse
    {
        $this->authorizeThemeAccess();

        $this->settings->updateGlobalTheme($request->validated());

        return back()->with('success', 'Theme berhasil diperbarui.');
    }

    private function authorizeThemeAccess(): void
    {
        if (auth()->check() && auth()->user()?->isEditor()) {
            abort(403, 'Editor tidak memiliki akses ke pengaturan tema.');
        }
    }
}
