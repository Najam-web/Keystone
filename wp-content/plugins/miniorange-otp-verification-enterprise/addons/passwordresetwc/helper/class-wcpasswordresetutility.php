<?php


namespace OTP\Addons\passwordresetwc\Helper;

use OTP\Helper\MoUtility;
class WCPasswordResetUtility
{
    public static function is_addon_activated()
    {
        MoUtility::is_addon_activated();
    }
}
