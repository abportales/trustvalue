<?php

namespace App\Custom;

use App\Models\BranchOffice;

class Geolocation
{

    /**
     * Permite validar si las 2 ubicaciones estan dentro de una misma zona
     */
    static function assertItIsInTheZone(
        ?BranchOffice $branch_office,
        string $latitude,
        string $longitude,
        string $title
    ): bool {
        if (is_null($branch_office)) {
            ErrorRequest::genericErrors(['El usuario logeado no tiene una sucursal asignada, favor de contactar con el administador'], 'LaboralAttendance.geolocation');
        }
        $distance = self::getDistanceBetweenTwoCoordinates($branch_office->latitude, $branch_office->longitude, $latitude, $longitude);

        //radio permitido en metros
        $allowed_radius = config('constants.admin.allowed_radius');
        // Verificar si la distancia está dentro del radio permitido
        if ($distance > $allowed_radius) {
            ErrorRequest::genericErrors(["No se puede registrar la petición, debes estar almenos a {$allowed_radius}mts. de tu sucursal"], $title);
        }
        return true;
    }

    /**
     * Fórmula matématica para calcular la distancia entre 2 puntos tomando en cuenta la curvatura de la tierra
     */
    static function getDistanceBetweenTwoCoordinates($latitude1, $longitude1, $latitude2, $longitude2)
    {
        $theta = $longitude1 - $longitude2;
        $distance =
            (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2)))
            + (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta)));
        $distance = acos($distance);
        $distance = rad2deg($distance);
        $distance = $distance * 60 * 1.1515;
        $distance = $distance * 1609.344; //distance es en millas, lo pasamos a metros
        return (round($distance, 2));
    }
}
