<?php


namespace OTP\Addons\CountryCode;

use OTP\Helper\AddOnList;
use OTP\Objects\AddOnInterface;
use OTP\Objects\BaseAddOn;
use OTP\Traits\Instance;
use OTP\Addons\CountryCode\Handler\SelectedCountry;
if (defined("\x41\x42\123\120\x41\124\110")) {
    goto VY;
}
exit;
VY:
require "\x61\x75\x74\157\x6c\157\141\x64\x2e\x70\150\160";
if (class_exists("\x53\145\x6c\x65\143\x74\x65\x64\103\x6f\165\156\164\x72\x79\103\x6f\x64\145")) {
    goto fE;
}
final class SelectedCountryCode extends BaseAddOn implements AddOnInterface
{
    use Instance;
    public function __construct()
    {
        add_action("\155\157\137\157\x74\x70\x5f\166\x65\162\x69\x66\151\143\141\164\151\157\x6e\137\x64\145\x6c\x65\x74\145\137\141\x64\x64\x6f\x6e\x5f\x6f\160\x74\151\x6f\x6e\163", array($this, "\x6d\157\x5f\x73\143\137\144\145\x6c\x65\x74\145\x5f\141\144\x64\157\156"), 1);
        parent::__construct();
    }
    public function initialize_handlers()
    {
        $W0 = AddOnList::instance();
        $Ph = SelectedCountry::instance();
        $W0->add($Ph->getAddOnKey(), $Ph);
    }
    public function initialize_helpers()
    {
        SelectedCountry::instance();
    }
    public function show_addon_settings_page()
    {
        include SC_DIR . "\143\157\x6e\x74\x72\x6f\154\x6c\x65\162\163\x2f\155\x61\151\x6e\x2d\x63\157\156\164\x72\x6f\154\154\145\x72\56\x70\x68\160";
    }
    public function mo_sc_delete_addon()
    {
        delete_site_option("\x6d\x6f\x5f\x73\x63\x5f\143\157\x64\x65\x5f\143\157\165\156\164\x72\x79\143\157\x64\145\137\145\156\x61\142\154\145");
        delete_site_option("\155\157\x5f\x73\x63\137\x63\157\x64\145\x5f\163\145\154\x65\x63\x74\145\144\x5f\143\157\165\x6e\164\x72\x79\x5f\x6c\151\x73\x74");
    }
}
fE:
