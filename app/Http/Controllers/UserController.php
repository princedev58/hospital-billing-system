<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;

class UserController extends BaseController
{
    // Middleware applied via routes/web.php

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $users = User::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

            return view('users.index', compact('users', 'search'));
        } catch (Exception $e) {
            Log::error('Failed to load users list: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load users. Please try again.');
        }
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255', 'unique:users', 'alpha_dash'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            return redirect()->route('users.index')
                ->with('success', 'User created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create user: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create user. The username or email may already be taken.')
                ->withInput();
        }
    }

    public function show(User $user)
    {
        try {
            return view('users.show', compact('user'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('users.index')
                ->with('error', 'The requested user was not found.');
        } catch (Exception $e) {
            Log::error('Failed to show user: ' . $e->getMessage());
            return redirect()->route('users.index')
                ->with('error', 'Unable to load user details. Please try again.');
        }
    }

    public function edit(User $user)
    {
        try {
            return view('users.edit', compact('user'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('users.index')
                ->with('error', 'The requested user was not found.');
        } catch (Exception $e) {
            Log::error('Failed to load user edit form: ' . $e->getMessage());
            return redirect()->route('users.index')
                ->with('error', 'Unable to load the edit form. Please try again.');
        }
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username,' . $user->id],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            ]);

            $data = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $user->update($data);

            return redirect()->route('users.index')
                ->with('success', 'User updated successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('users.index')
                ->with('error', 'The requested user was not found.');
        } catch (Exception $e) {
            Log::error('Failed to update user: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
            return redirect()->back()
                ->with('error', 'Failed to update user. Please try again.')
                ->withInput();
        }
    }

    public function destroy(User $user): RedirectResponse
    {
        try {
            if ($user->id === Auth::id()) {
                return redirect()->route('users.index')
                    ->with('error', 'You cannot delete your own account.');
            }

            // Check if user has associated data in the system
            if ($user->id === 1) {
                return redirect()->route('users.index')
                    ->with('error', 'Cannot delete the primary administrator account.');
            }

            $user->delete();

            return redirect()->route('users.index')
                ->with('success', 'User deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database error deleting user: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
            return redirect()->route('users.index')
                ->with('error', 'Cannot delete this user because they are linked to records in the system.');
        } catch (Exception $e) {
            Log::error('Failed to delete user: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
            return redirect()->route('users.index')
                ->with('error', 'Failed to delete user. Please try again.');
        }
    }
}
