<?php


namespace OTP\Notifications\UmSMSNotification;

use OTP\Notifications\UmSMSNotification\Handler\UltimateMemberSMSNotificationsHandler;
use OTP\Notifications\UmSMSNotification\Helper\UltimateMemberNotificationsList;
use OTP\Notifications\UmSMSNotification\Helper\UltimateMemberSMSNotificationMessages;
use OTP\Helper\AddOnList;
use OTP\Objects\AddOnInterface;
use OTP\Objects\BaseAddOn;
use OTP\Traits\Instance;
if (defined("\x41\102\123\120\x41\x54\110")) {
    goto q35;
}
exit;
q35:
require "\x75\155\141\x75\164\157\154\x6f\141\x64\x2e\160\150\160";
if (class_exists("\x55\154\164\151\155\141\164\145\115\x65\155\142\145\162\x53\155\163\116\x6f\164\x69\x66\x69\143\x61\x74\151\x6f\156")) {
    goto nV7;
}
final class UltimateMemberSmsNotification extends BaseAddon implements AddOnInterface
{
    use Instance;
    public function __construct()
    {
        parent::__construct();
        add_action("\155\x6f\x5f\x6f\x74\x70\137\166\x65\162\x69\146\151\x63\x61\x74\x69\157\156\x5f\x64\145\x6c\x65\x74\x65\x5f\x61\x64\144\x6f\156\x5f\157\x70\x74\x69\157\x6e\x73", array($this, "\165\x6d\137\x73\155\x73\x5f\x6e\x6f\164\x69\146\137\x64\x65\x6c\145\164\x65\x5f\x6f\x70\164\151\x6f\x6e\x73"));
    }
    public function initialize_handlers()
    {
        $W0 = AddOnList::instance();
        $Ph = UltimateMemberSMSNotificationsHandler::instance();
    }
    public function initialize_helpers()
    {
        UltimateMemberSMSNotificationMessages::instance();
        UltimateMemberNotificationsList::instance();
    }
    public function show_addon_settings_page()
    {
    }
    public function um_sms_notif_delete_options()
    {
        delete_site_option("\155\157\x5f\165\155\x5f\163\x6d\163\x5f\x6e\157\164\151\x66\x69\143\141\x74\151\157\156\x5f\163\145\x74\164\151\x6e\x67\x73");
    }
}
nV7:
