<?php

namespace App\Http\Controllers;

use App\Models\CentralAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class CentralUserManagementController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->withTrashed()
            ->latest('id')
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'created_at' => optional($user->created_at)->toISOString(),
                    'deleted_at' => optional($user->deleted_at)->toISOString(),
                ];
            });

        return Inertia::render('Central/Users/Index', [
            'users' => $users,
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Central/Users/Create', [
            'roles' => ['admin', 'staff'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', 'string', Rule::in(['admin', 'staff'])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        CentralAuditLog::record($request, 'central_user.create', [
            'created_user_id' => $user->id,
            'role' => $user->role,
        ]);

        return redirect()->route('central.admin.users.index')->with('success', 'User created.');
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'staff'])],
        ]);

        $user->role = $validated['role'];
        $user->save();

        CentralAuditLog::record($request, 'central_user.update_role', [
            'target_user_id' => $user->id,
            'role' => $user->role,
        ]);

        return redirect()->back()->with('success', 'Role updated.');
    }

    public function deactivate(Request $request, User $user)
    {
        if ($request->user()?->id === $user->id) {
            return redirect()->back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->delete();

        CentralAuditLog::record($request, 'central_user.deactivate', [
            'target_user_id' => $user->id,
        ]);

        return redirect()->back()->with('success', 'User deactivated.');
    }

    public function reactivate(Request $request, int $userId)
    {
        $user = User::query()->withTrashed()->findOrFail($userId);

        $user->restore();

        CentralAuditLog::record($request, 'central_user.reactivate', [
            'target_user_id' => $user->id,
        ]);

        return redirect()->back()->with('success', 'User reactivated.');
    }
}
