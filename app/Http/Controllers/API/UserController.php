<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\APIController;
use App\Models\User;
use App\Models\UserLocation;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Tinder API",
 *     description="API documentation for Tinder clone",
 *     @OA\Contact(name="Guntar Pardede")
 * )
 *
 * @OA\Tag(
 *     name="User",
 *     description="Endpoints to get guest token"
 * )
 */
class UserController extends APIController
{
    /**
     * @OA\Post(
     *     path="/api/v1/auth",
     *     summary="Init guest device token",
     *     tags={"User"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"latitude","longitude"},
     *             @OA\Property(property="latitude", type="number", format="float", example=37.7749),
     *             @OA\Property(property="longitude", type="number", format="float", example=22.4194),
     *             @OA\Property(property="location_name", type="string", example="Home")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Guest session stored successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=12),
     *             @OA\Property(property="name", type="string", example="Guest123456"),
     *             @OA\Property(property="birth_date", type="string", example=null),
     *             @OA\Property(property="gender", type="string", example=null),
     *             @OA\Property(property="guest_token", type="string", example="uuid-token")
     *         )
     *     )
     * )
     */
    public function init(Request $request): JsonResponse
    {
        try {
            do {
                $randomNumber = mt_rand(100000, 999999);
                $name = 'Guest' . $randomNumber;
            } while (User::where('name', $name)->exists());

            $guestToken = (string) Str::uuid();

            $user = User::create([
                'name' => $name,
                'birth_date' => null,
                'gender' => null,
                'guest_token' => $guestToken,
                'email' => null,
                'password' => null,
            ]);

            UserLocation::create([
                'user_id' => $user->id,
                'name' => $request->input(key: 'location_name') ?? 'Default Location',
                'location' => DB::raw('POINT('.$request->input('longitude').', '.$request->input('latitude').')')
            ]);

            return $this->successResponse([
                'id' => $user->id,
                'name' => $user->name,
                'birth_date' => $user->birth_date,
                'gender' => $user->gender,
                'guest_token' => $user->guest_token,
            ], 'Guest session stored successfully', Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->errorResponse(['error' => $e->getMessage()], 'Failed to init as guest', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/auth/profile/{guest}",
     *     summary="Get user data by guest token",
     *     tags={"User"},
     *     @OA\Parameter(
     *         name="guest",
     *         in="path",
     *         required=true,
     *         description="Guest token",
     *         @OA\Schema(type="string", example="uuid-token")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User data returned successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=12),
     *             @OA\Property(property="name", type="string", example="Guest123456"),
     *             @OA\Property(property="birth_date", type="string", example=null),
     *             @OA\Property(property="gender", type="string", example=null),
     *             @OA\Property(property="guest_token", type="string", example="uuid-token")
     *         )
     *     )
     * )
     */
    public function profile(string|int $guest): JsonResponse
    {
        try {
            $user = User::where('guest_token', $guest)->firstOrFail();

            return $this->successResponse([
                'id' => $user->id,
                'name' => $user->name,
                'birth_date' => $user->birth_date,
                'gender' => $user->gender,
                'guest_token' => $user->guest_token,
            ], 'User data returned successfully', Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->errorResponse(['error' => $e->getMessage()], 'Failed to get user data', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/v1/auth/update-location/{guest}",
     *     summary="Update user location",
     *     tags={"User"},
     *     @OA\Parameter(
     *         name="guest",
     *         in="path",
     *         required=true,
     *         description="Guest token",
     *         @OA\Schema(type="string", example="uuid-token")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"latitude","longitude"},
     *             @OA\Property(property="latitude", type="number", format="float", example=37.7749),
     *             @OA\Property(property="longitude", type="number", format="float", example=22.4194),
     *             @OA\Property(property="location_name", type="string", example="Home")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User data updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=12),
     *             @OA\Property(property="name", type="string", example="Guest123456"),
     *             @OA\Property(property="birth_date", type="string", example=null),
     *             @OA\Property(property="gender", type="string", example=null),
     *             @OA\Property(property="guest_token", type="string", example="uuid-token")
     *         )
     *     )
     * )
     */
    public function updateLocation(Request $request, string $guest): JsonResponse
    {
        try {
            $user = User::where('guest_token', $guest)->firstOrFail();
            UserLocation::create([
                'user_id' => $user->id,
                'name' => $request->input(key: 'location_name') ?? 'Default Location',
                'location' => DB::raw('POINT('.$request->input('latitude').', '.$request->input('longitude').')')
            ]);

            return $this->successResponse([
                'id' => $user->id,
                'name' => $user->name,
                'birth_date' => $user->birth_date,
                'gender' => $user->gender,
                'guest_token' => $user->guest_token,
            ], 'User data updated successfully', Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->errorResponse(['error' => $e->getMessage()], 'Failed to update user data', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}