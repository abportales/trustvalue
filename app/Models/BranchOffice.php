<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BranchOffice extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $with = ['region'];

    /**
     * Si se especifica la region, solo regresa las sucursales pertenecientes 
     */
    static function byRegion(array $data)
    {
        if (array_key_exists('region_id', $data)) {
            $region = Region::find($data['region_id']);
            return $region->branch_offices()->paginate(50);
        } else {
            return BranchOffice::paginate(50);
        }
    }

    /**
     * Get all of the users for the BranchOffice
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the region that owns the BranchOffice
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get all of the laboral_attendances for the BranchOffice
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function laboral_attendances(): HasMany
    {
        return $this->hasMany(LaboralAttendance::class);
    }

    /**
     * Get all of the evidences for the BranchOffice
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class);
    }

    /**
     * Get all of the simulators for the BranchOffice
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function simulators(): HasMany
    {
        return $this->hasMany(Simulator::class);
    }
}
