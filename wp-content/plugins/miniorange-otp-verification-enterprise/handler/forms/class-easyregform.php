<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\120\101\x54\110")) {
    goto qp;
}
exit;
qp:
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
if (class_exists("\105\x61\x73\x79\122\x65\x67\106\x6f\x72\155")) {
    goto t4;
}
class EasyRegForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::EASY_REG_FORM;
        $this->type_phone_tag = "\155\157\137\x65\x61\163\x79\x72\x65\147\137\x70\x68\157\156\x65\x5f\145\x6e\x61\142\x6c\145";
        $this->type_email_tag = "\155\157\137\x65\141\163\x79\x72\x65\x67\137\145\x6d\141\x69\x6c\x5f\x65\x6e\x61\142\154\145";
        $this->form_key = "\105\101\x53\131\x5f\x52\x45\107\137\x46\x4f\x52\x4d";
        $this->form_name = mo_("\x45\141\163\171\40\122\x65\147\151\163\x74\162\x61\164\x69\157\x6e\x20\106\x6f\162\155\x73");
        $this->is_form_enabled = get_mo_option("\145\x61\163\x79\x72\x65\147\x5f\x65\156\141\x62\x6c\145");
        $this->button_text = get_mo_option("\145\x61\x73\171\162\x65\x67\137\x62\x75\164\164\x6f\156\x5f\164\x65\x78\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\154\151\143\153\x20\x48\145\x72\x65\x20\164\x6f\40\x73\145\156\144\x20\117\x54\120");
        $this->phone_form_id = array();
        $this->generate_otp_action = "\x6d\151\156\x69\x6f\162\x61\156\x67\145\137\x65\141\x73\x79\x72\x65\x67\137\x67\x65\x6e\145\x72\141\x74\145\137\157\164\160";
        $this->validate_otp_action = "\155\x69\x6e\151\157\x72\x61\156\147\145\x5f\x65\x61\163\171\162\x65\147\x5f\x76\x65\162\x69\x66\x79\x5f\x6f\x74\160";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\145\x61\163\x79\x72\145\147\137\145\x6e\141\142\x6c\145\137\x74\x79\x70\145");
        $this->form_details = maybe_unserialize(get_mo_option("\145\141\x73\x79\162\x65\x67\137\x66\157\162\x6d\163"));
        if (!empty($this->form_details)) {
            goto AG;
        }
        return;
        AG:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\56\166\x65\162\151\146\171\137\x70\150\157\156\x65");
            zC:
        }
        ST:
        add_action("\167\160\x5f\141\x6a\x61\170\137{$this->generate_otp_action}", array($this, "\163\164\141\162\x74\117\164\160\126\x65\162\151\146\x69\x63\x61\164\151\x6f\x6e\x50\162\x6f\x63\145\163\x73"));
        add_action("\x77\x70\137\141\152\141\170\137\156\157\160\162\151\166\137{$this->generate_otp_action}", array($this, "\163\164\141\x72\164\x4f\164\160\x56\x65\x72\x69\146\x69\143\x61\164\151\x6f\x6e\x50\x72\157\143\145\163\163"));
        add_action("\x65\162\146\x5f\162\145\x67\x69\x73\x74\145\162\x5f\x66\162\x6f\156\164\x5f\163\x63\162\x69\160\164\x73", array($this, "\155\151\x6e\x69\157\x72\x61\156\147\145\x5f\x72\145\147\151\x73\x74\x65\x72\x5f\x65\141\x73\x79\x72\145\x67\137\x73\x63\x72\x69\160\x74"));
        if (!(isset($_POST["\141\x63\164\x69\x6f\156"]) && $_POST["\141\x63\x74\x69\x6f\156"] === "\145\x72\x66\137\x73\165\142\x6d\151\164\137\x66\157\162\x6d")) {
            goto KD;
        }
        if (!empty($this->errors)) {
            goto M_;
        }
        $this->unset_otp_session_variables();
        return false;
        goto HJ;
        M_:
        return true;
        HJ:
        KD:
        add_action("\167\160\x5f\x61\x6a\141\170\x5f{$this->validate_otp_action}", array($this, "\160\x72\x6f\x63\x65\163\x73\x46\x6f\x72\x6d\x41\156\144\126\x61\x6c\x69\x64\141\164\145\117\124\120"));
        add_action("\x77\160\137\x61\x6a\141\170\x5f\156\157\x70\x72\x69\x76\137{$this->validate_otp_action}", array($this, "\x70\162\x6f\143\145\x73\x73\106\x6f\162\x6d\x41\x6e\144\126\141\x6c\x69\144\141\164\145\x4f\124\x50"));
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto h1;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        h1:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto z9;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE), MoConstants::ERROR_JSON_TYPE));
        z9:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge($this->get_verification_type(), null, $od["\157\164\160\x5f\164\x6f\153\145\x6e"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto gn;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto wt;
        gn:
        if (!($this->get_verification_type() === VerificationType::PHONE)) {
            goto jc;
        }
        SessionUtils::add_phone_submitted($this->form_session_var, $od["\x75\163\x65\162\x5f\x70\150\x6f\x6e\x65"]);
        jc:
        if (!($this->get_verification_type() === VerificationType::EMAIL)) {
            goto kC;
        }
        SessionUtils::add_email_submitted($this->form_session_var, $od["\x75\x73\x65\162\137\x65\155\x61\151\154"]);
        kC:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, "\163\165\143\x63\145\163\163\x31"));
        wt:
    }
    private function checkIntegrity($od)
    {
        if (!($this->get_verification_type() === VerificationType::PHONE)) {
            goto yS;
        }
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\165\163\145\162\137\160\x68\157\x6e\145"])) {
            goto rW;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        rW:
        yS:
        if (!($this->get_verification_type() === VerificationType::EMAIL)) {
            goto YU;
        }
        if (SessionUtils::is_email_verified_match($this->form_session_var, $od["\x75\163\145\162\x5f\145\155\141\x69\154"])) {
            goto bt;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        bt:
        YU:
    }
    public function unset_sessionVariable($yh)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto z5;
        }
        $this->unset_otp_session_variables();
        z5:
        return $yh;
    }
    public function miniorange_register_easyreg_script()
    {
        wp_register_script("\x6d\x6f\145\x61\x73\x79\162\x65\147", MOV_URL . "\x69\156\x63\x6c\165\x64\x65\x73\x2f\x6a\x73\57\x6d\157\x65\x61\x73\171\x72\145\x67\x2e\x6d\151\156\56\x6a\x73", array("\x6a\161\165\145\x72\171"), MOV_VERSION, false);
        wp_localize_script("\x6d\157\145\x61\163\171\x72\145\x67", "\x6d\x6f\145\x61\163\x79\x72\145\147", array("\x73\151\164\145\x55\122\x4c" => wp_ajax_url(), "\157\164\160\x54\x79\160\145" => $this->otp_type, "\146\157\162\x6d\x6b\x65\x79" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x70\150\157\156\145\153\x65\x79" : "\x65\155\x61\151\x6c\x6b\x65\x79", "\x6e\157\x6e\x63\x65" => wp_create_nonce($this->_nonce), "\142\x75\x74\164\157\156\x74\145\170\164" => mo_($this->button_text), "\x66\x69\145\x6c\144\x49\x44" => $this->otp_type === $this->type_phone_tag ? "\x76\x65\x72\x69\146\171\137\x70\150\157\156\x65" : "\166\145\x72\151\x66\x79\x5f\145\155\x61\x69\154", "\x69\155\x67\125\x52\114" => MOV_LOADER_URL, "\x66\x6f\x72\x6d\x73" => $this->form_details, "\x67\x65\x6e\145\x72\141\164\x65\x55\122\x4c" => $this->generate_otp_action, "\x76\141\x63\x74\151\157\156" => $this->validate_otp_action));
        wp_enqueue_script("\155\157\145\141\x73\x79\162\145\147");
    }
    public function startOtpVerificationProcess()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto da;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        da:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto wm;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto Yt;
        wm:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        Yt:
    }
    public function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\x72\137\145\x6d\x61\x69\154", $od)) {
            goto F5;
        }
        SessionUtils::add_email_verified($this->form_session_var, $od["\x75\x73\x65\x72\x5f\145\155\x61\x69\x6c"]);
        $this->send_challenge('', $od["\165\163\x65\x72\137\x65\155\x61\x69\154"], null, null, VerificationType::EMAIL);
        goto n4;
        F5:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        n4:
    }
    public function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\145\x72\137\160\x68\x6f\156\145", $od)) {
            goto Uc;
        }
        SessionUtils::add_phone_verified($this->form_session_var, $od["\165\163\x65\x72\x5f\160\150\x6f\x6e\145"]);
        $this->send_challenge('', null, null, $od["\165\163\145\x72\137\160\150\x6f\156\x65"], VerificationType::PHONE);
        goto BM;
        Uc:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        BM:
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
        SessionUtils::unset_session(array($this->form_session_var, $this->tx_session_id));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto ea;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        ea:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Rx;
        }
        return;
        Rx:
        if (!(!array_key_exists("\x65\x61\x73\x79\x72\145\147\x5f\x66\157\x72\x6d", $_POST) || !check_admin_referer($this->admin_nonce))) {
            goto jv;
        }
        return;
        jv:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->is_form_enabled = $this->sanitize_form_post("\145\141\x73\171\162\x65\x67\137\145\156\x61\142\154\x65");
        $this->otp_type = $this->sanitize_form_post("\x65\x61\x73\x79\162\145\x67\x5f\x65\x6e\x61\x62\154\145\x5f\x74\x79\160\x65");
        $this->button_text = $this->sanitize_form_post("\145\141\x73\x79\x72\145\147\137\x62\x75\164\x74\x6f\156\x5f\164\145\x78\x74");
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\x65\x61\x73\x79\x72\145\x67\137\145\x6e\x61\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\145\x61\x73\x79\162\x65\147\x5f\145\156\141\142\x6c\145\x5f\164\171\160\x65", $this->otp_type);
        update_mo_option("\145\141\163\x79\x72\145\x67\x5f\142\x75\x74\x74\157\156\137\164\x65\x78\164", $this->button_text);
        update_mo_option("\145\x61\x73\171\162\x65\x67\x5f\x66\x6f\162\x6d\163", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        foreach (array_filter($od["\x65\141\163\171\162\145\147\137\146\x6f\x72\x6d"]["\146\x6f\x72\155"]) as $j1 => $no) {
            $form[$no] = array("\145\155\x61\151\x6c\153\x65\x79" => $od["\x65\141\163\171\x72\145\x67\137\x66\157\162\x6d"]["\145\x6d\141\151\x6c\x6b\x65\171"][$j1], "\x70\x68\x6f\x6e\145\153\145\x79" => $od["\145\141\163\171\x72\x65\147\137\146\157\162\155"]["\160\x68\x6f\156\x65\153\x65\x79"][$j1], "\166\x65\x72\151\x66\x79\113\145\x79" => $od["\x65\x61\163\171\x72\x65\x67\137\146\x6f\x72\155"]["\x76\x65\162\x69\x66\171\x4b\145\171"][$j1], "\x70\150\x6f\156\x65\137\163\150\x6f\x77" => $od["\x65\141\163\x79\x72\x65\147\x5f\146\x6f\x72\155"]["\x70\x68\157\156\x65\x6b\x65\x79"][$j1], "\x65\155\141\x69\x6c\x5f\x73\150\x6f\167" => $od["\x65\x61\x73\x79\x72\x65\x67\x5f\146\x6f\x72\155"]["\x65\x6d\x61\x69\154\x6b\145\x79"][$j1], "\x76\x65\x72\x69\146\x79\137\x73\x68\x6f\x77" => $od["\x65\x61\x73\171\x72\x65\147\x5f\146\x6f\x72\x6d"]["\x76\145\162\151\x66\171\x4b\x65\171"][$j1]);
            v8:
        }
        r8:
        return $form;
    }
}
t4:
