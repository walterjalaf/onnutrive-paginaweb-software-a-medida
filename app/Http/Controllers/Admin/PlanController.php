<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Importante para manejar archivos
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PlanController extends Controller
{
    // Muestra la lista de todos los planes
    public function index(): View
    {
        $planes = Plan::latest()->get(); // Obtiene los planes, los más nuevos primero
        return view('admin.planes.index', compact('planes'));
    }

    // Muestra el formulario para crear un nuevo plan
    public function create(): View
    {
        return view('admin.planes.create');
    }

    // Guarda el nuevo plan en la base de datos
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string', // <-- AÑADIR VALIDACIÓN
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ]);

        $imagePath = $request->file('image')->store('planes', 'public');

        Plan::create([
            'name' => $request->name,
            'description' => $request->description ?? ' ', // <-- AÑADIR CAMPO AL CREAR
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.planes.index')->with('success', 'Plan creado exitosamente.');
    }

    // Muestra el formulario para editar un plan existente
    public function edit(Plan $plan): View
    {
         return view('admin.planes.edit', compact('plan'));
    }

    // Actualiza el plan en la base de datos
    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string', // <-- AÑADIR VALIDACIÓN
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ]);

        $plan->name = $request->name;
        $plan->description = $request->description  ?? ' '; // <-- AÑADIR CAMPO AL ACTUALIZAR

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($plan->image_path);
            $plan->image_path = $request->file('image')->store('planes', 'public');
        }

        $plan->save();

        return redirect()->route('admin.planes.index')->with('success', 'Plan actualizado exitosamente.');
    }

    // Elimina un plan (Soft Delete)
    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->delete(); // Realiza un Soft Delete, los clics no se tocan.

        // Ya no borramos la imagen para poder restaurar el plan en el futuro.
        return redirect()->route('admin.planes.index')->with('success', 'Plan movido a la papelera exitosamente.');
    }
}
