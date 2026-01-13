<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Movie; // Impor model Movie
use App\Models\MovieCategory; // Impor model MovieCategory
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MovieController extends Controller
{
    // GET /api/movies
    public function index(Request $request): JsonResponse
    {
        // Query Builder untuk filter dan sortir ()
        $query = Movie::with('category'); // Load relasi category

        // Filter berdasarkan search (judul)
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan category_id
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Sortir
        if ($request->has('sort_by') && in_array($request->sort_by, ['title', 'rating', 'release_year'])) {
            $order = $request->order === 'desc' ? 'desc' : 'asc'; // Default ascending
            $query->orderBy($request->sort_by, $order);
        }


        $movies = $query->get();

        // Tambahkan rating_class ke setiap movie jika diperlukan ()
        $moviesWithRatingClass = $movies->map(function ($movie) {
             // Karena rating_class adalah accessor, ini otomatis akan dihitung saat diakses
             $movieArray = $movie->toArray();
             $movieArray['rating_class'] = $movie->rating_class; // Ambil nilai accessor
             return $movieArray;
        });

        return response()->json([
            'success' => true,
            'message' => 'Data film berhasil diambil',
            'data' => $moviesWithRatingClass // Gunakan data yang sudah diproses
        ]);
    }

    // GET /api/movies/{id}
    public function show($id): JsonResponse
    {
        $movie = Movie::with('category')->find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        // Tambahkan rating_class ke response
        $movieArray = $movie->toArray();
        $movieArray['rating_class'] = $movie->rating_class;

        return response()->json([
            'success' => true,
            'message' => 'Detail film berhasil diambil',
            'data' => $movieArray
        ]);
    }

    // POST /api/movies
    public function store(Request $request): JsonResponse
    {
        // Validasi input
        // Pastikan field sesuai dengan struktur DB
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|numeric|min:0|max:10',
            'release_year' => 'required|integer|min:1900|max:2030',
            'category_id' => 'required|exists:movie_category,id', // Pastikan category_id valid
            'thumbnail' => 'nullable|string|max:255', // Gambar bisa opsional atau string path
        ]);

        try {
            $movie = Movie::create($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Film berhasil ditambahkan',
                'data' => $movie
            ], 201);
        } catch (\Illuminate\Database\QueryException $e) {
            // handle error 
            \Log::error('DB error on creating movie: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data film. Periksa input dan struktur database.',
                'error' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            \Log::error('Error on creating movie: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data film.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


// PUT /api/movies/{id} (atau PATCH)
public function update(Request $request, $id): JsonResponse
{
    $movie = Movie::find($id);

    if (!$movie) {
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    // Validasi input
    $validatedData = $request->validate([
        'title' => 'sometimes|required|string|max:255',
        'description' => 'sometimes|required|string',
        'rating' => 'sometimes|required|numeric|min:0|max:10',
        'release_year' => 'sometimes|required|integer|min:1900|max:2030',
        'category_id' => 'sometimes|required|exists:movie_category,id',
        'thumbnail' => 'nullable|string|max:255',
    ]);
\Log::info('Data PUT diterima oleh controller:', $request->all()); // Log semua input
\Log::info('Data hasil validasi:', $validatedData); // Log data hasil validasi
    // Gunakan $validatedData untuk update
    $movie->update($validatedData); //

    return response()->json([
        'success' => true,
        'message' => 'Film berhasil diupdate',
        'data' => $movie
    ]);
}

    // DELETE /api/movies/{id}
public function destroy($id): JsonResponse
{
    // Cari film dengan ID yang diberikan
    $movie = Movie::find($id);

    if (!$movie) {
        // Jika tidak ditemukan, kembalikan error 404
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    // Jika ditemukan, hapus hanya film tersebut
    $movie->delete(); // <-- Ini hanya menghapus satu record $movie

    return response()->json([
        'success' => true,
        'message' => 'Film berhasil dihapus',
        'data' => null
    ]);
}
}