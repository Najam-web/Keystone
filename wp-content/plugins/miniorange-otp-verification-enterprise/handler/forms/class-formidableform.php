<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\120\x41\124\x48")) {
    goto sk;
}
exit;
sk:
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
if (class_exists("\106\157\x72\x6d\x69\x64\x61\x62\154\x65\x46\157\x72\155")) {
    goto yk;
}
class FormidableForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::FORMIDABLE_FORM;
        $this->type_phone_tag = "\155\157\137\146\x72\x6d\137\x66\157\x72\155\x5f\160\150\157\156\x65\137\145\156\141\142\x6c\x65";
        $this->type_email_tag = "\x6d\157\137\146\162\155\137\146\x6f\162\155\137\x65\155\141\151\154\137\145\x6e\141\x62\x6c\x65";
        $this->form_key = "\x46\x4f\x52\x4d\111\x44\x41\x42\x4c\105\x5f\x46\x4f\122\115";
        $this->form_name = mo_("\106\157\x72\x6d\x69\x64\x61\x62\154\145\40\x46\157\x72\x6d\x73");
        $this->is_form_enabled = get_mo_option("\146\162\155\x5f\x66\157\162\155\x5f\145\x6e\141\142\x6c\145");
        $this->button_text = get_mo_option("\x66\162\155\x5f\142\165\164\164\x6f\x6e\x5f\164\145\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\x6c\151\143\x6b\40\110\145\162\x65\40\x74\157\x20\x73\145\156\x64\x20\117\x54\x50");
        $this->generate_otp_action = "\155\151\x6e\151\157\162\141\x6e\147\x65\137\x66\x72\155\137\x67\145\156\145\x72\141\164\x65\137\x6f\x74\160";
        $this->form_documents = MoFormDocs::FORMIDABLE_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\146\x72\x6d\137\x66\x6f\x72\155\137\x65\156\x61\x62\x6c\145\x5f\x74\x79\160\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\146\162\155\137\146\157\x72\155\137\157\164\160\x5f\145\x6e\x61\142\154\145\144"));
        $this->phone_form_id = array();
        if (!(empty($this->form_details) || !$this->is_form_enabled)) {
            goto Tp;
        }
        return;
        Tp:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\x23" . $no["\160\150\x6f\156\145\x6b\x65\x79"] . "\40\x69\x6e\x70\x75\x74");
            Mc:
        }
        db:
        add_filter("\x66\x72\155\137\166\x61\154\x69\144\141\164\145\x5f\146\151\x65\x6c\144\x5f\x65\156\164\162\171", array($this, "\x6d\151\156\151\x6f\x72\x61\x6e\147\x65\x5f\x6f\x74\x70\x5f\166\x61\x6c\151\144\141\x74\151\157\156"), 11, 4);
        add_action("\167\x70\137\x61\x6a\141\x78\x5f{$this->generate_otp_action}", array($this, "\x73\x65\x6e\144\x5f\157\x74\x70\x5f\x66\x72\155\x5f\x61\152\x61\x78"));
        add_action("\x77\x70\x5f\x61\152\x61\170\x5f\156\x6f\x70\162\x69\166\x5f{$this->generate_otp_action}", array($this, "\x73\x65\x6e\144\x5f\157\x74\x70\137\146\162\155\137\x61\x6a\x61\x78"));
        add_action("\167\160\x5f\145\156\161\165\145\165\145\137\x73\x63\x72\x69\x70\x74\x73", array($this, "\x6d\x69\156\151\x6f\x72\x61\x6e\x67\x65\137\162\x65\147\x69\163\164\x65\x72\137\146\x6f\x72\155\x69\144\x61\142\154\x65\x5f\x73\x63\162\151\160\164"));
    }
    public function miniorange_register_formidable_script()
    {
        wp_register_script("\x6d\157\146\x6f\x72\155\151\x64\141\x62\x6c\145", MOV_URL . "\x69\156\x63\x6c\x75\144\145\x73\57\152\163\57\x66\x6f\x72\x6d\151\144\141\142\x6c\x65\56\x6d\151\156\x2e\152\163", array("\152\x71\165\x65\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\155\157\x66\x6f\162\155\151\144\141\x62\x6c\x65", "\155\x6f\x66\x6f\x72\155\x69\x64\141\x62\154\145", array("\x73\151\x74\145\125\x52\114" => wp_ajax_url(), "\x6f\x74\x70\124\x79\160\x65" => $this->otp_type, "\x66\x6f\162\x6d\153\145\x79" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x70\x68\x6f\156\145\153\x65\x79" : "\145\155\141\151\x6c\153\x65\x79", "\156\157\156\x63\145" => wp_create_nonce($this->nonce), "\x62\165\164\164\x6f\156\164\145\170\164" => mo_($this->button_text), "\151\x6d\147\x55\122\x4c" => MOV_LOADER_URL, "\x66\x6f\x72\155\x73" => $this->form_details, "\147\x65\x6e\x65\162\x61\164\145\125\x52\x4c" => $this->generate_otp_action));
        wp_enqueue_script("\155\157\146\157\162\x6d\151\x64\141\142\154\145");
    }
    public function send_otp_frm_ajax()
    {
        if (check_ajax_referer($this->nonce, "\163\x65\143\x75\162\151\164\171", false)) {
            goto Fs;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        Fs:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ($this->otp_type === $this->type_phone_tag) {
            goto aG;
        }
        $this->send_frm_otp_to_email($od);
        goto kJ;
        aG:
        $this->send_frm_otp_to_phone($od);
        kJ:
    }
    public function send_frm_otp_to_phone($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\145\162\137\x70\150\157\x6e\145", $od)) {
            goto rn;
        }
        $this->sendOTP(trim($od["\165\163\145\x72\137\160\x68\x6f\x6e\x65"]), null, trim($od["\165\x73\x65\x72\137\160\150\x6f\156\145"]), VerificationType::PHONE);
        goto Wo;
        rn:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        Wo:
    }
    private function send_frm_otp_to_email($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\145\162\137\x65\155\141\x69\154", $od)) {
            goto lF;
        }
        $this->sendOTP(sanitize_email($od["\x75\x73\145\162\137\x65\155\x61\151\x6c"]), sanitize_email($od["\165\163\145\162\137\x65\x6d\x61\151\x6c"]), null, VerificationType::EMAIL);
        goto Ov;
        lF:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        Ov:
    }
    private function sendOTP($hp, $G6, $VG, $CY)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (VerificationType::PHONE === $CY) {
            goto By;
        }
        SessionUtils::add_email_verified($this->form_session_var, $hp);
        goto tY;
        By:
        SessionUtils::add_phone_verified($this->form_session_var, $hp);
        tY:
        $this->send_challenge('', $G6, null, $VG, $CY);
    }
    public function miniorange_otp_validation($errors, $SD, $no, $NE)
    {
        $BV = isset($_POST["\x66\157\162\155\x5f\151\144"]) ? sanitize_text_field(wp_unslash($_POST["\146\157\x72\x6d\137\151\144"])) : '';
        if (array_key_exists($BV, $this->form_details)) {
            goto kg;
        }
        return $errors;
        kg:
        if (!($this->getFieldId("\x76\145\x72\x69\x66\x79\x5f\x73\150\x6f\x77", $SD) !== $SD->id)) {
            goto qG;
        }
        return $errors;
        qG:
        if (MoUtility::is_blank($errors)) {
            goto LC;
        }
        return $errors;
        LC:
        if ($this->hasOTPBeenSent($errors, $SD)) {
            goto L1;
        }
        return $errors;
        L1:
        if (!$this->isMisMatchEmailOrPhone($errors, $SD)) {
            goto Sq;
        }
        return $errors;
        Sq:
        if ($this->isValidOTP($no, $SD, $errors)) {
            goto EY;
        }
        return $errors;
        EY:
        return $errors;
    }
    private function hasOTPBeenSent(&$errors, $SD)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Hi;
        }
        $DN = MoMessages::showMessage(BaseMessages::ENTER_VERIFY_CODE);
        if ($this->isPhoneVerificationEnabled()) {
            goto cr;
        }
        $errors["\x66\x69\x65\x6c\x64" . $this->getFieldId("\145\155\x61\151\x6c\137\163\x68\x6f\x77", $SD)] = $DN;
        goto xw;
        cr:
        $errors["\146\x69\145\x6c\x64" . $this->getFieldId("\x70\150\157\x6e\145\137\163\x68\157\x77", $SD)] = $DN;
        xw:
        return false;
        Hi:
        return true;
    }
    private function isMisMatchEmailOrPhone(&$errors, $SD)
    {
        $W5 = $this->getFieldId($this->isPhoneVerificationEnabled() ? "\x70\x68\x6f\156\x65\x5f\163\150\157\167" : "\145\155\x61\x69\154\x5f\x73\150\157\167", $SD);
        $rv = isset($_POST["\x69\x74\145\155\137\x6d\x65\164\x61"][$W5]) ? sanitize_text_field(wp_unslash($_POST["\x69\x74\x65\x6d\137\x6d\x65\164\141"][$W5])) : '';
        if ($this->checkPhoneOrEmailIntegrity($rv)) {
            goto ba;
        }
        if ($this->isPhoneVerificationEnabled()) {
            goto t0;
        }
        $errors["\x66\x69\145\154\x64" . $this->getFieldId("\x65\155\x61\151\154\x5f\163\150\x6f\x77", $SD)] = MoMessages::showMessage(BaseMessages::EMAIL_MISMATCH);
        goto Cc;
        t0:
        $errors["\x66\x69\x65\154\x64" . $this->getFieldId("\160\150\x6f\156\x65\x5f\x73\x68\x6f\167", $SD)] = MoMessages::showMessage(BaseMessages::PHONE_MISMATCH);
        Cc:
        return true;
        ba:
        return false;
    }
    private function isValidOTP($no, $SD, &$errors)
    {
        $CY = $this->get_verification_type();
        $this->validate_challenge($CY, null, $no);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $CY)) {
            goto cE;
        }
        $errors["\146\x69\145\x6c\x64" . $this->getFieldId("\166\x65\162\x69\x66\x79\137\163\x68\157\x77", $SD)] = MoUtility::get_invalid_otp_method();
        return false;
        goto sH;
        cE:
        $this->unset_otp_session_variables();
        return true;
        sH:
    }
    private function checkPhoneOrEmailIntegrity($rv)
    {
        if ($this->isPhoneVerificationEnabled()) {
            goto hn;
        }
        return SessionUtils::is_email_verified_match($this->form_session_var, $rv);
        goto I3;
        hn:
        return SessionUtils::is_phone_verified_match($this->form_session_var, $rv);
        I3:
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
        if (!($this->is_form_enabled && $this->isPhoneVerificationEnabled())) {
            goto HS;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        HS:
        return $hG;
    }
    public function isPhoneVerificationEnabled()
    {
        return $this->get_verification_type() === VerificationType::PHONE;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\141\x6e\141\x67\145\x5f\157\x70\164\x69\157\x6e\x73") || !check_admin_referer($this->admin_nonce))) {
            goto K2;
        }
        return;
        K2:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\x66\x72\155\x5f\146\157\162\x6d\x5f\x65\156\141\x62\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\x66\x72\x6d\137\146\157\162\x6d\x5f\145\x6e\141\x62\x6c\x65\137\164\171\160\x65");
        $this->form_details = !empty($form) ? $form : '';
        $this->button_text = $this->sanitize_form_post("\x66\x72\155\137\142\165\x74\x74\157\x6e\x5f\x74\x65\170\164");
        if (!$this->basic_validation_check(BaseMessages::FORMIDABLE_CHOOSE)) {
            goto pG;
        }
        update_mo_option("\x66\x72\155\137\x62\165\x74\164\x6f\156\x5f\164\145\170\x74", $this->button_text);
        update_mo_option("\x66\162\x6d\x5f\x66\x6f\162\x6d\x5f\x65\x6e\x61\x62\x6c\145", $this->is_form_enabled);
        update_mo_option("\x66\x72\x6d\x5f\146\157\162\155\x5f\x65\156\x61\142\154\x65\x5f\x74\171\160\x65", $this->otp_type);
        update_mo_option("\x66\162\x6d\137\x66\x6f\162\x6d\x5f\157\x74\160\x5f\x65\156\141\x62\x6c\x65\144", maybe_serialize($this->form_details));
        pG:
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\146\162\155\137\x66\x6f\x72\x6d", $od)) {
            goto oZ;
        }
        return array();
        oZ:
        $eq = isset($od["\x66\162\155\137\146\157\x72\155"]["\146\157\162\155"]) ? MoUtility::mo_sanitize_array(wp_unslash($od["\x66\162\155\x5f\x66\x6f\162\x6d"]["\146\157\162\x6d"])) : '';
        foreach (array_filter($eq) as $j1 => $no) {
            $j1 = sanitize_text_field($j1);
            $form[sanitize_text_field($no)] = array("\x65\x6d\x61\151\154\153\x65\x79" => isset($od["\x66\x72\155\x5f\x66\x6f\x72\155"]["\x65\155\141\x69\154\153\145\171"][$j1]) ? "\x66\162\x6d\137\146\x69\x65\154\144\x5f" . sanitize_text_field(wp_unslash($od["\x66\x72\x6d\x5f\146\157\162\x6d"]["\145\x6d\141\151\x6c\x6b\145\171"][$j1])) . "\x5f\x63\157\x6e\164\x61\151\156\145\x72" : '', "\160\150\x6f\156\145\x6b\145\x79" => isset($od["\x66\162\155\x5f\146\157\x72\x6d"]["\x70\x68\157\x6e\x65\153\145\171"][$j1]) ? "\146\162\155\137\x66\151\145\154\144\137" . sanitize_text_field(wp_unslash($od["\x66\x72\x6d\137\x66\x6f\x72\155"]["\160\150\157\x6e\x65\153\145\x79"][$j1])) . "\x5f\143\x6f\x6e\x74\141\151\x6e\x65\162" : '', "\166\145\162\151\x66\171\113\145\x79" => isset($od["\x66\162\155\137\x66\x6f\162\155"]["\x76\x65\x72\151\x66\171\113\x65\171"][$j1]) ? "\146\162\x6d\137\146\151\145\x6c\144\x5f" . sanitize_text_field(wp_unslash($od["\146\162\155\x5f\x66\x6f\162\x6d"]["\x76\145\162\x69\x66\171\113\x65\x79"][$j1])) . "\x5f\x63\157\x6e\x74\141\151\156\x65\x72" : '', "\x70\x68\x6f\x6e\x65\x5f\x73\x68\157\167" => isset($od["\x66\162\155\x5f\146\157\162\155"]["\x70\150\x6f\156\x65\153\145\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\162\x6d\137\x66\x6f\162\155"]["\160\150\157\156\x65\153\x65\171"][$j1])) : '', "\145\155\x61\x69\154\x5f\x73\150\157\167" => isset($od["\x66\x72\155\x5f\146\157\x72\x6d"]["\145\155\141\x69\x6c\x6b\x65\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\146\162\155\137\x66\x6f\162\x6d"]["\145\x6d\x61\x69\x6c\x6b\145\x79"][$j1])) : '', "\x76\145\x72\x69\x66\171\x5f\163\150\x6f\167" => isset($od["\146\162\x6d\137\x66\x6f\x72\155"]["\x76\145\162\x69\146\171\x4b\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\162\x6d\x5f\x66\157\x72\x6d"]["\x76\x65\162\151\146\171\113\x65\171"][$j1])) : '');
            t5:
        }
        Wd:
        return $form;
    }
    private function getFieldId($j1, $SD)
    {
        return $this->form_details[$SD->form_id][$j1];
    }
}
yk:
