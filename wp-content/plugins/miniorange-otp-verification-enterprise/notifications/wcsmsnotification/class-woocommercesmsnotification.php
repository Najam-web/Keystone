<?php


namespace OTP\Notifications\WcSMSNotification;

use OTP\Notifications\WcSMSNotification\Handler\WooCommerceNotifications;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
use OTP\Notifications\WcSMSNotification\Helper\WooCommercePremiumTags;
use OTP\Helper\AddOnList;
use OTP\Objects\AddOnInterface;
use OTP\Objects\BaseAddOn;
use OTP\Traits\Instance;
if (defined("\101\102\x53\x50\x41\124\x48")) {
    goto q1n;
}
exit;
q1n:
require "\x77\143\141\x75\x74\x6f\154\x6f\x61\x64\56\160\x68\x70";
if (class_exists("\127\x6f\x6f\x43\157\155\155\x65\x72\143\145\x53\155\163\116\157\164\151\x66\151\143\x61\x74\x69\x6f\156")) {
    goto cfB;
}
final class WooCommerceSmsNotification extends BaseAddon implements AddOnInterface
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        add_action("\141\x64\155\151\156\137\145\156\x71\165\x65\x75\145\x5f\163\x63\162\x69\x70\164\163", array($this, "\155\157\137\163\x6d\x73\137\156\157\164\x69\146\x5f\x73\145\164\164\x69\156\x67\163\137\x73\143\x72\151\x70\164"));
        add_action("\x6d\x6f\137\x6f\x74\x70\x5f\x76\x65\x72\151\146\151\x63\141\x74\151\157\x6e\x5f\144\145\x6c\x65\164\x65\x5f\141\144\144\x6f\x6e\x5f\x6f\160\x74\151\x6f\156\x73", array($this, "\155\x6f\x5f\x73\155\x73\137\x6e\x6f\164\151\146\137\144\145\154\145\x74\x65\137\157\160\x74\x69\157\x6e\x73"));
    }
    public function mo_sms_notif_settings_script()
    {
        wp_register_script("\155\157\137\143\165\163\164\157\155\x5f\x6f\162\x64\x65\x72\x5f\x73\x6d\163", WC_MSN_JS_URL, array("\152\x71\x75\145\162\x79"), MSN_VERSION, false);
        wp_localize_script("\x6d\157\137\143\165\x73\164\157\x6d\x5f\157\x72\144\145\x72\137\x73\x6d\x73", "\155\157\143\x75\x73\164\x6f\155\x6d\163\x67", array("\163\x69\x74\x65\125\122\114" => admin_url()));
        wp_enqueue_script("\155\157\137\143\165\x73\x74\157\x6d\x5f\x6f\x72\144\x65\x72\x5f\163\155\163");
    }
    public function initialize_handlers()
    {
        $W0 = AddOnList::instance();
        $Ph = WooCommerceNotifications::instance();
    }
    public function initialize_helpers()
    {
        MoWcAddOnMessages::instance();
        WooCommerceNotificationsList::instance();
        $GQO = MOV_DIR . "\156\157\164\x69\x66\151\x63\141\164\x69\157\156\x73\x2f\x77\143\163\155\163\156\157\x74\151\146\x69\143\x61\x74\x69\x6f\x6e\x2f\x68\145\x6c\160\145\162\x2f\143\x6c\141\x73\163\55\167\157\157\143\x6f\155\155\145\x72\143\145\160\x72\x65\x6d\151\x75\155\164\x61\x67\x73\56\160\x68\x70";
        if (!file_exists($GQO)) {
            goto X25;
        }
        WooCommercePremiumTags::instance();
        X25:
    }
    public function show_addon_settings_page()
    {
    }
    public function mo_sms_notif_delete_options()
    {
        delete_site_option("\x6d\157\137\x77\143\x5f\163\155\x73\137\156\157\164\151\146\x69\143\x61\x74\x69\157\x6e\x5f\163\x65\x74\x74\x69\156\147\x73");
    }
}
cfB:
