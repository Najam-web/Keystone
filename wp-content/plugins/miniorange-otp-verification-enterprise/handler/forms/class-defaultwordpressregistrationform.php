<?php


namespace OTP\Handler\Forms;

use OTP\Helper\FormSessionVars;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use WP_Error;
if (class_exists("\104\145\x66\141\x75\154\x74\x57\x6f\x72\144\x50\162\x65\163\163\122\145\x67\151\x73\164\162\x61\x74\x69\x6f\x6e\106\x6f\x72\x6d")) {
    goto Ej;
}
class DefaultWordPressRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::WP_DEFAULT_REG;
        $this->phone_key = "\164\145\x6c\145\x70\150\157\x6e\x65";
        $this->phone_form_id = "\43\x70\150\x6f\x6e\x65\x5f\156\x75\155\x62\145\x72\x5f\x6d\157";
        $this->form_key = "\x57\x50\x5f\x44\105\x46\101\125\114\124";
        $this->type_phone_tag = "\155\x6f\x5f\x77\160\x5f\144\x65\146\x61\165\x6c\164\137\x70\x68\x6f\x6e\145\137\145\x6e\x61\x62\x6c\145";
        $this->type_email_tag = "\x6d\x6f\137\167\160\137\144\145\x66\x61\x75\x6c\x74\x5f\x65\x6d\x61\151\154\x5f\x65\x6e\141\x62\154\x65";
        $this->type_both_tag = "\x6d\157\x5f\x77\x70\137\x64\145\146\141\165\x6c\164\x5f\142\157\164\x68\x5f\145\156\141\142\x6c\x65";
        $this->form_name = mo_("\127\x6f\162\x64\120\162\145\163\x73\40\104\145\146\141\165\x6c\x74\40\57\40\124\x4d\114\x20\122\145\x67\x69\163\164\x72\x61\164\x69\157\156\x20\x46\157\x72\155");
        $this->is_form_enabled = get_mo_option("\167\160\137\144\x65\x66\x61\165\154\x74\x5f\145\x6e\141\142\x6c\145");
        $this->form_documents = MoFormDocs::WP_DEFAULT_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\160\x5f\144\x65\x66\x61\x75\154\x74\137\x65\156\x61\x62\x6c\x65\137\164\x79\x70\x65");
        $this->disable_auto_activate = get_mo_option("\x77\x70\x5f\x72\145\147\x5f\141\x75\x74\x6f\137\x61\x63\164\x69\x76\x61\x74\145") ? false : true;
        $this->restrict_duplicates = get_mo_option("\x77\x70\x5f\162\145\147\137\x72\x65\163\164\x72\x69\x63\164\x5f\x64\x75\x70\154\151\x63\x61\x74\145\x73");
        add_action("\162\x65\x67\151\163\164\145\162\x5f\x66\x6f\162\155", array($this, "\155\151\x6e\x69\157\x72\141\x6e\x67\x65\x5f\163\151\164\x65\137\162\x65\x67\151\163\164\145\x72\x5f\146\157\162\x6d"));
        add_filter("\x72\x65\x67\151\163\164\162\x61\x74\151\157\156\137\145\x72\x72\157\162\x73", array($this, "\155\151\156\x69\x6f\x72\141\156\147\x65\x5f\x73\x69\164\145\x5f\162\x65\x67\x69\163\164\162\141\x74\x69\x6f\156\137\x65\x72\x72\x6f\162\x73"), 99, 3);
        add_action("\141\x64\155\151\156\137\160\x6f\163\164\x5f\156\157\160\162\x69\x76\x5f\166\141\x6c\x69\x64\x61\164\x69\157\x6e\x5f\147\x6f\102\141\x63\x6b", array($this, "\137\150\141\156\144\x6c\145\137\166\x61\154\151\x64\141\x74\x69\157\x6e\137\x67\157\102\x61\x63\x6b\x5f\141\x63\x74\x69\x6f\156"));
        add_action("\x75\163\x65\x72\137\x72\145\x67\151\x73\x74\145\162", array($this, "\155\151\x6e\x69\x6f\x72\141\156\x67\x65\137\162\x65\147\151\163\164\x72\x61\164\151\157\x6e\137\x73\141\166\x65"), 10, 1);
        add_filter("\x77\x70\x5f\x6c\x6f\147\151\x6e\x5f\x65\x72\162\157\x72\x73", array($this, "\155\151\x6e\151\x6f\162\x61\x6e\147\x65\137\143\165\163\x74\157\155\x5f\x72\x65\x67\137\155\145\x73\163\x61\x67\x65"), 10, 2);
        if ($this->disable_auto_activate) {
            goto Uw;
        }
        remove_action("\162\145\147\x69\x73\164\x65\x72\x5f\x6e\145\167\137\165\163\145\162", "\x77\x70\137\163\x65\x6e\x64\137\x6e\145\x77\137\x75\x73\145\x72\137\156\157\x74\151\146\151\x63\x61\x74\x69\x6f\x6e\x73");
        Uw:
    }
    private function isPhoneVerificationEnabled()
    {
        $CY = $this->get_verification_type();
        return VerificationType::PHONE === $CY || VerificationType::BOTH === $CY;
    }
    public function miniorange_custom_reg_message(WP_Error $errors, $eN)
    {
        if ($this->disable_auto_activate) {
            goto no;
        }
        if (!in_array("\x72\145\147\151\163\x74\x65\162\x65\144", $errors->get_error_codes(), true)) {
            goto f_;
        }
        $errors->remove("\x72\x65\147\151\x73\164\145\x72\145\x64");
        $errors->add("\162\x65\147\151\163\x74\145\162\145\144", mo_("\x52\145\147\151\x73\x74\162\x61\164\151\x6f\x6e\40\x43\x6f\155\x70\x6c\145\x74\145\x2e"), "\155\x65\163\163\141\x67\145");
        f_:
        no:
        return $errors;
    }
    public function miniorange_site_register_form()
    {
        if (!(isset($_GET["\141\143\164\151\x6f\x6e"]) && "\x72\145\147\x69\163\x74\145\x72" === $_GET["\141\x63\x74\151\x6f\156"])) {
            goto GR;
        }
        echo "\x3c\151\x6e\160\x75\164\40\x74\x79\160\145\x3d\42\150\x69\144\x64\145\156\42\x20\156\141\155\x65\75\42\162\x65\147\x69\x73\164\x65\162\137\156\157\156\143\x65\42\x20\x76\x61\154\x75\145\x3d\x22\162\x65\x67\x69\163\164\145\x72\x5f\x6e\x6f\x6e\143\145\x22\57\x3e";
        if (!$this->isPhoneVerificationEnabled()) {
            goto wC;
        }
        echo "\x3c\x6c\141\x62\145\x6c\x20\x66\x6f\x72\x3d\x22\x70\x68\x6f\x6e\145\137\156\x75\155\142\x65\162\137\155\157\x22\76" . esc_html(mo_("\x50\x68\157\x6e\145\40\116\x75\155\x62\145\x72")) . "\74\x62\x72\40\x2f\x3e\xd\xa\x9\11\x9\11\11\x3c\x69\x6e\x70\165\164\x20\164\171\x70\145\75\42\164\145\170\x74\x22\40\x6e\141\x6d\145\x3d\x22\160\x68\x6f\x6e\x65\137\156\x75\155\x62\145\162\137\x6d\x6f\x22\40\151\x64\75\42\x70\x68\x6f\x6e\x65\137\156\x75\x6d\142\145\x72\x5f\155\x6f\x22\x20\x63\154\141\x73\163\75\x22\151\156\x70\x75\x74\42\40\166\141\154\x75\145\75\x22\42\x20\163\164\171\154\x65\x3d\42\x22\57\x3e\74\x2f\154\x61\x62\145\154\x3e";
        wC:
        if ($this->disable_auto_activate) {
            goto O0;
        }
        echo "\74\x6c\x61\142\x65\x6c\x20\x66\x6f\162\75\42\160\x61\163\163\167\157\162\x64\x5f\155\157\42\76" . esc_html(mo_("\120\x61\163\163\x77\x6f\162\x64")) . "\x3c\x62\x72\x20\x2f\76\xd\12\11\x9\x9\x9\x9\x3c\x69\x6e\160\x75\164\x20\x74\x79\x70\145\x3d\42\x70\x61\x73\x73\x77\x6f\162\x64\x22\x20\156\141\x6d\x65\75\x22\x70\x61\x73\x73\167\x6f\x72\x64\137\x6d\x6f\42\x20\151\144\75\x22\160\141\x73\163\167\x6f\162\x64\x5f\155\157\42\40\x63\x6c\141\163\163\75\42\151\x6e\x70\165\x74\x22\40\166\141\154\165\145\x3d\42\x22\x20\x73\x74\x79\x6c\145\75\x22\x22\x2f\x3e\x3c\57\154\141\x62\x65\154\x3e";
        echo "\74\x6c\x61\142\x65\x6c\x20\x66\x6f\162\x3d\x22\143\157\156\146\151\162\x6d\137\160\x61\163\163\x77\x6f\162\x64\x5f\155\157\x22\x3e" . esc_html(mo_("\x43\x6f\156\x66\151\x72\x6d\40\120\x61\163\x73\167\157\162\x64")) . "\74\x62\x72\40\x2f\76\xd\12\11\x9\x9\x9\x9\74\151\156\160\x75\x74\x20\x74\x79\x70\x65\75\42\160\141\163\163\167\x6f\x72\x64\x22\x20\x6e\141\155\145\x3d\42\143\x6f\156\146\151\x72\x6d\137\x70\x61\x73\163\167\157\x72\144\137\155\157\x22\40\151\x64\x3d\x22\x63\157\156\146\x69\162\x6d\x5f\x70\141\x73\163\x77\x6f\x72\x64\x5f\155\157\42\40\x63\154\141\x73\x73\x3d\x22\x69\156\160\165\x74\x22\x20\x76\141\154\x75\145\x3d\x22\42\40\163\164\171\154\145\x3d\x22\42\x2f\x3e\74\x2f\x6c\x61\142\145\154\x3e";
        echo "\x3c\163\x63\x72\151\x70\x74\x3e\167\x69\156\144\x6f\167\56\157\156\x6c\157\x61\x64\75\146\165\x6e\x63\x74\x69\x6f\156\x28\51\173\x20\x64\157\143\x75\155\145\156\x74\56\147\x65\x74\105\154\145\x6d\x65\x6e\164\102\171\111\x64\50\x22\162\x65\x67\x5f\160\141\x73\163\155\x61\x69\x6c\x22\51\x2e\x72\x65\155\x6f\x76\145\x28\51\x3b\x20\x7d\74\57\x73\143\162\x69\x70\x74\76";
        O0:
        GR:
    }
    public function miniorange_registration_save($aG)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $VG = MoPHPSessions::get_session_var("\160\x68\x6f\156\x65\x5f\x6e\x75\155\142\x65\162\x5f\155\157");
        if (!$VG) {
            goto A5;
        }
        add_user_meta($aG, $this->phone_key, $VG);
        A5:
        if ($this->disable_auto_activate) {
            goto a_;
        }
        wp_set_password(isset($od["\160\x61\163\x73\x77\x6f\162\144\x5f\x6d\x6f"]) ? sanitize_text_field(wp_unslash($od["\160\141\163\163\167\157\162\x64\x5f\155\x6f"])) : '', $aG);
        update_user_option($aG, "\144\x65\x66\141\x75\154\x74\137\x70\141\163\x73\x77\x6f\x72\x64\137\x6e\x61\147", false, true);
        a_:
    }
    public function miniorange_site_registration_errors(WP_Error $errors, $L3, $G6)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $VG = isset($od["\x70\150\157\x6e\145\137\156\165\x6d\142\x65\162\x5f\x6d\x6f"]) ? sanitize_text_field($od["\x70\x68\x6f\156\x65\x5f\x6e\165\155\142\145\162\137\x6d\x6f"]) : null;
        $z9 = isset($od["\160\141\163\x73\x77\157\162\x64\x5f\x6d\157"]) ? sanitize_text_field($od["\160\141\x73\x73\167\x6f\162\144\137\x6d\x6f"]) : null;
        $w7 = isset($od["\x63\x6f\156\x66\151\162\x6d\x5f\x70\x61\x73\163\167\x6f\162\x64\137\x6d\157"]) ? sanitize_text_field($od["\143\x6f\156\146\151\x72\155\x5f\160\141\163\x73\x77\x6f\162\x64\x5f\x6d\157"]) : null;
        $this->checkIfPhoneNumberUnique($errors, $VG);
        $this->validatePasswords($errors, $z9, $w7);
        if (empty($errors->errors)) {
            goto sY;
        }
        return $errors;
        sY:
        if ($this->otp_type) {
            goto Hs;
        }
        return $errors;
        Hs:
        return $this->startOTPTransaction($L3, $G6, $errors, $VG, $od);
    }
    private function validatePasswords(WP_Error &$gA, $z9, $w7)
    {
        if (!$this->disable_auto_activate) {
            goto gy;
        }
        return;
        gy:
        if (!(strcasecmp($z9, $w7) !== 0)) {
            goto Ru;
        }
        $gA->add("\160\x61\163\x73\x77\157\162\144\x5f\155\151\x73\x6d\x61\164\x63\150", MoMessages::showMessage(MoMessages::PASS_MISMATCH));
        Ru:
    }
    private function checkIfPhoneNumberUnique(WP_Error &$errors, $VG)
    {
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto EE;
        }
        return;
        EE:
        if (MoUtility::is_blank($VG) || !MoUtility::validate_phone_number($VG)) {
            goto Eb;
        }
        if ($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse(trim($VG), $this->phone_key)) {
            goto iY;
        }
        goto Ih;
        Eb:
        $errors->add("\151\x6e\166\x61\x6c\x69\144\x5f\160\150\157\x6e\145", MoMessages::showMessage(MoMessages::ENTER_PHONE_DEFAULT));
        goto Ih;
        iY:
        $errors->add("\x69\x6e\166\141\154\x69\x64\137\x70\150\157\x6e\x65", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        Ih:
    }
    public function get_email_phone_data()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $ye = isset($od["\x70\150\157\x6e\x65\x5f\x6e\x75\x6d\x62\x65\x72\x5f\155\157"]) ? $od["\x70\x68\x6f\156\x65\137\156\x75\155\x62\145\162\x5f\x6d\157"] : null;
        $XZ = isset($od["\165\163\x65\x72\x5f\x65\x6d\x61\x69\x6c"]) ? $od["\x75\163\x65\x72\137\x65\155\x61\x69\x6c"] : null;
        return array("\x65\x6d\141\x69\154" => sanitize_email($XZ ?? ''), "\160\x68\x6f\156\x65" => MoUtility::process_phone_number($ye ?? ''));
    }
    private function startOTPTransaction($L3, $G6, $errors, $VG, $od)
    {
        if (!(!MoUtility::is_blank(array_filter($errors->errors)) || !isset($od["\162\145\147\x69\x73\164\145\x72\137\156\x6f\156\x63\145"]))) {
            goto KZ;
        }
        return $errors;
        KZ:
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto dw;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto bH;
        }
        $this->send_challenge($L3, $G6, $errors, $VG, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto MQ;
        dw:
        $this->send_challenge($L3, $G6, $errors, $VG, VerificationType::PHONE, null, null, null, $this->form_session_var);
        goto MQ;
        bH:
        $this->send_challenge($L3, $G6, $errors, $VG, VerificationType::BOTH, null, null, null, $this->form_session_var);
        MQ:
        return $errors;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $this->unset_otp_session_variables();
    }
    private function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\123\105\x4c\105\x43\124\x20\x60\x75\163\145\x72\x5f\151\144\x60\x20\x46\x52\x4f\115\x20\x60{$wpdb->prefix}\165\163\145\x72\155\145\164\x61\140\40\127\110\105\122\105\x20\x60\x6d\145\x74\141\x5f\153\145\171\140\x20\x3d\x20\45\x73\40\x41\x4e\x44\x20\140\x6d\145\x74\141\137\166\x61\154\x75\x65\x60\x20\75\x20\40\45\x73", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto Fm;
        }
        array_push($hG, $this->phone_form_id);
        Fm:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto mh;
        }
        return;
        mh:
        $this->is_form_enabled = $this->sanitize_form_post("\x77\160\137\x64\145\x66\141\165\x6c\x74\x5f\x65\156\141\142\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x77\160\x5f\144\145\x66\141\165\154\x74\137\x65\x6e\141\x62\x6c\x65\x5f\x74\171\160\145");
        $this->restrict_duplicates = $this->sanitize_form_post("\167\160\137\x72\x65\x67\x5f\162\x65\163\x74\162\x69\143\164\137\x64\x75\160\x6c\x69\143\141\x74\x65\x73");
        $this->disable_auto_activate = $this->sanitize_form_post("\x77\160\x5f\x72\x65\147\137\x61\x75\x74\x6f\x5f\x61\x63\164\151\x76\x61\164\145") ? false : true;
        update_mo_option("\x77\160\137\144\x65\x66\x61\165\154\164\x5f\x65\156\141\142\154\145", $this->is_form_enabled);
        update_mo_option("\x77\160\x5f\144\x65\146\x61\x75\154\164\x5f\x65\156\141\x62\154\x65\137\x74\x79\160\x65", $this->otp_type);
        update_mo_option("\167\x70\x5f\x72\145\x67\x5f\x72\145\163\x74\x72\151\x63\x74\x5f\144\x75\x70\x6c\151\x63\x61\x74\x65\163", $this->restrict_duplicates);
        update_mo_option("\167\x70\x5f\x72\x65\x67\x5f\x61\165\x74\x6f\137\141\143\164\151\x76\141\164\145", $this->disable_auto_activate ? false : true);
    }
}
Ej:
