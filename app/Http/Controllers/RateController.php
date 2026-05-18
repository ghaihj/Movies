<?php

namespace App\Http\Controllers;

use App\Http\Resources\EpisodeResource;
use App\Http\Resources\MovieResource;
use App\Http\Resources\SeriesResource;
use App\Models\Episode;
use App\Models\EpisodeRate;
use App\Models\Movie;
use App\Models\MovieRate;
use App\Models\Series;
use App\Models\SeriesRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RateController extends Controller
{
    public function add_rates_to_movie(Request $request, string $movie_id)
    {
        if (!Movie::where('id', $movie_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Movie Not Found!'], 404);
        }

        $user_id = Auth::user()->id;

        $validate = $request->validate([
            'comment' => 'required | string',
            'rate' => 'required | max: 5.00',
        ]);

        $validate['user_id'] = $user_id;

        $validate['movie_id'] = Movie::where('id', $movie_id)->first()->id;

        MovieRate::create($validate);

        return response()->json(['message' => 'Done Add.'], 200);
    }

    public function get_rates_from_movie(string $movie_id)
    {
        $movie = Movie::where('id', $movie_id)->first();

        if (!$movie) {
            return response()->json(['status' => 404, 'message' => 'Movie Not Found!'], 404);
        }

        $movie_rates = MovieRate::paginate(10);

        return response()->json(['movie' => new MovieResource($movie), 'movie_rates' => $movie_rates], 200);
    }

    public function update_rates_movies(Request $request, string $rate_id, string $movie_id)
    {
        if (!Movie::where('id', $movie_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Movie Not Found!'], 404);
        }

        $rate = MovieRate::where('id', $rate_id)->first();

        if (!$rate) {
            return response()->json(['status' => 404, 'message' => 'Rate Not Found!'], 404);
        }

        $user_id = Auth::user()->id;

        $validate = $request->validate([
            'comment' => 'required | string',
            'rate' => 'required | max: 5.00',
        ]);

        $validate['user_id'] = $user_id;

        $validate['movie_id'] = Movie::where('id', $movie_id)->first()->id;

        $rate->update($validate);

        return response()->json(['message' => 'Done Update.'], 200);
    }

    public function delete_rate_from_movie(int $rate_id, int $movie_id)
    {
        if (!Movie::where('id', $movie_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Movie Not Found!'], 404);
        }

        $rate = MovieRate::where('id', $rate_id)->first();

        if (!$rate) {
            return response()->json(['status' => 404, 'message' => 'Rate Not Found!'], 404);
        }

        $rate->delete();

        return response()->json(['message' => 'Done Delete.'], 200);
    }

    /////////////////////////////////////////////////////

    public function add_rates_to_series(Request $request, string $series_id)
    {
        if (!Series::where('id', $series_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Series Not Found!'], 404);
        }

        $user_id = Auth::user()->id;

        $validate = $request->validate([
            'comment' => 'required | string',
            'rate' => 'required | max: 5.00',
        ]);

        $validate['user_id'] = $user_id;

        $validate['series_id'] = Series::where('id', $series_id)->first()->id;

        SeriesRate::create($validate);

        return response()->json(['message' => 'Done Add.'], 200);
    }

    public function get_rates_from_series(string $series_id)
    {
        $series = Series::where('id', $series_id)->first();

        if (!$series) {
            return response()->json(['status' => 404, 'message' => 'Series Not Found!'], 404);
        }

        $series_rates = SeriesRate::paginate(10);

        return response()->json(['series' => new SeriesResource($series), 'series_rates' => $series_rates], 200);
    }

    public function update_rates_series(Request $request, string $rate_id, string $series_id)
    {
        if (!Series::where('id', $series_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Series Not Found!'], 404);
        }

        $rate = SeriesRate::where('id', $rate_id)->first();

        if (!$rate) {
            return response()->json(['status' => 404, 'message' => 'Rate Not Found!'], 404);
        }

        $user_id = Auth::user()->id;

        $validate = $request->validate([
            'comment' => 'required | string',
            'rate' => 'required | max: 5.00',
        ]);

        $validate['user_id'] = $user_id;

        $validate['series_id'] = Series::where('id', $series_id)->first()->id;

        $rate->update($validate);

        return response()->json(['message' => 'Done Update.'], 200);
    }

    public function delete_rate_from_series(int $rate_id, int $series_id)
    {
        if (!Series::where('id', $series_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Series Not Found!'], 404);
        }

        $rate = SeriesRate::where('id', $rate_id)->first();

        if (!$rate) {
            return response()->json(['status' => 404, 'message' => 'Rate Not Found!'], 404);
        }

        $rate->delete();

        return response()->json(['message' => 'Done Delete.'], 200);
    }

    ///////////////////////////////////////////

    public function add_rates_to_episode(Request $request, string $episode_id)
    {
        if (!Episode::where('id', $episode_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Episode Not Found!'], 404);
        }

        $user_id = Auth::user()->id;

        $validate = $request->validate([
            'comment' => 'required | string',
            'rate' => 'required | max: 5.00',
        ]);

        $validate['user_id'] = $user_id;

        $validate['episode_id'] = Episode::where('id', $episode_id)->first()->id;

        EpisodeRate::create($validate);

        return response()->json(['message' => 'Done Add.'], 200);
    }

    public function get_rates_from_episode(string $episode_id)
    {
        $episode = Episode::where('id', $episode_id)->first();

        if (!$episode) {
            return response()->json(['status' => 404, 'message' => 'Episode Not Found!'], 404);
        }

        $episode_rates = EpisodeRate::paginate(10);

        return response()->json(['episode' => new EpisodeResource($episode), 'episode_rates' => $episode_rates], 200);
    }

    public function update_rates_episodes(Request $request, string $rate_id, string $episode_id)
    {
        if (!Episode::where('id', $episode_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Episode Not Found!'], 404);
        }

        $rate = EpisodeRate::where('id', $rate_id)->first();

        if (!$rate) {
            return response()->json(['status' => 404, 'message' => 'Rate Not Found!'], 404);
        }

        $user_id = Auth::user()->id;

        $validate = $request->validate([
            'comment' => 'required | string',
            'rate' => 'required | max: 5.00',
        ]);

        $validate['user_id'] = $user_id;

        $validate['episode_id'] = Episode::where('id', $episode_id)->first()->id;

        $rate->update($validate);

        return response()->json(['message' => 'Done Update.'], 200);
    }

    public function delete_rate_from_episode(int $rate_id, int $episode_id)
    {
        if (!Episode::where('id', $episode_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'Episode Not Found!'], 404);
        }

        $rate = EpisodeRate::where('id', $rate_id)->first();

        if (!$rate) {
            return response()->json(['status' => 404, 'message' => 'Rate Not Found!'], 404);
        }

        $rate->delete();

        return response()->json(['message' => 'Done Delete.'], 200);
    }
}
