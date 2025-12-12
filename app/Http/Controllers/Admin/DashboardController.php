<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Click;
use App\Models\Plan;
use App\Models\Budin;
use App\Models\Postre;
use App\Models\Snack;
use App\Models\User;

use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Agent;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->rol !== 'admin') {
            return redirect()->route('admin.marketing');
        }
        return view('admin.dashboard');
    }

    public function statistics()
    {
        $clicksUltimoAnio = Click::where('created_at', '>=', now()->subYear())->get();
        $clicksUltimoMes = Click::where('created_at', '>=', now()->subMonth())->get();

        $planes = $clicksUltimoMes->where('category', 'Plan');
        $planesConClicks = $planes->groupBy('product')->map(function ($group) {
            return [
                'category' => $group->first()->category,
                'product' => $group->first()->product,
                'count' => $group->sum('count'),
            ];
        })->sortByDesc('count');
        $budines = $clicksUltimoMes->where('category', 'Budín');
        $budinesConClicks = $budines->groupBy('product')->map(function ($group) {
            return [
                'category' => $group->first()->category,
                'product' => $group->first()->product,
                'count' => $group->sum('count'),
            ];
        })->sortByDesc('count');
        $postres = $clicksUltimoMes->where('category', 'Postre');
        $postresConClicks = $postres->groupBy('product')->map(function ($group) {
            return [
                'category' => $group->first()->category,
                'product' => $group->first()->product,
                'count' => $group->sum('count'),
            ];
        })->sortByDesc('count'); 
        $snacks = $clicksUltimoMes->where('category', 'Snack');
        $snacksConClicks = $snacks->groupBy('product')->map(function ($group) {
            return [
                'category' => $group->first()->category,
                'product' => $group->first()->product,
                'count' => $group->sum('count'),
            ];
        })->sortByDesc('count'); 

        // Inicializamos un array para los últimos 12 meses.
        $clicksPorMes = [];
        for ($i = 11; $i >= 0; $i--) {
            $mes = now()->subMonths($i)->format('Y-m');
            $clicksPorMes[$mes] = 0;
        }

        // 3. Procesamos los datos con PHP.
        foreach ($clicksUltimoAnio as $timestamp) {
            $mes = $timestamp['created_at']->format('Y-m');
            $cantidad = $timestamp['count'];
            if (isset($clicksPorMes[$mes])) {
                $clicksPorMes[$mes]+= $cantidad;
            }
        }

        $totalPlanes = Plan::count();     
        $totalBudines = Budin::count();
        $totalPostres = Postre::count();
        $totalSnacks = Snack::count();
        $totalClicks = Click::sum('count');
        $totalClicksHoy = Click::whereDate('created_at', today())->sum('count');

        return view('admin.marketing', compact(
            'planesConClicks',
            'budinesConClicks',
            'postresConClicks',
            'snacksConClicks',
            'clicksPorMes',
            
            'totalPlanes',
            'totalBudines',
            'totalPostres',
            'totalSnacks',

            'totalClicks',
            'totalClicksHoy'

        ));
    }

    public function usuarios()
    {
        $users = User::all();
        return view('admin.usuarios', compact('users'));
    }
}
