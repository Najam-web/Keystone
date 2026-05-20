<?php


namespace OTP\LicenseLibrary\Utils;

use OTP\LicenseLibrary\Classes\Mo_License_API_Client;
use OTP\LicenseLibrary\Classes\Mo_License_Constants;
use OTP\LicenseLibrary\Classes\Mo_License_Library;
use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Classes\Mo_License_Dao;
if (defined("\101\102\123\x50\101\124\x48")) {
    goto bPx;
}
exit;
bPx:
class Mo_License_Actions_Utility
{
    public static function fetch_license_expiry_date()
    {
        try {
            $ek9 = Mo_License_API_Client::fetch_license_info();
            if (!empty($ek9)) {
                goto g2n;
            }
            return false;
            g2n:
            $ek9 = json_decode($ek9, true);
            if (!(!empty($ek9["\163\164\x61\164\x75\x73"]) && strcasecmp($ek9["\163\164\141\164\x75\163"], "\x53\125\x43\103\x45\123\x53") === 0)) {
                goto HJZ;
            }
            if (empty($ek9["\154\151\143\145\x6e\x73\x65\x45\170\x70\x69\x72\x79"])) {
                goto erV;
            }
            return $ek9["\x6c\x69\x63\x65\x6e\x73\x65\x45\x78\160\151\162\171"];
            erV:
            return false;
            HJZ:
            return false;
        } catch (\Exception $N2) {
            return false;
        }
    }
    public static function get_current_environment_hook_name($YKk)
    {
        return Mo_License_Constants::ENVIRONMENT_SPECIFIC_HOOKS[$YKk][Mo_License_Library::$environment_type];
    }
    public static function get_environment_type()
    {
        if (!function_exists("\x69\x73\x5f\160\154\165\x67\151\156\137\141\x63\164\151\x76\145\137\146\x6f\162\137\x6e\145\x74\x77\157\x72\x6b")) {
            require_once ABSPATH . "\x2f\167\160\55\141\x64\x6d\x69\156\57\x69\156\x63\154\165\x64\145\x73\x2f\x70\x6c\165\147\x69\156\56\160\x68\x70";
        }
        $xsF = explode("\x2f", Mo_License_Config::PLUGIN_FILE);
        $Ab9 = (array) Mo_License_Dao::mo_get_option("\x61\x63\x74\x69\x76\x65\x5f\x73\151\164\145\x77\x69\144\145\x5f\160\x6c\x75\147\x69\156\163", array());
        if (is_plugin_active_for_network(Mo_License_Config::PLUGIN_FILE)) {
            goto z4S;
        }
        if (!empty($Ab9)) {
            goto aZt;
        }
        goto LYW;
        z4S:
        return "\x6e\145\x74\x77\157\162\x6b";
        goto LYW;
        aZt:
        foreach ($Ab9 as $EX => $no) {
            if (!(strpos($EX, $xsF[0]) !== false)) {
                goto yR4;
            }
            return "\x6e\x65\164\x77\x6f\162\x6b";
            yR4:
            iWx:
        }
        kbs:
        LYW:
        return "\163\164\141\156\144\x61\x6c\157\x6e\x65";
    }
}
