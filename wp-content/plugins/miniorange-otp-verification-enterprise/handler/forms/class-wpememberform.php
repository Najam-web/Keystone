<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\123\120\101\124\110")) {
    goto QAj;
}
exit;
QAj:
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
if (class_exists("\127\160\105\x6d\x65\x6d\142\145\x72\106\157\162\155")) {
    goto VWK;
}
class WpEmemberForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::EMEMBER;
        $this->type_phone_tag = "\x6d\x6f\137\x65\x6d\x65\x6d\142\x65\x72\137\x70\x68\x6f\156\x65\137\145\156\141\x62\154\x65";
        $this->type_email_tag = "\155\157\x5f\145\155\x65\155\x62\145\x72\137\145\x6d\x61\151\x6c\137\x65\x6e\x61\142\154\x65";
        $this->type_both_tag = "\155\157\x5f\x65\x6d\145\x6d\142\x65\x72\137\142\x6f\x74\150\137\145\x6e\x61\x62\x6c\x65";
        $this->form_key = "\127\x50\x5f\105\x4d\105\115\102\105\122";
        $this->form_name = mo_("\127\x50\40\x65\115\x65\155\142\145\x72");
        $this->is_form_enabled = get_mo_option("\x65\x6d\x65\x6d\x62\145\162\x5f\144\x65\146\141\x75\x6c\164\137\x65\156\x61\142\154\x65");
        $this->phone_key = "\x77\160\137\x65\155\x65\x6d\142\145\x72\x5f\160\x68\x6f\x6e\145";
        $this->phone_form_id = "\151\x6e\160\x75\164\x5b\x6e\141\155\145\75" . $this->phone_key . "\135";
        $this->form_documents = MoFormDocs::EMEMBER_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x65\x6d\145\155\142\145\162\137\x65\156\x61\x62\154\145\137\164\171\x70\x65");
        if (isset($_POST["\137\x77\160\156\157\156\143\x65"])) {
            goto Abw;
        }
        return;
        Abw:
        if (wp_verify_nonce(sanitize_key($_POST["\x5f\x77\x70\156\x6f\156\x63\145"]), "\x65\x6d\x65\155\x62\145\x72\55\x70\x6c\x61\151\156\x2d\162\x65\147\x69\x73\164\162\141\x74\x69\x6f\156\55\156\157\156\x63\x65")) {
            goto QM1;
        }
        return;
        QM1:
        $aF = MoUtility::mo_sanitize_array($_POST);
        if (!(array_key_exists("\x65\155\x65\x6d\x62\145\x72\x5f\144\163\x63\137\x6e\157\156\x63\145", $aF) && !array_key_exists("\157\160\x74\x69\x6f\156", $aF))) {
            goto AW2;
        }
        $this->miniorange_emember_user_registration($aF);
        AW2:
    }
    private function isPhoneVerificationEnabled()
    {
        $CY = $this->get_verification_type();
        return VerificationType::PHONE === $CY || VerificationType::BOTH === $CY;
    }
    private function miniorange_emember_user_registration($aF)
    {
        if (!$this->validatePostFields($aF)) {
            goto Zvv;
        }
        $ye = array_key_exists($this->phone_key, $aF) ? sanitize_text_field($aF[$this->phone_key]) : null;
        $this->startTheOTPVerificationProcess(sanitize_text_field($aF["\167\160\x5f\145\155\145\x6d\x62\145\162\137\165\163\x65\162\137\156\x61\155\145"]), sanitize_email($aF["\x77\x70\137\x65\x6d\x65\155\x62\x65\162\137\145\x6d\141\x69\154"]), $ye);
        Zvv:
    }
    private function startTheOTPVerificationProcess($mo, $G6, $ye)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $errors = new WP_Error();
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto v7k;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto tnq;
        }
        $this->send_challenge($mo, $G6, $errors, $ye, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto geK;
        v7k:
        $this->send_challenge($mo, $G6, $errors, $ye, VerificationType::PHONE, null, null, null, $this->form_session_var);
        goto geK;
        tnq:
        $this->send_challenge($mo, $G6, $errors, $ye, VerificationType::BOTH, null, null, null, $this->form_session_var);
        geK:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
    }
    private function validatePostFields($aF)
    {
        if (!is_blocked_ip(get_real_ip_addr())) {
            goto vEl;
        }
        return false;
        vEl:
        if (!(emember_wp_username_exists(sanitize_text_field($aF["\x77\160\137\145\155\145\155\x62\x65\162\x5f\165\x73\145\x72\x5f\156\x61\155\x65"])) || emember_username_exists(sanitize_text_field($aF["\x77\160\137\145\155\145\155\x62\145\162\x5f\x75\x73\145\162\x5f\156\141\155\x65"])))) {
            goto zL8;
        }
        return false;
        zL8:
        if (!(is_blocked_email(sanitize_text_field($aF["\x77\160\x5f\145\155\x65\x6d\x62\145\x72\x5f\145\x6d\141\x69\154"])) || emember_registered_email_exists(sanitize_text_field($aF["\x77\x70\137\x65\155\x65\x6d\x62\x65\x72\x5f\145\x6d\141\x69\154"])) || emember_wp_email_exists(sanitize_text_field($aF["\167\160\x5f\145\155\x65\155\142\x65\162\137\145\x6d\141\x69\x6c"])))) {
            goto u34;
        }
        return false;
        u34:
        if (!(isset($aF["\145\x4d\145\155\142\145\x72\137\122\145\x67\x69\x73\x74\145\162"]) && array_key_exists("\x77\x70\x5f\145\155\145\155\x62\x65\162\x5f\160\167\144\137\162\x65", $aF) && sanitize_text_field($aF["\167\x70\137\145\x6d\x65\155\142\x65\162\137\160\x77\144"]) !== sanitize_text_field($aF["\x77\160\137\x65\155\x65\x6d\x62\145\162\x5f\160\x77\144\x5f\x72\145"]))) {
            goto IM0;
        }
        return false;
        IM0:
        return true;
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
        if (!($this->is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto QSo;
        }
        array_push($hG, $this->phone_form_id);
        QSo:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Er3;
        }
        return;
        Er3:
        $this->is_form_enabled = $this->sanitize_form_post("\145\x6d\145\155\142\x65\x72\x5f\x64\x65\x66\141\165\154\164\x5f\x65\x6e\x61\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\145\x6d\145\x6d\142\x65\162\x5f\x65\156\141\x62\x6c\145\x5f\164\171\160\x65");
        update_mo_option("\145\155\145\x6d\142\x65\x72\x5f\x64\x65\146\x61\x75\x6c\x74\x5f\x65\x6e\x61\142\154\x65", $this->is_form_enabled);
        update_mo_option("\x65\155\x65\155\142\x65\162\137\145\x6e\x61\142\x6c\145\137\164\171\160\x65", $this->otp_type);
    }
    public function get_email_phone_data()
    {
        $aF = MoUtility::mo_sanitize_array($_POST);
        $ye = array_key_exists($this->phone_key, $aF) ? $aF[$this->phone_key] : null;
        $XZ = array_key_exists("\167\x70\x5f\145\155\145\155\x62\145\162\137\145\x6d\141\x69\154", $aF) ? $aF["\x77\160\137\x65\x6d\145\155\x62\145\162\137\x65\x6d\x61\x69\x6c"] : null;
        return array("\145\155\141\x69\154" => $XZ, "\160\x68\x6f\156\x65" => MoUtility::process_phone_number($ye));
    }
}
VWK:
