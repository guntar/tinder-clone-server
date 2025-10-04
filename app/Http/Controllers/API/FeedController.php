<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\APIController;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FeedController extends APIController
{
    /**
     * @OA\Get(
     *     path="/api/v1/feed",
     *     summary="Return all users for matcher options",
     *     description="Returns a paginated list of users excluding those already liked by the guest.",
     *     operationId="feedIndex",
     *     tags={"Feed"},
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
     *         required=true,
     *         description="Latitude of the guest's location",
     *         @OA\Schema(type="number", format="float", default=10)
     *     ),
     *     @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         required=true,
     *         description="Longitude of the guest's location",
     *         @OA\Schema(type="number", format="float", default=12)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Other users returned successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="users", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="name", type="string"),
     *                     @OA\Property(property="birth_date", type="string", format="date", nullable=true),
     *                     @OA\Property(property="gender", type="string", nullable=true),
     *                     @OA\Property(property="guest_token", type="string"),
     *                     @OA\Property(property="distance_km", type="number", format="float"),
     *                     @OA\Property(property="location_name", type="string"),
     *                     @OA\Property(
     *                         property="pictures",
     *                         type="array",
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
     *         description="Failed to get Other users",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string")
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $guestToken = $request->query('guest');
            $currentUser = User::where('guest_token', $guestToken)->firstOrFail();

            $limit = (int) $request->query('limit', 10);
            $lastSeenId = (int) $request->query('last_seen_id', 0);
            $lat = (float) $request->query('latitude');
            $lng = (float) $request->query('longitude');

            $likedIds = $currentUser->likesGiven()->pluck('liked_id')->toArray();

            $query = User::select('users.*')
                ->join('user_locations', 'users.id', '=', 'user_locations.user_id')
                ->selectRaw("
            users.*,
            user_locations.name as location_name,
            ST_Distance_Sphere(user_locations.location, POINT(?, ?)) / 1000 as distance_km
        ", [$lng, $lat])
                ->with('pictures')
                ->where('users.id', '!=', $currentUser->id)
                ->whereNotNull('users.email')
                ->whereNotIn('users.id', $likedIds)
                ->when($lastSeenId > 0, fn($q) => $q->where('users.id', '>', $lastSeenId))
                ->orderBy('distance_km', 'asc')
                ->orderBy('users.id', 'asc')
                ->limit($limit);

            $users = $query->get();

            $newLastSeenId = $users->last()?->id ?? $lastSeenId;

            return $this->successResponse([
                'users' => $users,
                'last_seen_id' => $newLastSeenId
            ], 'Other users returned successfully', Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->errorResponse(['error' => $e->getMessage()], 'Failed to get Other users', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}