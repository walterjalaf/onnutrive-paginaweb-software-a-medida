<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Configuration\Exception;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function createExampleUser() {
        $user = User::where('email', 'email@example.com')->first();
        if (!$user) {
            User::create([
                'name' => 'admin',
                'usuario' => 'admin',
                'email' => 'email@example.com',
                'password' => 'test1234',
                'rol' => 'admin',
            ]);
        }
        return 'Usuario Creado';
    }

   

    public function index()
    {
        $users = User::all();
        foreach ($users as $user) {
            if($user->estado == 1) {
                $user->estado = true;
            } else {
                $user->estado=false;
            }
        }
        
        return response()->json([
                'data' => $users,
                'message'=>'Ok'
            ], 200);
    }


    public function store(Request $request)
    {
        if ($request->user()->rol != "admin") {
            return response()->json([
                'data' => null,
                'message'=>'No cuenta con los permisos necesarios'
            ], 200);
        }
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'usuario' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'rol' => 'required|string|in:admin,user',
                'password' => 'required|string|max:255',
            ]);
            
        } catch (ValidationException $e) {
            return response()->json([
                'data' => null,
                'message'=>'Valores incorrectos',
                'detail'=> $e,
            ], 200);
        }
        
        if ($validated) {
            return response()->json([
                'data' => User::create($validated),
                'message'=>'Usuario Creado'
            ], 200);
        } else {
            return response()->json([
                'data' => null,
                'message'=>'Error en la creación de usuario'
            ], 200);
        }
    }

    public function show(User $user)
    {
        return $user;
    }


    public function destroy($id)
    {
        try {
            $user = User::where("id",$id)->first();
            if ($user) {
                
                $user->delete();

                return response()->json([
                    'data' => null,
                    'message'=>'Usuario eliminado'
                ], 200);  
            }  else {
                throw ValidationException::withMessages([
                    'user' => __('Usuario no encontrado'),
                ]);
                return response()->json([
                    'data' => null,
                    'message'=>'Error'
                ], 200);  
            }
        } catch (Throwable $e) {
            return response()->json([
                'data' => null,
                'message'=>'Error',
                'detail' => $e
            ], 200);  
        }
    }
}

