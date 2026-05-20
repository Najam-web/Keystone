<?php


namespace OTP\LicenseLibrary\Handlers;

use OTP\LicenseLibrary\Classes\Mo_License_Constants;
use OTP\LicenseLibrary\Classes\Mo_License_Library;
use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Mo_License_Service;
use OTP\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\101\x42\x53\120\x41\124\110")) {
    goto iOO;
}
exit;
iOO:
class Mo_License_Add_View_Handler
{
    private $license_views;
    public function __construct($wjM)
    {
        $this->license_views = $wjM;
    }
    public function add_admin_license_notice()
    {
        if (!current_user_can("\x6d\141\156\x61\147\x65\137\x6f\x70\164\151\157\x6e\163")) {
            goto o2D;
        }
        $DkF = $this->license_views->get_license_notice();
        echo $DkF;
        o2D:
    }
    public function add_dashboard_license_widget()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\155\x61\156\141\x67\x65\x5f\157\x70\164\151\x6f\156\x73"))) {
            goto Lym;
        }
        global $wp_meta_boxes;
        wp_add_dashboard_widget(Mo_License_Constants::DASHBOARD_WIDGET_ID, Mo_License_Config::PLUGIN_NAME, array($this->license_views, "\144\151\x73\x70\154\141\171\x5f\144\141\x73\150\x62\157\x61\162\144\137\x77\x69\144\147\x65\164"));
        $QIU = "\144\x61\163\150\x62\157\141\162\x64";
        if (!("\x6e\x65\164\167\157\x72\x6b" === Mo_License_Library::$environment_type)) {
            goto pLc;
        }
        $QIU = "\x64\x61\163\x68\142\x6f\x61\162\x64\55\x6e\145\x74\167\157\x72\153";
        pLc:
        $AvH = $wp_meta_boxes[$QIU]["\x6e\x6f\x72\x6d\141\154"]["\143\157\x72\145"];
        $V6o = array(Mo_License_Constants::DASHBOARD_WIDGET_ID => $AvH[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        unset($AvH[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        $AvH = !empty($AvH) ? $AvH : array();
        $Le3 = array_merge($V6o, $AvH);
        $wp_meta_boxes[$QIU]["\156\157\162\155\141\154"]["\143\x6f\162\145"] = $Le3;
        Lym:
    }
    public function add_plugin_license_scripts()
    {
        wp_enqueue_style("\x6d\157\137\163\141\x6d\154\x5f\154\x69\143\145\156\x73\x65\137\166\151\145\x77\x5f\x73\164\171\154\x65", MO_OTP_LICENSE_LIBRARY_PATH . "\166\151\x65\x77\163\57\151\156\x63\154\165\x64\x65\163\x2f\143\163\163\57\154\x69\x63\x65\156\163\x65\x2d\x76\151\145\167\163\55\x73\x74\x79\154\145\56\143\163\x73", array(), Mo_License_Constants::VERSION);
    }
}
