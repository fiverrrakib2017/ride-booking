<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('Backend.Pages.Users.index');
    }

    public function listData(Request $request)
    {
        $query = User::orderByDesc('id');

        if ($request->filled('search')) {
            $s = trim($request->get('search'));
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->get('role'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $users = $query->get()->map(function ($u) {
            return [
                'id'         => $u->id,
                'full_name'  => $u->full_name,
                'phone'      => $u->phone,
                'email'      => $u->email,
                'role'       => $u->role,
                'status'     => $u->status,
                'created_at' => optional($u->created_at)->format('d M Y, h:i A'),
            ];
        });

        $counts = [
            'total'      => User::count(),
            'drivers'    => User::where('role', 'driver')->count(),
            'passengers' => User::where('role', 'rider_passenger')->count(),
            'admins'     => User::where('role', 'admin')->count(),
        ];

        return response()->json([
            'success' => true,
            'users'   => $users,
            'counts'  => $counts,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone'     => 'required|string|max:30|unique:users,phone',
            'email'     => 'nullable|email|max:150|unique:users,email',
            'password'  => 'required|string|min:6|max:100',
            'role'      => 'required|in:rider_passenger,driver,admin',
            'status'    => 'required|in:active,inactive,blocked',
        ]);

        $user = User::create([
            'full_name' => trim($validated['full_name']),
            'phone'     => trim($validated['phone']),
            'email'     => !empty($validated['email']) ? trim($validated['email']) : null,
            'password'  => Hash::make($validated['password']),
            'role'      => $validated['role'],
            'status'    => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User account created.',
            'user'    => $user,
        ], 201);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone'     => 'required|string|max:30|unique:users,phone,' . $user->id,
            'email'     => 'nullable|email|max:150|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:6|max:100',
            'role'      => 'required|in:rider_passenger,driver,admin',
            'status'    => 'required|in:active,inactive,blocked',
        ]);

        $payload = [
            'full_name' => trim($validated['full_name']),
            'phone'     => trim($validated['phone']),
            'email'     => !empty($validated['email']) ? trim($validated['email']) : null,
            'role'      => $validated['role'],
            'status'    => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return response()->json([
            'success' => true,
            'message' => 'User account updated.',
            'user'    => $user,
        ]);
    }

    public function updateStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive,blocked',
        ]);

        $user->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'User status updated.',
            'status'  => $user->status,
        ]);
    }
}
