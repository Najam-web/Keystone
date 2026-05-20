<?php


namespace OTP\LicenseLibrary\Classes;

use OTP\LicenseLibrary\Mo_License_Config;
if (defined("\101\102\x53\x50\101\x54\110")) {
    goto ZG9;
}
exit;
ZG9:
class Mo_License_Constants
{
    const VERSION = "\x31\x2e\60\x2e\x35";
    const HOSTNAME = "\150\164\164\160\163\x3a\57\x2f\154\157\147\151\x6e\x2e\x78\145\x63\x75\162\151\146\171\56\143\x6f\x6d";
    const EPOCH_DATE = "\x4a\141\156\x75\141\162\x79\40\x31\x2c\40\61\71\67\x30";
    const LAST_CHECK_TIME_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\156\137\143\x68\145\143\x6b\137\164";
    const LICENSE_EXPIRY_DATE_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\145\x64";
    const EXPIRY_NOTICE_CLOSE_OPTION = Mo_License_Config::OPTION_PREFIX . "\x65\x78\160\137\156\157\x74\x69\143\145\137\143\154\157\163\x65";
    const LICENSE_EXPIRED_OPTION = Mo_License_Config::OPTION_PREFIX . "\154\x69\x63\x65\x6e\x73\145\137\x65\x78\x70\x69\x72\145\144";
    const DASHBOARD_WIDGET_ID = Mo_License_Config::OPTION_PREFIX . "\154\151\143\x65\x6e\x73\145\137\x64\145\164\x61\151\154\x73\137\167\x69\x64\x67\x65\164";
    const DASHBOARD_WIDGET_REFRESH_ID = Mo_License_Config::OPTION_PREFIX . "\162\x65\146\162\145\163\x68\x5f\145\170\160\151\x72\x79";
    const ADMIN_NOTICE_DISMISS_ID = Mo_License_Config::OPTION_PREFIX . "\x6c\151\x63\x65\156\163\145\137\141\x64\155\x69\x6e\137\x6e\157\x74\x69\143\145\137\144\151\x73\x6d\151\x73\x73";
    const ADMIN_ERROR_MESSAGE = "\124\150\145\x20\x6c\x69\156\153\x20\171\x6f\x75\x20\x66\157\x6c\154\157\x77\x65\144\x20\150\x61\163\x20\x65\170\160\151\x72\x65\144\x2e\40\x4f\x72\40\171\157\165\162\40\x70\154\165\x67\151\156\x20\154\x69\143\x65\x6e\x73\145\40\x69\x73\40\151\156\x76\141\x6c\x69\x64\x2e";
    const EXPIRY_IN_30_TO_60_DAYS = 60;
    const EXPIRY_IN_10_TO_30_DAYS = 30;
    const EXPIRY_IN_10_DAYS = 10;
    const GRACE_PERIOD_STARTED = 0;
    const GRACE_PERIOD_EXPIRED = "\107\x52\x41\103\x45\137\105\130\120\x49\x52\x45\104";
    const ENVIRONMENT_SPECIFIC_HOOKS = array("\144\x61\x73\x68\x62\157\141\x72\x64\x5f\x77\x69\x64\147\145\x74" => array("\156\145\x74\167\x6f\162\153" => "\x77\160\137\156\x65\x74\x77\x6f\162\x6b\x5f\x64\141\163\150\142\x6f\141\162\144\x5f\163\145\164\165\160", "\x73\x74\141\156\x64\141\x6c\x6f\156\145" => "\x77\160\137\144\141\163\150\142\x6f\141\x72\144\x5f\163\x65\164\x75\x70"), "\141\144\155\x69\x6e\137\156\x6f\x74\x69\x63\145" => array("\x6e\145\x74\167\x6f\x72\153" => "\x6e\145\164\167\157\x72\153\137\141\x64\155\x69\x6e\x5f\x6e\x6f\x74\x69\143\145\163", "\x73\164\141\x6e\x64\141\154\x6f\156\145" => "\x61\x64\x6d\151\156\137\156\157\x74\x69\143\x65\x73"));
    public static function get_constants()
    {
        try {
            $Alf = new \ReflectionClass(static::class);
            return $Alf->getConstants();
        } catch (\ReflectionException $N2) {
            return array();
        }
    }
}
