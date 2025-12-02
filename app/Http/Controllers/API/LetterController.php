<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LetterController extends Controller
{
    public function index()
    {
        // plus tard : retourner la liste des lettres de l'utilisateur
        return response()->json([
            'data' => [],
        ]);
    }

    public function show(string $id)
    {
        // plus tard : récupérer une lettre par son ID
        return response()->json([
            'id'      => $id,
            'content' => 'Stub: contenu de la lettre '.$id,
        ]);
    }

    public function store(Request $request)
    {
        // plus tard : sauvegarder une nouvelle lettre
        return response()->json([
            'message' => 'Stub: création de lettre',
        ], 201);
    }

    public function destroy(string $id)
    {
        // plus tard : suppression d’une lettre
        return response()->json([
            'message' => 'Stub: suppression de la lettre '.$id,
        ]);
    }
}
