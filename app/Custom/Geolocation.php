<?php

namespace App\Custom;

use App\Models\BranchOffice;

class Geolocation
{

    /**
     * Permite validar si las 2 ubicaciones estan dentro de una misma zona
     * @param ?BranchOffice $branch_office, sucursal donde esta asignado el usuario.
     * @param string $latitude, latitud del empleado logeado
     * @param string $longitude, longitud del empleado logeado
     * @param string $title, para mostrar errores.
     * @return bool true,w en caso de estar en la zona de la sucursal || false, en caso de estar fuera de ella
     */
    static function confirmingEmployeeIsInBranchOffice(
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
            ErrorRequest::genericErrors(["No se puede registrar la petición, debes estar al menos a {$allowed_radius}mts. de tu sucursal"], $title);
        }
        return true;
    }

    /**
     * Permite validar si las 2 ubicaciones estan dentro de una sucursal perteneciente a la región donde el empleado esta asignado.
     * @param array[BranchOffice] $branch_offices, conjunto de sucursales pertenecientes a una región
     * @param string $latitude, latitud del empleado logeado
     * @param string $longitude, longitud del empleado logeado
     * @param string $title, para mostrar errores.
     * @return ?int BranchOffice_id, la sucursal donde se encuentra el empleado. || null en caso de no estar dentro de ninguna sucursal.
     */
    static function confirmingEmployeeIsInRegion(
        array $branch_offices,
        string $latitude,
        string $longitude,
        string $title
    ): ?int {
        if (empty($branch_offices)) {
            ErrorRequest::genericErrors(['Esta región no tiene sucursales, favor de contactar con el administador'], 'LaboralAttendance.geolocation');
        }
        //radio permitido en metros
        $allowed_radius = config('constants.admin.allowed_radius');
        foreach ($branch_offices as $branch_office) {
            $distance = self::getDistanceBetweenTwoCoordinates($branch_office['latitude'], $branch_office['longitude'], $latitude, $longitude);
            if ($distance < $allowed_radius) {
                return $branch_office['id'];
            }
        }
        // si no salio en el ciclo anterior, es porque no esta dentro de ninguna sucursal válida de esa region y abortara la ejecución
        ErrorRequest::genericErrors(["No se puede registrar la petición, debes estar al menos a {$allowed_radius}mts. de una sucursal perteneciente a tu región/marca"], $title);
        return 0;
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
