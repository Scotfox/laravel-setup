<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    public function __construct(
        private ExternalTaskService $externalTaskService
    ) {
    }

    public function index(): JsonResponse
    {
        $result = $this->externalTaskService->getExternalTasks();

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'count' => count($result['data']),
            'data' => array_slice($result['data'], 0, 10),
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $result = $this->externalTaskService->getExternalTaskById($id);

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'data' => $result['data'],
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['sometimes', 'boolean'],
            'userId' => ['sometimes', 'integer', 'min:1'],
        ]);

        $result = $this->externalTaskService->sendTaskData($validated);

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'message' => 'Завдання успішно експортовано у зовнішнє API',
            'data' => $result['data'],
        ], 201);
    }
}