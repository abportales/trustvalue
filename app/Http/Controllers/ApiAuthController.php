<?php

namespace App\Http\Controllers;

use App\Custom\HandleResponse;
use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ApiAuthController extends Controller
{
    /**
     * En el AuthRequest se valida que el corteo exista en la DB
     */
    public function login(AuthRequest $request)
    {
        $title = 'Login v23.9.3';
        if (Auth::attempt($request->except('key_phone'))) {
            $user = Auth::user();
            //enviamos solamente el valor del arreglo (y no el arreglo asociativo)
            $user->assertKeyPhone($request->only('key_phone')['key_phone']);
            $token = $user->createToken('AccessTokenMC')->plainTextToken;
            //obtenemos el nombre del rol de la primera posición que retorna el arreglo, si no existe regresamos el error.
            $role = data_get($user->getRoleNames(), '0', 'El usuario no tiene un rol asignado.');
            // $user->getRoleNames()[0];
            return response()->json([
                'status' => 1,
                'title' => $title,
                'message' => 'Autenticación exitosa',
                'bearer_token' => $token,
                'role' => $role,
                'profile' => $user,
            ], Response::HTTP_OK);
        } else {
            return HandleResponse::authFailJson($title);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => 1,
            'title' => 'Cerrar sesión v23.9.1',
            'msg' => "{$request->user()->name} cerró sesión correctamente.",
        ], Response::HTTP_OK);
    }
}
