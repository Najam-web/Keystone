<?php


namespace OTP\Notifications\UmSMSNotification\Helper\Notifications;

if (defined("\x41\102\123\x50\x41\124\x48")) {
    goto pSs;
}
exit;
pSs:
use OTP\Notifications\UmSMSNotification\Helper\UltimateMemberSMSNotificationMessages;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\125\x6c\x74\x69\155\141\164\145\115\145\155\142\x65\x72\x4e\145\x77\103\x75\x73\x74\157\x6d\145\x72\x4e\x6f\x74\151\x66\x69\x63\x61\x74\x69\157\156")) {
    goto nBD;
}
class UltimateMemberNewCustomerNotification extends SMSNotification
{
    public static $instance;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\x4e\145\167\x20\x41\x63\x63\157\x75\x6e\164";
        $this->page = "\x75\155\137\x6e\145\167\x5f\143\165\163\x74\157\x6d\145\162\137\x6e\x6f\164\151\146";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4e\105\127\x5f\x55\115\137\x43\125\123\124\117\x4d\x45\122\x5f\116\x4f\124\111\x46\x5f\110\x45\x41\104\x45\122";
        $this->tool_tip_body = "\116\x45\x57\137\125\115\137\x43\x55\123\x54\x4f\115\105\122\x5f\116\117\124\x49\x46\137\102\x4f\104\131";
        $this->recipient = "\155\x6f\142\x69\154\145\137\156\x75\155\x62\x65\162";
        $this->sms_body = UltimateMemberSMSNotificationMessages::showMessage(UltimateMemberSMSNotificationMessages::NEW_UM_CUSTOMER_SMS);
        $this->default_sms_body = UltimateMemberSMSNotificationMessages::showMessage(UltimateMemberSMSNotificationMessages::NEW_UM_CUSTOMER_SMS);
        $this->available_tags = "\x7b\163\151\x74\x65\x2d\x6e\141\155\145\175\x2c\x7b\165\163\x65\x72\156\141\x6d\145\x7d\54\x7b\145\x6d\x61\151\x6c\175\x2c\173\x66\165\x6c\x6c\x6e\141\x6d\x65\x7d";
        $this->page_header = mo_("\116\105\x57\x20\x41\103\103\x4f\125\x4e\124\x20\116\117\124\111\x46\x49\x43\101\x54\x49\117\x4e\40\123\105\x54\x54\x49\116\107\123");
        $this->page_description = mo_("\123\x4d\123\40\x6e\x6f\x74\x69\x66\151\x63\141\164\x69\x6f\156\163\40\163\145\x74\164\151\156\x67\163\x20\x66\157\x72\40\116\x65\x77\40\x41\143\143\157\x75\x6e\164\x20\x63\162\x65\x61\x74\x69\157\156\x20\123\x4d\x53\40\163\145\x6e\164\x20\x74\x6f\x20\164\x68\x65\40\165\163\145\x72\163");
        $this->notification_type = mo_("\103\165\163\164\157\x6d\x65\x72");
        self::$instance = $this;
    }
    public static function getInstance()
    {
        return null === self::$instance ? new self() : self::$instance;
    }
    public function send_sms(array $NE)
    {
        if ($this->is_enabled) {
            goto n67;
        }
        return;
        n67:
        $this->set_notif_in_session($this->page);
        $VG = $NE[$this->recipient];
        $mo = um_user("\x75\x73\x65\162\137\154\157\x67\151\156");
        $up = um_user_profile_url();
        $WWX = um_get_core_page("\154\x6f\147\x69\x6e");
        $dZo = um_user("\146\x75\x6c\154\x5f\x6e\141\155\x65");
        $XZ = um_user("\165\x73\145\x72\x5f\145\x6d\141\x69\154");
        $ImL = array("\x73\x69\x74\145\x2d\156\x61\155\145" => get_bloginfo(), "\x75\163\145\x72\156\x61\x6d\x65" => $mo, "\x61\143\143\x6f\x75\x6e\x74\160\x61\147\x65\x2d\165\162\154" => $up, "\x6c\x6f\x67\151\x6e\55\165\162\154" => $WWX, "\x66\165\x6c\x6c\156\141\x6d\145" => $dZo, "\x65\155\x61\x69\x6c" => $XZ);
        $ImL = apply_filters("\x6d\x6f\x5f\x75\x6d\137\156\145\x77\137\x63\165\163\164\157\155\x65\x72\x5f\x6e\x6f\x74\151\x66\x5f\163\164\x72\151\156\x67\x5f\162\145\x70\x6c\x61\143\x65", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        if (!MoUtility::is_blank($VG)) {
            goto AwT;
        }
        return;
        AwT:
        MoUtility::send_phone_notif($VG, $HTE, "\x4e\x45\127\137\101\x43\x43\x4f\x55\116\x54");
    }
}
nBD:
