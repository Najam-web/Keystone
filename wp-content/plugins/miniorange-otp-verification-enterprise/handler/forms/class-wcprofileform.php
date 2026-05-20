<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\123\x50\101\x54\110")) {
    goto n6j;
}
exit;
n6j:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\x57\x63\x50\162\157\x66\151\x6c\x65\x46\157\162\x6d")) {
    goto pW_;
}
class WcProfileForm extends FormHandler implements IFormHandler
{
    use Instance;
    private $verify_field_key;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WC_PROFILE_UPDATE;
        $this->type_phone_tag = "\155\157\x5f\x77\143\137\x70\x72\157\146\151\154\x65\x5f\160\150\157\x6e\145\137\x65\156\141\142\154\145";
        $this->type_email_tag = "\155\157\137\x77\x63\137\x70\x72\157\x66\151\154\x65\x5f\145\155\x61\x69\x6c\x5f\x65\156\141\x62\154\x65";
        $this->form_key = "\127\103\x5f\x41\103\x5f\106\117\x52\x4d";
        $this->verify_field_key = "\x76\145\x72\151\x66\x79\x5f\146\x69\145\x6c\x64";
        $this->form_name = mo_("\127\x6f\x6f\x43\x6f\155\155\145\x72\143\145\40\101\143\143\157\x75\x6e\164\x20\104\x65\164\x61\151\154\163\40\x46\x6f\x72\155");
        $this->is_form_enabled = get_mo_option("\167\x63\137\x70\x72\x6f\146\x69\154\145\137\145\x6e\141\142\154\x65");
        $this->restrict_duplicates = get_mo_option("\x77\x63\x5f\x70\162\x6f\x66\x69\154\145\137\x72\x65\x73\164\x72\x69\143\164\137\144\x75\x70\154\151\143\141\164\145\163");
        $this->button_text = get_mo_option("\167\x63\137\160\x72\x6f\x66\151\x6c\x65\137\x62\165\164\164\x6f\156\x5f\x74\145\x78\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\x6c\x69\x63\x6b\40\x48\145\162\145\x20\164\157\x20\x73\145\156\144\40\117\124\120");
        $this->phone_key = get_mo_option("\x77\143\137\160\x72\x6f\146\x69\154\x65\x5f\x70\150\x6f\156\x65\x5f\x6b\x65\171");
        $this->phone_key = $this->phone_key ? $this->phone_key : "\142\151\154\x6c\x69\x6e\x67\137\x70\150\x6f\156\145";
        $this->form_documents = MoFormDocs::WC_PROFILE_UPDATE_FORM_LINK;
        $this->phone_form_id = "\43\x62\x69\x6c\x6c\151\x6e\147\x5f\160\x68\x6f\156\145";
        $this->generate_otp_action = "\155\151\156\151\157\162\141\156\x67\x65\137\x77\143\x5f\141\x63\x5f\157\x74\160";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\x63\137\160\x72\157\146\151\x6c\x65\137\145\156\141\142\x6c\145\137\164\x79\x70\x65");
        add_action("\167\x6f\157\143\x6f\x6d\x6d\x65\x72\143\x65\x5f\x65\x64\151\x74\x5f\141\x63\143\157\x75\156\x74\137\x66\x6f\162\155", array($this, "\x6d\x6f\x5f\x61\144\x64\x5f\x70\150\157\156\145\137\x66\x69\145\x6c\144\137\141\x63\x63\157\x75\x6e\x74\x5f\146\157\162\155"));
        add_action("\x77\160\x5f\x61\152\x61\x78\137{$this->generate_otp_action}", array($this, "\x73\x74\x61\x72\164\117\164\160\126\x65\162\151\x66\x69\x63\141\164\x69\157\156\x50\x72\x6f\x63\145\x73\x73"));
        add_action("\x77\x70\x5f\x61\x6a\141\x78\x5f\x6e\x6f\160\162\151\x76\137{$this->generate_otp_action}", array($this, "\x73\164\x61\x72\164\117\164\x70\126\145\162\x69\146\151\x63\141\x74\151\157\156\x50\162\157\x63\145\163\163"));
        add_action("\167\x6f\x6f\143\157\x6d\155\145\x72\143\x65\137\x73\141\x76\x65\137\x61\x63\x63\157\165\x6e\x74\137\x64\145\164\x61\151\154\x73\137\x65\x72\162\157\x72\163", array($this, "\166\145\x72\x69\x66\x79\x4f\x74\160\x45\156\164\x65\162\145\x64"), 10, 1);
        add_action("\167\x70\137\x65\x6e\x71\165\x65\165\145\137\x73\x63\162\151\160\164\x73", array($this, "\x6d\151\x6e\x69\157\x72\141\156\147\x65\x5f\167\x63\137\141\x63\x5f\163\x63\x72\x69\x70\164"));
    }
    public function verifyOtpEntered($errors)
    {
        $aU = strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\142\151\154\x6c\x69\x6e\147\137\x70\x68\157\156\145" : "\x61\x63\x63\157\165\x6e\x74\137\x65\155\x61\151\x6c";
        if ($this->getUserData($this->phone_key) !== (isset($_POST[$aU]) ? sanitize_text_field(wp_unslash($_POST[$aU])) : '')) {
            goto viM;
        }
        return;
        goto RpM;
        viM:
        $this->checkIfOTPSent($errors);
        if (empty($errors->errors)) {
            goto QL7;
        }
        return $errors;
        QL7:
        $this->checkIntegrityAndValidateOTP($errors);
        RpM:
    }
    private function checkIfOTPSent($errors)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto T9x;
        }
        $errors->add("\x62\151\154\x6c\x69\x6e\x67\x5f\165\x73\145\x72\137\156\145\145\x64\137\164\157\x5f\x76\x65\162\151\x66\x79\137\145\x72\x72\x6f\162", MoMessages::showMessage(MoMessages::PLEASE_VALIDATE));
        return $errors;
        T9x:
    }
    private function checkIntegrityAndValidateOTP($errors)
    {
        $this->checkIntegrity($errors);
        $this->validate_challenge($this->get_verification_type(), null, isset($_POST["\145\156\164\x65\162\137\157\x74\x70"]) ? sanitize_text_field(wp_unslash($_POST["\x65\156\164\145\x72\137\x6f\x74\160"])) : '');
        if (empty($errors->errors)) {
            goto cXu;
        }
        return $errors;
        cXu:
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto bxL;
        }
        $errors->add("\142\151\x6c\154\x69\x6e\x67\x5f\x69\x6e\x76\141\154\x69\x64\137\x6f\x74\160\137\145\x72\x72\x6f\x72", MoMessages::showMessage(MoMessages::INVALID_OTP));
        return $errors;
        goto s39;
        bxL:
        if (!($this->get_verification_type() === VerificationType::PHONE)) {
            goto WJ7;
        }
        SessionUtils::add_phone_submitted($this->form_session_var, isset($_POST["\142\151\154\x6c\151\x6e\x67\137\160\x68\x6f\156\x65"]) ? sanitize_text_field(wp_unslash($_POST["\142\151\154\154\151\x6e\x67\137\x70\x68\157\156\x65"])) : '');
        $aG = get_current_user_id();
        update_user_meta($aG, "\x62\x69\x6c\x6c\x69\x6e\x67\137\160\150\157\156\x65", isset($_POST["\142\x69\154\154\151\x6e\x67\137\160\x68\157\x6e\x65"]) ? sanitize_text_field(wp_unslash($_POST["\x62\151\x6c\x6c\x69\x6e\147\x5f\x70\x68\157\156\145"])) : '');
        $this->unset_otp_session_variables();
        WJ7:
        if (!($this->get_verification_type() === VerificationType::EMAIL)) {
            goto asm;
        }
        SessionUtils::add_email_submitted($this->form_session_var, isset($_POST["\141\x63\143\x6f\x75\156\x74\x5f\145\x6d\x61\151\x6c"]) ? sanitize_email(wp_unslash($_POST["\141\x63\143\x6f\165\156\164\x5f\145\155\x61\151\x6c"])) : '');
        $aG = get_current_user_id();
        $Q_ = array("\111\x44" => $aG, "\165\163\145\162\137\145\155\141\x69\x6c" => sanitize_email(wp_unslash($_POST["\x61\143\x63\x6f\x75\x6e\x74\137\x65\155\141\x69\154"])));
        wp_update_user($Q_);
        $this->unset_otp_session_variables();
        asm:
        s39:
    }
    private function checkIntegrity($errors)
    {
        if (!($this->get_verification_type() === VerificationType::PHONE)) {
            goto pZS;
        }
        if (SessionUtils::is_phone_verified_match($this->form_session_var, isset($_POST["\142\x69\154\x6c\x69\156\x67\x5f\160\x68\157\x6e\x65"]) ? sanitize_text_field(wp_unslash($_POST["\x62\151\x6c\x6c\151\x6e\147\x5f\160\x68\157\156\x65"])) : '')) {
            goto VTk;
        }
        $errors->add("\142\x69\x6c\154\x69\156\147\x5f\160\x68\x6f\156\145\137\x6d\x69\163\155\x61\164\143\x68\137\145\162\162\x6f\x72", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        return $errors;
        VTk:
        pZS:
        if (!($this->get_verification_type() === VerificationType::EMAIL)) {
            goto US3;
        }
        if (SessionUtils::is_email_verified_match($this->form_session_var, isset($_POST["\x61\143\x63\157\165\x6e\x74\137\145\x6d\141\151\x6c"]) ? sanitize_email(wp_unslash($_POST["\141\143\x63\x6f\165\156\x74\x5f\x65\155\141\x69\x6c"])) : '')) {
            goto IS2;
        }
        $errors->add("\x62\x69\154\x6c\x69\x6e\147\x5f\145\x6d\x61\x69\154\137\x6d\x69\x73\155\141\x74\x63\x68\x5f\x65\x72\x72\157\x72", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        return $errors;
        IS2:
        US3:
    }
    public function miniorange_wc_ac_script()
    {
        wp_register_script("\x6d\x6f\x77\143\x61\143", MOV_URL . "\x69\156\143\154\165\144\x65\163\57\152\163\57\x6d\x6f\x77\x63\x61\143\56\x6d\151\156\56\x6a\x73", array("\x6a\161\x75\145\162\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\157\167\x63\x61\x63", "\155\157\x77\x63\141\x63", array("\163\151\x74\x65\x55\122\x4c" => wp_ajax_url(), "\157\164\160\x54\x79\160\145" => $this->otp_type === $this->type_phone_tag ? "\x70\150\x6f\x6e\145" : "\x65\x6d\141\151\154", "\x6e\x6f\x6e\143\145" => wp_create_nonce($this->nonce), "\x62\165\x74\164\x6f\x6e\164\x65\x78\x74" => mo_($this->button_text), "\151\x6d\x67\x55\122\x4c" => MOV_LOADER_URL, "\147\x65\156\145\x72\x61\x74\145\x55\x52\x4c" => $this->generate_otp_action, "\x66\x69\145\x6c\144\126\x61\x6c\x75\x65" => $this->getUserData($this->phone_key), "\160\x68\x6f\x6e\x65\x4b\145\x79" => $this->phone_key));
        wp_enqueue_script("\155\x6f\167\x63\141\x63");
    }
    private function getUserData($j1)
    {
        $current_user = wp_get_current_user();
        if ($this->otp_type === $this->type_phone_tag) {
            goto wl3;
        }
        return $current_user->user_email;
        goto Tsd;
        wl3:
        global $wpdb;
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\114\105\103\124\x20\155\x65\164\x61\x5f\166\141\x6c\165\145\40\x46\122\117\x4d\40\x60{$wpdb->prefix}\x75\163\x65\162\155\x65\x74\x61\x60\x20\127\x48\x45\x52\105\40\140\155\145\x74\141\137\x6b\x65\x79\x60\40\75\x20\x25\163\40\x41\116\104\40\140\x75\163\145\x72\137\x69\144\x60\x20\x3d\40\x25\144", array($j1, $current_user->ID)));
        return isset($dB) ? $dB->meta_value : '';
        Tsd:
    }
    public function startOtpVerificationProcess()
    {
        if (check_ajax_referer($this->nonce, "\x73\145\143\x75\162\x69\x74\171", false)) {
            goto AQ5;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        AQ5:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto TIJ;
        }
        $this->processEmailAndSendOTP($od);
        goto UHT;
        TIJ:
        $this->processPhoneAndSendOTP($od);
        UHT:
    }
    private function processPhoneAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\165\163\x65\x72\137\151\x6e\160\x75\x74", $od)) {
            goto ieB;
        }
        $this->checkDuplicates(sanitize_text_field($od["\165\163\x65\x72\x5f\151\x6e\160\165\x74"]), $this->phone_key);
        SessionUtils::add_phone_verified($this->form_session_var, sanitize_text_field($od["\x75\163\145\x72\x5f\151\x6e\160\165\164"]));
        $this->send_challenge('', null, null, sanitize_text_field($od["\165\x73\145\x72\137\151\x6e\x70\165\x74"]), VerificationType::PHONE);
        goto pzG;
        ieB:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        pzG:
    }
    private function processEmailAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\x72\137\151\x6e\x70\x75\x74", $od)) {
            goto p8c;
        }
        SessionUtils::add_email_verified($this->form_session_var, sanitize_email($od["\165\x73\145\x72\137\151\156\160\165\x74"]));
        $this->send_challenge('', sanitize_text_field($od["\x75\x73\145\162\x5f\151\156\160\165\164"]), null, null, VerificationType::EMAIL);
        goto Cb4;
        p8c:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        Cb4:
    }
    private function checkDuplicates($no, $j1)
    {
        if (!($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($no, $j1))) {
            goto XWs;
        }
        $DN = MoMessages::showMessage(MoMessages::PHONE_EXISTS);
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        XWs:
    }
    private function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\123\105\114\x45\x43\x54\40\x60\165\x73\145\x72\137\151\144\x60\40\106\x52\117\115\x20\140{$wpdb->prefix}\165\163\145\162\x6d\x65\164\x61\x60\x20\127\x48\x45\x52\105\40\140\155\x65\164\x61\137\x6b\x65\x79\x60\x20\75\x20\x25\x73\x20\101\116\104\40\x60\x6d\145\x74\141\137\x76\x61\x6c\x75\145\140\x20\x3d\x20\40\x25\x73", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function mo_add_phone_field_account_form()
    {
        woocommerce_form_field("\x62\151\x6c\154\151\x6e\147\x5f\x70\x68\157\x6e\x65", array("\164\171\160\x65" => "\164\145\x78\x74", "\x72\x65\x71\165\151\162\x65\x64" => true, "\x6c\141\142\145\x6c" => "\x50\x68\x6f\156\x65\40\x4e\165\x6d\x62\145\x72"), get_user_meta(get_current_user_id(), "\x62\151\154\154\151\x6e\x67\137\160\x68\157\156\145", true));
        woocommerce_form_field("\x65\x6e\164\x65\162\x5f\x6f\164\x70", array("\x74\171\x70\145" => "\164\x65\x78\x74", "\x72\x65\x71\165\x69\x72\x65\144" => false, "\x6c\141\x62\x65\154" => "\x45\156\x74\145\x72\x20\117\x54\x50"), get_user_meta(get_current_user_id(), "\x65\x6e\164\x65\x72\x5f\157\x74\x70", true));
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto hSS;
        }
        array_push($hG, $this->phone_form_id);
        hSS:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto QPH;
        }
        return;
        QPH:
        $this->is_form_enabled = $this->sanitize_form_post("\x77\x63\137\160\162\157\x66\151\154\145\x5f\145\156\x61\142\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\167\x63\137\x70\162\x6f\x66\151\154\x65\137\x65\x6e\141\x62\x6c\145\x5f\164\171\160\x65");
        $this->button_text = $this->sanitize_form_post("\x77\x63\x5f\x70\x72\x6f\146\x69\x6c\x65\137\142\x75\164\164\x6f\156\x5f\164\145\x78\164");
        $this->restrict_duplicates = $this->sanitize_form_post("\x77\x63\x5f\x70\x72\x6f\x66\151\154\145\137\x72\145\163\164\x72\x69\143\164\137\x64\x75\x70\154\151\x63\x61\164\x65\163");
        $this->phone_key = $this->sanitize_form_post("\x77\143\x5f\160\x72\x6f\x66\x69\x6c\x65\137\x70\x68\157\x6e\x65\x5f\153\x65\x79");
        update_mo_option("\167\143\x5f\160\162\157\x66\x69\154\x65\137\x65\x6e\x61\142\154\x65", $this->is_form_enabled);
        update_mo_option("\167\143\x5f\x70\162\157\x66\151\154\x65\x5f\145\156\x61\142\154\145\137\164\x79\x70\145", $this->otp_type);
        update_mo_option("\167\x63\137\x70\x72\x6f\x66\x69\154\145\x5f\142\x75\164\164\x6f\156\x5f\x74\x65\x78\164", $this->button_text);
        update_mo_option("\x77\143\137\x70\x72\157\146\x69\154\x65\137\162\145\163\164\162\151\143\164\137\x64\x75\x70\154\x69\143\141\x74\x65\163", $this->restrict_duplicates);
        update_mo_option("\x77\x63\137\x70\x72\157\x66\x69\x6c\x65\137\x70\x68\x6f\156\145\137\153\x65\171", $this->phone_key);
    }
}
pW_:
