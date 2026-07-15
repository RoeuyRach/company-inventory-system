<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Display the list of all users
    public function index(Request $request)
    {
        $query = User::query();

        // Search by name or email
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,staff',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'permissions' => ['read'], // Default initial fallback permission
            'is_locked' => false,
        ]);

        // 📝 Log this action to your System Audit Logs
        AuditLog::create([
            'user_id' => auth()->id(),
            'module' => 'Users',
            'action' => 'CREATE',
            'details' => "Created a new user: {$user->name} ({$user->email}) with role '{$user->role}'."
        ]);

        return back()->with('success', 'បានបង្កើតអ្នកប្រើប្រាស់ថ្មីដោយជោគជ័យ!');
    }

    // Update user role from dropdown selection
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,staff',
        ]);

        // Prevent admin from accidentally demoting themselves
        if (auth()->id() === $user->id && $request->role !== 'admin') {
            return back()->with('error', 'អ្នកមិនអាចផ្លាស់ប្តូរតួនាទីរដ្ឋបាលផ្ទាល់ខ្លួនរបស់អ្នកបានទេ។');
        }

        $oldRole = $user->role;
        $user->update(['role' => $request->role]);

        // 📝 Log this action to your System Audit Logs
        AuditLog::create([
            'user_id' => auth()->id(),
            'module' => 'Users',
            'action' => 'UPDATE_ROLE',
            'details' => "Changed role of user {$user->name} ({$user->email}) from '{$oldRole}' to '{$request->role}'."
        ]);

        return back()->with('success', "បានធ្វើបច្ចុប្បន្នភាពតួនាទី {$user->name} ទៅជា " . strtoupper($request->role));
    }

    /**
     * Update systemic feature permissions (Read, Write, Delete).
     */
    public function updatePermissions(Request $request, User $user)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'in:read,write,delete',
        ]);

        // If no checkboxes are checked, fallback to an empty array
        $newPermissions = $request->input('permissions', []);

        $user->update(['permissions' => $newPermissions]);

        // 📝 Audit Log tracking
        AuditLog::create([
            'user_id' => auth()->id(),
            'module' => 'Permissions',
            'action' => 'UPDATE_PERMISSIONS',
            'details' => "Updated permissions for {$user->name} ({$user->email}). New permissions: " . implode(', ', $newPermissions)
        ]);

        return back()->with('success', "បានធ្វើបច្ចុប្បន្នភាពសិទ្ធិរបស់សមាជិក {$user->name} រួចរាល់!");
    }

    /**
     * Toggle the lock/active execution state of a user.
     */
    public function toggleLock(User $user)
    {
        // Block admins from locking their own root login sessions
        if (auth()->id() === $user->id) {
            return back()->with('error', 'អ្នកមិនអាចចាក់សោគណនីផ្ទាល់ខ្លួនរបស់អ្នកបានទេ។');
        }

        // Toggle state inversion
        $user->update(['is_locked' => !$user->is_locked]);

        $actionText = $user->is_locked ? 'LOCKED' : 'UNLOCKED';
        $khmerMessage = $user->is_locked ? "គណនីរបស់ {$user->name} ត្រូវបានចាក់សោ!" : "គណនីរបស់ {$user->name} ត្រូវបានបើកដំណើរការឡើងវិញ!";

        // 📝 Audit Log tracking
        AuditLog::create([
            'user_id' => auth()->id(),
            'module' => 'Users',
            'action' => $actionText,
            'details' => "{$actionText} user account: {$user->name} ({$user->email})."
        ]);

        return back()->with('success', $khmerMessage);
    }

    /**
     * Update user profile image avatar.
     */
    public function updateAvatar(Request $request, User $user)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
        ]);

        if ($request->file('avatar')) {
            // Delete old avatar if it exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Store the new file in the "avatars" folder inside public disk
            $path = $request->file('avatar')->store('avatars', 'public');
            
            $user->update([
                'profile_photo_path' => $path
            ]);
        }

        return back()->with('success', 'បានផ្លាស់ប្តូររូបភាពប្រវត្តិរូបដោយជោគជ័យ!');
    }
}