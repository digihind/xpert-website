<?php

namespace App\Support;

use App\Models\CmsSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class MailSettings
{
    public const GROUP = 'mail';

    /**
     * @return array{
     *     mail_enabled: bool,
     *     mail_host: string,
     *     mail_port: int,
     *     mail_encryption: string,
     *     mail_username: string,
     *     mail_password: string,
     *     mail_from_address: string,
     *     mail_from_name: string,
     *     mail_notify_to: string,
     *     mail_notify_cc: string,
     *     has_password: bool
     * }
     */
    public static function values(): array
    {
        $stored = CmsSetting::groupValues(self::GROUP);
        $defaults = self::defaults();

        $password = '';
        $encrypted = (string) ($stored['mail_password'] ?? '');
        if ($encrypted !== '') {
            try {
                $password = Crypt::decryptString($encrypted);
            } catch (Throwable) {
                $password = '';
            }
        }

        return [
            'mail_enabled' => filter_var($stored['mail_enabled'] ?? $defaults['mail_enabled'], FILTER_VALIDATE_BOOLEAN),
            'mail_host' => (string) ($stored['mail_host'] ?? $defaults['mail_host']),
            'mail_port' => (int) ($stored['mail_port'] ?? $defaults['mail_port']),
            'mail_encryption' => (string) ($stored['mail_encryption'] ?? $defaults['mail_encryption']),
            'mail_username' => (string) ($stored['mail_username'] ?? $defaults['mail_username']),
            'mail_password' => $password,
            'mail_from_address' => (string) ($stored['mail_from_address'] ?? $defaults['mail_from_address']),
            'mail_from_name' => (string) ($stored['mail_from_name'] ?? $defaults['mail_from_name']),
            'mail_notify_to' => (string) ($stored['mail_notify_to'] ?? $defaults['mail_notify_to']),
            'mail_notify_cc' => (string) ($stored['mail_notify_cc'] ?? $defaults['mail_notify_cc']),
            'has_password' => $password !== '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'mail_enabled' => true,
            'mail_host' => 'mail.xpertlogistics.co',
            'mail_port' => 465,
            'mail_encryption' => 'ssl',
            'mail_username' => 'support@xpertlogistics.co',
            'mail_password' => '',
            'mail_from_address' => 'support@xpertlogistics.co',
            'mail_from_name' => Company::NAME,
            'mail_notify_to' => Company::EMAIL_INFO,
            'mail_notify_cc' => 'kumar.sunny@xpertlogistics.co',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function save(array $data, bool $updatePassword = false): void
    {
        $map = [
            'mail_enabled' => ['type' => 'text', 'label' => 'Mail enabled'],
            'mail_host' => ['type' => 'text', 'label' => 'SMTP host'],
            'mail_port' => ['type' => 'text', 'label' => 'SMTP port'],
            'mail_encryption' => ['type' => 'text', 'label' => 'Encryption'],
            'mail_username' => ['type' => 'text', 'label' => 'SMTP username'],
            'mail_from_address' => ['type' => 'text', 'label' => 'From address'],
            'mail_from_name' => ['type' => 'text', 'label' => 'From name'],
            'mail_notify_to' => ['type' => 'text', 'label' => 'Notify To'],
            'mail_notify_cc' => ['type' => 'text', 'label' => 'Notify CC'],
        ];

        foreach ($map as $key => $meta) {
            if (! array_key_exists($key, $data)) {
                continue;
            }
            $value = $data[$key];
            if ($key === 'mail_enabled') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
            }
            CmsSetting::setValue($key, (string) $value, self::GROUP, $meta['type'], $meta['label']);
        }

        if ($updatePassword && filled($data['mail_password'] ?? null)) {
            CmsSetting::setValue(
                'mail_password',
                Crypt::encryptString((string) $data['mail_password']),
                self::GROUP,
                'password',
                'SMTP password'
            );
        }
    }

    public static function apply(): void
    {
        $v = self::values();

        Config::set('mail.default', 'smtp');
        Config::set('mail.mailers.smtp.transport', 'smtp');
        Config::set('mail.mailers.smtp.host', $v['mail_host']);
        Config::set('mail.mailers.smtp.port', $v['mail_port']);
        Config::set('mail.mailers.smtp.username', $v['mail_username']);
        Config::set('mail.mailers.smtp.password', $v['mail_password']);
        Config::set('mail.mailers.smtp.scheme', $v['mail_encryption'] === 'ssl' ? 'smtps' : ($v['mail_encryption'] === 'tls' ? 'smtp' : null));
        Config::set('mail.from.address', $v['mail_from_address']);
        Config::set('mail.from.name', $v['mail_from_name']);
    }

    public static function isReady(): bool
    {
        $v = self::values();

        return $v['mail_enabled']
            && $v['mail_host'] !== ''
            && $v['mail_username'] !== ''
            && $v['mail_password'] !== ''
            && $v['mail_from_address'] !== '';
    }
}
