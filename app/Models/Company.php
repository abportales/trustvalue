<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'companies';

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    //No va a limitar cualquier campo enviado en el request
    protected $guarded = [];

    /**
     * Get all of the branch_offices for the Company
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function branch_offices(): HasMany
    {
        return $this->hasMany(BranchOffice::class);
    }
}
