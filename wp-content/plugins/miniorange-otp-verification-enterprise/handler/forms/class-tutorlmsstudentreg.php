<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\x53\120\x41\x54\110")) {
    goto BYK;
}
exit;
BYK:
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
if (class_exists("\124\165\164\157\x72\x4c\x6d\163\x53\x74\165\144\x65\156\x74\x52\x65\x67")) {
    goto LJV;
}
class TutorLmsStudentReg extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->form_session_var = FormSessionVars::TUTOR_LMS_STUDENT_REG_FORM;
        $this->type_phone_tag = "\x6d\x6f\137\x74\165\x74\157\x72\x5f\x6c\x6d\x73\x5f\163\x74\x75\144\x65\x6e\x74\137\160\x68\157\x6e\145\x5f\x65\156\141\142\x6c\145";
        $this->type_email_tag = "\155\157\x5f\x74\165\164\x6f\162\x5f\154\x6d\163\x5f\163\164\x75\144\x65\x6e\164\137\145\x6d\141\151\154\x5f\145\x6e\x61\x62\154\145";
        $this->type_both_tag = "\155\x6f\137\164\x75\164\x6f\x72\137\154\155\163\x5f\x73\164\x75\144\x65\x6e\x74\x5f\142\157\164\150\x5f\x65\x6e\x61\142\x6c\145";
        $this->phone_form_id = "\x69\x6e\160\x75\x74\133\156\141\x6d\x65\75\x75\x73\145\x72\x5f\x70\x68\x6f\x6e\145\x5d";
        $this->form_key = "\124\x55\x54\117\x52\x5f\114\x4d\123\x5f\123\124\125\x44\x45\116\x54\137\122\105\107\x5f\x46\117\x52\x4d";
        $this->form_name = mo_("\124\x75\x74\157\162\40\114\x4d\x53\x20\x53\x74\x75\x64\x65\156\164\x20\122\145\x67\x69\163\x74\162\x61\x74\x69\x6f\156\40\106\157\x72\155");
        $this->is_form_enabled = get_mo_option("\x74\x75\x74\x6f\162\137\x6c\x6d\163\x5f\x73\x74\165\x64\x65\x6e\164\137\144\145\x66\x61\x75\x6c\164\137\x65\156\141\x62\154\x65");
        $this->button_text = get_mo_option("\x74\165\164\x6f\162\137\154\155\163\x5f\163\164\165\x64\x65\156\164\x5f\x62\165\164\x74\x6f\156\137\x74\145\170\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\x6c\x69\x63\153\x20\x48\x65\162\145\40\164\x6f\x20\163\x65\x6e\144\40\x4f\124\x50");
        $this->form_documents = MoFormDocs::TUTOR_LMS_STUDENT_FORM_LINK;
        $this->is_ajax_form = false;
        $this->generate_otp_action = "\x6d\157\157\164\x70\x73\x65\156\144\x61\x63\164\x69\157\x6e";
        $this->validate_otp_action = "\155\157\x6f\x74\160\x76\141\x6c\151\144\141\x74\145\141\x63\x74\x69\157\x6e";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->is_ajax_form = get_mo_option("\x74\x75\164\x6f\x72\x5f\154\x6d\163\137\x73\x74\x75\144\x65\156\x74\x5f\151\x73\x5f\x61\152\141\x78\x5f\x66\x6f\162\x6d");
        $this->otp_type = get_mo_option("\x74\x75\x74\x6f\162\x5f\x6c\x6d\x73\137\163\164\165\144\x65\x6e\164\x5f\x65\156\141\x62\x6c\x65\137\x74\171\x70\145");
        $this->restrict_duplicates = get_mo_option("\164\x75\x74\157\x72\x5f\154\155\163\137\163\x74\x75\144\145\x6e\164\x5f\162\x65\x73\x74\x72\151\x63\164\x5f\144\165\160\x6c\151\143\141\x74\x65\x73");
        if (!$this->is_form_enabled) {
            goto xVg;
        }
        if (!($this->otp_type === $this->type_phone_tag || $this->otp_type === $this->type_both_tag)) {
            goto Uwe;
        }
        add_action("\164\x75\x74\x6f\162\137\x73\x74\165\x64\145\x6e\164\x5f\x72\145\147\x5f\x66\x6f\x72\x6d\137\155\x69\x64\144\154\145", array($this, "\155\157\137\x61\x64\144\x5f\x70\150\157\156\x65\x5f\x66\151\x65\154\144"), 1);
        Uwe:
        if (!($this->is_ajax_form && $this->otp_type !== $this->type_both_tag)) {
            goto cXL;
        }
        add_action("\x74\165\x74\157\x72\x5f\x73\164\x75\144\145\x6e\x74\x5f\162\145\x67\137\x66\x6f\162\155\x5f\x6d\x69\144\x64\x6c\145", array($this, "\x6d\x6f\x5f\x61\144\x64\x5f\x76\x65\x72\x69\146\x69\143\141\x74\x69\x6f\156\x5f\146\x69\x65\154\144"), 1);
        add_action("\167\160\137\x65\x6e\x71\x75\x65\165\145\x5f\x73\x63\x72\151\x70\164\163", array($this, "\x6d\151\x6e\x69\157\162\x61\x6e\x67\x65\x5f\162\x65\147\x69\x73\x74\x65\162\137\164\x75\164\x6f\162\137\x6c\155\163\x5f\163\x74\x75\x64\145\x6e\x74\137\x73\x63\x72\x69\160\x74"));
        add_action("\x77\x70\137\x61\x6a\141\170\x5f{$this->generate_otp_action}", array($this, "\x73\x65\x6e\144\101\x6a\x61\170\117\x54\120\122\x65\x71\165\145\163\164"));
        add_action("\x77\160\x5f\141\x6a\141\x78\x5f\x6e\157\x70\x72\151\x76\x5f{$this->generate_otp_action}", array($this, "\163\145\156\144\x41\x6a\141\x78\x4f\x54\x50\x52\x65\161\165\145\x73\164"));
        cXL:
        if (!(isset($_POST["\x74\x75\164\x6f\162\x5f\141\143\164\151\157\x6e"]) && "\164\x75\164\x6f\162\x5f\162\x65\x67\151\163\x74\x65\162\x5f\x73\164\x75\144\145\x6e\x74" === sanitize_text_field(wp_unslash($_POST["\x74\165\x74\x6f\x72\137\x61\x63\164\x69\157\156"])))) {
            goto beA;
        }
        add_filter("\x72\145\x67\x69\x73\x74\162\x61\x74\x69\157\x6e\137\145\162\x72\x6f\x72\163", array($this, "\164\165\164\x6f\x72\x5f\x6c\155\x73\137\x73\164\x75\144\x65\x6e\x74\137\x73\x69\164\145\x5f\162\x65\147\x69\x73\x74\x72\x61\x74\x69\x6f\156\137\x65\162\162\x6f\x72\163"), 100);
        add_action("\x74\x75\x74\157\162\137\141\146\x74\x65\162\137\163\x74\x75\144\145\x6e\x74\137\x73\x69\x67\156\x75\x70", array($this, "\162\x65\147\x69\x73\x74\x65\162\x5f\164\x75\x74\x6f\x72\137\x6c\x6d\x73\137\163\x74\x75\x64\x65\x6e\164\137\x75\163\145\162"), 99, 1);
        beA:
        xVg:
    }
    public function sendAjaxOTPRequest()
    {
        if (check_ajax_referer($this->nonce, "\163\x65\x63\x75\162\151\x74\171", false)) {
            goto vgY;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        vgY:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        $i5 = MoUtility::sanitize_check("\165\163\145\x72\x5f\160\x68\157\x6e\145", $od);
        $G6 = MoUtility::sanitize_check("\145\155\141\151\x6c", $od);
        $mo = MoUtility::sanitize_check("\x75\x73\145\x72\137\x6c\x6f\147\x69\156", $od);
        if ($this->otp_type === $this->type_phone_tag) {
            goto X1o;
        }
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        goto ZV8;
        X1o:
        SessionUtils::add_phone_verified($this->form_session_var, MoUtility::process_phone_number($i5));
        ZV8:
        $gA = $this->processFormFields(new WP_Error(), $od);
        if (!$gA->get_error_code()) {
            goto kVC;
        }
        wp_send_json(MoUtility::create_json($gA->get_error_message(), MoConstants::ERROR_JSON_TYPE));
        kVC:
    }
    public function miniorange_register_tutor_lms_student_script()
    {
        wp_register_script("\x6d\x6f\x74\x75\164\157\162\137\154\155\x73\x5f\x73\164\165\x64\x65\x6e\164\137\x72\145\x67", MOV_URL . "\151\156\143\x6c\165\x64\145\163\x2f\x6a\x73\x2f\x74\165\x74\x6f\162\154\155\x73\x73\x74\x75\x64\145\x6e\164\56\x6d\x69\x6e\56\x6a\x73", array("\152\161\165\145\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\155\157\x74\165\x74\x6f\162\x5f\x6c\x6d\163\137\163\x74\x75\x64\x65\156\164\x5f\x72\145\147", "\155\x6f\164\165\164\157\x72\137\154\x6d\163\137\163\164\x75\x64\x65\156\164\137\162\x65\147", array("\x73\x69\x74\145\125\x52\114" => wp_ajax_url(), "\x6f\164\160\x5f\x74\x79\160\145" => $this->otp_type, "\147\x6e\157\156\143\x65" => wp_create_nonce($this->nonce), "\x62\165\164\x74\x6f\156\x74\x65\x78\164" => mo_($this->button_text), "\146\x69\145\x6c\x64" => $this->otp_type === $this->type_phone_tag ? "\165\163\x65\x72\137\160\x68\x6f\x6e\x65" : "\x65\x6d\x61\x69\154", "\x69\155\x67\125\122\114" => MOV_LOADER_URL, "\x67\x61\143\x74\151\157\x6e" => $this->generate_otp_action));
        wp_enqueue_script("\x6d\x6f\164\x75\x74\x6f\x72\137\154\155\163\x5f\163\x74\165\x64\x65\x6e\164\x5f\x72\145\x67");
    }
    public function tutor_lms_student_site_registration_errors($errors)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        if (MoUtility::is_blank(array_filter($errors->errors))) {
            goto Sg2;
        }
        return $errors;
        Sg2:
        if ($this->is_ajax_form) {
            goto Ldw;
        }
        return $this->processFormAndSendOTP($errors);
        goto E_6;
        Ldw:
        $errors = $this->assertOTPField($errors, $od);
        $errors = $this->checkIfOTPWasSent($errors);
        return $this->checkIntegrityAndValidateOTP($od, $errors);
        E_6:
    }
    private function assertOTPField($errors, $xw)
    {
        if (MoUtility::sanitize_check("\155\157\166\145\x72\x69\x66\x79", $xw)) {
            goto qwh;
        }
        $errors = new WP_Error("\x72\145\147\x69\x73\x74\x72\141\164\151\157\156\55\145\x72\162\157\x72\55\x6f\164\x70\x2d\x6e\x65\145\144\x65\144", MoMessages::showMessage(MoMessages::REQUIRED_OTP));
        qwh:
        return $errors;
    }
    private function checkIfOTPWasSent(&$errors)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto lGE;
        }
        $errors = new WP_Error("\162\145\x67\151\x73\x74\x72\141\164\151\x6f\x6e\55\x65\162\x72\157\162\55\156\145\145\x64\55\166\x61\x6c\x69\x64\x61\x74\x69\157\156", MoMessages::showMessage(MoMessages::PLEASE_VALIDATE));
        lGE:
        return $errors;
    }
    private function checkIntegrityAndValidateOTP($od, WP_Error $errors)
    {
        if (empty($errors->errors)) {
            goto NDq;
        }
        return $errors;
        NDq:
        if (!isset($od["\x75\163\145\x72\137\160\150\157\x6e\x65"])) {
            goto kMG;
        }
        $od["\165\x73\145\162\x5f\160\150\157\156\145"] = MoUtility::process_phone_number($od["\165\163\x65\x72\137\x70\150\x6f\x6e\145"]);
        kMG:
        $errors = $this->checkIntegrity($od, $errors);
        if (empty($errors->errors)) {
            goto c72;
        }
        return $errors;
        c72:
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, sanitize_text_field($od["\155\x6f\166\x65\162\151\x66\171"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto tsl;
        }
        return new WP_Error("\162\x65\147\151\x73\x74\x72\141\164\x69\x6f\x6e\x2d\x65\162\x72\x6f\162\55\151\x6e\x76\x61\x6c\x69\144\55\157\164\160", MoUtility::get_invalid_otp_method());
        goto UeF;
        tsl:
        $this->unset_otp_session_variables();
        UeF:
        return $errors;
    }
    private function checkIntegrity($od, WP_Error $errors)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto ta3;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto a5Z;
        }
        goto PqX;
        ta3:
        if (Sessionutils::is_phone_verified_match($this->form_session_var, sanitize_text_field(MoUtility::process_phone_number($od["\165\x73\x65\162\x5f\x70\x68\157\156\145"])))) {
            goto q9T;
        }
        return new WP_Error("\x62\151\154\154\151\x6e\x67\x5f\x70\x68\x6f\x6e\145\137\145\x72\x72\x6f\162", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        q9T:
        goto PqX;
        a5Z:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\x65\155\141\x69\x6c"]))) {
            goto ZWa;
        }
        return new WP_Error("\x72\x65\147\x69\x73\x74\x72\x61\164\151\157\x6e\55\x65\162\162\x6f\x72\x2d\x69\156\x76\141\x6c\151\144\x2d\145\x6d\141\151\x6c", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        ZWa:
        PqX:
        return $errors;
    }
    private function processFormAndSendOTP(WP_Error $errors)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!isset($od["\x6d\157\x5f\157\164\160\x5f\164\157\x6b\145\156"])) {
            goto sob;
        }
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto wlY;
        }
        $this->handle_failed_verification(isset($od["\x70\150\x6f\156\x65"]) ? sanitize_text_field(wp_unslash($od["\160\150\157\156\145"])) : '', isset($od["\145\x6d\141\151\154"]) ? sanitize_email(wp_unslash($od["\x65\x6d\x61\151\x6c"])) : '', '', $this->get_verification_type());
        goto W8G;
        wlY:
        $this->unset_otp_session_variables();
        W8G:
        return $errors;
        sob:
        MoUtility::initialize_transaction($this->form_session_var);
        try {
            $this->assertUserName($od["\x75\163\145\162\x5f\x6c\x6f\147\x69\x6e"]);
            $this->assertEmail($od["\145\x6d\141\x69\154"]);
        } catch (MoException $N2) {
            return new WP_Error($N2->getmo_code(), $N2->getMessage());
        }
        return $errors->get_error_code() ? $errors : $this->processFormFields($errors, $od);
    }
    private function assertEmail($XZ)
    {
        if (!email_exists($XZ)) {
            goto Teg;
        }
        throw new MoException("\162\145\147\x69\x73\164\162\x61\x74\x69\157\x6e\55\x65\x72\x72\x6f\x72\55\x65\155\x61\151\x6c\x2d\145\170\151\x73\x74\x73", esc_html(MoMessages::EMAIL_ALREADY_REGISTERED), 203);
        Teg:
    }
    private function assertUserName($mo)
    {
        if (!(get_mo_option("\164\165\164\157\x72\137\154\155\x73\x5f\x73\x74\165\144\x65\156\164\x5f\x72\145\147\151\163\x74\162\x61\x74\151\157\156\137\147\145\156\x65\162\141\x74\145\x5f\x75\x73\x65\x72\x6e\x61\x6d\x65", '') === "\156\157")) {
            goto rw5;
        }
        if (!(MoUtility::is_blank($mo) || !validate_username($mo))) {
            goto e9h;
        }
        throw new MoException("\x72\145\x67\x69\163\x74\162\x61\x74\x69\157\156\x2d\145\162\162\157\162\x2d\151\156\x76\x61\x6c\151\x64\55\165\x73\x65\x72\156\x61\155\145", esc_html(MoMessages::INVALID_ACCOUNT_USERNAME), 200);
        e9h:
        if (!username_exists($mo)) {
            goto Wfg;
        }
        throw new MoException("\162\145\x67\151\x73\164\162\x61\164\151\x6f\x6e\55\x65\x72\x72\x6f\x72\55\165\x73\145\x72\x6e\x61\155\x65\x2d\x65\170\x69\163\164\163", esc_html(MoMessages::USERNAME_ALREADY_TAKEN), 201);
        Wfg:
        rw5:
    }
    private function processFormFields($errors, $od)
    {
        global $Oi;
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto W4D;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto An1;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto O1b;
        }
        goto i6s;
        W4D:
        if (!isset($od["\x75\x73\145\x72\x5f\x70\x68\x6f\x6e\145"]) || !MoUtility::validate_phone_number($od["\x75\163\145\162\137\x70\x68\157\156\x65"])) {
            goto XZ_;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($od["\x75\163\145\162\x5f\x70\150\157\x6e\x65"], "\165\163\145\162\137\x70\x68\x6f\156\145")) {
            goto ZBX;
        }
        goto d0U;
        XZ_:
        return new WP_Error("\142\x69\154\x6c\151\156\147\137\x70\150\157\x6e\x65\137\x65\162\x72\x6f\x72", str_replace("\x23\43\160\150\x6f\156\145\x23\43", $od["\x75\163\145\162\137\160\x68\157\156\x65"], $Oi->get_otp_invalid_format_message()));
        goto d0U;
        ZBX:
        return new WP_Error("\142\x69\x6c\x6c\151\x6e\147\x5f\160\x68\157\x6e\x65\x5f\x65\162\162\x6f\x72", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        d0U:
        $this->send_challenge(null, null, $errors, MoUtility::process_phone_number($od["\165\x73\x65\x72\x5f\160\x68\x6f\156\x65"]), VerificationType::PHONE, null, null, null, $this->form_session_var);
        goto i6s;
        An1:
        $this->send_challenge(null, $od["\x65\155\x61\151\154"], $errors, null, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto i6s;
        O1b:
        if (!isset($od["\165\163\x65\x72\x5f\x70\x68\157\156\x65"]) || !MoUtility::validate_phone_number($od["\x75\x73\145\x72\x5f\x70\150\157\156\145"])) {
            goto dzC;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($od["\165\x73\145\x72\x5f\160\150\157\156\x65"], "\165\163\145\162\x5f\x70\150\157\x6e\145")) {
            goto rNo;
        }
        goto r2R;
        dzC:
        return new WP_Error("\142\151\x6c\154\x69\x6e\x67\x5f\160\150\157\156\x65\137\x65\x72\x72\x6f\x72", str_replace("\x23\x23\160\x68\157\156\145\x23\x23", sanitize_text_field($od["\x75\x73\x65\x72\x5f\160\x68\x6f\x6e\145"]), $Oi->get_otp_invalid_format_message()));
        goto r2R;
        rNo:
        return new WP_Error("\142\x69\154\x6c\151\156\147\x5f\160\150\x6f\156\x65\137\x65\x72\162\x6f\162", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        r2R:
        $this->send_challenge($od["\x75\x73\145\162\137\x6c\x6f\147\151\x6e"], $od["\x65\155\x61\151\154"], $errors, MoUtility::process_phone_number($od["\x75\x73\x65\162\x5f\x70\150\157\156\145"]), VerificationType::BOTH, null, null, null, $this->form_session_var);
        i6s:
        return $errors;
    }
    public function register_tutor_lms_student_user($aG)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!isset($od["\x75\163\145\162\137\160\x68\157\x6e\145"])) {
            goto B4c;
        }
        $ye = MoUtility::sanitize_check("\x75\163\145\x72\137\160\150\157\x6e\x65", $od);
        update_user_meta($aG, "\165\x73\145\162\x5f\160\150\157\x6e\x65", MoUtility::process_phone_number($ye));
        B4c:
    }
    public function mo_add_verification_field()
    {
        echo "\x3c\144\x69\166\40\143\x6c\141\163\x73\75\42\164\x75\164\x6f\162\55\x66\x6f\162\x6d\x2d\162\157\x77\x22\x3e\xd\xa\x9\11\x9\11\x9\74\x64\x69\x76\40\143\154\141\x73\163\x3d\42\x74\165\x74\x6f\162\55\x66\x6f\162\155\x2d\143\157\154\x2d\66\x22\76\15\12\11\11\x9\x9\11\x9\74\144\151\x76\x20\143\154\x61\163\163\x3d\x22\164\x75\x74\x6f\x72\x2d\146\x6f\x72\x6d\55\147\162\157\x75\160\42\x3e\xd\12\x9\x9\11\11\11\11\x9\x3c\154\x61\x62\x65\x6c\40\146\157\162\x3d\x22\x72\x65\x67\137\x76\145\x72\151\x66\x69\x63\x61\x74\151\x6f\156\x5f\x70\150\157\156\145\x22\76\xd\12\x9\x9\11\x9\11\x9\x9\x9" . esc_html(mo_("\105\x6e\164\x65\x72\x20\103\157\144\x65")) . "\15\xa\11\x9\11\x9\11\x9\11\11\x3c\163\x70\x61\x6e\x20\x63\154\x61\x73\163\75\x22\x72\x65\161\165\151\x72\x65\x64\x22\76\x2a\x3c\57\163\x70\x61\156\x3e\15\xa\11\11\x9\11\11\x9\11\74\57\x6c\141\142\x65\154\x3e\xd\xa\x9\11\x9\x9\x9\11\x9\74\151\x6e\x70\x75\164\40\x74\x79\160\145\x3d\x22\164\145\x78\x74\42\x20\143\x6c\141\x73\163\75\42\151\156\x70\x75\x74\x2d\164\x65\170\164\42\40\x6e\141\155\145\75\42\155\157\x76\x65\x72\151\x66\171\x22\40\xd\xa\x9\11\x9\x9\x9\11\11\11\x9\151\x64\75\x22\x6d\157\137\162\x65\x67\137\x76\145\x72\151\x66\x69\143\x61\x74\151\x6f\156\x5f\x66\151\x65\154\144\x22\x20\xd\xa\11\x9\x9\11\11\x9\x9\x9\11\166\x61\154\x75\x65\x3d\42\42\40\57\x3e\xd\12\11\11\11\x9\11\x9\74\57\x64\x69\x76\76\xd\xa\x9\x9\11\x9\11\x3c\x2f\x64\x69\x76\x3e\15\xa\11\11\11\x9\74\x2f\144\x69\x76\76";
    }
    public function mo_add_phone_field()
    {
        echo "\x3c\x64\x69\166\x20\143\x6c\x61\x73\163\x3d\x22\x74\x75\x74\x6f\x72\55\x66\157\x72\x6d\x2d\162\x6f\x77\x22\76\15\12\x9\11\x9\11\11\x3c\144\x69\166\x20\143\154\x61\x73\x73\75\42\164\165\164\157\x72\x2d\x66\x6f\162\x6d\55\x63\157\x6c\55\66\42\x3e\15\xa\x9\11\x9\x9\x9\x9\x3c\x64\151\x76\40\x63\x6c\141\x73\x73\75\42\164\x75\164\x6f\162\x2d\x66\x6f\x72\x6d\x2d\x63\157\154\55\x36\42\76\15\xa\11\x9\x9\11\x9\11\x9\74\x6c\x61\142\145\154\x3e" . esc_html(mo_("\120\150\157\x6e\x65\40\x4e\165\x6d\x62\x65\x72")) . "\x3c\x2f\154\x61\142\x65\154\x3e\40\xd\12\11\11\11\x9\11\x9\x9\74\x69\156\x70\165\x74\40\x74\171\x70\145\75\42\164\145\170\x74\42\40\156\141\155\x65\75\x22\165\163\x65\x72\137\x70\150\x6f\x6e\x65\42\x20\x76\x61\x6c\x75\x65\75\x22\x22\40\x69\x64\x3d\x22\x5f\x6d\157\160\150\157\x6e\x65\x66\x69\x65\x6c\144\x22\40\76\15\xa\11\x9\11\x9\x9\x9\x3c\57\144\151\166\x3e\15\xa\11\11\11\11\11\x3c\x2f\144\x69\166\76\15\xa\11\11\x9\11\x3c\x2f\144\151\166\76";
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if ($this->is_ajax_form) {
            goto k3k;
        }
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
        goto Hy6;
        k3k:
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
        Hy6:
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
            goto FZ4;
        }
        array_push($hG, $this->phone_form_id);
        FZ4:
        return $hG;
    }
    private function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\x53\x45\114\x45\103\124\40\x60\165\x73\x65\x72\x5f\151\144\x60\x20\x46\x52\117\x4d\40\x60{$wpdb->prefix}\x75\163\145\x72\155\x65\x74\141\140\x20\x57\x48\105\122\105\40\x60\x6d\145\164\141\x5f\153\145\x79\140\x20\75\40\45\163\40\101\116\104\x20\x60\x6d\145\164\x61\137\166\141\x6c\x75\145\x60\x20\75\x20\x20\x25\163", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto xsj;
        }
        return;
        xsj:
        $this->is_form_enabled = $this->sanitize_form_post("\164\165\164\157\x72\137\154\155\x73\x5f\x73\164\x75\144\145\x6e\x74\137\x64\145\146\141\x75\x6c\164\x5f\x65\x6e\141\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\x74\165\164\x6f\162\137\x6c\x6d\x73\137\163\x74\165\x64\x65\156\164\137\145\x6e\141\x62\154\145\x5f\x74\x79\x70\x65");
        $this->restrict_duplicates = $this->sanitize_form_post("\164\x75\x74\x6f\x72\x5f\154\155\x73\137\x73\x74\x75\x64\145\156\164\137\x72\x65\163\x74\162\x69\143\164\x5f\144\165\160\x6c\x69\143\x61\x74\145\163");
        $this->is_ajax_form = $this->sanitize_form_post("\164\x75\x74\157\162\x5f\154\x6d\163\137\x73\x74\165\144\145\x6e\x74\x5f\151\x73\137\141\x6a\141\170\x5f\146\157\162\155");
        $this->button_text = $this->sanitize_form_post("\164\x75\x74\157\162\137\x6c\155\x73\137\x73\164\165\x64\x65\156\x74\137\142\165\x74\164\157\156\x5f\x74\145\x78\164");
        update_mo_option("\x74\165\x74\x6f\x72\137\154\155\163\137\163\x74\165\144\x65\156\164\137\x64\x65\146\x61\165\154\164\137\x65\x6e\141\x62\x6c\x65", $this->is_form_enabled);
        update_mo_option("\x74\165\164\157\x72\x5f\154\155\163\137\x73\164\165\x64\x65\x6e\164\137\145\x6e\141\x62\x6c\145\137\x74\171\x70\145", $this->otp_type);
        update_mo_option("\164\x75\164\157\x72\137\x6c\155\x73\137\x73\x74\x75\x64\145\156\x74\137\162\145\163\x74\162\x69\x63\164\137\x64\165\x70\x6c\151\143\x61\x74\x65\x73", $this->restrict_duplicates);
        update_mo_option("\164\x75\164\x6f\162\x5f\154\155\x73\137\x73\164\165\144\x65\156\164\137\x69\163\x5f\141\152\x61\170\137\x66\x6f\x72\155", $this->is_ajax_form);
        update_mo_option("\164\165\164\x6f\162\137\154\x6d\163\137\163\164\165\144\x65\156\164\137\x62\x75\x74\x74\157\156\x5f\x74\x65\170\x74", $this->button_text);
    }
    public function get_email_phone_data()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $ye = isset($od["\x75\163\x65\x72\x5f\160\150\x6f\156\x65"]) ? sanitize_text_field(wp_unslash(MoUtility::process_phone_number($od["\165\163\x65\x72\x5f\x70\x68\157\x6e\x65"]))) : '';
        $XZ = isset($od["\145\155\x61\151\154"]) ? sanitize_email(wp_unslash($od["\145\155\141\151\154"])) : '';
        return array("\x65\x6d\141\x69\154" => $XZ, "\160\x68\x6f\x6e\145" => $ye);
    }
}
LJV:
