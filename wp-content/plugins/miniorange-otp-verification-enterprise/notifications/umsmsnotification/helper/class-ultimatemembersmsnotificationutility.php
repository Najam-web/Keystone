<?php


namespace OTP\Notifications\UmSMSNotification\Helper;

if (defined("\101\x42\x53\120\x41\x54\110")) {
    goto nZL;
}
exit;
nZL:
use OTP\Helper\MoUtility;
if (class_exists("\x55\154\164\x69\x6d\x61\164\x65\x4d\x65\x6d\142\145\162\123\x4d\x53\116\x6f\164\151\146\x69\x63\x61\x74\151\157\x6e\x55\164\151\x6c\151\x74\171")) {
    goto FPh;
}
class UltimateMemberSMSNotificationUtility
{
    public static function get_admin_phone_number()
    {
        $TF = get_umsn_option("\x6e\157\164\x69\x66\151\x63\141\164\x69\x6f\x6e\137\x73\145\x74\164\x69\x6e\147\x73\137\x6f\160\164\151\157\156");
        if (!$TF) {
            goto Vuj;
        }
        $zad = $TF->get_um_new_user_admin_notif();
        $IBB = maybe_unserialize($zad->recipient);
        Vuj:
        return !empty($IBB) ? $IBB : '';
    }
    public static function is_addon_activated()
    {
        MoUtility::is_addon_activated();
    }
}
FPh:
