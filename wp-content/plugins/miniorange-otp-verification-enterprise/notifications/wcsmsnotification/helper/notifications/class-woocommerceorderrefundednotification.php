<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\101\x42\123\120\x41\x54\x48")) {
    goto M0C;
}
exit;
M0C:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\127\157\x6f\x43\x6f\155\155\145\162\143\x65\117\x72\x64\x65\x72\122\x65\146\x75\156\144\x65\144\116\157\164\151\146\x69\x63\x61\164\151\157\156")) {
    goto aWo;
}
class WooCommerceOrderRefundedNotification extends SMSNotification
{
    public static $instance;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\x4f\162\x64\145\x72\40\x52\145\146\x75\156\x64\x65\x64";
        $this->page = "\167\143\137\x6f\162\x64\145\162\137\162\x65\146\x75\x6e\144\145\144\x5f\156\157\x74\151\x66";
        $this->is_enabled = false;
        $this->tool_tip_header = "\117\x52\x44\x45\122\x5f\122\x45\106\125\116\x44\105\104\137\116\x4f\124\111\106\x5f\110\105\x41\104\x45\x52";
        $this->tool_tip_body = "\117\x52\x44\x45\x52\137\122\x45\x55\116\x44\x45\x44\137\x4e\117\124\111\106\137\102\117\x44\131";
        $this->recipient = "\143\x75\x73\164\x6f\x6d\145\162";
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_REFUNDED_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ORDER_REFUNDED_SMS);
        $this->available_tags = "\x7b\x73\151\x74\x65\55\x6e\141\x6d\x65\x7d\x2c\x7b\x6f\162\144\145\x72\x2d\x6e\x75\155\142\145\x72\175\x2c\x7b\x75\163\x65\x72\x6e\141\155\x65\x7d\54\173\x6f\x72\144\x65\162\x2d\144\x61\x74\145\x7d";
        $this->premium_tags = "\173\160\141\171\x6d\x65\x6e\164\x2d\x6d\145\164\x68\157\x64\x7d\x2c\x7b\x74\x6f\164\x61\154\55\101\155\x6f\x75\x6e\x74\x7d\x2c\x7b\x74\x72\x61\156\x73\x61\143\164\151\x6f\x6e\55\111\104\x7d\54\173\157\162\144\x65\162\x2d\153\145\171\x7d\x2c\x7b\x62\x69\154\154\x69\156\x67\x2d\x66\x69\x72\163\164\x4e\x61\x6d\x65\x7d\54\173\x62\x69\x6c\154\151\x6e\x67\x2d\x70\x68\157\156\145\x7d\x2c\173\142\151\x6c\x6c\x69\x6e\147\x2d\145\x6d\x61\x69\x6c\x7d\x2c\173\x62\x69\154\154\151\156\x67\55\x61\144\144\x72\145\163\163\x7d\54\x7b\142\x69\154\154\151\156\x67\x2d\x63\x69\x74\171\x7d\x2c\173\142\151\154\x6c\x69\x6e\147\55\x73\164\141\164\x65\175\x2c\173\142\x69\x6c\154\151\x6e\x67\x2d\x70\x6f\163\x74\143\x6f\x64\145\x7d\54\x7b\142\x69\x6c\x6c\x69\156\147\55\143\157\165\156\x74\162\x79\x7d\54\173\x73\x68\151\x70\x70\x69\156\x67\x2d\x66\x69\x72\163\164\116\141\x6d\145\x7d\54\x7b\163\x68\151\x70\160\x69\x6e\x67\x2d\x70\150\157\156\145\x7d\54\173\x73\150\x69\160\x70\151\x6e\147\x2d\141\x64\x64\x72\x65\163\x73\x7d\54\x7b\x73\x68\x69\x70\x70\151\x6e\x67\x2d\x63\151\164\x79\175\54\173\163\150\x69\x70\160\151\x6e\x67\55\163\x74\x61\x74\x65\175\54\x7b\x73\150\151\x70\160\151\x6e\x67\55\160\x6f\x73\x74\x63\x6f\x64\x65\175\54\173\163\x68\x69\x70\160\151\156\147\55\143\157\x75\x6e\x74\x72\171\175";
        $this->page_header = mo_("\117\x52\104\x45\122\40\122\105\x46\x55\116\x44\105\x44\40\116\x4f\x54\x49\106\x49\x43\101\x54\x49\117\x4e\40\123\105\124\124\x49\116\x47\x53");
        $this->page_description = mo_("\123\115\x53\x20\x6e\x6f\x74\151\146\151\143\141\x74\151\157\x6e\163\40\163\145\164\x74\151\156\147\x73\x20\146\157\162\x20\x4f\162\x64\x65\x72\40\122\145\146\x75\x6e\144\x65\x64\x20\123\115\x53\40\x73\145\x6e\x74\x20\x74\x6f\x20\164\x68\145\40\x75\x73\x65\x72\163");
        $this->notification_type = mo_("\103\x75\x73\164\x6f\155\145\162");
        $this->sms_tags = "\x7b\165\163\145\x72\156\x61\155\x65\175\73\173\x6f\x72\144\145\162\55\156\x75\155\x62\x65\162\x7d\x3b\x7b\x73\x69\x74\145\x2d\156\x61\155\x65\x7d\73\173\157\x72\x64\145\162\x2d\x64\141\164\x65\x7d";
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
            goto GlZ;
        }
        return;
        GlZ:
        $Rk = $NE["\157\162\x64\145\162\104\145\x74\x61\x69\154\x73"];
        if (!MoUtility::is_blank($Rk)) {
            goto GXw;
        }
        return;
        GXw:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $VG = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\x73\x69\x74\145\x2d\156\x61\155\x65" => $sCh, "\x75\x73\x65\162\156\x61\155\x65" => $mo, "\x6f\162\x64\145\162\x2d\144\141\164\145" => $HgS, "\157\x72\144\x65\162\x2d\156\165\155\x62\145\162" => $Mm6);
        $ImL = apply_filters("\x6d\157\x5f\160\162\x65\x6d\151\x75\155\x5f\164\141\x67\163", $ImL, $NE);
        $ImL = apply_filters("\155\x6f\x5f\167\143\x5f\143\x75\163\164\157\155\145\x72\137\157\x72\x64\x65\162\137\x72\x65\146\x75\156\x64\145\x64\137\156\x6f\164\151\x66\x5f\163\x74\162\x69\156\x67\137\x72\x65\160\x6c\141\x63\145", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($VG)) {
            goto zXU;
        }
        return;
        zXU:
        if (MoUtility::mo_is_whatsapp_notif_enabled()) {
            goto T4A;
        }
        MoUtility::send_phone_notif($VG, $HTE, "\117\122\104\x45\122\137\x52\x45\x46\125\x4e\104\x45\x44");
        goto dJJ;
        T4A:
        MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\x4f\122\104\105\x52\x5f\x52\105\x46\125\x4e\x44\105\104");
        dJJ:
    }
}
aWo:
