<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\ReplyMessageRequest;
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

        return MessageResource::collection(
            $this->messages->paginate(
                $unread,
                $request->integer('per_page', 15),
                $request->only(['folder', 'label', 'search'])
            )
        );
    }

    public function show(Message $message): MessageResource
    {
        return new MessageResource($message);
    }

    public function update(UpdateMessageRequest $request, Message $message): MessageResource
    {
        return new MessageResource($this->messages->update($message, $request->validated()));
    }

    public function reply(ReplyMessageRequest $request, Message $message): JsonResponse
    {
        $updated = $this->messages->replyToCustomer(
            message: $message,
            subject: $request->validated('subject'),
            body: (string) $request->validated('body'),
            userId: $request->user()?->id,
            attachment: $request->file('attachment'),
        );

        $latestReply = $updated->replies->first();
        $sent = $latestReply?->delivery_status === 'sent';

        return response()->json([
            'message' => $sent
                ? 'Reply saved and emailed to '.$message->email.'.'
                : 'Reply saved, but email delivery failed: '.($latestReply?->error_message ?? 'Unknown SMTP error'),
            'delivery_status' => $latestReply?->delivery_status ?? 'sent',
            'data' => new MessageResource($updated),
        ]);
    }

    public function markAllRead(): JsonResponse
    {
        $count = $this->messages->markAllRead();

        return response()->json(['message' => "{$count} messages marked as read."]);
    }

    public function destroy(Message $message): JsonResponse
    {
        $this->messages->delete($message);

        return response()->json(['message' => 'Message deleted.']);
    }
}
