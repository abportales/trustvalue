<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $with = ['company'];

    /**
     * Si se especifica la compañia, solo regresa las marcas pertenecientes a esa compañia
     */
    static function indexWithFilters(array $data)
    {
        if (array_key_exists('company_id', $data)) {
            $company = Company::find($data['company_id']);
            return $company->brands()->paginate(50);
        } else {
            return Brand::paginate(50);
        }
    }

    /**
     * scope:
     * Buscara en sus relaciones de regiones cuales son sus sucursales y las formara en un unico arreglo.
     * tenemos que guardar todas las sucursales de cada región.
     */
    function scopeGetAllMyBranchOffices(): array
    {
        $branch_offices = [];
        foreach ($this->regions as $region) {
            foreach ($region->branch_offices as $branch_office) {
                $branch_offices[] = $branch_office->toArray();
            }
        };
        return $branch_offices;
    }

    /**
     * Get the company that owns the Brand
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get all of the regions for the Brand
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function regions(): HasMany
    {
        return $this->hasMany(Region::class);
    }

    /**
     * Get all of the users for the Brand
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all of the products for the Brand
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
