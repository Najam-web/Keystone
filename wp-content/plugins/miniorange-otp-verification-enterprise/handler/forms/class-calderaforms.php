<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\123\120\x41\x54\x48")) {
    goto Kb;
}
exit;
Kb:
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
if (class_exists("\x43\x61\154\144\145\162\141\106\157\x72\155\x73")) {
    goto p5;
}
class CalderaForms extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::CALDERA;
        $this->type_phone_tag = "\x6d\157\137\143\141\154\x64\145\x72\x61\137\x70\150\x6f\x6e\145\137\145\156\141\x62\x6c\x65";
        $this->type_email_tag = "\155\157\137\x63\141\154\144\x65\x72\x61\x5f\x65\155\141\x69\x6c\137\x65\x6e\x61\x62\x6c\x65";
        $this->form_key = "\x43\101\x4c\104\105\122\x41";
        $this->form_name = mo_("\103\141\x6c\144\145\162\x61\40\106\157\162\155\163");
        $this->is_form_enabled = get_mo_option("\143\x61\154\x64\x65\162\141\137\145\156\x61\x62\154\x65");
        $this->button_text = get_mo_option("\x63\141\154\144\145\162\x61\137\142\x75\x74\x74\x6f\x6e\x5f\x74\x65\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\154\151\x63\153\40\110\x65\162\145\x20\164\x6f\x20\163\x65\x6e\x64\40\117\124\x50");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::CALDERA_FORMS_LINK;
        $this->generate_otp_action = "\x6d\x69\x6e\x69\x6f\162\141\x6e\x67\x65\137\143\141\x6c\x64\x65\x72\141\x5f\147\145\x6e\145\162\x61\164\x65\x5f\x6f\x74\x70";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x63\x61\x6c\x64\145\162\x61\137\145\156\x61\142\154\x65\137\x74\x79\160\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\143\141\x6c\144\145\162\x61\x5f\x66\x6f\162\155\163"));
        if (!empty($this->form_details)) {
            goto f1;
        }
        return;
        f1:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\151\x6e\x70\165\164\133\x6e\141\155\x65\75" . $no["\x70\x68\157\156\145\153\x65\171"]);
            add_filter("\x63\141\154\144\145\162\141\x5f\146\157\x72\x6d\x73\x5f\166\x61\x6c\x69\144\141\164\x65\137\146\151\x65\x6c\x64\x5f" . $no["\160\150\157\156\145\153\x65\171"], array($this, "\166\x61\x6c\151\144\x61\x74\x65\x46\x6f\162\x6d"), 99, 3);
            add_filter("\143\141\x6c\x64\145\162\141\x5f\146\x6f\x72\x6d\163\137\x76\141\154\x69\x64\x61\164\x65\137\x66\x69\145\x6c\144\137" . $no["\x65\x6d\x61\151\x6c\153\x65\x79"], array($this, "\x76\x61\x6c\x69\x64\x61\164\145\x46\157\x72\x6d"), 99, 3);
            add_filter("\x63\141\154\144\x65\x72\x61\137\x66\157\x72\x6d\x73\137\x76\141\154\151\x64\x61\x74\145\x5f\146\151\x65\154\x64\x5f" . $no["\166\x65\x72\151\146\x79\113\145\x79"], array($this, "\x76\141\x6c\151\144\x61\164\145\x46\157\x72\x6d"), 99, 3);
            add_action("\x63\141\154\144\145\x72\141\x5f\x66\157\162\155\x73\137\x73\x75\x62\155\x69\x74\137\143\157\x6d\160\x6c\145\164\145", array($this, "\x75\156\163\145\164\137\x6f\164\x70\x5f\x73\145\163\163\x69\157\x6e\x5f\x76\x61\162\151\141\x62\x6c\x65\x73"), 99);
            jf:
        }
        Dk:
        add_action("\x77\160\x5f\x61\x6a\x61\170\x5f{$this->generate_otp_action}", array($this, "\x6d\x6f\137\x73\x65\156\x64\x5f\157\x74\x70"));
        add_action("\x77\x70\x5f\x61\x6a\141\170\x5f\156\x6f\x70\162\x69\x76\x5f{$this->generate_otp_action}", array($this, "\x6d\x6f\x5f\x73\x65\156\x64\137\157\164\x70"));
        add_action("\x77\x70\137\x65\156\161\165\145\x75\x65\137\x73\143\162\x69\x70\164\x73", array($this, "\x6d\x69\x6e\x69\157\x72\x61\x6e\x67\145\137\162\145\147\x69\163\x74\145\162\137\x63\141\154\x64\x65\162\x61\x5f\x73\143\162\x69\x70\x74"));
    }
    public function unset_sessionVariable()
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto DQ;
        }
        $this->unset_otp_session_variables();
        DQ:
    }
    public function miniorange_register_caldera_script()
    {
        wp_register_script("\155\x6f\x63\141\x6c\x64\145\162\x61", MOV_URL . "\151\156\x63\x6c\x75\144\145\x73\57\x6a\163\57\x63\x61\x6c\x64\145\162\x61\x2e\155\151\156\56\152\x73", array("\152\161\165\145\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\155\x6f\143\141\154\144\145\x72\141", "\155\x6f\x63\141\154\144\x65\162\x61", array("\x73\x69\x74\145\125\x52\114" => wp_ajax_url(), "\157\x74\160\124\171\x70\145" => $this->otp_type, "\x66\x6f\x72\x6d\x6b\x65\x79" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\160\150\x6f\x6e\x65\x6b\x65\171" : "\x65\155\x61\151\x6c\153\x65\171", "\156\x6f\156\x63\145" => wp_create_nonce($this->nonce), "\142\165\x74\164\157\156\164\x65\170\x74" => mo_($this->button_text), "\151\x6d\147\125\122\x4c" => MOV_LOADER_URL, "\146\157\x72\155\x73" => $this->form_details, "\147\145\156\145\162\x61\x74\x65\125\x52\x4c" => $this->generate_otp_action));
        wp_enqueue_script("\155\x6f\143\141\x6c\x64\x65\162\x61");
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto fs;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        fs:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto ap;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto Ct;
        ap:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        Ct:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\145\162\x5f\x65\155\x61\151\x6c", $od)) {
            goto zV;
        }
        $this->setSessionAndStartOTPVerification($od["\x75\x73\145\x72\x5f\145\x6d\x61\151\154"], $od["\x75\163\x65\x72\137\145\155\x61\x69\154"], null, VerificationType::EMAIL);
        goto hG;
        zV:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        hG:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\x72\137\160\x68\x6f\156\145", $od)) {
            goto zb;
        }
        $this->setSessionAndStartOTPVerification(trim($od["\x75\x73\145\162\x5f\160\x68\157\156\145"]), null, trim($od["\165\163\145\x72\x5f\x70\150\157\156\x65"]), VerificationType::PHONE);
        goto Ef;
        zb:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        Ef:
    }
    private function setSessionAndStartOTPVerification($hp, $G6, $VG, $CY)
    {
        SessionUtils::add_email_or_phone_verified($this->form_session_var, $hp, $CY);
        $this->send_challenge('', $G6, null, $VG, $CY);
    }
    public function validateForm($zT, $SD, $form)
    {
        if (!is_wp_error($zT)) {
            goto B7;
        }
        return $zT;
        B7:
        $Cx = $form["\x49\104"];
        if (array_key_exists($Cx, $this->form_details)) {
            goto uR;
        }
        return $zT;
        uR:
        $lK = $this->form_details[$Cx];
        $zT = $this->checkIfOtpVerificationStarted($zT);
        if (!is_wp_error($zT)) {
            goto mj;
        }
        return $zT;
        mj:
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0 && strcasecmp($SD["\111\104"], $lK["\x65\x6d\141\151\x6c\x6b\145\x79"]) === 0) {
            goto Za;
        }
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && strcasecmp($SD["\x49\104"], $lK["\x70\150\x6f\156\x65\x6b\145\x79"]) === 0) {
            goto Ez;
        }
        if (strcasecmp($SD["\x49\x44"], $lK["\x76\145\x72\151\x66\171\x4b\x65\171"]) === 0) {
            goto p0;
        }
        goto ab;
        Za:
        $zT = $this->processEmail($zT);
        goto ab;
        Ez:
        $zT = $this->processPhone($zT);
        goto ab;
        p0:
        $zT = $this->processOTPEntered($zT);
        ab:
        return $zT;
    }
    private function processOTPEntered($zT)
    {
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, $zT);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto pn;
        }
        $zT = new WP_Error("\x49\x4e\126\x41\x4c\111\x44\137\117\124\x50", MoUtility::get_invalid_otp_method());
        pn:
        return $zT;
    }
    private function checkIfOtpVerificationStarted($zT)
    {
        return SessionUtils::is_otp_initialized($this->form_session_var) ? $zT : new WP_Error("\x45\x4e\124\105\x52\137\126\x45\122\x49\106\131\x5f\103\117\x44\x45", MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
    }
    private function processEmail($zT)
    {
        return SessionUtils::is_email_verified_match($this->form_session_var, $zT) ? $zT : new WP_Error("\105\115\x41\x49\114\x5f\x4d\x49\123\115\101\x54\103\110", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
    }
    protected function processPhone($zT)
    {
        return SessionUtils::is_phone_verified_match($this->form_session_var, $zT) ? $zT : new WP_Error("\x50\110\117\x4e\x45\137\115\x49\123\115\x41\x54\103\110", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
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
            goto pA;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        pA:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\155\141\156\141\x67\x65\137\x6f\160\164\151\157\156\163") || !check_admin_referer($this->admin_nonce))) {
            goto Gm;
        }
        return;
        Gm:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->is_form_enabled = $this->sanitize_form_post("\x63\141\154\144\145\x72\x61\137\x65\156\x61\142\154\x65");
        $this->otp_type = $this->sanitize_form_post("\143\141\154\x64\x65\162\141\x5f\145\x6e\x61\142\154\145\x5f\164\x79\160\145");
        $this->button_text = $this->sanitize_form_post("\143\141\x6c\x64\145\162\x61\137\142\x75\x74\x74\x6f\x6e\137\x74\145\170\x74");
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\143\141\154\x64\x65\162\x61\137\x65\156\141\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\x63\141\154\x64\x65\162\x61\x5f\145\156\141\x62\154\145\137\x74\171\160\x65", $this->otp_type);
        update_mo_option("\143\141\154\x64\145\x72\141\137\x62\x75\164\x74\x6f\x6e\x5f\164\145\x78\164", $this->button_text);
        update_mo_option("\143\141\154\x64\145\162\141\137\x66\x6f\162\155\163", maybe_serialize($this->form_details));
    }
    protected function parseFormDetails($od)
    {
        $form = array();
        if (!(!array_key_exists("\143\141\x6c\x64\x65\x72\141\x5f\x66\x6f\162\x6d", $od) || !$this->is_form_enabled)) {
            goto wW;
        }
        return $form;
        wW:
        foreach (array_filter($od["\x63\141\154\144\x65\162\x61\x5f\146\x6f\162\x6d"]["\146\x6f\162\x6d"]) as $j1 => $no) {
            $j1 = sanitize_text_field($j1);
            $form[sanitize_text_field($no)] = array("\145\x6d\x61\151\x6c\x6b\x65\x79" => sanitize_text_field($od["\x63\x61\154\144\x65\x72\141\x5f\146\x6f\x72\x6d"]["\x65\155\141\x69\154\x6b\145\171"][$j1]), "\x70\150\x6f\156\145\x6b\145\171" => sanitize_text_field($od["\x63\x61\x6c\144\145\162\141\137\x66\x6f\x72\155"]["\x70\150\157\156\x65\x6b\x65\x79"][$j1]), "\x76\145\162\x69\x66\171\113\x65\171" => sanitize_text_field($od["\143\x61\x6c\144\145\x72\x61\137\x66\157\162\x6d"]["\x76\145\162\151\146\x79\x4b\145\171"][$j1]), "\x70\x68\x6f\x6e\x65\137\163\x68\157\167" => sanitize_text_field($od["\x63\x61\x6c\144\x65\x72\141\x5f\x66\x6f\x72\x6d"]["\x70\x68\157\x6e\145\153\x65\x79"][$j1]), "\x65\x6d\x61\151\x6c\x5f\163\x68\157\167" => sanitize_text_field($od["\143\x61\154\144\145\162\141\137\146\x6f\x72\x6d"]["\x65\155\141\x69\154\x6b\145\171"][$j1]), "\x76\145\162\x69\146\x79\137\163\x68\x6f\167" => sanitize_text_field($od["\x63\x61\x6c\144\x65\162\x61\x5f\x66\x6f\x72\x6d"]["\x76\x65\x72\151\146\x79\x4b\145\x79"][$j1]));
            Pj:
        }
        mD:
        return $form;
    }
}
p5:
