<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\123\120\x41\124\110")) {
    goto e32;
}
exit;
e32:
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
if (class_exists("\x57\x6f\157\x43\x6f\x6d\155\145\162\143\x65\120\162\x6f\x64\x75\x63\164\126\x65\156\x64\157\162\163")) {
    goto UTo;
}
class WooCommerceProductVendors extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->form_session_var = FormSessionVars::WC_PRODUCT_VENDOR;
        $this->is_ajax_form = true;
        $this->type_phone_tag = "\155\x6f\x5f\167\x63\x5f\x70\166\137\x70\x68\157\x6e\x65\x5f\x65\156\x61\142\154\145";
        $this->type_email_tag = "\155\x6f\137\x77\x63\x5f\160\166\137\x65\155\141\151\154\137\145\x6e\141\142\x6c\x65";
        $this->phone_form_id = "\43\162\x65\147\x5f\x62\151\x6c\x6c\x69\156\147\137\160\150\157\x6e\145";
        $this->form_key = "\x57\x43\137\120\126\137\x52\105\107\x5f\x46\x4f\x52\x4d";
        $this->form_name = mo_("\x57\x6f\x6f\x43\x6f\155\x6d\x65\x72\143\x65\x20\x50\x72\x6f\x64\165\x63\164\40\x56\x65\156\144\x6f\162\x20\122\145\147\151\x73\x74\162\x61\164\x69\157\156\x20\106\x6f\162\155");
        $this->is_form_enabled = get_mo_option("\x77\x63\137\160\x76\137\x64\x65\x66\x61\165\x6c\164\137\145\156\x61\x62\x6c\145");
        $this->button_text = get_mo_option("\x77\143\137\160\x76\137\x62\165\x74\x74\x6f\156\x5f\164\x65\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\x6c\151\x63\153\x20\110\x65\162\x65\x20\x74\157\x20\163\145\156\144\40\x4f\124\120");
        $this->form_documents = MoFormDocs::WC_PRODUCT_VENDOR;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\x63\x5f\x70\166\x5f\145\x6e\x61\142\154\x65\137\164\x79\x70\145");
        $this->restrict_duplicates = get_mo_option("\x77\143\x5f\160\x76\137\x72\x65\x73\x74\x72\x69\143\x74\x5f\x64\165\x70\154\x69\x63\x61\x74\x65\163");
        add_action("\167\x63\x70\166\137\162\x65\147\151\163\x74\162\x61\164\151\157\x6e\137\146\157\162\155", array($this, "\x6d\157\137\141\x64\144\x5f\160\x68\x6f\156\145\137\146\151\x65\x6c\x64"), 1);
        add_action("\167\x70\137\141\152\141\x78\137\x6e\157\x70\162\151\x76\x5f\155\151\x6e\x69\x6f\162\x61\x6e\x67\145\137\167\x63\137\166\x70\x5f\x72\x65\x67\x5f\x76\x65\x72\151\x66\x79", array($this, "\163\145\156\x64\x41\152\x61\170\117\x54\x50\x52\x65\161\x75\x65\x73\x74"));
        add_filter("\167\x63\160\x76\137\x73\150\157\162\164\143\x6f\144\145\x5f\162\145\x67\151\163\x74\x72\x61\x74\151\x6f\x6e\137\x66\157\x72\155\137\166\141\154\151\x64\141\x74\151\x6f\x6e\137\x65\162\162\157\x72\163", array($this, "\162\x65\x67\x5f\146\151\145\x6c\144\163\x5f\x65\162\162\157\x72\163"), 1, 2);
        add_action("\167\160\137\145\x6e\x71\165\145\165\x65\137\x73\143\162\151\160\x74\x73", array($this, "\155\151\x6e\151\157\162\141\156\147\x65\x5f\x72\145\147\x69\163\x74\x65\x72\x5f\167\x63\137\x73\x63\162\151\x70\x74"));
    }
    public function sendAjaxOTPRequest()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto PAF;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        PAF:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        $i5 = MoUtility::sanitize_check("\x75\x73\145\x72\137\x70\150\157\156\145", $od);
        $G6 = MoUtility::sanitize_check("\x75\163\x65\x72\137\145\x6d\x61\151\154", $od);
        if ($this->otp_type === $this->type_phone_tag) {
            goto mgU;
        }
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        goto Noz;
        mgU:
        SessionUtils::add_phone_verified($this->form_session_var, MoUtility::process_phone_number($i5));
        Noz:
        $gA = $this->processFormFields(null, $G6, new WP_Error(), null, $i5);
        if (!$gA->get_error_code()) {
            goto juW;
        }
        wp_send_json(MoUtility::create_json($gA->get_error_message(), MoConstants::ERROR_JSON_TYPE));
        juW:
    }
    public function reg_fields_errors($errors, $xw)
    {
        if (empty($errors)) {
            goto R3Q;
        }
        return $errors;
        R3Q:
        $this->assertOTPField($errors, $xw);
        $this->checkIfOTPWasSent($errors);
        return $this->checkIntegrityAndValidateOTP($xw, $errors);
    }
    private function assertOTPField(&$errors, $xw)
    {
        if (MoUtility::sanitize_check("\x6d\157\x76\x65\x72\x69\146\x79", $xw)) {
            goto vMS;
        }
        $errors[] = MoMessages::showMessage(MoMessages::REQUIRED_OTP);
        vMS:
    }
    private function checkIfOTPWasSent(&$errors)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto tSc;
        }
        $errors[] = MoMessages::showMessage(MoMessages::PLEASE_VALIDATE);
        tSc:
    }
    private function checkIntegrityAndValidateOTP($od, array $errors)
    {
        if (empty($errors)) {
            goto Anl;
        }
        return $errors;
        Anl:
        $od["\x62\151\154\154\151\156\x67\137\160\150\157\x6e\x65"] = MoUtility::process_phone_number($od["\x62\x69\x6c\x6c\151\x6e\147\x5f\x70\150\157\x6e\145"]);
        $errors = $this->checkIntegrity($od, $errors);
        if (empty($errors->errors)) {
            goto jCL;
        }
        return $errors;
        jCL:
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, sanitize_text_field($od["\155\157\x76\x65\x72\x69\x66\171"]));
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto bhj;
        }
        $this->unset_otp_session_variables();
        goto sr5;
        bhj:
        $errors[] = MoUtility::get_invalid_otp_method();
        sr5:
        return $errors;
    }
    private function checkIntegrity($od, array $errors)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto cXD;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto rZw;
        }
        goto cXY;
        cXD:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, MoUtility::process_phone_number($od["\142\151\154\x6c\151\x6e\x67\137\160\150\x6f\x6e\x65"]))) {
            goto ODn;
        }
        $errors[] = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        ODn:
        goto cXY;
        rZw:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\145\155\x61\151\154"]))) {
            goto Cjt;
        }
        $errors[] = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        Cjt:
        cXY:
        return $errors;
    }
    public function processFormFields($mo, $XZ, $errors, $z9, $ye)
    {
        global $Oi;
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto p8X;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto wnr;
        }
        goto tJl;
        p8X:
        if (!isset($ye) || !MoUtility::validate_phone_number($ye)) {
            goto Au8;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($ye, "\x62\151\154\x6c\151\156\x67\137\160\x68\x6f\156\x65")) {
            goto qfo;
        }
        goto IhV;
        Au8:
        return new WP_Error("\x62\x69\x6c\154\x69\x6e\x67\137\x70\x68\157\x6e\x65\137\145\x72\x72\x6f\162", str_replace("\x23\43\x70\150\x6f\156\x65\x23\43", $ye, $Oi->get_otp_invalid_format_message()));
        goto IhV;
        qfo:
        return new WP_Error("\x62\x69\x6c\x6c\151\x6e\147\x5f\160\x68\157\156\x65\x5f\145\162\x72\x6f\x72", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        IhV:
        $this->send_challenge($mo, $XZ, $errors, $ye, VerificationType::PHONE, $z9);
        goto tJl;
        wnr:
        $ye = isset($ye) ? $ye : '';
        $this->send_challenge($mo, $XZ, $errors, $ye, VerificationType::EMAIL, $z9);
        tJl:
        return $errors;
    }
    public function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\123\105\114\x45\103\x54\40\x60\165\x73\145\162\x5f\x69\x64\x60\40\x46\x52\x4f\115\x20\140{$wpdb->prefix}\x75\163\145\162\x6d\x65\x74\x61\x60\40\127\x48\x45\x52\x45\40\x60\x6d\x65\164\141\137\x6b\145\171\x60\40\x3d\x20\45\163\40\101\116\x44\x20\x60\x6d\145\164\x61\x5f\x76\x61\154\165\145\x60\40\x3d\x20\x25\x73", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function miniorange_register_wc_script()
    {
        wp_register_script("\155\157\x77\143\160\x76\x72\145\147", MOV_URL . "\x69\x6e\143\154\x75\144\x65\163\x2f\152\163\x2f\167\x63\x70\166\x72\x65\147\x2e\x6d\x69\x6e\x2e\152\x73", array("\152\161\165\x65\162\171"), MOV_VERSION, true);
        wp_localize_script("\x6d\157\x77\143\x70\x76\x72\145\x67", "\x6d\x6f\167\143\x70\166\x72\x65\147", array("\163\x69\164\x65\125\x52\114" => wp_ajax_url(), "\157\x74\160\124\x79\x70\145" => $this->otp_type, "\156\157\156\x63\145" => wp_create_nonce($this->nonce), "\x62\x75\x74\164\x6f\x6e\x74\145\170\164" => mo_($this->button_text), "\146\151\145\x6c\144" => $this->otp_type === $this->type_phone_tag ? "\x72\x65\x67\x5f\x76\160\x5f\x62\151\x6c\x6c\x69\x6e\x67\x5f\x70\150\157\156\x65" : "\x77\143\160\166\55\x63\157\x6e\146\151\162\x6d\55\145\x6d\141\x69\154", "\151\x6d\x67\x55\x52\114" => MOV_LOADER_URL, "\143\157\144\x65\114\141\x62\x65\x6c" => mo_("\x45\156\x74\145\x72\40\126\145\x72\x69\x66\x69\x63\141\x74\151\x6f\x6e\x20\x43\x6f\144\x65")));
        wp_enqueue_script("\x6d\x6f\x77\x63\160\x76\x72\x65\x67");
    }
    public function mo_add_phone_field()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        echo "\x3c\160\x20\x63\154\x61\x73\x73\x3d\42\146\157\162\x6d\55\x72\157\x77\x20\146\x6f\x72\155\x2d\x72\x6f\167\55\x77\x69\x64\x65\x22\x3e\xd\xa\11\x9\11\11\x9\x3c\154\x61\142\x65\154\40\x66\x6f\x72\x3d\x22\x72\x65\x67\137\166\160\x5f\x62\151\x6c\x6c\151\x6e\x67\137\160\150\x6f\156\145\42\76\15\xa\x9\11\x9\x9\11\40\x20\x20\40" . esc_html(mo_("\x50\150\157\156\x65")) . "\15\12\11\11\x9\11\11\x20\x20\x20\x20\x3c\x73\160\x61\156\40\x63\x6c\141\x73\x73\75\x22\162\x65\161\165\151\162\145\144\x22\76\x2a\x3c\x2f\x73\x70\x61\x6e\x3e\15\xa\40\x20\40\x20\40\x20\x20\x20\40\40\x20\x20\x20\40\x20\40\x20\x20\40\x20\x3c\x2f\154\141\142\145\x6c\76\15\12\x9\x9\x9\11\11\x3c\151\156\x70\165\164\40\164\171\160\x65\x3d\42\x74\x65\170\164\42\40\143\x6c\141\x73\x73\x3d\x22\151\156\160\165\164\55\164\145\x78\x74\42\x20\15\xa\x9\x9\x9\x9\11\x20\x20\40\40\x20\40\x20\40\156\x61\x6d\145\x3d\x22\142\x69\x6c\x6c\x69\156\147\x5f\160\x68\157\x6e\x65\42\x20\151\x64\75\x22\162\145\x67\137\166\x70\137\x62\151\154\154\151\x6e\147\137\x70\x68\x6f\x6e\x65\x22\x20\15\xa\x9\11\x9\11\x9\x20\40\x20\40\x20\40\x20\40\166\141\154\165\145\75\x22" . (!empty(sanitize_text_field($od["\x62\151\x6c\154\x69\x6e\x67\x5f\x70\150\x6f\156\x65"])) ? esc_attr(sanitize_text_field($od["\x62\x69\154\154\151\156\147\137\160\x68\157\156\145"])) : '') . "\x22\x20\x2f\x3e\11\15\xa\11\x9\11\x20\40\x9\x20\40\74\x2f\160\76";
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function get_phone_number_selector($hG)
    {
        if (!$this->is_form_enabled()) {
            goto Jr4;
        }
        array_push($hG, $this->phone_form_id);
        Jr4:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto dCA;
        }
        return;
        dCA:
        $this->is_form_enabled = $this->sanitize_form_post("\167\x63\x5f\160\166\137\x64\145\x66\141\x75\154\x74\x5f\x65\x6e\141\x62\154\145");
        $this->otp_type = $this->sanitize_form_post("\x77\x63\137\x70\166\x5f\145\156\x61\142\x6c\145\x5f\x74\171\x70\145");
        $this->restrict_duplicates = $this->sanitize_form_post("\x77\x63\x5f\160\x76\x5f\162\145\x73\x74\162\151\143\x74\x5f\x64\165\x70\154\151\143\141\x74\x65\x73");
        $this->button_text = $this->sanitize_form_post("\167\143\x5f\x70\166\x5f\x62\165\164\164\x6f\x6e\137\164\x65\170\x74");
        update_mo_option("\x77\143\x5f\x70\x76\137\x64\145\146\141\x75\154\x74\x5f\x65\156\x61\x62\154\145", $this->is_form_enabled);
        update_mo_option("\x77\143\x5f\x70\x76\137\145\x6e\x61\142\154\x65\137\164\x79\160\x65", $this->otp_type);
        update_mo_option("\167\143\137\x70\166\x5f\162\145\x73\164\162\151\x63\x74\x5f\x64\165\x70\x6c\x69\143\141\x74\145\163", $this->restrict_duplicates);
        update_mo_option("\x77\x63\137\160\x76\x5f\142\x75\x74\164\157\156\x5f\164\145\170\x74", $this->button_text);
    }
}
UTo:
