<?php


namespace OTP\Notifications\UmSMSNotification\Handler;

if (defined("\x41\x42\x53\120\x41\124\x48")) {
    goto k2K;
}
exit;
k2K:
use OTP\Notifications\UmSMSNotification\Helper\UltimateMemberNotificationsList;
use OTP\Objects\BaseAddOnHandler;
use OTP\Helper\MoMessages;
use OTP\Objects\BaseMessages;
use OTP\Helper\MoConstants;
use OTP\Traits\Instance;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
if (class_exists("\x55\154\164\x69\155\x61\164\x65\115\145\x6d\x62\145\162\123\x4d\x53\116\x6f\164\151\146\x69\143\x61\164\151\x6f\156\x73\x48\141\x6e\144\x6c\145\162")) {
    goto OoX;
}
class UltimateMemberSMSNotificationsHandler extends BaseAddOnHandler
{
    use Instance;
    private $notification_settings;
    public function __construct()
    {
        parent::__construct();
        if ($this->moAddOnV()) {
            goto xXn;
        }
        return;
        xXn:
        $this->notification_settings = get_umsn_option("\x6e\157\x74\151\x66\151\x63\x61\164\x69\157\x6e\x5f\x73\x65\x74\164\x69\156\147\163\137\157\x70\164\x69\x6f\156") ? get_umsn_option("\x6e\157\x74\151\x66\x69\x63\141\164\151\157\x6e\137\x73\x65\164\164\151\156\x67\163\137\x6f\160\164\151\157\x6e") : UltimateMemberNotificationsList::instance();
        if (!(empty(get_umsn_option("\x6e\157\x74\x69\x66\x69\x63\x61\164\151\157\x6e\137\163\145\164\164\151\156\147\x73\137\x6f\x70\164\x69\x6f\156")) && !empty(get_umsn_option("\x6e\157\164\151\146\x69\143\141\164\x69\157\156\x5f\x73\145\164\164\x69\x6e\x67\163")))) {
            goto Gh7;
        }
        $hPI = get_option("\x6d\157\x5f\x75\155\137\x73\x6d\163\137\156\157\164\151\146\x69\143\141\x74\151\x6f\x6e\137\163\145\164\x74\x69\x6e\147\x73");
        foreach ($hPI as $ST1 => $c0c) {
            $zad = $this->notification_settings->{$ST1};
            $zad->is_enabled = $c0c["\151\163\137\145\156\x61\142\x6c\x65\144"];
            $zad->sms_body = $c0c["\163\155\163\137\x62\x6f\144\171"];
            $zad->recipient = $c0c["\x72\x65\x63\151\x70\151\x65\156\164"];
            dkG:
        }
        qGL:
        update_umsn_option("\x6e\x6f\164\151\146\151\x63\x61\x74\x69\x6f\156\x5f\x73\145\x74\164\x69\x6e\147\x73\137\x6f\160\164\151\x6f\156", $this->notification_settings);
        Gh7:
        add_action("\165\x6d\137\x72\x65\147\151\x73\x74\x72\x61\x74\151\x6f\x6e\x5f\143\157\155\160\x6c\145\x74\x65", array($this, "\155\157\137\163\x65\156\x64\x5f\x6e\145\x77\137\143\x75\163\164\157\x6d\x65\x72\x5f\163\155\x73\137\x6e\157\x74\x69\146"), 1, 2);
        add_action("\x61\144\x6d\x69\156\x5f\151\156\x69\x74", array($this, "\x63\x68\x65\x63\153\x5f\x75\x6d\x5f\156\x6f\x74\151\146\151\143\141\164\x69\x6f\156\163\x5f\157\x70\x74\x69\x6f\156\x73"));
    }
    public function mo_send_new_customer_sms_notif($aG, array $NE)
    {
        $this->notification_settings->get_um_new_customer_notif()->send_sms(array_merge(array("\x63\165\x73\164\157\155\x65\x72\x5f\x69\144" => $aG), $NE));
        $this->notification_settings->get_um_new_user_admin_notif()->send_sms(array_merge(array("\x63\x75\x73\x74\157\155\145\x72\x5f\x69\x64" => $aG), $NE));
    }
    public function check_um_notifications_options()
    {
        if (isset($_POST["\157\160\x74\x69\157\156"]) && "\x6d\x6f\x5f\165\x6d\x5f\163\x6d\163\x5f\x6e\x6f\x74\x69\146\x5f\163\x65\164\164\x69\x6e\147\163" === sanitize_text_field(wp_unslash($_POST["\157\x70\164\x69\x6f\156"]))) {
            goto ip2;
        }
        return;
        ip2:
        if (!(!current_user_can("\155\x61\156\x61\147\x65\x5f\157\x70\164\x69\157\156\x73") || !check_admin_referer("\155\x6f\137\141\x64\x6d\x69\156\137\141\x63\x74\151\x6f\156\163"))) {
            goto N4a;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        N4a:
        foreach ($this->notification_settings as $ST1 => $LhD) {
            $zLj = $ST1 . "\x5f\x73\155\x73\142\157\144\171";
            $N2o = $ST1 . "\x5f\x72\x65\x63\x69\x70\151\x65\x6e\164";
            $cPm = $this->notification_settings->{$ST1};
            $dIE = isset($_POST[$zLj]) ? sanitize_textarea_field(wp_unslash($_POST[$zLj])) : null;
            $mRL = MoUtility::is_blank($dIE) ? $cPm->default_sms_body : MoUtility::sanitize_check($zLj, $_POST);
            $IBB = MoUtility::sanitize_check($N2o, $_POST);
            $cPm = $this->notification_settings->{$ST1};
            $cPm->set_is_enabled(isset($_POST[$ST1]));
            $cPm->set_recipient($IBB);
            $cPm->set_sms_body($mRL);
            HvK:
        }
        zhE:
        update_umsn_option("\156\157\164\151\146\x69\143\141\x74\x69\157\156\x5f\163\145\x74\x74\151\x6e\147\163\137\157\x70\164\151\x6f\156", $this->notification_settings);
    }
    private function unhook()
    {
        remove_action("\x75\x6d\x5f\162\x65\147\x69\x73\x74\162\141\164\x69\x6f\x6e\x5f\143\157\x6d\x70\x6c\x65\x74\x65", "\165\155\137\x73\145\156\x64\137\162\x65\147\x69\163\x74\x72\x61\164\x69\157\x6e\x5f\156\x6f\x74\151\146\x69\x63\141\x74\151\x6f\x6e");
    }
    public function set_addon_key()
    {
        $this->add_on_key = "\165\x6d\x5f\x73\x6d\x73\x5f\x6e\x6f\x74\151\x66\x69\x63\141\x74\x69\157\156\x5f\x61\x64\144\157\156";
    }
    public function set_add_on_desc()
    {
        $this->add_on_desc = mo_("\x41\x6c\154\x6f\x77\x73\40\x79\157\165\x72\40\163\x69\164\145\x20\x74\x6f\40\163\145\156\x64\40\x63\x75\x73\164\x6f\x6d\40\123\x4d\x53\x20\156\157\x74\151\146\151\143\141\164\x69\157\156\x73\40\164\157\x20\171\x6f\165\162\x20\143\165\163\x74\x6f\x6d\145\162\x73\56" . "\103\154\x69\143\x6b\40\157\x6e\x20\164\150\145\40\x73\145\164\164\151\x6e\x67\x73\40\x62\165\164\164\x6f\156\40\164\x6f\40\164\x68\145\40\x72\151\x67\150\164\40\x74\x6f\40\163\x65\145\x20\x74\x68\x65\x20\x6c\151\x73\164\40\x6f\x66\x20\x6e\x6f\164\151\x66\151\x63\141\x74\x69\157\x6e\x73\40\x74\x68\141\164\40\x67\157\40\157\x75\164\56");
    }
    public function set_add_on_name()
    {
        $this->addon_name = mo_("\x55\x6c\x74\x69\155\x61\164\x65\40\x4d\x65\x6d\x62\x65\x72\x20\123\115\123\40\116\157\164\x69\146\151\143\141\164\151\x6f\156");
    }
    public function set_add_on_docs()
    {
        $this->add_on_docs = MoFormDocs::ULTIMATEMEMBER_SMS_NOTIFICATION_LINK["\147\165\151\x64\x65\x4c\x69\156\x6b"];
    }
    public function set_add_on_video()
    {
        $this->add_on_video = MoFormDocs::ULTIMATEMEMBER_SMS_NOTIFICATION_LINK["\166\151\x64\x65\x6f\x4c\151\156\x6b"];
    }
    public function set_settings_url()
    {
        $this->settings_url = add_query_arg(array("\141\144\144\157\156" => "\165\x6d\137\156\x6f\164\151\x66"), isset($_SERVER["\x52\x45\121\125\105\123\x54\137\x55\x52\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\121\125\x45\x53\124\137\x55\122\111"])) : null);
    }
}
OoX:
