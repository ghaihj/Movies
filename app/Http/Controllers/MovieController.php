<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::paginate(10);

        return MovieResource::collection($movies);
    }

    public function store(MovieRequest $request)
    {
        $validated = $request->validated();

        $check = Movie::where('season_number', $validated['season_number'])->first();
        try {
            if ($check) {
                return response()->json(['message' => 'This Season Already Exists!']);
            }

            if ($request->hasFile('poster')) {
                $validated['poster'] = $request->file('poster')->store('/images', 'public');
            }

            if ($request->hasFile('video')) {
                $validated['video'] = $request->file('video')->store('/video', 'public');
            }

            $movie = Movie::create($validated);

            return new MovieResource($movie);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()]);
        }
    }

    public function show(string $movie_id)
    {
        $movie = Movie::where('id', $movie_id)->first();

        if (!$movie) {
            return response()->json(['message' => 'Movie Not Found!'], 404);
        }

        return new MovieResource($movie);
    }

    public function update(MovieRequest $request, string $movie_id)
    {
        $validated = $request->validated();

        $movie = Movie::where('id', $movie_id)->first();

        $check = Movie::where('season_number', $validated['season_number'])->first();

        try {
            DB::beginTransaction();

            if ($check) {
                return response()->json(['message' => 'This Season Already Exists!']);
            }

            if (!$movie) {
                return response()->json(['status' => 404, 'message' => 'Movie Not Found!'], 404);
            }

            if ($request->hasFile('poster')) {
                $validated['poster'] = $request->file('poster')->store('/images', 'public');
            }

            if ($request->hasFile('video')) {
                $validated['video'] = $request->file('video')->store('/video', 'public');
            }

            $movie->update($validated);

            DB::commit();
            return new MovieResource($movie);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()]);
        }
    }

    public function destroy(string $movie_id)
    {
        $movie = Movie::where('id', $movie_id)->first();

        if (!$movie) {
            return response()->json(['status' => 404, 'message' => 'Movie Not Found!'], 404);
        }

        $movie->delete();

        return response()->json(['message' => 'done Delete.'], 200);
    }

    public function add_tags_to_movie(Request $request, string $movie_id)
    {
        $movie = Movie::with('tags')->where('id', $movie_id)->first();

        if (!$movie) {
            return response()->json(['message' => 'Movie Not Found!'], 404);
        }

        $movie->tags()->attach($request->tags_id);

        return response()->json(['message' => 'Done Add.'], 200);
    }

    public function get_movie_tags(string $movie_id)
    {
        $movie = Movie::with('tags')->where('id', $movie_id)->first();

        if (!$movie) {
            return response()->json(['message' => 'Movie Not Found!'], 404);
        }

        return response()->json([$movie]);
    }

    public function delete_movie_tags(Request $request, string $movie_id)
    {
        $movie = Movie::with('tags')->where('id', $movie_id)->first();

        if (!$movie) {
            return response()->json(['message' => 'Movie Not Found!'], 404);
        }

        $movie->tags()->detach($request->tags_id);

        return response()->json(['message' => 'Done Deleted.'], 200);
    }
}
