<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\123\x50\x41\124\110")) {
    goto oA8;
}
exit;
oA8:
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
if (class_exists("\x57\x6f\157\103\x6f\x6d\155\145\x72\x63\x65\x46\x72\x6f\x6e\164\145\156\x64\x4d\141\x6e\x61\147\x65\x72\x46\x6f\162\155")) {
    goto pVL;
}
class WooCommerceFrontendManagerForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WCFM;
        $this->phone_form_id = "\x23\160\x68\157\x6e\145\x5b\x74\171\160\145\x3d\x74\145\x78\164\135";
        $this->form_key = "\x57\x43\x46\x4d";
        $this->type_phone_tag = "\155\x6f\x5f\x77\x63\x66\x6d\146\157\x72\155\x5f\160\150\x6f\x6e\x65\137\x65\156\x61\142\x6c\145";
        $this->type_email_tag = "\155\157\x5f\167\x63\x66\155\146\x6f\x72\155\137\x65\x6d\x61\151\x6c\137\x65\156\141\x62\154\x65";
        $this->form_name = mo_("\x57\157\157\x43\157\155\155\x65\162\143\x65\x20\x46\162\157\x6e\x74\145\156\144\x20\115\x61\x6e\141\147\145\x72\40\106\x6f\162\155\x20\x28\127\103\106\115\x29");
        $this->is_form_enabled = get_mo_option("\x77\x63\146\155\x66\157\162\155\x5f\145\156\141\x62\x6c\145");
        $this->button_text = get_mo_option("\167\x63\146\x6d\x66\x6f\162\x6d\163\137\x62\165\164\164\157\156\137\x74\145\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x53\x65\156\144\40\117\x54\120");
        $this->generate_otp_action = "\155\151\156\151\x6f\162\x61\x6e\x67\x65\x2d\x77\143\x66\x6d\x66\x6f\162\x6d\55\163\145\156\144\x2d\x6f\x74\160";
        $this->validate_otp_action = "\155\x69\x6e\151\157\x72\141\156\147\145\x2d\167\x63\146\155\146\x6f\x72\x6d\55\x76\145\x72\x69\x66\171\55\143\x6f\144\x65";
        $this->form_documents = MoFormDocs::WCFM_FORM;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\143\146\155\146\x6f\162\x6d\137\x65\x6e\141\x62\154\x65\137\x74\x79\x70\x65");
        $this->restrict_duplicates = get_mo_option("\167\x63\x66\x6d\x66\157\162\155\137\x72\x65\163\x74\162\151\x63\164\x5f\144\165\160\154\151\x63\x61\164\145\x73");
        add_filter("\167\x63\x66\x6d\137\146\x6f\x72\155\x5f\143\165\163\x74\157\155\137\166\141\154\151\144\141\x74\x69\x6f\x6e", array($this, "\166\x61\x6c\x69\x64\x61\164\145\106\157\x72\x6d"), 99, 1);
        add_action("\167\x70\137\145\x6e\161\x75\145\165\x65\x5f\x73\x63\x72\x69\x70\x74\x73", array($this, "\155\x6f\137\145\156\x71\165\x65\x75\145\x5f\x77\x63\x66\x6d\x66\x6f\162\x6d\x73"));
        add_action("\x77\143\146\x6d\x6d\160\x5f\156\145\167\137\163\164\157\162\145\137\x63\162\145\141\164\x65\x64", array($this, "\165\x6e\163\x65\x74\x5f\163\x65\163\163\x69\157\x6e"), 99, 2);
        add_action("\167\160\x5f\x61\x6a\141\x78\x5f{$this->generate_otp_action}", array($this, "\x6d\157\137\163\145\x6e\x64\137\x6f\164\160"));
        add_action("\167\x70\x5f\141\152\x61\x78\x5f\156\157\x70\x72\x69\x76\x5f{$this->generate_otp_action}", array($this, "\x6d\157\x5f\163\x65\x6e\x64\x5f\157\164\160"));
        add_action("\x77\160\137\x61\x6a\x61\x78\137{$this->validate_otp_action}", array($this, "\x70\x72\x6f\143\145\x73\163\x46\x6f\162\155\101\156\144\126\141\154\x69\144\x61\x74\x65\117\124\120"));
        add_action("\167\160\x5f\141\x6a\x61\170\137\156\x6f\x70\x72\151\166\137{$this->validate_otp_action}", array($this, "\160\x72\x6f\143\x65\163\x73\x46\157\x72\155\101\156\x64\126\141\154\151\x64\x61\164\x65\x4f\x54\120"));
    }
    public function unset_session($cU, $Gu)
    {
        $this->unset_otp_session_variables();
    }
    public function mo_enqueue_wcfmforms()
    {
        wp_register_script("\155\x6f\x5f\167\x63\146\x6d", MOV_URL . "\151\x6e\x63\x6c\165\x64\145\163\x2f\152\x73\57\155\157\x5f\167\143\x66\155\56\x6d\x69\x6e\56\152\163", array("\x6a\161\165\145\162\x79"), MOV_VERSION, false);
        wp_localize_script("\155\x6f\x5f\167\143\146\155", "\x6d\157\x5f\167\x63\x66\155", array("\x73\x69\164\x65\125\122\x4c" => wp_ajax_url(), "\157\164\160\124\x79\160\x65" => $this->otp_type, "\146\x69\x65\154\x64" => $this->otp_type === $this->type_phone_tag ? "\160\x68\x6f\156\x65" : "\165\x73\145\162\x5f\145\x6d\141\151\x6c", "\x62\x75\x74\164\x6f\156\164\145\x78\x74" => $this->button_text, "\x76\x61\154\151\144\x61\x74\x65\144" => $this->getSessionDetails(), "\151\x6d\x67\125\122\x4c" => MOV_LOADER_URL, "\146\151\145\x6c\144\x54\x65\x78\164" => mo_("\105\x6e\164\145\x72\40\x4f\124\120"), "\147\x6e\157\x6e\143\145" => wp_create_nonce($this->nonce), "\x6e\157\x6e\143\x65\x4b\x65\171" => wp_create_nonce($this->nonce_key), "\166\156\157\x6e\143\145" => wp_create_nonce($this->nonce), "\147\141\x63\164\x69\x6f\x6e" => $this->generate_otp_action, "\x76\x61\143\164\151\x6f\x6e" => $this->validate_otp_action));
        wp_enqueue_script("\155\157\137\167\x63\x66\x6d");
    }
    private function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function mo_send_otp()
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto y0f;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        y0f:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ("\155\157\x5f\167\143\x66\x6d\x66\157\x72\x6d\x5f" . $od["\x6f\x74\x70\124\171\x70\145"] . "\137\145\156\141\142\x6c\x65" === $this->type_phone_tag) {
            goto OoS;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto S4v;
        OoS:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        S4v:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\x65\x72\137\x65\155\141\151\154", $od)) {
            goto YIi;
        }
        SessionUtils::add_email_verified($this->form_session_var, $od["\x75\163\145\162\x5f\145\x6d\x61\x69\x6c"]);
        $this->send_challenge('', $od["\x75\163\145\162\x5f\145\155\141\x69\154"], null, null, VerificationType::EMAIL);
        goto m8s;
        YIi:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        m8s:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\145\162\x5f\160\x68\157\156\145", $od)) {
            goto A9l;
        }
        if ($this->isPhoneNumberAlreadyInUse($od["\165\x73\x65\x72\x5f\160\150\157\156\x65"]) && $this->restrict_duplicates) {
            goto rsl;
        }
        SessionUtils::add_phone_verified($this->form_session_var, $od["\165\163\145\162\137\160\x68\157\156\145"]);
        $this->send_challenge('', null, null, $od["\x75\x73\145\x72\137\160\150\157\156\145"], VerificationType::PHONE);
        goto ogA;
        A9l:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto ogA;
        rsl:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_EXISTS), MoConstants::ERROR_JSON_TYPE));
        ogA:
    }
    public function isPhoneNumberAlreadyInUse($ye)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $j1 = "\x62\151\154\154\151\x6e\x67\137\160\x68\x6f\156\x65";
        $Cy = wp_get_current_user()->ID;
        $dB = $wpdb->get_row($wpdb->prepare("\x53\105\114\105\103\x54\40\x60\x75\x73\145\x72\x5f\x69\144\140\40\x46\122\x4f\115\40\140{$wpdb->prefix}\165\x73\x65\162\x6d\x65\164\x61\x60\x20\x57\110\x45\x52\x45\40\140\155\145\164\141\x5f\153\x65\171\x60\40\x3d\x20\x25\163\40\x41\x4e\x44\x20\140\155\x65\x74\141\x5f\x76\141\x6c\x75\x65\140\x20\75\x20\45\x73", array($j1, $ye)));
        return MoUtility::is_blank($dB) ? false : $dB->user_id !== $Cy;
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Jdc;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        Jdc:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto jLW;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        jLW:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge($od["\157\164\x70\x54\x79\x70\145"], null, $od["\157\164\160\137\164\157\153\x65\x6e"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $od["\157\164\160\x54\171\x70\x65"])) {
            goto AWP;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto ZoS;
        AWP:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        ZoS:
    }
    private function checkIntegrity($od)
    {
        if ("\160\x68\157\156\x65" === $od["\x6f\x74\x70\124\x79\x70\x65"]) {
            goto Q1t;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\165\163\145\x72\x5f\145\x6d\141\x69\x6c"])) {
            goto tX2;
        }
        goto pG8;
        Q1t:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x75\163\145\x72\x5f\160\150\157\x6e\145"])) {
            goto Ae7;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        Ae7:
        goto pG8;
        tX2:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        pG8:
    }
    public function validateForm($lK)
    {
        if (!empty($lK)) {
            goto Rlm;
        }
        return $lK;
        Rlm:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!(isset($od["\x77\143\x66\155\137\x6d\145\x6d\142\145\162\163\x68\151\160\x5f\162\x65\147\x69\163\x74\162\141\x74\x69\157\156\x5f\x66\157\162\155"]) && !isset($lK["\x6d\x65\x6d\x62\x65\x72\x5f\x69\144"]))) {
            goto DpT;
        }
        if (!($this->otp_type === $this->type_email_tag)) {
            goto Eac;
        }
        $lK = $this->processEmail($lK);
        Eac:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto WKc;
        }
        $lK = $this->processPhone($lK);
        WKc:
        return $lK;
        DpT:
    }
    public function processEmail($lK)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto bYe;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $lK["\165\x73\145\162\137\145\155\141\151\154"])) {
            goto I0K;
        }
        goto qDB;
        bYe:
        $lK["\150\141\x73\x5f\x65\162\x72\x6f\162"] = true;
        $lK["\x6d\x65\x73\163\141\147\145"] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        goto qDB;
        I0K:
        $lK["\150\x61\x73\137\145\x72\162\157\x72"] = true;
        $lK["\x6d\x65\x73\163\x61\x67\145"] = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        qDB:
        return $lK;
    }
    public function processPhone($lK)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto e7B;
        }
        if (!SessionUtils::is_phone_verified_match($this->form_session_var, $lK["\x77\x63\146\155\166\x6d\137\x73\x74\141\x74\151\x63\x5f\x69\156\146\157\163"]["\x70\150\x6f\x6e\145"])) {
            goto SuN;
        }
        goto XVi;
        e7B:
        $lK["\x68\x61\163\137\145\x72\162\x6f\162"] = true;
        $lK["\155\145\x73\163\141\147\145"] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        goto XVi;
        SuN:
        $lK["\150\141\x73\x5f\x65\162\x72\x6f\162"] = true;
        $lK["\155\145\x73\163\x61\x67\145"] = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        XVi:
        return $lK;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled && ($this->otp_type === $this->type_phone_tag || $this->otp_type === $this->type_both_tag))) {
            goto c81;
        }
        $hG = array_merge($hG, array($this->phone_form_id));
        c81:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Y5a;
        }
        return;
        Y5a:
        $this->is_form_enabled = $this->sanitize_form_post("\167\x63\146\x6d\146\157\162\155\137\145\156\141\142\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\x77\143\146\155\x66\157\162\x6d\137\x65\x6e\x61\x62\x6c\145\x5f\x74\x79\x70\x65");
        $this->button_text = $this->sanitize_form_post("\167\x63\x66\x6d\146\157\162\155\163\x5f\x62\165\x74\x74\157\x6e\137\164\x65\x78\x74");
        $this->restrict_duplicates = $this->sanitize_form_post("\x77\143\146\155\146\157\162\155\137\162\145\163\x74\x72\x69\x63\164\x5f\144\165\x70\154\x69\x63\141\x74\145\163");
        update_mo_option("\167\x63\x66\155\146\157\x72\155\137\162\145\163\x74\x72\151\143\x74\x5f\144\x75\160\154\151\x63\x61\x74\x65\163", $this->restrict_duplicates);
        update_mo_option("\x77\143\x66\x6d\x66\157\162\x6d\x5f\145\156\x61\142\x6c\x65", $this->is_form_enabled);
        update_mo_option("\167\x63\146\155\146\x6f\162\x6d\137\x65\156\x61\x62\154\x65\137\x74\x79\x70\145", $this->otp_type);
        update_mo_option("\167\143\146\x6d\x66\157\162\x6d\x73\137\x62\165\x74\164\157\156\137\x74\x65\x78\x74", $this->button_text);
    }
}
pVL:
