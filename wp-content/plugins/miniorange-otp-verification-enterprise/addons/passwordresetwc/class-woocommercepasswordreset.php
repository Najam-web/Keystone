<?php


namespace OTP\Addons\passwordresetwc;

use OTP\Addons\passwordresetwc\Handler\WCPasswordResetAddOnHandler;
use OTP\Addons\passwordresetwc\Helper\WCPasswordResetMessages;
use OTP\Helper\AddOnList;
use OTP\Objects\AddOnInterface;
use OTP\Objects\BaseAddOn;
use OTP\Traits\Instance;
if (defined("\x41\102\x53\x50\x41\124\110")) {
    goto lM;
}
exit;
lM:
require "\141\x75\x74\x6f\154\157\141\144\56\160\150\160";
final class WooCommercePasswordReset extends BaseAddOn implements AddOnInterface
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        add_action("\x61\x64\x6d\x69\x6e\x5f\x65\156\161\x75\145\x75\x65\x5f\163\143\x72\151\x70\x74\163", array($this, "\x77\143\137\x70\x72\137\x6e\x6f\x74\x69\146\137\x73\145\164\x74\151\x6e\x67\163\137\x73\164\x79\x6c\x65"));
        add_action("\155\157\137\x6f\x74\160\137\166\145\x72\151\146\151\x63\141\x74\151\157\156\137\x64\x65\154\x65\x74\145\x5f\141\x64\144\x6f\x6e\x5f\157\160\164\151\x6f\x6e\x73", array($this, "\167\x63\x5f\x70\162\137\x6e\x6f\x74\x69\x66\x5f\144\x65\x6c\145\164\x65\x5f\x6f\x70\164\x69\x6f\x6e\x73"));
    }
    public function wc_pr_notif_settings_style()
    {
        wp_enqueue_style("\x77\x63\x5f\x70\162\137\156\x6f\x74\x69\x66\x5f\x61\x64\x6d\x69\156\137\x73\x65\x74\164\151\x6e\x67\x73\137\x73\164\171\154\145", WCPR_CSS_URL, MOV_VERSION, true);
    }
    public function initialize_handlers()
    {
        $W0 = AddOnList::instance();
        $Ph = WCPasswordResetAddOnHandler::instance();
        $W0->add($Ph->getAddOnKey(), $Ph);
    }
    public function initialize_helpers()
    {
        WCPasswordResetMessages::instance();
    }
    public function show_addon_settings_page()
    {
        include WCPR_DIR . "\x63\x6f\x6e\x74\162\x6f\x6c\154\145\162\163\57\x6d\141\x69\156\x2d\x63\157\156\164\x72\x6f\x6c\x6c\x65\x72\56\160\x68\x70";
    }
    public function wc_pr_notif_delete_options()
    {
        delete_site_option("\155\x6f\x5f\167\x63\x5f\x70\162\x5f\x70\x61\163\163\x5f\145\156\141\142\x6c\x65");
        delete_site_option("\155\x6f\137\167\143\137\x70\162\137\x70\141\x73\163\x5f\142\x75\x74\x74\x6f\156\137\164\145\170\x74");
        delete_site_option("\x6d\x6f\x5f\167\x63\137\x70\x72\x5f\x65\x6e\x61\142\154\x65\x64\137\x74\171\160\145");
    }
}
