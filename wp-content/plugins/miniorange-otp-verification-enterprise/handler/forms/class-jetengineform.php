<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\x53\120\x41\x54\110")) {
    goto IM;
}
exit;
IM:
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
if (class_exists("\x4a\x65\164\105\x6e\x67\x69\x6e\145\106\x6f\162\x6d")) {
    goto uM;
}
class JetEngineForm extends FormHandler implements IFormHandler
{
    use Instance;
    public $error_message;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::JETENGINEFORM;
        $this->phone_form_id = array();
        $this->form_key = "\x4a\105\124\x45\116\x47\x49\116\x45\x46\x4f\122\115";
        $this->type_phone_tag = "\155\157\137\x6a\x65\x74\x65\x6e\147\x69\156\145\x66\157\x72\x6d\x5f\x70\150\157\x6e\x65\x5f\x65\x6e\x61\x62\x6c\145";
        $this->type_email_tag = "\x6d\x6f\x5f\x6a\145\x74\x65\156\147\x69\x6e\x65\146\157\x72\x6d\137\x65\x6d\141\151\x6c\137\145\x6e\x61\x62\x6c\145";
        $this->type_both_tag = "\155\x6f\137\x6a\x65\x74\145\156\x67\x69\x6e\145\146\157\x72\x6d\x5f\142\x6f\164\150\137\145\156\x61\x62\x6c\145";
        $this->form_name = mo_("\x4a\x65\x74\x20\x45\x6e\147\x69\156\x65\40\106\x6f\162\155\163");
        $this->is_form_enabled = get_mo_option("\x6a\145\x74\x65\x6e\147\151\156\x65\146\157\162\155\x5f\x65\x6e\141\142\154\145");
        $this->button_text = get_mo_option("\152\x65\164\x65\156\147\x69\156\145\x66\x6f\x72\155\163\137\x62\x75\x74\x74\157\156\137\x74\145\170\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\123\x65\156\144\40\x4f\124\x50");
        $this->generate_otp_action = "\x6d\x69\x6e\151\x6f\162\141\156\x67\145\x2d\152\x65\x74\145\156\x67\151\x6e\145\146\x6f\x72\155\x2d\x73\145\156\x64\x2d\x6f\x74\160";
        $this->validate_otp_action = "\x6d\x69\x6e\x69\157\162\x61\x6e\147\145\55\152\145\164\145\156\x67\x69\156\145\146\x6f\x72\x6d\x2d\166\x65\162\x69\x66\171\x2d\x63\x6f\x64\145";
        $this->form_documents = MoFormDocs::JETENGINE_FORM_LINK;
        $this->error_message = '';
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x6a\x65\x74\x65\156\x67\x69\x6e\145\x66\x6f\162\155\137\x65\x6e\x61\142\154\145\x5f\x74\x79\x70\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\152\x65\x74\x65\x6e\147\x69\x6e\x65\x66\x6f\162\x6d\137\146\157\x72\x6d\163"));
        if (!empty($this->form_details)) {
            goto my;
        }
        return;
        my:
        if (!($this->otp_type === $this->type_phone_tag || $this->otp_type === $this->type_both_tag)) {
            goto eO;
        }
        foreach ($this->form_details as $j1 => $no) {
            $this->form_id = $j1;
            array_push($this->phone_form_id, "\x23\152\145\x74\x65\x6e\x67\x69\156\145\146\x6f\x72\x6d\x73\x2d" . $j1 . "\x2d\146\151\x65\x6c\144\x5f" . $no["\160\150\x6f\156\145\x6b\x65\171"]);
            vV:
        }
        Wu:
        eO:
        add_action("\167\160\x5f\x65\x6e\x71\x75\x65\x75\x65\x5f\163\143\x72\x69\x70\x74\x73", array($this, "\155\157\x5f\x65\156\161\165\x65\165\145\x5f\x6a\x65\x74\145\x6e\147\151\156\x65\x66\x6f\x72\x6d\x73"));
        add_action("\152\145\x74\x2d\145\x6e\x67\x69\156\145\57\x66\157\x72\155\x73\57\150\141\156\x64\x6c\145\x72\x2f\142\x65\146\157\x72\145\x2d\x73\145\x6e\x64", array($this, "\166\x61\x6c\151\x64\141\164\145\146\157\x72\x6d"), 1, 1);
        add_filter("\x6a\145\x74\x2d\145\156\147\x69\156\145\x2f\x66\157\162\x6d\x73\x2f\x68\141\x6e\144\154\x65\162\57\161\x75\145\x72\171\55\x61\x72\147\x73", array($this, "\163\145\x74\145\162\x72\x6f\162\163"), 1, 3);
        add_action("\x6a\x65\164\x2d\145\x6e\x67\x69\x6e\x65\x2f\x66\x6f\x72\155\x73\x2f\x68\141\x6e\x64\x6c\145\162\x2f\x61\146\164\x65\x72\55\163\145\x6e\144", array($this, "\165\x6e\163\x65\x74\137\x6f\x74\160\137\163\145\x73\x73\151\157\156\x5f\x76\141\x72\151\141\142\x6c\145\163"));
        add_action("\167\160\137\141\x6a\x61\170\137{$this->generate_otp_action}", array($this, "\155\157\137\163\x65\x6e\144\137\x6f\164\x70"));
        add_action("\167\160\x5f\x61\x6a\x61\170\x5f\x6e\x6f\x70\162\151\166\137{$this->generate_otp_action}", array($this, "\x6d\x6f\137\x73\x65\156\x64\137\157\164\x70"));
        add_action("\167\x70\x5f\x61\x6a\x61\170\137{$this->validate_otp_action}", array($this, "\x70\x72\x6f\x63\145\x73\163\x46\157\162\x6d\x41\x6e\144\x56\141\154\x69\144\141\164\145\117\124\x50"));
        add_action("\167\160\137\141\x6a\x61\x78\x5f\x6e\157\160\x72\x69\x76\x5f{$this->validate_otp_action}", array($this, "\160\x72\x6f\x63\x65\x73\x73\106\157\x72\155\x41\x6e\144\126\141\x6c\151\x64\x61\x74\x65\117\x54\120"));
        add_action("\167\160\x5f\x61\152\141\x78\x5f\x6d\x6f\x5f\152\x65\164\x5f\143\150\145\x63\x6b\137\146\151\145\x6c\x64", array($this, "\x63\150\145\x63\x6b\x46\x69\145\x6c\144\x49\156\x74\x65\x67\x72\x69\x74\x79"));
        add_action("\x77\x70\x5f\141\x6a\x61\170\x5f\x6e\x6f\x70\162\x69\x76\x5f\155\157\x5f\x6a\145\x74\137\x63\x68\x65\x63\x6b\x5f\x66\x69\x65\154\144", array($this, "\x63\x68\x65\143\x6b\x46\x69\145\x6c\144\x49\x6e\164\x65\x67\x72\x69\164\171"));
    }
    public function seterrors($bS, $NE, $form)
    {
        $bS["\163\x74\141\164\x75\x73"] = $this->error_message;
        return $bS;
    }
    public function validateform($form)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $Cx = $this->form_id;
        $lK = $this->form_details[$Cx];
        if (array_key_exists($Cx, $this->form_details)) {
            goto Rq;
        }
        return;
        Rq:
        if (!($this->otp_type === $this->type_email_tag)) {
            goto MC;
        }
        $this->processEmail($lK, $form, $Cx, $od);
        MC:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto KJ;
        }
        $this->processPhone($lK, $form, $Cx, $od);
        KJ:
        if (empty($this->error_message)) {
            goto uK;
        }
        remove_action("\152\145\x74\55\x65\x6e\147\x69\x6e\x65\57\x66\157\162\x6d\163\x2f\142\x6f\x6f\153\151\156\147\57\x6e\157\x74\x69\x66\151\143\141\164\x69\157\x6e\x2f\162\x65\x67\151\x73\164\145\x72\137\165\x73\x65\x72", "\162\145\147\151\163\164\145\x72\x5f\x75\x73\x65\x72");
        uK:
    }
    public function mo_enqueue_jetengineforms()
    {
        wp_register_script("\155\x6f\152\x65\164\x65\x6e\147\x69\x6e\145\146\x6f\x72\x6d\x73", MOV_URL . "\151\x6e\143\x6c\x75\x64\145\163\x2f\152\163\57\x6d\157\x6a\145\x74\145\156\x67\x69\156\145\146\157\162\155\x73\56\155\x69\156\x2e\x6a\x73", array("\152\161\165\x65\x72\171"), MOV_VERSION, false);
        wp_localize_script("\155\157\152\145\x74\x65\156\x67\x69\x6e\145\146\x6f\x72\x6d\x73", "\155\157\x6a\x65\164\x65\x6e\x67\x69\156\145\146\157\162\155\x73", array("\163\x69\x74\x65\125\x52\x4c" => wp_ajax_url(), "\157\x74\160\124\171\160\145" => $this->ajax_processing_fields(), "\146\x6f\162\155\x44\x65\x74\x61\151\154\163" => $this->form_details, "\142\165\164\x74\157\x6e\x74\x65\x78\x74" => $this->button_text, "\166\x61\x6c\151\x64\x61\164\145\x64" => $this->getSessionDetails(), "\151\x6d\147\x55\x52\x4c" => MOV_LOADER_URL, "\x66\x69\145\154\144\x54\x65\170\x74" => mo_("\105\x6e\164\145\162\x20\x4f\124\x50\40\x68\145\162\145"), "\x67\156\x6f\x6e\143\145" => wp_create_nonce($this->nonce), "\156\x6f\156\143\145\113\x65\171" => wp_create_nonce($this->nonce_key), "\x76\156\x6f\156\143\145" => wp_create_nonce($this->nonce), "\147\x61\x63\164\x69\x6f\x6e" => $this->generate_otp_action, "\x76\x61\x63\164\x69\157\156" => $this->validate_otp_action, "\143\x61\x63\164\151\x6f\156" => "\155\x6f\137\152\x65\x74\137\x63\x68\x65\x63\x6b\x5f\x66\151\x65\154\144"));
        wp_enqueue_script("\155\x6f\x6a\x65\x74\x65\156\x67\x69\156\145\x66\157\162\155\163");
    }
    public function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto nB;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        nB:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ("\x6d\x6f\x5f\152\x65\x74\x65\x6e\147\151\156\x65\x66\x6f\x72\x6d\x5f" . $od["\157\x74\160\124\171\160\x65"] . "\137\x65\x6e\141\142\x6c\x65" === $this->type_phone_tag) {
            goto Xe;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto gJ;
        Xe:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        gJ:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\x65\x72\x5f\145\x6d\141\151\154", $od)) {
            goto D3;
        }
        SessionUtils::add_email_verified($this->form_session_var, $od["\165\x73\x65\162\x5f\145\x6d\x61\151\x6c"]);
        $this->send_challenge('', $od["\165\x73\x65\162\x5f\145\x6d\141\151\154"], null, null, VerificationType::EMAIL);
        goto rX;
        D3:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        rX:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\162\137\x70\150\x6f\x6e\145", $od)) {
            goto Td;
        }
        SessionUtils::add_phone_verified($this->form_session_var, $od["\165\x73\145\162\137\160\150\x6f\156\145"]);
        $this->send_challenge('', null, null, $od["\165\x73\145\162\137\160\150\x6f\156\x65"], VerificationType::PHONE);
        goto YW;
        Td:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        YW:
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto cs;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        cs:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto A7;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        A7:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge($od["\157\x74\x70\x54\171\160\145"], null, $od["\157\164\x70\x5f\164\157\153\145\x6e"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $od["\x6f\x74\160\124\171\x70\x65"])) {
            goto Q3;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto r3;
        Q3:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        r3:
    }
    private function checkIntegrity($od)
    {
        if ("\x70\150\x6f\x6e\145" === $od["\x6f\x74\x70\x54\171\160\x65"]) {
            goto oX;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\x75\163\x65\x72\137\145\155\x61\151\154"])) {
            goto Oo;
        }
        goto Lm;
        oX:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x75\x73\x65\162\x5f\x70\x68\157\156\x65"])) {
            goto x_;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        x_:
        goto Lm;
        Oo:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        Lm:
    }
    public function checkFieldIntegrity()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto TF;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        TF:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ("\160\150\x6f\x6e\145" === $od["\x6f\x74\160\124\x79\x70\x65"]) {
            goto aN;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\x75\163\x65\162\x5f\x65\x6d\x61\151\154"])) {
            goto Uk;
        }
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        goto kV;
        aN:
        if (!SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x75\x73\145\162\x5f\x70\150\x6f\x6e\145"])) {
            goto CB;
        }
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        goto mm;
        CB:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        mm:
        goto kV;
        Uk:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        kV:
    }
    private function processEmail($lK, $form, $Cx, $od)
    {
        $W5 = $od[$lK["\145\155\x61\151\154\x6b\x65\171"]];
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto zs;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $rv)) {
            goto La;
        }
        goto ih;
        zs:
        $this->error_message = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        $form->redirect(array("\x73\x74\x61\x74\x75\x73" => "\146\141\x69\154\x65\144"));
        goto ih;
        La:
        $this->error_message = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        $form->redirect(array("\x73\164\x61\164\165\163" => "\x66\141\151\x6c\145\144"));
        ih:
    }
    private function processPhone($lK, $form, $Cx, $od)
    {
        $rv = $od[$lK["\x70\150\x6f\156\145\x6b\x65\x79"]];
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto MG;
        }
        if (!SessionUtils::is_phone_verified_match($this->form_session_var, $rv)) {
            goto CK;
        }
        goto x8;
        MG:
        $this->error_message = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        $form->redirect(array("\x73\164\141\x74\x75\163" => "\x66\141\151\x6c\145\x64"));
        goto x8;
        CK:
        $this->error_message = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        $form->redirect(array("\163\164\141\x74\165\x73" => "\146\x61\x69\x6c\145\x64"));
        x8:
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
            goto i5;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        i5:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto JE;
        }
        return;
        JE:
        if (!(!array_key_exists("\152\x65\x74\145\156\x67\x69\156\145\x66\157\162\155\x5f\146\x6f\162\155", $_POST) || !check_admin_referer($this->admin_nonce))) {
            goto Er;
        }
        return;
        Er:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\152\x65\164\x65\x6e\147\x69\156\x65\x66\x6f\162\155\137\145\x6e\141\x62\154\145");
        $this->otp_type = $this->sanitize_form_post("\x6a\x65\x74\x65\156\x67\x69\156\x65\x66\157\x72\x6d\137\145\x6e\141\142\154\145\x5f\x74\171\160\145");
        $this->button_text = $this->sanitize_form_post("\152\145\x74\145\156\x67\x69\156\145\146\x6f\162\x6d\163\137\x62\165\164\x74\157\x6e\137\164\145\170\x74");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\x6a\x65\x74\x65\x6e\x67\x69\156\x65\x66\157\162\155\x5f\145\x6e\141\142\154\x65", $this->is_form_enabled);
        update_mo_option("\x6a\x65\164\145\x6e\147\x69\156\145\x66\157\162\155\x5f\x65\156\x61\142\x6c\x65\137\x74\x79\160\145", $this->otp_type);
        update_mo_option("\x6a\x65\164\x65\156\x67\x69\x6e\145\x66\157\x72\x6d\x73\137\142\x75\x74\164\x6f\x6e\x5f\x74\145\170\164", $this->button_text);
        update_mo_option("\x6a\x65\164\145\x6e\147\151\x6e\x65\146\x6f\162\155\x5f\x66\157\162\155\x73", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        foreach (array_filter($od["\x6a\x65\x74\x65\156\147\x69\x6e\145\x66\157\162\155\137\146\x6f\162\x6d"]["\x66\157\162\155"]) as $j1 => $no) {
            $form[$no] = array("\x65\155\x61\x69\154\x6b\x65\171" => $od["\152\x65\164\x65\156\147\x69\156\x65\x66\x6f\162\x6d\137\146\157\162\155"]["\145\155\141\151\x6c\x6b\145\171"][$j1], "\x70\150\157\156\145\x6b\145\171" => $od["\152\x65\164\x65\156\147\x69\x6e\145\146\x6f\x72\x6d\137\146\x6f\x72\x6d"]["\x70\150\157\x6e\x65\x6b\x65\x79"][$j1], "\160\150\x6f\156\x65\x5f\x73\150\157\x77" => $od["\152\x65\x74\x65\156\x67\x69\x6e\145\x66\x6f\162\x6d\x5f\146\x6f\162\x6d"]["\160\x68\157\x6e\145\x6b\145\x79"][$j1], "\145\155\x61\x69\x6c\137\163\x68\157\167" => $od["\152\145\x74\x65\x6e\x67\151\156\x65\x66\x6f\x72\x6d\137\146\157\x72\155"]["\145\x6d\141\x69\154\153\x65\171"][$j1]);
            rG:
        }
        hq:
        return $form;
    }
}
uM:
