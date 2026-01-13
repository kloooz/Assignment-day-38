<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MovieCategory; // Impor model MovieCategory
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    // GET /api/categories
    public function index(): JsonResponse
    {
        $categories = MovieCategory::all();

        return response()->json([
            'success' => true,
            'message' => 'Data kategori berhasil diambil',
            'data' => $categories
        ]);
    }

    // GET /api/categories/{id}
    public function show($id): JsonResponse
    {
        $category = MovieCategory::with('movies')->find($id); // Load relasi movies

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori berhasil diambil',
            'data' => $category
        ]);
    }

    // POST /api/categories
    public function store(Request $request): JsonResponse
    {
        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string|max:100|unique:movie_category,name',
            'description' => 'nullable|string',
        ]);

        $category = MovieCategory::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $category
        ], 201);
    }

    // PUT /api/categories/{id} (atau PATCH)
    public function update(Request $request, $id): JsonResponse
    {
        $category = MovieCategory::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        // Validasi input
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:100|unique:movie_category,name,'.$category->id, // Exclude current record
            'description' => 'nullable|string',
        ]);

        $category->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diupdate',
            'data' => $category
        ]);
    }

    // DELETE /api/categories/{id}
    public function destroy($id): JsonResponse
    {
        $category = MovieCategory::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        // Cek apakah ada film yang terkait
        if($category->movies()->count() > 0){
             return response()->json([
                 'success' => false,
                 'message' => 'Kategori tidak bisa dihapus karena masih memiliki film terkait.',
                 'errors' => [
                     'category_id' => ['Kategori ini masih digunakan oleh satu atau lebih film.']
                 ]
             ], 400);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus',
            'data' => null
        ]);
    }
}