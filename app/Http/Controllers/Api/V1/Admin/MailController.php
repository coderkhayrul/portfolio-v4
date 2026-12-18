<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\ComposeDirectEmailRequest;
use App\Http\Requests\V1\Admin\SendTestEmailRequest;
use App\Http\Requests\V1\Admin\UpdateMailSettingsRequest;
use App\Services\Engagement\MailDispatchService;
use App\Services\System\DynamicMailConfigService;
use Illuminate\Http\JsonResponse;

class MailController extends Controller
{
    public function __construct(
        private readonly DynamicMailConfigService $mailConfig,
        private readonly MailDispatchService $dispatch,
    ) {}

    public function saveSettings(UpdateMailSettingsRequest $request): JsonResponse
    {
        $saved = $this->mailConfig->save($request->validated());

        return response()->json([
            'message' => 'SMTP mail settings saved and applied.',
            'data' => $saved,
        ]);
    }

    public function sendTest(SendTestEmailRequest $request): JsonResponse
    {
        $result = $this->dispatch->sendTestEmail((string) $request->validated('test_email'));

        return response()->json([
            'message' => $result['message'],
            'sent' => $result['sent'],
            'error' => $result['error'],
        ], $result['sent'] ? 200 : 422);
    }

    public function sendDirect(ComposeDirectEmailRequest $request): JsonResponse
    {
        $record = $this->dispatch->sendDirectEmail(
            data: $request->validated(),
            userId: $request->user()?->id,
            attachment: $request->file('attachment'),
        );

        $sent = $record->delivery_status === 'sent';

        return response()->json([
            'message' => $sent
                ? 'Email sent to '.$record->recipient_email.'.'
                : 'Email failed to send: '.($record->error_message ?? 'SMTP error'),
            'data' => $record,
        ], $sent ? 201 : 422);
    }

    public function outboundIndex(): JsonResponse
    {
        return response()->json([
            'data' => $this->dispatch->recentOutbound(30),
        ]);
    }
}
