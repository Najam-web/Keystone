<?php


namespace OTP\LicenseLibrary\Classes;

use OTP\LicenseLibrary\Handlers\Mo_License_Add_View_Handler;
use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\101\102\123\120\x41\124\110")) {
    goto Qb7;
}
exit;
Qb7:
class Mo_License_Add_View_Actions
{
    private $license_add_view_handler;
    public function __construct($EK0)
    {
        $this->license_add_view_handler = $EK0;
        $this->add_license_views();
    }
    public function add_license_views()
    {
        add_action("\141\144\155\151\x6e\137\x65\x6e\x71\x75\145\x75\x65\137\163\x63\162\x69\160\x74\163", array($this->license_add_view_handler, "\141\x64\144\137\x70\154\165\x67\x69\156\x5f\x6c\x69\x63\x65\156\163\145\x5f\x73\x63\x72\151\160\x74\x73"));
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\141\144\x6d\x69\156\x5f\156\x6f\x74\x69\143\x65"), array($this->license_add_view_handler, "\x61\144\144\x5f\x61\144\155\x69\156\x5f\x6c\151\x63\145\x6e\163\x65\137\156\x6f\x74\x69\143\145"));
        if (!Mo_License_Config::ADD_DASHBOARD_WIDGET) {
            goto WU6;
        }
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\144\x61\163\x68\142\157\141\x72\x64\x5f\167\x69\144\147\x65\x74"), array($this->license_add_view_handler, "\141\144\x64\137\x64\x61\163\x68\142\157\141\x72\x64\137\154\151\x63\145\156\x73\x65\137\x77\151\144\x67\x65\x74"));
        WU6:
    }
}
