<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\123\x50\101\x54\x48")) {
    goto Wr;
}
exit;
Wr:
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
if (class_exists("\x4d\x6f\x45\x6c\145\x6d\145\156\164\157\162\120\x72\x6f")) {
    goto AO;
}
class MoElementorPro extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::ELEMENTOR_PRO;
        $this->phone_form_id = array();
        $this->form_key = "\105\114\105\115\105\x4e\x54\x4f\x52\137\x50\122\117";
        $this->type_phone_tag = "\155\x6f\x5f\x65\154\145\x6d\145\x6e\164\x6f\x72\x70\x72\157\146\x6f\162\x6d\137\160\150\157\x6e\145\x5f\145\156\141\x62\x6c\x65";
        $this->type_email_tag = "\155\x6f\137\x65\x6c\145\x6d\145\156\x74\157\x72\x70\x72\x6f\146\157\162\155\x5f\145\155\x61\151\154\x5f\145\x6e\141\142\154\145";
        $this->type_both_tag = "\x6d\x6f\x5f\145\154\x65\x6d\x65\156\164\x6f\x72\x70\162\x6f\x66\x6f\162\155\x5f\x62\157\164\x68\x5f\145\156\141\x62\x6c\x65";
        $this->form_name = mo_("\105\x6c\x65\155\x65\x6e\x74\x6f\162\40\120\162\x6f\x20\106\157\162\155\163");
        $this->is_form_enabled = get_mo_option("\x65\154\x65\155\145\x6e\x74\157\162\160\162\x6f\146\157\162\155\137\x65\x6e\141\x62\x6c\145");
        $this->button_text = get_mo_option("\x65\x6c\x65\155\x65\x6e\x74\157\162\x70\162\157\146\x6f\x72\155\163\137\x62\x75\x74\164\x6f\x6e\x5f\x74\x65\x78\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\123\x65\156\144\40\x4f\x54\120");
        $this->verify_button_text = get_mo_option("\145\x6c\145\x6d\x65\156\164\x6f\x72\x70\162\x6f\146\157\x72\x6d\163\x5f\x76\145\162\x69\x66\x79\137\142\165\164\x74\x6f\x6e\137\x74\145\x78\164");
        $this->verify_button_text = !MoUtility::is_blank($this->verify_button_text) ? $this->verify_button_text : mo_("\x56\x65\162\151\146\x79\x20\x4f\124\x50");
        $this->enter_otp_text = get_mo_option("\x65\154\x65\x6d\x65\x6e\x74\x6f\x72\x70\162\157\146\157\162\x6d\x73\x5f\145\x6e\164\x65\x72\157\x74\160\137\146\x69\x65\x6c\144\x5f\164\x65\170\164");
        $this->enter_otp_text = !MoUtility::is_blank($this->enter_otp_text) ? $this->enter_otp_text : mo_("\105\156\x74\x65\x72\40\117\124\120\x20\110\x65\x72\x65");
        $this->generate_otp_action = "\x6d\x69\x6e\151\157\162\x61\156\x67\x65\55\145\154\145\155\x65\156\x74\x6f\162\160\x72\157\x66\157\162\x6d\55\x73\145\156\x64\55\157\x74\x70";
        $this->validate_otp_action = "\155\151\156\151\157\x72\141\x6e\x67\x65\x2d\x65\x6c\145\x6d\x65\156\164\157\162\x70\162\157\x66\x6f\162\155\x2d\x76\x65\162\151\146\171\55\143\x6f\144\x65";
        $this->form_documents = MoFormDocs::ELEMENTORPRO_FORMS_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\145\x6c\x65\155\145\156\164\157\162\x70\162\157\146\x6f\x72\155\137\145\x6e\141\142\x6c\x65\x5f\x74\171\x70\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\x65\154\x65\x6d\145\156\164\x6f\x72\160\x72\x6f\146\x6f\x72\x6d\137\146\157\162\x6d\163"));
        if (!empty($this->form_details)) {
            goto cG;
        }
        return;
        cG:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto IX;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\43" . $no["\x70\x68\x6f\x6e\145\x6b\x65\x79"]);
            br:
        }
        WH:
        IX:
        add_action("\x77\x70\137\145\x6e\161\x75\x65\x75\x65\137\x73\x63\x72\x69\x70\x74\x73", array($this, "\155\x6f\137\x65\x6e\161\165\145\x75\145\x5f\x65\x6c\145\155\x65\156\164\157\162\x70\x72\x6f\146\x6f\x72\155\x73"));
        add_action("\145\x6c\145\x6d\145\x6e\164\x6f\162\x5f\x70\x72\157\57\146\x6f\162\x6d\163\57\x76\141\x6c\151\144\141\164\151\157\x6e", array($this, "\166\141\x6c\x69\x64\x61\x74\x65\x66\x6f\162\x6d"), 99, 2);
        add_action("\145\154\145\155\x65\156\x74\157\x72\x5f\160\x72\x6f\x2f\146\x6f\162\155\163\x2f\156\x65\x77\x5f\x72\x65\143\157\162\144", array($this, "\165\x6e\163\x65\x74\137\x73\x65\x73\x73\x69\x6f\156\126\141\x72\x69\141\142\154\x65"), 1, 1);
        add_action("\x77\160\137\x61\x6a\141\170\137{$this->generate_otp_action}", array($this, "\x6d\x6f\137\163\145\156\x64\137\x6f\164\160"));
        add_action("\x77\x70\137\x61\x6a\141\x78\137\x6e\157\160\x72\151\x76\x5f{$this->generate_otp_action}", array($this, "\155\x6f\137\163\145\156\x64\x5f\157\x74\x70"));
        add_action("\x77\x70\137\x61\x6a\x61\x78\x5f{$this->validate_otp_action}", array($this, "\160\x72\157\143\x65\163\x73\x46\157\x72\155\x41\156\x64\x56\x61\x6c\151\x64\141\x74\x65\x4f\124\x50"));
        add_action("\x77\160\137\x61\x6a\x61\x78\x5f\156\x6f\x70\162\x69\166\x5f{$this->validate_otp_action}", array($this, "\x70\162\157\x63\x65\x73\163\106\157\162\155\x41\x6e\x64\126\x61\154\151\144\141\x74\x65\x4f\x54\x50"));
    }
    public function validateform($VX, $Hi)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        foreach (json_decode(get_post_meta($od["\x70\157\x73\x74\x5f\151\144"], "\137\x65\154\x65\155\x65\156\164\x6f\x72\137\x64\141\164\141")[0]) as $j1 => $no) {
            $oM = $VX->get("\x66\157\162\155\137\163\145\x74\x74\x69\x6e\147\163");
            $BV = $oM["\146\157\x72\155\137\151\144"];
            if (array_key_exists($BV, $this->form_details)) {
                goto fu;
            }
            goto de;
            fu:
            if ($this->otp_type === $this->type_phone_tag) {
                goto pS;
            }
            $W5 = $this->form_details[$BV]["\x65\x6d\x61\151\154\137\x73\x68\x6f\167"];
            $sP = $VX->get_field(array("\x69\x64" => $W5));
            $this->processEmail($sP, $W5, $Hi, $od);
            goto d2;
            pS:
            $W5 = $this->form_details[$BV]["\160\x68\x6f\x6e\145\x5f\x73\x68\x6f\167"];
            $sP = $VX->get_field(array("\x69\144" => $W5));
            $this->processPhone($sP, $W5, $Hi, $od);
            d2:
            de:
        }
        gr:
    }
    public function unset_sessionVariable($VX)
    {
        $this->unset_otp_session_variables();
    }
    public function mo_enqueue_elementorproforms()
    {
        wp_register_script("\x6d\x6f\145\154\145\155\145\x6e\x74\x6f\x72\x70\x72\157", MOV_URL . "\x69\156\143\154\165\x64\x65\x73\57\152\163\57\155\x6f\x65\154\145\x6d\145\156\164\157\162\x70\x72\157\x2e\155\x69\156\x2e\x6a\163", array("\x6a\x71\x75\145\162\x79"), MOV_VERSION, false);
        wp_localize_script("\155\x6f\x65\154\x65\x6d\145\x6e\x74\x6f\x72\160\162\x6f", "\155\x6f\x65\154\x65\x6d\x65\x6e\164\157\162\x70\x72\157", array("\x73\x69\164\145\125\122\114" => wp_ajax_url(), "\157\x74\160\x54\x79\160\x65" => $this->ajax_processing_fields(), "\x66\x6f\162\x6d\x44\145\x74\x61\x69\154\163" => $this->form_details, "\142\x75\x74\164\x6f\x6e\164\x65\x78\164" => mo_($this->button_text), "\146\x69\x65\x6c\x64\124\145\x78\x74" => mo_($this->enter_otp_text), "\166\x65\x72\151\x66\171\102\165\x74\x74\157\156\124\x65\x78\x74" => mo_($this->verify_button_text), "\x76\x61\x6c\x69\x64\141\164\x65\144" => $this->getSessionDetails(), "\151\x6d\x67\125\x52\x4c" => MOV_LOADER_URL, "\x67\156\x6f\x6e\143\145" => wp_create_nonce($this->nonce), "\156\157\x6e\143\x65\113\x65\x79" => wp_create_nonce($this->nonce_key), "\x76\156\x6f\156\x63\145" => wp_create_nonce($this->nonce), "\147\x61\x63\x74\x69\157\x6e" => $this->generate_otp_action, "\166\141\x63\x74\x69\157\x6e" => $this->validate_otp_action));
        wp_enqueue_script("\x6d\x6f\x65\x6c\x65\x6d\x65\x6e\x74\157\x72\x70\x72\157");
    }
    public function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto TS;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        TS:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ("\x6d\157\x5f\x65\x6c\x65\x6d\x65\x6e\164\x6f\162\x70\x72\157\x66\x6f\x72\x6d\x5f" . $od["\157\x74\160\x54\x79\160\x65"] . "\x5f\145\156\141\142\x6c\145" === $this->type_phone_tag) {
            goto om;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto nH;
        om:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        nH:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\x72\137\x65\155\141\x69\x6c", $od)) {
            goto Sy;
        }
        SessionUtils::add_email_verified($this->form_session_var, $od["\165\163\x65\162\x5f\145\155\x61\x69\x6c"]);
        $this->send_challenge('', $od["\x75\x73\x65\x72\x5f\x65\155\x61\x69\x6c"], null, null, VerificationType::EMAIL);
        goto II;
        Sy:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        II:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\x65\162\137\x70\x68\x6f\156\x65", $od)) {
            goto XH;
        }
        SessionUtils::add_phone_verified($this->form_session_var, $od["\x75\163\145\x72\x5f\x70\150\x6f\156\x65"]);
        $this->send_challenge('', null, null, $od["\165\x73\145\162\x5f\160\x68\x6f\156\x65"], VerificationType::PHONE);
        goto U0;
        XH:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        U0:
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Dx;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        Dx:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto mN;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        mN:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge($od["\x6f\164\160\124\171\x70\x65"], null, $od["\157\164\160\x5f\x74\157\153\145\x6e"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $od["\x6f\x74\x70\x54\171\160\x65"])) {
            goto ps;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto MW;
        ps:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        MW:
    }
    private function checkIntegrity($od)
    {
        if ("\160\x68\157\x6e\x65" === $od["\x6f\164\160\x54\171\x70\145"]) {
            goto wS;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\165\x73\145\x72\137\x65\x6d\141\x69\154"])) {
            goto fe;
        }
        goto ZL;
        wS:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\165\x73\145\x72\137\x70\150\x6f\x6e\145"])) {
            goto G3;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        G3:
        goto ZL;
        fe:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        ZL:
    }
    private function processEmail($sP, $W5, $Hi, $od)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto pK;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\x66\x6f\162\155\x5f\x66\x69\145\154\144\x73"][$W5])) {
            goto bu;
        }
        goto sh;
        pK:
        $Hi->add_error($sP[$W5]["\x69\x64"], MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
        goto sh;
        bu:
        $Hi->add_error($sP[$W5]["\151\x64"], MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        sh:
    }
    private function processPhone($sP, $W5, $Hi, $od)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto LJ;
        }
        if (!SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x66\x6f\x72\155\137\146\x69\x65\154\144\163"][$W5])) {
            goto OD;
        }
        goto tw;
        LJ:
        $Hi->add_error($sP[$W5]["\x69\144"], MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
        goto tw;
        OD:
        $Hi->add_error($sP[$W5]["\151\144"], MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        tw:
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
            goto qi;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        qi:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto AB;
        }
        return;
        AB:
        if (!(!array_key_exists("\145\154\145\x6d\x65\x6e\x74\x6f\162\160\162\x6f\146\x6f\x72\x6d\x5f\x66\x6f\x72\155", $_POST) || !check_admin_referer($this->admin_nonce))) {
            goto SY;
        }
        return;
        SY:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\145\x6c\145\155\145\x6e\164\157\x72\x70\x72\157\x66\x6f\162\x6d\x5f\x65\156\141\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\145\154\145\155\145\x6e\164\x6f\x72\160\162\157\146\x6f\x72\155\137\x65\156\141\x62\x6c\145\137\x74\171\x70\x65");
        $this->button_text = $this->sanitize_form_post("\145\x6c\x65\155\x65\156\164\x6f\162\160\x72\x6f\146\x6f\162\155\163\137\142\x75\x74\164\x6f\x6e\x5f\x74\x65\x78\164");
        $this->verify_button_text = $this->sanitize_form_post("\145\154\145\x6d\145\x6e\x74\157\162\160\162\x6f\146\157\x72\155\163\x5f\x76\145\162\151\x66\x79\137\142\x75\164\164\x6f\156\x5f\x74\145\170\x74");
        $this->enter_otp_text = $this->sanitize_form_post("\145\154\x65\155\x65\156\164\x6f\x72\x70\162\157\146\157\162\x6d\x73\x5f\x65\156\x74\145\162\157\x74\160\137\146\151\x65\x6c\x64\137\164\145\170\x74");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\x65\x6c\145\x6d\x65\x6e\164\157\x72\x70\162\157\146\x6f\162\x6d\137\x65\156\x61\x62\x6c\145", $this->is_form_enabled);
        update_mo_option("\x65\154\145\x6d\145\156\164\x6f\162\x70\x72\157\146\x6f\162\x6d\137\x65\x6e\x61\142\x6c\145\x5f\x74\171\x70\145", $this->otp_type);
        update_mo_option("\x65\154\145\x6d\145\156\x74\x6f\162\x70\x72\x6f\x66\157\x72\155\163\137\x62\x75\164\164\x6f\156\x5f\x74\145\x78\x74", $this->button_text);
        update_mo_option("\x65\x6c\x65\155\145\x6e\164\157\x72\x70\x72\x6f\x66\x6f\162\155\x73\137\x76\145\x72\151\146\x79\137\x62\x75\164\164\x6f\x6e\137\164\x65\x78\164", $this->verify_button_text);
        update_mo_option("\145\154\145\x6d\145\x6e\x74\157\x72\160\162\x6f\x66\x6f\x72\x6d\x73\137\x65\156\x74\145\162\157\x74\x70\137\x66\x69\145\x6c\144\x5f\x74\145\x78\164", $this->enter_otp_text);
        update_mo_option("\x65\154\145\x6d\x65\156\x74\157\x72\160\x72\157\146\157\x72\155\137\x66\x6f\162\x6d\x73", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        foreach (array_filter($od["\145\154\x65\155\145\x6e\164\x6f\162\160\x72\x6f\146\157\162\x6d\137\x66\x6f\162\x6d"]["\x66\x6f\x72\155"]) as $j1 => $no) {
            $form[$no] = array("\x65\x6d\x61\x69\154\x6b\x65\171" => "\x66\x6f\162\155\x2d\x66\151\x65\x6c\x64\x2d" . $od["\x65\x6c\145\155\x65\156\x74\x6f\162\160\x72\x6f\146\x6f\162\155\x5f\146\x6f\x72\x6d"]["\x65\x6d\141\151\x6c\153\145\x79"][$j1], "\x70\150\157\x6e\x65\x6b\x65\171" => "\146\x6f\x72\x6d\x2d\146\151\145\x6c\144\55" . $od["\x65\x6c\x65\155\145\156\x74\x6f\x72\x70\x72\x6f\x66\x6f\x72\x6d\x5f\146\x6f\162\x6d"]["\x70\150\157\156\145\153\145\171"][$j1], "\x70\150\157\156\x65\137\163\x68\x6f\167" => $od["\x65\154\x65\x6d\145\x6e\164\x6f\162\x70\x72\157\146\x6f\x72\x6d\x5f\x66\x6f\x72\x6d"]["\160\x68\157\x6e\145\x6b\x65\171"][$j1], "\x65\x6d\141\151\x6c\x5f\x73\150\x6f\167" => $od["\x65\154\x65\x6d\145\156\x74\x6f\x72\x70\162\157\x66\157\x72\x6d\137\x66\x6f\x72\155"]["\x65\x6d\141\x69\x6c\x6b\x65\x79"][$j1]);
            yK:
        }
        Qy:
        return $form;
    }
}
AO:
