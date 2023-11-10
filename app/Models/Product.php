<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use App\Custom\File;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['image'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $with = ['brand'];

    protected const PATH = 'products';

    /**
     * Si se especifica la marca, solo regresa las productos pertenecientes 
     * Si se especifica la compañia, recorre todas sus marcas y retorna todos los productos.
     */
    static function indexModel(array $data, string $title)
    {
        $user = request()->user();

        if (!$user->isAdmin) { //es un empleado, tenemos que filtrar solo los productos que tiene asignados
            if (isset($user->branch_office)) { //es un promotor
                return $user->branch_office->region->brand->products()->paginate();
            }
            if (isset($user->region)) { // mercaderista o supervisor de 1 region
                return $user->region->brand->products()->paginate();
            }
            if (isset($user->brand)) { //supervisor de varias regiones
                return $user->brand->products()->paginate();
            }
            ErrorRequest::genericErrors(['El empleado no tiene asignada ninguna sucursal, region o marca y no puede consultar productos'], $title);
        } else {
            if (array_key_exists('brand_id', $data)) {
                $brand = Brand::find($data['brand_id']);
                return $brand->products()->paginate(50);
            }
            if (array_key_exists('company_id', $data)) {
                $products = collect();
                $company = Company::find($data['company_id']);
                $company->brands()->each(function ($brand) use (&$products) {
                    $products->add($brand->products);
                });
                return $products->collapse()->paginate(50);
            } else {
                return Product::paginate(50);
            }
        }
    }

    /**
     * crea un nuevo producto con su imagen
     */
    static function storeModel(array $data): Product
    {
        $path = self::PATH . '/' . $data['brand_id'];

        $product = new Product($data);
        $product->image = File::createFileWithOriginalName($data['image'], '', $path);
        $product->save();
        return $product;
    }

    /**
     * actualiza un producto con su imagen
     */
    function updateModel(array $data, array &$msg): Product
    {
        $this->fill($data);
        if (array_key_exists('image', $data)) {
            $path = self::PATH . '/' . $data['brand_id'];
            $this->image = File::replace_fileWithOriginalName($data['image'], '', $path, $this->image, $msg);
        }
        $this->save();
        $this->unsetRelations();
        return $this;
    }

    /**
     * actualiza un producto con su imagen
     */
    function deleteModel(array &$msg)
    {
        $msg[] = File::deleteFile($this->image);
        $msg = array_filter($msg);
        $this->delete();
    }

    /** methods */
    /**
     * multiplica el el precio por las piezas
     */
    function giveMeTheAmountBasedOnThePieces(int $pieces): float
    {
        return $this->price * $pieces;
    }
    /**
     * divide el monto entre el costo del producto
     */
    function giveMeThePiecesBasedOnTheAmount(int $amount): float
    {
        return $amount / $this->price;
    }
    /**
     * Get the brand that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * The simulators that belong to the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function simulators(): BelongsToMany
    {
        return $this->belongsToMany(Simulator::class)->withPivot('amount', 'pieces');
    }
}
