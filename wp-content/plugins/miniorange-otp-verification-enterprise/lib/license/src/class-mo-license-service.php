<?php


namespace OTP\LicenseLibrary;

define("\x4d\117\x5f\117\124\x50\x5f\x4c\x49\103\105\x4e\123\105\137\114\111\102\122\x41\122\x59\x5f\120\101\124\x48", plugin_dir_url(__FILE__));
use OTP\LicenseLibrary\Classes\Mo_License_Constants;
use OTP\LicenseLibrary\Classes\Mo_License_Dao;
use OTP\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use OTP\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use OTP\LicenseLibrary\Utils\Mo_License_Service_Utility;
if (defined("\x41\102\x53\120\x41\x54\x48")) {
    goto juM;
}
exit;
juM:
class Mo_License_Service
{
    public static function is_license_expired()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
            $k7j = Mo_License_Service_Utility::is_license_grace_expired();
        } catch (Mo_License_Grace_Expired_Exception $N2) {
            return Mo_License_Service_Utility::return_true_with_code($N2::MESSAGE);
        } catch (Mo_License_Invalid_Expiry_Date_Exception $N2) {
            return Mo_License_Service_Utility::return_true_with_code($N2::MESSAGE);
        } catch (Mo_License_Missing_License_Key_Exception $N2) {
            return Mo_License_Service_Utility::return_true_with_code($N2::MESSAGE);
        } catch (Mo_License_Missing_Customer_Email_Exception $N2) {
            return Mo_License_Service_Utility::return_true_with_code($N2::MESSAGE);
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $N2) {
            return Mo_License_Service_Utility::return_true_with_code($N2::MESSAGE);
        } catch (Mo_License_Unknown_Error_Exception $N2) {
            return Mo_License_Service_Utility::return_true_with_code($N2::MESSAGE);
        }
        return Mo_License_Service_Utility::return_false_with_code($k7j["\103\117\104\x45"]);
    }
    public static function is_customer_license_verified()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
        } catch (Mo_License_Missing_Customer_Email_Exception $N2) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $N2) {
            return false;
        } catch (Mo_License_Missing_License_Key_Exception $N2) {
            return false;
        }
        return true;
    }
    public static function is_customer_logged_into_plugin()
    {
        try {
            Mo_License_Service_Utility::check_customer_login();
        } catch (Mo_License_Missing_Customer_Email_Exception $N2) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $N2) {
            return false;
        }
        return true;
    }
    public static function get_html_disabled_status($Vje = true)
    {
        if ($Vje) {
            goto YQ2;
        }
        $SoJ = self::is_customer_license_verified();
        goto Wd8;
        YQ2:
        $pl_ = self::is_license_expired();
        $SoJ = !$pl_["\x53\124\x41\x54\125\x53"];
        Wd8:
        if (!(false === $SoJ)) {
            goto GYg;
        }
        return "\x64\x69\x73\x61\142\x6c\145\144";
        GYg:
        return '';
    }
    public static function refresh_license_expiry()
    {
        $xPT = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$xPT) {
            goto Gx6;
        }
        self::update_license_expiry($xPT);
        return $xPT;
        Gx6:
        return false;
    }
    public static function mo_check_admin_referer($lH = -1, $Z0k = "\137\167\x70\x6e\x6f\156\143\145", $Vje = true)
    {
        $NkD = check_admin_referer($lH, $Z0k);
        $pl_ = false;
        if ($Vje) {
            goto eGo;
        }
        $SoJ = self::is_customer_license_verified();
        goto oQd;
        eGo:
        $pl_ = self::is_license_expired();
        $SoJ = !$pl_["\x53\x54\101\x54\125\123"];
        oQd:
        if (!(!$SoJ || !$NkD)) {
            goto x52;
        }
        wp_die(esc_html(Mo_License_Constants::ADMIN_ERROR_MESSAGE));
        x52:
        return true;
    }
    public static function mo_check_ajax_referer($JA = -1, $Z0k = false, $ete = true, $Vje = true)
    {
        if ($Vje) {
            goto nxM;
        }
        $SoJ = self::is_customer_license_verified();
        goto rTI;
        nxM:
        $pl_ = self::is_license_expired();
        $SoJ = !$pl_["\x53\124\101\124\125\x53"];
        rTI:
        $XlR = check_ajax_referer($JA, $Z0k, $ete);
        if (!(!$SoJ || !$XlR)) {
            goto EEc;
        }
        wp_send_json_error(array("\155\145\x73\163\141\x67\x65" => "\111\x6e\166\x61\x6c\151\x64\x20\114\151\143\x65\x6e\x73\x65\x20\x4b\x65\171\x2e"), 403);
        exit;
        EEc:
        wp_send_json_success(array("\x6d\x65\x73\x73\x61\147\145" => "\x52\x65\146\145\x72\145\162\40\166\x65\162\151\146\x69\145\144\x20\163\x75\143\143\145\163\x73\146\x75\x6c\154\171\x2e"), 200);
    }
    public static function get_expiry_remaining_days($xPT)
    {
        $rii = strtotime($xPT);
        $pVk = strtotime(gmdate("\131\55\x6d\x2d\x64"));
        $MpD = $rii - $pVk;
        $mWk = floor($MpD / (60 * 60 * 24));
        return $mWk;
    }
    public static function get_grace_days_left($xPT)
    {
        $mWk = self::get_expiry_remaining_days($xPT);
        if (!($mWk > 0)) {
            goto a_X;
        }
        return false;
        a_X:
        return Mo_License_Config::GRACE_PERIOD_DAYS + $mWk;
    }
    public static function get_disable_date($xPT)
    {
        return gmdate("\115\x20\x64\x2c\40\131", strtotime($xPT . "\53" . Mo_License_Config::GRACE_PERIOD_DAYS . "\40\x64\x61\x79\x73"));
    }
    public static function get_expiry_date()
    {
        $IX1 = Mo_License_Service_Utility::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($IX1) {
            goto EHC;
        }
        $IX1 = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if ($IX1) {
            goto Ip2;
        }
        $IX1 = Mo_License_Constants::EPOCH_DATE;
        Ip2:
        self::update_license_expiry($IX1);
        EHC:
        return $IX1;
    }
    public static function get_formatted_license_expiry_date($VIY)
    {
        try {
            $mxf = new \DateTime($VIY);
            $Mm = $mxf->getTimestamp();
            $VIY = gmdate("\x46\40\152\x2c\40\131", $Mm);
            return $VIY;
        } catch (\Exception $N2) {
            return $VIY;
        }
    }
    public static function is_customer_license_valid($uif = false, $Vje = true)
    {
        if ($Vje) {
            goto no2;
        }
        $SoJ = self::is_customer_license_verified();
        goto qmw;
        no2:
        $pl_ = self::is_license_expired();
        $SoJ = !$pl_["\x53\x54\101\x54\125\x53"];
        qmw:
        if (!(true === $SoJ)) {
            goto ULJ;
        }
        return $uif ? '' : true;
        ULJ:
        return $uif ? "\x64\x69\163\141\x62\x6c\145\144" : false;
    }
    public static function update_license_expiry($xPT)
    {
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION, Mo_License_Service_Utility::mo_encrypt_data(self::get_formatted_license_expiry_date($xPT)));
        $gQI = self::is_license_expired();
        if (true === $gQI["\x53\124\101\x54\125\123"]) {
            goto Alv;
        }
        if (!Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION)) {
            goto TtV;
        }
        self::reset_license_values();
        TtV:
        goto Dcj;
        Alv:
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION, true);
        Dcj:
    }
    public static function reset_license_values()
    {
        $dch = Mo_License_Constants::get_constants();
        foreach ($dch as $j1 => $no) {
            if (!(strpos($j1, "\117\120\124\x49\117\116") !== false)) {
                goto Seu;
            }
            delete_option($no);
            Seu:
            Zuf:
        }
        Ohz:
    }
}
