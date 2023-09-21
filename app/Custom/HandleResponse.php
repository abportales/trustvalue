<?php

namespace App\Custom;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class HandleResponse
{
    /**
     * Estandar de respuesta para todas las api, en su modalidad index
     * @param $title titulo de la api y la version que se maneja
     * @param $data puede ser null/vacio si hay algun error, o un arreglo de información. 
     */
    public static function indexJson(string $title, $data): JsonResponse
    {
        return response()->json([
            'status' => 1,
            'title' => $title,
            'msg' => 'Successful get!',
            'data' => $data
        ], Response::HTTP_OK);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad store
     * @param $title titulo de la api y la version que se maneja
     * @param $data puede ser null/vacio si hay algun error, o un arreglo de información. 
     */
    public static function storeJson(string $title, $data): JsonResponse
    {
        $code = Response::HTTP_OK;
        $status = 0;
        $msg = 'Store failed!';

        if (!empty($data)) {
            $status = 1;
            $msg = 'Successful store!';
            $code = Response::HTTP_CREATED;
        }

        return response()->json([
            'status' => $status,
            'title' => $title,
            'msg' => $msg,
            'data' => $data
        ], $code);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad show
     * @param $title titulo de la api y la version que se maneja
     * @param $data puede ser null/vacio si hay algun error, o un arreglo de información. 
     */
    public static function showJson(string $title, $data): JsonResponse
    {
        return response()->json([
            'status' => 1,
            'title' =>  $title,
            'msg' => 'Successful get!',
            'data' => $data
        ], Response::HTTP_OK);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad update
     * @param $title titulo de la api y la version que se maneja
     * @param $data puede ser null/vacio si hay algun error, o un arreglo de información. 
     */
    public static function updateJson(string $title, $data): JsonResponse
    {
        $status = 0;
        $msg = 'Update failed!';

        if (!empty($data)) {
            $status = 1;
            $msg = 'Successful update!';
        }

        return response()->json([
            'status' => $status,
            'title' => $title,
            'msg' => $msg,
            'data' => $data
        ], Response::HTTP_OK);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad update
     * @param $title titulo de la api y la version que se maneja
     * @param $data puede ser null/vacio si hay algun error, o un arreglo de información. 
     * @param $msgs se usa cuando tenemos manejo de archivos, y tenemos que notificar si se reemplazo o no lo encontro.
     */
    public static function updateJsonWithMsgs(string $title, $data, array &$msg): JsonResponse
    {
        $code = Response::HTTP_OK;
        $status = 0;
        if (!empty($data)) {
            $status = 1;
            $msg[] = 'Successful update!';
            $code = Response::HTTP_OK;
        } else {
            $msg[] = 'Update failed!';
        }

        return response()->json([
            'status' => $status,
            'title' => $title,
            'msg' => $msg,
            'data' => $data
        ], $code);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad delete
     * @param $title titulo de la api y la version que se maneja
     * @param int $id el id del registro eliminado
     */
    public static function deleteJson(string $title, int $id): JsonResponse
    {
        return response()->json([
            'status' => 1,
            'title' => $title,
            'msg' => 'Successful delete!',
            'register_deleted' => $id
        ], Response::HTTP_OK);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad delete
     * @param $title titulo de la api y la version que se maneja
     * @param int $id el id del registro eliminado
     * @param $msgs se usa cuando tenemos manejo de archivos, y tenemos que notificar si encontro los archivos y los elimino
     */
    public static function deleteJsonWithMsgs(string $title, int $id, array $msg): JsonResponse
    {
        $msg[] = 'Successful delete!';

        return response()->json([
            'status' => 1,
            'title' => $title,
            'msg' => $msg,
            'register_deleted' => $id
        ], Response::HTTP_OK);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad import
     * @param $title titulo de la api y la version que se maneja
     */
    public static function importJson(string $title): JsonResponse
    {
        return response()->json([
            'status' => 1,
            'title' => $title,
            'msg' => 'Import successful!',
        ], Response::HTTP_OK);
    }

    /**
     * Estandar de respuesta para todas las api, en su modalidad index
     * @param $title titulo de la api y la version que se maneja
     * @param $data puede ser null/vacio si hay algun error, o un arreglo de información. 
     */
    public static function authFailJson(string $title): JsonResponse
    {
        return response()->json([
            'status' => 0,
            'title' => $title,
            'msg' => 'Fallo la autentificación (contraseña incorrecta)',
        ], Response::HTTP_UNAUTHORIZED);
    }
}
