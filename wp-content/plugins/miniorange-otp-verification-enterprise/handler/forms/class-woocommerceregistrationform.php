<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\120\x41\124\110")) {
    goto RZh;
}
exit;
RZh:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoException;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Helper\MoPHPSessions;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use WP_Error;
if (class_exists("\127\157\157\103\157\155\x6d\x65\x72\x63\x65\122\x65\147\x69\163\164\162\141\164\151\157\156\x46\157\x72\155")) {
    goto t03;
}
class WooCommerceRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    private $redirect_to_page;
    private $redirect_after_registration;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->form_session_var = FormSessionVars::WC_DEFAULT_REG;
        $this->type_phone_tag = "\155\x6f\137\167\143\137\160\x68\157\156\145\137\x65\x6e\x61\x62\x6c\x65";
        $this->type_email_tag = "\x6d\x6f\137\167\x63\x5f\x65\x6d\x61\151\x6c\x5f\145\156\x61\142\x6c\145";
        $this->type_both_tag = "\x6d\x6f\137\x77\143\137\x62\x6f\164\150\137\x65\156\x61\x62\154\x65";
        $this->phone_form_id = "\x23\x72\145\147\137\142\151\x6c\x6c\x69\x6e\147\137\x70\x68\x6f\156\145";
        $this->form_key = "\x57\103\x5f\122\105\107\x5f\x46\117\122\115";
        $this->form_name = mo_("\127\157\x6f\103\157\155\x6d\x65\162\x63\145\x20\x52\x65\147\x69\x73\164\162\x61\x74\151\x6f\x6e\x20\106\157\162\155");
        $this->is_form_enabled = get_mo_option("\x77\x63\137\x64\145\146\141\165\x6c\x74\x5f\145\156\141\142\154\145");
        $this->button_text = get_mo_option("\167\x63\x5f\x62\x75\x74\x74\157\156\x5f\x74\x65\170\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\x6c\x69\x63\x6b\x20\x48\145\162\x65\x20\164\157\40\x73\x65\156\144\40\x4f\x54\120");
        $this->form_documents = MoFormDocs::WC_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->is_ajax_form = get_mo_option("\167\x63\x5f\x69\163\x5f\x61\152\141\170\x5f\146\157\x72\155");
        $this->otp_type = get_mo_option("\167\x63\x5f\x65\156\x61\x62\x6c\x65\137\164\171\160\x65");
        $this->redirect_to_page = get_mo_option("\167\143\x5f\162\x65\x64\151\162\x65\143\164");
        $this->redirect_after_registration = get_mo_option("\x77\143\162\145\x67\x5f\x72\145\x64\x69\162\145\x63\x74\x5f\141\x66\164\145\x72\137\x72\x65\x67\x69\163\164\162\x61\x74\151\157\x6e");
        $this->restrict_duplicates = get_mo_option("\x77\143\137\x72\x65\x73\x74\x72\151\143\164\x5f\x64\x75\x70\x6c\x69\143\141\x74\145\163");
        if (!get_mo_option("\x64\157\x6b\141\156\137\x64\x65\146\x61\x75\154\164\x5f\x65\156\x61\x62\x6c\145")) {
            goto aG5;
        }
        return;
        aG5:
        add_filter("\x77\157\x6f\x63\x6f\x6d\x6d\145\162\x63\145\137\160\x72\x6f\x63\145\x73\163\x5f\x72\145\147\x69\163\164\x72\141\x74\x69\157\156\x5f\x65\x72\162\157\x72\163", array($this, "\x77\x6f\x6f\x63\x6f\155\x6d\145\x72\x63\x65\137\163\x69\x74\145\x5f\x72\145\147\151\x73\x74\x72\x61\x74\x69\x6f\x6e\137\x65\x72\162\x6f\162\x73"), 99, 4);
        add_action("\167\157\x6f\143\x6f\155\155\x65\x72\143\145\x5f\143\162\145\141\x74\145\x64\x5f\143\165\163\164\x6f\x6d\x65\x72", array($this, "\x72\x65\147\x69\163\164\145\x72\x5f\x77\x6f\x6f\143\x6f\x6d\x6d\145\162\x63\145\x5f\165\163\x65\162"), 1, 3);
        add_filter("\167\x6f\157\143\x6f\x6d\155\145\162\x63\x65\x5f\162\145\x67\151\x73\x74\x72\x61\164\151\x6f\x6e\x5f\162\145\144\151\162\145\x63\x74", array($this, "\x63\165\x73\164\157\155\137\162\x65\x67\151\x73\164\162\x61\x74\151\x6f\x6e\137\x72\x65\144\x69\x72\145\143\164"), 99, 1);
        if (!$this->isPhoneVerificationEnabled()) {
            goto nEF;
        }
        add_action("\167\x6f\x6f\143\157\155\x6d\145\162\143\x65\137\162\145\147\x69\163\164\145\x72\137\146\157\162\x6d", array($this, "\x6d\x6f\x5f\141\144\x64\137\x70\x68\157\156\x65\x5f\146\151\x65\154\144"), 1);
        add_action("\x77\x63\x6d\x70\137\x76\x65\156\x64\x6f\162\137\162\x65\147\151\163\x74\x65\x72\x5f\146\157\162\155", array($this, "\155\x6f\137\x61\144\144\137\160\x68\157\x6e\x65\x5f\x66\151\x65\154\x64"), 1);
        nEF:
        if (!($this->is_ajax_form && $this->otp_type !== $this->type_both_tag)) {
            goto Fzq;
        }
        add_action("\167\157\x6f\x63\157\155\x6d\x65\x72\143\145\137\162\x65\147\151\x73\x74\145\x72\137\146\157\162\x6d", array($this, "\x6d\157\137\141\144\144\x5f\x76\x65\x72\x69\x66\151\x63\x61\164\x69\157\x6e\x5f\x66\x69\145\x6c\144"), 1);
        add_action("\x77\143\155\x70\137\x76\x65\156\x64\x6f\162\x5f\162\x65\x67\151\x73\x74\x65\x72\x5f\146\x6f\x72\155", array($this, "\x6d\x6f\x5f\x61\144\144\x5f\166\x65\x72\x69\x66\151\143\141\164\151\x6f\x6e\x5f\x66\151\x65\x6c\x64"), 1);
        add_action("\x77\160\x5f\145\x6e\x71\x75\145\165\145\x5f\163\x63\162\x69\160\164\x73", array($this, "\155\x69\156\x69\x6f\162\141\x6e\x67\x65\137\x72\145\x67\x69\x73\x74\145\162\137\167\x63\x5f\163\x63\162\x69\x70\x74"));
        $this->routeData();
        Fzq:
    }
    private function routeData()
    {
        if (array_key_exists("\155\157\137\167\143\x72\x65\147\x5f\157\160\x74\x69\x6f\156", $_GET)) {
            goto XUb;
        }
        return;
        XUb:
        if (check_ajax_referer($this->nonce, "\x73\x65\x63\x75\162\151\x74\171", false)) {
            goto GbZ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        GbZ:
        $od = MoUtility::mo_sanitize_array($_POST);
        $Dd = isset($_GET["\x6d\157\x5f\167\143\x72\x65\147\x5f\157\x70\x74\x69\157\156"]) ? sanitize_text_field(wp_unslash($_GET["\155\157\137\167\143\x72\145\147\137\157\160\164\x69\157\156"])) : '';
        switch (trim($Dd)) {
            case "\155\151\156\151\157\162\141\x6e\x67\145\55\167\x63\55\x72\x65\147\x2d\166\x65\162\151\146\x79":
                $this->sendAjaxOTPRequest($od);
                goto BhM;
        }
        qup:
        BhM:
    }
    private function sendAjaxOTPRequest($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $i5 = MoUtility::sanitize_check("\165\163\x65\162\x5f\160\x68\157\x6e\x65", $od);
        $i5 = MoUtility::process_phone_number($i5);
        $G6 = MoUtility::sanitize_check("\165\x73\145\x72\x5f\145\x6d\x61\151\x6c", $od);
        if ($this->otp_type === $this->type_phone_tag) {
            goto MRP;
        }
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        goto FHr;
        MRP:
        SessionUtils::add_phone_verified($this->form_session_var, $i5);
        FHr:
        $gA = $this->processFormFields(null, $G6, new WP_Error(), null, $i5, $od);
        if (!$gA->get_error_code()) {
            goto ffE;
        }
        wp_send_json(MoUtility::create_json($gA->get_error_message(), MoConstants::ERROR_JSON_TYPE));
        ffE:
    }
    public function miniorange_register_wc_script()
    {
        wp_register_script("\155\157\x77\x63\162\x65\x67", MOV_URL . "\x69\156\x63\x6c\x75\x64\x65\163\x2f\x6a\x73\57\167\x63\162\x65\x67\56\155\151\156\x2e\152\x73", array("\x6a\161\165\145\x72\171"), MOV_VERSION, true);
        wp_localize_script("\155\x6f\x77\143\162\145\x67", "\155\x6f\167\143\x72\x65\147", array("\x73\x69\x74\145\x55\122\x4c" => site_url(), "\x6f\164\x70\x54\171\x70\145" => $this->otp_type, "\156\157\x6e\x63\145" => wp_create_nonce($this->nonce), "\142\x75\164\164\157\156\x74\x65\170\x74" => mo_($this->button_text), "\146\151\x65\154\x64" => $this->otp_type === $this->type_phone_tag ? "\x72\145\x67\137\142\x69\x6c\x6c\151\156\147\137\x70\150\157\156\145" : "\x72\x65\x67\137\x65\155\141\x69\154", "\x69\x6d\147\125\x52\114" => MOV_LOADER_URL));
        wp_enqueue_script("\155\157\167\x63\162\x65\147");
    }
    public function custom_registration_redirect($X4)
    {
        if (!($this->redirect_after_registration && get_mo_option("\x77\x63\137\x64\x65\146\141\x75\x6c\x74\x5f\x65\156\141\142\154\145"))) {
            goto R08;
        }
        return get_permalink(get_posts(array("\164\151\164\x6c\x65" => $this->redirect_to_page, "\x70\x6f\x73\164\x5f\164\x79\x70\145" => "\160\x61\147\145"))[0]->ID);
        R08:
        return $X4;
    }
    private function isPhoneVerificationEnabled()
    {
        $Vn = $this->get_verification_type();
        return VerificationType::BOTH === $Vn || VerificationType::PHONE === $Vn;
    }
    public function woocommerce_site_registration_errors(WP_Error $errors, $mo, $z9, $XZ)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        if (MoUtility::is_blank(array_filter($errors->errors))) {
            goto AJ1;
        }
        return $errors;
        AJ1:
        if ($this->is_ajax_form) {
            goto CUo;
        }
        return $this->processFormAndSendOTP($mo, $z9, $XZ, $errors, $od);
        goto UYM;
        CUo:
        $this->assertOTPField($errors, $od);
        $this->checkIfOTPWasSent($errors);
        return $this->checkIntegrityAndValidateOTP($od, $errors);
        UYM:
    }
    private function assertOTPField(&$errors, $xw)
    {
        if (MoUtility::sanitize_check("\x6d\157\x76\x65\x72\151\146\x79", $xw)) {
            goto sG2;
        }
        $errors = new WP_Error("\162\145\147\x69\163\164\x72\x61\164\x69\x6f\x6e\55\145\162\162\157\x72\x2d\x6f\x74\160\55\x6e\x65\x65\x64\145\x64", MoMessages::showMessage(MoMessages::REQUIRED_OTP));
        sG2:
    }
    private function checkIfOTPWasSent(&$errors)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto RH9;
        }
        $errors = new WP_Error("\162\x65\x67\x69\x73\164\162\141\x74\151\x6f\x6e\55\145\x72\162\157\162\55\x6e\x65\145\144\55\166\141\154\x69\x64\x61\x74\151\x6f\x6e", MoMessages::showMessage(MoMessages::PLEASE_VALIDATE));
        RH9:
    }
    private function checkIntegrityAndValidateOTP($od, WP_Error $errors)
    {
        if (empty($errors->errors)) {
            goto JsS;
        }
        return $errors;
        JsS:
        if (!isset($od["\142\151\x6c\x6c\151\x6e\147\137\x70\150\x6f\156\145"])) {
            goto XqJ;
        }
        $od["\142\x69\x6c\154\x69\156\x67\137\160\150\157\x6e\x65"] = MoUtility::process_phone_number($od["\142\x69\154\x6c\x69\156\147\x5f\x70\150\157\156\145"]);
        XqJ:
        $errors = $this->checkIntegrity($od, $errors);
        if (empty($errors->errors)) {
            goto Tun;
        }
        return $errors;
        Tun:
        $Vn = $this->get_verification_type();
        $this->validate_challenge($Vn, null, sanitize_text_field($od["\x6d\157\166\x65\162\151\x66\x79"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $Vn)) {
            goto OoK;
        }
        return new WP_Error("\x72\x65\x67\151\163\164\162\x61\164\x69\157\x6e\x2d\145\x72\162\x6f\162\x2d\x69\x6e\x76\141\154\x69\144\55\x6f\164\160", MoUtility::get_invalid_otp_method());
        goto P3k;
        OoK:
        $this->unset_otp_session_variables();
        P3k:
        return $errors;
    }
    private function checkIntegrity($od, WP_Error $errors)
    {
        $tP = new WP_Error("\142\x69\154\x6c\x69\x6e\147\x5f\160\x68\x6f\156\x65\137\x65\x72\x72\x6f\x72", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        $aD = new WP_Error("\162\x65\147\151\163\x74\162\141\164\x69\157\x6e\55\145\x72\162\x6f\162\55\151\x6e\166\x61\x6c\x69\144\x2d\145\x6d\141\x69\154", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        if (0 === strcasecmp($this->otp_type, $this->type_phone_tag)) {
            goto kRW;
        }
        if (0 === strcasecmp($this->otp_type, $this->type_email_tag)) {
            goto JFW;
        }
        goto nfN;
        kRW:
        $ye = isset($od["\142\x69\154\x6c\x69\156\147\x5f\160\x68\157\x6e\x65"]) ? $od["\142\x69\x6c\x6c\151\156\147\x5f\x70\150\157\x6e\x65"] : '';
        $ye = MoUtility::process_phone_number($ye);
        if (Sessionutils::is_phone_verified_match($this->form_session_var, $ye)) {
            goto uVu;
        }
        return $tP;
        uVu:
        goto nfN;
        JFW:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\145\155\141\151\154"]))) {
            goto Uu7;
        }
        return $aD;
        Uu7:
        nfN:
        return $errors;
    }
    public function get_email_phone_data()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $ye = isset($od["\142\151\154\154\151\156\x67\x5f\x70\150\157\x6e\145"]) ? $od["\142\151\154\x6c\x69\156\147\x5f\x70\x68\x6f\x6e\145"] : '';
        return array("\145\x6d\x61\151\x6c" => isset($od["\x65\155\x61\x69\x6c"]) ? $od["\x65\155\x61\x69\x6c"] : '', "\160\x68\x6f\156\145" => MoUtility::process_phone_number($ye));
    }
    private function processFormAndSendOTP($mo, $z9, $XZ, WP_Error $errors, $od)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto qFH;
        }
        $errors = $this->checkIntegrity($od, $errors);
        $this->unset_otp_session_variables();
        return $errors;
        qFH:
        $VG = isset($_POST["\142\x69\154\154\151\156\x67\x5f\x70\150\x6f\156\145"]) ? sanitize_text_field(wp_unslash($_POST["\142\x69\x6c\x6c\x69\x6e\x67\x5f\160\x68\x6f\156\x65"])) : '';
        $VG = MoUtility::process_phone_number($VG);
        MoUtility::initialize_transaction($this->form_session_var);
        try {
            $this->assertUserName($mo);
            $this->assertPassword($z9);
            $this->assertEmail($XZ);
        } catch (MoException $N2) {
            return new WP_Error($N2->getmo_code(), $N2->getMessage());
        }
        do_action("\x77\157\x6f\143\157\155\x6d\x65\x72\x63\x65\x5f\162\x65\x67\151\x73\x74\x65\162\x5f\x70\157\163\x74", $mo, $XZ, $errors);
        $od = MoUtility::mo_sanitize_array($_POST);
        return $errors->get_error_code() ? $errors : $this->processFormFields($mo, $XZ, $errors, $z9, $VG, $od);
    }
    private function assertPassword($z9)
    {
        if (!("\156\x6f" === get_mo_option("\x77\x6f\x6f\143\157\x6d\x6d\x65\162\x63\145\x5f\x72\145\147\151\163\164\x72\141\164\151\x6f\x6e\x5f\147\x65\156\x65\x72\x61\x74\x65\x5f\160\x61\x73\163\167\157\162\x64", ''))) {
            goto sp6;
        }
        if (!MoUtility::is_blank($z9)) {
            goto k7S;
        }
        throw new MoException("\162\x65\147\x69\163\164\162\x61\x74\x69\157\x6e\55\x65\162\x72\157\162\x2d\x69\156\x76\x61\154\151\144\x2d\x70\x61\163\x73\167\x6f\162\144", esc_html(mo_("\x50\154\x65\x61\x73\x65\x20\145\156\164\x65\162\40\141\x20\166\x61\x6c\x69\x64\x20\x61\143\143\157\165\x6e\x74\40\x70\141\x73\x73\167\x6f\x72\x64\x2e")), 204);
        k7S:
        sp6:
    }
    private function assertEmail($XZ)
    {
        if (!(MoUtility::is_blank($XZ) || !is_email($XZ))) {
            goto j5b;
        }
        throw new MoException("\162\x65\x67\151\x73\164\162\x61\164\151\157\156\55\145\162\x72\157\162\x2d\x69\156\x76\141\x6c\x69\144\55\x65\x6d\141\151\154", esc_html(mo_("\x50\154\145\141\x73\x65\40\145\x6e\x74\145\162\x20\x61\x20\166\141\x6c\x69\x64\x20\145\155\x61\x69\154\40\141\144\144\162\x65\163\x73\x2e")), 202);
        j5b:
        if (!email_exists($XZ)) {
            goto tie;
        }
        throw new MoException("\162\145\147\x69\x73\164\x72\141\164\x69\157\x6e\55\145\x72\162\x6f\x72\55\x65\x6d\141\x69\x6c\x2d\145\170\x69\x73\x74\163", esc_html(mo_("\x41\156\x20\x61\x63\x63\157\x75\x6e\x74\40\151\x73\40\141\x6c\x72\145\141\144\171\40\x72\145\147\x69\x73\x74\x65\x72\145\144\x20\167\x69\164\x68\x20\x79\157\x75\162\40\145\155\141\151\x6c\x20\x61\144\144\x72\145\163\163\56\x20\x50\154\x65\x61\x73\x65\40\x6c\x6f\147\151\x6e\x2e")), 203);
        tie:
    }
    private function assertUserName($mo)
    {
        if (!("\x6e\157" === get_mo_option("\167\x6f\x6f\143\157\x6d\x6d\x65\162\143\x65\137\x72\x65\147\x69\x73\x74\x72\x61\164\151\157\156\137\x67\145\156\145\162\x61\164\x65\x5f\x75\163\145\x72\x6e\141\155\x65", ''))) {
            goto a4U;
        }
        if (!(MoUtility::is_blank($mo) || !validate_username($mo))) {
            goto cAj;
        }
        throw new MoException("\162\x65\147\151\163\164\162\x61\164\151\157\156\x2d\x65\162\x72\157\x72\x2d\151\x6e\166\141\x6c\x69\x64\x2d\165\x73\145\162\156\141\x6d\145", esc_html(mo_("\120\154\145\141\163\145\x20\145\x6e\164\145\x72\x20\x61\x20\x76\x61\154\151\144\x20\x61\x63\143\x6f\165\156\x74\x20\165\x73\145\162\x6e\141\x6d\x65\56")), 200);
        cAj:
        if (!username_exists($mo)) {
            goto uDe;
        }
        throw new MoException("\162\x65\147\151\x73\164\162\x61\164\x69\157\x6e\55\x65\162\x72\157\x72\55\x75\x73\145\x72\156\141\155\x65\x2d\145\x78\151\163\164\x73", esc_html(mo_("\x41\x6e\40\141\143\143\157\x75\156\x74\x20\x69\x73\x20\141\154\x72\x65\x61\144\171\40\162\x65\x67\x69\x73\x74\x65\162\x65\x64\x20\167\151\164\150\x20\164\x68\141\x74\40\165\163\145\162\x6e\x61\155\x65\x2e\x20\x50\154\145\x61\163\145\x20\x63\x68\157\x6f\163\x65\x20\141\156\157\164\150\145\x72\56")), 201);
        uDe:
        a4U:
    }
    private function processFormFields($mo, $XZ, $errors, $z9, $ye, $od)
    {
        global $Oi;
        MoPHPSessions::add_session_var("\x66\x6f\x72\x6d\x5f\163\x65\163\x73\151\157\156\137\x76\141\162", $this->form_session_var);
        $VG = $ye ? $ye : (isset($od["\x62\151\154\x6c\151\x6e\147\x5f\160\150\157\156\145"]) ? $od["\x62\151\x6c\x6c\x69\x6e\x67\x5f\x70\150\157\x6e\145"] : '');
        $PK = new WP_Error("\142\x69\154\154\x69\x6e\x67\x5f\160\150\157\x6e\145\137\x65\x72\162\157\x72", str_replace("\x23\x23\x70\150\x6f\156\x65\43\43", $VG, $Oi->get_otp_invalid_format_message()));
        $Cd = new WP_Error("\142\x69\154\154\151\156\x67\137\160\150\x6f\156\145\137\x65\x72\162\157\x72", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto Mq9;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto BIn;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto oMz;
        }
        goto JoO;
        Mq9:
        if (!isset($VG) || !MoUtility::validate_phone_number($VG)) {
            goto k2N;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($VG, "\x62\151\154\x6c\x69\x6e\147\x5f\160\150\157\x6e\x65")) {
            goto We9;
        }
        goto n3y;
        k2N:
        return $PK;
        goto n3y;
        We9:
        return $Cd;
        n3y:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::PHONE, $z9);
        goto JoO;
        BIn:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::EMAIL, $z9);
        goto JoO;
        oMz:
        if (!isset($VG) || !MoUtility::validate_phone_number($VG)) {
            goto SgH;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($VG, "\x62\151\154\x6c\x69\156\x67\137\x70\x68\157\x6e\145")) {
            goto UCX;
        }
        goto Q_s;
        SgH:
        return $PK;
        goto Q_s;
        UCX:
        return $Cd;
        Q_s:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::BOTH, $z9);
        JoO:
        return $errors;
    }
    public function register_woocommerce_user($Mc, $yW, $E2)
    {
        if (!isset($_POST["\142\151\154\x6c\151\x6e\147\x5f\160\x68\157\156\145"])) {
            goto Ek3;
        }
        $ye = MoUtility::sanitize_check("\x62\x69\154\154\151\156\147\137\x70\150\157\x6e\x65", $_POST);
        update_user_meta($Mc, "\x62\x69\x6c\154\151\156\147\137\x70\150\157\156\x65", MoUtility::process_phone_number($ye));
        Ek3:
    }
    public function mo_add_phone_field()
    {
        if (!(!did_action("\167\x6f\157\143\157\x6d\155\145\x72\143\145\x5f\x72\145\147\x69\163\164\145\x72\137\x66\x6f\162\x6d") || !did_action("\x77\143\155\160\x5f\166\x65\156\x64\157\x72\137\x72\145\147\151\x73\164\145\x72\x5f\146\157\x72\x6d"))) {
            goto NkI;
        }
        echo "\74\160\40\143\x6c\x61\x73\x73\75\42\146\157\x72\x6d\55\x72\157\x77\40\146\157\x72\155\55\x72\x6f\x77\x2d\x77\x69\144\145\x22\x3e\xd\xa\40\40\x20\x20\40\x20\x20\x20\x20\40\40\x20\x20\40\40\x20\74\154\141\142\x65\154\40\x66\x6f\162\75\x22\162\x65\x67\137\x62\x69\154\x6c\x69\156\x67\137\x70\x68\157\x6e\145\x22\76\15\12\40\40\x20\x20\40\x20\40\40\x20\x20\40\x20\40\40\40\40\x20\40\40\40" . esc_html(mo_("\120\x68\x6f\156\x65")) . "\xd\xa\40\40\40\40\40\40\40\x20\x20\40\x20\x20\40\40\x20\x20\x20\40\40\40\x3c\163\x70\x61\156\40\x63\154\141\163\163\75\x22\x72\x65\x71\165\x69\162\145\144\x22\76\52\x3c\57\163\x70\x61\156\x3e\15\12\40\x20\40\x20\x20\40\x20\x20\x20\x20\40\40\x20\40\40\x20\x3c\57\x6c\x61\x62\x65\x6c\x3e\15\12\40\x20\40\40\40\40\40\40\x20\x20\x20\40\x20\x20\x20\40\74\x69\156\x70\x75\164\x20\164\x79\160\x65\x3d\42\x74\x65\x78\x74\42\40\143\154\x61\163\x73\75\42\151\x6e\x70\x75\164\x2d\164\x65\x78\x74\x22\40\15\xa\40\x20\40\x20\x20\40\40\40\40\40\40\x20\40\x20\40\40\x20\x20\40\x20\x20\x20\40\40\x6e\x61\x6d\x65\75\42\x62\x69\x6c\154\151\x6e\x67\x5f\160\x68\x6f\x6e\145\x22\40\x69\x64\x3d\42\162\145\147\x5f\x62\x69\x6c\x6c\151\x6e\147\x5f\160\x68\x6f\156\x65\42\40\xd\xa\x20\x20\40\x20\40\40\x20\x20\x20\x20\40\40\40\40\40\x20\40\x20\x20\40\x20\x20\x20\40\166\141\x6c\x75\x65\75\42" . (isset($_POST["\x62\x69\x6c\x6c\151\156\x67\x5f\x70\150\x6f\156\x65"]) ? esc_attr(sanitize_text_field(wp_unslash($_POST["\x62\151\x6c\x6c\151\156\x67\x5f\x70\150\x6f\x6e\145"]))) : '') . "\42\40\57\x3e\74\57\160\76";
        NkI:
    }
    public function mo_add_verification_field()
    {
        if (!(!did_action("\167\157\157\x63\x6f\155\x6d\x65\x72\143\x65\137\162\x65\147\151\x73\x74\145\x72\x5f\146\x6f\x72\x6d") || !did_action("\167\x63\x6d\x70\137\166\145\156\144\157\162\x5f\162\145\x67\x69\163\164\145\162\137\x66\157\x72\x6d"))) {
            goto qWp;
        }
        echo "\x3c\x70\40\x63\x6c\x61\163\163\75\x22\x66\157\x72\155\x2d\162\157\167\40\146\157\162\155\x2d\x72\157\x77\x2d\x77\x69\x64\145\x22\x3e\15\xa\x20\x20\x20\40\40\x20\x20\x20\x20\40\x20\x20\x20\x20\40\x20\x3c\154\141\142\x65\154\x20\x66\x6f\162\x3d\x22\162\x65\x67\137\x76\145\162\x69\146\x69\x63\x61\164\x69\157\156\137\x70\x68\157\156\145\42\x3e\xd\12\x20\x20\40\40\40\40\40\x20\x20\x20\40\40\x20\40\x20\x20\40\x20\40\40" . esc_html(mo_("\105\156\x74\x65\x72\x20\x43\157\144\145")) . "\15\xa\x20\40\40\x20\x20\40\x20\x20\x20\40\40\40\x20\40\x20\x20\x20\x20\40\40\x3c\x73\160\141\156\x20\x63\154\141\x73\x73\75\42\x72\145\x71\x75\151\x72\145\144\42\76\52\74\57\x73\160\x61\x6e\x3e\15\xa\x20\x20\x20\40\x20\x20\40\x20\x20\x20\40\x20\40\40\x20\x20\x3c\x2f\x6c\141\142\145\154\x3e\15\xa\x20\x20\x20\x20\x20\x20\40\40\40\40\x20\x20\40\40\40\40\74\151\156\160\165\x74\40\164\171\160\x65\75\42\x74\x65\x78\164\42\40\143\154\x61\x73\163\x3d\42\x69\x6e\x70\x75\164\55\x74\145\170\164\x22\x20\x6e\141\155\145\75\x22\155\x6f\166\x65\162\x69\x66\x79\x22\40\xd\12\40\x20\x20\40\x20\40\40\40\x20\x20\40\40\40\x20\x20\x20\x20\40\x20\x20\40\x20\40\x20\151\x64\75\x22\x72\145\147\x5f\x76\x65\162\x69\x66\x69\x63\x61\x74\x69\157\156\x5f\x66\151\145\x6c\x64\x22\40\15\12\x20\40\40\40\x20\40\x20\x20\x20\x20\x20\40\40\40\40\40\x20\40\40\40\40\x20\x20\40\x76\141\x6c\165\145\x3d\42\x22\40\57\x3e\15\12\40\x20\x20\40\40\40\x20\40\x20\x20\40\x20\40\40\x3c\x2f\x70\x3e";
        qWp:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if ($this->is_ajax_form) {
            goto tJV;
        }
        $Vn = $this->get_verification_type();
        $pC = VerificationType::BOTH === $Vn ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $Vn, $pC);
        goto nqD;
        tJV:
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
        nqD:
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
        if (!($this->is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto pEY;
        }
        array_push($hG, $this->phone_form_id);
        pEY:
        return $hG;
    }
    private function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\114\x45\x43\x54\x20\140\x75\x73\x65\162\137\x69\x64\140\x20\x46\x52\117\115\40\x60{$wpdb->prefix}\165\163\145\x72\155\x65\x74\141\x60\40\x57\x48\x45\122\105\x20\140\x6d\145\164\141\137\x6b\145\171\140\40\75\40\x25\163\40\x41\x4e\104\x20\x60\x6d\x65\x74\141\137\166\x61\x6c\x75\x65\x60\x20\75\40\40\x25\x73", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto nmt;
        }
        return;
        nmt:
        if (!(!current_user_can("\x6d\x61\x6e\x61\147\145\x5f\157\160\164\x69\157\x6e\163") || !check_admin_referer($this->admin_nonce))) {
            goto hit;
        }
        return;
        hit:
        if (!($this->sanitize_form_post("\x77\143\137\x64\x65\146\141\x75\154\x74\x5f\x65\x6e\x61\142\154\x65") && get_mo_option("\144\x6f\153\141\x6e\x5f\x64\x65\146\x61\x75\x6c\164\137\145\x6e\141\x62\154\145"))) {
            goto Fuv;
        }
        do_action("\x6d\x6f\x5f\162\x65\x67\x69\163\164\x72\x61\x74\151\157\156\137\x73\x68\x6f\167\137\155\x65\163\x73\141\x67\145", MoMessages::showMessage(MoMessages::DISABLE_DOKAN_REG), MoConstants::ERROR);
        return;
        Fuv:
        $this->is_form_enabled = $this->sanitize_form_post("\x77\x63\137\x64\x65\146\141\165\154\x74\137\x65\156\141\142\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\167\143\x5f\145\156\141\142\x6c\x65\137\x74\x79\x70\145");
        $this->restrict_duplicates = $this->sanitize_form_post("\167\143\x5f\162\x65\x73\x74\x72\151\x63\x74\137\x64\165\160\154\151\143\141\x74\145\x73");
        $this->redirect_to_page = isset($_POST["\x6d\157\137\167\143\137\x72\x65\147\137\x70\x61\147\145\137\151\144"]) ? get_the_title(sanitize_text_field(wp_unslash($_POST["\155\157\137\x77\x63\x5f\162\x65\x67\x5f\160\x61\x67\x65\x5f\x69\144"]))) : "\x4d\171\x20\101\x63\143\157\x75\x6e\164";
        $this->is_ajax_form = $this->sanitize_form_post("\x77\143\x5f\x69\x73\x5f\141\152\141\170\137\146\157\162\x6d");
        $this->button_text = $this->sanitize_form_post("\x77\x63\137\x62\165\x74\x74\157\156\137\x74\145\170\164");
        $this->redirect_after_registration = $this->sanitize_form_post("\x77\143\162\x65\x67\x5f\162\x65\x64\151\162\x65\143\x74\137\x61\146\x74\145\162\x5f\x72\x65\147\x69\x73\164\x72\141\x74\x69\157\156");
        update_mo_option("\167\x63\162\x65\147\x5f\162\x65\144\x69\162\x65\x63\x74\x5f\x61\146\164\145\x72\x5f\x72\145\147\x69\163\x74\x72\x61\164\151\157\x6e", $this->redirect_after_registration);
        update_mo_option("\167\x63\137\144\x65\146\141\x75\x6c\x74\137\x65\x6e\141\142\154\x65", $this->is_form_enabled);
        update_mo_option("\167\143\x5f\145\x6e\x61\x62\x6c\145\137\164\x79\x70\145", $this->otp_type);
        update_mo_option("\x77\x63\137\x72\145\x73\x74\162\x69\143\164\x5f\x64\165\x70\x6c\x69\143\141\164\145\163", $this->restrict_duplicates);
        update_mo_option("\x77\143\x5f\x72\145\x64\151\x72\x65\143\x74", $this->redirect_to_page);
        update_mo_option("\x77\x63\x5f\151\x73\137\x61\152\x61\170\x5f\146\x6f\162\x6d", $this->is_ajax_form);
        update_mo_option("\167\143\137\x62\x75\164\x74\157\156\x5f\164\145\x78\x74", $this->button_text);
    }
    public function redirectToPage()
    {
        return $this->redirect_to_page;
    }
    public function isredirectToPageEnabled()
    {
        return $this->redirect_after_registration;
    }
}
t03:
