<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Plan; 
use App\Models\Snack; 
use App\Models\Budin; 
use App\Models\Postre; 

class LandingController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function about(): View
    {
        return view('sobre-nosotros');
    }

    public function viandasEmpresas(): View
    {
        return view('viandas-empresas');
    }

    public function eventos(): View
    {
        return view('eventos-empresas');
    }

    public function planes(): View
    {
        $planes = Plan::latest()->get();

        $planesParaJs = $planes->map(function ($plan) {
            // 1. Construimos el mensaje de WhatsApp detallado
            $whatsappMessage = "Hola Onnutrive, quisiera consultar por el siguiente \n\n";
            $whatsappMessage .= "*Plan:* " . $plan->name;

            // 2. Creamos la URL completa, codificando el mensaje
            $wspUrl = 'https://wa.me/542645820093?text=' . urlencode($whatsappMessage);
            
            // 3. Devolvemos el array con la nueva URL de WhatsApp
            return [
                'id' => $plan->id,
                'nombre' => $plan->name,
                'description' => $plan->description,
                'img' => asset('storage/' . $plan->image_path),
                'wsp' => $wspUrl, // <-- ¡La URL ahora es mucho más potente!
            ];
        });

        return view('planes', ['planes' => $planesParaJs]);
    }
    
public function snacks(): View
    {
        $snacks = Snack::latest()->get();

        $snacksParaJs = $snacks->map(function ($snack) {
            // 1. Construimos el mensaje de WhatsApp detallado
            $whatsappMessage = "Hola Onnutrive, quisiera consultar por el siguiente \n\n";
            $whatsappMessage .= "*Snack:* " . $snack->name;

            // 2. Creamos la URL completa, codificando el mensaje
            $wspUrl = 'https://wa.me/542645820093?text=' . urlencode($whatsappMessage);
            
            // 3. Devolvemos el array con la nueva URL de WhatsApp
            return [
                'id' => $snack->id,
                'nombre' => $snack->name,
                'description' => $snack->description,
                'img' => asset('storage/' . $snack->image_path),
                'wsp' => $wspUrl, // <-- ¡La URL ahora es mucho más potente!
            ];
        });

        return view('snacks', ['snacks' => $snacksParaJs]);
    }
public function budines(): View
    {
        $budines = Budin::latest()->get();

        $budinesParaJs = $budines->map(function ($budin) {
            // 1. Construimos el mensaje de WhatsApp detallado
            $whatsappMessage = "Hola Onnutrive, quisiera consultar por el siguiente \n\n";
            $whatsappMessage .= "*Budín:* " . $budin->name;

            // 2. Creamos la URL completa, codificando el mensaje
            $wspUrl = 'https://wa.me/542645820093?text=' . urlencode($whatsappMessage);
            
            // 3. Devolvemos el array con la nueva URL de WhatsApp
            return [
                'id' => $budin->id,
                'nombre' => $budin->name,
                'description' => $budin->description,
                'img' => asset('storage/' . $budin->image_path),
                'wsp' => $wspUrl, // <-- ¡La URL ahora es mucho más potente!
            ];
        });

        return view('budines', ['budines' => $budinesParaJs]);
    }

public function postres(): View
    {
        $postres = Postre::latest()->get();

        $postresParaJs = $postres->map(function ($postre) {
            // 1. Construimos el mensaje de WhatsApp detallado
            $whatsappMessage = "Hola Onnutrive, quisiera consultar por el siguiente\n\n";
            $whatsappMessage .= "*Postre:* " . $postre->name;

            // 2. Creamos la URL completa, codificando el mensaje
            $wspUrl = 'https://wa.me/542645820093?text=' . urlencode($whatsappMessage);
            
            // 3. Devolvemos el array con la nueva URL de WhatsApp
            return [
                'id' => $postre->id,
                'nombre' => $postre->name,
                'description' => $postre->description,
                'img' => asset('storage/' . $postre->image_path),
                'wsp' => $wspUrl, // <-- ¡La URL ahora es mucho más potente!
            ];
        });

        return view('postres', ['postres' => $postresParaJs]);
    }

public function pasteleria(): View
    {
        // Aplicamos la misma lógica para pastelería
        $pasteles = Pasteleria::latest()->get();

        $pastelesParaJs = $pasteles->map(function ($pastel) {
            $whatsappMessage = "Hola Onnutrive, quisiera consultar por el siguiente producto de pastelería:\n\n";
            $whatsappMessage .= "*Producto:* " . $pastel->name;

            $wspUrl = 'https://wa.me/542645820093?text=' . urlencode($whatsappMessage);
            
            return [
                'id' => $pastel->id,
                'nombre' => $pastel->name,
                'description' => $pastel->description,
                'img' => asset('storage/' . $pastel->image_path),
                'wsp' => $wspUrl,
            ];
        });

        // ¡IMPORTANTE! Asegúrate de tener una vista para pastelería
        // return view('pasteleria.publica', ['pasteles' => $pastelesParaJs]);
        // Por ahora, solo devolvemos la vista estática que tenías
        return view('pasteleria.pasteleria', ['pasteles' => $pastelesParaJs]);
    }

    public function viandas(): View
    {
        return view('viandas');
    }
}
