<?php


namespace OTP\Addons\CountryCode\Handler;

use OTP\Objects\BaseAddOnHandler;
use OTP\Traits\Instance;
use OTP\Helper\MoFormDocs;
class SelectedCountry extends BaseAddOnHandler
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        if ($this->moAddOnV()) {
            goto Bg;
        }
        return;
        Bg:
        SelectedCountryCode::instance();
    }
    public function set_addon_key()
    {
        $this->add_on_key = "\x73\x65\x6c\x65\143\164\x65\144\137\143\157\165\x6e\x74\x72\x79\137\141\x64\144\x6f\156";
    }
    public function set_add_on_desc()
    {
        $this->add_on_desc = array(mo_("\x41\x64\144\40\143\157\165\x6e\164\162\151\x65\163\x20\146\x6f\162\x20\x77\150\151\x63\x68\x20\171\x6f\x75\40\x77\x69\x73\150\x20\164\157\40\x65\x6e\x61\x62\x6c\x65\x20\x4f\x54\x50\40\x56\145\x72\151\x66\151\x63\141\x74\151\157\156"), mo_("\103\x6f\165\156\x74\x72\171\40\x63\157\144\x65\x20\x64\162\157\160\x64\x6f\167\156\40\x77\x69\154\x6c\x20\x62\x65\40\141\x6c\164\145\162\145\144\40\141\143\x63\157\x72\144\x69\156\x67\154\171"), mo_("\x42\154\x6f\x63\x6b\x20\x6f\164\x68\145\x72\40\x63\x6f\x75\156\x74\x72\151\x65\163"));
    }
    public function set_add_on_name()
    {
        $this->addon_name = mo_("\117\x54\x50\40\126\145\x72\x69\x66\151\x63\141\x74\151\x6f\x6e\40\146\157\x72\x20\123\x65\x6c\x65\x63\x74\x65\x64\40\103\157\x75\156\x74\x72\151\x65\x73\x20\117\156\x6c\171");
    }
    public function set_settings_url()
    {
        $MB = isset($_SERVER["\122\x45\121\x55\x45\x53\x54\137\125\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\121\125\x45\123\x54\x5f\125\122\x49"])) : '';
        $this->settings_url = add_query_arg(array("\141\x64\144\157\x6e" => "\163\145\x6c\x65\x63\164\145\144\143\x6f\165\156\x74\162\x79\143\x6f\144\x65"), $MB);
    }
    public function set_add_on_docs()
    {
        $this->add_on_docs = MoFormDocs::SELECTED_COUNTRY_CODE_ADDON_LINK["\x67\165\x69\144\x65\x4c\151\156\x6b"];
    }
    public function set_add_on_video()
    {
        $this->add_on_video = MoFormDocs::SELECTED_COUNTRY_CODE_ADDON_LINK["\166\151\x64\x65\x6f\114\x69\156\x6b"];
    }
}
