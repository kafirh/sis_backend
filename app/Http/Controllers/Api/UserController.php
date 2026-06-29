<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::with('roles');
    
        if ($request->filled('role')) {
            $query->role($request->role);
        }
    
        $users = $query->get();
    
        return response()->json([
            'message' => 'Users retrieved successfully.',
            'data' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                    'role' => $user->getRoleNames()->first(),
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ];
            }),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create([
            'username' => $request->username,
            'name' => $request->name,
            'password' => $request->password,
        ]);

        $user->syncRoles($request->role);

        return response()->json([
            'message' => 'User created successfully.',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'role' => $user->getRoleNames()->first(),
            ],
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'role' => $user->getRoleNames()->first(),
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user->username = $request->username;
        $user->name = $request->name;
    
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
    
        $user->save();
    
        $user->syncRoles($request->role);
    
        return response()->json([
            'message' => 'User updated successfully.',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'role' => $user->getRoleNames()->first(),
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();
    
        return response()->json([
            'message' => 'User deleted successfully.',
        ]);
    }

    /**
     * manager security list.
     */
    public function managerSecurity(): JsonResponse
    {
        $users = User::role('manager_security')
            ->with('securitySites')
            ->get();

        return response()->json([
            'message' => 'Manager Security retrieved successfully.',
            'data' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,

                    'sites' => $user->securitySites
                        ->pluck('nama_site')
                        ->values(),
                ];
            }),
        ]);
    }

}
