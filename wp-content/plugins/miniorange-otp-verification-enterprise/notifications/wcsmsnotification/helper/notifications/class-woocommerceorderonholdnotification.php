<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\101\x42\123\x50\101\124\110")) {
    goto LXr;
}
exit;
LXr:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\x57\x6f\157\x43\157\x6d\x6d\145\x72\x63\x65\x4f\162\x64\145\x72\x4f\x6e\110\157\154\144\x4e\x6f\164\x69\146\151\143\141\164\151\x6f\156")) {
    goto xqd;
}
class WooCommerceOrderOnHoldNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\x4f\162\x64\x65\x72\x20\157\156\55\150\x6f\x6c\144";
        $this->page = "\x77\143\x5f\157\162\x64\x65\x72\x5f\157\156\137\150\x6f\154\144\x5f\x6e\x6f\x74\x69\x66";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4f\122\104\x45\x52\137\117\x4e\x5f\x48\x4f\x4c\x44\137\x4e\x4f\124\111\x46\x5f\110\105\101\104\105\122";
        $this->tool_tip_body = "\x4f\x52\104\x45\122\x5f\117\x4e\x5f\x48\x4f\x4c\104\137\116\117\x54\111\106\137\x42\x4f\104\131";
        $this->recipient = "\143\165\x73\x74\157\x6d\x65\162";
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_ON_HOLD_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_ON_HOLD_SMS);
        $this->available_tags = "\173\x73\x69\x74\x65\x2d\156\x61\155\145\x7d\54\x7b\x6f\162\x64\145\162\55\x6e\x75\x6d\x62\x65\x72\175\x2c\173\165\x73\x65\162\x6e\141\155\145\175\54\x7b\x6f\x72\144\145\x72\x2d\x64\x61\x74\x65\x7d";
        $this->premium_tags = "\173\160\141\x79\155\145\156\164\x2d\x6d\x65\x74\x68\157\x64\175\x2c\173\x74\157\x74\x61\x6c\x2d\x41\155\157\165\x6e\164\x7d\x2c\x7b\x74\x72\x61\x6e\163\x61\x63\164\x69\157\x6e\55\x49\x44\x7d\x2c\x7b\x6f\162\144\x65\x72\x2d\153\145\171\x7d\54\173\x62\x69\x6c\154\x69\156\x67\x2d\x66\x69\162\163\164\x4e\141\x6d\x65\x7d\54\173\142\x69\154\154\x69\x6e\x67\x2d\x70\x68\x6f\156\x65\175\54\173\142\151\x6c\x6c\151\156\x67\x2d\x65\155\141\x69\154\x7d\54\173\142\x69\x6c\x6c\151\156\147\x2d\x61\x64\x64\x72\145\x73\x73\x7d\54\x7b\x62\151\x6c\x6c\x69\x6e\147\55\x63\151\164\171\x7d\54\173\142\151\x6c\154\x69\x6e\147\55\163\164\141\x74\145\x7d\54\173\142\x69\154\x6c\x69\x6e\x67\x2d\x70\157\x73\164\x63\x6f\x64\145\175\x2c\173\142\x69\154\154\151\x6e\x67\55\x63\x6f\x75\x6e\164\x72\x79\x7d\x2c\173\163\150\151\160\160\x69\x6e\147\x2d\x66\151\162\163\x74\x4e\x61\x6d\145\175\x2c\x7b\x73\150\x69\160\x70\151\156\x67\55\160\x68\157\x6e\145\175\54\x7b\x73\x68\x69\160\x70\x69\x6e\147\55\141\x64\x64\x72\x65\x73\163\x7d\54\173\163\x68\151\x70\160\x69\156\x67\55\143\x69\x74\171\x7d\x2c\173\163\x68\151\x70\160\151\x6e\x67\55\163\x74\x61\164\x65\175\x2c\x7b\163\x68\151\160\160\151\156\147\55\x70\157\163\x74\143\157\x64\145\x7d\x2c\173\x73\150\x69\x70\x70\151\x6e\x67\55\x63\157\165\156\164\162\x79\175";
        $this->page_header = mo_("\117\122\x44\105\122\40\117\116\x2d\110\117\x4c\104\x20\x4e\117\x54\111\x46\x49\103\x41\124\x49\x4f\116\x20\123\105\124\124\111\x4e\107\x53");
        $this->page_description = mo_("\x53\115\123\x20\x6e\157\164\x69\146\x69\143\141\x74\151\157\156\x73\40\x73\x65\164\x74\x69\x6e\x67\163\x20\146\157\162\x20\x4f\x72\x64\145\162\40\157\156\55\x68\x6f\x6c\144\40\x53\x4d\123\40\x73\145\156\164\40\164\x6f\x20\164\x68\145\x20\165\x73\x65\x72\x73");
        $this->notification_type = mo_("\103\165\163\164\x6f\155\145\162");
        $this->sms_tags = "\173\x75\x73\x65\162\x6e\x61\155\x65\x7d\73\173\157\162\144\x65\162\55\156\165\155\x62\145\x72\x7d\73\173\163\x69\164\x65\x2d\156\141\x6d\x65\x7d\73\x7b\x6f\x72\144\x65\162\55\x64\141\164\x65\175";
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
            goto jz0;
        }
        return;
        jz0:
        $Rk = $NE["\x6f\x72\x64\145\162\x44\x65\164\141\151\154\163"];
        if (!MoUtility::is_blank($Rk)) {
            goto bxx;
        }
        return;
        bxx:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $VG = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\163\x69\x74\145\55\x6e\141\x6d\145" => $sCh, "\165\x73\145\162\156\141\x6d\145" => $mo, "\x6f\162\144\x65\162\55\144\x61\x74\x65" => $HgS, "\157\162\144\145\x72\55\x6e\165\x6d\x62\145\x72" => $Mm6);
        $ImL = apply_filters("\x6d\157\x5f\x70\x72\145\155\x69\x75\155\x5f\164\x61\x67\x73", $ImL, $NE);
        $ImL = apply_filters("\155\157\137\x77\x63\137\143\x75\163\164\x6f\155\x65\162\137\157\162\144\145\x72\137\157\x6e\150\157\154\x64\x5f\x6e\157\164\151\146\137\163\164\x72\x69\x6e\x67\x5f\162\x65\160\x6c\x61\x63\145", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto Cp1;
        }
        return;
        Cp1:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto RbY;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\x4f\x52\104\x45\x52\x5f\117\116\x5f\110\x4f\x4c\104");
        goto e4v;
        RbY:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\117\122\x44\x45\122\x5f\x4f\116\x5f\110\117\x4c\x44");
        e4v:
    }
}
xqd:
