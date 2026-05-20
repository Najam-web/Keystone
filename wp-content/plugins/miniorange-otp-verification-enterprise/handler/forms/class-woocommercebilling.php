<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\x53\120\x41\124\x48")) {
    goto QUT;
}
exit;
QUT:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\x57\x6f\x6f\103\157\x6d\x6d\x65\162\143\145\x42\151\154\x6c\151\x6e\147")) {
    goto pAr;
}
class WooCommerceBilling extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::WC_BILLING;
        $this->type_phone_tag = "\155\x6f\137\x77\x63\x62\137\x70\150\x6f\x6e\x65\137\x65\x6e\x61\142\154\145";
        $this->type_email_tag = "\155\x6f\x5f\x77\143\142\137\145\155\141\151\154\x5f\145\156\141\x62\154\x65";
        $this->phone_form_id = "\x23\142\x69\154\154\x69\x6e\x67\137\160\x68\157\x6e\x65";
        $this->form_key = "\127\103\137\102\111\114\x4c\111\x4e\107\137\x46\117\122\115";
        $this->form_name = mo_("\127\x6f\157\103\157\155\155\x65\162\143\145\40\x42\x69\x6c\154\151\156\147\x20\x41\x64\144\162\145\163\163\x20\x46\x6f\162\x6d");
        $this->is_form_enabled = get_mo_option("\x77\143\x5f\142\x69\x6c\154\x69\156\147\137\x65\156\141\142\154\145");
        $this->button_text = get_mo_option("\167\143\137\x62\151\154\x6c\151\x6e\x67\x5f\142\x75\164\x74\157\156\x5f\x74\145\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\154\x69\x63\x6b\40\x48\145\x72\x65\40\x74\x6f\40\x73\x65\x6e\x64\x20\117\124\120");
        $this->form_documents = MoFormDocs::WC_BILLING_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->restrict_duplicates = get_mo_option("\x77\x63\137\142\x69\x6c\154\x69\x6e\x67\x5f\162\145\x73\164\162\151\x63\x74\x5f\x64\165\x70\154\151\143\141\x74\x65\163");
        $this->otp_type = get_mo_option("\167\x63\137\x62\x69\154\154\x69\x6e\x67\x5f\164\x79\160\x65\x5f\x65\x6e\x61\x62\x6c\145\x64");
        if ($this->otp_type === $this->type_email_tag) {
            goto C2_;
        }
        add_filter("\x77\x6f\157\x63\x6f\x6d\x6d\x65\x72\143\145\137\x70\x72\157\x63\145\163\163\137\155\171\x61\x63\x63\157\165\x6e\x74\x5f\146\151\145\x6c\x64\137\142\151\154\x6c\151\156\x67\x5f\x70\x68\x6f\156\x65", array($this, "\x6d\157\x5f\167\143\x5f\165\x73\145\x72\x5f\x61\x63\143\157\x75\x6e\164\x5f\x75\x70\144\x61\164\145"), 99, 1);
        goto mLi;
        C2_:
        add_filter("\x77\157\x6f\143\x6f\x6d\x6d\x65\162\x63\x65\x5f\x70\x72\x6f\x63\145\163\163\x5f\x6d\x79\141\143\x63\x6f\165\156\164\137\x66\151\x65\x6c\144\137\142\x69\x6c\154\x69\156\x67\x5f\x65\x6d\x61\x69\154", array($this, "\x6d\157\x5f\167\x63\137\x75\163\x65\162\x5f\141\x63\x63\x6f\165\156\164\137\x75\160\x64\x61\x74\145"), 99, 1);
        mLi:
    }
    public function mo_wc_user_account_update($no)
    {
        $no = $this->otp_type === $this->type_phone_tag ? MoUtility::process_phone_number($no) : $no;
        $Tm = $this->get_verification_type();
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $Tm)) {
            goto iUD;
        }
        $this->unset_otp_session_variables();
        return $no;
        iUD:
        if (!$this->userHasNotChangeData($no)) {
            goto h3q;
        }
        return $no;
        h3q:
        if (!($this->otp_type === $this->type_phone_tag && $this->restrict_duplicates && $this->isDuplicate($no, $Tm))) {
            goto uKw;
        }
        return $no;
        uKw:
        MoUtility::initialize_transaction($this->form_session_var);
        $EW = isset($_POST["\142\151\x6c\154\x69\156\147\x5f\x65\155\141\x69\154"]) ? sanitize_email(wp_unslash($_POST["\142\151\x6c\154\151\156\x67\137\x65\x6d\141\151\154"])) : '';
        $sA = isset($_POST["\142\x69\154\x6c\x69\x6e\147\x5f\160\x68\157\156\145"]) ? sanitize_text_field(wp_unslash($_POST["\142\x69\154\154\151\156\x67\137\x70\x68\157\156\145"])) : '';
        $this->send_challenge(null, $EW, null, $sA, $Tm, null, null, null, $this->form_session_var);
        return $no;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $x_ = $this->get_verification_type();
        $Lt = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $Lt);
    }
    public function get_email_phone_data()
    {
        $XZ = isset($_POST["\142\151\154\x6c\x69\156\x67\x5f\145\155\141\x69\x6c"]) ? sanitize_text_field(wp_unslash($_POST["\142\151\x6c\154\x69\156\147\x5f\145\x6d\x61\x69\x6c"])) : '';
        $ye = isset($_POST["\142\151\154\x6c\151\156\147\x5f\x70\x68\x6f\156\145"]) ? sanitize_text_field(wp_unslash($_POST["\142\151\154\x6c\151\156\147\137\160\x68\x6f\156\x65"])) : '';
        return array("\x65\x6d\x61\x69\x6c" => $XZ, "\x70\x68\157\156\145" => $ye);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    private function userHasNotChangeData($no)
    {
        $od = $this->getUserData();
        return strcasecmp($od, $no) === 0;
    }
    private function getUserData()
    {
        global $wpdb;
        $current_user = wp_get_current_user();
        $j1 = $this->otp_type === $this->type_phone_tag ? "\x62\151\154\x6c\151\156\x67\137\160\x68\157\x6e\x65" : "\142\151\154\154\151\156\x67\x5f\145\x6d\141\151\154";
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\x4c\105\103\124\40\x6d\145\164\141\137\166\141\154\x75\145\x20\106\x52\x4f\x4d\x20\140{$wpdb->prefix}\x75\x73\145\162\155\x65\x74\141\x60\x20\127\110\105\122\105\40\140\x6d\x65\x74\x61\137\153\x65\171\x60\x20\x3d\40\x25\163\40\x41\x4e\104\40\x60\165\x73\145\162\x5f\x69\x64\140\x20\x3d\40\x25\x73", array($j1, $current_user->ID)));
        return isset($dB) ? $dB->meta_value : '';
    }
    private function isDuplicate($no, $Tm)
    {
        global $wpdb;
        $j1 = "\x62\151\x6c\x6c\x69\156\147\137" . $Tm;
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\114\105\x43\x54\40\140\x75\163\145\162\137\151\x64\x60\40\106\x52\x4f\x4d\40\x60{$wpdb->prefix}\x75\x73\x65\162\x6d\x65\164\141\x60\40\x57\110\x45\122\105\40\x60\x6d\x65\164\x61\x5f\x6b\x65\x79\140\x20\75\x20\45\163\40\x41\x4e\x44\x20\140\x6d\145\164\x61\137\x76\x61\x6c\x75\145\x60\40\75\40\40\45\x64", array($j1, $no)));
        if (!isset($dB)) {
            goto tMD;
        }
        if (VerificationType::PHONE === $Tm) {
            goto EWg;
        }
        if (VerificationType::EMAIL === $Tm) {
            goto ns7;
        }
        goto sS_;
        EWg:
        wc_add_notice(MoMessages::showMessage(MoMessages::PHONE_EXISTS), MoConstants::ERROR_JSON_TYPE);
        goto sS_;
        ns7:
        wc_add_notice(MoMessages::showMessage(MoMessages::EMAIL_EXISTS), MoConstants::ERROR_JSON_TYPE);
        sS_:
        return true;
        tMD:
        return false;
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled && $this->otp_type === $this->type_phone_tag)) {
            goto qcW;
        }
        array_push($hG, $this->phone_form_id);
        qcW:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto nRo;
        }
        return;
        nRo:
        $this->is_form_enabled = $this->sanitize_form_post("\x77\143\x5f\142\x69\154\154\151\156\147\x5f\145\156\141\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\x77\x63\137\142\x69\x6c\154\151\x6e\147\x5f\164\x79\160\145\x5f\x65\156\141\x62\x6c\x65\144");
        $this->restrict_duplicates = $this->sanitize_form_post("\167\x63\137\142\x69\154\x6c\x69\x6e\x67\137\162\145\x73\x74\162\151\x63\x74\137\144\x75\160\x6c\x69\x63\141\x74\x65\x73");
        if (!$this->basic_validation_check(BaseMessages::WC_BILLING_CHOOSE)) {
            goto J5Z;
        }
        update_mo_option("\x77\143\x5f\142\x69\154\154\x69\x6e\147\137\145\156\141\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\x77\x63\137\142\x69\x6c\154\x69\156\x67\137\x74\171\160\x65\137\x65\x6e\x61\142\x6c\x65\x64", $this->otp_type);
        update_mo_option("\x77\x63\x5f\142\151\154\x6c\x69\x6e\147\137\162\x65\163\164\162\x69\x63\x74\137\144\x75\160\x6c\151\143\x61\x74\145\163", $this->restrict_duplicates);
        J5Z:
    }
}
pAr:
