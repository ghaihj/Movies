<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeriesRequest;
use App\Http\Resources\SeriesResource;
use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeriesController extends Controller
{
    public function index()
    {
        $series = Series::paginate(10);

        return SeriesResource::collection($series);
    }

    public function store(SeriesRequest $request)
    {
        $validated = $request->validated();

        $check = Series::where('season_number', $validated['season_number'])->first();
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

            $series = Series::create($validated);

            return new SeriesResource($series);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()]);
        }
    }

    public function show(string $series_id)
    {
        $series = Series::where('id', $series_id)->first();

        if (!$series) {
            return response()->json(['message' => 'Series Not Found!'], 404);
        }

        return new SeriesResource($series);
    }

    public function update(SeriesRequest $request, string $series_id)
    {
        $validated = $request->validated();

        $series = Series::where('id', $series_id)->first();

        $check = Series::where('season_number', $validated['season_number'])->first();

        try {
            DB::beginTransaction();

            if (!$series) {
                return response()->json(['status' => 404, 'message' => 'Series Not Found!'], 404);
            }

            if ($check) {
                return response()->json(['message' => 'This Season Already Exists!']);
            }

            if ($request->hasFile('poster')) {
                $validated['poster'] = $request->file('poster')->store('/images', 'public');
            }

            if ($request->hasFile('video')) {
                $validated['video'] = $request->file('video')->store('/video', 'public');
            }

            $series->update($validated);

            DB::commit();
            return new SeriesResource($series);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()]);
        }
    }

    public function destroy(string $series_id)
    {
        $series = Series::where('id', $series_id)->first();

        if (!$series) {
            return response()->json(['status' => 404, 'message' => 'Series Not Found!'], 404);
        }

        $series->delete();

        return response()->json(['message' => 'done Delete.'], 200);
    }

    public function add_tags_to_series(Request $request, string $series_id)
    {
        $series = Series::with('tags')->where('id', $series_id)->first();

        if (!$series) {
            return response()->json(['message' => 'Series Not Found!'], 404);
        }

        $series->tags()->attach($request->tags_id);

        return response()->json(['message' => 'Done Add.'], 200);
    }

    public function get_series_tags(string $series_id)
    {
        $series = Series::with('tags')->where('id', $series_id)->first();

        if (!$series) {
            return response()->json(['message' => 'Series Not Found!'], 404);
        }

        return response()->json([$series]);
    }

    public function delete_series_tags(Request $request, string $series_id)
    {
        $series = Series::with('tags')->where('id', $series_id)->first();

        if (!$series) {
            return response()->json(['message' => 'Series Not Found!'], 404);
        }

        $series->tags()->detach($request->tags_id);

        return response()->json(['message' => 'Done Deleted.'], 200);
    }
}
