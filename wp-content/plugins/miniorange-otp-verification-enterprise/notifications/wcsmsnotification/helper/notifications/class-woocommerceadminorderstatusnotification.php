<?php


namespace OTP\Notifications\WcSMSNotification\Helper\Notifications;

if (defined("\x41\x42\123\x50\101\124\x48")) {
    goto eeg;
}
exit;
eeg:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Notifications\WcSMSNotification\Helper\WcOrderStatus;
use OTP\Helper\MoUtility;
use OTP\Objects\SMSNotification;
if (class_exists("\127\157\157\x43\x6f\x6d\155\x65\162\143\x65\101\x64\x6d\x69\x6e\117\162\x64\x65\x72\x73\164\141\x74\165\x73\116\157\x74\151\x66\151\143\x61\x74\x69\x6f\156")) {
    goto iZS;
}
class WooCommerceAdminOrderstatusNotification extends SMSNotification
{
    public static $instance;
    public static $statuses;
    public $premium_tags;
    protected function __construct()
    {
        parent::__construct();
        $this->title = "\x4f\162\144\145\162\40\123\x74\141\x74\x75\x73";
        $this->page = "\167\143\x5f\x61\x64\155\x69\x6e\x5f\157\x72\144\x65\x72\x5f\163\x74\x61\164\x75\163\x5f\156\x6f\x74\x69\x66";
        $this->is_enabled = false;
        $this->tool_tip_header = "\x4e\105\x57\x5f\117\122\104\105\122\137\x4e\117\124\x49\x46\137\x48\105\101\104\105\122";
        $this->tool_tip_body = "\x4e\105\x57\137\117\122\x44\x45\x52\x5f\x4e\117\x54\111\x46\137\102\x4f\104\x59";
        $this->recipient = MoWcAddOnUtility::get_admin_phone_number();
        $this->sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ADMIN_STATUS_SMS);
        $this->default_sms_body = MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ADMIN_STATUS_SMS);
        $this->available_tags = "\173\x73\151\x74\x65\55\156\x61\155\x65\175\54\173\x6f\162\x64\x65\162\55\156\x75\155\x62\145\x72\175\x2c\173\157\162\144\145\162\x2d\163\x74\x61\x74\165\163\x7d\54\x7b\x75\163\x65\162\156\141\155\145\x7d\x2c\x7b\157\x72\x64\x65\162\55\x64\141\164\x65\x7d";
        $this->premium_tags = "\173\x70\x61\x79\x6d\145\156\x74\55\x6d\145\164\150\157\x64\x7d\54\173\x74\157\164\141\154\55\x41\x6d\x6f\165\156\164\x7d\54\x7b\x74\x72\141\x6e\x73\141\143\x74\x69\x6f\156\55\111\x44\175\x2c\173\x6f\x72\x64\x65\x72\55\153\x65\x79\x7d\54\173\142\151\x6c\154\x69\x6e\x67\55\x66\151\162\x73\x74\116\x61\155\145\175\54\173\142\151\x6c\x6c\151\x6e\x67\x2d\x70\150\157\156\145\x7d\54\173\142\x69\154\x6c\151\x6e\x67\x2d\145\155\141\151\154\x7d\54\x7b\142\x69\x6c\x6c\x69\x6e\x67\55\x61\144\144\x72\x65\x73\x73\x7d\54\x7b\x62\x69\x6c\154\x69\156\x67\x2d\143\x69\x74\171\175\54\x7b\142\x69\154\154\151\x6e\x67\55\163\x74\141\x74\x65\x7d\x2c\173\x62\151\154\154\x69\156\147\55\x70\157\163\164\143\157\144\145\175\54\173\x62\151\154\x6c\x69\x6e\x67\55\x63\x6f\165\156\x74\162\171\x7d\54\x7b\163\150\x69\160\x70\x69\x6e\147\55\146\151\162\163\164\116\141\155\x65\175\x2c\173\x73\x68\151\x70\160\151\x6e\x67\x2d\160\150\157\156\x65\x7d\54\x7b\163\x68\x69\160\x70\x69\156\x67\55\x61\144\144\162\x65\x73\163\175\x2c\x7b\x73\150\151\x70\160\x69\156\147\55\x63\x69\164\171\175\54\x7b\163\x68\151\x70\160\151\x6e\x67\x2d\163\x74\141\x74\x65\175\x2c\x7b\x73\150\151\x70\160\x69\x6e\147\55\x70\x6f\x73\x74\x63\157\x64\145\x7d\x2c\x7b\x73\150\x69\160\x70\x69\x6e\x67\55\143\x6f\x75\x6e\x74\162\171\x7d";
        $this->page_header = mo_("\117\122\104\105\x52\40\x41\104\115\111\x4e\x20\x53\124\x41\124\125\123\40\116\x4f\124\x49\106\111\x43\x41\124\111\117\x4e\x20\x53\105\124\x54\111\116\107\x53");
        $this->page_description = mo_("\x53\115\123\x20\156\157\164\151\146\151\143\x61\164\151\157\156\x73\x20\163\x65\164\164\151\156\x67\x73\40\x66\157\162\40\117\x72\x64\145\x72\x20\123\x74\x61\164\x75\163\40\123\x4d\x53\x20\x73\145\156\x74\x20\x74\157\40\x74\x68\x65\x20\141\x64\x6d\151\156\x73");
        $this->notification_type = mo_("\101\x64\155\x69\x6e\x69\163\x74\162\x61\164\x6f\x72");
        $this->sms_tags = "\x7b\165\163\145\162\x6e\x61\x6d\x65\x7d\73\x7b\157\162\x64\x65\x72\55\156\165\x6d\x62\145\162\x7d\73\x7b\x73\151\x74\145\55\156\x61\155\145\175\73\x7b\x6f\162\144\x65\162\55\x64\x61\164\145\x7d";
        $this->template_name = null;
        self::$instance = $this;
        self::$statuses = WcOrderStatus::get_all_status();
    }
    public static function getInstance()
    {
        return null === self::$instance ? new self() : self::$instance;
    }
    public function send_sms(array $NE)
    {
        if ($this->is_enabled) {
            goto dzS;
        }
        return;
        dzS:
        $Rk = $NE["\157\162\144\x65\162\104\x65\164\x61\x69\x6c\163"];
        $FSX = $NE["\x6e\x65\x77\x5f\163\x74\141\164\165\163"];
        if (!MoUtility::is_blank($Rk)) {
            goto D8x;
        }
        return;
        D8x:
        if (in_array($FSX, self::$statuses, true)) {
            goto D0z;
        }
        return;
        D0z:
        $this->set_notif_in_session($this->page);
        $dpJ = get_userdata($Rk->get_customer_id());
        $sCh = get_bloginfo();
        $mo = MoUtility::is_blank($dpJ) ? '' : $dpJ->user_login;
        $kcm = maybe_unserialize($this->recipient);
        $kcm = is_array($kcm) ? $kcm : explode("\x3b", $kcm);
        $HgS = $Rk->get_date_created()->date_i18n();
        $Mm6 = $Rk->get_order_number();
        $ImL = array("\163\151\x74\145\x2d\x6e\x61\x6d\145" => $sCh, "\165\163\145\162\156\141\155\145" => $mo, "\x6f\x72\144\x65\x72\55\x64\x61\x74\145" => $HgS, "\x6f\162\144\145\162\x2d\156\165\x6d\x62\x65\x72" => $Mm6, "\157\162\144\x65\162\55\163\x74\x61\x74\x75\x73" => $FSX);
        $ImL = apply_filters("\x6f\x72\x64\x65\162\137\x73\164\x61\164\165\163", $ImL, $NE);
        $ImL = apply_filters("\155\x6f\x5f\x77\143\137\141\144\155\x69\x6e\137\157\162\x64\x65\162\137\156\x6f\164\x69\x66\x5f\163\x74\162\x69\x6e\x67\137\x72\x65\160\x6c\x61\143\145", $ImL);
        $HTE = MoUtility::replace_string($ImL, $this->sms_body);
        $Gh = MoUtility::replace_string($ImL, $this->sms_tags);
        if (!MoUtility::is_blank($kcm)) {
            goto LC0;
        }
        return;
        LC0:
        foreach ($kcm as $VG) {
            if (MoUtility::mo_is_whatsapp_notif_enabled()) {
                goto ONS;
            }
            MoUtility::send_phone_notif($VG, $HTE, "\117\122\104\105\122\x5f\123\124\101\124\x55\123");
            goto kro;
            ONS:
            MoUtility::mo_send_whatsapp_notif($VG, $this->template_name, $Gh, "\117\x52\104\x45\122\137\x53\124\101\124\x55\123");
            kro:
            NRv:
        }
        K0U:
    }
}
iZS:
