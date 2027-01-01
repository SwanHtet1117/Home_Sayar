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
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'exists:user_role,role'],
            'verification' => ['nullable', 'in:verified,pending'],
            'status' => ['nullable', 'in:active,banned'],
        ]);

        $usersQuery = User::with('userRole');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $usersQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['role'])) {
            $usersQuery->whereHas('userRole', fn ($query) => $query->where('role', $filters['role']));
        }

        if (($filters['verification'] ?? null) === 'verified') {
            $usersQuery->whereNotNull('email_verified_at');
        } elseif (($filters['verification'] ?? null) === 'pending') {
            $usersQuery->whereNull('email_verified_at');
        }

        if (($filters['status'] ?? null) === 'active') {
            $usersQuery->whereNull('banned_at');
        } elseif (($filters['status'] ?? null) === 'banned') {
            $usersQuery->whereNotNull('banned_at');
        }

        return view('admin.users', [
            'users' => $usersQuery->latest()->paginate(20)->withQueryString(),
            'roles' => UserRole::orderBy('role')->get(),
            'filters' => $filters,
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

        if ($role->role === 'teacher') {
            $teacherProfile = $user->teacherProfile()->first();
            if (! $teacherProfile) {
                return back()->withErrors(['user' => 'A teacher application must be submitted before approving this role.']);
            }
            if ($teacherProfile->status !== 'approved' || ! $teacherProfile->hasActiveAnnualMembership()) {
                return back()->withErrors(['user' => 'The teacher application must be approved and the annual membership must be valid before assigning the teacher role.']);
            }
        }

        DB::transaction(function () use ($user, $role): void {
            $user->update(['user_role_id' => $role->id]);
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
