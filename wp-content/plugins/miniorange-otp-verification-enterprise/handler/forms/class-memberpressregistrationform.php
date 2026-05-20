<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\x53\x50\x41\x54\110")) {
    goto gK;
}
exit;
gK:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationLogic;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use WP_Error;
if (class_exists("\115\x65\155\x62\145\162\x50\x72\x65\x73\x73\122\145\x67\151\163\x74\x72\141\x74\151\x6f\x6e\106\x6f\x72\x6d")) {
    goto qc;
}
class MemberPressRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::MEMBERPRESS_REG;
        $this->type_phone_tag = "\x6d\x6f\x5f\x6d\x72\160\137\160\150\157\x6e\x65\137\145\156\x61\x62\x6c\x65";
        $this->type_email_tag = "\x6d\x6f\137\x6d\x72\160\137\145\x6d\141\151\x6c\137\x65\156\x61\142\154\x65";
        $this->type_both_tag = "\155\157\137\x6d\x72\160\137\x62\157\x74\150\x5f\145\x6e\141\142\154\145";
        $this->form_name = mo_("\115\x65\155\x62\145\x72\120\x72\145\163\163\40\x52\x65\147\151\x73\164\162\141\164\151\157\156\x20\x46\157\x72\x6d");
        $this->form_key = "\x4d\105\115\102\105\122\120\122\105\123\x53";
        $this->is_form_enabled = get_mo_option("\x6d\x72\160\137\x64\x65\x66\x61\x75\x6c\164\x5f\145\x6e\x61\142\154\x65");
        $this->form_documents = MoFormDocs::MRP_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->by_pass_login = get_mo_option("\x6d\x72\x70\137\141\156\x6f\x6e\137\157\156\x6c\x79");
        $this->phone_key = get_mo_option("\155\162\160\x5f\x70\x68\157\x6e\145\137\153\x65\171");
        $this->otp_type = get_mo_option("\x6d\x72\x70\137\145\156\x61\142\x6c\145\137\164\171\160\x65");
        $this->phone_form_id = "\x69\x6e\x70\x75\x74\x5b\x6e\x61\x6d\145\x3d" . $this->phone_key . "\135";
        add_filter("\x6d\145\160\162\55\x76\x61\x6c\x69\x64\141\x74\x65\55\x73\151\x67\156\165\x70", array($this, "\x6d\x69\156\x69\157\x72\141\x6e\147\145\x5f\163\151\x74\145\137\162\145\147\151\x73\x74\x65\162\x5f\146\157\162\155"), 99, 1);
    }
    public function miniorange_site_register_form($errors)
    {
        if (!($this->by_pass_login && is_user_logged_in())) {
            goto Pc;
        }
        return $errors;
        Pc:
        $X8 = MoUtility::mo_sanitize_array($_POST);
        $VG = '';
        if (!$this->isPhoneVerificationEnabled()) {
            goto l0;
        }
        $VG = isset($_POST[$this->phone_key]) ? sanitize_text_field(wp_unslash($_POST[$this->phone_key])) : '';
        $errors = $this->validate_phone_numberField($errors);
        l0:
        if (!(is_array($errors) && !empty($errors))) {
            goto M3;
        }
        return $errors;
        M3:
        if (!$this->checkIfVerificationIsComplete()) {
            goto V3;
        }
        return $errors;
        V3:
        MoUtility::initialize_transaction($this->form_session_var);
        $errors = new WP_Error();
        $z9 = '';
        foreach ($_POST as $j1 => $no) {
            if ("\165\163\x65\162\x5f\146\151\x72\163\164\137\156\x61\155\145" === $j1) {
                goto m7;
            }
            if ("\165\x73\x65\162\x5f\145\155\141\x69\x6c" === $j1) {
                goto mg;
            }
            if ("\x6d\145\160\162\x5f\x75\163\145\162\137\x70\x61\x73\x73\167\157\162\x64" === $j1) {
                goto H4;
            }
            $Q3[$j1] = $no;
            goto qf;
            m7:
            $mo = $no;
            goto qf;
            mg:
            $XZ = $no;
            goto qf;
            H4:
            $z9 = $no;
            qf:
            WV:
        }
        bR:
        $Q3["\x75\163\x65\162\x6d\x65\164\x61"] = $X8;
        $this->startVerificationProcess($mo, $XZ, $errors, $VG, $z9, $Q3);
        return $errors;
    }
    private function validate_phone_numberField($errors)
    {
        global $Oi;
        if (!MoUtility::sanitize_check($this->phone_key, $_POST)) {
            goto WN;
        }
        if (!MoUtility::validate_phone_number(isset($_POST[$this->phone_key]) ? sanitize_text_field(wp_unslash($_POST[$this->phone_key])) : '')) {
            goto Et;
        }
        goto d1;
        WN:
        $errors[] = mo_("\x50\150\157\156\x65\40\156\x75\x6d\142\x65\x72\40\146\x69\145\x6c\144\x20\143\141\x6e\x20\156\157\x74\x20\142\x65\40\x62\154\x61\x6e\x6b");
        goto d1;
        Et:
        $errors[] = str_replace("\43\43\x70\150\x6f\x6e\145\x23\43", isset($_POST[$this->phone_key]) ? sanitize_text_field(wp_unslash($_POST[$this->phone_key])) : '', $Oi->get_otp_invalid_format_message());
        d1:
        return $errors;
    }
    private function startVerificationProcess($mo, $XZ, $errors, $VG, $z9, $Q3)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto eg;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto ah;
        }
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::EMAIL, $z9, $Q3, null, $this->form_session_var);
        goto Sa;
        eg:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::PHONE, $z9, $Q3, null, $this->form_session_var);
        goto Sa;
        ah:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::BOTH, $z9, $Q3, null, $this->form_session_var);
        Sa:
    }
    private function checkIfVerificationIsComplete()
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto uN;
        }
        $this->unset_otp_session_variables();
        return true;
        uN:
        return false;
    }
    public function moMRPgetphoneFieldId()
    {
        global $wpdb;
        return $wpdb->get_var($wpdb->prepare("\x53\x45\114\x45\x43\x54\40\151\144\x20\x46\x52\x4f\115\x20{$wpdb->prefix}\142\x70\137\170\x70\162\157\x66\151\x6c\145\137\146\x69\x65\x6c\144\x73\x20\127\x48\x45\x52\x45\x20\x6e\x61\155\x65\40\75\x20\45\x73", array($this->phone_key)));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto O5;
        }
        return;
        O5:
        $Vn = $this->get_verification_type();
        $pC = VerificationType::BOTH === $Vn ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $Vn, $pC);
    }
    public function get_phone_number_selector($hG)
    {
        if (!(self::is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto co;
        }
        array_push($hG, $this->phone_form_id);
        echo "\74\154\x69\156\x6b\40\x72\x65\x6c\x3d\x22\163\x74\171\154\145\x73\150\x65\x65\164\42\40\x74\x79\160\x65\x3d\42\164\x65\x78\164\57\x63\x73\x73\x22\x20\x68\162\145\x66\75\x22" . esc_url(MO_INTTELINPUT_CSS) . "\42\x20\x2f\x3e" . "\xa";
        co:
        return $hG;
    }
    private function isPhoneVerificationEnabled()
    {
        $CY = $this->get_verification_type();
        return VerificationType::PHONE === $CY || VerificationType::BOTH === $CY;
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto nh;
        }
        return;
        nh:
        if (!(!current_user_can("\155\141\156\x61\147\145\x5f\x6f\x70\x74\151\157\x6e\x73") || !check_admin_referer($this->admin_nonce))) {
            goto Bz;
        }
        return;
        Bz:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!isset($od["\155\x6f\137\143\165\163\x74\157\x6d\145\162\137\166\141\x6c\x69\144\x61\x74\x69\x6f\156\x5f\x6d\x72\x70\137\144\145\146\x61\x75\x6c\x74\x5f\x65\156\x61\x62\x6c\x65"])) {
            goto Sk;
        }
        if (!(isset($od["\155\157\x5f\143\165\163\x74\157\155\145\x72\x5f\x76\141\x6c\151\144\x61\164\151\x6f\x6e\137\155\162\x70\137\x73\151\x6e\x67\154\145\137\x64\x65\146\x61\x75\x6c\x74\137\x65\x6e\x61\x62\154\145"]) && $od["\155\157\x5f\143\x75\x73\164\157\x6d\145\x72\137\x76\141\154\151\144\141\x74\151\x6f\156\137\155\162\160\137\x73\151\156\147\x6c\x65\x5f\144\x65\x66\x61\x75\x6c\164\137\145\x6e\141\x62\154\145"])) {
            goto v5;
        }
        do_action("\155\x6f\137\x72\145\x67\x69\x73\164\162\141\164\151\x6f\x6e\x5f\x73\x68\157\167\x5f\x6d\x65\x73\163\x61\x67\145", "\104\x69\x73\141\x62\x6c\145\40\115\145\155\142\x65\162\160\162\x65\x73\163\x20\x53\x69\x6e\x67\154\145\40\103\150\x65\x63\153\157\x75\x74\40\146\x6f\162\x6d\x20\x74\157\40\x65\156\x61\x62\x6c\x65\x20\117\x54\120\x20\166\x65\x72\x69\146\151\x63\x61\164\151\x6f\156\x20\x6f\156\x20\115\145\155\142\145\162\x70\162\x65\163\163\40\x52\145\x67\x69\163\x74\162\x61\164\151\157\x6e\x20\106\x6f\x72\155", "\105\x52\122\x4f\122");
        return;
        v5:
        Sk:
        $this->is_form_enabled = $this->sanitize_form_post("\x6d\162\160\137\144\x65\146\x61\x75\x6c\x74\x5f\x65\156\x61\142\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\x6d\x72\x70\137\145\156\x61\x62\x6c\x65\x5f\164\171\x70\x65");
        $this->phone_key = $this->sanitize_form_post("\x6d\162\x70\137\160\150\x6f\x6e\x65\137\146\x69\145\154\x64\137\153\145\171");
        $this->by_pass_login = $this->sanitize_form_post("\155\160\x72\137\x61\156\x6f\156\137\157\156\x6c\171");
        if (!$this->basic_validation_check(BaseMessages::MEMBERPRESS_CHOOSE)) {
            goto Tn;
        }
        update_mo_option("\155\x72\160\137\144\x65\146\141\165\154\x74\137\x65\x6e\x61\x62\154\145", $this->is_form_enabled);
        update_mo_option("\x6d\x72\160\x5f\145\x6e\x61\x62\154\145\137\164\171\x70\x65", $this->otp_type);
        update_mo_option("\x6d\162\x70\x5f\x70\x68\157\x6e\145\137\153\x65\x79", $this->phone_key);
        update_mo_option("\x6d\162\160\x5f\141\x6e\157\156\137\x6f\x6e\154\x79", $this->by_pass_login);
        Tn:
    }
    public function get_email_phone_data()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $XZ = isset($od["\165\163\145\x72\137\145\155\141\151\154"]) ? $od["\x75\x73\145\162\x5f\145\155\141\x69\x6c"] : '';
        $ye = isset($od["\x6d\x65\160\x72\137\160\150\157\156\x65"]) ? MoUtility::process_phone_number($od["\155\x65\x70\162\x5f\160\150\157\x6e\x65"]) : '';
        return array("\x65\155\x61\151\x6c" => $XZ, "\x70\150\x6f\x6e\x65" => $ye);
    }
}
qc:
