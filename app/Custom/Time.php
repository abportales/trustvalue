<?php

namespace App\Custom;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class Time
{
    /**
     * Método para obtener la hora, ya sea que sean capturada por el front y enviada, o en caso contrario
     * donde la obtenemos de un tercero para que pueda estar estandarizada y no dependa de las horas de los servidores
     * @param ?string $string_time debera tener el formato: Y-m-d H:i:s, ya validado previamente desde el request || null
     * @return timestamp
     */
    static function getTime(?string $string_time)
    {
        if (isset($string_time)) {
            // Si el string viene desde el front
            return Carbon::createFromFormat('Y-m-d H:i:s', $string_time);
        }

        try {
            // Intentamos obtener hora desde la API externa
            $response = Http::timeout(3)->get('http://worldtimeapi.org/api/timezone/America/Mexico_City');

            if ($response->successful() && isset($response['unixtime'])) {
                $hour = date("Y-m-d H:i:s", $response['unixtime']);
                return Carbon::createFromFormat('Y-m-d H:i:s', $hour);
            }

            // Si la API no devuelve 'unixtime' válido, usamos fallback
            return Carbon::now('America/Mexico_City');
        } catch (\Exception $e) {
            // Si la petición falla por timeout, DNS, etc.
            return Carbon::now('America/Mexico_City');
        }
    }
}
