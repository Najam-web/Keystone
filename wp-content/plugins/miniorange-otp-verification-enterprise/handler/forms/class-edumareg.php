<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\120\x41\124\110")) {
    goto bl;
}
exit;
bl:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoMessages;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Helper\MoConstants;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use WP_Error;
if (class_exists("\x45\144\x75\155\x61\162\x65\147")) {
    goto lc;
}
class Edumareg extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::EDUMAREG;
        $this->type_phone_tag = "\x6d\x6f\137\x65\x64\165\155\141\x72\145\x67\137\x70\x68\157\x6e\x65\137\x65\156\141\142\154\145";
        $this->type_email_tag = "\x6d\x6f\x5f\145\x64\x75\155\x61\x72\145\x67\137\x65\x6d\x61\151\154\137\x65\156\141\x62\x6c\x65";
        $this->phone_key = get_mo_option("\x65\144\x75\x6d\x61\162\145\x67\137\160\x68\157\x6e\145\137\x6b\x65\x79");
        $this->phone_key = $this->phone_key ? $this->phone_key : "\164\x65\x6c\x65\x70\x68\157\156\145";
        $this->form_key = "\105\x44\x55\x4d\101\122\x45\x47\137\124\x48\105\115\x45";
        $this->form_name = mo_("\105\144\x75\x6d\x61\x20\124\x68\x65\x6d\x65\40\122\x65\x67\151\163\x74\162\141\x74\151\157\x6e\x20\x46\157\x72\x6d");
        $this->is_form_enabled = get_mo_option("\x65\144\x75\x6d\141\x72\145\x67\x5f\x65\156\x61\x62\154\145");
        $this->phone_form_id = "\x23\x70\150\157\x6e\x65\x5f\156\x75\x6d\142\x65\x72\x5f\155\157";
        $this->restrict_duplicates = get_mo_option("\x65\x64\165\155\141\x72\x65\147\137\x72\145\x73\164\x72\151\143\x74\x5f\144\x75\160\x6c\151\x63\x61\x74\x65\x73");
        $this->form_documents = MoFormDocs::EDUMA_REG;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x65\144\165\155\141\x72\x65\x67\137\x65\156\x61\142\154\145\137\x74\x79\x70\145");
        add_action("\x72\x65\147\x69\163\164\145\x72\137\x66\x6f\162\x6d", array($this, "\155\x69\156\x69\x6f\x72\141\x6e\147\145\x5f\x61\x64\144\137\x70\150\157\156\x65\x66\x69\145\x6c\144"));
        add_action("\x75\x73\x65\x72\x5f\162\x65\147\x69\163\x74\145\x72", array($this, "\155\x69\156\x69\157\162\141\156\x67\x65\x5f\162\x65\x67\x69\163\x74\x72\x61\x74\151\x6f\156\x5f\x73\x61\x76\x65"), 10, 1);
        add_filter("\162\x65\x67\x69\163\164\x72\141\164\151\x6f\156\x5f\x65\162\x72\157\x72\163", array($this, "\x6d\x69\156\x69\x6f\162\x61\156\x67\145\x5f\163\151\x74\x65\137\162\x65\147\x69\163\164\162\x61\x74\x69\x6f\156\x5f\x65\162\x72\x6f\x72\x73"), 99, 3);
    }
    public function miniorange_add_phonefield()
    {
        echo "\x3c\151\156\160\x75\x74\40\x74\x79\160\x65\x3d\42\x68\x69\144\144\145\156\x22\40\156\x61\x6d\145\75\x22\162\145\x67\x69\163\164\145\162\137\x6e\x6f\156\x63\x65\42\x20\x76\x61\154\165\x65\75\42\x72\145\x67\x69\x73\x74\145\162\137\156\157\156\x63\145\x22\57\x3e";
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto cb;
        }
        echo "\74\160\x3e\x3c\x69\156\x70\165\x74\40\164\171\x70\145\75\42\164\x65\170\164\x22\x20\156\141\155\x65\x3d\x22\x70\x68\x6f\156\x65\137\156\165\155\142\x65\162\137\155\x6f\x22\40\151\x64\75\x22\x70\150\x6f\156\x65\137\156\165\155\x62\145\x72\137\155\x6f\x22\x20\143\154\141\163\163\x3d\x22\x69\156\x70\165\x74\x20\x72\x65\161\x75\151\x72\145\x64\x22\40\x76\141\x6c\x75\145\75\x22\x22\40\x70\x6c\x61\143\145\150\157\x6c\144\145\162\75\42\120\x68\157\x6e\x65\x20\116\x75\x6d\x62\x65\x72\x22\40\x73\164\x79\x6c\145\x3d\42\x22\57\76\x3c\x2f\x70\76\74\142\x72\76";
        cb:
    }
    public function miniorange_registration_save($aG)
    {
        $VG = MoPHPSessions::get_session_var("\x70\x68\x6f\156\x65\x5f\x6e\165\x6d\x62\x65\x72\x5f\x6d\157");
        if (!$VG) {
            goto Rg;
        }
        add_user_meta($aG, $this->phone_key, $VG);
        Rg:
    }
    public function miniorange_site_registration_errors(WP_Error $errors, $L3, $G6)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $VG = isset($od["\x70\150\x6f\156\145\x5f\x6e\165\x6d\x62\145\162\137\155\157"]) ? sanitize_text_field($od["\x70\x68\157\x6e\x65\x5f\x6e\x75\155\142\x65\162\137\155\x6f"]) : null;
        $this->checkIfPhoneNumberUnique($errors, $VG);
        if (empty($errors->errors)) {
            goto Wh;
        }
        return $errors;
        Wh:
        if ($this->otp_type) {
            goto ry;
        }
        return $errors;
        ry:
        return $this->startOTPTransaction($od, $L3, $G6, $errors, $VG);
    }
    public function checkIfPhoneNumberUnique(WP_Error &$errors, $VG)
    {
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto ks;
        }
        return;
        ks:
        if (!(MoUtility::is_blank($VG) || !MoUtility::validate_phone_number($VG))) {
            goto rl;
        }
        $errors->add("\151\156\x76\x61\x6c\151\x64\x5f\x70\150\157\156\145", MoMessages::showMessage(MoMessages::ENTER_PHONE_DEFAULT));
        rl:
        if (!($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($VG, $this->phone_key))) {
            goto LB;
        }
        $errors->add("\144\x75\160\x6c\x69\x63\141\164\145\x5f\x70\x68\x6f\x6e\145", MoMessages::showMessage(MoMessages::PHONE_EXISTS));
        LB:
    }
    public function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\x53\x45\x4c\x45\103\x54\40\x60\165\163\x65\x72\x5f\x69\144\140\x20\x46\122\x4f\x4d\40\140{$wpdb->prefix}\x75\x73\145\162\x6d\145\164\x61\x60\x20\127\x48\x45\x52\105\40\140\x6d\145\164\x61\x5f\x6b\145\171\140\x20\75\40\45\x73\40\x41\x4e\104\x20\140\x6d\145\x74\x61\137\x76\141\154\165\145\x60\x20\75\x20\40\x25\x73", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    private function startOTPTransaction($od, $L3, $G6, $errors, $VG)
    {
        if (!(!MoUtility::is_blank(array_filter($errors->errors)) || !isset($od["\x72\145\x67\151\163\164\145\162\x5f\x6e\x6f\x6e\143\145"]))) {
            goto zp;
        }
        return $errors;
        zp:
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto ku;
        }
        $this->send_challenge($L3, $G6, $errors, $VG, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto oq;
        ku:
        $this->send_challenge($L3, $G6, $errors, $VG, VerificationType::PHONE, null, null, null, $this->form_session_var);
        oq:
        return $errors;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
    }
    public function get_email_phone_data()
    {
        $XZ = isset($_POST["\165\x73\145\x72\137\145\x6d\x61\x69\x6c"]) ? sanitize_text_field(wp_unslash($_POST["\165\163\x65\162\137\x65\155\x61\x69\154"])) : '';
        $ye = isset($_POST["\x70\150\x6f\156\x65\137\x6e\165\x6d\142\145\162\137\155\x6f"]) ? sanitize_text_field(wp_unslash($_POST["\x70\x68\x6f\156\x65\137\156\x75\x6d\142\145\x72\x5f\155\x6f"])) : '';
        return array("\145\x6d\141\x69\154" => $XZ, "\160\150\157\x6e\145" => $ye);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $this->unset_otp_session_variables();
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto zD;
        }
        array_push($hG, $this->phone_form_id);
        zD:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\x61\x6e\141\147\x65\x5f\x6f\x70\x74\x69\157\156\x73") || !check_admin_referer($this->admin_nonce))) {
            goto uA;
        }
        return;
        uA:
        $this->otp_type = $this->sanitize_form_post("\145\x64\165\155\141\x72\145\x67\137\145\x6e\141\142\154\x65\x5f\x74\x79\160\145");
        $this->is_form_enabled = $this->sanitize_form_post("\145\144\165\155\141\x72\145\147\x5f\145\x6e\141\142\154\145");
        $this->restrict_duplicates = $this->sanitize_form_post("\x65\144\165\x6d\141\x72\145\147\137\x72\145\x73\164\x72\x69\x63\x74\x5f\144\165\160\154\151\x63\x61\164\145\x73");
        $this->phone_key = $this->sanitize_form_post("\x65\x64\x75\155\x61\162\x65\x67\x5f\x70\x68\157\x6e\x65\137\146\151\x65\154\x64\x5f\x6b\145\171");
        update_mo_option("\145\144\165\x6d\x61\162\145\147\137\x65\156\x61\142\x6c\145", $this->is_form_enabled);
        update_mo_option("\x65\144\165\x6d\x61\x72\145\147\x5f\145\156\x61\142\x6c\x65\137\164\x79\160\x65", $this->otp_type);
        update_mo_option("\x65\144\x75\x6d\141\x72\145\x67\137\162\145\x73\x74\x72\151\143\164\x5f\144\165\x70\x6c\151\x63\x61\164\x65\x73", $this->restrict_duplicates);
        update_mo_option("\x65\x64\165\x6d\141\x72\145\x67\137\x70\150\157\x6e\x65\x5f\x6b\x65\171", $this->phone_key);
    }
}
lc:
