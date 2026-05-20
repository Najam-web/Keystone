<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\x41\x42\x53\120\x41\124\x48")) {
    goto iIX;
}
exit;
iIX:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\127\x6f\x6f\x43\157\155\x6d\145\x72\143\145\x4f\x72\x64\145\162\x43\x6f\155\x70\x6c\145\164\145\x64\116\157\x74\x69\146\x69\x63\x61\164\x69\157\156")) {
    goto S3r;
}
class WooCommerceOrderCompletedNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\x4f\x72\144\x65\162\40\x43\x6f\155\x70\x6c\145\x74\x65\x64";
        $this->page = "\167\143\x5f\157\162\144\145\162\137\x63\157\x6d\x70\x6c\x65\x74\x65\144\x5f\x6e\157\x74\151\146";
        $this->is_enabled = false;
        $this->tool_tip_header = "\117\122\104\x45\122\137\103\x41\116\x43\105\x4c\114\105\x44\x5f\116\x4f\x54\x49\x46\x5f\x48\105\101\104\x45\122";
        $this->tool_tip_body = "\x4f\122\104\105\x52\137\x43\101\116\103\x45\x4c\x4c\x45\x44\137\116\x4f\124\x49\x46\137\102\x4f\104\x59";
        $this->recipient = "\x63\x75\x73\164\x6f\155\x65\162";
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_COMPLETED_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_COMPLETED_SMS);
        $this->available_tags = "\x7b\x73\151\164\x65\55\x6e\x61\155\x65\x7d\x2c\x7b\157\x72\x64\x65\x72\x2d\x6e\165\x6d\x62\145\x72\175\x2c\173\x75\x73\x65\162\x6e\x61\155\145\x7d\54\173\157\162\144\145\162\55\144\141\164\x65\x7d";
        $this->premium_tags = "\173\x70\141\x79\155\145\x6e\x74\x2d\x6d\145\164\150\157\144\x7d\54\x7b\164\x6f\164\x61\154\55\101\x6d\157\165\x6e\x74\175\54\x7b\164\x72\141\x6e\x73\x61\x63\x74\x69\x6f\156\x2d\111\104\175\54\x7b\157\162\x64\145\x72\x2d\153\145\171\175\54\x7b\142\x69\x6c\154\x69\x6e\x67\55\x66\x69\162\x73\164\x4e\x61\x6d\x65\175\54\173\x62\151\x6c\x6c\151\156\x67\55\x70\150\x6f\156\145\x7d\54\173\142\151\154\154\151\x6e\147\x2d\145\155\141\x69\x6c\x7d\x2c\x7b\142\x69\x6c\154\x69\156\147\55\x61\144\x64\162\145\x73\163\175\x2c\x7b\142\x69\154\x6c\x69\x6e\147\x2d\143\x69\x74\x79\175\54\173\142\151\x6c\x6c\x69\156\147\55\x73\164\141\164\145\175\x2c\x7b\x62\x69\x6c\x6c\x69\x6e\147\55\160\157\163\x74\143\157\x64\145\175\x2c\x7b\x62\x69\154\154\151\156\x67\x2d\x63\x6f\x75\x6e\164\x72\171\175\54\x7b\x73\x68\151\x70\x70\151\x6e\147\x2d\x66\151\162\x73\x74\x4e\x61\x6d\x65\175\54\x7b\163\150\151\160\160\x69\156\x67\55\x70\150\157\156\x65\175\x2c\x7b\x73\150\151\160\160\x69\x6e\x67\55\x61\144\x64\x72\145\x73\x73\175\54\x7b\163\150\151\160\x70\151\156\147\x2d\x63\x69\x74\171\x7d\x2c\173\x73\x68\151\x70\x70\x69\x6e\147\55\163\x74\141\164\x65\175\54\x7b\163\x68\151\x70\160\x69\156\x67\55\160\x6f\x73\x74\x63\157\x64\x65\175\54\x7b\163\x68\x69\160\x70\x69\156\x67\x2d\x63\157\165\156\x74\162\171\x7d";
        $this->page_header = mo_("\117\x52\104\105\122\40\x43\117\115\120\114\x45\124\105\x44\40\116\x4f\x54\111\106\111\103\x41\x54\111\117\116\x20\x53\105\x54\124\111\116\107\x53");
        $this->page_description = mo_("\123\x4d\123\x20\x6e\157\164\x69\146\x69\143\x61\164\x69\157\156\x73\40\163\145\x74\x74\x69\x6e\147\x73\40\146\x6f\162\x20\117\162\x64\x65\x72\40\x43\157\155\x70\x6c\x65\164\151\x6f\156\40\123\115\123\x20\163\x65\156\164\40\164\157\40\x74\x68\145\40\165\163\145\x72\163");
        $this->notification_type = mo_("\x43\165\x73\x74\157\x6d\145\x72");
        $this->sms_tags = "\173\165\x73\145\162\x6e\x61\155\x65\175\73\x7b\157\x72\144\x65\x72\x2d\156\x75\x6d\142\x65\162\x7d\x3b\173\163\x69\x74\x65\55\156\x61\x6d\145\175\x3b\173\x6f\x72\x64\145\x72\55\x64\x61\164\145\175";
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
            goto TLQ;
        }
        return;
        TLQ:
        $Rk = $NE["\x6f\x72\x64\145\162\x44\x65\x74\141\x69\x6c\x73"];
        if (!MoUtility::is_blank($Rk)) {
            goto zPm;
        }
        return;
        zPm:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $VG = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\x73\x69\x74\145\x2d\156\141\x6d\145" => $sCh, "\165\x73\x65\x72\156\x61\155\x65" => $mo, "\x6f\x72\x64\x65\162\x2d\x64\x61\164\145" => $HgS, "\x6f\162\144\x65\162\55\156\x75\155\x62\145\162" => $Mm6);
        $ImL = apply_filters("\x6d\x6f\137\160\162\x65\155\151\165\155\x5f\164\141\x67\163", $ImL, $NE);
        $ImL = apply_filters("\x6d\157\x5f\167\x63\137\143\165\163\x74\157\155\145\162\137\157\x72\x64\145\162\137\143\157\155\x70\x6c\145\164\x65\144\137\x6e\x6f\x74\151\x66\137\x73\x74\x72\151\156\x67\x5f\162\145\x70\x6c\x61\x63\x65", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto ltn;
        }
        return;
        ltn:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto YHS;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\x4f\122\104\x45\122\137\103\117\x4d\x50\114\x45\124\105\104");
        goto O0G;
        YHS:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\x4f\x52\104\x45\x52\137\103\117\x4d\x50\x4c\105\x54\x45\x44");
        O0G:
    }
}
S3r:
