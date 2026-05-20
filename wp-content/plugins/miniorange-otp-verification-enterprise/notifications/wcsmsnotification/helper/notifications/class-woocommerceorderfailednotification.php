<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\x41\102\123\x50\101\x54\110")) {
    goto xv9;
}
exit;
xv9:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\x57\157\157\x43\157\155\155\x65\162\x63\x65\x4f\x72\144\145\162\x46\141\x69\x6c\145\144\116\x6f\x74\x69\x66\x69\143\141\x74\x69\x6f\x6e")) {
    goto MJ6;
}
class WooCommerceOrderFailedNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\x4f\162\x64\145\162\x20\106\x61\151\x6c\145\144";
        $this->page = "\x77\x63\137\157\162\144\x65\x72\137\x66\141\151\x6c\x65\x64\137\156\157\x74\x69\146";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4f\x52\104\x45\x52\x5f\106\101\111\114\105\104\x5f\116\117\x54\111\106\x5f\110\105\101\104\105\x52";
        $this->tool_tip_body = "\x4f\x52\104\x45\122\x5f\x46\x41\111\114\x45\x44\137\116\x4f\124\111\106\x5f\102\x4f\104\x59";
        $this->recipient = "\x63\165\x73\x74\x6f\155\145\162";
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_FAILED_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_FAILED_SMS);
        $this->available_tags = "\173\x73\x69\x74\145\55\156\x61\155\x65\175\x2c\x7b\157\162\x64\145\162\x2d\156\165\155\x62\145\162\175\54\173\x75\x73\x65\162\x6e\141\x6d\145\175\54\173\157\x72\x64\x65\162\55\144\141\164\145\x7d";
        $this->premium_tags = "\173\x70\141\171\155\x65\x6e\164\x2d\155\145\164\x68\157\144\x7d\54\173\164\x6f\x74\141\154\x2d\x41\x6d\157\165\156\x74\x7d\x2c\x7b\164\x72\x61\x6e\163\141\143\164\x69\x6f\x6e\x2d\x49\x44\x7d\54\173\x6f\x72\144\145\x72\x2d\153\x65\x79\175\54\x7b\142\151\154\154\x69\x6e\147\x2d\x66\151\x72\163\x74\116\141\x6d\145\175\54\173\142\x69\x6c\154\x69\156\147\55\160\x68\x6f\x6e\x65\x7d\x2c\173\x62\x69\154\154\x69\156\147\x2d\145\x6d\x61\x69\x6c\175\x2c\x7b\142\x69\x6c\x6c\151\x6e\x67\x2d\141\144\x64\x72\145\163\163\175\54\x7b\142\x69\x6c\154\151\156\x67\55\143\151\164\171\175\54\173\142\x69\154\154\151\156\147\x2d\163\164\x61\164\x65\175\54\x7b\x62\x69\154\x6c\151\156\147\55\160\x6f\x73\x74\x63\x6f\x64\x65\175\54\173\x62\x69\154\154\x69\x6e\147\55\x63\157\x75\x6e\x74\x72\171\x7d\54\173\x73\x68\x69\x70\x70\151\x6e\147\55\x66\x69\x72\x73\x74\116\141\155\x65\x7d\54\173\x73\150\151\160\160\x69\156\147\x2d\x70\x68\157\156\145\x7d\x2c\x7b\x73\x68\151\x70\x70\x69\x6e\x67\55\x61\x64\144\x72\145\163\163\175\54\173\163\x68\151\x70\160\151\156\x67\55\x63\x69\x74\x79\x7d\54\173\163\150\x69\160\160\151\x6e\x67\x2d\x73\164\141\x74\145\175\54\x7b\163\x68\151\x70\x70\x69\156\x67\55\160\x6f\x73\164\143\157\144\145\175\54\173\163\150\151\x70\x70\x69\156\x67\55\x63\x6f\165\x6e\x74\162\x79\x7d";
        $this->page_header = mo_("\x4f\122\x44\105\122\x20\x46\x41\x49\114\x45\x44\40\x4e\117\124\111\x46\111\x43\x41\124\x49\x4f\x4e\40\x53\x45\x54\x54\x49\x4e\107\x53");
        $this->page_description = mo_("\123\x4d\x53\40\156\x6f\164\x69\x66\151\143\x61\x74\151\157\x6e\x73\40\x73\145\x74\x74\x69\156\x67\x73\x20\x66\x6f\162\40\x4f\x72\144\x65\x72\x20\x66\141\151\x6c\165\162\x65\x20\123\x4d\x53\40\163\x65\156\164\x20\164\x6f\x20\164\150\145\x20\x75\163\145\x72\x73");
        $this->notification_type = mo_("\103\165\163\164\x6f\x6d\145\x72");
        $this->sms_tags = "\x7b\165\x73\x65\162\x6e\x61\155\x65\x7d\x3b\173\x6f\x72\x64\145\162\55\x6e\165\x6d\x62\145\x72\175\73\x7b\163\x69\x74\145\55\156\141\155\x65\175\x3b\x7b\157\162\144\x65\x72\55\144\x61\164\145\175";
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
            goto jpO;
        }
        return;
        jpO:
        $Rk = $NE["\157\162\x64\145\162\x44\x65\164\141\x69\154\163"];
        if (!MoUtility::is_blank($Rk)) {
            goto Za7;
        }
        return;
        Za7:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $VG = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\163\x69\x74\x65\55\156\141\x6d\145" => $sCh, "\165\x73\x65\x72\156\x61\x6d\145" => $mo, "\x6f\x72\144\145\x72\x2d\x64\x61\x74\145" => $HgS, "\157\162\x64\x65\x72\55\x6e\165\155\x62\145\x72" => $Mm6);
        $ImL = apply_filters("\x6d\157\x5f\160\x72\x65\x6d\151\x75\155\x5f\x74\141\147\x73", $ImL, $NE);
        $ImL = apply_filters("\155\x6f\x5f\167\x63\x5f\x63\x75\163\x74\157\155\145\x72\137\157\162\x64\x65\162\x5f\146\x61\151\x6c\x65\144\137\156\157\164\151\146\137\163\164\x72\x69\156\x67\137\x72\x65\x70\154\141\x63\x65", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto Ilm;
        }
        return;
        Ilm:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto WqR;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\117\122\104\x45\x52\x5f\106\x41\111\x4c\105\104");
        goto Oky;
        WqR:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\x4f\x52\104\x45\122\x5f\106\101\x49\114\x45\x44");
        Oky:
    }
}
MJ6:
