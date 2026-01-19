<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\DocumentRequest;
use Illuminate\Http\JsonResponse;

class DocumentRequestController extends Controller
{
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
