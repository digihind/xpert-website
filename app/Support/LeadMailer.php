<?php

namespace App\Support;

use App\Mail\LeadNotificationMail;
use App\Models\FleetApplication;
use App\Models\FranchiseApplication;
use App\Models\Inquiry;
use App\Models\JobApplication;
use App\Models\PickupRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class LeadMailer
{
    public static function sendForInquiry(Inquiry $inquiry): void
    {
        $channel = $inquiry->type === 'quote' ? 'quote' : 'contact';
        $label = $inquiry->type === 'quote' ? 'Get a Quote' : 'Contact';

        $rows = [
            ['label' => 'Contact name', 'value' => (string) $inquiry->contact_name],
            ['label' => 'Company', 'value' => (string) ($inquiry->company_name ?: '—')],
            ['label' => 'Email', 'value' => (string) $inquiry->email],
            ['label' => 'Phone', 'value' => (string) ($inquiry->phone ?: '—')],
            ['label' => 'Type', 'value' => ucfirst((string) $inquiry->type)],
        ];

        if ($inquiry->type === 'quote') {
            $rows[] = ['label' => 'Origin pin', 'value' => (string) ($inquiry->origin_pincode ?: '—')];
            $rows[] = ['label' => 'Destination pin', 'value' => (string) ($inquiry->destination_pincode ?: '—')];
            $rows[] = ['label' => 'Service', 'value' => (string) ($inquiry->service_interest ?: '—')];
            $rows[] = ['label' => 'Approx. weight', 'value' => $inquiry->approx_weight_kg ? $inquiry->approx_weight_kg.' kg' : '—'];
        }

        if (filled($inquiry->message)) {
            $rows[] = ['label' => 'Message / details', 'value' => (string) $inquiry->message];
        }

        $adminRoute = $inquiry->type === 'quote' ? 'admin.leads.quotes' : 'admin.leads.contact';

        self::dispatch([
            'channel' => $channel,
            'channel_label' => $label,
            'reference' => (string) $inquiry->reference_no,
            'contact_name' => (string) $inquiry->contact_name,
            'email' => (string) $inquiry->email,
            'phone' => $inquiry->phone,
            'company_name' => $inquiry->company_name,
            'submitted_at' => optional($inquiry->created_at)->timezone(config('app.timezone'))->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'rows' => $rows,
            'admin_url' => route($adminRoute, ['view' => $inquiry->id]),
        ]);
    }

    public static function sendForPickup(PickupRequest $pickup): void
    {
        $rows = [
            ['label' => 'Contact name', 'value' => (string) $pickup->contact_name],
            ['label' => 'Company', 'value' => (string) ($pickup->company_name ?: '—')],
            ['label' => 'Email', 'value' => (string) $pickup->email],
            ['label' => 'Phone', 'value' => (string) $pickup->phone],
            ['label' => 'Pickup address', 'value' => (string) $pickup->pickup_address],
            ['label' => 'City', 'value' => (string) ($pickup->city ?: '—')],
            ['label' => 'Origin pin', 'value' => (string) $pickup->origin_pincode],
            ['label' => 'Destination pin', 'value' => (string) ($pickup->destination_pincode ?: '—')],
            ['label' => 'Service', 'value' => strtoupper((string) $pickup->service_type)],
            ['label' => 'Preferred date', 'value' => optional($pickup->preferred_date)->format('d M Y') ?: '—'],
            ['label' => 'Preferred slot', 'value' => (string) ($pickup->preferred_time_slot ?: '—')],
            ['label' => 'Weight / pieces', 'value' => trim(($pickup->approx_weight_kg ? $pickup->approx_weight_kg.' kg' : '—').' · '.($pickup->pieces ?: '—').' pcs')],
            ['label' => 'Cargo', 'value' => (string) ($pickup->cargo_description ?: '—')],
        ];

        self::dispatch([
            'channel' => 'pickup',
            'channel_label' => 'Schedule Pickup',
            'reference' => (string) $pickup->reference_no,
            'contact_name' => (string) $pickup->contact_name,
            'email' => (string) $pickup->email,
            'phone' => $pickup->phone,
            'company_name' => $pickup->company_name,
            'submitted_at' => optional($pickup->created_at)->timezone(config('app.timezone'))->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'rows' => $rows,
            'admin_url' => route('admin.leads.pickups', ['view' => $pickup->id]),
        ]);
    }

    public static function sendForJobApplication(JobApplication $application): void
    {
        $rows = [
            ['label' => 'Applicant name', 'value' => (string) $application->contact_name],
            ['label' => 'Email', 'value' => (string) $application->email],
            ['label' => 'Phone', 'value' => (string) ($application->phone ?: '—')],
            ['label' => 'Position', 'value' => (string) $application->position_title],
            ['label' => 'Resume', 'value' => (string) ($application->resume_original_name ?: 'Attached')],
        ];

        if (filled($application->message)) {
            $rows[] = ['label' => 'Cover note', 'value' => (string) $application->message];
        }

        self::dispatch([
            'channel' => 'career',
            'channel_label' => 'Career application',
            'reference' => (string) $application->reference_no,
            'contact_name' => (string) $application->contact_name,
            'email' => (string) $application->email,
            'phone' => $application->phone,
            'company_name' => null,
            'submitted_at' => optional($application->created_at)->timezone(config('app.timezone'))->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'rows' => $rows,
            'admin_url' => route('admin.leads.jobs', ['view' => $application->id]),
            'attachment_path' => $application->resume_path,
            'attachment_name' => $application->resume_original_name,
        ]);
    }

    public static function sendForFranchiseApplication(FranchiseApplication $application): void
    {
        $rows = [
            ['label' => 'Contact name', 'value' => (string) $application->contact_name],
            ['label' => 'Email', 'value' => (string) $application->email],
            ['label' => 'Phone', 'value' => (string) ($application->phone ?: '—')],
            ['label' => 'Company / City', 'value' => (string) ($application->company_name ?: '—')],
            ['label' => 'Details', 'value' => (string) $application->message],
        ];

        self::dispatch([
            'channel' => 'franchise',
            'channel_label' => 'Franchise application',
            'reference' => (string) $application->reference_no,
            'contact_name' => (string) $application->contact_name,
            'email' => (string) $application->email,
            'phone' => $application->phone,
            'company_name' => $application->company_name,
            'submitted_at' => optional($application->created_at)->timezone(config('app.timezone'))->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'rows' => $rows,
            'admin_url' => route('admin.leads.franchise', ['view' => $application->id]),
        ]);
    }

    public static function sendForFleetApplication(FleetApplication $application): void
    {
        $rows = [
            ['label' => 'Contact name', 'value' => (string) $application->contact_name],
            ['label' => 'Email', 'value' => (string) $application->email],
            ['label' => 'Phone', 'value' => (string) ($application->phone ?: '—')],
            ['label' => 'Firm / fleet name', 'value' => (string) ($application->company_name ?: '—')],
            ['label' => 'Operating city', 'value' => (string) ($application->city ?: '—')],
            ['label' => 'Joining as', 'value' => $application->applicantTypeLabel()],
            ['label' => 'Vehicles', 'value' => $application->vehicle_count ? (string) $application->vehicle_count : '—'],
            ['label' => 'Vehicle types', 'value' => (string) ($application->vehicle_types ?: '—')],
            ['label' => 'Details', 'value' => (string) $application->message],
        ];

        self::dispatch([
            'channel' => 'fleet',
            'channel_label' => 'Fleet join request',
            'reference' => (string) $application->reference_no,
            'contact_name' => (string) $application->contact_name,
            'email' => (string) $application->email,
            'phone' => $application->phone,
            'company_name' => $application->company_name,
            'submitted_at' => optional($application->created_at)->timezone(config('app.timezone'))->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'rows' => $rows,
            'admin_url' => route('admin.leads.fleet', ['view' => $application->id]),
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function dispatch(array $payload): void
    {
        if (! MailSettings::isReady()) {
            Log::info('Lead mail skipped — mail settings incomplete or disabled.', [
                'reference' => $payload['reference'] ?? null,
            ]);

            return;
        }

        try {
            MailSettings::apply();

            $settings = MailSettings::values();

            // 1) Thank-you to the person who submitted the form
            Mail::to($payload['email'])->send(new LeadNotificationMail($payload, 'customer'));

            // 2) Internal copy to info@ with CC
            $internal = Mail::to($settings['mail_notify_to']);
            $cc = array_values(array_filter(array_map('trim', explode(',', $settings['mail_notify_cc']))));
            if ($cc !== []) {
                $internal->cc($cc);
            }
            $internal->send(new LeadNotificationMail($payload, 'internal'));
        } catch (Throwable $e) {
            Log::error('Lead mail failed: '.$e->getMessage(), [
                'reference' => $payload['reference'] ?? null,
                'exception' => $e,
            ]);
        }
    }
}
