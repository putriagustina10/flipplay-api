<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContentRequest;
use App\Http\Requests\UpdateContentRequest;
use App\Http\Resources\ContentResource;
use App\Models\Content;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function index()
    {
        return ContentResource::collection(Content::with('creator')->latest()->get());
    }

    public function show(Content $content)
    {
        return new ContentResource($content->load('creator'));
    }

    public function store(StoreContentRequest $request)
    {
        $path = null;
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $content = Content::create([
            'user_id' => auth('api')->id(),
            'title' => $request->title,
            'description' => $request->description,
            'thumbnail_path' => $path,
        ]);

        return (new ContentResource($content))->response()->setStatusCode(201);
    }

    public function update(UpdateContentRequest $request, Content $content)
    {
        $data = $request->only(['title', 'description']);

        if ($request->hasFile('thumbnail')) {
            if ($content->thumbnail_path) {
                Storage::disk('public')->delete($content->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $content->update($data);

        return new ContentResource($content);
    }

    public function destroy(Content $content)
    {
        if ($content->thumbnail_path) {
            Storage::disk('public')->delete($content->thumbnail_path);
        }

        $content->delete();

        return response()->json([
            'message' => 'Content deleted successfully'
        ]);
    }
}