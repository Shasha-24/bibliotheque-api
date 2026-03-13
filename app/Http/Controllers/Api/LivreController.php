<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    // GET /api/livres — liste tous les livres
    public function index(): JsonResponse
    {
        $livres = Livre::all();
        return response()->json([
            'success' => true,
            'data' => $livres
        ]);
    }

    // POST /api/livres — crée un livre
    public function store(Request $request): JsonResponse
    {
        $livre = Livre::create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Livre créé avec succès',
            'data' => $livre
        ], 201);
    }

    // GET /api/livres/{id} — affiche un livre
    public function show(int $id): JsonResponse
    {
        $livre = Livre::with('exemplaires')->find($id);
        if (!$livre) {
            return response()->json([
                'success' => false,
                'message' => 'Livre introuvable'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $livre
        ]);
    }

    // PUT /api/livres/{id} — modifie un livre
    public function update(Request $request, int $id): JsonResponse
    {
        $livre = Livre::find($id);
        if (!$livre) {
            return response()->json([
                'success' => false,
                'message' => 'Livre introuvable'
            ], 404);
        }
        $livre->update($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Livre mis à jour',
            'data' => $livre
        ]);
    }

    // DELETE /api/livres/{id} — supprime un livre
    public function destroy(int $id): JsonResponse
    {
        $livre = Livre::find($id);
        if (!$livre) {
            return response()->json([
                'success' => false,
                'message' => 'Livre introuvable'
            ], 404);
        }
        $livre->delete();
        return response()->json([
            'success' => true,
            'message' => 'Livre supprimé'
        ]);
    }
}
