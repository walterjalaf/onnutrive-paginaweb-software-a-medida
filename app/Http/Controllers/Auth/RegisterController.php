<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Muestra el formulario de registro
    public function showRegistrationForm()
    {
        return view('admin.profile.create');
    }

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
    // Procesa el registro de un nuevo usuario
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'usuario' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
            'rol' => ['required', 'string', 'in:admin,user'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'usuario' => $request->usuario,
            'rol' => $request->rol,
        ]);

        return redirect('/admin/usuarios'); // Redirige al panel de admin después del registro
    }
}
