<?php


namespace OTP\Notifications\WcSMSNotification\Handler;

if (defined("\101\x42\x53\120\101\x54\x48")) {
    goto gX3;
}
exit;
gX3:
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnMessages;
use OTP\Notifications\WcSMSNotification\Helper\MoWcAddOnUtility;
use OTP\Notifications\WcSMSNotification\Helper\WcOrderStatus;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
use OTP\Helper\MoFormDocs;
use OTP\Objects\BaseAddOnHandler;
use OTP\Traits\Instance;
use OTP\Objects\BaseMessages;
use WC_Emails;
use WC_Order;
use OTP\Helper\MoMessages;
use Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController;
if (class_exists("\x57\157\x6f\x43\157\155\155\145\162\143\145\x4e\x6f\x74\151\x66\151\x63\141\x74\151\x6f\x6e\163")) {
    goto YzU;
}
class WooCommerceNotifications extends BaseAddOnHandler
{
    use Instance;
    private $notification_settings;
    protected function __construct()
    {
        parent::__construct();
        if ($this->moAddOnV()) {
            goto MO5;
        }
        return;
        MO5:
        $this->notification_settings = get_wc_option("\156\x6f\164\x69\146\151\x63\141\x74\151\x6f\156\x5f\163\145\164\x74\151\x6e\147\163\x5f\157\160\x74\151\157\x6e") ? get_wc_option("\156\157\164\x69\146\151\143\x61\164\151\157\x6e\137\x73\x65\164\x74\x69\156\147\163\137\157\x70\x74\151\157\156") : WooCommerceNotificationsList::instance();
        if (empty(get_wc_option("\156\157\x74\151\x66\x69\x63\141\x74\151\157\156\137\163\145\164\x74\x69\x6e\x67\x73\x5f\157\160\164\151\157\x6e")) && !empty(get_wc_option("\x6e\157\164\x69\146\151\143\141\x74\151\x6f\156\137\x73\x65\x74\164\x69\x6e\147\163"))) {
            goto ak8;
        }
        if (!empty(get_wc_option("\156\157\164\x69\x66\x69\x63\x61\164\151\157\x6e\x5f\163\x65\x74\164\151\x6e\x67\163\x5f\x6f\x70\164\x69\157\156"))) {
            goto hwd;
        }
        goto h9x;
        ak8:
        $hPI = get_option("\155\157\x5f\167\x63\137\163\x6d\163\x5f\156\157\x74\151\x66\x69\x63\141\164\x69\157\156\137\163\145\x74\x74\x69\x6e\147\x73");
        foreach ($hPI as $ST1 => $c0c) {
            if (empty($c0c)) {
                goto ROu;
            }
            $zad = $this->notification_settings->{$ST1};
            $zad->is_enabled = $c0c["\151\x73\x5f\x65\156\141\x62\154\145\x64"];
            $zad->sms_body = $c0c["\163\155\x73\x5f\x62\157\x64\171"];
            $zad->recipient = $c0c["\162\145\x63\x69\160\151\145\x6e\x74"];
            $zad->sms_tags = $c0c["\163\155\163\137\164\141\x67\x73"];
            $zad->template_name = $c0c["\164\145\x6d\160\x6c\x61\x74\145\137\x6e\141\155\x65"];
            ROu:
            gFi:
        }
        dod:
        update_wc_option("\x6e\157\x74\151\146\x69\143\x61\x74\x69\x6f\156\137\163\145\x74\x74\151\156\x67\x73\137\157\160\x74\151\157\x6e", $this->notification_settings);
        goto h9x;
        hwd:
        $TF = get_wc_option("\x6e\x6f\x74\151\146\151\x63\x61\x74\151\x6f\x6e\137\x73\x65\164\x74\x69\x6e\x67\x73\x5f\x6f\160\x74\x69\x6f\x6e");
        foreach ($TF as $ST1 => $c0c) {
            if (empty($c0c)) {
                goto F3m;
            }
            $zad = $this->notification_settings->{$ST1};
            $zad->sms_tags = $c0c->sms_tags;
            $zad->template_name = $c0c->template_name;
            F3m:
            XyD:
        }
        CuY:
        update_wc_option("\x6e\157\164\151\x66\x69\x63\x61\x74\151\157\156\137\163\x65\x74\164\x69\x6e\147\x73\137\157\160\x74\151\x6f\156", $this->notification_settings);
        h9x:
        add_action("\167\157\x6f\143\x6f\x6d\x6d\145\162\x63\x65\x5f\x63\162\x65\141\x74\x65\x64\x5f\143\165\163\164\x6f\155\145\162\137\x6e\x6f\164\x69\x66\151\x63\x61\164\151\157\x6e", array($this, "\155\x6f\137\163\145\156\x64\137\156\x65\167\137\143\165\163\164\157\x6d\145\x72\x5f\163\155\163\x5f\156\x6f\164\x69\x66"), 1, 3);
        add_action("\x77\157\x6f\x63\157\x6d\x6d\x65\x72\143\x65\x5f\x6e\x65\x77\x5f\143\x75\163\164\157\155\x65\x72\x5f\x6e\x6f\164\x65\137\156\157\x74\151\x66\x69\x63\141\164\x69\x6f\156", array($this, "\155\x6f\x5f\x73\x65\x6e\144\137\156\x65\167\137\143\165\x73\x74\157\x6d\145\162\x5f\163\155\163\x5f\x6e\x6f\x74\145"), 1, 1);
        add_action("\167\157\x6f\143\x6f\155\155\145\x72\143\x65\x5f\157\x72\x64\x65\x72\137\163\164\141\164\165\x73\x5f\143\150\x61\156\147\x65\144", array($this, "\x6d\x6f\x5f\163\x65\x6e\x64\137\141\x64\155\x69\x6e\x5f\x6f\162\x64\145\x72\x5f\x73\155\x73\137\x6e\157\164\151\x66"), 1, 3);
        add_action("\x77\x6f\157\143\157\x6d\x6d\x65\162\x63\x65\x5f\x6f\x72\144\145\162\137\x73\164\x61\x74\165\163\137\x63\150\141\x6e\147\145\x64", array($this, "\x6d\x6f\x5f\143\x75\163\164\157\155\x65\162\x5f\157\x72\x64\145\x72\137\163\x74\141\x74\165\163\137\x73\x6d\x73\137\x6e\157\x74\x69\x66\x69\x63\x61\x74\151\157\x6e"), 1, 3);
        if (!file_exists(MSN_DIR . "\x68\145\x6c\x70\145\x72\57\156\x6f\x74\151\x66\x69\x63\141\164\x69\x6f\x6e\163\57\x63\154\x61\163\163\55\x77\x6f\157\x63\157\x6d\x6d\145\x72\143\x65\160\x72\x6f\144\165\143\x74\x6c\x6f\167\x73\164\157\143\153\x6e\157\164\151\146\x69\143\x61\x74\x69\157\156\56\160\150\160")) {
            goto aTd;
        }
        add_action("\167\x6f\157\143\157\x6d\155\145\x72\x63\x65\x5f\154\157\167\137\x73\164\x6f\143\x6b", array($this, "\x6d\157\x5f\163\x65\156\144\x5f\x61\144\x6d\151\x6e\x5f\154\157\167\137\163\164\157\x63\x6b\x5f\x6e\157\164\151\146"), 11, 1);
        aTd:
        if (!file_exists(MSN_DIR . "\150\145\154\160\145\x72\57\x6e\x6f\x74\x69\x66\x69\x63\x61\164\151\157\156\163\57\143\154\x61\163\163\x2d\x77\x6f\x6f\x63\x6f\155\155\x65\162\143\145\x70\162\x6f\144\x75\143\x74\157\165\x74\157\x66\163\x74\157\143\x6b\x6e\157\164\x69\146\151\x63\x61\164\151\x6f\156\x2e\x70\x68\160")) {
            goto NA_;
        }
        add_action("\x77\157\x6f\143\x6f\155\155\145\x72\143\x65\x5f\x6e\x6f\x5f\163\164\x6f\x63\x6b", array($this, "\x6d\x6f\137\163\145\x6e\144\x5f\141\144\x6d\x69\156\x5f\157\x75\x74\x5f\157\146\137\x73\164\x6f\x63\x6b\x5f\x6e\x6f\164\151\146"), 10, 1);
        NA_:
        add_action("\141\x64\x6d\151\156\137\x69\x6e\x69\x74", array($this, "\150\x61\156\144\154\145\137\141\144\155\151\156\137\141\x63\164\x69\157\156\163"));
        add_action("\141\144\x6d\x69\x6e\x5f\x69\x6e\x69\164", array($this, "\x63\150\x65\x63\x6b\x5f\x77\143\137\x6e\157\164\151\x66\151\143\141\x74\x69\157\x6e\163\x5f\x6f\x70\164\x69\157\x6e\163"));
        add_action("\x61\144\x64\137\155\x65\164\141\x5f\x62\x6f\x78\x65\163", array($this, "\141\x64\144\x5f\143\x75\x73\x74\x6f\155\x5f\x6d\x73\x67\137\155\145\x74\x61\x5f\x62\x6f\170"), 1);
    }
    public function check_wc_notifications_options()
    {
        if (isset($_POST["\x6f\160\x74\151\157\x6e"]) && "\155\157\x5f\x77\x63\137\163\x6d\163\137\x6e\157\x74\x69\146\137\163\x65\x74\164\151\x6e\x67\x73" === sanitize_text_field(wp_unslash($_POST["\x6f\x70\x74\x69\x6f\156"]))) {
            goto zDz;
        }
        return;
        zDz:
        if (!(!current_user_can("\155\141\x6e\141\147\x65\x5f\157\x70\164\x69\157\156\163") || !check_admin_referer("\155\157\x5f\x61\144\155\x69\x6e\x5f\x61\x63\164\x69\x6f\x6e\163"))) {
            goto WX5;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        WX5:
        foreach ($this->notification_settings as $ST1 => $LhD) {
            if ($LhD) {
                goto xjT;
            }
            goto R_Y;
            xjT:
            $zLj = $ST1 . "\137\163\155\163\142\x6f\144\x79";
            $N2o = $ST1 . "\x5f\162\145\x63\x69\160\x69\x65\x6e\x74";
            $OQN = $ST1 . "\x5f\164\145\x6d\x70\x6c\141\x74\145\137\156\x61\x6d\145";
            $Sv2 = $ST1 . "\x5f\x73\155\163\137\x74\141\147\163";
            $cPm = $this->notification_settings->{$ST1};
            $dIE = isset($_POST[$zLj]) ? sanitize_textarea_field(wp_unslash($_POST[$zLj])) : null;
            $mRL = MoUtility::is_blank($dIE) ? $cPm->default_sms_body : MoUtility::sanitize_check($zLj, $_POST);
            $IBB = MoUtility::sanitize_check($N2o, $_POST);
            $LZ = MoUtility::sanitize_check($OQN, $_POST);
            $Gh = MoUtility::sanitize_check($Sv2, $_POST);
            $cPm = $this->notification_settings->{$ST1};
            $cPm->set_is_enabled(isset($_POST[$ST1]));
            $cPm->set_recipient($IBB);
            $cPm->set_sms_body($mRL);
            $cPm->set_template_name($LZ);
            $cPm->set_sms_tags($Gh);
            R_Y:
        }
        g9_:
        update_wc_option("\156\x6f\164\x69\x66\151\x63\141\164\x69\x6f\x6e\x5f\x73\x65\x74\x74\x69\156\x67\163\137\157\160\164\x69\157\x6e", $this->notification_settings);
    }
    public function handle_admin_actions()
    {
        if (current_user_can("\x6d\141\156\x61\x67\145\x5f\157\160\x74\151\157\156\163")) {
            goto Q28;
        }
        return;
        Q28:
        if (!(array_key_exists("\x6d\157\137\x73\x65\156\x64\x5f\x63\165\x73\x74\x6f\x6d\145\137\x6d\163\x67\137\x6f\160\x74\151\x6f\156", $_POST) && !check_ajax_referer($this->nonce, $this->nonce_key))) {
            goto HJn;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        HJn:
        $od = MoUtility::mo_sanitize_array($_POST);
        $M02 = MoUtility::mo_sanitize_array($_GET);
        if (!(isset($M02["\155\157\x5f\163\145\x6e\144\x5f\143\x75\163\164\157\155\x65\137\x6d\x73\147\x5f\x6f\x70\164\151\x6f\156"]) && sanitize_text_field($M02["\x6d\x6f\x5f\163\x65\x6e\144\137\x63\165\x73\164\x6f\155\x65\x5f\155\x73\147\x5f\x6f\x70\x74\151\x6f\156"]) === "\155\157\137\163\x65\156\144\137\x6f\x72\144\x65\162\x5f\143\165\x73\x74\x6f\155\x5f\x6d\x73\147")) {
            goto rJE;
        }
        $this->send_custom_order_msg($od);
        rJE:
    }
    public function mo_send_admin_low_stock_notif($FqT)
    {
        $this->notification_settings->get_wc_product_low_stock_notif()->send_sms(array("\x70\162\157\x64\x75\143\x74\x5f\144\x65\x74\x61\x69\154\x73" => $FqT));
    }
    public function mo_send_admin_out_of_stock_notif($FqT)
    {
        $this->notification_settings->get_wc_product_out_of_stock_notif()->send_sms(array("\x70\x72\157\144\165\143\x74\x5f\x64\x65\164\141\x69\154\163" => $FqT));
    }
    public function mo_send_new_customer_sms_notif($Mc, $yW = array(), $E2 = false)
    {
        $this->notification_settings->get_wc_new_customer_notif()->send_sms(array("\x63\165\163\164\157\x6d\145\x72\137\151\144" => $Mc, "\156\145\167\137\143\x75\x73\164\x6f\x6d\x65\162\x5f\144\x61\x74\141" => $yW, "\160\x61\163\163\x77\157\162\x64\137\x67\x65\x6e\145\x72\141\164\145\144" => $E2));
    }
    public function mo_send_new_customer_sms_note($NE)
    {
        $this->notification_settings->get_wc_customer_note_notif()->send_sms(array("\x6f\162\144\145\x72\x44\145\164\x61\x69\x6c\x73" => wc_get_order($NE["\157\x72\144\x65\162\x5f\x69\144"])));
    }
    public function mo_send_admin_order_sms_notif($Xw, $psw, $FSX)
    {
        $Y4 = new WC_Order($Xw);
        if (is_a($Y4, "\127\103\x5f\x4f\162\x64\145\x72")) {
            goto YwW;
        }
        return;
        YwW:
        $this->notification_settings->get_wc_admin_order_status_notif()->send_sms(array("\157\x72\144\x65\x72\x44\x65\164\141\151\154\x73" => $Y4, "\x6e\145\x77\x5f\x73\x74\x61\x74\165\163" => $FSX, "\x6f\x6c\144\x5f\163\x74\141\x74\165\163" => $psw));
    }
    public function mo_customer_order_status_sms_notification($Xw, $psw, $FSX)
    {
        $Y4 = new WC_Order($Xw);
        if (is_a($Y4, "\127\103\137\x4f\162\x64\145\x72")) {
            goto Qvy;
        }
        return;
        Qvy:
        if (strcasecmp($FSX, WcOrderStatus::ON_HOLD) === 0) {
            goto YM_;
        }
        if (strcasecmp($FSX, WcOrderStatus::PROCESSING) === 0) {
            goto Pos;
        }
        if (strcasecmp($FSX, WcOrderStatus::COMPLETED) === 0) {
            goto YJg;
        }
        if (strcasecmp($FSX, WcOrderStatus::REFUNDED) === 0) {
            goto uFH;
        }
        if (strcasecmp($FSX, WcOrderStatus::CANCELLED) === 0) {
            goto orm;
        }
        if (strcasecmp($FSX, WcOrderStatus::FAILED) === 0) {
            goto tc9;
        }
        if (strcasecmp($FSX, WcOrderStatus::PENDING) === 0) {
            goto fvg;
        }
        return;
        goto tVG;
        YM_:
        $cPm = $this->notification_settings->get_wc_order_on_hold_notif();
        goto tVG;
        Pos:
        $cPm = $this->notification_settings->get_wc_order_processing_notif();
        goto tVG;
        YJg:
        $cPm = $this->notification_settings->get_wc_order_completed_notif();
        goto tVG;
        uFH:
        $cPm = $this->notification_settings->get_wc_order_refunded_notif();
        goto tVG;
        orm:
        $cPm = $this->notification_settings->get_wc_order_cancelled_notif();
        goto tVG;
        tc9:
        $cPm = $this->notification_settings->get_wc_order_failed_notif();
        goto tVG;
        fvg:
        $cPm = $this->notification_settings->get_wc_order_pending_notif();
        tVG:
        $cPm->send_sms(array("\157\162\x64\x65\162\x44\x65\x74\x61\x69\154\x73" => $Y4));
    }
    private function unhook($Lff)
    {
        $ZTL = array($Lff->emails["\127\103\x5f\105\155\141\151\154\x5f\x4e\x65\x77\x5f\x4f\x72\144\145\162"], "\x74\x72\151\x67\x67\145\162");
        $Dyx = array($Lff->emails["\x57\x43\137\105\155\141\151\x6c\137\x43\x75\x73\x74\x6f\x6d\145\162\x5f\x50\x72\157\x63\x65\163\163\151\156\x67\x5f\117\162\144\x65\162"], "\x74\162\x69\147\x67\145\162");
        $AxB = array($Lff->emails["\127\103\137\105\x6d\x61\151\154\x5f\103\165\x73\164\x6f\155\x65\162\x5f\103\157\155\160\154\x65\x74\145\144\x5f\x4f\162\x64\x65\x72"], "\x74\162\151\x67\x67\x65\162");
        $Ju5 = array($Lff->emails["\127\x43\137\x45\155\141\x69\154\137\x43\165\x73\x74\157\x6d\145\162\137\x4e\x6f\x74\x65"], "\164\x72\151\147\x67\x65\x72");
        remove_action("\167\157\157\143\x6f\155\155\145\162\x63\x65\137\154\157\x77\x5f\163\x74\x6f\143\153\137\156\x6f\x74\x69\146\x69\143\x61\164\151\157\156", array($Lff, "\x6c\x6f\x77\x5f\163\x74\157\143\x6b"));
        remove_action("\x77\x6f\x6f\x63\157\x6d\155\145\162\143\145\x5f\x6e\157\137\x73\x74\x6f\x63\x6b\x5f\x6e\x6f\x74\x69\146\151\x63\141\x74\x69\x6f\x6e", array($Lff, "\156\x6f\137\x73\164\157\x63\153"));
        remove_action("\167\x6f\157\x63\157\155\155\145\x72\x63\145\x5f\x70\162\157\x64\x75\143\x74\x5f\x6f\156\137\x62\x61\143\153\157\x72\144\145\x72\x5f\156\157\164\151\x66\151\143\141\x74\151\x6f\156", array($Lff, "\142\141\x63\153\x6f\x72\x64\145\x72"));
        remove_action("\167\x6f\157\143\x6f\155\155\145\x72\143\x65\x5f\157\x72\144\145\162\137\x73\164\x61\164\165\163\137\160\145\156\x64\x69\156\147\137\x74\157\137\160\162\157\x63\145\163\163\151\x6e\147\137\x6e\157\164\x69\x66\151\143\141\164\x69\157\156", $ZTL);
        remove_action("\x77\x6f\x6f\143\157\x6d\155\145\162\143\x65\x5f\157\162\x64\145\162\137\x73\x74\x61\164\165\x73\137\160\x65\x6e\x64\x69\x6e\147\x5f\x74\x6f\137\143\x6f\x6d\160\x6c\145\164\x65\x64\137\156\157\164\151\146\151\x63\x61\x74\x69\x6f\156", $ZTL);
        remove_action("\x77\x6f\157\143\157\x6d\155\x65\162\x63\x65\x5f\x6f\162\144\145\x72\137\163\164\x61\164\x75\163\137\160\x65\x6e\x64\151\x6e\x67\x5f\164\x6f\137\157\156\55\x68\x6f\154\x64\x5f\x6e\x6f\x74\151\146\151\143\141\164\151\157\156", $ZTL);
        remove_action("\x77\157\x6f\x63\x6f\155\x6d\x65\x72\x63\x65\x5f\x6f\x72\144\145\x72\x5f\163\164\x61\x74\x75\x73\137\x66\141\151\x6c\145\144\137\164\157\137\160\162\157\x63\x65\x73\163\x69\156\x67\137\156\x6f\164\x69\x66\x69\x63\x61\164\151\157\x6e", $ZTL);
        remove_action("\167\157\x6f\143\x6f\x6d\155\145\162\143\x65\137\x6f\x72\x64\x65\x72\137\163\164\141\164\x75\x73\x5f\146\141\151\154\x65\144\137\164\x6f\x5f\x63\157\x6d\160\x6c\x65\x74\x65\144\x5f\x6e\x6f\x74\x69\146\151\x63\x61\x74\x69\x6f\x6e", $ZTL);
        remove_action("\x77\x6f\x6f\x63\x6f\155\155\145\x72\x63\145\137\x6f\162\144\145\x72\137\163\164\141\164\x75\x73\137\x66\141\x69\154\x65\144\137\x74\157\x5f\x6f\156\x2d\150\157\x6c\144\137\156\x6f\164\151\x66\151\x63\x61\164\151\157\156", $ZTL);
        remove_action("\x77\x6f\157\143\x6f\x6d\155\x65\x72\143\145\x5f\157\162\144\145\162\x5f\163\x74\x61\164\x75\x73\137\x70\x65\x6e\144\x69\x6e\147\x5f\164\157\137\160\x72\157\143\145\163\163\151\156\147\137\x6e\157\x74\x69\146\151\x63\141\x74\x69\157\x6e", $Dyx);
        remove_action("\x77\x6f\157\x63\157\x6d\155\145\162\143\x65\x5f\157\x72\144\x65\x72\x5f\x73\164\x61\164\165\163\137\160\145\156\144\151\156\147\137\x74\x6f\x5f\157\x6e\55\x68\x6f\154\x64\x5f\x6e\x6f\164\151\146\x69\x63\x61\x74\x69\157\156", $Dyx);
        remove_action("\167\157\157\143\x6f\x6d\155\x65\162\x63\145\137\x6f\162\144\x65\162\137\163\x74\141\164\165\x73\137\143\157\155\160\x6c\x65\x74\x65\x64\x5f\156\157\164\151\146\151\143\141\164\x69\157\156", $AxB);
        remove_action("\167\157\157\x63\157\155\155\145\x72\x63\x65\x5f\x6e\145\x77\137\143\165\163\164\x6f\155\145\162\137\x6e\x6f\x74\x65\x5f\156\x6f\x74\x69\146\151\x63\x61\x74\x69\x6f\156", $Ju5);
    }
    public function add_custom_msg_meta_box()
    {
        if (class_exists("\x57\x6f\x6f\x43\157\x6d\155\145\162\x63\145")) {
            goto WUY;
        }
        return;
        WUY:
        $AQq = wc_get_container()->has(CustomOrdersTableController::class) && wc_get_container()->get(CustomOrdersTableController::class)->custom_orders_table_usage_is_enabled() ? wc_get_page_screen_id("\163\150\157\x70\55\157\162\144\145\x72") : "\x73\150\157\x70\137\x6f\x72\144\145\x72";
        add_meta_box("\x6d\x6f\x5f\x77\x63\x5f\143\165\x73\x74\x6f\155\x5f\x73\x6d\163\x5f\155\145\x74\x61\x5f\x62\x6f\x78", "\103\165\163\x74\x6f\x6d\40\123\x4d\123", array($this, "\x6d\x6f\137\163\x68\157\167\x5f\x73\145\156\144\137\143\165\x73\x74\x6f\x6d\x5f\155\163\147\x5f\142\157\170"), $AQq, "\x73\151\144\145", "\x64\145\146\x61\x75\154\x74");
    }
    public function mo_show_send_custom_msg_box($kp6)
    {
        $Rk = is_a($kp6, "\127\x50\x5f\x50\x6f\x73\164") ? wc_get_order($kp6->ID) : $kp6;
        $kcm = MoWcAddOnUtility::get_customer_number_from_order($Rk);
        include MSN_DIR . "\166\x69\145\167\163\57\143\165\163\x74\157\x6d\x2d\x6f\162\x64\145\x72\x2d\155\x73\147\56\160\150\x70";
    }
    private function send_custom_order_msg($od)
    {
        if (!array_key_exists("\x6e\165\x6d\142\x65\162\163", $od) || MoUtility::is_blank(sanitize_text_field($od["\156\165\155\x62\x65\x72\x73"]))) {
            goto ceb;
        }
        foreach (explode("\73", $od["\156\x75\155\142\145\162\163"]) as $zo) {
            if (MoUtility::send_phone_notif($zo, $od["\x6d\163\147"], "\x4d\x41\116\x55\x41\x4c\137\123\115\123")) {
                goto K5v;
            }
            wp_send_json(MoUtility::create_json(MoWcAddOnMessages::showMessage(MoWcAddOnMessages::ERROR_SENDING_SMS), MoConstants::ERROR_JSON_TYPE));
            goto ibf;
            K5v:
            wp_send_json(MoUtility::create_json(MoWcAddOnMessages::showMessage(MoWcAddOnMessages::SMS_SENT_SUCCESS), MoConstants::SUCCESS_JSON_TYPE));
            ibf:
            gYb:
        }
        DDh:
        goto xKR;
        ceb:
        MoUtility::create_json(MoWcAddOnMessages::showMessage(MoWcAddOnMessages::INVALID_PHONE), MoConstants::ERROR_JSON_TYPE);
        xKR:
    }
    public function set_addon_key()
    {
        $this->add_on_key = "\167\143\137\x73\155\163\x5f\156\157\x74\x69\x66\x69\x63\x61\164\x69\x6f\156\x5f\141\x64\x64\157\156";
    }
    public function set_add_on_desc()
    {
        $this->add_on_desc = mo_("\x41\154\154\x6f\167\x73\x20\x79\x6f\x75\162\x20\163\151\164\x65\x20\x74\157\x20\x73\x65\156\x64\x20\x6f\162\144\145\x72\x20\x61\x6e\x64\40\x57\157\157\103\157\155\155\x65\162\143\145\40\x6e\157\164\151\146\x69\x63\141\x74\151\x6f\156\163\x20\164\157\40\x62\x75\171\x65\x72\x73\x2c\x20" . "\163\x65\154\154\x65\x72\163\x20\x61\156\144\x20\x61\144\155\151\x6e\163\56\40\103\x6c\151\143\153\x20\157\x6e\x20\164\x68\145\x20\163\x65\164\164\x69\x6e\147\x73\x20\142\165\x74\x74\x6f\x6e\40\164\x6f\40\164\150\145\40\x72\x69\x67\x68\164\40\164\157\40\x73\x65\x65\40\x74\150\x65\40\154\151\x73\x74\x20\157\x66\x20\156\x6f\164\x69\x66\151\143\x61\x74\151\x6f\x6e\163\40" . "\164\150\141\x74\40\147\x6f\x20\x6f\x75\164\x2e");
    }
    public function set_add_on_name()
    {
        $this->addon_name = mo_("\x57\157\x6f\x43\157\155\x6d\x65\162\143\145\40\123\x4d\x53\40\116\157\x74\151\146\x69\x63\141\164\151\x6f\156");
    }
    public function set_add_on_docs()
    {
        $this->add_on_docs = MoFormDocs::WOCOMMERCE_SMS_NOTIFICATION_LINK["\x67\165\x69\144\145\x4c\151\x6e\153"];
    }
    public function set_add_on_video()
    {
        $this->add_on_video = MoFormDocs::WOCOMMERCE_SMS_NOTIFICATION_LINK["\x76\151\144\145\157\114\x69\156\153"];
    }
    public function set_settings_url()
    {
        $cB4 = isset($_SERVER["\122\105\121\125\x45\123\x54\x5f\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\121\x55\105\x53\124\137\x55\122\x49"])) : '';
        $this->settings_url = add_query_arg(array("\141\x64\144\157\x6e" => "\167\157\x6f\143\x6f\155\x6d\x65\162\143\x65\x5f\156\157\x74\x69\146"), $cB4);
    }
}
YzU:
