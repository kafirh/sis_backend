<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSiteRequest;
use App\Http\Requests\UpdateSiteRequest;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    private function createSuperSite(StoreSiteRequest $request): User
    {
        $user = User::create([
            'username' => $request->username,
            'name' => $request->username, //  Set the name to the username for supersite users
            'password' => $request->password,
        ]);
    
        $user->syncRoles('supersite');
    
        return $user;
    }

    private function updateSuperSite(User $user, UpdateSiteRequest $request): void
    {
        $user->username = $request->username;
        $user->name = $request->username; // Update the name to match the username for supersite users
    
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
    
        $user->save();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $sites = Site::with([
            'superSite',
            'managerSecurity',
        ])->get();
    
        return response()->json([
            'message' => 'Sites retrieved successfully.',
            'data' => $sites->map(function ($site) {
                return [
                    'id' => $site->id,
                    'nama_site' => $site->nama_site,
                    'kode_site' => $site->kode_site,
                    'area' => $site->area,
                    'alamat' => $site->alamat,
                    'domain' => $site->domain,
                    'status' => $site->status,
    
                    // tampilkan username dari super site
                    'username' => $site->superSite?->username,
    
                    // tampilkan nama dari managersecurity
                    'atas_nama' => $site->managerSecurity?->name,
    
                    'created_at' => $site->created_at,
                    'updated_at' => $site->updated_at,
                ];
            }),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSiteRequest $request): JsonResponse
    {
        return DB::transaction(function () use ($request) {
    
            $manager = null;
    
            if ($request->filled('manager_security_id')) {
    
                $manager = User::findOrFail($request->manager_security_id);
    
                if (! $manager->hasRole('manager_security')) {
                    return response()->json([
                        'message' => 'Selected user is not a manager security.',
                    ], 422);
                }
            }
    
            $superSite = $this->createSuperSite($request);
    
            $site = Site::create([
                'nama_site' => $request->nama_site,
                'kode_site' => $request->kode_site,
                'area' => $request->area,
                'alamat' => $request->alamat,
                'domain' => $request->domain,
                'status' => $request->status,
                'super_site_id' => $superSite->id,
                'manager_security_id' => $request->manager_security_id,
            ]);
    
            return response()->json([
                'message' => 'Site created successfully.',
                'data' => [
                    'id' => $site->id,
                    'nama_site' => $site->nama_site,
                    'kode_site' => $site->kode_site,
                    'super_site' => $superSite->username,
                ],
            ], 201);
    
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Site $site): JsonResponse
    {
        $site->load([
            'superSite',
            'managerSecurity',
        ]);
    
        return response()->json([
            'data' => [
                'id' => $site->id,
                'nama_site' => $site->nama_site,
                'kode_site' => $site->kode_site,
                'area' => $site->area,
                'alamat' => $site->alamat,
                'domain' => $site->domain,
                'status' => $site->status,
    
                'username' => $site->superSite?->username,
    
                'atas_nama' => $site->managerSecurity?->name,
    
                'created_at' => $site->created_at,
                'updated_at' => $site->updated_at,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSiteRequest $request, Site $site): JsonResponse
    {
        return DB::transaction(function () use ($request, $site) {
    
            $superSite = $site->superSite;
    
            $this->updateSuperSite($superSite, $request);
    
            if ($request->filled('manager_security_id')) {
    
                $manager = User::findOrFail($request->manager_security_id);
    
                if (! $manager->hasRole('manager_security')) {
                    return response()->json([
                        'message' => 'Selected user is not a manager security.',
                    ], 422);
                }
            }
    
            $site->update([
                'nama_site' => $request->nama_site,
                'kode_site' => $request->kode_site,
                'area' => $request->area,
                'alamat' => $request->alamat,
                'domain' => $request->domain,
                'status' => $request->status,
                'manager_security_id' => $request->manager_security_id,
            ]);
    
            return response()->json([
                'message' => 'Site updated successfully.',
                'data' => [
                    'id' => $site->id,
                    'nama_site' => $site->nama_site,
                    'kode_site' => $site->kode_site,
                    'super_site' => $superSite->username,
                    'manager_security' => $site->managerSecurity?->name,
                ],
            ]);
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Site $site): JsonResponse
    {
        return DB::transaction(function () use ($site) {
    
            if ($site->superSite) {
                $site->superSite->delete();
            }
    
            $site->delete();
    
            return response()->json([
                'message' => 'Site deleted successfully.',
            ]);
        });
    }
}
