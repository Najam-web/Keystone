<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\123\120\x41\124\110")) {
    goto bGm;
}
exit;
bGm:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use WP_Error;
if (class_exists("\122\145\x67\151\x73\x74\x72\x61\x74\151\x6f\156\115\x61\x67\151\143\106\157\162\155")) {
    goto jL9;
}
class RegistrationMagicForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::CRF_DEFAULT_REG;
        $this->type_phone_tag = "\155\157\x5f\x63\x72\x66\x5f\160\x68\x6f\x6e\x65\137\145\156\141\142\154\145";
        $this->type_email_tag = "\155\x6f\137\x63\x72\x66\137\145\155\x61\x69\154\x5f\x65\156\141\142\154\x65";
        $this->type_both_tag = "\x6d\x6f\137\143\162\x66\x5f\x62\x6f\x74\x68\137\x65\x6e\x61\x62\154\145";
        $this->form_key = "\x43\122\x46\137\106\x4f\122\115";
        $this->form_name = mo_("\x52\145\x67\151\163\x74\x72\x61\164\x69\x6f\156\x20\115\x61\147\151\x63\40\50\x52\145\x67\151\163\x74\x72\141\x74\151\x6f\156\40\x46\157\162\x6d\51");
        $this->is_form_enabled = get_mo_option("\x63\x72\146\x5f\144\145\x66\141\165\x6c\x74\x5f\x65\156\141\x62\x6c\x65");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::CRF_FORM_ENABLE;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x63\x72\x66\137\x65\156\x61\142\154\145\x5f\x74\171\x70\145");
        $this->restrict_duplicates = get_mo_option("\x63\162\x66\x5f\162\145\x73\164\x72\x69\x63\164\137\x64\x75\x70\x6c\x69\143\141\x74\145\163");
        $this->form_details = maybe_unserialize(get_mo_option("\143\162\x66\x5f\157\164\x70\x5f\x65\x6e\141\x62\154\x65\144"));
        if (!empty($this->form_details)) {
            goto kOn;
        }
        return;
        kOn:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\151\x6e\160\x75\x74\133\x6e\141\x6d\145\75" . $this->getFieldID($no["\160\x68\157\x6e\x65\x6b\x65\171"], $j1) . "\135");
            s_Z:
        }
        wwR:
        if ($this->checkIfPromptForOTP()) {
            goto boT;
        }
        return;
        boT:
        $this->handle_crf_form_submit($_REQUEST);
    }
    private function checkIfPromptForOTP()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!(array_key_exists("\157\160\164\151\157\156", $od) || !array_key_exists("\163\164\141\x74\137\151\144", $od))) {
            goto CeX;
        }
        return false;
        CeX:
        foreach ($this->form_details as $j1 => $no) {
            if (!(array_key_exists("\163\x74\x61\x74\x5f\x69\x64", $od) || strpos(sanitize_text_field(wp_unslash($od["\x72\155\137\x66\157\x72\155\137\x73\x75\x62\x5f\x69\144"])), "\146\x6f\x72\x6d\x5f" . $j1 . "\x5f") !== false)) {
                goto zbF;
            }
            MoUtility::initialize_transaction($this->form_session_var);
            SessionUtils::set_form_or_field_id($this->form_session_var, $j1);
            return true;
            zbF:
            S1N:
        }
        NAe:
        return false;
    }
    private function isPhoneVerificationEnabled()
    {
        $x_ = $this->get_verification_type();
        return VerificationType::PHONE === $x_ || VerificationType::BOTH === $x_;
    }
    private function isEmailVerificationEnabled()
    {
        $x_ = $this->get_verification_type();
        return VerificationType::EMAIL === $x_ || VerificationType::BOTH === $x_;
    }
    private function handle_crf_form_submit($PJ)
    {
        $XZ = $this->isEmailVerificationEnabled() ? $this->getCRFEmailFromRequest($PJ) : '';
        $ye = $this->isPhoneVerificationEnabled() ? $this->getCRFPhoneFromRequest($PJ) : '';
        $this->miniorange_crf_user($XZ, isset($PJ["\165\163\145\x72\x5f\x6e\141\155\145"]) ? sanitize_text_field($PJ["\165\x73\x65\162\x5f\x6e\x61\x6d\x65"]) : null, $ye);
        $this->checkIfValidated();
    }
    private function checkIfValidated()
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto LbX;
        }
        $this->unset_otp_session_variables();
        LbX:
    }
    private function getCRFEmailFromRequest($PJ)
    {
        $BV = SessionUtils::get_form_or_field_id($this->form_session_var);
        $wV = $this->form_details[$BV]["\x65\155\x61\x69\154\x6b\145\171"];
        return $this->getFormPostSubmittedValue($this->getFieldID($wV, $BV), $PJ);
    }
    private function getCRFPhoneFromRequest($PJ)
    {
        $BV = SessionUtils::get_form_or_field_id($this->form_session_var);
        $Wl = $this->form_details[$BV]["\160\150\x6f\x6e\145\x6b\145\171"];
        return $this->getFormPostSubmittedValue($this->getFieldID($Wl, $BV), $PJ);
    }
    private function getFormPostSubmittedValue($bf, $PJ)
    {
        return isset($PJ[$bf]) ? $PJ[$bf] : '';
    }
    private function getFieldID($j1, $BV)
    {
        global $wpdb;
        $Bd = $wpdb->get_row($wpdb->prepare("\x53\105\114\x45\x43\124\40\x2a\x20\x46\122\117\115\x20\140{$wpdb->prefix}\x72\155\x5f\146\151\x65\154\144\163\140\40\x77\150\145\162\145\x20\x60\x66\x6f\162\155\x5f\151\x64\x60\x20\75\40\x25\x73\40\x61\x6e\144\x20\x60\146\151\145\x6c\x64\137\x6c\x61\x62\x65\x6c\140\40\x3d\x25\x73", array($BV, $j1)));
        return isset($Bd) ? ("\115\x6f\x62\151\x6c\x65" === $Bd->field_type ? $Bd->field_type : "\x45\155\141\151\x6c") . "\137" . $Bd->field_id : "\x6e\165\154\x6c";
    }
    private function miniorange_crf_user($G6, $Hf, $VG)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $errors = new WP_Error();
        if (!$this->isPhoneNumberAlreadyInUse($VG)) {
            goto bbA;
        }
        miniorange_site_otp_validation_form('', '', '', "\120\150\157\156\x65\40\156\165\x6d\x62\x65\162\x20\141\154\x72\x65\x61\144\x79\x20\x69\x6e\40\x75\x73\145\56\40\120\154\x65\141\163\x65\40\105\x6e\x74\145\162\40\141\x20\x64\x69\x66\x66\145\162\145\156\x74\40\120\150\157\x6e\145\40\x6e\165\155\x62\x65\162\56", '', '');
        bbA:
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto T4B;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto MYQ;
        }
        $this->send_challenge($Hf, $G6, $errors, $VG, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto Qhu;
        T4B:
        $this->send_challenge($Hf, $G6, $errors, $VG, VerificationType::PHONE, null, null, null, $this->form_session_var);
        goto Qhu;
        MYQ:
        $this->send_challenge($Hf, $G6, $errors, $VG, VerificationType::BOTH, null, null, null, $this->form_session_var);
        Qhu:
    }
    public function get_email_phone_data()
    {
        $ye = '';
        $XZ = '';
        $od = MoUtility::mo_sanitize_array($_POST);
        foreach ($od as $j1 => $no) {
            if (!(strpos($j1, "\x4d\157\142\x69\x6c\145\x5f") === 0)) {
                goto x8d;
            }
            $ye = sanitize_text_field(wp_unslash($no));
            x8d:
            if (!(strpos($j1, "\105\x6d\141\x69\154\x5f") === 0)) {
                goto Ss0;
            }
            $XZ = sanitize_text_field(wp_unslash($no));
            Ss0:
            iBz:
        }
        YDu:
        return array("\x65\155\x61\x69\154" => $XZ, "\160\150\x6f\156\145" => $ye);
    }
    private function isPhoneNumberAlreadyInUse($ye)
    {
        if (!$this->restrict_duplicates) {
            goto jnC;
        }
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\x4c\105\103\x54\x20\x60\x75\163\145\x72\x5f\x69\x64\140\x20\x46\x52\117\x4d\x20\x60{$wpdb->prefix}\x75\x73\x65\162\155\145\x74\141\x60\40\x57\x48\105\x52\105\40\140\155\x65\164\x61\x5f\x76\x61\154\165\145\x60\x20\x3d\x20\45\x73", $ye));
        return !MoUtility::is_blank($dB);
        jnC:
        return false;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto PXY;
        }
        return;
        PXY:
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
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
            goto Sfi;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        Sfi:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\155\x61\x6e\x61\x67\145\137\x6f\x70\164\151\157\x6e\163") || !check_admin_referer($this->admin_nonce))) {
            goto BQo;
        }
        return;
        BQo:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        $this->is_form_enabled = $this->sanitize_form_post("\143\x72\x66\x5f\144\145\x66\141\x75\x6c\164\137\145\156\x61\142\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\143\x72\x66\137\145\x6e\x61\142\x6c\145\x5f\x74\x79\160\145");
        $this->restrict_duplicates = $this->sanitize_form_post("\143\162\146\x5f\162\145\163\164\x72\151\143\x74\137\144\x75\160\154\151\143\141\164\x65\163");
        update_mo_option("\143\162\146\x5f\x64\145\146\x61\x75\154\x74\x5f\145\x6e\x61\142\x6c\145", $this->is_form_enabled);
        update_mo_option("\x63\x72\x66\x5f\145\x6e\141\x62\x6c\145\x5f\164\x79\160\145", $this->otp_type);
        update_mo_option("\x63\162\x66\x5f\157\164\x70\137\x65\x6e\x61\142\154\x65\144", maybe_serialize($this->form_details));
        update_mo_option("\x63\162\146\137\x72\x65\163\164\162\151\143\164\x5f\144\165\x70\x6c\151\143\x61\x74\x65\163", $this->restrict_duplicates);
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (!(!array_key_exists("\143\x72\146\137\x66\x6f\162\x6d", $od) && empty($od["\143\x72\x66\137\146\x6f\x72\x6d"]["\146\157\x72\x6d"]))) {
            goto r1_;
        }
        return $form;
        r1_:
        foreach (array_filter($od["\143\x72\146\137\x66\157\x72\155"]["\x66\x6f\162\x6d"]) as $j1 => $no) {
            $form[sanitize_text_field($no)] = array("\x65\x6d\x61\151\154\153\x65\171" => sanitize_text_field($od["\143\x72\146\137\146\157\x72\155"]["\x65\x6d\x61\x69\x6c\153\145\171"][$j1]), "\160\x68\x6f\156\145\153\x65\x79" => sanitize_text_field($od["\143\x72\146\137\x66\157\162\x6d"]["\x70\150\157\x6e\x65\153\x65\x79"][$j1]), "\x65\155\141\151\154\137\x73\150\x6f\x77" => sanitize_text_field($od["\x63\x72\x66\x5f\x66\157\x72\x6d"]["\145\155\141\x69\x6c\x6b\145\x79"][$j1]), "\x70\x68\157\x6e\x65\x5f\x73\x68\x6f\x77" => sanitize_text_field($od["\x63\162\x66\137\x66\x6f\162\155"]["\x70\x68\x6f\156\145\153\145\x79"][$j1]));
            GxC:
        }
        R8Z:
        return $form;
    }
}
jL9:
