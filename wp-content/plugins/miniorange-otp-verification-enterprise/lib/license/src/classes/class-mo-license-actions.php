<?php


namespace OTP\LicenseLibrary\Classes;

use OTP\LicenseLibrary\Handlers\Mo_License_Actions_Handler;
use OTP\LicenseLibrary\Mo_License_Config;
use OTP\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\101\102\x53\x50\x41\x54\x48")) {
    goto w_g;
}
exit;
w_g:
class Mo_License_Actions
{
    private $license_action_handler;
    public function __construct($N7x)
    {
        $this->license_action_handler = $N7x;
        $this->add_license_actions();
    }
    public function add_license_actions()
    {
        add_action("\151\156\151\164", array($this->license_action_handler, "\162\165\x6e\137\x6c\151\x63\x65\x6e\x73\145\137\x63\162\157\x6e"));
        add_action("\141\144\x6d\151\156\137\x69\x6e\x69\164", array($this->license_action_handler, "\x64\151\163\x6d\151\163\x73\x5f\x61\144\155\151\x6e\137\154\x69\143\x65\x6e\163\x65\x5f\x6e\157\x74\x69\143\145"));
        add_action("\141\144\x6d\x69\x6e\137\x69\x6e\151\164", array($this->license_action_handler, "\162\145\x66\x72\x65\163\x68\x5f\141\144\x6d\151\156\x5f\167\151\x64\x67\145\x74\137\145\x78\x70\x69\162\x79"));
    }
}
