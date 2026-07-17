<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgramasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //enviar datos a una listar los programas
        $oferta = [
            ['nombre' => 'Analisis y desarrollo de software'],
            ['nombre' => 'Gestion de mercados'],
            ['nombre' => 'Redes y cableado'],
            ['nombre' => 'Gestion contable y financiera'],
            ['nombre' => 'Gestion de recursos humanos'],
            ['nombre' => 'Gestion de proyectos'],
            ['nombre' => 'Gestion de calidad'],
            ['nombre' => 'Gestion de seguridad y salud en el trabajo']
        ];

        return view('programas/programas', ['programas' => $oferta]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
