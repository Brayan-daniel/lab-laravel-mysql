<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use Illuminate\Http\Request;

class DogController extends Controller
{
    
    public function index(Request $request)
    {
        $limit = $request->query('limit');
        $query = Dog::query();
        if ($limit) {
            $query->limit($limit);
        }
        $dogs = $query->get();
        return response()->json($dogs);
    }

    
    public function get()
    {
        return Dog::all();
    }

    
    public function show($id)
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['error' => 'Perro no existe'], 404);
        }
        return response()->json($dog);
    }

   
    public function store(Request $request)
    {
        $dog = Dog::create($request->only('nombre'));
        return response()->json($dog, 201);
    }

    
    public function update(Request $request, $id)
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['error' => 'Perro no existe'], 404);
        }
        $dog->update($request->only('nombre'));
        return response()->json($dog);
    }

    
    public function destroy($id)
    {
        $dog = Dog::find($id);
        if (!$dog) {
            return response()->json(['error' => 'Perro no existe'], 404);
        }
        $dog->delete();
        return response()->json(['message' => 'Perro eliminado']);
    }
}