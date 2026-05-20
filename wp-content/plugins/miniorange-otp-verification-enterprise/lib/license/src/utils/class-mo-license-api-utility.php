<?php


namespace OTP\LicenseLibrary\Utils;

use OTP\LicenseLibrary\Classes\Mo_License_Dao;
use OTP\LicenseLibrary\Mo_License_Config;
if (defined("\101\102\123\120\x41\124\110")) {
    goto v3M;
}
exit;
v3M:
class Mo_License_API_Utility
{
    public static function get_current_time_in_millis($n4)
    {
        $S_ = Mo_License_Dao::mo_get_option(Mo_License_Config::API_KEY_OPTION);
        $ym = round(microtime(true) * 1000);
        $LX = $n4 . number_format($ym, 0, '', '') . $S_;
        $vt = hash("\x73\x68\x61\65\x31\62", $LX);
        $ym = number_format($ym, 0, '', '');
        return array("\x6d\x69\x6c\154\151\x54\x69\155\x65" => $ym, "\150\141\163\150" => $vt);
    }
    public static function get_api_headers($n4, $iMz, $vt)
    {
        return array("\103\157\156\x74\145\x6e\x74\x2d\x54\x79\x70\145" => "\x61\x70\x70\154\x69\143\x61\164\151\157\156\x2f\152\163\157\156", "\103\165\x73\164\157\155\x65\162\55\x4b\145\171" => $n4, "\x54\x69\155\145\163\x74\x61\155\160" => $iMz, "\101\165\x74\150\157\162\151\172\141\x74\x69\157\156" => $vt);
    }
    public static function get_api_args($GK, $Wt)
    {
        $Dn = wp_json_encode($GK);
        return array("\x6d\x65\x74\x68\157\144" => "\120\x4f\123\x54", "\142\157\144\x79" => $Dn, "\164\x69\x6d\145\x6f\x75\x74" => "\61\60", "\162\145\144\151\x72\x65\143\x74\x69\x6f\x6e" => "\65", "\x68\x74\164\160\166\145\x72\163\x69\x6f\x6e" => "\x31\56\x30", "\142\x6c\157\x63\x6b\x69\156\147" => true, "\150\145\x61\144\x65\162\163" => $Wt);
    }
    public static function mo_wp_remote_call($Ij, $NE = array(), $WbT = false)
    {
        if (!$WbT) {
            goto zK3;
        }
        $Qg = wp_remote_get($Ij, $NE);
        goto Zs4;
        zK3:
        $Qg = wp_remote_post($Ij, $NE);
        Zs4:
        if (!is_wp_error($Qg)) {
            goto gCc;
        }
        return false;
        goto Ao2;
        gCc:
        return $Qg["\142\157\144\171"];
        Ao2:
    }
}
