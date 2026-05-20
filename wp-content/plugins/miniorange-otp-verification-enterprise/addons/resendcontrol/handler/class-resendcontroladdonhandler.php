<?php


namespace ROC\Handler;

use ROC\Handler\ResendControlHandler;
use ROC\Handler\Utilities;
use ROC\Handler\MoAddonDb;
use OTP\Objects\BaseAddOnHandler;
use OTP\Helper\AddOnList;
use ROC\Traits\Instance;
class ResendControlAddonHandler extends BaseAddonHandler
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        if ($this->moAddOnV()) {
            goto kb;
        }
        return;
        kb:
        ResendControlHandler::instance();
        MoAddonDb::instance();
        Utilities::instance();
    }
    public function set_addon_key()
    {
        $this->add_on_key = "\x6f\164\160\137\143\x6f\x6e\164\x72\157\x6c";
    }
    public function set_add_on_desc()
    {
        $this->add_on_desc = moroc_("\101\x6c\x6c\x6f\167\x73\40\171\157\x75\40\164\157\x20\143\x6f\x6e\x74\162\157\154\40\171\x6f\x75\162\x20\117\124\x50\56" . "\103\154\151\143\153\40\157\x6e\40\x74\x68\145\40\163\145\164\x74\151\156\147\x73\x20\x62\165\x74\164\x6f\x6e\x20\164\x6f\40\164\150\x65\40\162\x69\x67\150\164\x20\164\157\40\x63\157\156\x66\x69\x67\165\x72\x65\x20\163\145\x74\x74\x69\156\x67\163\40\146\157\x72\x20\164\150\x65\x20\x73\x61\x6d\145\x2e");
    }
    public function set_add_on_name()
    {
        $this->addon_name = moroc_("\117\124\x50\x20\x43\x6f\x6e\164\x72\157\154");
    }
    public function set_settings_url()
    {
        $MB = isset($_SERVER["\x52\105\x51\125\x45\123\x54\137\x55\122\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\x51\125\x45\x53\124\x5f\125\122\x49"])) : '';
        $this->settings_url = add_query_arg(array("\141\x64\x64\x6f\156" => "\157\164\160\137\x63\x6f\156\164\x72\157\x6c"), $MB);
    }
    public function set_add_on_docs()
    {
    }
    public function set_add_on_video()
    {
    }
}
