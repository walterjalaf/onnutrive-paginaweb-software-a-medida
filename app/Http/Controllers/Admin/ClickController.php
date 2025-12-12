<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Click;

class ClickController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string', // ej: 'plan', 'pasteleria'
            'nombre' => 'required|string',
            'fecha' => 'required|date',
        ]);

        // Verificamos que el modelo y el ID existan antes de guardar el clic
        // if (!class_exists($modelClass) || !$modelClass::find($validated['id'])) {
        //     return response()->json(['status' => 'error', 'message' => 'Invalid model.'], 404);
        // }
        $click = Click::where('category', ucfirst($validated['type']))
            ->where('product', $validated['nombre'])
            ->whereDate('created_at', $validated['fecha'])
            ->first();
        if ($click) {
            $click->increment('count');
        } else {
            Click::create([
                'category' => $category = ucfirst($validated['type']),
                'product' => $validated['nombre'],
                'count' => 1,
            ]);
        }

        return response()->json(['status' => 'success'], 201);
    }
}
