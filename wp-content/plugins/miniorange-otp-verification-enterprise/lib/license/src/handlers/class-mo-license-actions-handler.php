<?php


namespace OTP\LicenseLibrary\Handlers;

use OTP\LicenseLibrary\Classes\Mo_License_Constants;
use OTP\LicenseLibrary\Classes\Mo_License_Dao;
use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Mo_License_Service;
use OTP\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use OTP\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\x41\102\x53\120\101\124\x48")) {
    goto VTe;
}
exit;
VTe:
class Mo_License_Actions_Handler
{
    private $license_expiry_date;
    public function __construct($IX1)
    {
        $this->license_expiry_date = $IX1;
    }
    public function run_license_cron()
    {
        if (Mo_License_Service::is_customer_license_verified()) {
            goto amN;
        }
        return;
        amN:
        $HjW = Mo_License_Dao::mo_get_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION);
        if (!$HjW) {
            goto dwE;
        }
        $HjW = intval($HjW);
        if (!(time() - $HjW < 3600 * 24 * Mo_License_Config::LICENSE_CRON_INTERVAL)) {
            goto hfF;
        }
        return;
        hfF:
        dwE:
        $xPT = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$xPT) {
            goto w57;
        }
        Mo_License_Service::update_license_expiry($xPT);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION, time());
        w57:
    }
    public function dismiss_admin_license_notice()
    {
        if (!(current_user_can("\155\x61\x6e\x61\147\x65\137\157\160\164\x69\157\x6e\x73") && !empty($_POST["\x6f\160\x74\151\x6f\x6e"]) && Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID === $_POST["\157\160\x74\151\157\x6e"] && check_admin_referer(Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID))) {
            goto F0f;
        }
        $mWk = Mo_License_Service::get_expiry_remaining_days($this->license_expiry_date);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION, $mWk);
        F0f:
    }
    public function refresh_admin_widget_expiry()
    {
        if (!(current_user_can("\x6d\x61\156\141\147\x65\x5f\x6f\x70\x74\x69\157\156\163") && !empty($_POST["\157\160\x74\x69\x6f\x6e"]) && Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID === $_POST["\x6f\x70\164\x69\x6f\156"] && check_admin_referer(Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID))) {
            goto gCj;
        }
        Mo_License_Service::refresh_license_expiry();
        gCj:
    }
}
