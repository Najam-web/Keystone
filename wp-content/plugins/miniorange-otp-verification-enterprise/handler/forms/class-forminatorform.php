<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\123\x50\101\124\x48")) {
    goto wI;
}
exit;
wI:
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
use WP_Error;
if (class_exists("\106\x6f\x72\155\x69\156\x61\x74\157\x72\106\x6f\x72\155")) {
    goto nP;
}
class ForminatorForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::FORMINATOR;
        $this->type_phone_tag = "\155\157\137\146\x6f\x72\x6d\151\156\141\164\x6f\x72\x5f\160\150\157\x6e\x65\137\145\156\x61\x62\154\145";
        $this->type_email_tag = "\x6d\x6f\137\146\x6f\x72\155\x69\x6e\x61\x74\x6f\162\137\145\x6d\141\x69\x6c\x5f\x65\156\x61\x62\x6c\145";
        $this->form_key = "\x46\117\122\x4d\x49\116\101\124\x4f\x52";
        $this->form_name = mo_("\106\x6f\x72\x6d\x69\156\x61\164\157\162\x20\x46\x6f\x72\155\x73");
        $this->is_form_enabled = get_mo_option("\x66\157\162\x6d\151\156\x61\164\157\x72\x5f\145\x6e\141\142\x6c\145");
        $this->button_text = get_mo_option("\x66\x6f\162\155\x69\156\x61\164\157\x72\x5f\142\x75\164\164\157\x6e\137\x74\x65\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\154\151\143\x6b\40\x48\145\162\145\40\x74\157\40\x73\x65\156\x64\40\117\124\120");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::FORMINATOR_FORM_LINK;
        $this->generate_otp_action = "\x6d\x69\156\151\x6f\162\141\156\x67\145\x5f\x66\157\x72\155\x69\156\141\x74\157\162\x5f\147\145\x6e\x65\162\141\x74\x65\x5f\x6f\x74\x70";
        $this->validate_otp_action = "\155\151\x6e\x69\157\x72\x61\x6e\147\145\x5f\146\x6f\162\155\151\156\141\x74\x6f\162\x5f\x76\141\154\151\x64\141\x74\x65\x5f\x6f\x74\160";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\146\x6f\162\x6d\151\x6e\x61\x74\157\162\137\x65\x6e\141\142\x6c\145\x5f\164\171\160\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\146\157\x72\155\151\156\141\164\x6f\162\137\146\157\x72\x6d\x73"));
        if (!empty($this->form_details)) {
            goto gR;
        }
        return;
        gR:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto c1;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\43\x66\157\162\155\x69\x6e\x61\x74\157\x72\x2d\x6d\x6f\144\x75\154\x65\55" . $j1 . "\x20\151\156\x70\x75\x74\x5b\156\141\155\145\75" . $no["\160\x68\157\x6e\145\153\x65\171"] . "\x5d");
            pH:
        }
        PC:
        c1:
        add_action("\x77\x70\137\141\x6a\141\170\137{$this->generate_otp_action}", array($this, "\x6d\x6f\x5f\x73\145\x6e\144\137\x6f\164\160"));
        add_action("\167\x70\x5f\141\152\141\170\x5f\156\157\160\162\x69\x76\137{$this->generate_otp_action}", array($this, "\x6d\157\137\163\145\156\144\137\157\164\x70"));
        add_action("\167\160\x5f\145\x6e\x71\165\x65\x75\x65\137\163\143\x72\151\160\x74\x73", array($this, "\x6d\x69\x6e\x69\157\x72\x61\156\x67\x65\x5f\162\x65\x67\x69\x73\164\x65\x72\137\146\x6f\162\155\151\x6e\x61\164\157\x72\x5f\x73\143\x72\151\x70\x74"));
        add_action("\167\x70\137\x61\152\141\x78\x5f{$this->validate_otp_action}", array($this, "\160\x72\x6f\143\x65\163\x73\x46\157\x72\x6d\x41\156\144\126\141\x6c\151\x64\141\164\x65\x4f\x54\120"));
        add_action("\167\160\x5f\141\152\141\170\137\x6e\157\x70\x72\151\166\x5f{$this->validate_otp_action}", array($this, "\160\162\157\x63\x65\163\163\x46\157\162\x6d\101\x6e\x64\126\x61\154\x69\144\141\164\x65\117\x54\120"));
        add_filter("\x66\157\x72\x6d\151\156\141\x74\x6f\162\x5f\x63\x75\x73\x74\157\155\x5f\146\157\162\155\x5f\163\165\x62\x6d\151\x74\x5f\x65\162\162\x6f\162\x73", array($this, "\146\157\x72\x6d\x69\156\x61\x74\157\162\x5f\x63\x75\163\164\x6f\155\x5f\146\x6f\162\155\137\163\165\x62\x6d\x69\x74\x5f\145\162\x72\x6f\162\163"), 1, 3);
        add_filter("\146\x6f\162\x6d\x69\156\141\x74\157\x72\x5f\x66\157\x72\x6d\x5f\x61\x6a\141\x78\137\163\x75\142\155\151\164\137\x72\145\x73\160\x6f\156\x73\x65", array($this, "\x66\x6f\162\155\151\156\141\164\x6f\x72\x5f\x66\x6f\162\155\x5f\141\x6a\141\x78\x5f\x73\x75\142\155\x69\164\x5f\x72\x65\x73\x70\x6f\156\163\145"), 1, 2);
    }
    public function forminator_form_ajax_submit_response($Qg, $BV)
    {
        if (!(!$Qg["\163\x75\143\143\x65\163\163"] && array_key_exists($BV, $this->form_details))) {
            goto Rp;
        }
        $Qg["\x6d\x65\163\163\x61\147\x65"] = $Qg["\x65\162\x72\157\x72\163"][0];
        Rp:
        if (!$Qg["\163\x75\143\x63\x65\x73\x73"]) {
            goto e8;
        }
        $this->unset_otp_session_variables();
        e8:
        return $Qg;
    }
    public function forminator_custom_form_submit_errors($X2, $BV, $ng)
    {
        if (array_key_exists($BV, $this->form_details)) {
            goto T2;
        }
        return $X2;
        T2:
        $pS = $this->moValidationChecks($X2, $BV, $ng);
        if (!$pS) {
            goto o_;
        }
        array_push($X2, $pS);
        o_:
        return $X2;
    }
    public function moValidationChecks($X2, $BV, $ng = '')
    {
        $pS = '';
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Wz;
        }
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto eZ;
        }
        $W5 = $this->form_details[$BV][$this->get_verification_type() . "\153\x65\x79"];
        $rv = '';
        foreach ($ng as $j1 => $no) {
            if (!($no["\x6e\x61\x6d\x65"] === $W5)) {
                goto T0;
            }
            $rv = $no["\166\x61\x6c\165\145"];
            T0:
            wf:
        }
        yE:
        if (array_key_exists($BV, $this->form_details) && $this->get_verification_type() === "\x70\x68\x6f\156\145") {
            goto cj;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($rv))) {
            goto kl;
        }
        goto nD;
        cj:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($rv))) {
            goto ib;
        }
        $pS = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        ib:
        goto nD;
        kl:
        $pS = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        nD:
        goto DT;
        Wz:
        $pS = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        goto DT;
        eZ:
        $pS = MoMessages::showMessage(MoMessages::PLEASE_VALIDATE);
        DT:
        return $pS;
    }
    public function unset_sessionVariable($yh)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto EB;
        }
        $this->unset_otp_session_variables();
        EB:
        return $yh;
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto j9;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        j9:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Ws;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        Ws:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge(sanitize_text_field($od["\x6f\164\160\124\171\x70\145"]), null, sanitize_text_field($od["\x6f\164\160\137\164\x6f\153\145\156"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, sanitize_text_field($od["\x6f\x74\160\124\171\160\145"]))) {
            goto cd;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto hK;
        cd:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        hK:
    }
    private function checkIntegrity($od)
    {
        if ("\x70\x68\157\x6e\145" === $od["\157\164\160\124\171\160\x65"]) {
            goto sI;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\165\163\145\162\137\145\155\x61\x69\154"]))) {
            goto MO;
        }
        goto wO;
        sI:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\165\163\145\x72\137\160\x68\157\156\145"]))) {
            goto oL;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        oL:
        goto wO;
        MO:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        wO:
    }
    public function miniorange_register_forminator_script()
    {
        wp_register_script("\x6d\x6f\146\157\x72\x6d\151\156\x61\x74\x6f\162", MOV_URL . "\x69\156\x63\x6c\165\144\145\x73\x2f\x6a\163\57\155\x6f\146\x6f\x72\x6d\151\156\141\x74\157\162\56\155\151\156\x2e\152\163", array("\x6a\x71\x75\145\162\171"), MOV_VERSION, false);
        wp_localize_script("\x6d\x6f\146\157\162\x6d\151\x6e\141\164\x6f\x72", "\x6d\157\x66\x6f\162\x6d\x69\156\x61\164\x6f\162", array("\163\151\164\145\125\x52\x4c" => wp_ajax_url(), "\157\164\x70\x54\171\x70\145" => $this->ajax_processing_fields(), "\x67\156\157\x6e\x63\x65" => wp_create_nonce($this->nonce), "\x6e\x6f\x6e\x63\x65\113\x65\171" => wp_create_nonce($this->nonce_key), "\x76\x6e\157\x6e\143\145" => wp_create_nonce($this->nonce), "\x62\165\164\x74\x6f\156\x74\x65\x78\164" => mo_($this->button_text), "\151\x6d\147\125\x52\x4c" => MOV_LOADER_URL, "\146\157\x72\155\104\145\x74\141\151\154\x73" => $this->form_details, "\146\x69\145\154\144\x54\x65\x78\164" => mo_("\x45\x6e\164\145\162\40\x4f\x54\x50\x20\x68\x65\162\145"), "\166\x61\154\151\x64\141\x74\145\x64" => $this->getSessionDetails(), "\x67\141\143\x74\151\157\156" => $this->generate_otp_action, "\166\141\143\x74\151\157\156" => $this->validate_otp_action));
        wp_enqueue_script("\155\157\x66\x6f\162\x6d\x69\x6e\x61\164\x6f\162");
    }
    private function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto uS;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        uS:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ($this->otp_type === $this->type_phone_tag) {
            goto Af;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto OS;
        Af:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        OS:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\145\162\x5f\x65\155\141\x69\x6c", $od)) {
            goto Kh;
        }
        MoUtility::initialize_transaction($this->form_session_var);
        $this->setSessionAndStartOTPVerification($od["\165\163\x65\x72\x5f\145\x6d\141\151\x6c"], $od["\x75\163\145\162\137\145\155\x61\151\x6c"], null, VerificationType::EMAIL);
        goto pr;
        Kh:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        pr:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\x65\162\137\x70\x68\x6f\x6e\x65", $od)) {
            goto Ce;
        }
        MoUtility::initialize_transaction($this->form_session_var);
        $this->setSessionAndStartOTPVerification(trim($od["\165\163\x65\x72\137\x70\150\157\x6e\145"]), null, trim($od["\x75\x73\x65\162\137\160\x68\x6f\156\x65"]), VerificationType::PHONE);
        goto BB;
        Ce:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        BB:
    }
    private function setSessionAndStartOTPVerification($hp, $G6, $VG, $CY)
    {
        SessionUtils::add_email_or_phone_verified($this->form_session_var, $hp, $CY);
        $this->send_challenge('', $G6, null, $VG, $CY);
    }
    private function processOTPEntered($zT)
    {
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, $zT);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto aH;
        }
        $zT = new WP_Error("\111\x4e\x56\x41\x4c\x49\x44\137\117\124\x50", MoUtility::get_invalid_otp_method());
        aH:
        return $zT;
    }
    private function checkIfOtpVerificationStarted($zT)
    {
        return SessionUtils::is_otp_initialized($this->form_session_var) ? $zT : new WP_Error("\x45\x4e\x54\105\x52\x5f\126\x45\122\x49\x46\x59\137\103\117\104\x45", MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
    }
    private function processEmail($zT)
    {
        return SessionUtils::is_email_verified_match($this->form_session_var, $zT) ? $zT : new WP_Error("\105\x4d\101\111\114\137\115\x49\x53\115\101\x54\103\x48", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
    }
    private function processPhone($zT)
    {
        return SessionUtils::is_phone_verified_match($this->form_session_var, $zT) ? $zT : new WP_Error("\x50\x48\117\116\x45\x5f\x4d\x49\123\115\101\x54\x43\110", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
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
        if (!($this->is_form_enabled && $this->otp_type === $this->type_phone_tag)) {
            goto PT;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        PT:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto C_;
        }
        return;
        C_:
        if (!(!array_key_exists("\146\157\x72\x6d\x69\156\141\x74\x6f\x72\x5f\x66\x6f\x72\155", $_POST) || !check_admin_referer($this->admin_nonce))) {
            goto r0;
        }
        return;
        r0:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->is_form_enabled = $this->sanitize_form_post("\146\x6f\x72\x6d\x69\156\x61\164\157\x72\137\145\156\141\142\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\146\157\162\155\x69\x6e\x61\164\157\x72\137\145\156\x61\142\154\x65\x5f\164\171\x70\x65");
        $this->button_text = $this->sanitize_form_post("\x66\x6f\x72\155\x69\156\141\164\x6f\162\137\x62\x75\x74\x74\157\156\x5f\164\x65\x78\164");
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\146\157\x72\155\x69\x6e\141\164\157\x72\x5f\145\156\141\x62\154\145", $this->is_form_enabled);
        update_mo_option("\x66\x6f\162\155\151\x6e\141\164\157\x72\137\145\156\141\x62\154\145\137\x74\171\x70\145", $this->otp_type);
        update_mo_option("\x66\157\162\155\151\x6e\141\x74\157\162\x5f\142\x75\x74\164\157\x6e\x5f\x74\145\x78\164", $this->button_text);
        update_mo_option("\x66\x6f\162\x6d\x69\x6e\x61\164\157\162\x5f\146\157\x72\x6d\163", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        foreach (array_filter($od["\146\157\162\155\151\x6e\x61\164\157\162\x5f\x66\157\x72\155"]["\146\157\162\155"]) as $j1 => $no) {
            $j1 = sanitize_text_field($j1);
            $form[sanitize_text_field($no)] = array("\145\x6d\x61\151\x6c\153\145\x79" => sanitize_text_field($od["\x66\157\162\155\x69\156\x61\164\157\162\x5f\146\157\x72\x6d"]["\145\x6d\141\x69\154\153\145\x79"][$j1]), "\x70\150\x6f\x6e\145\x6b\145\171" => sanitize_text_field($od["\x66\157\x72\x6d\x69\156\x61\164\x6f\162\x5f\x66\157\x72\x6d"]["\160\x68\x6f\x6e\x65\x6b\145\x79"][$j1]), "\x70\x68\157\x6e\x65\x5f\163\150\157\x77" => sanitize_text_field($od["\x66\157\162\x6d\151\x6e\141\164\x6f\162\x5f\x66\x6f\x72\155"]["\160\150\157\x6e\145\x6b\145\x79"][$j1]), "\x65\155\141\151\154\137\163\x68\157\x77" => sanitize_text_field($od["\x66\157\162\155\151\156\141\x74\157\x72\x5f\146\157\x72\x6d"]["\145\x6d\x61\x69\x6c\153\145\171"][$j1]));
            i3:
        }
        MH:
        return $form;
    }
}
nP:
