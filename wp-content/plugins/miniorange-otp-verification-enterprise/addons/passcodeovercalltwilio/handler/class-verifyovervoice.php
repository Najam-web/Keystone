<?php


namespace OTP\Addons\PasscodeOverCalltwilio\Handler;

use OTP\Addons\PasscodeOverCalltwilio\Helper\MoVerifyOverCall;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
use OTP\Objects\BaseAddOnHandler;
use OTP\Objects\SMSNotification;
use OTP\Traits\Instance;
use OTP\Helper\MoFormDocs;
use WC_Emails;
use WC_Order;
if (class_exists("\126\x65\162\x69\146\x79\x4f\166\145\162\x56\157\x69\x63\145")) {
    goto Ns;
}
class VerifyOverVoice extends BaseAddOnHandler
{
    use Instance;
    private $notification_settings;
    public function __construct()
    {
        parent::__construct();
        $Hz = get_moc_option("\x6d\x6f\143\137\x65\156\x61\x62\x6c\x65\x64");
        if ($Hz) {
            goto ke;
        }
        return;
        ke:
        if ($this->moAddOnV()) {
            goto E6;
        }
        return;
        E6:
        add_filter("\x6f\x74\x70\137\157\166\x65\x72\137\143\x61\x6c\154\137\x61\143\x74\151\x76\x61\164\151\157\x6e", array($this, "\163\x65\x74\x5f\x6f\164\160\137\157\166\145\162\x5f\x63\141\154\x6c"), 1);
    }
    public function set_otp_over_call($CY)
    {
        return "\x50\110\117\116\x45\x20\126\105\x52\111\106\111\103\101\x54\111\x4f\x4e";
    }
    public function set_addon_key()
    {
        $this->add_on_key = "\157\x74\160\x5f\157\x76\x65\x72\137\143\141\154\x6c\137\x61\x64\x64\157\156";
    }
    public function set_add_on_desc()
    {
        $this->add_on_desc = array(mo_("\x53\x65\156\x64\x20\x4f\124\x50\40\x4f\166\145\x72\x20\103\141\154\154\x20\151\x6e\x73\164\145\x64\40\157\x66\x20\123\115\123"), mo_("\103\157\x75\x6e\164\x72\171\40\x63\157\144\x65\x20\144\162\x6f\x70\x64\x6f\167\x6e\x20\167\151\154\154\x20\142\x65\40\x61\154\164\x65\x72\x65\x64\x20\x61\x63\x63\157\162\144\151\x6e\x67\x6c\171"), mo_("\x48\141\x73\x73\154\145\55\x46\x72\145\145\x20\x53\145\x74\165\160"));
    }
    public function set_add_on_name()
    {
        $this->addon_name = mo_("\117\124\x50\x20\x4f\166\145\162\x20\103\x61\x6c\x6c");
    }
    public function set_settings_url()
    {
        $MB = isset($_SERVER["\122\105\x51\x55\105\x53\124\137\125\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\121\x55\x45\123\x54\x5f\125\x52\x49"])) : '';
        $this->settings_url = add_query_arg(array("\141\x64\x64\x6f\x6e" => "\x6d\x6f\x5f\x6f\x74\160\x5f\x6f\166\145\x72\137\x63\141\x6c\154"), $MB);
    }
    public function set_add_on_video()
    {
    }
    public function set_add_on_docs()
    {
    }
}
Ns:
