<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\x53\x50\101\x54\x48")) {
    goto U6;
}
exit;
U6:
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
if (class_exists("\106\x6c\x75\x65\x6e\x74\106\157\x72\x6d")) {
    goto Vl;
}
class FluentForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::FLUENTFORM;
        $this->phone_form_id = array();
        $this->form_key = "\106\114\125\x45\x4e\124\106\x4f\122\115";
        $this->type_phone_tag = "\155\157\137\146\154\x75\145\156\x74\x66\x6f\162\x6d\x5f\x70\150\x6f\156\145\x5f\x65\x6e\x61\142\x6c\145";
        $this->type_email_tag = "\155\x6f\137\x66\x6c\x75\x65\x6e\164\146\157\x72\155\137\145\x6d\x61\x69\154\137\145\156\x61\142\x6c\x65";
        $this->type_both_tag = "\x6d\157\x5f\146\154\x75\x65\x6e\x74\x66\157\162\155\137\x62\157\164\x68\137\145\156\x61\x62\154\x65";
        $this->form_name = mo_("\106\x6c\x75\x65\x6e\x74\x20\106\x6f\162\155");
        $this->is_form_enabled = get_mo_option("\x66\x6c\x75\x65\156\164\146\x6f\x72\x6d\x5f\145\x6e\141\142\x6c\x65");
        $this->generate_otp_action = "\x6d\x69\156\151\x6f\162\x61\156\147\x65\55\x66\154\165\x65\156\164\x66\157\x72\155\x2d\163\x65\156\x64\55\x6f\x74\x70";
        $this->validate_otp_action = "\155\x69\156\151\x6f\x72\141\156\x67\145\55\146\154\x75\145\x6e\164\x66\157\x72\155\x2d\166\145\x72\x69\x66\171\55\143\x6f\144\145";
        $this->form_documents = MoFormDocs::FLUENT_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\146\154\x75\x65\x6e\x74\x66\x6f\x72\155\x5f\145\156\x61\x62\x6c\x65\x5f\164\x79\x70\145");
        $this->form_details = maybe_unserialize(get_mo_option("\x66\x6c\x75\x65\156\x74\146\x6f\x72\155\137\x66\x6f\x72\x6d\163"));
        if (!($this->otp_type === $this->type_phone_tag && $this->form_details)) {
            goto Zk;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\43\x66\146\137" . $j1 . "\x5f" . $no["\x70\x68\157\x6e\145\153\145\171"]);
            u_:
        }
        hF:
        Zk:
        add_action("\x66\x6c\x75\x65\x6e\164\146\x6f\x72\x6d\x5f\142\x65\x66\157\162\x65\x5f\x69\156\163\x65\x72\x74\137\163\165\x62\155\x69\x73\x73\151\x6f\x6e", array($this, "\143\150\145\143\153\x5f\x66\x6f\x72\x6d\x5f\163\x75\x62\155\151\x74"), 10, 3);
        add_action("\x77\160\x5f\x65\x6e\161\165\145\x75\145\x5f\163\x63\162\x69\x70\x74\x73", array($this, "\x6d\157\137\x66\154\165\x65\x6e\x74\x5f\x66\x6f\162\155\x5f\x73\x63\x72\x69\160\x74"));
        add_action("\x77\x70\137\141\152\141\170\x5f{$this->generate_otp_action}", array($this, "\163\x65\x6e\x64\137\157\164\x70"));
        add_action("\167\160\137\141\x6a\x61\170\137\156\x6f\x70\162\x69\x76\137{$this->generate_otp_action}", array($this, "\163\x65\156\x64\x5f\157\164\x70"));
    }
    public function mo_fluent_form_script()
    {
        wp_register_script("\x6d\157\x66\x6c\x75\x65\156\x74", MOV_URL . "\151\156\x63\154\165\144\x65\x73\x2f\x6a\x73\x2f\x6d\157\x66\154\165\x65\x6e\x74\x66\x6f\162\x6d\56\x6d\x69\156\x2e\152\x73", array("\x6a\161\165\145\162\171"), MOV_VERSION, true);
        wp_localize_script("\x6d\157\x66\x6c\165\x65\156\164", "\x6d\x6f\146\x6c\x75\145\x6e\164", array("\x73\151\x74\x65\x55\122\114" => wp_ajax_url(), "\x66\157\162\155\x64\145\164\x61\x69\x6c\x73" => $this->form_details, "\157\164\x70\x54\x79\x70\x65" => $this->otp_type, "\x66\157\x72\155\153\x65\171" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x70\150\157\156\145\153\145\171" : "\145\x6d\141\x69\154\153\x65\x79", "\147\x6e\157\x6e\x63\x65" => wp_create_nonce($this->nonce), "\x6e\x6f\x6e\143\145\x4b\x65\x79" => wp_create_nonce($this->nonce_key), "\x67\x61\143\x74\151\157\x6e" => $this->generate_otp_action, "\x69\155\147\x55\122\x4c" => MOV_LOADER_URL));
        wp_enqueue_script("\x6d\x6f\146\x6c\x75\x65\156\164");
    }
    public function check_form_submit($Hk, $od, $form)
    {
        $BV = null === $form["\x66\x6f\x72\155\x5f\151\x64"] ? $form["\x61\164\164\162\151\142\165\x74\x65\x73"]["\x69\x64"] : $form["\146\x6f\x72\x6d\137\151\144"];
        if (array_key_exists($BV, $this->form_details)) {
            goto YX;
        }
        return;
        YX:
        $this->checkIfOTPSent();
        $this->checkIntegrity($Hk, $od, $form);
        $this->validateOTP($Hk, $od, $form);
    }
    public function validateOTP($Hk, $od, $form)
    {
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, sanitize_text_field($od["\145\x6e\164\145\x72\137\x6f\x74\x70"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto VZ;
        }
        wp_send_json_error(array("\155\145\x73\x73\x61\147\x65" => MoMessages::showMessage(MoMessages::INVALID_OTP)), 201);
        exit;
        goto Qu;
        VZ:
        $this->unset_otp_session_variables();
        Qu:
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto CU;
        }
        wp_send_json_error(array("\155\x65\x73\163\141\147\x65" => MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE)), 201);
        exit;
        CU:
    }
    private function checkIntegrity($Hk, $od, $form)
    {
        $wV = $this->form_details[$Hk["\146\157\x72\x6d\137\x69\144"]]["\145\155\141\x69\154\153\x65\171"];
        $Y0 = $this->form_details[$Hk["\x66\x6f\x72\155\x5f\151\144"]]["\x70\x68\x6f\x6e\x65\153\145\171"];
        if ($this->otp_type === $this->type_phone_tag) {
            goto pi;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od[$wV]))) {
            goto Km;
        }
        goto VG;
        pi:
        $ye = MoUtility::process_phone_number($od[$Y0]);
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $ye)) {
            goto fm;
        }
        wp_send_json_error(array("\x6d\x65\163\163\x61\147\145" => MoMessages::showMessage(MoMessages::PHONE_MISMATCH)), 201);
        exit;
        fm:
        goto VG;
        Km:
        wp_send_json_error(array("\155\145\x73\163\141\x67\145" => MoMessages::showMessage(MoMessages::EMAIL_MISMATCH)), 201);
        exit;
        VG:
    }
    public function send_otp()
    {
        if (!isset($_POST[$this->nonce_key])) {
            goto zR;
        }
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Xn;
        }
        return;
        Xn:
        zR:
        $aF = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($aF["\157\x74\160\124\x79\x70\x65"] === $this->type_phone_tag) {
            goto IY;
        }
        $this->processEmailAndSendOTP($aF);
        goto nb;
        IY:
        $this->processPhoneAndSendOTP($aF);
        nb:
    }
    private function processPhoneAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\162\x5f\x76\x61\154\x75\145", $od)) {
            goto Wk;
        }
        $Zs = $od["\x75\163\x65\x72\137\166\x61\x6c\x75\145"];
        $Zs = MoUtility::process_phone_number($Zs);
        SessionUtils::add_phone_verified($this->form_session_var, $Zs);
        $this->send_challenge('', null, null, $Zs, VerificationType::PHONE);
        goto HI;
        Wk:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        HI:
    }
    private function processEmailAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\x65\x72\137\166\x61\154\165\145", $od)) {
            goto Ju;
        }
        $Zs = $od["\x75\163\145\162\137\x76\141\x6c\x75\x65"];
        SessionUtils::add_email_verified($this->form_session_var, $Zs);
        $this->send_challenge('', $Zs, null, null, VerificationType::EMAIL);
        goto ZH;
        Ju:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        ZH:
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
            goto Eh;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        Eh:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto mI;
        }
        return;
        mI:
        if (!(!current_user_can("\x6d\141\x6e\x61\x67\x65\137\157\160\x74\x69\157\156\163") || !check_admin_referer($this->admin_nonce))) {
            goto sn;
        }
        return;
        sn:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\146\154\x75\x65\156\x74\146\157\162\x6d\x5f\x65\156\141\x62\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x66\154\165\145\x6e\x74\x66\x6f\162\x6d\x5f\145\156\x61\x62\x6c\x65\137\x74\171\x70\x65");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\146\x6c\165\145\x6e\x74\x66\x6f\162\155\x5f\145\x6e\141\142\154\x65", $this->is_form_enabled);
        update_mo_option("\146\154\x75\145\x6e\164\x66\x6f\x72\x6d\137\x65\156\x61\x62\154\145\x5f\164\x79\x70\x65", $this->otp_type);
        update_mo_option("\x66\154\165\x65\156\164\x66\x6f\x72\155\x5f\x66\x6f\x72\155\x73", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\x66\x6c\x75\x65\x6e\164\146\157\x72\155\x5f\x66\x6f\162\x6d", $od)) {
            goto fd;
        }
        return $form;
        fd:
        foreach (array_filter($od["\146\154\x75\x65\156\164\146\x6f\162\x6d\137\146\157\x72\155"]["\x66\157\x72\155"]) as $j1 => $no) {
            $j1 = sanitize_text_field($j1);
            $form[sanitize_text_field($no)] = array("\x65\x6d\141\x69\x6c\153\145\x79" => sanitize_text_field($od["\146\x6c\x75\145\156\164\146\157\x72\155\137\x66\x6f\x72\155"]["\x65\155\141\151\154\153\145\171"][$j1]), "\160\150\157\156\145\153\x65\171" => sanitize_text_field($od["\x66\154\x75\145\x6e\164\146\157\162\155\x5f\146\157\162\155"]["\160\x68\x6f\x6e\x65\x6b\145\x79"][$j1]), "\x70\x68\157\156\x65\x5f\x73\x68\x6f\167" => sanitize_text_field($od["\146\x6c\x75\145\x6e\164\146\157\162\155\137\146\x6f\x72\x6d"]["\160\x68\157\156\145\x6b\145\171"][$j1]), "\145\155\x61\151\154\137\x73\150\x6f\x77" => sanitize_text_field($od["\146\x6c\165\145\156\x74\x66\x6f\x72\155\x5f\146\x6f\x72\x6d"]["\x65\155\x61\151\x6c\x6b\x65\x79"][$j1]));
            ZM:
        }
        Vy:
        return $form;
    }
}
Vl:
