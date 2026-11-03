<?php

namespace App\Support;

/**
 * Xpert Logistics — company identity & contact (single source of truth).
 */
class Company
{
    public const NAME = 'Xpert Logistics';

    public const TAGLINE = 'We Run With Quality';

    public const PHONE = '+91 657-2277008';

    public const PHONE_TEL = '+916572277008';

    /** SMTP mailbox — used to send thank-you / notify mails. Not shown on the public site. */
    public const EMAIL_SUPPORT = 'support@xpertlogistics.co';

    /** Public contact email shown across the website. */
    public const EMAIL_INFO = 'info@xpertlogistics.co';

    public const HQ_CITY = 'Jamshedpur, Jharkhand, India';

    public const HQ_LABEL = 'Headquarters';

    public const HQ_ADDRESS = 'Road No-04, House No-02, Parwati Nagar, Jojobera, (Tata Motors South Gate), JH';

    /** Public SLA shown on contact / quote / top bar. */
    public const DESK_RESPONSE_SHORT = 'Desk reply in 15–30 min';

    public const DESK_RESPONSE = 'Get a response from the desk manager within 15–30 minutes';

    public static function phoneHref(): string
    {
        return 'tel:'.self::PHONE_TEL;
    }

    public static function supportMailHref(): string
    {
        return 'mailto:'.self::EMAIL_INFO;
    }

    public static function infoMailHref(): string
    {
        return 'mailto:'.self::EMAIL_INFO;
    }
}
