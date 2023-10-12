<?php

namespace App\Imports;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductsImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading, WithValidation
{
    public $brands;

    public function __construct()
    {
        $this->brands = Brand::pluck('id', 'name');
    }
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        /**
         * si la api STORE tiene algún funcionamiento extra reservado para el back, tendremos q invocarla desde aqui
         * y no solamente crear el registro e incertarlo directo.
         */
        return new Product([
            'brand_id' => $this->brands[$row['nombre_marca']],
            'name' => $row['nombre_producto'],
            'price' => $row['precio'],
            'concept' => $row['concepto'],
            'ingredients' => $row['ingredientes'],
            'keywords' => $row['palabras_clave'],
            'last_message' => $row['ultimo_mensaje'],
            'subbrand' => $row['sub_marca'],
        ]);
    }

    public function rules(): array
    {
        return [
            // Above is alias for as it always validates in batches
            '*.nombre_marca' => [
                'required', 'string', 'max:100',
                Rule::exists('brands', 'name')->whereNull('deleted_at'),
            ],
            'nombre_producto' => ['required', 'string', 'max:100'], // Rule::unique('products', 'name')->whereNull('deleted_at')],
            'precio' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'], 'min:0',
            'concepto' => ['sometimes', 'string', 'max:255'],
            'ingredientes' => ['sometimes', 'string', 'max:255'],
            'palabras_clave' => ['sometimes', 'string', 'max:255'],
            'ultimo_mensaje' => ['sometimes', 'string', 'max:255'],
            'sub_marca' => ['sometimes', 'string', 'max:100'],
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }
}
