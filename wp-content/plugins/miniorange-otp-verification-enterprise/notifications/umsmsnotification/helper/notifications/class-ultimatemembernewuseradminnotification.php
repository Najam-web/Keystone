<?php


namespace OTP\Notifications\UmSMSNotification\Helper\Notifications;

if (defined("\101\102\x53\120\101\x54\110")) {
    goto GWr;
}
exit;
GWr:
use OTP\Notifications\UmSMSNotification\Helper\UltimateMemberSMSNotificationMessages;
use OTP\Notifications\UmSMSNotification\Helper\UltimateMemberSMSNotificationUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\125\x6c\164\151\155\141\164\145\115\x65\x6d\x62\x65\162\x4e\145\x77\125\163\x65\x72\101\144\155\x69\x6e\x4e\x6f\164\x69\146\x69\143\x61\164\x69\x6f\x6e")) {
    goto qZL;
}
class UltimateMemberNewUserAdminNotification extends SMSNotification
{
    public static $instance;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\116\145\x77\x20\x41\143\x63\x6f\165\x6e\x74";
        $this->page = "\165\155\x5f\156\x65\167\x5f\x75\163\145\162\x5f\x61\144\x6d\x69\156\x5f\156\157\164\151\x66";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4e\x45\x57\x5f\x55\x4d\137\x43\x55\123\124\117\x4d\105\x52\x5f\x4e\x4f\x54\x49\x46\137\110\x45\101\104\x45\122";
        $this->tool_tip_body = "\116\105\127\137\x55\115\x5f\x43\x55\123\x54\x4f\115\105\x52\x5f\x41\x44\x4d\x49\x4e\137\x4e\x4f\124\111\x46\137\x42\x4f\104\131";
        $this->recipient = UltimateMemberSMSNotificationUtility::get_admin_phone_number();
        $this->sms_body = UltimateMemberSMSNotificationMessages::showMessage(UltimateMemberSMSNotificationMessages::NEW_UM_CUSTOMER_ADMIN_SMS);
        $this->default_sms_body = UltimateMemberSMSNotificationMessages::showMessage(UltimateMemberSMSNotificationMessages::NEW_UM_CUSTOMER_ADMIN_SMS);
        $this->available_tags = "\x7b\163\151\164\x65\55\156\141\155\145\175\54\173\165\163\x65\162\x6e\x61\x6d\145\x7d\x2c\x7b\x65\155\x61\x69\x6c\x7d\54\x7b\146\165\x6c\x6c\156\x61\x6d\145\175";
        $this->page_header = mo_("\x4e\x45\x57\40\101\x43\x43\117\125\116\124\40\x41\x44\x4d\111\x4e\40\x4e\117\x54\111\x46\111\x43\x41\124\x49\x4f\116\x20\x53\105\x54\124\x49\116\107\x53");
        $this->page_description = mo_("\123\x4d\123\x20\x6e\157\x74\151\146\151\x63\x61\164\x69\157\156\x73\40\163\x65\164\x74\151\x6e\147\163\40\x66\157\162\40\x4e\145\x77\40\101\143\x63\157\165\156\164\40\143\162\145\141\x74\x69\157\x6e\40\123\x4d\123\x20\x73\x65\x6e\x74\40\x74\x6f\x20\164\150\145\x20\x61\x64\x6d\151\156\x73");
        $this->notification_type = mo_("\x41\144\x6d\151\156\151\163\164\162\x61\164\157\x72");
        self::$instance = $this;
    }
    public static function getInstance()
    {
        return null === self::$instance ? new self() : self::$instance;
    }
    public function send_sms(array $NE)
    {
        if ($this->is_enabled) {
            goto Xec;
        }
        return;
        Xec:
        $this->set_notif_in_session($this->page);
        $kcm = maybe_unserialize($this->recipient);
        $kcm = is_array($kcm) ? $kcm : explode("\73", $kcm);
        $mo = um_user("\x75\163\145\x72\137\154\x6f\x67\x69\x6e");
        $up = um_user_profile_url();
        $dZo = um_user("\146\165\x6c\154\x5f\156\x61\x6d\145");
        $XZ = um_user("\x75\x73\145\x72\137\145\155\x61\x69\154");
        $ImL = array("\x73\151\x74\145\55\156\x61\155\145" => get_bloginfo(), "\165\x73\x65\162\x6e\x61\x6d\145" => $mo, "\x61\143\143\157\x75\x6e\164\160\x61\147\x65\x2d\x75\162\154" => $up, "\146\x75\154\x6c\156\x61\155\x65" => $dZo, "\145\x6d\x61\x69\x6c" => $XZ);
        $ImL = apply_filters("\155\157\x5f\165\155\137\156\x65\167\137\143\x75\163\164\157\155\145\162\x5f\x61\x64\x6d\x69\156\137\x6e\x6f\x74\151\146\137\163\x74\x72\x69\x6e\x67\137\162\145\160\x6c\141\143\x65", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        if (!MoUtility::is_blank($kcm)) {
            goto ppZ;
        }
        return;
        ppZ:
        foreach ($kcm as $VG) {
            MoUtility::send_phone_notif($VG, $HTE, "\x4e\x45\127\137\x41\x43\x43\117\x55\116\124\137\x41\104\115\111\x4e");
            I88:
        }
        bvh:
    }
}
qZL:
