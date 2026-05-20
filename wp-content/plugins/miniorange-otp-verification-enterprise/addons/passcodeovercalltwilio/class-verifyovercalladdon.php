<?php


namespace OTP\Addons\PasscodeOverCalltwilio;

use OTP\Addons\PasscodeOverCalltwilio\Handler\VerifyOverVoice;
use OTP\Addons\PasscodeOverCalltwilio\Helper\MoVerifyOverCall;
use OTP\Helper\AddOnList;
use OTP\Objects\AddOnInterface;
use OTP\Objects\BaseAddOn;
use OTP\Traits\Instance;
if (defined("\x41\102\x53\x50\x41\x54\110")) {
    goto jI;
}
exit;
jI:
require "\141\165\x74\157\154\x6f\141\144\x2e\160\x68\160";
if (class_exists("\x56\145\x72\151\x66\x79\117\166\145\x72\x43\x61\154\x6c\101\x64\x64\x6f\156")) {
    goto h4;
}
final class VerifyOverCallAddon extends BaseAddon implements AddOnInterface
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        $this->updateValues();
    }
    public function initialize_handlers()
    {
        $W0 = AddOnList::instance();
        $Ph = VerifyOverVoice::instance();
        $W0->add($Ph->getAddOnKey(), $Ph);
    }
    public function initialize_helpers()
    {
        MoVerifyOverCall::instance();
    }
    public function show_addon_settings_page()
    {
        include MOC_DIR . "\57\x63\157\156\x74\162\x6f\154\154\x65\162\163\57\155\141\x69\x6e\x2d\143\157\x6e\164\162\x6f\154\x6c\x65\162\56\160\150\160";
    }
    public function mo_sms_notif_delete_options()
    {
        delete_site_option("\x6d\x6f\x5f\x6f\x74\x70\137\x63\141\x6c\x6c\137\156\x6f\x74\151\146\x69\x63\x61\164\151\x6f\156\x5f\163\145\164\x74\x69\156\147\163");
    }
    public function updateValues()
    {
        $od = $_POST;
        if (!(isset($od["\x6f\x70\x74\151\x6f\156"]) && "\155\157\x5f\160\x61\163\x73\x63\157\x64\x65\137\x6f\x76\x65\162\x5f\x76\157\x69\x63\x65\137\163\145\164\164\151\x6e\147\163" === $od["\157\160\x74\x69\x6f\156"])) {
            goto Tq;
        }
        isset($od["\x6d\x6f\137\143\x75\x73\164\x6f\155\x65\x72\x5f\166\141\154\x69\x64\x61\x74\151\x6f\x6e\137\x6f\x74\160\x5f\x6f\166\145\x72\x5f\143\x61\154\x6c"]) ? update_moc_option("\x6d\157\x63\137\145\156\141\142\154\145\144", true) : update_moc_option("\155\157\x63\x5f\x65\156\x61\142\x6c\x65\144", false);
        Tq:
    }
}
h4:
