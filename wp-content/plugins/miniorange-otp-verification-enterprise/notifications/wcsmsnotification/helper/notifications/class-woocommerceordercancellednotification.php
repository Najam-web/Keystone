<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\x41\102\123\x50\101\x54\x48")) {
    goto K9I;
}
exit;
K9I:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\127\157\x6f\x43\x6f\x6d\x6d\x65\x72\143\145\x4f\162\144\145\162\x43\141\x6e\143\145\x6c\x6c\145\144\x4e\157\164\151\x66\x69\x63\x61\x74\x69\157\x6e")) {
    goto PaJ;
}
class WooCommerceOrderCancelledNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\117\x72\x64\145\x72\40\103\141\x6e\143\145\x6c\154\x65\x64";
        $this->page = "\x77\143\137\157\162\x64\x65\x72\137\x63\x61\x6e\x63\x65\x6c\154\x65\144\137\156\157\164\151\x66";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4f\122\104\105\x52\x5f\103\101\116\103\x45\114\x4c\105\x44\x5f\x4e\117\x54\111\x46\137\110\105\101\104\x45\122";
        $this->tool_tip_body = "\117\122\104\x45\x52\137\x43\x41\116\103\105\x4c\x4c\x45\104\x5f\116\x4f\124\111\x46\x5f\102\117\104\x59";
        $this->recipient = "\143\165\163\164\x6f\x6d\x65\162";
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_CANCELLED_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_CANCELLED_SMS);
        $this->available_tags = "\173\163\x69\164\x65\x2d\x6e\x61\x6d\x65\175\54\x7b\157\162\x64\x65\x72\55\156\x75\155\x62\145\162\x7d\x2c\173\165\x73\145\x72\156\x61\155\x65\x7d\54\173\x6f\x72\144\x65\x72\x2d\x64\x61\164\x65\175";
        $this->premium_tags = "\173\160\x61\x79\x6d\145\x6e\164\55\x6d\145\164\x68\x6f\144\x7d\54\x7b\x74\x6f\x74\141\154\x2d\x41\x6d\x6f\x75\156\x74\175\54\173\164\x72\141\156\163\141\x63\x74\x69\157\156\x2d\111\x44\x7d\x2c\x7b\157\162\x64\x65\x72\x2d\x6b\x65\171\175\54\173\x62\151\x6c\x6c\151\x6e\147\55\146\151\x72\x73\164\x4e\141\x6d\145\x7d\54\173\142\151\x6c\154\x69\156\147\x2d\160\150\157\156\145\175\54\x7b\142\151\x6c\x6c\151\156\147\55\145\x6d\x61\x69\x6c\x7d\54\173\142\x69\154\x6c\151\x6e\x67\55\141\x64\x64\x72\x65\163\163\175\x2c\x7b\142\151\x6c\154\151\156\x67\x2d\143\151\x74\171\175\54\173\x62\x69\154\154\151\156\x67\55\x73\164\x61\x74\x65\175\x2c\173\x62\x69\x6c\154\x69\156\147\55\160\x6f\x73\164\143\157\x64\x65\175\x2c\x7b\142\151\x6c\x6c\151\x6e\x67\x2d\x63\x6f\165\x6e\x74\x72\171\x7d\54\173\163\x68\151\160\x70\x69\x6e\x67\x2d\x66\x69\162\163\x74\x4e\x61\x6d\x65\175\x2c\x7b\x73\x68\151\160\x70\151\156\x67\x2d\x70\x68\157\156\x65\x7d\x2c\x7b\163\x68\x69\160\160\151\x6e\147\55\x61\x64\144\x72\x65\163\x73\x7d\x2c\173\163\150\x69\x70\x70\x69\x6e\x67\x2d\x63\x69\164\x79\x7d\x2c\x7b\x73\x68\151\160\160\151\x6e\x67\x2d\x73\x74\x61\x74\145\x7d\54\173\x73\x68\x69\160\x70\x69\156\147\x2d\x70\157\163\164\143\157\x64\145\x7d\54\x7b\163\150\151\x70\x70\151\156\x67\x2d\143\157\x75\156\x74\162\171\x7d";
        $this->page_header = mo_("\117\x52\104\105\122\40\103\101\116\103\x45\114\x4c\105\x44\x20\x4e\x4f\124\x49\106\x49\103\101\124\x49\117\x4e\x20\123\105\124\x54\x49\116\x47\123");
        $this->page_description = mo_("\123\x4d\x53\x20\156\x6f\164\x69\146\x69\x63\x61\x74\151\x6f\156\x73\x20\163\145\164\164\151\x6e\x67\x73\40\146\x6f\x72\40\117\x72\x64\x65\x72\x20\x43\x61\x6e\x63\145\154\x6c\141\164\x69\157\156\40\x53\x4d\123\x20\163\x65\x6e\164\x20\x74\157\40\x74\150\145\x20\x75\x73\145\162\163");
        $this->notification_type = mo_("\x43\x75\x73\x74\x6f\x6d\145\162");
        $this->sms_tags = "\x7b\x75\x73\x65\162\x6e\141\155\145\175\73\173\157\x72\x64\145\162\55\156\x75\155\142\x65\x72\x7d\73\173\163\x69\x74\145\x2d\156\141\x6d\x65\175\x3b\173\157\162\144\145\162\x2d\x64\141\x74\145\175";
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
            goto NND;
        }
        return;
        NND:
        $Rk = $NE["\x6f\x72\144\x65\x72\104\x65\x74\x61\151\154\163"];
        if (!MoUtility::is_blank($Rk)) {
            goto Zfh;
        }
        return;
        Zfh:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $VG = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\163\x69\x74\145\55\156\x61\155\145" => $sCh, "\x75\163\x65\x72\156\x61\x6d\145" => $mo, "\x6f\x72\144\145\162\55\x64\x61\164\145" => $HgS, "\x6f\x72\x64\145\162\x2d\156\x75\x6d\142\x65\162" => $Mm6);
        $ImL = apply_filters("\155\157\137\x70\x72\x65\x6d\151\x75\155\x5f\x74\141\x67\163", $ImL, $NE);
        $ImL = apply_filters("\x6d\157\137\x77\143\x5f\143\x75\163\164\x6f\155\x65\162\x5f\x6f\x72\144\x65\x72\137\x63\141\156\143\x65\x6c\x6c\x65\x64\137\156\x6f\164\151\x66\137\x73\x74\162\151\156\147\137\162\x65\160\x6c\x61\x63\145", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto KSg;
        }
        return;
        KSg:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto nWV;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\x4f\x52\x44\105\122\x5f\103\x41\116\x43\105\114\x4c\105\104");
        goto D5V;
        nWV:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\117\x52\x44\105\x52\137\103\x41\x4e\x43\105\x4c\x4c\105\104");
        D5V:
    }
}
PaJ:
