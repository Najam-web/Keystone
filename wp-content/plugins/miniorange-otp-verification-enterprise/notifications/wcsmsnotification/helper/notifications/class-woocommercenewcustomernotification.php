<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\101\102\123\120\101\x54\x48")) {
    goto l2_;
}
exit;
l2_:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\x57\x6f\x6f\x43\157\155\155\145\162\143\145\x4e\x65\x77\103\x75\163\x74\157\155\145\162\116\x6f\164\x69\x66\151\143\141\x74\151\157\x6e")) {
    goto AmE;
}
class WooCommerceNewCustomerNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\116\145\x77\x20\101\143\143\157\165\156\x74";
        $this->page = "\167\x63\x5f\156\x65\167\x5f\x63\165\163\x74\x6f\x6d\145\162\x5f\x6e\x6f\x74\x69\146";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4e\x45\127\x5f\x43\125\123\x54\x4f\x4d\x45\x52\137\116\117\124\111\106\137\110\105\101\x44\x45\x52";
        $this->tool_tip_body = "\x4e\x45\x57\x5f\x43\x55\x53\x54\x4f\x4d\x45\x52\x5f\116\117\x54\x49\x46\x5f\x42\x4f\x44\x59";
        $this->recipient = "\143\165\163\164\157\155\145\x72";
        $this->sms_body = get_wc_option("\x77\x6f\x6f\x63\157\x6d\155\145\162\x63\x65\137\x72\x65\x67\151\x73\164\162\141\164\x69\157\x6e\137\x67\145\x6e\x65\x72\x61\x74\145\137\x70\x61\x73\163\167\157\x72\144", '') === "\171\145\x73" ? MoWcAddOnMessages::showMessage(MoWcAddOnMessages::NEW_CUSTOMER_SMS_WITH_PASS) : MoWcAddOnMessages::showMessage(MoWcAddOnMessages::NEW_CUSTOMER_SMS);
        $this->default_sms_body = get_wc_option("\x77\x6f\x6f\143\157\x6d\x6d\x65\162\x63\145\137\162\x65\x67\151\163\164\x72\141\164\x69\157\156\x5f\147\145\156\x65\x72\x61\x74\145\x5f\160\x61\x73\x73\167\x6f\x72\144", '') === "\x79\x65\163" ? MoWcAddOnMessages::showMessage(MoWcAddOnMessages::NEW_CUSTOMER_SMS_WITH_PASS) : MoWcAddOnMessages::showMessage(MoWcAddOnMessages::NEW_CUSTOMER_SMS);
        $this->premium_tags = "\173\x75\x73\x65\x72\x2d\145\x6d\141\x69\x6c\175\54\173\162\x65\x67\x69\x73\x74\x72\x61\164\151\157\156\55\144\x61\x74\145\x7d\54\173\x61\x63\143\157\165\156\164\x70\x61\147\145\55\165\162\154\x7d";
        $this->available_tags = "\x7b\x73\151\164\145\x2d\156\141\x6d\145\x7d\54\x7b\x75\x73\145\162\x6e\141\155\x65\175";
        $this->page_header = mo_("\x4e\x45\127\x20\x41\x43\103\117\125\x4e\x54\40\116\x4f\124\x49\x46\111\103\x41\x54\x49\117\116\x20\x53\x45\124\124\111\116\x47\123");
        $this->page_description = mo_("\123\x4d\x53\40\x6e\x6f\164\151\146\151\x63\141\164\x69\157\x6e\163\x20\x73\145\x74\164\x69\156\147\x73\40\146\157\x72\40\116\145\x77\40\x41\143\x63\157\x75\x6e\164\x20\143\162\x65\x61\164\151\x6f\156\x20\123\115\123\x20\x73\145\x6e\164\x20\164\x6f\40\x74\x68\x65\40\165\x73\x65\162\163");
        $this->notification_type = mo_("\x43\x75\163\164\x6f\155\145\x72");
        $this->sms_tags = "\173\x75\x73\x65\x72\156\x61\155\x65\175\x3b\173\163\x69\x74\145\x2d\x6e\x61\x6d\145\175\73\x7b\141\143\143\157\x75\x6e\x74\160\141\147\145\x2d\165\162\154\175";
        $this->template_name = null;
        self::$instance = $this;
    }
    public static function getInstance()
    {
        return null === self::$instance ? new self() : self::$instance;
    }
    public function send_sms(array $NE)
    {
        if ($this->is_enabled) {
            goto ky2;
        }
        return;
        ky2:
        $this->set_notif_in_session($this->page);
        $Mc = $NE["\x63\165\x73\x74\x6f\155\x65\162\x5f\151\x64"];
        $PG8 = $NE["\x6e\x65\167\137\143\165\x73\x74\157\x6d\145\x72\x5f\144\141\164\141"];
        $sCh = get_bloginfo();
        $mo = get_userdata($Mc)->user_login;
        $VG = get_user_meta($Mc, "\142\x69\x6c\x6c\x69\156\147\137\x70\150\x6f\156\145", true);
        $CQ7 = MoUtility::sanitize_check("\142\x69\154\x6c\x69\x6e\x67\x5f\x70\x68\x6f\x6e\x65", $_POST);
        $VG = MoUtility::is_blank($VG) && $CQ7 ? $CQ7 : $VG;
        $a8m = wc_get_page_permalink("\155\171\x61\x63\x63\x6f\165\156\x74");
        $ImL = array("\163\151\x74\x65\55\156\141\155\x65" => get_bloginfo(), "\165\x73\x65\x72\156\141\155\145" => $mo, "\x61\143\143\157\165\156\164\x70\x61\147\x65\x2d\165\x72\x6c" => $a8m);
        $ImL = apply_filters("\156\x65\x77\x5f\x63\x75\x73\x74\x6f\155\x65\x72", $ImL, $NE);
        $ImL = apply_filters("\155\x6f\137\x77\x63\x5f\156\x65\167\137\143\x75\x73\164\157\x6d\145\x72\x5f\156\x6f\x74\x69\146\137\163\x74\x72\151\156\147\x5f\162\x65\160\154\x61\143\145", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto mZD;
        }
        return;
        mZD:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto kRz;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\x4e\105\x57\137\101\103\x43\117\125\x4e\x54");
        goto FIC;
        kRz:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\x4e\105\x57\137\101\103\x43\117\125\x4e\124");
        FIC:
    }
}
AmE:
