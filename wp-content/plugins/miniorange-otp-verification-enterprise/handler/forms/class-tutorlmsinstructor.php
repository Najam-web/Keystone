<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\123\x50\101\x54\x48")) {
    goto g6O;
}
exit;
g6O:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoException;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Helper\MoPHPSessions;
use OTP\Objects\VerificationLogic;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use WP_Error;
if (class_exists("\124\165\164\x6f\162\x4c\115\123\111\x6e\x73\x74\x72\165\143\x74\157\162")) {
    goto z_n;
}
class TutorLMSInstructor extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->form_session_var = FormSessionVars::TUTOR_LMS_INSTRUCTOR_REG_FORM;
        $this->type_phone_tag = "\x6d\x6f\x5f\164\165\x74\x6f\x72\x5f\x6c\155\163\x5f\x70\150\x6f\x6e\145\137\x65\156\141\x62\x6c\x65";
        $this->type_email_tag = "\155\x6f\x5f\164\x75\164\x6f\162\x5f\x6c\155\163\137\145\x6d\141\151\154\137\145\156\x61\142\x6c\x65";
        $this->type_both_tag = "\x6d\157\x5f\164\x75\164\157\162\137\x6c\x6d\x73\137\142\157\164\x68\x5f\145\x6e\141\142\154\x65";
        $this->phone_form_id = "\151\156\x70\165\x74\133\156\141\x6d\x65\75\165\163\145\x72\137\160\x68\157\156\145\135";
        $this->form_key = "\124\125\124\x4f\122\x5f\x4c\115\x53\x5f\111\116\123\x54\x52\x55\103\124\117\x52\137\x52\x45\x47\137\106\117\122\115";
        $this->form_name = mo_("\x54\x75\x74\157\x72\x20\114\x4d\123\x20\x49\x6e\x73\x74\x72\x75\143\x74\x6f\162\40\122\145\147\x69\163\x74\x72\141\x74\x69\x6f\156\40\106\157\x72\x6d");
        $this->is_form_enabled = get_mo_option("\x74\165\164\x6f\162\137\154\155\x73\x5f\144\145\x66\141\x75\154\x74\x5f\x65\156\x61\142\154\x65");
        $this->button_text = get_mo_option("\164\x75\x74\x6f\x72\137\154\x6d\163\137\142\165\164\164\x6f\156\x5f\164\145\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\x6c\151\143\x6b\x20\x48\x65\162\x65\40\164\157\x20\x73\x65\156\x64\x20\x4f\124\120");
        $this->form_documents = MoFormDocs::TUTOR_LMS_INSTRUCTOR_FORM_LINK;
        $this->generate_otp_action = "\x6d\157\137\x74\x75\x74\157\x72\x5f\x73\145\x6e\x64\x5f\157\164\x70\137\x61\x63\x74\x69\157\156";
        $this->is_ajax_form = false;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->is_ajax_form = get_mo_option("\x74\165\164\x6f\162\x5f\x6c\155\x73\x5f\x69\163\x5f\141\x6a\x61\x78\137\x66\x6f\x72\155");
        $this->otp_type = get_mo_option("\x74\x75\164\157\x72\137\154\x6d\163\137\145\156\141\x62\154\145\137\164\x79\160\145");
        $this->restrict_duplicates = get_mo_option("\x74\165\164\157\x72\137\x6c\155\x73\x5f\x72\145\x73\x74\x72\151\143\164\x5f\x64\165\x70\154\151\143\141\164\x65\163");
        if (!$this->is_form_enabled) {
            goto w_m;
        }
        if (!($this->otp_type === $this->type_phone_tag || $this->otp_type === $this->type_both_tag)) {
            goto DLk;
        }
        add_action("\164\x75\164\x6f\x72\x5f\151\156\x73\x74\162\165\143\x74\x6f\162\137\162\145\x67\137\146\x6f\162\x6d\x5f\155\151\144\144\154\x65", array($this, "\155\x6f\x5f\141\144\144\137\160\x68\x6f\x6e\x65\x5f\146\151\x65\154\x64"), 10);
        DLk:
        if (!($this->is_ajax_form && $this->otp_type !== $this->type_both_tag)) {
            goto zuG;
        }
        add_action("\164\165\x74\x6f\162\137\151\156\163\164\162\x75\143\x74\157\x72\137\162\145\147\x5f\x66\157\162\155\x5f\155\151\144\144\x6c\x65", array($this, "\155\157\x5f\141\x64\144\x5f\166\145\162\151\x66\x69\143\141\164\151\157\156\137\146\151\145\x6c\x64"), 10);
        add_action("\167\160\x5f\145\x6e\x71\165\x65\x75\x65\x5f\x73\x63\162\151\x70\164\x73", array($this, "\x6d\151\156\x69\157\162\141\156\x67\145\137\162\x65\x67\x69\163\164\145\x72\137\x74\x75\x74\157\162\x5f\154\155\x73\137\163\x63\162\151\160\164"));
        add_action("\x77\160\x5f\x61\x6a\141\170\x5f{$this->generate_otp_action}", array($this, "\163\145\156\144\101\152\141\x78\x4f\x54\x50\122\145\x71\165\145\x73\164"));
        add_action("\x77\x70\x5f\141\x6a\x61\x78\x5f\156\157\x70\162\x69\166\x5f{$this->generate_otp_action}", array($this, "\x73\x65\156\x64\x41\x6a\141\x78\x4f\x54\x50\122\145\161\165\x65\163\x74"));
        zuG:
        if (!(isset($_POST["\x74\x75\164\x6f\162\x5f\141\x63\x74\x69\x6f\156"]) && "\164\165\164\x6f\162\137\x72\x65\x67\151\163\164\145\162\137\151\x6e\x73\164\x72\x75\x63\x74\x6f\x72" === sanitize_text_field(wp_unslash($_POST["\x74\x75\x74\x6f\162\x5f\x61\143\164\151\157\156"])))) {
            goto TWu;
        }
        add_filter("\x72\145\x67\151\x73\164\162\x61\164\151\157\x6e\x5f\x65\162\x72\x6f\162\x73", array($this, "\x74\165\164\157\x72\137\x6c\x6d\x73\137\163\151\164\145\137\162\145\147\x69\x73\164\162\x61\164\151\157\156\x5f\x65\162\x72\x6f\162\163"), 99, 1);
        add_action("\x74\165\164\157\x72\137\x6e\145\167\137\x69\x6e\x73\x74\162\165\x63\x74\157\x72\x5f\141\146\164\x65\162", array($this, "\x72\x65\x67\151\x73\x74\145\x72\x5f\x74\x75\164\157\162\137\x6c\x6d\x73\x5f\x75\163\x65\x72"), 99, 1);
        TWu:
        w_m:
    }
    public function sendAjaxOTPRequest($od)
    {
        if (check_ajax_referer($this->nonce, "\163\145\143\x75\x72\x69\x74\x79", false)) {
            goto WNZ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        WNZ:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        $i5 = MoUtility::sanitize_check("\165\x73\x65\162\137\x70\x68\x6f\156\x65", $od);
        $G6 = MoUtility::sanitize_check("\x65\x6d\141\x69\x6c", $od);
        $mo = MoUtility::sanitize_check("\165\x73\145\x72\137\x6c\x6f\x67\151\x6e", $od);
        if ($this->otp_type === $this->type_phone_tag) {
            goto c0V;
        }
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        goto t8p;
        c0V:
        SessionUtils::add_phone_verified($this->form_session_var, MoUtility::process_phone_number($i5));
        t8p:
        $gA = $this->processFormFields(new WP_Error(), $od);
        if (!$gA->get_error_code()) {
            goto l2b;
        }
        wp_send_json(MoUtility::create_json($gA->get_error_message(), MoConstants::ERROR_JSON_TYPE));
        l2b:
    }
    public function miniorange_register_tutor_lms_script()
    {
        wp_register_script("\x6d\x6f\164\x75\x74\157\x72\x5f\x6c\x6d\x73\137\162\145\147", MOV_URL . "\151\x6e\143\154\x75\x64\x65\x73\57\152\x73\57\x74\165\x74\x6f\x72\154\x6d\x73\x69\x6e\x73\164\x72\x75\x63\x74\x6f\162\56\x6d\151\x6e\56\x6a\163", array("\x6a\161\165\145\162\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\x74\165\x74\157\x72\137\x6c\x6d\163\137\162\x65\147", "\155\x6f\164\165\x74\157\162\137\x6c\x6d\163\137\x72\145\x67", array("\x73\x69\x74\145\125\122\x4c" => wp_ajax_url(), "\x6f\x74\x70\137\x74\x79\160\x65" => $this->otp_type, "\156\x6f\156\143\x65" => wp_create_nonce($this->nonce), "\x62\x75\x74\x74\x6f\156\164\x65\x78\x74" => mo_($this->button_text), "\146\x69\x65\154\x64" => $this->otp_type === $this->type_phone_tag ? "\165\163\145\x72\x5f\160\x68\x6f\x6e\x65" : "\x65\x6d\141\x69\154", "\151\155\x67\125\122\114" => MOV_LOADER_URL, "\x67\141\x63\164\x69\157\x6e" => $this->generate_otp_action));
        wp_enqueue_script("\155\x6f\x74\165\x74\x6f\x72\x5f\154\x6d\163\x5f\162\145\x67");
    }
    public function tutor_lms_site_registration_errors($errors)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        if (MoUtility::is_blank(array_filter($errors->errors))) {
            goto GYf;
        }
        return $errors;
        GYf:
        if ($this->is_ajax_form) {
            goto RrZ;
        }
        return $this->processFormAndSendOTP($errors);
        goto hk4;
        RrZ:
        $errors = $this->assertOTPField($errors, $od);
        $errors = $this->checkIfOTPWasSent($errors);
        return $this->checkIntegrityAndValidateOTP($od, $errors);
        hk4:
    }
    private function assertOTPField($errors, $xw)
    {
        if (MoUtility::sanitize_check("\155\x6f\166\145\x72\x69\146\x79", $xw)) {
            goto zlR;
        }
        $errors = new WP_Error("\162\145\x67\x69\x73\164\162\x61\164\151\157\x6e\55\145\x72\x72\x6f\x72\55\x6f\164\x70\55\156\145\145\x64\145\144", MoMessages::showMessage(MoMessages::REQUIRED_OTP));
        zlR:
        return $errors;
    }
    private function checkIfOTPWasSent($errors)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Pqq;
        }
        $errors = new WP_Error("\162\145\147\x69\x73\x74\162\141\164\151\157\156\x2d\x65\x72\x72\x6f\x72\x2d\x6e\x65\x65\144\x2d\x76\x61\154\x69\x64\x61\x74\151\157\156", MoMessages::showMessage(MoMessages::PLEASE_VALIDATE));
        Pqq:
        return $errors;
    }
    private function checkIntegrityAndValidateOTP($od, WP_Error $errors)
    {
        if (empty($errors->errors)) {
            goto dlQ;
        }
        return $errors;
        dlQ:
        if (!isset($od["\x75\x73\145\x72\x5f\160\x68\x6f\156\145"])) {
            goto WrP;
        }
        $od["\x75\163\x65\x72\137\160\150\x6f\x6e\145"] = MoUtility::process_phone_number($od["\165\163\145\x72\x5f\160\150\157\156\145"]);
        WrP:
        $errors = $this->checkIntegrity($od, $errors);
        if (empty($errors->errors)) {
            goto PzK;
        }
        return $errors;
        PzK:
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, sanitize_text_field($od["\x6d\157\166\x65\x72\151\x66\x79"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto pbV;
        }
        return new WP_Error("\x72\145\x67\x69\x73\164\x72\141\164\x69\x6f\156\55\x65\x72\162\157\162\x2d\151\156\x76\141\x6c\151\144\x2d\x6f\164\x70", MoUtility::get_invalid_otp_method());
        goto Q0e;
        pbV:
        $this->unset_otp_session_variables();
        Q0e:
        return $errors;
    }
    private function checkIntegrity($od, WP_Error $errors)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto PkI;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto jwU;
        }
        goto KqM;
        PkI:
        if (Sessionutils::is_phone_verified_match($this->form_session_var, sanitize_text_field(MoUtility::process_phone_number($od["\x75\x73\x65\x72\137\160\150\157\x6e\x65"])))) {
            goto w2k;
        }
        return new WP_Error("\x62\x69\x6c\x6c\151\156\147\137\x70\150\157\x6e\145\137\x65\x72\162\157\x72", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        w2k:
        goto KqM;
        jwU:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\145\155\141\x69\x6c"]))) {
            goto grW;
        }
        return new WP_Error("\x72\x65\147\151\x73\164\162\x61\164\151\157\x6e\55\145\x72\x72\x6f\162\x2d\151\156\x76\x61\x6c\x69\144\55\x65\x6d\x61\151\x6c", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        grW:
        KqM:
        return $errors;
    }
    private function processFormAndSendOTP(WP_Error $errors)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!isset($od["\x6d\157\x5f\x6f\164\160\x5f\164\x6f\153\145\156"])) {
            goto ntL;
        }
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto dEd;
        }
        $this->handle_failed_verification(isset($od["\x70\x68\x6f\156\x65"]) ? sanitize_text_field(wp_unslash($od["\160\x68\x6f\x6e\x65"])) : '', isset($od["\145\155\141\x69\x6c"]) ? sanitize_email(wp_unslash($od["\x65\x6d\x61\151\x6c"])) : '', '', $this->get_verification_type());
        goto Hz9;
        dEd:
        $this->unset_otp_session_variables();
        Hz9:
        return $errors;
        ntL:
        MoUtility::initialize_transaction($this->form_session_var);
        try {
            $this->assertEmail($od["\x65\155\141\151\x6c"]);
        } catch (MoException $N2) {
            return new WP_Error($N2->getmo_code(), $N2->getMessage());
        }
        return $errors->get_error_code() ? $errors : $this->processFormFields($errors, $od);
    }
    private function assertEmail($XZ)
    {
        if (!email_exists($XZ)) {
            goto Hei;
        }
        throw new MoException("\162\145\147\x69\x73\x74\162\141\x74\x69\x6f\156\55\x65\x72\x72\x6f\162\55\145\x6d\141\151\x6c\x2d\145\170\x69\163\x74\163", esc_html(MoMessages::EMAIL_ALREADY_REGISTERED), 203);
        Hei:
    }
    private function processFormFields($errors, $od)
    {
        global $Oi;
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto Swf;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto BrM;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto zl7;
        }
        goto G2z;
        Swf:
        if (!isset($od["\165\x73\x65\162\x5f\160\150\157\x6e\x65"]) || !MoUtility::validate_phone_number($od["\x75\163\145\x72\137\x70\150\157\x6e\x65"])) {
            goto aER;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($od["\x75\163\145\162\x5f\x70\150\x6f\x6e\x65"], "\165\x73\x65\x72\137\x70\150\157\x6e\x65")) {
            goto LcM;
        }
        goto r20;
        aER:
        return new WP_Error("\142\151\x6c\154\x69\156\147\x5f\x70\x68\x6f\x6e\x65\x5f\145\x72\162\157\x72", str_replace("\43\x23\160\150\157\156\x65\43\43", $od["\x75\163\x65\x72\137\x70\x68\157\156\x65"], $Oi->get_otp_invalid_format_message()));
        goto r20;
        LcM:
        return new WP_Error("\x62\x69\x6c\x6c\x69\156\x67\x5f\x70\x68\x6f\x6e\145\x5f\145\x72\162\157\162", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        r20:
        $this->send_challenge(null, null, $errors, MoUtility::process_phone_number($od["\165\163\x65\162\x5f\x70\x68\157\156\x65"]), VerificationType::PHONE, null, null, null, $this->form_session_var);
        goto G2z;
        BrM:
        $this->send_challenge(null, $od["\145\155\141\151\x6c"], $errors, null, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto G2z;
        zl7:
        if (!isset($od["\x75\163\145\162\x5f\x70\150\157\156\x65"]) || !MoUtility::validate_phone_number($od["\x75\163\x65\x72\x5f\160\x68\157\156\145"])) {
            goto VXq;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($od["\x75\163\x65\162\137\160\150\x6f\x6e\x65"], "\165\x73\145\x72\137\160\x68\157\156\x65")) {
            goto JO0;
        }
        goto yrt;
        VXq:
        return new WP_Error("\x62\151\154\154\151\x6e\x67\x5f\160\150\157\x6e\x65\x5f\145\162\x72\157\x72", str_replace("\x23\x23\x70\150\x6f\x6e\x65\x23\43", sanitize_text_field($od["\165\x73\145\162\x5f\x70\150\x6f\x6e\x65"]), $Oi->get_otp_invalid_format_message()));
        goto yrt;
        JO0:
        return new WP_Error("\142\151\154\154\x69\156\147\137\x70\x68\x6f\156\x65\x5f\x65\x72\x72\157\162", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        yrt:
        $this->send_challenge($od["\x75\163\x65\162\137\x6c\x6f\x67\151\x6e"], $od["\x65\x6d\x61\151\154"], $errors, MoUtility::process_phone_number($od["\x75\x73\x65\x72\137\x70\150\157\156\145"]), VerificationType::BOTH, null, null, null, $this->form_session_var);
        G2z:
        return $errors;
    }
    public function register_tutor_lms_user($aG)
    {
        global $wpdb;
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!isset($od["\165\x73\x65\162\137\160\x68\157\156\x65"])) {
            goto wMN;
        }
        $ye = MoUtility::sanitize_check("\165\x73\x65\162\x5f\x70\x68\x6f\x6e\145", $od);
        update_user_meta($aG, "\x75\x73\145\x72\x5f\160\150\x6f\x6e\x65", MoUtility::process_phone_number($ye));
        wMN:
    }
    public function mo_add_verification_field()
    {
        echo "\74\x64\151\166\x20\143\154\141\163\x73\75\x22\164\165\164\157\162\55\146\157\x72\x6d\55\x72\157\167\x22\76\15\12\x9\11\x9\x9\x9\x3c\x64\x69\x76\x20\143\x6c\x61\x73\163\x3d\42\x74\165\164\x6f\162\x2d\x66\157\162\155\55\143\x6f\154\x2d\66\42\76\xd\12\11\11\11\x9\11\x9\x3c\x64\x69\166\x20\x63\x6c\141\x73\163\75\x22\164\165\x74\x6f\162\x2d\146\x6f\162\x6d\x2d\x67\162\157\165\x70\42\76\15\12\x9\11\11\x9\x9\x9\11\74\x6c\x61\x62\145\154\40\146\157\x72\75\x22\155\157\x5f\x69\156\163\x5f\162\x65\147\137\166\145\162\x69\146\x69\143\x61\164\x69\157\x6e\137\x66\151\145\x6c\144\x22\76\15\12\11\11\x9\11\x9\11\x9\11" . esc_html(mo_("\x45\x6e\164\145\x72\40\x43\x6f\144\145")) . "\15\12\x9\11\x9\x9\11\11\11\x9\74\x73\x70\141\156\40\x63\154\x61\163\x73\75\x22\x72\145\x71\x75\x69\x72\x65\144\x22\x3e\52\74\x2f\163\x70\x61\x6e\x3e\xd\xa\x9\11\11\x9\11\x9\x9\74\x2f\154\x61\x62\145\x6c\76\xd\12\11\x9\11\x9\11\11\11\x3c\151\x6e\160\165\x74\x20\164\171\x70\145\x3d\42\164\x65\170\x74\42\x20\x63\154\x61\163\163\x3d\42\151\x6e\x70\x75\164\x2d\x74\145\x78\164\42\40\156\141\155\145\x3d\42\x6d\x6f\166\145\162\x69\x66\171\42\x20\xd\12\x9\x9\11\x9\x9\x9\x9\11\11\x69\144\75\x22\x6d\157\x5f\151\x6e\x73\137\x72\x65\x67\x5f\x76\x65\162\151\x66\151\143\x61\164\151\x6f\156\x5f\x66\151\x65\x6c\x64\x22\x20\xd\12\11\11\11\x9\11\x9\x9\11\11\x76\141\x6c\165\x65\x3d\42\42\40\57\x3e\15\xa\x9\x9\x9\11\x9\x9\74\57\x64\x69\x76\76\xd\xa\x9\x9\11\11\11\x3c\x2f\144\151\x76\x3e\15\12\11\11\11\11\x3c\x2f\144\151\166\76";
    }
    public function mo_add_phone_field()
    {
        echo "\x3c\144\151\166\x20\x63\154\x61\163\163\75\42\x74\x75\164\x6f\x72\55\146\157\162\155\55\x72\157\x77\x22\x3e\xd\xa\x9\11\11\x9\x9\74\x64\x69\x76\x20\x63\x6c\141\x73\x73\x3d\x22\x74\x75\x74\157\162\x2d\x66\x6f\162\155\x2d\143\157\x6c\55\66\42\76\xd\xa\11\11\11\11\11\11\74\x64\x69\x76\x20\x63\x6c\x61\163\163\75\x22\164\165\x74\157\162\x2d\146\157\x72\155\55\x63\157\x6c\x2d\x36\x22\x3e\15\12\x9\11\11\x9\x9\x9\x9\x3c\x6c\x61\142\x65\x6c\x3e" . esc_html(mo_("\x50\150\157\156\x65\40\116\165\155\142\145\x72")) . "\x3c\57\154\x61\x62\145\154\76\x20\xd\12\x9\x9\11\11\11\x9\11\x3c\151\x6e\160\x75\164\x20\164\x79\160\x65\x3d\x22\x74\x65\x78\x74\x22\40\x6e\x61\155\145\75\x22\165\x73\x65\162\137\160\150\157\x6e\x65\42\40\166\141\154\165\x65\75\42\x22\40\151\144\75\42\x5f\155\157\x70\150\157\x6e\145\146\x69\145\x6c\x64\x22\x20\76\15\12\11\x9\11\11\11\11\74\57\x64\151\166\x3e\xd\12\11\11\x9\11\11\x3c\x2f\144\151\166\76\15\12\x9\x9\40\40\x20\x3c\x2f\144\x69\166\76";
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if ($this->is_ajax_form) {
            goto hgO;
        }
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
        goto x6G;
        hgO:
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
        x6G:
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
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto Q9W;
        }
        array_push($hG, $this->phone_form_id);
        Q9W:
        return $hG;
    }
    private function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\123\105\114\105\x43\124\x20\x60\x75\163\145\162\137\151\144\140\40\106\x52\117\115\40\140{$wpdb->prefix}\x75\x73\145\162\155\145\x74\x61\x60\40\127\110\x45\x52\105\x20\140\x6d\x65\x74\x61\x5f\153\x65\x79\140\40\x3d\x20\45\x73\x20\x41\x4e\104\x20\x60\x6d\x65\164\141\137\x76\x61\154\x75\145\x60\40\x3d\40\40\45\163", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto xgQ;
        }
        return;
        xgQ:
        $this->is_form_enabled = $this->sanitize_form_post("\x74\165\x74\157\x72\137\x6c\155\x73\x5f\144\145\x66\141\165\154\x74\x5f\x65\x6e\x61\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\164\165\164\x6f\162\137\x6c\x6d\163\x5f\x65\156\141\x62\154\x65\137\x74\x79\x70\x65");
        $this->restrict_duplicates = $this->sanitize_form_post("\164\x75\x74\157\x72\x5f\x6c\x6d\x73\137\162\x65\163\164\162\x69\x63\164\137\x64\x75\x70\x6c\151\x63\141\164\x65\x73");
        $this->is_ajax_form = $this->sanitize_form_post("\164\x75\164\157\x72\137\x6c\x6d\163\x5f\x69\163\137\x61\152\141\170\x5f\146\x6f\x72\155");
        $this->button_text = $this->sanitize_form_post("\164\x75\164\x6f\x72\137\x6c\x6d\x73\x5f\142\x75\164\x74\157\x6e\x5f\164\145\170\x74");
        update_mo_option("\x74\x75\164\157\162\137\154\x6d\163\137\144\145\x66\x61\x75\x6c\x74\x5f\145\x6e\141\x62\x6c\145", $this->is_form_enabled);
        update_mo_option("\x74\x75\x74\x6f\162\x5f\154\155\x73\x5f\145\x6e\x61\x62\x6c\145\137\164\171\x70\x65", $this->otp_type);
        update_mo_option("\164\165\x74\157\x72\137\154\155\163\137\x72\x65\x73\x74\162\x69\x63\x74\x5f\x64\x75\x70\x6c\x69\x63\x61\x74\x65\x73", $this->restrict_duplicates);
        update_mo_option("\164\x75\x74\157\162\x5f\x6c\155\x73\137\151\x73\137\141\x6a\141\170\x5f\146\x6f\x72\155", $this->is_ajax_form);
        update_mo_option("\x74\x75\x74\x6f\162\137\154\x6d\x73\x5f\x62\x75\164\164\157\156\x5f\164\145\170\164", $this->button_text);
    }
    public function get_email_phone_data()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $ye = isset($od["\x75\x73\145\x72\137\x70\150\157\x6e\x65"]) ? sanitize_text_field(wp_unslash(MoUtility::process_phone_number($od["\x75\x73\145\162\137\160\150\x6f\156\x65"]))) : '';
        $XZ = isset($od["\145\155\141\151\x6c"]) ? sanitize_email(wp_unslash($od["\x65\x6d\x61\151\x6c"])) : '';
        return array("\145\155\141\x69\154" => $XZ, "\160\x68\157\156\145" => $ye);
    }
}
z_n:
