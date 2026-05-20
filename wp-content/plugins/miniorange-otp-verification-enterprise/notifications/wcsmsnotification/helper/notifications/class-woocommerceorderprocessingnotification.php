<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\101\x42\123\120\101\124\x48")) {
    goto NtH;
}
exit;
NtH:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\x57\x6f\157\103\157\155\x6d\145\162\x63\145\x4f\162\144\x65\x72\x50\162\x6f\x63\145\163\x73\151\156\147\116\157\x74\151\146\151\143\x61\x74\151\157\x6e")) {
    goto AdE;
}
class WooCommerceOrderProcessingNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\x50\x72\157\x63\145\163\163\x69\156\x67\40\117\162\x64\x65\x72";
        $this->page = "\167\x63\x5f\157\x72\144\145\162\137\x70\x72\x6f\x63\x65\x73\163\151\x6e\147\137\156\x6f\164\x69\x66";
        $this->is_enabled = false;
        $this->tool_tip_header = "\117\x52\x44\105\x52\x5f\120\x52\x4f\103\105\x53\x53\111\x4e\x47\x5f\116\117\x54\x49\x46\137\x48\105\101\104\x45\122";
        $this->tool_tip_body = "\x4f\122\104\105\122\137\x50\x52\117\103\105\123\123\x49\x4e\x47\x5f\116\117\x54\x49\x46\137\102\117\x44\x59";
        $this->recipient = "\x63\x75\x73\164\157\x6d\145\162";
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::PROCESSING_ORDER_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::PROCESSING_ORDER_SMS);
        $this->available_tags = "\173\x73\151\164\145\x2d\x6e\x61\155\x65\175\54\173\157\162\144\145\162\55\x6e\165\x6d\142\x65\162\x7d\54\173\165\x73\145\162\156\141\155\145\x7d\54\x7b\x6f\x72\144\145\x72\x2d\144\x61\164\x65\x7d";
        $this->premium_tags = "\x7b\x70\x61\x79\x6d\x65\x6e\164\x2d\155\145\164\150\157\144\x7d\x2c\x7b\164\157\x74\x61\x6c\x2d\101\x6d\x6f\x75\x6e\164\x7d\x2c\x7b\164\162\x61\156\163\141\x63\164\x69\x6f\156\55\111\x44\x7d\54\x7b\x6f\162\x64\145\x72\55\153\x65\x79\x7d\x2c\173\x62\151\154\x6c\151\x6e\147\x2d\146\x69\162\x73\x74\x4e\141\x6d\x65\175\x2c\173\x62\151\154\x6c\151\156\147\x2d\x70\x68\157\x6e\145\175\54\x7b\x62\151\154\154\x69\156\x67\x2d\x65\155\141\151\154\175\54\x7b\142\x69\x6c\x6c\151\156\147\55\x61\144\144\162\145\163\x73\x7d\54\x7b\142\151\154\154\151\x6e\x67\55\143\x69\x74\171\x7d\x2c\173\x62\151\154\154\151\156\x67\x2d\x73\164\x61\164\145\175\54\173\142\x69\154\154\151\x6e\147\x2d\160\x6f\x73\164\x63\157\144\145\x7d\54\173\142\x69\154\154\x69\156\x67\x2d\x63\x6f\165\x6e\164\x72\x79\x7d\x2c\173\163\x68\x69\x70\x70\151\x6e\147\x2d\146\151\162\163\x74\x4e\x61\x6d\145\x7d\54\x7b\x73\150\151\160\x70\151\x6e\x67\x2d\x70\x68\157\156\x65\175\x2c\173\163\x68\151\x70\x70\151\156\147\x2d\141\144\144\162\x65\163\163\175\54\173\x73\x68\x69\x70\160\x69\x6e\147\55\x63\151\164\x79\175\x2c\173\x73\150\151\x70\x70\x69\x6e\147\x2d\163\x74\141\x74\145\175\54\x7b\x73\x68\x69\x70\x70\x69\156\x67\55\x70\x6f\x73\164\x63\x6f\x64\x65\175\x2c\173\x73\x68\x69\160\160\x69\x6e\147\55\143\157\165\156\164\x72\x79\175";
        $this->page_header = mo_("\x4f\122\x44\x45\x52\40\x50\x52\117\x43\105\123\123\111\x4e\x47\40\x4e\x4f\124\111\106\x49\103\x41\x54\x49\x4f\x4e\x20\x53\105\124\x54\x49\x4e\107\123");
        $this->page_description = mo_("\123\x4d\123\x20\156\157\164\x69\x66\x69\143\141\x74\151\x6f\x6e\163\x20\163\145\164\164\x69\156\x67\x73\x20\146\x6f\x72\x20\117\162\x64\x65\162\40\120\162\157\x63\145\163\x73\151\x6e\x67\x20\123\x4d\x53\40\163\x65\156\164\x20\x74\157\40\x74\150\x65\x20\165\x73\145\162\x73");
        $this->notification_type = mo_("\x43\x75\x73\x74\157\x6d\145\x72");
        $this->sms_tags = "\x7b\x75\x73\x65\162\156\x61\x6d\x65\x7d\73\x7b\157\x72\144\x65\162\x2d\x6e\x75\x6d\142\145\162\175\73\x7b\163\151\164\145\x2d\156\x61\x6d\x65\x7d\73\173\x6f\x72\x64\145\162\x2d\144\141\x74\x65\x7d";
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
            goto Hha;
        }
        return;
        Hha:
        $Rk = $NE["\157\x72\144\x65\162\x44\x65\164\141\151\x6c\x73"];
        if (!MoUtility::is_blank($Rk)) {
            goto Eta;
        }
        return;
        Eta:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $VG = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\163\x69\x74\x65\55\156\x61\x6d\145" => $sCh, "\x75\x73\x65\162\x6e\x61\155\145" => $mo, "\157\162\x64\145\162\x2d\144\141\x74\145" => $HgS, "\x6f\162\144\145\162\55\156\x75\155\x62\145\x72" => $Mm6);
        $ImL = apply_filters("\x6d\x6f\137\x70\162\145\155\151\165\x6d\x5f\164\141\147\x73", $ImL, $NE);
        $ImL = apply_filters("\x6d\x6f\137\x77\x63\x5f\x63\165\x73\x74\x6f\155\145\162\x5f\x6f\x72\x64\145\x72\x5f\160\162\x6f\143\145\163\163\151\x6e\147\x5f\x6e\x6f\x74\x69\x66\137\163\x74\162\151\x6e\147\x5f\x72\145\x70\154\141\143\x65", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto TOH;
        }
        return;
        TOH:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto A7u;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\117\x52\x44\105\122\x5f\x50\x52\x4f\103\105\x53\123\x49\x4e\107");
        goto QbY;
        A7u:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\117\x52\x44\105\122\x5f\x50\122\117\103\105\123\123\x49\116\x47");
        QbY:
    }
}
AdE:
