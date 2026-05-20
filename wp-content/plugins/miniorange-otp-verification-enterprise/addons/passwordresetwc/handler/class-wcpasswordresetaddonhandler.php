<?php


namespace OTP\Addons\passwordresetwc\Handler;

use OTP\Objects\BaseAddOnHandler;
use OTP\Traits\Instance;
use OTP\Helper\MoFormDocs;
class WCPasswordResetAddOnHandler extends BaseAddOnHandler
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        if ($this->moAddOnV()) {
            goto Nb;
        }
        return;
        Nb:
        WCPasswordResetHandler::instance();
    }
    public function set_addon_key()
    {
        $this->add_on_key = "\167\x63\x5f\160\141\x73\x73\x5f\x72\145\163\145\x74\x5f\141\x64\144\157\156";
    }
    public function set_add_on_desc()
    {
        $this->add_on_desc = array(mo_("\x52\145\163\145\x74\x20\160\141\163\x73\x77\157\162\x64\40\x75\163\x69\156\x67\x20\x4f\124\120"), mo_("\117\124\x50\x20\117\x76\145\162\40\120\150\x6f\x6e\145"), mo_("\x4f\124\x50\x20\x4f\166\145\162\40\x45\x6d\141\151\154"), mo_("\125\163\x65\162\x20\106\162\x69\145\156\x64\x6c\x79\40\120\141\x73\163\167\x6f\162\144\x20\x52\145\163\x65\x74"));
    }
    public function set_add_on_name()
    {
        $this->addon_name = mo_("\127\157\157\x43\157\155\155\145\x72\143\145\x20\120\x61\163\163\167\x6f\x72\x64\40\122\x65\x73\x65\x74\x20\117\x76\145\x72\40\117\124\x50");
    }
    public function set_add_on_docs()
    {
        $this->add_on_docs = MoFormDocs::WOOCOMMERCE_PASSWORD_RESET_ADDON_LINK["\x67\165\x69\x64\145\x4c\151\156\x6b"];
    }
    public function set_add_on_video()
    {
        $this->add_on_video = MoFormDocs::WOOCOMMERCE_PASSWORD_RESET_ADDON_LINK["\x76\151\x64\145\157\114\x69\156\x6b"];
    }
    public function set_settings_url()
    {
        $MB = isset($_SERVER["\122\105\121\125\105\x53\x54\137\125\122\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\121\125\105\x53\x54\x5f\125\x52\111"])) : '';
        $this->settings_url = add_query_arg(array("\x61\x64\144\157\156" => "\167\x63\160\162\137\156\157\x74\151\146"), $MB);
    }
}
