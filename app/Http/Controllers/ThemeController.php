<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemeSettingRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ThemeController extends Controller
{
    public function __construct(private SettingService $settings) {}

    public function show(): Response
    {
        return Inertia::render('Admin/ThemeSettings', [
            'theme' => $this->settings->getGlobalTheme(),
        ]);
    }

    public function update(ThemeSettingRequest $request): RedirectResponse
    {
        $this->settings->updateGlobalTheme($request->validated());

        return back()->with('success', 'Theme berhasil diperbarui.');
    }
}
