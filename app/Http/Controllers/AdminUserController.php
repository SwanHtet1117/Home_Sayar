<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $this->ensureAdmin();

        return view('admin.users', [
            'users' => User::with('userRole')->latest()->get(),
            'roles' => UserRole::orderBy('role')->get(),
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'user_role_id' => ['required', 'integer', 'exists:user_role,id'],
        ]);

        $role = UserRole::findOrFail($validated['user_role_id']);

        if ($role->role === 'parent' && ! $user->parentProfile()->exists()) {
            return back()->withErrors(['user' => 'A parent application must be submitted before approving this role.']);
        }

        if ($role->role === 'teacher' && ! $user->teacherProfile()->exists()) {
            return back()->withErrors(['user' => 'A teacher application must be submitted before approving this role.']);
        }

        DB::transaction(function () use ($user, $role): void {
            $user->update(['user_role_id' => $role->id]);

            if ($role->role === 'teacher') {
                $user->teacherProfile()->update(['status' => 'approved']);
            }
        });

        return back()->with('success', 'User role updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        $user->delete();

        return back()->with('success', 'User account deleted successfully.');
    }

    public function ban(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'You cannot ban your own account.']);
        }

        $user->forceFill(['banned_at' => now()])->save();

        return back()->with('success', 'User account banned successfully.');
    }

    public function unban(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        $user->forceFill(['banned_at' => null])->save();

        return back()->with('success', 'User account unbanned successfully.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }
}
