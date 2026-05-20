<?php


namespace OTP\LicenseLibrary\Utils;

use OTP\LicenseLibrary\Classes\Mo_License_Constants;
use OTP\LicenseLibrary\Classes\Mo_License_Dao;
use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Mo_License_Service;
if (defined("\x41\102\x53\x50\x41\x54\110")) {
    goto OFl;
}
exit;
OFl:
class Mo_License_View_Utility
{
    public static function get_expiry_admin_notice_class($mWk)
    {
        if ($mWk > 10) {
            goto kea;
        }
        if ($mWk <= 10) {
            goto HdT;
        }
        goto c12;
        kea:
        return "\156\157\164\x69\x63\x65\55\167\x61\x72\x6e\151\x6e\x67";
        goto c12;
        HdT:
        return "\x6e\157\164\x69\143\x65\55\145\x72\162\157\x72";
        c12:
        return '';
    }
    public static function get_admin_notice_html($mW9, $EOu)
    {
        $Nx = Mo_License_Config::$notice_html[$mW9];
        $Nx["\143\157\156\164\145\x6e\x74"] = strtr($Nx["\x63\x6f\156\164\x65\x6e\x74"], $EOu);
        return $Nx;
    }
    public static function get_notice_day_key($mWk)
    {
        if ($mWk <= 60 && $mWk > 30) {
            goto Ash;
        }
        if ($mWk <= 30 && $mWk > 10) {
            goto SbF;
        }
        if ($mWk <= 10 && $mWk >= 0) {
            goto uV0;
        }
        if ($mWk < 0 && $mWk >= -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto r1E;
        }
        if ($mWk < -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto oG8;
        }
        goto rA5;
        Ash:
        return Mo_License_Constants::EXPIRY_IN_30_TO_60_DAYS;
        goto rA5;
        SbF:
        return Mo_License_Constants::EXPIRY_IN_10_TO_30_DAYS;
        goto rA5;
        uV0:
        return Mo_License_Constants::EXPIRY_IN_10_DAYS;
        goto rA5;
        r1E:
        return Mo_License_Constants::GRACE_PERIOD_STARTED;
        goto rA5;
        oG8:
        return Mo_License_Constants::GRACE_PERIOD_EXPIRED;
        rA5:
        return false;
    }
    public static function get_widget_notice($EOu)
    {
        $k54 = '';
        $pl_ = Mo_License_Service::is_license_expired();
        if (true === $pl_["\x53\x54\x41\x54\125\123"]) {
            goto mOV;
        }
        if (false === $pl_["\123\124\x41\124\125\x53"] && "\114\x49\103\105\116\123\x45\137\x49\x4e\137\107\x52\101\x43\105" === $pl_["\103\117\104\105"]) {
            goto cKU;
        }
        if ($EOu["\43\43\162\x65\155\x61\151\156\151\156\147\137\144\x61\171\x73\43\43"] < 60) {
            goto Kn3;
        }
        goto UH6;
        mOV:
        $k54 = "\x59\x6f\165\x72\40\x70\154\165\147\x69\x6e\40\154\151\143\x65\x6e\x73\x65\x20\150\141\x73\40\145\170\x70\x69\x72\x65\144\x20\141\x6e\144\40\x74\150\145\40\160\x6c\x75\x67\151\x6e\x20\x68\x61\163\40\163\x74\157\x70\160\145\x64\x20\167\x6f\162\x6b\x69\156\x67\x2e\40\120\154\x65\x61\163\x65\40\74\x61\40\150\162\x65\x66\x3d\x22" . Mo_License_Config::RENEWAL_FAQ . "\x22\40\x74\x61\162\x67\145\x74\x3d\x22\x5f\x62\154\x61\156\153\42\x3e\x72\145\x6e\x65\167\40\x79\x6f\165\x72\40\154\x69\143\x65\x6e\163\x65\74\x2f\x61\x3e\40\151\155\155\x65\x64\151\141\164\x65\x6c\x79\x2e";
        goto UH6;
        cKU:
        $k54 = "\131\157\165\x20\141\x72\145\x20\143\165\162\162\145\156\164\154\x79\40\157\156\40\x67\x72\141\x63\145\40\x70\145\162\x69\x6f\144\40\146\x6f\x72\40\x72\x65\156\x65\167\x61\x6c\x2e\40" . esc_html($EOu["\43\43\x67\162\x61\x63\145\137\x64\x61\171\x73\137\x6c\145\146\x74\43\43"]) . "\x20\x64\x61\x79\163\x20\x6c\145\x66\x74\x20\x62\145\x66\157\x72\x65\40\123\x53\x4f\x20\151\x73\x20\x64\x69\x73\x61\142\154\145\144\x20\x6f\156\x20\171\x6f\165\162\x20\163\151\164\x65\x2e";
        goto UH6;
        Kn3:
        $k54 = "\x59\157\165\162\40\x70\x6c\x75\x67\151\156\40\x6c\x69\143\145\x6e\163\145\x20\x69\x73\x20\x67\157\x69\156\x67\x20\164\157\x20\145\170\160\151\x72\145\40\151\x6e\40" . esc_html($EOu["\x23\x23\x72\x65\155\141\151\156\151\156\x67\137\144\141\171\x73\43\43"]) . "\x20\144\141\171\163";
        UH6:
        return $k54;
    }
    public static function show_expiry_notice($mWk)
    {
        $g4u = Mo_License_Dao::mo_get_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION);
        if (!isset($mWk) || $mWk > 60) {
            goto AZX;
        }
        if ($mWk <= 10) {
            goto hj1;
        }
        if (!$g4u && $mWk <= 60) {
            goto wGq;
        }
        if ($g4u && $g4u > 30 && $mWk <= 30) {
            goto dUe;
        }
        goto zMB;
        AZX:
        return false;
        goto zMB;
        hj1:
        return true;
        goto zMB;
        wGq:
        return true;
        goto zMB;
        dUe:
        return true;
        zMB:
        return false;
    }
}
