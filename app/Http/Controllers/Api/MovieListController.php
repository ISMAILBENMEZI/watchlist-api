<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Movies\AttachMoviesRequest;
use App\Http\Requests\Movies\StoreMovieListRequest;
use App\Http\Requests\Movies\UpdateMovieListRequest;
use App\Http\Resources\MovieListResource;
use App\Models\MovieList;
use Illuminate\Http\Request;

class MovieListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $lists = $request->user()->movieLists;

        return response()->json([
            'status' => 'success',
            'data' => MovieListResource::make($lists),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMovieListRequest $request)
    {
        $list = $request->user()->movieLists()->create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'List created successfully',
            'data' => MovieListResource::make($list),
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(MovieList $list)
    {
        $this->authorize('view', $list);

        return response()->json([
            'status' => 'success',
            'data' => MovieListResource::make($list),
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMovieListRequest $request, MovieList $list)
    {
        $this->authorize('update', $list);
        $list->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'List update successfully',
            'data' => $list,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MovieList $list)
    {
        $this->authorize('delete',$list);

        $list->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'List deleted successfully',
        ],200);
    }

    public function attachMovies(AttachMoviesRequest $request, MovieList $list)
    {
        $this->authorize('update' , $list);

        $list->movies()->syncWithoutDetaching($request->movies);

        return response()->json([
            'status' => 'success',
            'message' => 'Movies attached successfully',
            'data' => $list->load('movies') 
        ],200);
    }
}
