<?php

namespace App\Custom;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class Queries
{
    /************************************************************** Generic Scopes */
    /**
     * illuminate\database\eloquent\builder
     */
    static function betweenDates(Builder &$query, array $data, string $field_to_compare)
    {
        if (!array_key_exists('start_date', $data) && !array_key_exists('end_date', $data)) return;
        $start_date_zero = null;
        $end_date_overloaded = null;
        if (array_key_exists('start_date', $data)) {
            //asignamos la primer hora posible del día [00:00:00]
            $start_date_zero = Carbon::createFromFormat('Y-m-d', $data['start_date'])->setTimeFromTimeString('00:00:00');
        }
        if (array_key_exists('end_date', $data)) {
            //asignamos la ultima hora posible del dia [23:59:59]
            $end_date_overloaded = Carbon::createFromFormat('Y-m-d', $data['end_date'])->setTimeFromTimeString('23:59:59');
        }
        if (isset($start_date_zero) && isset($end_date_overloaded)) {
            $query->whereBetween($field_to_compare, [$start_date_zero, $end_date_overloaded]);
        } else if (isset($start_date_zero)) {
            $query->where($field_to_compare, '>=', $start_date_zero);
        } else if (isset($end_date_overloaded)) {
            $query->where($field_to_compare, '<=', $end_date_overloaded);
        }
    }
}
