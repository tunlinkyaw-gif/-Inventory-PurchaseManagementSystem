<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StoreStaffRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()?->can('manage-users'), 403);

        $users = User::query()->orderBy('name')->paginate(20);

        return view('staff.index', compact('users'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()?->can('manage-users'), 403);

        return view('staff.create');
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        User::query()->create([
            ...$request->safe()->only(['name', 'email', 'password']),
            'role' => UserRole::Staff,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('staff.index')->with('status', 'Staff account created.');
    }
}
