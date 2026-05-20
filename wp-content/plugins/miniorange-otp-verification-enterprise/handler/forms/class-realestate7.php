<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\123\120\x41\x54\110")) {
    goto myZ;
}
exit;
myZ:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Objects\BaseMessages;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
if (class_exists("\122\x65\x61\x6c\x45\163\x74\141\x74\x65\67")) {
    goto Cus;
}
class RealEstate7 extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_key = "\x52\105\x41\114\137\x45\x53\x54\101\124\x45\137\67";
        $this->form_session_var = FormSessionVars::REALESTATE_7;
        $this->is_form_enabled = get_mo_option("\x72\145\141\154\145\163\164\141\164\145\x5f\x65\x6e\141\142\154\x65");
        $this->type_phone_tag = "\x6d\x6f\137\162\x65\x61\x6c\x65\x73\x74\x61\164\145\x5f\x63\x6f\x6e\164\x61\x63\x74\x5f\x70\150\x6f\x6e\145\x5f\x65\156\x61\x62\154\145";
        $this->type_email_tag = "\x6d\157\137\x72\145\x61\x6c\145\163\164\141\x74\x65\137\143\x6f\x6e\164\x61\143\x74\x5f\145\x6d\x61\151\154\137\145\x6e\x61\142\x6c\x65";
        $this->form_name = mo_("\122\x65\141\154\40\105\163\x74\141\164\145\40\x37\x20\120\x72\157\40\x54\x68\x65\155\145");
        $this->form_documents = MoFormDocs::REALESTATE7_THEME_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->phone_form_id = "\x23\155\x6f\137\x63\x74\x5f\165\x73\x65\x72\137\160\x68\x6f\x6e\145";
        $this->generate_otp_action = "\x6d\x69\x6e\151\x6f\x72\141\x6e\147\145\55\162\145\x61\x6c\x2d\x65\163\164\x61\x74\145\55\x37\x2d\x73\x65\156\x64\x2d\x6f\164\x70";
        $this->validate_otp_action = "\x6d\x69\156\x69\x6f\x72\141\156\x67\145\x2d\x72\x65\x61\x6c\55\145\163\164\141\x74\145\x2d\67\x2d\x76\145\x72\x69\146\171\55\x63\x6f\144\145";
        $this->otp_type = get_mo_option("\x72\145\x61\x6c\x65\x73\x74\141\x74\x65\137\157\164\160\x5f\164\171\x70\x65");
        $this->form_documents = MoFormDocs::REALESTATE7_THEME_LINK;
        $this->button_text = $this->setButtonText();
        $this->verify_button_text = get_mo_option("\x72\145\x61\154\145\x73\x74\x61\164\x65\x5f\166\145\x72\151\x66\x79\x5f\x62\165\x74\164\x6f\156\137\x74\x65\170\x74");
        $this->verify_button_text = !MoUtility::is_blank($this->verify_button_text) ? $this->verify_button_text : mo_("\126\x65\x72\151\x66\x79\x20\117\x54\120");
        add_action("\x77\x70\x5f\145\156\161\x75\x65\x75\x65\137\x73\143\x72\151\x70\x74\x73", array($this, "\141\x64\x64\x50\x68\x6f\156\145\x46\151\145\x6c\x64\123\143\x72\151\x70\164"));
        add_action("\167\x70\x5f\141\x6a\x61\170\137{$this->generate_otp_action}", array($this, "\x73\x65\156\x64\137\x6f\164\x70"));
        add_action("\167\x70\x5f\x61\x6a\x61\x78\137\x6e\157\160\162\151\166\x5f{$this->generate_otp_action}", array($this, "\x73\145\x6e\144\x5f\x6f\164\x70"));
        add_action("\167\160\137\x61\152\141\x78\x5f{$this->validate_otp_action}", array($this, "\x70\162\157\143\x65\x73\x73\x46\157\162\155\101\x6e\144\x56\141\154\x69\x64\141\x74\x65\x4f\124\x50"));
        add_action("\167\160\x5f\x61\x6a\141\170\137\x6e\157\x70\x72\x69\166\137{$this->validate_otp_action}", array($this, "\160\x72\x6f\x63\145\x73\x73\106\157\162\155\x41\156\x64\126\x61\x6c\151\144\x61\x74\x65\117\x54\x50"));
        $this->form_details = array("\143\164\x5f\x72\145\147\x69\163\x74\162\x61\164\151\157\156\137\x66\x6f\x72\155" => array("\160\150\x6f\156\x65\x6b\x65\171" => "\155\157\x5f\143\x74\x5f\165\x73\x65\x72\137\160\x68\157\x6e\x65", "\145\x6d\141\x69\154\x6b\x65\x79" => "\143\x74\x5f\165\163\x65\x72\137\x65\155\x61\151\154"));
        if (isset($_POST["\157\160\x74\x69\157\156"])) {
            goto vFB;
        }
        return;
        vFB:
        switch (trim(sanitize_text_field(wp_unslash($_POST["\157\160\164\151\x6f\156"])))) {
            case "\162\145\x61\x6c\x65\163\x74\x61\164\145\x5f\162\x65\147\151\163\x74\145\162":
                if (isset($_POST["\143\x74\137\162\145\x67\151\163\x74\x65\x72\137\x6e\x6f\156\143\x65"])) {
                    goto Hkf;
                }
                ct_errors()->add("\x50\x6c\x65\x61\x73\x65\40\126\141\x6c\x69\144\x61\x74\x65", __(MoMessages::showMessage(BaseMessages::INVALID_OP), "\x63\x6f\156\x74\145\x6d\160\157"));
                Hkf:
                if (wp_verify_nonce(sanitize_key(wp_unslash($_POST["\143\x74\x5f\162\145\x67\151\163\164\x65\x72\137\156\157\x6e\143\145"])), "\143\164\x2d\162\x65\147\151\x73\x74\x65\162\x2d\x6e\157\x6e\143\145")) {
                    goto ZbB;
                }
                ct_errors()->add("\x50\x6c\x65\x61\163\x65\x20\126\141\154\x69\144\141\x74\145", __(MoMessages::showMessage(BaseMessages::INVALID_OP), "\143\x6f\x6e\x74\x65\x6d\x70\157"));
                ZbB:
                $od = MoUtility::mo_sanitize_array($_POST);
                $this->sanitizeAndRouteData($od);
                goto Y85;
        }
        A1M:
        Y85:
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto nNn;
        }
        $this->unset_otp_session_variables();
        return;
        nNn:
    }
    private function setButtonText()
    {
        if (strcasecmp(get_mo_option("\162\145\141\154\145\x73\x74\141\x74\x65\137\157\x74\160\x5f\x74\x79\x70\x65"), $this->type_phone_tag) === 0) {
            goto SeO;
        }
        return mo_("\x53\x65\156\x64\40\117\124\120\40\x74\157\40\105\x6d\x61\x69\154");
        goto jM3;
        SeO:
        return mo_("\x53\x65\156\x64\x20\x4f\x54\120\40\164\x6f\x20\120\150\157\156\145");
        jM3:
    }
    private function sanitizeAndRouteData($od)
    {
        $Cx = key($this->form_details);
        if (array_key_exists($Cx, $this->form_details)) {
            goto LD6;
        }
        return;
        LD6:
        if (!(0 === strcasecmp($this->otp_type, $this->type_phone_tag) || 0 === strcasecmp($this->otp_type, $this->type_both_tag))) {
            goto GwX;
        }
        $this->processPhone(sanitize_text_field($od["\155\157\137\x63\x74\x5f\165\163\145\162\137\160\150\x6f\156\145"]));
        GwX:
        if (!(0 === strcasecmp($this->otp_type, $this->type_email_tag) || 0 === strcasecmp($this->otp_type, $this->type_both_tag))) {
            goto AKD;
        }
        $this->processEmail(sanitize_email($od["\143\x74\137\165\x73\145\x72\x5f\145\x6d\141\151\x6c"]));
        AKD:
    }
    public function send_otp()
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto wnz;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        wnz:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto PMn;
        }
        $this->processEmailAndSendOTP($od);
        goto Ur0;
        PMn:
        $this->processPhoneAndSendOTP($od);
        Ur0:
    }
    private function processEmailAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\162\x5f\x65\155\x61\151\x6c", $od)) {
            goto Q59;
        }
        $G6 = sanitize_email($od["\x75\x73\x65\x72\137\145\155\x61\x69\x6c"]);
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge('', $G6, null, null, VerificationType::EMAIL);
        goto es0;
        Q59:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        es0:
    }
    private function processPhoneAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\x65\162\137\160\150\157\156\x65", $od)) {
            goto P7r;
        }
        $uv = sanitize_text_field($od["\x75\x73\145\x72\x5f\x70\150\157\156\145"]);
        SessionUtils::add_phone_verified($this->form_session_var, $uv);
        $this->send_challenge('', null, null, $uv, VerificationType::PHONE);
        goto PBi;
        P7r:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        PBi:
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto BVV;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        BVV:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto fdy;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        fdy:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge(sanitize_text_field($od["\x6f\164\x70\124\x79\x70\x65"]), null, sanitize_text_field($od["\157\164\x70\x5f\164\157\153\x65\156"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, sanitize_text_field($od["\157\x74\160\x54\x79\160\145"]))) {
            goto z_c;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto A73;
        z_c:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        A73:
    }
    private function checkIntegrity($od)
    {
        if (sanitize_text_field($od["\157\x74\160\124\171\160\x65"]) === "\160\150\157\x6e\145") {
            goto nYb;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email(sanitize_email($od["\x75\x73\145\x72\137\x65\155\x61\x69\x6c"])))) {
            goto LeK;
        }
        goto Qi2;
        nYb:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field(sanitize_text_field($od["\165\163\145\x72\137\x70\150\157\156\145"])))) {
            goto TkU;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        TkU:
        goto Qi2;
        LeK:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        Qi2:
    }
    public function unset_otp_session_variables()
    {
        Sessionutils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    private function processPhone($ye)
    {
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto JfV;
        }
        ct_errors()->add("\120\x6c\145\x61\x73\x65\x20\x56\141\154\151\x64\141\x74\145", __(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE), "\x63\x6f\156\x74\x65\155\160\157"));
        JfV:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($ye))) {
            goto emp;
        }
        ct_errors()->add("\x50\154\x65\x61\x73\x65\40\x56\141\154\x69\144\141\164\145", __(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), "\143\157\x6e\164\145\155\x70\157"));
        emp:
    }
    private function processEmail($XZ)
    {
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto lfz;
        }
        ct_errors()->add("\120\154\x65\x61\163\145\x20\x56\x61\x6c\x69\144\141\164\x65", __(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE), "\143\157\156\x74\x65\155\160\157"));
        lfz:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_text_field($XZ))) {
            goto zvC;
        }
        ct_errors()->add("\x50\154\x65\141\163\x65\x20\126\x61\154\x69\x64\x61\x74\x65", __(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), "\143\x6f\156\x74\x65\x6d\x70\x6f"));
        zvC:
    }
    public function addPhoneFieldScript()
    {
        wp_register_script("\x72\145\141\154\x45\163\x74\x61\x74\145\x37\x53\x63\x72\151\x70\164", MOV_URL . "\151\156\143\x6c\x75\x64\x65\163\x2f\x6a\163\57\x72\145\x61\x6c\x45\163\x74\141\x74\145\x37\x53\143\162\x69\160\164\x2e\155\x69\x6e\x2e\152\163\x3f\x76\x65\162\163\x69\157\x6e\75" . MOV_VERSION, array("\152\x71\165\145\162\171"), MOV_VERSION, true);
        wp_localize_script("\162\x65\x61\154\105\163\x74\141\x74\145\67\x53\143\x72\151\x70\164", "\x72\145\141\154\x45\163\164\x61\164\145\67\123\x63\x72\151\160\164", array("\x73\x69\x74\145\125\122\x4c" => wp_ajax_url(), "\x6f\x74\x70\124\x79\160\145" => $this->ajax_processing_fields(), "\146\157\162\155\104\x65\164\x61\151\154\x73" => $this->form_details, "\142\x75\x74\x74\x6f\x6e\x74\x65\170\x74" => $this->button_text, "\166\x61\x6c\151\x64\x61\x74\145\x64" => $this->getSessionDetails(), "\151\x6d\x67\x55\x52\114" => MOV_LOADER_URL, "\146\x69\145\154\144\x54\145\170\x74" => mo_("\105\156\164\145\x72\40\x4f\124\x50\x20\150\145\x72\145"), "\x76\x65\162\x69\x66\171\124\145\170\x74" => $this->verify_button_text, "\147\156\157\156\143\145" => wp_create_nonce($this->nonce), "\156\x6f\156\x63\x65\x4b\x65\x79" => wp_create_nonce($this->nonce_key), "\x76\156\157\156\x63\145" => wp_create_nonce($this->nonce), "\147\x61\x63\164\x69\157\x6e" => $this->generate_otp_action, "\166\x61\x63\164\151\157\x6e" => $this->validate_otp_action));
        wp_enqueue_script("\162\145\x61\154\105\163\x74\141\x74\x65\67\123\x63\x72\151\160\x74");
    }
    private function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function get_phone_number_selector($hG)
    {
        if (!(self::is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto n7M;
        }
        array_push($hG, $this->phone_form_id);
        n7M:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto GbO;
        }
        return;
        GbO:
        $this->is_form_enabled = $this->sanitize_form_post("\162\145\x61\x6c\145\x73\164\x61\164\145\137\145\156\x61\x62\154\145");
        $this->otp_type = $this->sanitize_form_post("\162\145\x61\154\x65\x73\164\141\164\x65\x5f\x63\157\x6e\x74\141\x63\164\x5f\164\171\160\145");
        $this->verify_button_text = $this->sanitize_form_post("\162\145\x61\154\145\163\164\x61\164\x65\137\x76\145\x72\x69\x66\171\x5f\x62\x75\164\164\157\x6e\137\x74\145\170\164");
        update_mo_option("\x72\x65\141\154\x65\163\x74\141\x74\x65\x5f\145\156\141\142\x6c\145", $this->is_form_enabled);
        update_mo_option("\162\145\x61\x6c\145\x73\164\141\x74\x65\137\x6f\164\x70\x5f\x74\x79\160\x65", $this->otp_type);
        update_mo_option("\x72\x65\x61\x6c\145\x73\164\x61\x74\x65\137\x76\145\x72\x69\x66\x79\137\142\x75\164\x74\x6f\x6e\137\x74\145\170\164", $this->verify_button_text);
    }
}
Cus:
