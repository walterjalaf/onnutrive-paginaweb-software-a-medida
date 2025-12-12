<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\User;

class ProfileController extends Controller
{
    public function index(): View
    {
        $users = User::all();
        return view('admin.usuarios', compact('users'));
    }

    public function create(): View
    {
        return view('admin.profile.create');
    }

    public function store(Request $request): RedirectResponse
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

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }
    // Muestra la vista del formulario
    public function edit(User $user): View
    {
        return view('admin.profile.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'usuario' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'rol' => ['required', 'string', 'in:admin,user'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'usuario' => $request->usuario,
            'rol' => $request->rol,
        ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
    }
    
    public function updatePasswordForm() : View
    {
        return view('admin.profile.change_password');
    }
    // Procesa el cambio de contraseña
    public function updatePassword(Request $request) : RedirectResponse
    {
        $user = Auth::user();

        // 1. Validar los datos
        $request->validate([
            'current_password' => ['required', function ($attribute, $value, $fail) use ($user) {
                if (!Hash::check($value, $user->password)) {
                    $fail('La contraseña actual es incorrecta.');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // 2. Actualizar la contraseña en la base de datos
        $user->password = Hash::make($request->password);
        $user->save();
        
        // 3. Redirigir con un mensaje de éxito
        return back()->with('success', '¡Contraseña actualizada exitosamente!');
    }

    // Elimina un usuario
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
    }
}
