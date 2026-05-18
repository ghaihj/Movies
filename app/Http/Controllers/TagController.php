<?php

namespace App\Http\Controllers;

use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::paginate(10);

        return TagResource::collection($tags);
    }

    public function store(Request $request)
    {
        try {
            $validate = $request->validate([
                'name' => 'required | string',
                'age' => 'required | int',
            ]);

            if (Tag::where('name', $request->name)->first()) {
                return response()->json(['message' => 'This Tag Already Exist!'], 200);
            }

            $tag = Tag::create($validate);

            return new TagResource($tag);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()], 503);
        }
    }

    public function show(string $tag_id)
    {
        $tag = Tag::where('id', $tag_id)->first();

        if (!$tag) {
            return response()->json(['message' => 'Tag Not Found!'], 404);
        }

        return new TagResource($tag);
    }

    public function update(Request $request, string $tag_id)
    {
        $tag = Tag::where('id', $tag_id)->first();

        try {
            DB::beginTransaction();

            if (!$tag) {
                return response()->json(['message' => 'Tag Not Found!'], 404);
            }

            $validate = $request->validate([
                'name' => 'required | string',
                'age' => 'required | int',
            ]);

            if (Tag::where('name', $validate['name'])->first()->exists()) {
                return response()->json(['message' => 'This Tag Already Exists!']);
            }

            $tag->update($validate);

            DB::commit();

            return new TagResource($tag);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()], 503);
        }
    }

    public function destroy(string $tag_id)
    {
        $tag = Tag::where('id', $tag_id)->first();

        if (!$tag) {
            return response()->json(['message' => 'Tag Not Found!'], 404);
        }

        $tag->delete();

        return response()->json(['message' => 'Done Deleted.'], 200);
    }
}
