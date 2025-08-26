<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;


class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $materiales = Material::all();
        return view('materiales.index', ['materiales' => $materiales]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('materiales.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $material = new Material([
            'nombre' => $request->get('nombreFormControl'),
            'descripcion' => $request->get('descripcionFormControl'),
            'tipo' => $request->get('tipoFormControl')
        ]);
        $material->save();
        return redirect(route('materiales.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function show(string $id)
    {
        $material = Material::findOrFail($id);
        return view('materiales.show', ['material' => $material]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function edit(string $id)
    {
        $material = Material::findOrFail($id);
        return view('materiales.edit', ['material' => $material]);
    } // <- Este corchete de cierre estaba faltando.

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $id)
    {
        $material = Material::findOrFail($id);
        $material->nombre = $request->nombreFormControl;
        $material->descripcion = $request->descripcionFormControl;
        $material->tipo = $request->tipoFormControl;
        $material->save();
        return redirect()->route('materiales.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        $material = Material::findOrFail($id);
        $material->delete();
        return redirect()->route('materiales.index');
    }
}