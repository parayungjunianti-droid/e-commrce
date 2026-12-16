<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __invoke(Request $request, WebhookService $webhooks): JsonResponse
    {
        $result = $webhooks->handle(
            $request->getContent(),
            $request->header('X-Signature') ?? $request->header('X-Hub-Signature-256'),
            $request->ip(),
        );

        return response()->json($result['body'], $result['status']);
    }
}
