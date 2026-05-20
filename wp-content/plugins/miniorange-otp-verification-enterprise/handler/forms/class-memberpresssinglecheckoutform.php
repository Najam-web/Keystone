<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\x50\101\x54\x48")) {
    goto Wc;
}
exit;
Wc:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationLogic;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
if (class_exists("\x4d\x65\x6d\142\145\162\120\162\x65\163\163\x53\151\156\147\x6c\145\103\x68\145\x63\153\x6f\x75\x74\x46\157\x72\155")) {
    goto Lq;
}
class MemberPressSingleCheckoutForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::MEMBERPRESS_SINGLE_REG;
        $this->type_phone_tag = "\x6d\157\137\x6d\162\160\137\163\x69\x6e\x67\154\x65\x5f\160\x68\x6f\x6e\145\137\145\x6e\x61\x62\x6c\x65";
        $this->type_email_tag = "\x6d\157\x5f\155\x72\x70\x5f\x73\x69\x6e\147\x6c\145\x5f\x65\155\141\151\x6c\x5f\x65\156\141\x62\x6c\145";
        $this->type_both_tag = "\x6d\157\137\155\162\160\137\163\x69\156\147\x6c\x65\137\x62\x6f\x74\x68\137\x65\156\x61\142\x6c\145";
        $this->form_name = mo_("\115\x65\155\142\145\x72\120\x72\145\x73\x73\40\123\x69\x6e\147\154\145\x20\x43\x68\x65\x63\x6b\157\165\x74\40\x52\x65\147\x69\x73\164\x72\x61\164\x69\157\x6e\40\106\x6f\x72\155");
        $this->form_key = "\x4d\x45\115\102\x45\x52\x50\122\105\x53\123\123\x49\x4e\107\x4c\x45\x43\110\105\103\x4b\117\125\124";
        $this->is_form_enabled = get_mo_option("\155\162\x70\x5f\x73\151\156\x67\154\145\x5f\x64\145\x66\x61\165\x6c\164\137\145\156\x61\x62\x6c\x65");
        $this->form_documents = MoFormDocs::MRP_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->by_pass_login = get_mo_option("\155\x72\x70\x5f\163\x69\x6e\x67\x6c\145\x5f\141\156\x6f\156\x5f\x6f\156\154\171");
        $this->phone_key = get_mo_option("\155\162\160\x5f\163\151\x6e\x67\x6c\145\x5f\160\150\157\x6e\145\137\153\145\x79");
        $this->otp_type = get_mo_option("\x6d\x72\160\137\163\x69\x6e\147\x6c\145\137\x65\x6e\141\x62\x6c\145\137\x74\x79\160\x65");
        $this->phone_form_id = "\151\156\160\x75\x74\133\x6e\141\x6d\x65\75" . $this->phone_key . "\135";
        $user = wp_get_current_user();
        if (!$user->exists()) {
            goto oJ;
        }
        return;
        oJ:
        add_action("\167\x70\137\x61\x6a\141\x78\137\155\157\155\162\x70\137\163\151\156\x67\x6c\145\x5f\x73\145\156\144\137\x6f\164\x70", array($this, "\x6d\157\x5f\163\145\156\x64\x5f\157\164\x70"));
        add_action("\x77\160\x5f\x61\x6a\141\x78\x5f\x6e\157\x70\162\x69\166\137\x6d\x6f\x6d\x72\160\x5f\163\151\x6e\x67\154\145\x5f\163\x65\x6e\x64\137\157\164\x70", array($this, "\155\157\x5f\x73\x65\156\144\137\157\x74\160"));
        add_filter("\155\x65\160\x72\55\166\x61\x6c\x69\x64\141\x74\145\x2d\x73\x69\x67\156\x75\x70", array($this, "\x6d\x69\156\x69\157\x72\x61\x6e\147\145\137\163\151\x74\x65\x5f\162\x65\147\151\x73\164\145\x72\x5f\146\x6f\162\x6d"), 99, 1);
        add_action("\x77\x70\137\145\156\x71\165\x65\x75\x65\137\x73\x63\x72\x69\160\x74\163", array($this, "\155\x69\x6e\151\157\162\141\x6e\147\x65\137\163\151\156\147\x6c\145\137\x63\x68\145\x63\x6b\157\x75\164\x5f\162\x65\x67\151\163\164\x65\162\x5f\x73\x63\x72\x69\x70\x74"));
        add_action("\165\163\145\x72\137\x72\145\147\151\163\164\145\162", array($this, "\x75\156\163\145\164\155\x65\x70\162\163\x69\x6e\147\x6c\x65\x63\150\145\x63\153\157\x75\164\x53\x65\163\163\151\x6f\156\x56\141\x72\151\x61\142\x6c\x65\163"), 99, 2);
    }
    public function mo_send_otp()
    {
        $Iu = wp_create_nonce("\155\145\x6d\142\145\162\x70\x72\x65\163\x73\x5f\156\x6f\156\x63\x65");
        if (wp_verify_nonce($Iu, "\x6d\145\x6d\142\145\x72\x70\x72\x65\163\x73\137\x6e\x6f\156\143\145")) {
            goto gG;
        }
        return;
        gG:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto Cb;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto JF;
        Cb:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        JF:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\163\x65\162\x5f\160\x68\157\x6e\x65", $od)) {
            goto Q5;
        }
        $this->setSessionAndStartOTPVerification(trim($od["\x75\x73\145\x72\137\160\x68\x6f\x6e\x65"]), null, trim($od["\x75\x73\145\162\x5f\x70\150\x6f\156\x65"]), VerificationType::PHONE);
        goto Mz;
        Q5:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        Mz:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\x65\x72\x5f\145\x6d\141\x69\x6c", $od)) {
            goto V8;
        }
        $this->setSessionAndStartOTPVerification($od["\165\163\145\x72\x5f\x65\155\x61\151\154"], $od["\165\163\145\x72\x5f\145\x6d\141\151\154"], null, VerificationType::EMAIL);
        goto Re;
        V8:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        Re:
    }
    private function setSessionAndStartOTPVerification($hp, $G6, $VG, $CY)
    {
        SessionUtils::add_email_or_phone_verified($this->form_session_var, $hp, $CY);
        $this->send_challenge('', $G6, null, $VG, $CY);
    }
    public function miniorange_single_checkout_register_script()
    {
        wp_register_script("\155\x6f\155\162\160\163\151\156\x67\x6c\x65", MOV_URL . "\151\156\143\154\x75\x64\145\x73\57\152\x73\57\x6d\x6f\155\x72\x70\x73\x69\x6e\x67\x6c\145\x2e\x6d\x69\x6e\56\152\163", array("\x6a\161\165\x65\x72\171"), MOV_VERSION, true);
        wp_localize_script("\155\157\155\162\x70\x73\151\x6e\x67\x6c\x65", "\x6d\x6f\x6d\162\160\x73\x69\x6e\x67\x6c\145", array("\163\151\x74\145\125\122\114" => wp_ajax_url(), "\157\164\160\124\x79\160\145" => $this->otp_type, "\x66\157\162\155\x6b\145\171" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? $this->phone_key : "\165\x73\145\x72\137\145\x6d\141\151\x6c", "\156\157\x6e\143\x65" => wp_create_nonce($this->nonce), "\x62\x75\x74\164\x6f\156\164\145\x78\164" => mo_("\x43\154\151\143\x6b\40\x48\145\x72\x65\x20\x74\157\x20\163\x65\x6e\x64\x20\x4f\x54\120"), "\x69\x6d\147\x55\x52\114" => MOV_LOADER_URL));
        wp_enqueue_script("\x6d\x6f\155\162\x70\163\151\156\147\154\x65");
    }
    public function miniorange_site_register_form($errors)
    {
        if (!$errors) {
            goto Cj;
        }
        return $errors;
        Cj:
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Hu;
        }
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto nN;
        }
        $errors["\165\163\x65\x72\x5f\145\155\x61\151\154"] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        goto ht;
        nN:
        $errors[$this->phone_key] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        ht:
        Hu:
        if (!$errors) {
            goto JQ;
        }
        return $errors;
        JQ:
        $XZ = isset($_POST["\x75\163\145\162\137\x65\155\141\x69\154"]) ? sanitize_email(wp_unslash($_POST["\x75\163\x65\162\137\x65\155\x61\151\x6c"])) : '';
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto xq;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $XZ)) {
            goto kR;
        }
        goto Pm;
        xq:
        $RZ = isset($_POST[$this->phone_key]) ? sanitize_text_field(wp_unslash($_POST[$this->phone_key])) : '';
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $RZ)) {
            goto Yy;
        }
        $errors[$this->phone_key] = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        Yy:
        goto Pm;
        kR:
        $errors["\165\x73\145\x72\x5f\x65\155\x61\151\154"] = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        Pm:
        if (!$errors) {
            goto tm;
        }
        return $errors;
        tm:
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto fX;
        }
        $CY = "\x65\155\141\151\154";
        goto Y7;
        fX:
        $CY = "\160\x68\x6f\156\145";
        Y7:
        $CT = isset($_POST["\155\x6f\x5f\x76\x65\162\151\x66\x79\x5f\x6f\x74\160\137\146\151\145\154\x64"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\137\x76\145\162\151\x66\x79\x5f\157\164\160\x5f\x66\151\x65\x6c\144"])) : '';
        if (!$CT) {
            goto po;
        }
        $this->validate_challenge($CY, null, $CT);
        po:
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $CY)) {
            goto iI;
        }
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto Kz;
        }
        $errors["\165\x73\145\162\137\x65\x6d\x61\x69\x6c"] = MoMessages::showMessage(MoMessages::INVALID_OTP);
        goto Wv;
        Kz:
        $errors[$this->phone_key] = MoMessages::showMessage(MoMessages::INVALID_OTP);
        Wv:
        iI:
        return $errors;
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
        if (!(self::is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto Gs;
        }
        array_push($hG, $this->phone_form_id);
        Gs:
        return $hG;
    }
    private function isPhoneVerificationEnabled()
    {
        $CY = $this->get_verification_type();
        return VerificationType::PHONE === $CY || VerificationType::BOTH === $CY;
    }
    public function unsetmeprsinglecheckoutSessionVariables($aG, $UL)
    {
        $this->unset_otp_session_variables();
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto t3;
        }
        return;
        t3:
        if (!(!current_user_can("\155\x61\x6e\141\x67\x65\x5f\x6f\160\164\151\157\156\163") || !check_admin_referer($this->admin_nonce))) {
            goto tJ;
        }
        return;
        tJ:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!isset($od["\x6d\157\x5f\x63\165\163\x74\157\155\145\162\x5f\166\141\154\x69\144\x61\164\151\157\x6e\x5f\x6d\x72\160\137\x73\151\156\x67\x6c\145\x5f\x64\x65\146\141\165\154\164\x5f\x65\156\x61\142\x6c\145"])) {
            goto Aw;
        }
        if (!(isset($od["\x6d\157\137\x63\165\163\x74\157\x6d\145\x72\x5f\x76\x61\x6c\x69\x64\x61\x74\151\x6f\156\137\155\162\160\x5f\144\x65\146\x61\x75\154\164\x5f\x65\x6e\x61\x62\154\145"]) && $od["\155\x6f\x5f\x63\x75\x73\x74\x6f\155\145\162\x5f\166\141\x6c\x69\144\x61\164\151\157\x6e\137\155\x72\x70\137\x64\145\x66\x61\165\154\x74\x5f\145\x6e\141\142\x6c\x65"])) {
            goto Mp;
        }
        do_action("\155\x6f\x5f\162\145\147\x69\163\x74\x72\x61\164\x69\x6f\156\x5f\163\x68\157\167\137\155\145\163\x73\x61\147\145", "\104\151\x73\x61\142\x6c\145\40\x4d\145\x6d\x62\x65\162\x70\162\x65\x73\x73\40\122\x65\x67\x69\163\x74\x72\141\164\x69\157\x6e\40\x46\x6f\162\155\x20\164\157\40\145\156\x61\142\x6c\145\40\117\124\x50\x20\x76\x65\x72\x69\146\x69\x63\141\x74\x69\157\156\x20\157\156\x20\x4d\145\155\142\145\x72\x70\x72\x65\163\163\x20\x43\150\x65\143\153\x6f\x75\164\x20\x46\x6f\162\x6d\40", "\105\x52\x52\x4f\x52");
        return;
        Mp:
        Aw:
        $this->is_form_enabled = $this->sanitize_form_post("\155\162\160\137\163\151\x6e\147\154\145\137\144\145\x66\x61\x75\154\x74\x5f\x65\156\141\x62\154\x65");
        $this->otp_type = $this->sanitize_form_post("\155\162\x70\137\163\151\x6e\147\x6c\145\x5f\145\x6e\141\x62\x6c\x65\x5f\x74\171\x70\x65");
        $this->phone_key = $this->sanitize_form_post("\x6d\x72\160\x5f\163\x69\156\x67\154\x65\137\160\150\x6f\156\145\137\146\x69\x65\154\144\137\x6b\145\171");
        $this->by_pass_login = $this->sanitize_form_post("\x6d\160\x72\x5f\x73\x69\x6e\x67\154\x65\x5f\x61\156\x6f\156\x5f\157\156\x6c\171");
        if (!$this->basic_validation_check(BaseMessages::MEMBERPRESS_CHOOSE)) {
            goto jN;
        }
        update_mo_option("\x6d\x72\160\137\163\x69\156\x67\154\x65\x5f\144\145\x66\x61\x75\154\164\x5f\145\156\x61\x62\x6c\x65", $this->is_form_enabled);
        update_mo_option("\155\x72\x70\137\163\151\x6e\x67\x6c\x65\137\x65\x6e\141\x62\154\145\x5f\164\171\160\145", $this->otp_type);
        update_mo_option("\x6d\162\160\137\x73\x69\x6e\x67\x6c\x65\x5f\x70\x68\157\x6e\145\137\x6b\145\x79", $this->phone_key);
        update_mo_option("\x6d\x72\x70\x5f\x73\x69\x6e\x67\x6c\145\137\141\156\x6f\156\137\157\x6e\x6c\x79", $this->by_pass_login);
        jN:
    }
}
Lq:
