<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MailSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class MailSettingsController extends Controller
{
    public function edit(): View
    {
        $this->seedIfEmpty();

        return view('admin.settings.mail', [
            'settings' => MailSettings::values(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mail_enabled' => ['nullable', 'boolean'],
            'mail_host' => ['required', 'string', 'max:190'],
            'mail_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'mail_encryption' => ['required', 'in:ssl,tls,none'],
            'mail_username' => ['required', 'email', 'max:190'],
            'mail_password' => ['nullable', 'string', 'max:190'],
            'mail_from_address' => ['required', 'email', 'max:190'],
            'mail_from_name' => ['required', 'string', 'max:120'],
            'mail_notify_to' => ['required', 'email', 'max:190'],
            'mail_notify_cc' => ['nullable', 'string', 'max:500'],
        ]);

        $data['mail_enabled'] = $request->boolean('mail_enabled');

        MailSettings::save($data, $request->filled('mail_password'));

        return back()->with('success', 'Mail settings saved.');
    }

    public function test(Request $request): RedirectResponse
    {
        $this->seedIfEmpty();

        if (! MailSettings::isReady()) {
            return back()->withErrors(['mail' => 'Save a complete SMTP config (including password) before sending a test.']);
        }

        try {
            MailSettings::apply();
            $settings = MailSettings::values();

            Mail::raw(
                'Xpert Logistics mail test — SMTP is working from the admin panel.',
                function ($message) use ($settings): void {
                    $message->to($settings['mail_notify_to'])
                        ->subject('Xpert Logistics — SMTP test');
                    $cc = array_values(array_filter(array_map('trim', explode(',', $settings['mail_notify_cc']))));
                    if ($cc !== []) {
                        $message->cc($cc);
                    }
                }
            );

            return back()->with('success', 'Test email sent to '.$settings['mail_notify_to'].'.');
        } catch (Throwable $e) {
            return back()->withErrors(['mail' => 'Test failed: '.$e->getMessage()]);
        }
    }

    private function seedIfEmpty(): void
    {
        $current = MailSettings::values();
        if ($current['mail_host'] !== '' && $current['has_password']) {
            return;
        }

        $defaults = MailSettings::defaults();
        $envPassword = (string) env('MAIL_PASSWORD', '');

        MailSettings::save([
            'mail_enabled' => true,
            'mail_host' => $current['mail_host'] ?: $defaults['mail_host'],
            'mail_port' => $current['mail_port'] ?: $defaults['mail_port'],
            'mail_encryption' => $current['mail_encryption'] ?: $defaults['mail_encryption'],
            'mail_username' => $current['mail_username'] ?: $defaults['mail_username'],
            'mail_from_address' => $current['mail_from_address'] ?: $defaults['mail_from_address'],
            'mail_from_name' => $current['mail_from_name'] ?: $defaults['mail_from_name'],
            'mail_notify_to' => $current['mail_notify_to'] ?: $defaults['mail_notify_to'],
            'mail_notify_cc' => $current['mail_notify_cc'] ?: $defaults['mail_notify_cc'],
            'mail_password' => $envPassword,
        ], $envPassword !== '' && ! $current['has_password']);
    }
}
