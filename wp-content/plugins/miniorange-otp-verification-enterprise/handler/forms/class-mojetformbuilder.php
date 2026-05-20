<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\120\101\x54\110")) {
    goto re;
}
exit;
re:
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
if (class_exists("\x4d\157\x4a\145\164\106\157\x72\155\x42\x75\x69\154\x64\145\x72")) {
    goto PO;
}
class MoJetFormBuilder extends FormHandler implements IFormHandler
{
    use Instance;
    public $error_message;
    public $form_id;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::JET_BUILDER_FORM;
        $this->phone_form_id = array();
        $this->form_key = "\112\x45\124\137\x42\x55\111\114\104\105\122\137\106\117\122\115";
        $this->type_phone_tag = "\155\x6f\137\152\x65\x74\146\x6f\x72\x6d\x62\165\151\154\144\145\162\137\160\x68\x6f\156\x65\x5f\x65\156\x61\142\x6c\145";
        $this->type_email_tag = "\155\157\137\152\x65\x74\x66\157\x72\155\x62\x75\151\x6c\144\x65\162\x5f\x65\x6d\141\151\x6c\x5f\x65\156\x61\142\154\x65";
        $this->form_name = mo_("\x4a\145\x74\x46\157\162\x6d\x42\x75\x69\x6c\x64\x65\x72\40\x43\x6f\156\x74\x61\x63\164\x20\106\157\x72\155\x73\x20\55\x20\103\x72\157\x63\x6f\142\154\157\143\153");
        $this->is_form_enabled = get_mo_option("\152\x65\x74\x66\157\x72\155\x62\165\x69\154\144\145\162\x5f\x65\x6e\x61\142\154\145");
        $this->button_text = get_mo_option("\152\145\164\146\157\x72\x6d\x62\x75\x69\154\144\145\x72\137\x62\x75\164\164\x6f\156\x5f\164\145\170\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x53\145\156\x64\40\117\124\120");
        $this->verify_button_text = get_mo_option("\x6a\145\x74\x66\x6f\x72\155\x62\x75\x69\154\144\145\162\x5f\166\x65\x72\151\146\x79\x5f\x62\165\164\164\x6f\x6e\137\164\145\x78\x74");
        $this->verify_button_text = !MoUtility::is_blank($this->verify_button_text) ? $this->verify_button_text : mo_("\x56\145\x72\151\x66\x79\x20\117\124\120");
        $this->generate_otp_action = "\155\151\x6e\x69\x6f\x72\x61\156\x67\x65\55\x6a\145\x74\145\156\x67\x69\x6e\x65\146\157\162\155\55\163\x65\x6e\144\55\157\x74\x70";
        $this->validate_otp_action = "\x6d\151\x6e\x69\x6f\x72\141\x6e\147\145\55\x6a\x65\164\x65\156\147\151\156\x65\146\157\162\x6d\x2d\x76\145\162\151\146\171\x2d\x63\x6f\x64\x65";
        $this->form_documents = MoFormDocs::JETFORM_BUILDER_LINK;
        $this->error_message = '';
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x6a\x65\164\x66\157\x72\155\142\165\151\154\144\145\162\137\x65\x6e\141\142\154\x65\x5f\164\171\x70\145");
        $this->form_details = maybe_unserialize(get_mo_option("\152\145\x74\x66\157\162\155\x62\165\151\154\x64\145\x72\x5f\146\x6f\x72\155\x73"));
        if (!empty($this->form_details)) {
            goto Ai;
        }
        return;
        Ai:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto NO;
        }
        foreach ($this->form_details as $j1 => $no) {
            $this->form_id = $j1;
            array_push($this->phone_form_id, "\43" . $no["\160\150\157\x6e\x65\153\145\x79"]);
            DA:
        }
        bK:
        NO:
        add_action("\167\x70\x5f\145\156\x71\x75\145\x75\x65\137\163\143\x72\151\x70\164\x73", array($this, "\155\x6f\x5f\145\156\x71\x75\x65\x75\x65\x5f\152\145\164\146\157\x72\155\x62\x75\x69\154\144\x65\162\137\163\x63\x72\x69\160\164\163"));
        add_action("\x6a\145\x74\x2d\x66\x6f\x72\x6d\55\142\165\151\x6c\144\145\162\57\x66\157\162\155\x2d\150\141\156\x64\x6c\145\x72\x2f\x62\x65\146\157\x72\x65\55\163\145\x6e\144", array($this, "\166\141\x6c\x69\x64\141\164\x65\137\x66\157\162\x6d"), 1, 1);
        add_filter("\x6a\x65\x74\x2d\146\142\x2f\x72\x65\x73\x70\x6f\x6e\x73\x65\x2d\x68\x61\156\144\x6c\x65\x72\57\x71\165\145\162\171\x2d\x61\162\x67\163", array($this, "\163\x65\x74\x65\x72\162\x6f\x72\x73"), 1, 2);
        add_action("\152\x65\x74\55\x66\x6f\162\x6d\x2d\142\165\x69\154\x64\x65\x72\57\x66\x6f\162\155\55\x68\141\x6e\144\154\145\x72\x2f\x61\146\164\145\162\55\x73\145\156\x64", array($this, "\165\156\163\145\x74\137\157\x74\160\137\x73\x65\163\163\x69\157\x6e\x5f\166\141\x72\151\141\142\154\x65\163"));
        add_action("\167\x70\137\x61\152\141\170\137{$this->generate_otp_action}", array($this, "\155\x6f\x5f\x73\145\156\x64\x5f\x6f\164\x70"));
        add_action("\167\x70\x5f\x61\152\x61\x78\x5f\x6e\x6f\x70\x72\151\x76\x5f{$this->generate_otp_action}", array($this, "\x6d\157\x5f\x73\x65\x6e\x64\137\x6f\164\160"));
        add_action("\x77\x70\137\141\152\141\170\137{$this->validate_otp_action}", array($this, "\x70\x72\x6f\x63\145\163\163\x5f\146\x6f\x72\155\x5f\141\x6e\144\x5f\166\x61\x6c\x69\144\141\164\145\137\157\164\160"));
        add_action("\167\x70\x5f\141\152\x61\170\137\x6e\x6f\160\162\151\166\x5f{$this->validate_otp_action}", array($this, "\x70\x72\x6f\143\145\x73\163\x5f\146\157\x72\155\137\x61\x6e\x64\x5f\166\x61\154\151\144\x61\164\145\x5f\x6f\x74\x70"));
        add_action("\x77\160\x5f\141\152\141\x78\x5f\x6d\157\137\152\145\x74\x66\x6f\162\155\x5f\143\150\x65\143\x6b\137\146\x69\145\x6c\144", array($this, "\143\150\x65\143\x6b\137\x66\x69\145\x6c\x64\x5f\x69\156\164\x65\147\162\x69\x74\171"));
        add_action("\167\160\x5f\141\152\141\x78\x5f\x6e\x6f\160\x72\x69\x76\x5f\x6d\157\x5f\152\145\x74\x66\x6f\x72\155\137\143\x68\x65\143\153\x5f\x66\151\x65\154\x64", array($this, "\x63\x68\x65\x63\153\137\146\151\145\x6c\x64\x5f\151\x6e\x74\x65\147\162\x69\x74\171"));
    }
    public function seterrors($bS, $NE)
    {
        $bS["\x73\164\x61\164\165\163"] = $this->error_message;
        return $bS;
    }
    public function validate_form($form)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $Cx = $form->form_id;
        if (array_key_exists($Cx, $this->form_details)) {
            goto lV;
        }
        return;
        lV:
        $lK = $this->form_details[$Cx];
        if (!($this->otp_type === $this->type_email_tag)) {
            goto l9;
        }
        $this->processEmail($lK, $form, $Cx, $od);
        l9:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto y5;
        }
        $this->processPhone($lK, $form, $Cx, $od);
        y5:
    }
    public function mo_enqueue_jetformbuilder_scripts()
    {
        wp_register_script("\x6a\145\164\146\157\162\x6d\142\165\x69\154\x64\x65\x72", MOV_URL . "\x69\156\x63\154\x75\x64\x65\x73\x2f\x6a\x73\57\x6a\145\164\x66\157\x72\155\x62\165\151\154\x64\145\x72\56\x6d\x69\x6e\x2e\152\163", array("\x6a\x71\165\145\x72\x79"), MOV_VERSION, false);
        wp_localize_script("\152\145\x74\146\x6f\x72\155\x62\165\x69\154\x64\145\x72", "\152\145\164\146\x6f\162\155\x62\165\151\x6c\144\x65\x72", array("\163\151\164\x65\x55\x52\x4c" => wp_ajax_url(), "\157\x74\x70\x54\171\160\x65" => $this->ajax_processing_fields(), "\x66\x6f\162\155\104\145\x74\x61\151\154\x73" => $this->form_details, "\142\x75\x74\x74\x6f\156\x74\x65\170\x74" => $this->button_text, "\166\145\x72\151\146\x79\142\x75\x74\164\157\156\x74\145\170\x74" => $this->verify_button_text, "\x76\x61\x6c\151\x64\141\164\x65\144" => $this->getSessionDetails(), "\x66\151\145\x6c\x64\124\x65\170\x74" => mo_("\x45\x6e\164\145\x72\40\x4f\x54\120\40\x68\x65\162\x65"), "\x6e\157\x6e\143\x65" => wp_create_nonce($this->nonce), "\x6e\157\x6e\143\145\113\145\x79" => wp_create_nonce($this->nonce_key), "\147\141\143\164\151\157\156" => $this->generate_otp_action, "\x76\x61\143\x74\x69\x6f\x6e" => $this->validate_otp_action, "\x63\141\143\x74\151\157\156" => "\155\x6f\137\152\145\x74\146\157\x72\x6d\137\143\150\145\x63\x6b\x5f\146\151\x65\x6c\x64"));
        wp_enqueue_script("\152\145\164\146\x6f\162\x6d\142\165\x69\154\144\x65\162");
    }
    public function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto fO;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        fO:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ("\x6d\x6f\x5f\x6a\x65\164\146\157\x72\x6d\142\165\151\x6c\x64\145\x72\x5f" . $od["\157\164\x70\124\171\160\145"] . "\x5f\x65\156\x61\142\x6c\145" === $this->type_phone_tag) {
            goto Yx;
        }
        $this->mo_process_email_and_start_otp_verification($od);
        goto vY;
        Yx:
        $this->mo_process_phone_and_start_otp_verification($od);
        vY:
    }
    private function mo_process_email_and_start_otp_verification($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\x65\162\x5f\x65\155\x61\x69\x6c", $od)) {
            goto js;
        }
        SessionUtils::add_email_verified($this->form_session_var, $od["\x75\x73\145\162\x5f\145\x6d\141\x69\x6c"]);
        $this->send_challenge('', $od["\165\163\145\162\x5f\145\x6d\x61\151\x6c"], null, null, VerificationType::EMAIL);
        goto Y0;
        js:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        Y0:
    }
    private function mo_process_phone_and_start_otp_verification($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\x72\137\160\150\x6f\156\145", $od)) {
            goto FM;
        }
        SessionUtils::add_phone_verified($this->form_session_var, $od["\165\163\145\x72\x5f\x70\150\157\x6e\x65"]);
        $this->send_challenge('', null, null, $od["\165\x73\145\162\x5f\160\x68\x6f\156\x65"], VerificationType::PHONE);
        goto lN;
        FM:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        lN:
    }
    public function process_form_and_validate_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto QC;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        QC:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto ZY;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        ZY:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge($od["\x6f\164\x70\124\171\160\x65"], null, $od["\x6f\x74\x70\x5f\x74\157\x6b\145\x6e"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $od["\x6f\164\160\124\171\160\145"])) {
            goto ix;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto c0;
        ix:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        c0:
    }
    private function checkIntegrity($od)
    {
        if ("\x70\150\157\x6e\145" === $od["\x6f\x74\x70\124\171\x70\145"]) {
            goto FC;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\165\163\145\x72\x5f\x65\155\x61\x69\x6c"])) {
            goto A3;
        }
        goto sf;
        FC:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\165\x73\x65\x72\137\160\150\x6f\156\145"])) {
            goto jS;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        jS:
        goto sf;
        A3:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        sf:
    }
    private function processEmail($lK, $form, $Cx, $od)
    {
        $rv = $od[$lK["\x65\x6d\x61\x69\154\153\145\x79"]];
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto SD;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $rv)) {
            goto N4;
        }
        goto KV;
        SD:
        $this->error_message = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        goto KV;
        N4:
        $this->error_message = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        KV:
    }
    private function processPhone($lK, $form, $Cx, $od)
    {
        $rv = $od[$lK["\x70\x68\157\x6e\x65\x6b\145\171"]];
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto Q0;
        }
        if (!SessionUtils::is_phone_verified_match($this->form_session_var, $rv)) {
            goto yP;
        }
        goto Yl;
        Q0:
        $this->error_message = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        goto Yl;
        yP:
        $this->error_message = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        Yl:
    }
    public function check_field_integrity()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Xo;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        Xo:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ("\160\x68\x6f\x6e\145" === $od["\x6f\164\160\x54\171\x70\x65"]) {
            goto Tc;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\x75\x73\x65\x72\137\145\155\141\x69\x6c"])) {
            goto Gg;
        }
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        goto fo;
        Tc:
        if (!SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x75\163\x65\x72\137\x70\150\157\x6e\x65"])) {
            goto l8;
        }
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        goto K6;
        l8:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        K6:
        goto fo;
        Gg:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        fo:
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
            goto R4;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        R4:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto yn;
        }
        return;
        yn:
        if (!(!array_key_exists("\152\x65\x74\x66\157\162\x6d\x62\165\151\154\x64\145\x72\137\146\157\162\x6d", $_POST) || !check_admin_referer($this->admin_nonce))) {
            goto aY;
        }
        return;
        aY:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\x6a\145\164\x66\x6f\162\155\142\x75\x69\x6c\x64\x65\x72\x5f\145\x6e\x61\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\152\145\164\146\x6f\162\x6d\142\x75\x69\154\144\x65\x72\137\145\156\141\x62\154\x65\x5f\x74\x79\160\x65");
        $this->button_text = $this->sanitize_form_post("\x6a\x65\x74\146\x6f\162\155\142\165\151\154\144\x65\162\137\x62\x75\164\x74\157\x6e\137\x74\145\170\x74");
        $this->verify_button_text = $this->sanitize_form_post("\152\x65\164\x66\157\162\155\142\x75\151\154\144\x65\x72\x5f\x76\145\162\151\146\x79\137\x62\165\x74\164\x6f\156\137\164\x65\170\164");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\152\x65\164\146\157\x72\x6d\x62\x75\x69\x6c\x64\145\x72\137\x65\x6e\x61\x62\154\145", $this->is_form_enabled);
        update_mo_option("\x6a\145\x74\x66\157\162\155\142\x75\151\x6c\144\x65\162\x5f\x65\x6e\141\142\x6c\x65\x5f\x74\x79\160\145", $this->otp_type);
        update_mo_option("\x6a\145\164\146\x6f\162\155\142\x75\x69\x6c\144\145\x72\137\x62\x75\164\164\x6f\x6e\137\x74\x65\170\164", $this->button_text);
        update_mo_option("\x6a\x65\x74\146\157\x72\155\x62\165\151\x6c\144\x65\x72\137\x76\145\x72\x69\x66\x79\137\142\x75\x74\164\x6f\156\137\164\x65\170\x74", $this->verify_button_text);
        update_mo_option("\152\x65\x74\x66\x6f\x72\x6d\x62\165\x69\154\144\x65\162\137\146\157\162\x6d\x73", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        foreach (array_filter($od["\x6a\x65\164\x66\157\162\155\x62\x75\x69\x6c\144\145\162\137\x66\x6f\162\x6d"]["\146\157\162\155"]) as $j1 => $no) {
            $form[$no] = array("\x65\155\141\x69\x6c\153\x65\x79" => $od["\152\x65\164\146\x6f\x72\155\142\165\151\x6c\x64\x65\x72\137\x66\157\162\155"]["\145\x6d\141\x69\x6c\x6b\x65\171"][$j1], "\x70\x68\157\156\x65\x6b\x65\x79" => $od["\x6a\x65\164\x66\157\x72\155\x62\x75\x69\x6c\x64\x65\162\137\146\157\162\x6d"]["\160\x68\157\156\x65\x6b\145\171"][$j1], "\x70\150\x6f\156\145\x5f\x73\150\157\x77" => $od["\x6a\x65\164\146\x6f\162\155\142\x75\x69\154\144\145\162\137\146\x6f\x72\155"]["\x70\x68\x6f\x6e\x65\x6b\145\x79"][$j1], "\x65\155\141\151\x6c\137\x73\x68\x6f\x77" => $od["\x6a\x65\x74\x66\x6f\162\155\x62\165\151\154\x64\145\162\137\x66\x6f\162\x6d"]["\x65\155\141\x69\154\x6b\x65\x79"][$j1]);
            HK:
        }
        pw:
        return $form;
    }
}
PO:
