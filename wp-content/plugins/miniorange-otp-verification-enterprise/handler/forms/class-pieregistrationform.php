<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\x50\101\x54\x48")) {
    goto LKJ;
}
exit;
LKJ:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\x50\x69\145\122\x65\x67\151\x73\x74\x72\x61\164\x69\157\156\x46\157\162\x6d")) {
    goto riu;
}
class PieRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::PIE_REG;
        $this->type_phone_tag = "\155\x6f\137\x70\x69\145\x5f\160\150\157\x6e\x65\x5f\x65\x6e\141\142\x6c\145";
        $this->type_email_tag = "\155\x6f\x5f\x70\151\145\137\x65\155\x61\151\x6c\137\145\156\141\142\154\145";
        $this->type_both_tag = "\155\157\x5f\x70\151\x65\x5f\142\157\x74\x68\x5f\x65\x6e\x61\x62\x6c\x65";
        $this->form_key = "\120\111\x45\137\106\x4f\x52\115";
        $this->form_name = mo_("\120\111\105\x20\122\x65\147\x69\163\x74\x72\x61\164\x69\157\x6e\40\106\x6f\x72\155");
        $this->is_form_enabled = get_mo_option("\x70\x69\145\137\x64\x65\x66\141\165\x6c\x74\137\x65\156\141\142\154\x65");
        $this->form_documents = MoFormDocs::PIE_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\160\151\145\137\145\x6e\141\142\154\x65\137\x74\171\x70\x65");
        $this->phone_key = get_mo_option("\x70\151\x65\x5f\x70\150\157\x6e\145\137\153\145\171");
        $this->phone_form_id = $this->getPhoneFieldKey();
        add_action("\x70\151\145\162\x65\147\151\x73\x74\145\x72\137\x72\145\x67\151\163\x74\x72\141\x74\x69\157\x6e\x5f\x76\x61\154\x69\144\141\164\151\157\x6e\x5f\142\x65\146\x6f\x72\145", array($this, "\x6d\151\x6e\x69\x6f\x72\141\x6e\147\x65\137\160\151\x65\137\165\x73\x65\x72\137\162\x65\147\151\163\x74\x72\141\164\x69\157\x6e"), 99, 1);
    }
    private function isPhoneVerificationEnabled()
    {
        $Vn = $this->get_verification_type();
        return VerificationType::PHONE === $Vn || VerificationType::BOTH === $Vn;
    }
    public function miniorange_pie_user_registration()
    {
        global $errors;
        if (empty($errors->errors)) {
            goto reg;
        }
        return;
        reg:
        if (!$this->checkIfVerificationIsComplete()) {
            goto JXW;
        }
        return;
        JXW:
        if (!(empty($_POST[$this->phone_form_id]) && $this->isPhoneVerificationEnabled())) {
            goto H3N;
        }
        $errors->add("\x6d\x6f\137\x6f\x74\160\x5f\166\145\162\151\146\x79", MoMessages::showMessage(MoMessages::ENTER_PHONE_DEFAULT));
        return;
        H3N:
        $this->startTheOTPVerificationProcess(isset($_POST["\x65\137\155\141\x69\x6c"]) ? sanitize_email(wp_unslash($_POST["\145\137\155\141\151\154"])) : '', isset($_POST[$this->phone_form_id]) ? sanitize_text_field(wp_unslash($_POST[$this->phone_form_id])) : '');
        if ($this->checkIfVerificationIsComplete()) {
            goto ddo;
        }
        $errors->add("\x6d\157\x5f\157\x74\160\x5f\166\145\162\151\146\171", MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
        ddo:
    }
    private function checkIfVerificationIsComplete()
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto VmM;
        }
        $this->unset_otp_session_variables();
        return true;
        VmM:
        return false;
    }
    private function startTheOTPVerificationProcess($G6, $ye)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto R6h;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto A74;
        }
        $this->send_challenge('', $G6, null, $ye, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto VrD;
        R6h:
        $this->send_challenge('', $G6, null, $ye, VerificationType::PHONE, null, null, null, $this->form_session_var);
        goto VrD;
        A74:
        $this->send_challenge('', $G6, null, $ye, VerificationType::BOTH, null, null, null, $this->form_session_var);
        VrD:
    }
    public function get_email_phone_data()
    {
        $ye = '';
        foreach ($_POST as $j1 => $no) {
            if (!(strpos($j1, "\x70\x68\x6f\156\145\137") === 0)) {
                goto w_J;
            }
            $ye = sanitize_text_field(wp_unslash($no));
            goto HoJ;
            w_J:
            KU_:
        }
        HoJ:
        $XZ = isset($_POST["\145\137\155\x61\x69\154"]) ? sanitize_text_field(wp_unslash($_POST["\x65\x5f\155\141\x69\154"])) : '';
        return array("\145\155\141\151\154" => $XZ, "\160\x68\157\156\x65" => $ye);
    }
    private function getPhoneFieldKey()
    {
        $mk = get_option("\x70\x69\x65\137\146\151\x65\154\144\x73");
        if (!(empty($mk) || strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto eKD;
        }
        return '';
        eKD:
        $GK = maybe_unserialize($mk);
        foreach ($GK as $j1) {
            if (!(strcasecmp(trim($j1["\154\141\x62\x65\x6c"]), $this->phone_key) === 0)) {
                goto HrP;
            }
            return str_replace("\55", "\137", sanitize_title($j1["\x74\171\160\x65"] . "\x5f" . (isset($j1["\151\x64"]) ? $j1["\151\144"] : '')));
            HrP:
            fWi:
        }
        utZ:
        return '';
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $Vn = $this->get_verification_type();
        $pC = VerificationType::BOTH === $Vn ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $Vn, $pC);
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
            goto g2o;
        }
        array_push($hG, "\x69\156\x70\x75\164\43" . $this->phone_form_id);
        g2o:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto T4_;
        }
        return;
        T4_:
        $this->is_form_enabled = $this->sanitize_form_post("\x70\151\145\137\144\145\146\141\x75\154\164\137\x65\156\141\x62\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x70\x69\x65\137\x65\x6e\x61\x62\154\145\137\164\x79\160\x65");
        $this->phone_key = $this->sanitize_form_post("\160\x69\145\x5f\x70\x68\157\156\x65\x5f\146\x69\145\x6c\144\137\153\145\x79");
        update_mo_option("\160\151\145\x5f\x64\145\146\141\x75\154\164\137\x65\x6e\x61\x62\x6c\145", $this->is_form_enabled);
        update_mo_option("\160\151\x65\137\x65\156\141\142\x6c\x65\x5f\164\171\160\x65", $this->otp_type);
        update_mo_option("\x70\x69\x65\137\160\150\x6f\x6e\x65\x5f\153\x65\171", $this->phone_key);
    }
}
riu:
