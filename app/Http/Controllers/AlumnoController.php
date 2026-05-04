<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use Illuminate\Support\Facades\Hash;

class AlumnoController extends Controller
{

    public function getAll(){
        return Alumno::all();
    }

    public function getById($id){
        $alumno = Alumno::find($id);
        if (!$alumno) {
            return response()->json(['error' => 'Alumno no encontrado'], 404);
        }
        return $alumno;
    }

    public function create(Request $request){
        $request->validate([
            'nombre' => 'required|max:32',
            'telefono' => 'nullable|max:16',
            'edad' => 'nullable|integer',
            'password' => 'required|max:64',
            'email' => 'required|email|unique:alumnos',
            'sexo' => 'nullable'
        ]);

        $alumno = Alumno::create([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'edad' => $request->edad,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'sexo' => $request->sexo
        ]);
        return response()->json($alumno, 201);
    }

    public function update(Request $request, $id){
    
        $alumno = Alumno::find($id);
        if (!$alumno) {
            return response()->json(['error' => 'Alumno no encontrado'], 404);
        }
        $request->validate([
            'nombre' => 'required|max:32',
            'telefono' => 'nullable|max:16',
            'edad' => 'nullable|integer',
            'password' => 'required|max:64',
            'email' => 'required|email|unique:alumnos,email,' . $id,
            'sexo' => 'nullable'
        ]);

        $data = $request->only([
            'nombre',
            'telefono',
            'edad',
            'password',
            'email',
            'sexo'
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $alumno->update($data);
        return response()->json($alumno);

    }

    public function delete($id){
        $alumno = Alumno::find($id);
        if (!$alumno) {
            return response()->json(['error' => 'Alumno no encontrado'], 404);
        }
        $alumno->delete();
        return response()->json(['message' => 'Alumno eliminado'], 200);
    }
}
