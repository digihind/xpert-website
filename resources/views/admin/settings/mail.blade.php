@extends('layouts.admin')

@section('title', 'Mail settings')
@section('eyebrow', 'Settings')
@section('heading', 'Mail configuration')

@section('content')
@if ($errors->has('mail'))
    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first('mail') }}</div>
@endif

<form method="POST" action="{{ route('admin.settings.mail.update') }}" class="w-full space-y-5">
    @csrf
    @method('PUT')

    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-xpert-ink">SMTP (SSL/TLS)</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Sends form thank-you emails and internal lead copies from <strong>support@</strong>.
                    This address is not shown on the public website — visitors only see <strong>info@xpertlogistics.co</strong>.
                </p>
            </div>
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-xpert-ink">
                <input type="checkbox" name="mail_enabled" value="1" @checked(old('mail_enabled', $settings['mail_enabled'])) class="rounded border-slate-300 text-xpert-red">
                Enable outbound mail
            </label>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">SMTP host</label>
                <input type="text" name="mail_host" value="{{ old('mail_host', $settings['mail_host']) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Port</label>
                    <input type="number" name="mail_port" value="{{ old('mail_port', $settings['mail_port']) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Encryption</label>
                    <select name="mail_encryption" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                        @foreach (['ssl' => 'SSL (465)', 'tls' => 'TLS (587)', 'none' => 'None'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('mail_encryption', $settings['mail_encryption']) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Username (email)</label>
                <input type="email" name="mail_username" value="{{ old('mail_username', $settings['mail_username']) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Password</label>
                <input type="password" name="mail_password" value="" placeholder="{{ $settings['has_password'] ? '•••••••• (leave blank to keep)' : 'Enter mailbox password' }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm" autocomplete="new-password">
                <p class="mt-1 text-[11px] text-slate-400">Stored encrypted in the database. Leave blank to keep the current password.</p>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">From address</label>
                <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address']) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">From name</label>
                <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name']) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 space-y-4">
        <h2 class="text-sm font-extrabold text-xpert-ink">Lead notification recipients</h2>
        <p class="text-xs text-slate-500">Customer always gets a thank-you. Internal copy goes here.</p>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Notify To</label>
                <input type="email" name="mail_notify_to" value="{{ old('mail_notify_to', $settings['mail_notify_to']) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Notify CC</label>
                <input type="text" name="mail_notify_cc" value="{{ old('mail_notify_cc', $settings['mail_notify_cc']) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm" placeholder="email1@…, email2@…">
                <p class="mt-1 text-[11px] text-slate-400">Comma-separated for multiple CCs.</p>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-lg bg-xpert-red px-6 py-3 text-sm font-bold text-white hover:bg-xpert-red-dark">Save mail settings</button>
        <button
            type="submit"
            form="mail-test-form"
            class="rounded-lg bg-white px-6 py-3 text-sm font-bold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red"
        >Send test email</button>
        <p class="text-xs text-slate-400">Test goes to Notify To (+ CC).</p>
    </div>
</form>

<form id="mail-test-form" method="POST" action="{{ route('admin.settings.mail.test') }}" class="hidden">
    @csrf
</form>
@endsection
