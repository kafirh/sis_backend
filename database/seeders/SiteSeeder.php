<?php

namespace Database\Seeders;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superSite = User::where('username', 'supersite')->first();
        $managerSecurity = User::where('username', 'manager_security')->first();

        Site::updateOrCreate(
            [
                'kode_site' => 'SITE001',
            ],
            [
                'nama_site' => 'Head Office',
                'area' => 'Surabaya',
                'alamat' => 'Jl. Kalianak',
                'domain' => null,
                'status' => 'active',
                'super_site_id' => $superSite?->id,
                'manager_security_id' => $managerSecurity?->id,
            ]
        );
    }
}