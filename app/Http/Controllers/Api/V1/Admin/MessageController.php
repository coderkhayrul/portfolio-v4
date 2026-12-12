<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\UpdateMessageRequest;
use App\Http\Resources\V1\MessageResource;
use App\Models\Message;
use App\Services\Engagement\MessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MessageController extends Controller
{
    public function __construct(
        private readonly MessageService $messages,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $unread = $request->has('unread') ? $request->boolean('unread') : null;

        return MessageResource::collection($this->messages->paginate($unread, $request->integer('per_page', 15)));
    }

    public function show(Message $message): MessageResource
    {
        return new MessageResource($message);
    }

    public function update(UpdateMessageRequest $request, Message $message): MessageResource
    {
        return new MessageResource($this->messages->update($message, $request->validated()));
    }

    public function destroy(Message $message): JsonResponse
    {
        $this->messages->delete($message);

        return response()->json(['message' => 'Message deleted.']);
    }
}
