<?php

namespace App\Http\Controllers\API;

use App\Enums\ActionType;
use App\Http\Controllers\APIController;
use App\Models\Like;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MatcherController extends APIController
{
    /**
     * @OA\Post(
     *     path="/api/v1/matcher/like",
     *     summary="Like action",
     *     description="Record a like action from a guest user to another user",
     *     operationId="likeUser",
     *     tags={"Matcher"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="liker", type="string", description="Guest token of the liker"),
     *             @OA\Property(property="liked", type="integer", description="ID of the liked user", default=2)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Like recorded successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed to like",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string")
     *         )
     *     )
     * )
     */
    public function like(Request $request): JsonResponse
    {
        try {
            $liker = User::where('guest_token', $request->input('liker'))->firstOrFail();

            Like::create([
                'liker_id' => $liker->id,
                'liked_id' => $request->input('liked'),
                'status' => ActionType::LIKE,
            ]);

            return $this->successResponse([], 'Like recorded successfully', Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->errorResponse(['error' => $e->getMessage()], 'Failed to like', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/matcher/pass",
     *     summary="Pass action",
     *     description="Record a pass action from a guest user to another user",
     *     operationId="passUser",
     *     tags={"Matcher"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="liker", type="string", description="Guest token of the liker"),
     *             @OA\Property(property="liked", type="integer", description="ID of the user to pass", default=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Pass recorded successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed to pass",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string")
     *         )
     *     )
     * )
     */
    public function pass(Request $request): JsonResponse
    {
        try {
            $liker = User::where('guest_token', $request->input('liker'))->firstOrFail();
            $likedId = $request->input('liked');

            // Remove all match record for handle unmatch if exist
            Like::where('liker_id', $liker->id)
                ->where('liked_id', $likedId)
                ->delete();

            return $this->successResponse([], 'Unmatch successful', Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->errorResponse(['error' => $e->getMessage()], 'Failed to unmatch', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/matcher/liked",
     *     summary="Return all liked tinder users by session",
     *     description="Returns a paginated list of users liked by the guest",
     *     operationId="getLikedUsers",
     *     tags={"Matcher"},
     *     @OA\Parameter(
     *         name="guest",
     *         in="query",
     *         required=true,
     *         description="Guest token of the current user",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         required=false,
     *         description="Number of users to return",
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Parameter(
     *         name="last_seen_id",
     *         in="query",
     *         required=false,
     *         description="Last seen user ID for pagination",
     *         @OA\Schema(type="integer", default=0)
     *     ),
     *     @OA\Parameter(
     *         name="latitude",
     *         in="query",
     *         required=false,
     *         description="Latitude of the guest's location (optional)",
     *         @OA\Schema(type="number", format="float", default=10)
     *     ),
     *     @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         required=false,
     *         description="Longitude of the guest's location (optional)",
     *         @OA\Schema(type="number", format="float", default=12)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liked users returned successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="users", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="name", type="string"),
     *                     @OA\Property(property="birth_date", type="string", format="date", nullable=true),
     *                     @OA\Property(property="gender", type="string", nullable=true),
     *                     @OA\Property(property="guest_token", type="string"),
     *                     @OA\Property(property="distance_km", type="number", format="float", nullable=true),
     *                     @OA\Property(property="locations", type="array",
     *                         @OA\Items(
     *                             @OA\Property(property="name", type="string"),
     *                             @OA\Property(property="distance_km", type="number", format="float", nullable=true)
     *                         )
     *                     ),
     *                     @OA\Property(property="pictures", type="array",
     *                         @OA\Items(
     *                             @OA\Property(property="id", type="integer"),
     *                             @OA\Property(property="url", type="string")
     *                         )
     *                     )
     *                 )
     *             ),
     *             @OA\Property(property="last_seen_id", type="integer")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed to get liked users",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string")
     *         )
     *     )
     * )
     */
    public function likedUsers(Request $request): JsonResponse
    {
        try {
            $guest = $request->input('guest');
            $currentUser = User::where('guest_token', $guest)->firstOrFail();

            $limit = (int) $request->query('limit', 10);
            $lastSeenId = (int) $request->query('last_seen_id', 0);
            $lat = (float) $request->query('latitude');
            $lng = (float) $request->query('longitude');

            $likedIds = $currentUser->likesGiven()
                ->where('status', 'like')
                ->pluck('liked_id')
                ->toArray();

            $query = User::select('users.*')
                ->when(
                    $lat && $lng,
                    fn($q) =>
                    $q->join('user_locations', 'users.id', '=', 'user_locations.user_id')
                        ->selectRaw("users.*, ST_Distance_Sphere(user_locations.location, POINT(?, ?)) / 1000 as distance_km", [$lng, $lat])
                        ->with(['locations' => fn($q) => $q->latest()->limit(1)])
                )
                ->with('pictures')
                ->whereIn('users.id', $likedIds)
                ->where('users.email', '!=', null)
                ->when($lastSeenId > 0, fn($q) => $q->where('users.id', '>', $lastSeenId))
                ->orderBy('users.id', 'asc')
                ->limit($limit);

            $users = $query->get()
                ->map(function ($user) {
                    $user->name = mb_convert_encoding($user->name, 'UTF-8', 'UTF-8');
                    foreach ($user->locations as $loc) {
                        $loc->name = mb_convert_encoding($loc->name, 'UTF-8', 'UTF-8');
                        if (isset($user->distance_km)) {
                            $loc->distance_km = floatval($user->distance_km);
                        }
                        $loc->makeHidden('location');
                    }
                    return $user;
                });

            $newLastSeenId = $users->last()?->id ?? $lastSeenId;

            return $this->successResponse([
                'users' => $users,
                'last_seen_id' => $newLastSeenId,
            ], 'Liked users returned successfully', Response::HTTP_OK);

        } catch (Exception $e) {
            return $this->errorResponse(['error' => $e->getMessage()], 'Failed to get liked users', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
