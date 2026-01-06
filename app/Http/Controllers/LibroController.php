<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Listar
        $libros = DB::select('
        SELECT p.id, l.id as libro_id, l.titulo, l.cant_pagina, l.gestion, p.fecha fecha_prestamo, u.name
        FROM libros l
        LEFT JOIN prestamos p ON l.id = p.libro_id
        LEFT JOIN usuarios u ON p.usuario_id = u.id
        ');

        return view("libro.lista", compact("libros"));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mostrar un Form de creación
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Guardar en BD
        DB::insert("INSERT INTO libros (titulo, cant_pagina, gestion) values ('$request->titulo', $request->cant_pagina, '$request->gestion')");
        return redirect("/libro");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Mostrar
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // mostrar un form de edición
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Modificar en BD
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Eliminar de la BD
    }

    public function funPrestarLibro($id_libro){
        $libro = DB::select("SELECT * FROM libros where id = $id_libro");
        $usuarios = DB::select("SELECT * FROM usuarios");

        return view("libro.prestamo", compact("libro", "usuarios"));
    }

    public function funPrestarLibroBD($id_libro, Request $request){
        DB::insert("INSERT INTO prestamos (libro_id, usuario_id, fecha) values ($id_libro, $request->usuario_id, NOW())");
        return redirect("/libro");
    }
}
