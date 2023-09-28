<?php

namespace App\Models;

use App\Custom\File;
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

    //No va a limitar ningun campo en las acciones fill/update/new
    protected $guarded = ['image'];

    protected const PATH = 'companies';

    /**
     * Store
     * Crea un nuevo registro y verifica que archivo viene en el request para almacenarlo
     */
    static function storeModel(array $data): Company
    {
        $company = new Company($data);
        if (array_key_exists('image', $data)) {
            $company->image = File::createFile($data['image'], '', $company->name, self::PATH);
        }
        $company->save();
        return $company;
    }

    /**
     * Update
     * Actualiza un registro y verifica si el archivo debe ser reemplazado.
     */
    function updateModel(array $data, array &$msg): Company
    {
        $this->fill($data);
        if (array_key_exists('image', $data)) {
            $this->image = File::replace_file($data['image'], '', $this->name, self::PATH, $this->image, $msg);
        }
        $this->save();
        return $this;
    }

    /**
     * Elimina la evidencia y los archivos relacionados.
     */
    function deleteModel(array &$msg): void
    {
        $msg[] = File::deleteFile($this->image);
        $msg = array_filter($msg);
        $this->delete();
    }

    /**
     * Get all of the brands for the Company
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }
}
