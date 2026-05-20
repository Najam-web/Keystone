<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\123\120\101\124\110")) {
    goto gD;
}
exit;
gD:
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
if (class_exists("\x4d\157\106\x6c\x75\x65\x6e\x74\103\157\156\166\145\x72\163\141\164\151\157\x6e\x46\x6f\x72\155")) {
    goto Vj;
}
class MoFluentConversationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::FLUENT_CONV_FORM;
        $this->phone_form_id = array();
        $this->form_key = "\106\x4c\125\105\116\124\x5f\103\x4f\x4e\126\x5f\x46\117\x52\x4d";
        $this->type_phone_tag = "\155\157\x5f\146\x6c\x75\145\x6e\164\137\x63\143\166\137\146\157\162\x6d\x5f\x70\x68\157\156\x65\x5f\145\x6e\141\x62\x6c\x65";
        $this->type_email_tag = "\x6d\157\137\146\x6c\x75\145\x6e\164\x5f\143\x63\166\137\146\x6f\x72\155\x5f\145\155\x61\x69\x6c\137\x65\x6e\x61\142\154\145";
        $this->form_name = mo_("\x46\154\165\145\x6e\164\x20\x46\157\x72\155\x20\x2d\40\103\157\x6e\x76\145\x72\x73\x61\164\x69\157\x6e\x61\x6c");
        $this->is_form_enabled = get_mo_option("\x66\154\165\145\x6e\164\x66\x6f\x72\x6d\x5f\x63\x63\166\137\x65\156\141\x62\154\145");
        $this->generate_otp_action = "\x6d\157\x2d\146\x6c\165\145\x6e\x74\146\x6f\162\155\55\163\145\x6e\144\x2d\x6f\164\x70";
        $this->validate_otp_action = "\x6d\157\x2d\146\x6c\x75\x65\156\164\146\157\162\x6d\55\166\145\x72\x69\x66\x79\x2d\143\157\x64\145";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x66\x6c\x75\145\156\x74\146\x6f\162\x6d\x5f\143\x63\166\x5f\x65\156\141\x62\154\145\137\164\x79\x70\145");
        $this->form_details = maybe_unserialize(get_mo_option("\146\154\x75\145\156\x74\x66\157\x72\x6d\137\x63\143\x76\137\146\157\162\x6d\x73"));
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto J5;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\151\x6e\x70\165\164\x5b\x6e\141\155\x65\75" . $no["\160\x68\x6f\156\x65\153\x65\171"] . "\x5d");
            ma:
        }
        wQ:
        J5:
        add_action("\x66\154\165\x65\156\x74\146\157\x72\x6d\137\142\x65\146\157\162\145\x5f\x69\x6e\x73\145\162\x74\137\163\165\142\x6d\151\163\163\x69\157\x6e", array($this, "\143\x68\145\143\x6b\137\146\157\162\155\x5f\163\165\x62\x6d\151\164"), 10, 3);
        add_action("\167\160\137\145\156\x71\165\145\165\x65\137\163\143\162\x69\x70\x74\x73", array($this, "\x6d\157\x5f\146\154\165\145\156\164\x5f\x66\x6f\x72\x6d\x5f\163\143\162\x69\160\x74"));
        add_action("\167\160\137\x61\152\141\170\x5f{$this->generate_otp_action}", array($this, "\x6d\x6f\137\163\x65\156\144\137\x6f\x74\160"));
        add_action("\167\160\x5f\141\152\141\x78\137\x6e\x6f\160\x72\x69\166\x5f{$this->generate_otp_action}", array($this, "\155\157\x5f\x73\x65\156\144\x5f\x6f\x74\x70"));
        add_action("\x77\160\137\141\x6a\x61\x78\137{$this->validate_otp_action}", array($this, "\x6d\x6f\137\166\x61\154\151\144\x61\164\145\x5f\x6f\164\160"));
        add_action("\167\x70\137\x61\152\141\170\137\156\x6f\160\x72\x69\x76\137{$this->validate_otp_action}", array($this, "\155\x6f\x5f\x76\141\154\x69\x64\141\164\145\x5f\157\164\x70"));
    }
    public function mo_fluent_form_script()
    {
        wp_register_script("\155\157\146\154\165\x65\156\164\x63\157\156\166", MOV_URL . "\x69\156\x63\154\165\x64\145\163\57\152\163\x2f\x6d\157\x66\x6c\x75\x65\156\x74\x63\x6f\x6e\166\x66\x6f\x72\155\x2e\x6d\x69\x6e\x2e\x6a\x73", array("\152\161\x75\x65\x72\171"), MOV_VERSION, true);
        wp_localize_script("\155\x6f\x66\154\165\145\x6e\164\x63\x6f\156\166", "\x6d\157\146\x6c\165\145\x6e\x74\143\157\x6e\x76", array("\x73\151\x74\x65\125\122\x4c" => wp_ajax_url(), "\x66\157\x72\x6d\x64\x65\x74\x61\x69\154\163" => $this->form_details, "\x6f\x74\x70\124\x79\x70\x65" => $this->otp_type, "\x66\157\162\x6d\x6b\x65\171" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\160\150\x6f\x6e\145\153\145\x79" : "\145\x6d\141\x69\x6c\153\145\x79", "\156\157\156\x63\145" => wp_create_nonce($this->nonce), "\156\x6f\x6e\143\x65\113\145\171" => wp_create_nonce($this->nonce_key), "\x67\x61\143\x74\151\157\x6e" => $this->generate_otp_action, "\x76\141\143\x74\151\x6f\x6e" => $this->validate_otp_action));
        wp_enqueue_script("\x6d\x6f\x66\x6c\165\x65\x6e\x74\x63\x6f\x6e\x76");
    }
    public function mo_validate_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto NE;
        }
        return;
        NE:
        $aF = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($aF);
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, sanitize_text_field($od["\x6f\x74\x70\137\164\x6f\153\x65\x6e"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto oK;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto qM;
        oK:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        qM:
    }
    public function check_form_submit($Hk, $od, $form)
    {
        $BV = null === $form["\146\157\162\x6d\137\x69\x64"] ? $Hk["\x66\157\x72\155\137\x69\144"] : $form["\146\157\x72\x6d\137\x69\144"];
        $wV = $this->form_details[$Hk["\x66\x6f\x72\x6d\137\x69\x64"]]["\x65\x6d\141\151\154\x6b\145\x79"];
        $Y0 = $this->form_details[$Hk["\146\x6f\x72\x6d\137\x69\x64"]]["\x70\150\157\x6e\x65\153\x65\171"];
        if (array_key_exists($BV, $this->form_details)) {
            goto ei;
        }
        return;
        ei:
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto dS;
        }
        wp_send_json_error(array("\155\145\x73\x73\141\x67\x65" => MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE)), 201);
        exit;
        dS:
        if ($this->otp_type === $this->type_email_tag) {
            goto hj;
        }
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od[$Y0]))) {
            goto p_;
        }
        wp_send_json_error(array("\155\x65\163\x73\141\x67\145" => MoMessages::showMessage(MoMessages::PHONE_MISMATCH)), 201);
        exit;
        p_:
        goto xg;
        hj:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_text_field($od[$wV]))) {
            goto gQ;
        }
        wp_send_json_error(array("\x6d\145\x73\x73\x61\147\145" => MoMessages::showMessage(MoMessages::EMAIL_MISMATCH)), 201);
        exit;
        gQ:
        xg:
        $this->checkvalidation($Hk, $od, $form);
    }
    public function checkvalidation($Hk, $od, $form)
    {
        $x_ = $this->get_verification_type();
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto rw;
        }
        wp_send_json_error(array("\x6d\x65\x73\x73\x61\x67\x65" => MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE)), 201);
        exit;
        goto OC;
        rw:
        $this->unset_otp_session_variables();
        OC:
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto M7;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        M7:
    }
    private function checkIntegrity($od)
    {
        if ($this->type_phone_tag === $od["\x6f\164\160\x54\171\160\145"]) {
            goto sE;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\165\x73\145\162\137\166\x61\x6c\x75\x65"]))) {
            goto R2;
        }
        goto Yk;
        sE:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\x75\163\x65\162\x5f\x76\141\154\x75\x65"]))) {
            goto Ym;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        Ym:
        goto Yk;
        R2:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        Yk:
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Mf;
        }
        return;
        Mf:
        $aF = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($aF["\x6f\164\160\x54\x79\160\145"] === $this->type_phone_tag) {
            goto kD;
        }
        $this->processEmailAndSendOTP($aF);
        goto fK;
        kD:
        $this->processPhoneAndSendOTP($aF);
        fK:
    }
    private function processPhoneAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\165\163\x65\x72\x5f\x76\x61\154\165\145", $od)) {
            goto jz;
        }
        $Zs = sanitize_text_field($od["\165\x73\x65\x72\x5f\x76\x61\154\165\145"]);
        SessionUtils::add_phone_verified($this->form_session_var, $Zs);
        $this->send_challenge('', null, null, $Zs, VerificationType::PHONE);
        goto Q4;
        jz:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        Q4:
    }
    private function processEmailAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\145\162\137\x76\141\154\x75\x65", $od)) {
            goto ci;
        }
        $Zs = sanitize_email($od["\165\163\145\162\137\x76\141\154\x75\x65"]);
        SessionUtils::add_email_verified($this->form_session_var, $Zs);
        $this->send_challenge('', $Zs, null, null, VerificationType::EMAIL);
        goto Sf;
        ci:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        Sf:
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
            goto VS;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        VS:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto YG;
        }
        return;
        YG:
        if (!(!current_user_can("\x6d\x61\156\x61\147\x65\137\x6f\160\164\x69\x6f\x6e\163") || !check_admin_referer($this->admin_nonce))) {
            goto gC;
        }
        return;
        gC:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\x66\154\165\x65\x6e\164\x66\157\x72\x6d\137\x63\x6f\x6e\x76\x5f\145\156\141\142\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\146\154\165\x65\156\x74\146\x6f\162\155\137\x63\143\x76\137\x65\x6e\141\142\x6c\145\137\164\x79\x70\145");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\x66\154\x75\145\x6e\x74\146\157\162\155\137\143\x63\x76\x5f\145\156\141\142\154\x65", $this->is_form_enabled);
        update_mo_option("\146\x6c\165\x65\x6e\x74\146\157\x72\x6d\137\143\143\166\x5f\145\156\141\142\x6c\x65\x5f\x74\x79\x70\145", $this->otp_type);
        update_mo_option("\146\x6c\x75\x65\156\164\146\x6f\x72\155\137\x63\x63\166\x5f\146\157\x72\155\x73", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\x66\x6c\165\145\x6e\164\x63\x63\166\x66\x6f\x72\x6d\x5f\146\157\x72\x6d", $od)) {
            goto Gk;
        }
        return $form;
        Gk:
        foreach (array_filter($od["\x66\x6c\x75\x65\x6e\164\x63\x63\166\146\157\x72\x6d\x5f\146\x6f\162\155"]["\x66\157\x72\155"]) as $j1 => $no) {
            $j1 = sanitize_text_field($j1);
            $form[sanitize_text_field($no)] = array("\145\x6d\x61\x69\x6c\153\x65\x79" => sanitize_text_field($od["\146\154\x75\x65\x6e\x74\x63\143\166\x66\x6f\x72\x6d\137\x66\x6f\x72\155"]["\x65\x6d\141\x69\154\x6b\x65\x79"][$j1]), "\160\150\x6f\156\x65\x6b\x65\x79" => sanitize_text_field($od["\x66\x6c\165\145\x6e\x74\x63\x63\x76\146\x6f\162\x6d\x5f\x66\x6f\x72\x6d"]["\160\x68\x6f\x6e\x65\x6b\145\171"][$j1]), "\x70\150\x6f\156\145\x5f\x73\150\157\x77" => sanitize_text_field($od["\x66\154\x75\x65\156\x74\143\143\x76\x66\x6f\162\155\137\x66\157\x72\x6d"]["\160\x68\x6f\156\x65\153\x65\x79"][$j1]), "\x65\x6d\141\151\154\137\163\x68\157\x77" => sanitize_text_field($od["\x66\154\x75\145\x6e\x74\143\x63\166\146\157\162\x6d\137\x66\x6f\x72\155"]["\x65\155\141\x69\x6c\x6b\x65\171"][$j1]));
            lE:
        }
        m2:
        return $form;
    }
}
Vj:
