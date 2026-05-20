<?php


namespace OTP\Addons\ipbasedropdown\Handler;

if (defined("\101\102\x53\120\x41\x54\110")) {
    goto lq;
}
exit;
lq:
use OTP\Objects\BaseAddOnHandler;
use OTP\Traits\Instance;
use OTP\Helper\MoFormDocs;
if (class_exists("\x49\x70\102\x61\163\x65\x43\157\165\x6e\x74\x72\x79")) {
    goto MU;
}
class IpBaseCountry extends BaseAddOnHandler
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        if ($this->moAddOnV()) {
            goto JR;
        }
        return;
        JR:
        EnableIpBaseCountryCode::instance();
    }
    public function set_addon_key()
    {
        $this->add_on_key = "\151\x70\137\142\141\x73\145\x5f\143\157\x75\x6e\164\162\x79\x5f\143\157\144\145\x5f\141\x64\144\x6f\156";
    }
    public function set_add_on_desc()
    {
        $this->add_on_desc = array(mo_("\x53\x65\x6c\145\x63\164\x20\164\150\x65\151\162\40\143\x6f\x75\x6e\164\162\171\x20\x69\156\x20\144\x72\x6f\160\x64\x6f\x77\x6e\40\x62\141\163\145\144\x20\x6f\156\40\x74\x68\x65\x69\162\40\x49\x50\40\141\x64\144\x72\145\163\163\40\157\x72\x20\147\145\x6f\x6c\x6f\143\141\164\x69\x6f\156\40\x64\x61\164\141"), mo_("\105\156\x68\x61\x6e\x63\x65\163\x20\165\163\145\162\x20\145\170\160\x65\x72\151\145\x6e\x63\x65"), mo_("\123\x69\155\160\x6c\151\146\x79\40\164\150\x65\40\143\x6f\x75\156\164\162\171\40\163\145\x6c\145\143\x74\151\157\x6e\x20\x70\x72\x6f\143\145\163\163"));
    }
    public function set_add_on_name()
    {
        $this->addon_name = mo_("\107\x65\x6f\154\x6f\x63\x61\x74\x69\x6f\x6e\57\111\120\x20\102\x61\163\x65\x20\103\157\x75\156\164\x72\171\x20\x43\x6f\144\x65\x20\104\162\157\160\144\x6f\167\156\x2e");
    }
    public function set_settings_url()
    {
        $MB = isset($_SERVER["\122\x45\x51\x55\x45\123\x54\x5f\125\122\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\121\x55\105\123\x54\x5f\125\x52\111"])) : '';
        $this->settings_url = add_query_arg(array("\x61\x64\144\157\156" => "\x65\x6e\141\142\154\x65\151\x70\142\x61\163\x65\143\157\165\156\164\x72\171\143\157\x64\145"), $MB);
    }
    public function set_add_on_docs()
    {
        $this->add_on_docs = MoFormDocs::SELECTED_COUNTRY_CODE_ADDON_LINK["\147\165\151\144\x65\x4c\x69\x6e\153"];
    }
    public function set_add_on_video()
    {
        $this->add_on_video = MoFormDocs::SELECTED_COUNTRY_CODE_ADDON_LINK["\166\151\x64\x65\157\114\151\x6e\x6b"];
    }
}
MU:
