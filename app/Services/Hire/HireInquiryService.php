<?php

declare(strict_types=1);

namespace App\Services\Hire;

use App\Events\HireInquiryReceived;
use App\Models\HireInquiry;
use App\Services\Engagement\AnalyticsService;
use App\Services\System\ActivityLogService;
use App\Services\System\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HireInquiryService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly AnalyticsService $analytics,
        private readonly ?NotificationService $notifications = null,
    ) {}

    public function paginate(?string $status = null, int $perPage = 20): LengthAwarePaginator
    {
        return HireInquiry::query()
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function countNew(): int
    {
        return HireInquiry::query()->where('status', 'new')->count();
    }

    /**
     * Store a new project discovery inquiry and dispatch queued notification event.
     *
     * @param  array<string, mixed>  $data
     */
    public function submit(array $data, Request $request, ?UploadedFile $attachment = null): HireInquiry
    {
        $inquiry = DB::transaction(function () use ($data, $request, $attachment): HireInquiry {
            $attachmentPath = null;

            if ($attachment instanceof UploadedFile) {
                $attachmentPath = Storage::disk('local')->putFile('private/briefs', $attachment);
            }

            $inquiry = HireInquiry::create([
                'name' => (string) $data['name'],
                'email' => (string) $data['email'],
                'phone' => $data['phone'] ?? null,
                'company_name' => $data['company_name'] ?? null,
                'engagement_type' => (string) $data['engagement_type'],
                'service_needed' => (string) $data['service_needed'],
                'budget_range' => $data['budget_range'] ?? null,
                'timeline' => $data['timeline'] ?? null,
                'project_brief' => (string) $data['project_brief'],
                'attachment_path' => $attachmentPath,
                'status' => 'new',
                'ip_address' => $request->ip(),
            ]);

            $this->activityLogs->record(
                'New hire inquiry',
                $inquiry->name.' — '.$inquiry->engagement_type,
                'fa-solid fa-handshake',
                'lime'
            );
            $this->notifications?->record(
                type: 'hire',
                title: 'New Hire Inquiry from '.$inquiry->name,
                subtitle: $inquiry->engagement_type.' · '.$inquiry->service_needed,
                url: route('admin.hire.index'),
                iconClass: 'fa-solid fa-handshake',
                tone: 'amber',
            );

            return $inquiry;
        });

        if (! Auth::check()) {
            $this->analytics->recordEvent(
                eventName: 'contact_submit',
                request: $request,
                path: '/hire-me',
                label: 'Hire Me: '.$inquiry->engagement_type,
                meta: ['source' => 'hire_me', 'service' => $inquiry->service_needed],
            );
        }

        event(new HireInquiryReceived($inquiry));

        return $inquiry;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(HireInquiry $inquiry, array $data): HireInquiry
    {
        return DB::transaction(function () use ($inquiry, $data): HireInquiry {
            $inquiry->update($data);
            $this->activityLogs->record(
                'Updated hire inquiry',
                $inquiry->name.' ('.$inquiry->status.')',
                'fa-solid fa-handshake',
                'sky'
            );

            return $inquiry->refresh();
        });
    }

    public function delete(HireInquiry $inquiry): void
    {
        DB::transaction(function () use ($inquiry): void {
            if (! empty($inquiry->attachment_path) && Storage::disk('local')->exists($inquiry->attachment_path)) {
                Storage::disk('local')->delete($inquiry->attachment_path);
            }

            $name = $inquiry->name;
            $inquiry->delete();
            $this->activityLogs->record('Deleted hire inquiry', $name, 'fa-regular fa-trash-can', 'rose');
        });
    }

    public function downloadAttachment(HireInquiry $inquiry): StreamedResponse
    {
        abort_if(empty($inquiry->attachment_path) || ! Storage::disk('local')->exists($inquiry->attachment_path), 404, 'Attachment not found.');

        $ext = pathinfo($inquiry->attachment_path, PATHINFO_EXTENSION);
        $downloadName = 'hire-brief-'.$inquiry->id.($ext ? '.'.$ext : '');

        return Storage::disk('local')->download($inquiry->attachment_path, $downloadName);
    }
}
