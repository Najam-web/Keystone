<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\120\x41\124\110")) {
    goto SJF;
}
exit;
SJF:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use WP_Error;
if (class_exists("\x50\x72\157\146\151\154\145\x42\165\x69\x6c\144\145\x72\x52\145\x67\x69\x73\164\x72\x61\164\151\157\156\x46\x6f\x72\155")) {
    goto qi5;
}
class ProfileBuilderRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::PB_DEFAULT_REG;
        $this->type_phone_tag = "\155\157\x5f\x70\x62\x5f\x70\150\x6f\x6e\145\x5f\x65\x6e\141\142\x6c\145";
        $this->type_email_tag = "\x6d\157\137\160\142\x5f\x65\x6d\141\x69\154\137\x65\156\x61\x62\154\x65";
        $this->type_both_tag = "\x6d\x6f\137\x70\142\x5f\x62\157\164\x68\x5f\145\x6e\x61\142\x6c\145";
        $this->form_key = "\120\102\x5f\x44\105\106\x41\125\x4c\x54\x5f\x46\117\122\115";
        $this->form_name = mo_("\x50\x72\x6f\146\x69\x6c\x65\x20\x42\x75\151\154\144\x65\162\40\122\x65\147\x69\x73\x74\x72\x61\164\151\x6f\156\40\x46\x6f\162\x6d");
        $this->is_form_enabled = get_mo_option("\x70\142\x5f\144\145\146\141\x75\x6c\164\x5f\145\156\x61\142\154\x65");
        $this->form_documents = MoFormDocs::PB_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x70\142\137\145\x6e\141\x62\x6c\x65\x5f\x74\x79\160\145");
        $this->phone_key = get_mo_option("\160\x62\x5f\160\150\157\156\145\x5f\x6d\145\164\141\137\153\x65\171");
        $this->phone_form_id = "\151\x6e\x70\165\164\133\x6e\x61\x6d\x65\x3d" . $this->phone_key . "\135";
        add_filter("\167\x70\160\142\137\x6f\x75\x74\x70\x75\x74\137\x66\151\x65\154\144\x5f\x65\x72\162\x6f\x72\163\x5f\146\151\154\x74\x65\x72", array($this, "\x66\157\x72\x6d\142\x75\x69\154\144\x65\x72\137\x73\x69\164\145\x5f\162\x65\147\151\x73\x74\162\141\x74\151\157\156\x5f\x65\x72\x72\x6f\x72\x73"), 99, 4);
    }
    private function isPhoneVerificationEnabled()
    {
        $x_ = $this->get_verification_type();
        return VerificationType::PHONE === $x_ || VerificationType::BOTH === $x_;
    }
    public function formbuilder_site_registration_errors($xH, $cz, $zC, $fg)
    {
        if (empty($xH)) {
            goto AKB;
        }
        return $xH;
        AKB:
        if (!("\162\145\x67\151\x73\164\x65\x72" === $zC["\x61\143\x74\151\x6f\156"])) {
            goto xhb;
        }
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto N3u;
        }
        $this->unset_otp_session_variables();
        return $xH;
        N3u:
        $this->startOTPVerificationProcess($xH, $zC);
        xhb:
        return $xH;
    }
    private function startOTPVerificationProcess($xH, $od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $NE = $this->extractArgs($od, $this->phone_key);
        $this->send_challenge($NE["\165\163\145\x72\156\141\x6d\x65"], $NE["\x65\x6d\x61\x69\x6c"], new WP_Error(), $NE["\x70\150\157\x6e\145"], $this->get_verification_type(), $NE["\x70\141\163\x73\x77\x31"], array());
    }
    private function extractArgs($NE, $Y0)
    {
        return array("\165\x73\145\162\x6e\141\155\x65" => $NE["\x75\163\145\162\156\x61\x6d\145"], "\x65\x6d\141\x69\x6c" => $NE["\x65\155\141\x69\154"], "\x70\141\x73\x73\x77\x31" => $NE["\160\141\x73\x73\x77\x31"], "\x70\x68\157\156\145" => MoUtility::sanitize_check($Y0, $NE));
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $this->get_verification_type(), false);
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
            goto q0s;
        }
        array_push($hG, $this->phone_form_id);
        q0s:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto PYk;
        }
        return;
        PYk:
        $this->is_form_enabled = $this->sanitize_form_post("\x70\x62\137\x64\145\146\141\x75\154\x74\x5f\x65\156\141\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\160\142\x5f\x65\156\141\x62\x6c\x65\x5f\164\x79\160\x65");
        $this->phone_key = $this->sanitize_form_post("\x70\142\137\x70\150\x6f\x6e\145\137\x66\151\x65\154\x64\x5f\x6b\x65\x79");
        update_mo_option("\x70\x62\x5f\144\x65\146\x61\165\x6c\x74\x5f\x65\x6e\x61\x62\x6c\x65", $this->is_form_enabled);
        update_mo_option("\160\142\x5f\x65\156\141\142\x6c\x65\x5f\x74\x79\160\145", $this->otp_type);
        update_mo_option("\x70\x62\x5f\160\150\x6f\x6e\x65\x5f\155\x65\x74\141\x5f\x6b\145\x79", $this->phone_key);
    }
}
qi5:
