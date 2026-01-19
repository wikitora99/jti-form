<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Resources\DocumentRequestResource;
use App\Models\DocumentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $documentRequests = DocumentRequest::latest()
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'status' => 'success',
            'message' => 'Document requests retrieved successfully',
            'data' => [
                'current_page' => $documentRequests->currentPage(),
                'per_page' => $documentRequests->perPage(),
                'total' => $documentRequests->total(),
                'items' => DocumentRequestResource::collection($documentRequests),
            ],
        ]);
    }

    public function store(StoreDocumentRequest $request): JsonResponse
    {
        $documentRequest = DocumentRequest::create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Document request submitted successfully.',
            'data' => [
                'id' => $documentRequest->id,
                'person_name' => $documentRequest->person_name,
                'company_name' => $documentRequest->company_name,
                'email' => $documentRequest->email,
                'created_at' => $documentRequest->created_at,
            ],
        ], 201);
    }
}
