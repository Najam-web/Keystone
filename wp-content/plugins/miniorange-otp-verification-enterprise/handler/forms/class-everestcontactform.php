<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\x50\x41\124\110")) {
    goto pL;
}
exit;
pL:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Objects\BaseMessages;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use WP_Error;
if (class_exists("\105\x76\x65\162\x65\x73\x74\x43\x6f\x6e\164\141\143\164\x46\157\x72\x6d")) {
    goto Bo;
}
class EverestContactForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::EVEREST_CONTACT;
        $this->type_phone_tag = "\x6d\157\137\x65\166\x65\x72\x65\x73\x74\137\x63\x6f\x6e\164\141\x63\164\x5f\160\x68\157\x6e\x65\137\x65\156\x61\142\x6c\x65";
        $this->type_email_tag = "\x6d\157\137\145\x76\145\x72\145\x73\x74\x5f\x63\x6f\156\164\141\143\x74\137\x65\x6d\x61\151\x6c\137\145\x6e\141\x62\154\145";
        $this->form_key = "\x45\126\x45\122\x45\123\124\137\103\117\116\x54\101\103\x54";
        $this->form_name = mo_("\105\166\x65\162\145\x73\164\x20\x43\x6f\x6e\x74\x61\x63\x74\40\106\x6f\x72\x6d");
        $this->is_form_enabled = get_mo_option("\145\166\x65\x72\x65\163\164\137\143\157\156\x74\141\x63\164\137\x65\x6e\x61\x62\154\x65");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::EVEREST_CONTACT_FORM_LINK;
        $this->generate_otp_action = "\x6d\151\156\151\157\x72\x61\x6e\x67\145\x5f\145\x76\145\x72\x65\163\x74\137\x63\157\156\164\141\x63\x74\137\x67\x65\156\x65\162\141\x74\145\137\157\164\160";
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\154\151\x63\153\x20\110\145\x72\x65\x20\164\157\x20\x73\145\x6e\144\x20\x4f\124\120");
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x65\x76\x65\x72\x65\163\164\x5f\143\x6f\x6e\x74\x61\x63\164\x5f\145\156\141\x62\x6c\145\137\x74\171\x70\145");
        $this->form_details = maybe_unserialize(get_mo_option("\145\166\145\x72\x65\163\x74\137\143\x6f\156\164\141\143\x74\x5f\146\x6f\x72\155\163"));
        $this->button_text = get_mo_option("\145\166\x65\162\145\163\164\137\143\x6f\156\x74\x61\x63\164\137\x62\165\164\x74\x6f\156\x5f\164\145\170\164");
        if (!empty($this->form_details)) {
            goto WE;
        }
        return;
        WE:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\x23\x65\x76\146\55" . $j1 . "\55\146\x69\145\154\x64\x5f" . $no["\x70\x68\157\x6e\145\x6b\145\171"]);
            It:
        }
        XA:
        add_filter("\145\x76\145\162\145\163\x74\137\146\157\162\155\163\x5f\160\x72\x6f\143\145\x73\x73\x5f\x69\156\x69\x74\151\x61\x6c\137\x65\162\x72\157\162\163", array($this, "\166\141\154\x69\144\141\x74\x65\x46\157\162\155"), 99, 2);
        add_filter("\x65\166\x65\x72\x65\x73\x74\137\x66\x6f\162\x6d\163\x5f\x70\162\x6f\143\145\x73\x73\x5f\x61\x66\164\145\162\x5f\x66\x69\x6c\x74\145\162", array($this, "\165\x6e\163\145\164\137\x73\145\x73\x73\x69\x6f\156\126\x61\x72\151\x61\142\154\145"), 99, 3);
        add_action("\x77\x70\137\141\152\141\170\137{$this->generate_otp_action}", array($this, "\163\145\156\x64\x5f\x6f\164\160"));
        add_action("\167\x70\137\x61\x6a\141\170\137\156\x6f\160\x72\151\x76\137{$this->generate_otp_action}", array($this, "\x73\x65\x6e\x64\x5f\x6f\164\160"));
        add_action("\x77\160\x5f\145\x6e\x71\x75\145\x75\x65\x5f\163\x63\x72\x69\x70\x74\163", array($this, "\x6d\x69\156\151\x6f\162\141\156\147\145\x5f\162\145\x67\x69\x73\164\145\x72\x5f\x65\x76\145\162\145\163\164\137\x63\157\x6e\164\141\x63\164\x5f\163\143\162\x69\x70\164"));
    }
    public function unset_sessionVariable($jA, $zT, $lK)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto oI;
        }
        $this->unset_otp_session_variables();
        oI:
        return $jA;
    }
    public function miniorange_register_everest_contact_script()
    {
        wp_register_script("\155\x6f\145\166\x65\162\x65\x73\x74\x63\x6f\x6e\164\141\143\x74", MOV_URL . "\151\156\143\x6c\165\x64\145\163\x2f\x6a\163\x2f\x6d\x6f\145\166\x65\162\x65\x73\164\143\x6f\156\164\141\143\x74\x2e\x6d\x69\x6e\x2e\x6a\163", array("\x6a\x71\165\x65\162\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\157\x65\166\x65\162\x65\163\x74\x63\157\156\x74\x61\x63\x74", "\x6d\157\x65\x76\x65\162\x65\163\164\143\x6f\x6e\164\141\x63\164", array("\x73\x69\164\x65\125\122\x4c" => wp_ajax_url(), "\157\164\x70\x54\x79\x70\x65" => $this->otp_type, "\146\157\162\x6d\153\x65\x79" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x70\150\157\x6e\145\153\x65\x79" : "\145\x6d\141\151\154\153\145\171", "\x6e\x6f\x6e\143\x65" => wp_create_nonce($this->nonce), "\142\165\x74\164\157\x6e\x74\145\170\x74" => mo_($this->button_text), "\x69\155\147\x55\122\114" => MOV_LOADER_URL, "\146\x6f\162\155\163" => $this->form_details, "\147\x65\156\145\x72\x61\164\145\x55\122\x4c" => $this->generate_otp_action));
        wp_enqueue_script("\x6d\157\x65\166\145\162\145\x73\164\x63\157\156\164\141\143\164");
    }
    public function send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto bQ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        bQ:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->validate_ajax_request();
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto Uz;
        }
        $this->process_email_and_start_otp_verification_process($od);
        goto wc;
        Uz:
        $this->process_phone_and_start_otp_verification_process($od);
        wc:
    }
    private function process_email_and_start_otp_verification_process($od)
    {
        if (!MoUtility::sanitize_check("\165\163\x65\162\137\145\155\x61\x69\x6c", $od)) {
            goto Qq;
        }
        $this->setSessionAndStartOTPVerification(sanitize_email($od["\x75\163\145\x72\137\145\x6d\141\151\154"]), sanitize_email($od["\165\x73\145\x72\x5f\145\x6d\141\151\154"]), null, VerificationType::EMAIL);
        goto a4;
        Qq:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        a4:
    }
    private function process_phone_and_start_otp_verification_process($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\x72\x5f\x70\x68\157\156\x65", $od)) {
            goto FQ;
        }
        $this->setSessionAndStartOTPVerification(trim(sanitize_text_field($od["\x75\163\x65\x72\x5f\160\150\157\156\x65"])), null, trim(sanitize_text_field($od["\x75\163\145\x72\x5f\x70\150\157\156\x65"])), VerificationType::PHONE);
        goto nS;
        FQ:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        nS:
    }
    private function setSessionAndStartOTPVerification($hp, $G6, $VG, $CY)
    {
        SessionUtils::add_email_or_phone_verified($this->form_session_var, $hp, $CY);
        $this->send_challenge('', $G6, null, $VG, $CY);
    }
    public function validateForm($errors, $lK)
    {
        $Cx = $lK["\x69\144"];
        if (empty($errors[$Cx]["\x68\145\x61\x64\x65\162"])) {
            goto o5;
        }
        return $errors;
        o5:
        if (!(isset($this->form_details) && !array_key_exists($Cx, $this->form_details))) {
            goto Ve;
        }
        return $errors;
        Ve:
        $lK = $this->form_details[$Cx];
        if (isset($_POST["\x5f\167\160\156\157\156\x63\145" . $Cx])) {
            goto Z6;
        }
        $errors[$Cx]["\x68\x65\141\144\145\x72"] = MoMessages::showMessage(BaseMessages::INVALID_OP);
        Z6:
        if (sanitize_key(wp_unslash($_POST["\x5f\167\x70\156\157\156\x63\145" . $Cx]), "\145\166\x65\162\x65\x73\x74\x2d\146\x6f\x72\155\163\x5f\x70\162\x6f\x63\x65\163\x73\137\x73\x75\x62\155\x69\164")) {
            goto iO;
        }
        $errors[$Cx]["\x68\145\141\144\x65\162"] = MoMessages::showMessage(BaseMessages::INVALID_OP);
        iO:
        $od = MoUtility::mo_sanitize_array($_POST);
        $errors = $this->checkIfOtpVerificationStarted($errors, $od);
        if (empty($errors[$Cx]["\x68\x65\141\144\145\x72"])) {
            goto s3;
        }
        return $errors;
        s3:
        if (isset($lK) && strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto yA;
        }
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto gZ;
        }
        goto qL;
        yA:
        $errors = $this->processEmail($od, $errors, $lK);
        goto qL;
        gZ:
        $errors = $this->processPhone($od, $errors, $lK);
        qL:
        if (!is_wp_error($errors)) {
            goto iH;
        }
        return $errors;
        iH:
        if (!(isset($lK) && empty($errors))) {
            goto IO;
        }
        $errors = $this->processOTPEntered($od, $errors, $lK);
        IO:
        return $errors;
    }
    private function processOTPEntered($od, $errors, $lK)
    {
        $Cx = $od["\145\x76\145\162\x65\x73\164\137\146\157\x72\x6d\x73"]["\151\x64"];
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, $od["\145\166\145\x72\145\x73\164\137\x66\x6f\162\155\x73"]["\x66\x6f\162\x6d\x5f\146\x69\145\x6c\144\163"][$lK["\166\145\162\151\x66\x79\x4b\145\x79"]]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto lQ;
        }
        $errors[$Cx]["\x68\x65\x61\x64\x65\x72"] = MoUtility::get_invalid_otp_method();
        lQ:
        return $errors;
    }
    private function checkIfOtpVerificationStarted($errors, $od)
    {
        $Cx = $od["\x65\166\x65\162\145\x73\x74\137\x66\x6f\162\155\163"]["\151\144"];
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Ia;
        }
        $errors[$Cx]["\x68\x65\141\x64\x65\162"] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        Ia:
        return $errors;
    }
    private function processEmail($od, $errors, $lK)
    {
        $Cx = sanitize_text_field($od["\145\166\x65\x72\x65\x73\x74\x5f\146\x6f\x72\155\163"]["\x69\x64"]);
        if (SessionUtils::is_email_verified_match($this->form_session_var, $od["\145\166\145\162\x65\163\x74\x5f\146\x6f\x72\x6d\163"]["\146\157\x72\x6d\137\x66\x69\145\x6c\144\163"][$lK["\x65\x6d\141\x69\x6c\153\x65\x79"]])) {
            goto FE;
        }
        $errors[$Cx]["\x68\x65\141\x64\145\x72"] = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        FE:
        return $errors;
    }
    private function processPhone($od, $errors, $lK)
    {
        $Cx = sanitize_text_field($od["\x65\x76\145\162\145\163\164\x5f\x66\157\x72\155\x73"]["\x69\144"]);
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x65\x76\145\x72\145\x73\164\x5f\x66\x6f\162\155\163"]["\x66\x6f\162\155\x5f\146\x69\x65\x6c\x64\x73"][$lK["\160\150\x6f\x6e\145\x6b\145\171"]])) {
            goto Rm;
        }
        $errors[$Cx]["\150\145\141\x64\145\162"] = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        Rm:
        return $errors;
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
            goto Kp;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        Kp:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\x61\x6e\x61\x67\x65\137\x6f\x70\x74\151\x6f\x6e\163") || !check_admin_referer($this->admin_nonce))) {
            goto CA;
        }
        return;
        CA:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->is_form_enabled = $this->sanitize_form_post("\145\x76\x65\162\145\163\x74\x5f\143\x6f\156\x74\x61\143\x74\137\145\156\141\142\154\x65");
        $this->otp_type = $this->sanitize_form_post("\x65\x76\x65\162\x65\163\164\x5f\x63\157\156\164\x61\143\164\x5f\145\156\141\142\x6c\145\137\x74\171\x70\x65");
        $this->button_text = $this->sanitize_form_post("\145\166\x65\x72\x65\x73\x74\x5f\x63\157\156\164\141\143\x74\137\142\x75\x74\164\x6f\x6e\137\164\x65\x78\x74");
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\145\166\145\162\x65\x73\x74\x5f\x63\157\x6e\x74\141\143\x74\137\145\x6e\141\142\x6c\x65", $this->is_form_enabled);
        update_mo_option("\x65\x76\x65\x72\145\163\164\x5f\143\157\156\164\141\x63\164\x5f\145\156\141\x62\154\x65\x5f\x74\x79\160\x65", $this->otp_type);
        update_mo_option("\x65\x76\145\x72\x65\163\x74\137\x63\157\x6e\x74\141\143\x74\x5f\142\x75\x74\x74\157\156\137\164\145\170\164", $this->button_text);
        update_mo_option("\x65\x76\145\x72\145\x73\164\137\143\157\156\x74\141\x63\x74\137\146\x6f\162\155\163", maybe_serialize($this->form_details));
    }
    public function parseFormDetails($od)
    {
        $form = array();
        if (!(!array_key_exists("\x65\x76\x65\x72\x65\x73\164\x5f\143\157\156\x74\141\x63\x74\137\x66\x6f\x72\155", $od) || !$this->is_form_enabled)) {
            goto F2;
        }
        return $form;
        F2:
        $ob = isset($od["\x65\x76\145\x72\x65\163\x74\137\143\x6f\x6e\164\x61\143\x74\137\146\x6f\x72\x6d"]["\x66\x6f\x72\x6d"]) ? MoUtility::mo_sanitize_array(wp_unslash($od["\x65\x76\145\162\x65\163\x74\137\143\x6f\156\164\141\143\x74\137\x66\157\x72\x6d"]["\x66\x6f\x72\x6d"])) : '';
        foreach (array_filter($ob) as $j1 => $no) {
            $form[sanitize_text_field($no)] = array("\x65\155\141\151\x6c\153\145\171" => isset($od["\145\166\x65\x72\145\163\164\x5f\x63\x6f\156\x74\x61\x63\164\x5f\x66\157\x72\x6d"]["\x65\x6d\x61\151\x6c\153\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x65\166\145\162\145\x73\164\x5f\143\x6f\156\x74\x61\x63\164\137\146\x6f\162\155"]["\145\155\141\x69\154\x6b\x65\x79"][$j1])) : '', "\x70\150\157\x6e\x65\x6b\145\x79" => isset($od["\x65\x76\145\x72\x65\163\164\x5f\143\157\x6e\x74\x61\x63\x74\x5f\x66\x6f\162\155"]["\x70\x68\x6f\x6e\x65\x6b\x65\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\x65\166\x65\162\145\x73\164\x5f\143\x6f\156\x74\x61\x63\x74\137\146\157\162\x6d"]["\x70\150\x6f\156\145\153\145\171"][$j1])) : '', "\x76\x65\x72\151\x66\171\113\x65\x79" => isset($od["\145\x76\145\x72\x65\x73\x74\x5f\143\x6f\156\x74\141\143\x74\x5f\146\x6f\162\x6d"]["\166\x65\162\x69\146\x79\x4b\145\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\145\x76\145\162\x65\x73\x74\x5f\x63\x6f\156\164\x61\143\164\137\146\157\162\155"]["\x76\x65\162\151\146\x79\x4b\x65\171"][$j1])) : '', "\x70\x68\157\156\x65\x5f\x73\150\x6f\x77" => isset($od["\x65\x76\145\x72\145\163\164\137\x63\157\156\164\x61\143\x74\x5f\x66\157\162\155"]["\x70\150\x6f\x6e\x65\153\145\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\145\x76\x65\162\x65\x73\164\x5f\x63\x6f\156\x74\x61\143\164\137\x66\x6f\x72\155"]["\160\x68\157\156\x65\153\x65\171"][$j1])) : '', "\145\x6d\141\151\154\137\x73\150\x6f\x77" => isset($od["\x65\x76\x65\x72\x65\163\x74\x5f\x63\157\156\164\141\143\x74\137\x66\x6f\162\x6d"]["\x65\155\141\151\x6c\x6b\x65\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\x65\x76\145\162\145\163\x74\137\x63\x6f\x6e\x74\x61\x63\164\137\x66\x6f\x72\x6d"]["\x65\155\x61\151\154\x6b\x65\x79"][$j1])) : '', "\166\145\x72\x69\146\x79\x5f\x73\150\x6f\167" => isset($od["\145\166\x65\162\x65\x73\164\137\143\157\x6e\x74\x61\x63\164\137\x66\x6f\x72\x6d"]["\166\x65\162\151\x66\x79\x4b\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x65\x76\x65\162\145\x73\x74\x5f\143\157\156\164\x61\x63\x74\x5f\x66\x6f\162\155"]["\x76\145\x72\151\x66\x79\113\145\171"][$j1])) : '');
            MR:
        }
        Th:
        return $form;
    }
}
Bo:
