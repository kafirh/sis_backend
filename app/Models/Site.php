<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_site',
    'kode_site',
    'area',
    'alamat',
    'domain',
    'status',
    'super_site_id',
    'manager_security_id',
])]
#[Hidden(['deleted_at'])]
class Site extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * User dengan role Super Site.
     */
    public function superSite()
    {
        return $this->belongsTo(User::class, 'super_site_id');
    }

    /**
     * User dengan role Manager Security.
     */
    public function managerSecurity()
    {
        return $this->belongsTo(User::class, 'manager_security_id');
    }
}