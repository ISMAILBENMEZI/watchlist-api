<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Movies\StoreMovieRequest;
use App\Http\Requests\Movies\UpdateMovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Auth::user()->movies;

        return response()->json([
            'status' => 'success',
            'data' => MovieResource::make($movies)
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMovieRequest $request)
    {
        $movie = $request->user()->movies()->create([
            'title' => $request->title,
            'description' => $request->description,
            'genre' => $request->genre,
            'release_year' => $request->release_year,
            'status' => $request->status,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Movie created successfully',
            'data' => MovieResource::make($movie),
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        $this->authorize('view' , $movie);
        return response()->json([
            'status' => 'success',
            'data' => $movie,
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMovieRequest $request , Movie $movie)
    {
        $this->authorize('update' , $movie);
        $movie->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Movie update successfully',
            'data' => MovieResource::make($movie),
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        $this->authorize('delete',$movie);

        $movie->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Movie deleted successfully'    
        ],200);
    }
}
