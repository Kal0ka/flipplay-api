<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{

    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(
            User::withCount('media')->orderBy('name')->paginate(10)
        );
    }


    public function show(User $user): UserResource
    {
        $user->load('media');

        return new UserResource($user);
    }


    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }


    public function collection(User $user): AnonymousResourceCollection
    {
        return MediaResource::collection(
            $user->media()->orderBy('title')->paginate(10)
        );
    }


    public function addToCollection(AddToCollectionRequest $request, User $user): JsonResponse
    {
        $mediaId = $request->integer('media_id');


        if ($user->media()->wherePivot('media_id', $mediaId)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        $user->media()->attach($mediaId);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi',
            'data'    => new MediaResource(Media::findOrFail($mediaId)),
        ], 201);
    }

    public function removeFromCollection(User $user, Media $media): JsonResponse
    {
        if (! $user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
