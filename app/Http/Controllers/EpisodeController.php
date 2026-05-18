<?php

namespace App\Http\Controllers;

use App\Http\Resources\EpisodeResource;
use App\Models\Episode;
use App\Models\Series;
use Illuminate\Http\Request;

class EpisodeController extends Controller
{
    public function index()
    {
        $episodes = Episode::paginate(10);

        return EpisodeResource::collection($episodes);
    }

    public function store(Request $request, string $series_id)
    {
        try {
            if (!Series::where('id', $series_id)->first()) {
                return response()->json(['status' => 404, 'message' => 'Series Not Found!'], 404);
            }

            if (Episode::where('episode_number', $request->episode_number)->where('series_id', $request->series_id)->exists()) {
                return response()->json(['message' => 'This Episode Already Exists For This Series!']);
            }

            $validate = $request->validate([
                'episode_number' => 'required | int',
                'video' => 'required | mimes:mp4,mkv,mov,avi,wmv',
            ]);

            $validate['series_id'] = Series::where('id', $series_id)->first()->id;

            $episode = Episode::create($validate);

            return new EpisodeResource($episode);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()]);
        }
    }

    public function show(string $episode_id)
    {
        $episode = Episode::with('series')->where('id', $episode_id)->first();

        if (!$episode) {
            return response()->json(['message' => 'Episode Not Found!'], 404);
        }

        return new EpisodeResource($episode);
    }

    public function update(Request $request,string $series_id ,string $episode_id)
    {
        $episode = Episode::where('id', $episode_id)->first();

        if (!$episode) {
            return response()->json(['status' => 404, 'message' => 'Episode Not Found!'], 404);
        }

        if (Episode::where('episode_number', $request->episode_number)->where('series_id', $request->series_id)->exists()) {
            return response()->json(['message' => 'This Episode Already Exists For This Series!']);
        }

        $validate = $request->validate([
            'episode_number' => 'required | int',
            'video' => 'required | mimes:mp4,mkv,mov,avi,wmv',
        ]);

        $episode->update($validate);

        return new EpisodeResource($episode);
    }

    public function destroy(string $episode_id)
    {
        $episode = Episode::where('id', $episode_id)->first();

        if (!$episode) {
            return response()->json(['status' => 404, 'message' => 'Episode Not Found!'], 404);
        }

        $episode->delete();

        return response()->json(['message' => 'Done Delete.'], 200);
    }
}
