<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        $users = User::withCount('media')->orderBy('id')->paginate(10);

        return UserResource::collection($users);
    }

    // GET /api/users/{user}
    public function show(User $user)
    {
        $user->load('media')->loadCount('media');

        return new UserResource($user);
    }

    // GET /api/users/{user}/collection
    public function collection(User $user)
    {
        $media = $user->media()
            ->withCount('users')
            ->orderByPivot('created_at', 'desc')
            ->paginate(10);

        return MediaResource::collection($media);
    }

    // POST /api/users/{user}/collection   body: { "media_id": 1 }
    // Pola "baca kondisi -> validasi -> ubah", jadi dibungkus transaksi + lock (Bab 4.4)
    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $mediaId = $request->validated()['media_id'];

        return DB::transaction(function () use ($user, $mediaId) {
            // Kunci baris pengguna: request kembar untuk pengguna yang sama harus antre
            User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($user->media()->wherePivot('media_id', $mediaId)->exists()) {
                return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
            }

            $user->media()->attach($mediaId);

            return response()->json([
                'message' => 'Media berhasil ditambahkan ke koleksi',
                'data' => (new MediaResource(Media::findOrFail($mediaId)))->resolve(),
            ], 201);
        });
    }

    // DELETE /api/users/{user}/collection/{media}
    public function removeFromCollection(User $user, Media $media)
    {
        if (! $user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
