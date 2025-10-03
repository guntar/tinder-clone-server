<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\APIController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\JsonResponse;

class MailerController extends APIController
{
    /**
     * Trigger NotifyHighLikes command manually
     *
     * @OA\Get(
     *     path="/api/admin/notify-high-likes",
     *     summary="Trigger high likes notification manually",
     *     tags={"Mailer"},
     *     @OA\Response(
     *         response=200,
     *         description="Command executed successfully"
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed to execute command"
     *     )
     * )
     *
     * @return JsonResponse
     */
    public function notifyHighLikes(): JsonResponse
    {
        try {
            Artisan::call('notify:high-likes');
            return response()->json([
                'message' => 'NotifyHighLikes command executed successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to execute command',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
