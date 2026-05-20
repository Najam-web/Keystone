<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\101\102\123\120\101\124\110")) {
    goto xMP;
}
exit;
xMP:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\x57\157\157\x43\x6f\x6d\155\145\x72\x63\x65\x4f\162\x64\145\x72\120\x65\156\144\151\156\x67\116\157\164\151\x66\151\143\x61\x74\x69\157\x6e")) {
    goto uG2;
}
class WooCommerceOrderPendingNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\117\162\x64\145\x72\x20\120\x65\156\144\151\156\x67\x20\x50\x61\x79\x6d\145\x6e\x74";
        $this->page = "\167\x63\137\157\x72\x64\x65\x72\x5f\x70\x65\156\x64\x69\156\147\137\156\157\164\x69\146";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4f\x52\104\105\x52\x5f\120\105\x4e\x44\111\x4e\x47\x5f\116\x4f\x54\x49\x46\x5f\110\x45\x41\104\105\122";
        $this->tool_tip_body = "\117\122\x44\105\122\x5f\120\x45\x4e\104\111\116\107\x5f\116\117\x54\x49\x46\137\x42\x4f\x44\131";
        $this->recipient = "\143\x75\x73\x74\x6f\x6d\145\162";
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_PENDING_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_PENDING_SMS);
        $this->premium_tags = "\173\160\141\171\155\145\156\164\55\x6d\x65\164\x68\x6f\x64\x7d\54\173\x74\157\164\141\154\55\101\155\157\165\x6e\x74\x7d\x2c\x7b\x74\x72\141\156\x73\x61\x63\164\151\x6f\156\55\x49\104\x7d\54\173\x6f\162\x64\145\162\x2d\x6b\x65\171\175\54\173\x62\151\x6c\154\151\156\147\55\146\151\162\x73\164\116\141\x6d\145\x7d\x2c\173\142\151\154\154\151\156\147\x2d\160\150\157\x6e\145\175\54\173\142\151\x6c\154\x69\x6e\147\55\145\x6d\x61\x69\154\175\54\x7b\142\x69\x6c\x6c\151\x6e\x67\55\x61\144\144\x72\x65\163\x73\x7d\54\x7b\142\151\x6c\154\151\156\147\x2d\x63\x69\x74\x79\x7d\54\173\x62\x69\x6c\154\151\x6e\x67\55\163\x74\141\x74\x65\175\x2c\173\x62\x69\x6c\154\x69\156\x67\x2d\160\157\163\164\x63\157\144\145\175\54\x7b\142\x69\x6c\154\x69\x6e\147\55\143\x6f\x75\x6e\164\162\x79\175\x2c\173\x73\x68\151\x70\x70\151\x6e\147\55\x66\x69\x72\163\x74\116\141\x6d\145\175\54\173\163\x68\x69\x70\x70\x69\x6e\147\55\160\x68\x6f\156\145\x7d\54\x7b\x73\150\151\160\x70\151\x6e\147\x2d\x61\144\x64\162\x65\x73\x73\x7d\54\x7b\x73\x68\151\x70\x70\x69\156\147\55\x63\151\x74\171\x7d\x2c\173\163\150\151\x70\160\x69\156\x67\55\x73\164\x61\164\x65\x7d\x2c\x7b\x73\150\x69\x70\x70\x69\x6e\x67\x2d\160\157\163\164\143\157\144\x65\175\54\173\163\150\151\x70\x70\151\x6e\x67\x2d\143\x6f\x75\156\x74\x72\171\x7d";
        $this->available_tags = "\173\x73\x69\164\145\x2d\156\141\155\x65\175\54\x7b\x6f\162\144\x65\162\55\x6e\x75\x6d\142\x65\162\x7d\54\x7b\x75\x73\x65\x72\156\x61\x6d\145\x7d\x2c\173\157\162\x64\x65\x72\x2d\x64\141\x74\x65\175";
        $this->page_header = mo_("\x4f\122\104\105\122\x20\x50\105\116\x44\x49\x4e\x47\40\x50\x41\x59\x4d\x45\116\124\x20\x4e\117\124\x49\x46\111\x43\101\124\x49\117\116\x20\123\x45\124\124\x49\x4e\107\x53");
        $this->page_description = mo_("\123\x4d\x53\x20\x6e\x6f\164\x69\146\151\143\141\x74\x69\157\156\163\40\x73\x65\164\164\151\156\147\x73\40\146\157\x72\40\x4f\162\144\x65\x72\x20\x50\145\156\144\151\156\147\x20\120\x61\171\155\145\x6e\164\x20\123\x4d\123\x20\163\x65\156\164\40\x74\x6f\40\x74\150\x65\40\165\163\145\162\163");
        $this->notification_type = mo_("\103\165\163\164\x6f\x6d\x65\x72");
        $this->sms_tags = "\173\165\x73\145\162\x6e\x61\x6d\145\x7d\x3b\173\157\x72\x64\145\162\x2d\156\165\x6d\142\x65\x72\x7d\x3b\173\x73\x69\164\145\55\156\x61\x6d\145\x7d\73\173\157\162\x64\145\x72\x2d\x64\141\164\145\x7d";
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
            goto cq4;
        }
        return;
        cq4:
        $Rk = $NE["\157\x72\144\x65\x72\104\x65\164\x61\151\154\x73"];
        if (!MoUtility::is_blank($Rk)) {
            goto FcO;
        }
        return;
        FcO:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $VG = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\x73\x69\x74\145\55\x6e\x61\x6d\x65" => $sCh, "\x75\163\145\162\156\141\x6d\145" => $mo, "\157\162\144\x65\x72\55\144\141\164\x65" => $HgS, "\157\x72\144\145\x72\55\x6e\x75\x6d\x62\x65\x72" => $Mm6);
        $ImL = apply_filters("\155\x6f\x5f\160\x72\145\155\151\165\x6d\137\164\141\147\163", $ImL, $NE);
        $ImL = apply_filters("\x6d\x6f\x5f\167\x63\137\143\165\163\164\157\x6d\145\162\137\x6f\162\144\145\x72\x5f\x70\145\156\144\x69\156\x67\x5f\156\157\164\x69\146\137\163\x74\162\151\x6e\x67\x5f\162\x65\x70\x6c\x61\x63\x65", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto J5l;
        }
        return;
        J5l:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto bBV;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\117\x52\104\105\122\137\x50\105\116\x44\x49\x4e\107");
        goto YT6;
        bBV:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\117\x52\104\x45\122\x5f\120\x45\x4e\104\111\116\107");
        YT6:
    }
}
uG2:
