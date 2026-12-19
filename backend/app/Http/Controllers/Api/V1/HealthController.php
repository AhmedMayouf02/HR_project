<?php

namespace App\Http\Controllers\Api\V1;

use App\AI\Clients\AiServiceClient;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Public status check for the frontend and for Docker.
 *
 * Returns 503 only when the database is down. The ai-service is reported but
 * optional: the rest of the system works without it.
 */
class HealthController extends Controller
{
    public function __invoke(AiServiceClient $ai): JsonResponse
    {
        $database = $this->databaseIsUp();

        return response()->json([
            'status' => $database ? 'ok' : 'down',
            'checks' => [
                'database' => $database ? 'ok' : 'down',
                'ai_service' => $ai->healthy() ? 'ok' : 'down',
            ],
        ], $database ? 200 : 503);
    }

    private function databaseIsUp(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (Throwable) {
            return false;
        }
    }
}
