<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatController extends Controller
{
   
    public function index(Request $request)
    {
        $limit = $request->query('limit');
        if ($limit) {
            $gatos = DB::select("SELECT * FROM gatos LIMIT ?", [$limit]);
        } else {
            $gatos = DB::select("SELECT * FROM gatos");
        }
        return response()->json($gatos);
    }

    
    public function show($id)
    {
        $gato = DB::select("SELECT * FROM gatos WHERE id = ?", [$id]);
        if (!$gato) {
            return response()->json(['error' => 'Gato no existe'], 404);
        }
        return response()->json($gato[0]);
    }

    
    public function store(Request $request)
    {
        $nombre = $request->input('nombre');
        DB::insert("INSERT INTO gatos (nombre) VALUES (?)", [$nombre]);

        
        $id = DB::getPdo()->lastInsertId();
        $nuevoGato = DB::select("SELECT * FROM gatos WHERE id = ?", [$id]);

        return response()->json($nuevoGato[0], 201);
    }

    
    public function update(Request $request, $id)
    {
        $gato = DB::select("SELECT * FROM gatos WHERE id = ?", [$id]);
        if (!$gato) {
            return response()->json(['error' => 'Gato no existe'], 404);
        }

        $nombre = $request->input('nombre');
        DB::update("UPDATE gatos SET nombre = ? WHERE id = ?", [$nombre, $id]);

        $actualizado = DB::select("SELECT * FROM gatos WHERE id = ?", [$id]);
        return response()->json($actualizado[0]);
    }

    
    public function destroy($id)
    {
        $gato = DB::select("SELECT * FROM gatos WHERE id = ?", [$id]);
        if (!$gato) {
            return response()->json(['error' => 'Gato no existe'], 404);
        }

        DB::delete("DELETE FROM gatos WHERE id = ?", [$id]);
        return response()->json(['message' => 'Gato eliminado']);
    }
}