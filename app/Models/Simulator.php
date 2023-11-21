<?php

namespace App\Models;

use App\Custom\ErrorRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Simulator extends Model
{
    use HasFactory, SoftDeletes;

    protected $with = ['products', 'branch_office'];

    protected $guarded = [];

    protected $hidden = [
        'deleted_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_pieces' => 'decimal:2',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];


    /**
     * index, 2 versiones si es empleado le muestra el simulador de la tienda donde hizo su ultimo check-in
     * si es admin le muestra todos los simuladores
     */
    static function indexModel(User $user)
    {
        if ($user->isAdmin) {
            return Simulator::paginate(50);
        } else {
            $branch_office_id = $user->getBranchOfficeBasedOnLastCheckIn();
            return Simulator::where('branch_office_id', $branch_office_id)->first() ?? [];
        }
    }

    /**
     * Se crea la relacion many-to-many entre simulador y productos, se verifica que los productos sean de la misma
     * marca que se esta asignando en la sucursal y se hacen los calculos de piezas/monto dependiendo de cual fue
     * compartido en el request
     */
    static function storeModel(Collection $data)
    {
        return DB::transaction(function () use ($data) {
            $simulator = Simulator::create($data->only('branch_office_id')->toArray());
            if ($data->has('total_amount')) {
                $simulator->branch_office->region->brand->products()->each(function ($product) use (&$simulator) {
                    $simulator->products()->attach([
                        $product->id => ['amount' => 0.0, 'pieces' => 0.0]
                    ]);
                });
                $simulator->total_amount = $data['total_amount'];
            } else {
                //usaremos para que se recorran las 2 listas de productos al mismo tiempo (la del request y la de la DB)
                $iterator = 0;
                // recuperamos la lista de productos del request          
                $products_id = array_column($data['products'], 'id');
                $products = $data['products'];
                Product::whereIn('id', $products_id)->each(function ($productInDB) use ($simulator, $products, &$iterator) {
                    //validar si el producto y la sucursal son de la misma marca
                    if ($productInDB->brand->id != $simulator->branch_office->region->brand->id) {
                        ErrorRequest::genericErrors(["El producto: {$productInDB->name}, con id[{$productInDB->id}] no tiene la misma marca de la sucursal {$simulator->branch_office->name}"], 'simulator.store');
                    }
                    //que no vengan ambos campos en 0
                    if ($products[$iterator]['amount'] == 0 && $products[$iterator]['pieces'] == 0) {
                        ErrorRequest::genericErrors(["El producto: {$productInDB->name}, con id[{$productInDB->id}] no debe ser enviado con las piezas y el monto en 0."], 'simulator.store');
                    }
                    //seteamos los valores de la cantidad o piezas según cual nos dieron
                    $amount = ($products[$iterator]['amount'] == 0) ? $productInDB->giveMeTheAmountBasedOnThePieces($products[$iterator]['pieces']) : $products[$iterator]['amount'];
                    $pieces = ($products[$iterator]['pieces'] == 0) ? $productInDB->giveMeThePiecesBasedOnTheAmount($products[$iterator]['amount']) : $products[$iterator]['pieces'];
                    $simulator->products()->attach([
                        $products[$iterator]['id'] => ['amount' => $amount, 'pieces' => $pieces]
                    ]);
                    $iterator++;
                });
                //recorremos la relacion de productos con los valores de la tabla pivote y los almacenamos en el simulador
                $simulator->products()->withPivot('amount', 'pieces')->each(function ($product) use (&$simulator) {
                    $simulator->total_amount += $product->pivot->amount;
                    $simulator->total_pieces += $product->pivot->pieces;
                });
            }
            $simulator->save();
            return $simulator;
        });
    }

    /**
     * actualiza el simulador
     */
    function updateModel(Collection $data)
    {
        return DB::transaction(function () use ($data) {
            if ($data->has('total_amount')) {
                $this->total_amount = $data['total_amount'];
                $this->total_pieces = null;
                $this->products()->detach();
                $this->branch_office->region->brand->products()->each(function ($product) {
                    $this->products()->attach([
                        $product->id => ['amount' => 0.0, 'pieces' => 0.0]
                    ]);
                });
            } else {
                //usaremos para que se recorran las 2 listas de productos al mismo tiempo (la del request y la de la DB)
                $iterator = 0;
                //inicializamos los valores en 0 porque pueden venir con basura de if superior
                $this->total_amount = 0;
                $this->total_pieces = 0;
                // recuperamos la lista de productos del request          
                $products_id = array_column($data['products'], 'id');
                $products = $data['products'];
                //limpiamos las relaciones porque se van a crear nuevas
                $this->products()->detach();
                Product::whereIn('id', $products_id)->each(function ($productInDB) use ($products, &$iterator) {
                    //validar si el producto y la sucursal son de la misma marca
                    if ($productInDB->brand->id != $this->branch_office->region->brand->id) {
                        ErrorRequest::genericErrors(["El producto: {$productInDB->name}, con id[{$productInDB->id}] no tiene la misma marca de la sucursal {$this->branch_office->name}"], 'simulator.store');
                    }
                    //que no vengan ambos campos en 0
                    if ($products[$iterator]['amount'] == 0 && $products[$iterator]['pieces'] == 0) {
                        ErrorRequest::genericErrors(["El producto: {$productInDB->name}, con id[{$productInDB->id}] no debe ser enviado con las piezas y el monto en 0."], 'simulator.store');
                    }
                    //seteamos los valores de la cantidad o piezas según cual nos dieron
                    $amount = ($products[$iterator]['amount'] == 0) ? $productInDB->giveMeTheAmountBasedOnThePieces($products[$iterator]['pieces']) : $products[$iterator]['amount'];
                    $pieces = ($products[$iterator]['pieces'] == 0) ? $productInDB->giveMeThePiecesBasedOnTheAmount($products[$iterator]['amount']) : $products[$iterator]['pieces'];
                    $this->products()->attach([
                        $products[$iterator]['id'] => ['amount' => $amount, 'pieces' => $pieces]
                    ]);
                    $iterator++;
                });
                //recorremos la relacion de productos con los valores de la tabla pivote y los almacenamos en el simulador
                $this->products()->withPivot('amount', 'pieces')->each(function ($product) use (&$simulator) {
                    $this->total_amount += $product->pivot->amount;
                    $this->total_pieces += $product->pivot->pieces;
                });
            }
            $this->save();
            $this->unsetRelations();
            return $this;
        });
    }

    /**
     * Get the branch_office that owns the Simulator
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch_office(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class);
    }
    /**
     * The products that belong to the Simulator
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('amount', 'pieces');
    }
}
