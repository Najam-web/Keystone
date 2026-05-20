<?php


namespace OTP\LicenseLibrary\Classes;

use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Utils\Mo_License_API_Utility;
if (defined("\101\102\123\120\x41\124\110")) {
    goto ZoZ;
}
exit;
ZoZ:
class Mo_License_API_Client
{
    public static function fetch_license_info()
    {
        $Ij = Mo_License_Constants::HOSTNAME . "\57\x6d\x6f\x61\163\57\162\145\163\164\57\143\x75\x73\164\x6f\155\x65\x72\x2f\154\x69\143\145\156\163\145";
        $n4 = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if ($n4) {
            goto vsU;
        }
        return false;
        vsU:
        $EH4 = Mo_License_API_Utility::get_current_time_in_millis($n4);
        $GK = array("\143\x75\163\164\x6f\155\x65\x72\x49\x64" => $n4, "\x61\160\160\x6c\151\x63\141\x74\151\157\156\x4e\141\155\x65" => Mo_License_Config::APPLICATION);
        $Wt = Mo_License_API_Utility::get_api_headers($n4, $EH4["\x6d\151\154\x6c\x69\x54\151\x6d\x65"], $EH4["\150\x61\x73\x68"]);
        $NE = Mo_License_API_Utility::get_api_args($GK, $Wt);
        $Qg = Mo_License_API_Utility::mo_wp_remote_call($Ij, $NE);
        return $Qg;
    }
}
