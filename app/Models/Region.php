<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Region extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $with = ['brand'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Si se especifica la marca, solo regresa las regiones pertenecientes a esa marca
     */
    static function byBrand(array $data)
    {
        if (array_key_exists('brand_id', $data)) {
            $brand = Brand::find($data['brand_id']);
            return $brand->regions()->paginate(50);
        } else {
            return Region::paginate(50);
        }
    }

    /**
     * Get the brand that owns the Region
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get all of the branch_offices for the Region
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function branch_offices(): HasMany
    {
        return $this->hasMany(BranchOffice::class);
    }

    /**
     * Get all of the users for the Region
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
