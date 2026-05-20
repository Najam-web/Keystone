<?php


namespace OTP\LicenseLibrary\Utils;

use OTP\LicenseLibrary\Classes\Mo_AESEncryption;
use OTP\LicenseLibrary\Classes\Mo_License_Dao;
use OTP\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use OTP\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use OTP\LicenseLibrary\Classes\Mo_License_Constants;
use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Mo_License_Service;
if (defined("\x41\x42\x53\x50\x41\124\110")) {
    goto TtM;
}
exit;
TtM:
class Mo_License_Service_Utility
{
    public static function check_customer_login()
    {
        $XZ = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_EMAIL_OPTION);
        $n4 = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if (!$XZ) {
            goto ZUp;
        }
        if (!$n4 || !is_numeric(trim($n4))) {
            goto DZl;
        }
        goto iCm;
        ZUp:
        throw new Mo_License_Missing_Customer_Email_Exception();
        goto iCm;
        DZl:
        throw new Mo_License_Missing_Or_Invalid_Customer_Key_Exception();
        iCm:
    }
    public static function check_customer_login_and_license()
    {
        self::check_customer_login();
        $MS = Mo_License_Dao::mo_get_option(Mo_License_Config::LICENSE_KEY_OPTION);
        if ($MS) {
            goto oO4;
        }
        throw new Mo_License_Missing_License_Key_Exception();
        oO4:
    }
    public static function is_license_grace_expired()
    {
        $xPT = self::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($xPT) {
            goto n2C;
        }
        throw new Mo_License_Invalid_Expiry_Date_Exception();
        n2C:
        try {
            $H0s = gmdate("\131\55\155\x2d\x64", strtotime($xPT));
            $kp8 = strtotime("\x2b" . Mo_License_Config::GRACE_PERIOD_DAYS . "\x20\x64\141\x79\163", strtotime($xPT));
            $asI = gmdate("\x59\55\155\55\144", $kp8);
            $CQI = new \DateTime();
            $CQI = $CQI->format("\x59\55\x6d\55\x64");
        } catch (\Exception $N2) {
            throw new Mo_License_Unknown_Error_Exception();
        }
        if ($CQI > $asI) {
            goto I6m;
        }
        if ($CQI > $H0s) {
            goto iEN;
        }
        goto FZ_;
        I6m:
        throw new Mo_License_Grace_Expired_Exception();
        goto FZ_;
        iEN:
        return self::return_false_with_code("\x4c\111\103\x45\116\x53\x45\x5f\111\x4e\x5f\x47\x52\x41\x43\x45");
        FZ_:
        return self::return_false_with_code("\114\x49\103\x45\x4e\x53\105\x5f\126\x41\x4c\x49\104");
    }
    public static function return_true_with_code($vm)
    {
        return array("\x53\124\x41\x54\125\123" => true, "\103\x4f\104\x45" => $vm);
    }
    public static function return_false_with_code($vm)
    {
        return array("\x53\124\101\x54\x55\x53" => false, "\103\x4f\x44\105" => $vm);
    }
    public static function mo_decrypt_data($od)
    {
        $j1 = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $HcE = Mo_AESEncryption::decrypt_data($od, $j1);
        return $HcE;
    }
    public static function mo_encrypt_data($od)
    {
        $j1 = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $NqX = Mo_AESEncryption::encrypt_data($od, $j1);
        return $NqX;
    }
}
