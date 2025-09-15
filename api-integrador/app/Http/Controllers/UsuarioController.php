<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        return response()->json(Usuario::all());
    }

    public function show($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['message' => 'Usuário não encontrado'], 404);
        }
        return response()->json($usuario);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:200',
            'email' => 'required|email|max:200',
            'senha' => 'required|string|max:200',
            'foto_perfil' => 'nullable|string|max:255',
            'endereco' => 'nullable|string|max:255',
            'apelido' => 'nullable|string|max:100',
            'preferencia_nome_apelido' => 'in:nome,apelido'
        ]);

        $usuario = Usuario::create($data);
        return response()->json($usuario, 201);
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['message' => 'Usuário não encontrado'], 404);
        }

        $data = $request->validate([
            'nome' => 'sometimes|string|max:200',
            'email' => 'sometimes|email|max:200',
            'senha' => 'sometimes|string|max:200',
            'foto_perfil' => 'nullable|string|max:255',
            'endereco' => 'nullable|string|max:255',
            'apelido' => 'nullable|string|max:100',
            'preferencia_nome_apelido' => 'in:nome,apelido'
        ]);

        $usuario->update($data);
        return response()->json($usuario);
    }

    public function destroy($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['message' => 'Usuário não encontrado'], 404);
        }
        $usuario->delete();
        return response()->json(['message' => 'Usuário excluído com sucesso']);
    }
}
