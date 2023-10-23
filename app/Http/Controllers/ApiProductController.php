<?php

namespace App\Http\Controllers;

use App\Custom\ErrorRequest;
use App\Custom\HandleResponse;
use App\Http\Requests\ImportRequest;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Imports\ProductsImport;
use App\Models\Product;
use Maatwebsite\Excel\Facades\Excel;

class ApiProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ProductRequest $request)
    {
        $title = empty($request->validated()) ? 'Gets all products v23.10.11' : 'Gets all branch offices by brand or company v23.10.11';
        $data = Product::indexModel($request->validated(), $title);
        return HandleResponse::indexJson($title, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        $data = Product::storeModel($request->validated());
        return HandleResponse::storeJson('Stores a new product v23.10.5', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        return HandleResponse::showJson('Shows a specific product v23.10.3', $product);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(ProductUpdateRequest $request, Product $product)
    {
        $msg = [];
        $data = $product->updateModel($request->validated(), $msg);
        return HandleResponse::updateJsonWithMsgs('Updates an existing product v23.10.3', $data, $msg);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        $msg = [];
        $product->deleteModel($msg);
        return HandleResponse::deleteJsonWithMsgs('Deletes a specific product v23.10.3', $product->id, $msg);
    }

    /**
     * Método que carga en memoria todos los registros del archivo de excel, en caso contrario aborta y regresa los errores
     * encontrados, en caso de que pasen todas las validaciones, pasa a guardarlo a la base de datos.
     */
    public function importProducts(ImportRequest $request)
    {
        $title = 'Import products file v23.10.5';

        try {
            Excel::import(new ProductsImport, $request->file);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            ErrorRequest::handleImportErrors($e, $title);
        }

        return HandleResponse::importJson($title);
    }
}
