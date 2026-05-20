<?php


namespace OTP\Addons\ipbasedropdown;

use OTP\Helper\AddOnList;
use OTP\Objects\AddOnInterface;
use OTP\Objects\BaseAddOn;
use OTP\Traits\Instance;
use OTP\Addons\ipbasedropdown\Handler\IpBaseCountry;
if (defined("\101\x42\123\120\101\x54\x48")) {
    goto zh;
}
exit;
zh:
require "\x61\165\x74\x6f\154\157\141\144\56\160\x68\160";
if (class_exists("\x45\156\141\142\x6c\x65\x49\x70\x42\x61\x73\145\103\x6f\165\x6e\x74\x72\171\x43\157\x64\145")) {
    goto NB;
}
final class EnableIpBaseCountryCode extends BaseAddOn implements AddOnInterface
{
    use Instance;
    public function __construct()
    {
        add_action("\155\157\x5f\157\164\160\137\166\145\162\x69\146\x69\x63\x61\x74\151\x6f\x6e\137\x64\145\154\145\164\x65\x5f\x61\144\144\x6f\x6e\x5f\157\160\164\151\157\156\x73", array($this, "\155\x6f\137\163\x63\x5f\x64\x65\154\x65\x74\145\137\141\x64\144\157\156"), 1);
        parent::__construct();
    }
    public function initialize_handlers()
    {
        $W0 = AddOnList::instance();
        $Ph = IpBaseCountry::instance();
        $W0->add($Ph->getAddOnKey(), $Ph);
    }
    public function initialize_helpers()
    {
        IpBaseCountry::instance();
    }
    public function show_addon_settings_page()
    {
        include IBC_DIR . "\x63\x6f\156\164\162\157\154\x6c\x65\x72\163\57\x6d\x61\x69\156\x2d\143\157\156\x74\162\157\154\x6c\x65\162\x2e\x70\x68\160";
    }
    public function mo_sc_delete_addon()
    {
        delete_site_option("\x6d\157\137\163\143\x5f\x63\x6f\x64\x65\137\x63\x6f\x75\x6e\x74\x72\171\143\x6f\144\x65\137\145\x6e\x61\x62\x6c\x65");
        delete_site_option("\x6d\157\137\x73\143\x5f\143\157\x64\x65\x5f\x73\x65\154\145\x63\x74\x65\x64\137\x63\157\x75\156\164\x72\x79\137\154\151\x73\x74");
    }
}
NB:
