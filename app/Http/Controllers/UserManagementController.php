<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserManagementController extends Controller
{
    public function index(): Response
    {
        $this->authorizeAdminArea();

        return Inertia::render('Admin/Users/Index', [
            'users' => User::query()
                ->select('id', 'name', 'email', 'role', 'editable_page_ids', 'created_at')
                ->orderBy('name')
                ->get(),
            'pages' => Page::query()
                ->select('id', 'title', 'slug', 'status')
                ->orderBy('title')
                ->get(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorizeAdminArea();

        $validated = $request->validated();

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'editable_page_ids' => $validated['role'] === 'editor'
                ? array_values($validated['editable_page_ids'] ?? [])
                : [],
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorizeAdminArea();

        $validated = $request->validated();

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'editable_page_ids' => $validated['role'] === 'editor'
                ? array_values($validated['editable_page_ids'] ?? [])
                : [],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    private function authorizeAdminArea(): void
    {
        if (auth()->check() && auth()->user()?->isEditor()) {
            abort(403, 'Editor tidak memiliki akses ke pengaturan user.');
        }
    }
}
