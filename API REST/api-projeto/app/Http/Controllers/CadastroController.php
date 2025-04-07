<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class CadastroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student =  new Student;
        $student->nome = $request->nome;
        $student->curso = $request->curso;

        $student->save();

        return response()->json([
            "message" => "Estudante Cadastrado"
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $students = Student::get()->toJson(JSON_PRETTY_PRINT);
        return response($students,200);
    }

    public function exibirEstudante($id) {
        if (Student::where('id',$id)->exists()) {
            $student = Student::where('id',$id)->get()->toJson(JSON_PRETTY_PRINT);
            return response($student, 200);
        } else {
            return response()->json([
                "message" => "Student not found"
            ], 404);
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (Student::where('id', $id)->exists()) {
            $student = Student::find($id);
            $student->nome = is_null($request->nome) ? $student -> nome: $request->nome;
            $student->curso = is_null($request->curso) ? $student ->curso : $request->curso;
            $student->save();

            return response()->json([
                "message" => "Dados atualizado"
            ], 200);
        } else {
            return response()->json([
                "message" => "Estudante nao encontrado"
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(Student::where('id',$id)->exists()) {
            $student = Student::find($id);
            $student->delete();
            return response()->json([
                "message" => "Dados Apagados"
            ], 202);
        } else {
            return response()->json([
                "message" => "Estudante não encontrado"
            ], 404);
        }
    }
}
