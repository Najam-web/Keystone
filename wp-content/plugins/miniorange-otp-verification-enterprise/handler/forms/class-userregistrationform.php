<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\x50\101\x54\x48")) {
    goto M0y;
}
exit;
M0y:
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
if (class_exists("\125\x73\x65\x72\122\x65\x67\x69\163\x74\162\x61\164\151\157\156\106\157\x72\x6d")) {
    goto hRz;
}
class UserRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::USERREG;
        $this->phone_form_id = array();
        $this->form_key = "\x55\123\105\x52\122\x45\107";
        $this->type_phone_tag = "\155\x6f\137\x75\x73\x65\162\137\x72\145\x67\137\x66\x6f\162\x6d\x5f\160\150\x6f\x6e\x65\137\145\x6e\x61\142\154\145";
        $this->type_email_tag = "\x6d\157\x5f\x75\x73\x65\x72\137\x72\145\x67\x5f\x66\157\x72\x6d\x5f\145\x6d\141\x69\154\137\x65\156\141\x62\x6c\x65";
        $this->type_both_tag = "\155\157\137\165\163\x65\162\x5f\162\145\147\137\146\x6f\162\x6d\137\x62\x6f\x74\x68\137\145\x6e\x61\x62\x6c\145";
        $this->form_name = mo_("\x55\163\x65\x72\40\x52\145\x67\x69\x73\x74\x72\x61\x74\151\x6f\156\40\x46\x6f\162\x6d\163\40\55\40\x57\x50\40\105\x76\145\162\x65\x73\164");
        $this->is_form_enabled = get_mo_option("\x75\x73\145\162\x5f\x72\145\147\x5f\146\x6f\162\x6d\x5f\x65\x6e\x61\x62\154\x65");
        $this->button_text = get_mo_option("\165\x73\x65\162\x5f\162\145\147\x5f\x66\x6f\x72\155\x73\137\x62\165\x74\x74\x6f\x6e\x5f\x74\x65\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\123\145\x6e\144\x20\x4f\124\120");
        $this->generate_otp_action = "\x6d\151\x6e\151\x6f\162\141\x6e\x67\x65\55\x75\x73\x65\162\x72\x65\x67\146\x6f\x72\x6d\55\x73\145\156\x64\x2d\x6f\x74\160";
        $this->validate_otp_action = "\155\151\x6e\151\x6f\162\141\x6e\147\145\x2d\x75\x73\145\162\162\x65\x67\x66\x6f\162\155\x2d\166\x65\x72\151\146\x79\x2d\x63\157\144\x65";
        $this->form_documents = MoFormDocs::USER_REG_FORMS;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x75\x73\x65\162\137\162\145\x67\137\x66\157\x72\155\137\x65\156\141\x62\x6c\x65\137\x74\171\160\145");
        $this->form_details = maybe_unserialize(get_mo_option("\165\163\145\162\137\x72\x65\147\137\x66\x6f\x72\x6d\137\x66\157\x72\155\x73"));
        if (!empty($this->form_details)) {
            goto QYb;
        }
        return;
        QYb:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto YPV;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\x69\x6e\x70\x75\x74\x5b\x6e\141\155\145\75" . $no["\x70\x68\157\x6e\x65\153\x65\171"] . "\135");
            kUo:
        }
        qm6:
        YPV:
        add_filter("\165\163\x65\x72\137\162\145\x67\x69\163\x74\162\141\x74\x69\157\156\x5f\x72\145\163\x70\157\156\163\145\x5f\141\162\x72\x61\x79", array($this, "\x76\141\x6c\151\144\x61\x74\145\106\157\x72\155"), 99, 3);
        add_action("\167\160\137\x65\156\161\165\145\165\145\x5f\163\143\162\x69\x70\x74\163", array($this, "\x6d\157\137\x65\156\x71\x75\145\165\145\137\x75\x73\145\162\x5f\162\x65\x67\151\x73\x74\x72\x61\x74\x69\x6f\x6e\x5f\x73\143\162\x69\160\164"));
        add_action("\167\x70\x5f\x61\152\141\x78\137{$this->generate_otp_action}", array($this, "\x6d\x6f\x5f\163\145\x6e\x64\137\x6f\164\x70"));
        add_action("\167\x70\x5f\x61\152\x61\x78\137\x6e\x6f\160\162\x69\x76\137{$this->generate_otp_action}", array($this, "\155\157\137\x73\145\x6e\x64\137\157\x74\x70"));
        add_action("\167\160\137\141\x6a\x61\x78\x5f{$this->validate_otp_action}", array($this, "\x70\162\157\143\x65\163\163\x46\157\x72\x6d\101\x6e\x64\x56\x61\154\151\x64\x61\164\145\117\124\120"));
        add_action("\x77\x70\137\x61\x6a\x61\170\x5f\156\x6f\x70\x72\151\166\x5f{$this->validate_otp_action}", array($this, "\x70\x72\x6f\143\x65\163\163\106\157\162\155\101\156\x64\x56\141\154\x69\144\x61\164\145\x4f\124\120"));
    }
    public function mo_enqueue_user_registration_script()
    {
        wp_register_script("\x75\x73\145\x72\162\145\x67", MOV_URL . "\x69\x6e\143\x6c\165\144\x65\163\x2f\152\163\57\x6d\x6f\165\x73\x65\162\x72\x65\x67\56\155\151\156\x2e\x6a\x73", array("\x6a\161\165\x65\162\171"), MOV_VERSION, false);
        wp_localize_script("\x75\163\145\x72\162\x65\x67", "\165\163\145\x72\x72\x65\x67", array("\x73\x69\x74\x65\x55\x52\x4c" => wp_ajax_url(), "\x6f\x74\x70\124\171\160\x65" => $this->ajax_processing_fields(), "\146\157\162\x6d\104\x65\x74\141\151\154\x73" => $this->form_details, "\142\x75\164\164\x6f\x6e\164\x65\x78\164" => $this->button_text, "\x76\x61\x6c\151\x64\141\164\x65\144" => $this->getSessionDetails(), "\x69\155\x67\125\122\x4c" => MOV_LOADER_URL, "\146\151\x65\154\x64\124\145\x78\x74" => mo_("\x45\x6e\164\145\x72\x20\x4f\124\x50\x20\x68\x65\162\x65"), "\x67\x6e\157\156\x63\x65" => wp_create_nonce($this->nonce), "\x6e\157\x6e\x63\x65\x4b\x65\x79" => wp_create_nonce($this->nonce_key), "\x76\x6e\157\x6e\x63\145" => wp_create_nonce($this->nonce), "\x67\x61\x63\x74\x69\157\x6e" => $this->generate_otp_action, "\166\141\x63\164\x69\x6f\156" => $this->validate_otp_action));
        wp_enqueue_script("\x75\x73\x65\x72\162\x65\x67");
    }
    public function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto A3l;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        A3l:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ("\x6d\x6f\137\x75\x73\x65\x72\137\x72\x65\x67\x5f\146\x6f\x72\155\137" . $od["\x6f\x74\160\x54\171\160\145"] . "\137\x65\156\x61\142\x6c\x65" === $this->type_phone_tag) {
            goto KlL;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto xol;
        KlL:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        xol:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\x72\x5f\145\x6d\x61\x69\x6c", $od)) {
            goto nCK;
        }
        SessionUtils::add_email_verified($this->form_session_var, $od["\x75\x73\x65\x72\x5f\145\x6d\x61\151\154"]);
        $this->send_challenge('', $od["\165\x73\145\162\x5f\x65\155\x61\151\154"], null, null, VerificationType::EMAIL);
        goto fAD;
        nCK:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        fAD:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\x72\x5f\x70\150\x6f\x6e\145", $od)) {
            goto kk5;
        }
        SessionUtils::add_phone_verified($this->form_session_var, $od["\165\163\x65\x72\137\x70\x68\157\x6e\145"]);
        $this->send_challenge('', null, null, $od["\x75\x73\145\162\x5f\x70\150\157\x6e\x65"], VerificationType::PHONE);
        goto UPr;
        kk5:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        UPr:
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Piy;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        Piy:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    public function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto UlZ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        UlZ:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge($od["\157\164\x70\124\x79\160\145"], null, $od["\x6f\x74\160\137\x74\x6f\x6b\145\x6e"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $od["\157\x74\x70\x54\171\160\x65"])) {
            goto OmB;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto GXx;
        OmB:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        GXx:
    }
    private function checkIntegrity($od)
    {
        if ("\x70\x68\x6f\156\145" === $od["\x6f\x74\x70\x54\x79\x70\x65"]) {
            goto ZAq;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $od["\x75\163\x65\162\x5f\x65\x6d\x61\151\154"])) {
            goto vct;
        }
        goto sZw;
        ZAq:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x75\163\x65\162\137\160\150\157\156\x65"])) {
            goto qs8;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        qs8:
        goto sZw;
        vct:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        sZw:
    }
    public function validateForm($Jx, $lK, $BV)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $Cx = $BV;
        if (array_key_exists($Cx, $this->form_details)) {
            goto fxP;
        }
        return $Jx;
        fxP:
        if (empty($Jx)) {
            goto YwR;
        }
        return $Jx;
        YwR:
        foreach ($lK as $j1 => $no) {
            if (!($no->field_name === $this->form_details[$BV]["\160\x68\157\x6e\x65\x6b\x65\171"])) {
                goto tUv;
            }
            $vZ = $no->value;
            tUv:
            a5s:
        }
        Jbn:
        if (!($this->otp_type === $this->type_email_tag)) {
            goto KR9;
        }
        $Jx = $this->processEmail($lK, $Cx, $od, $Jx);
        KR9:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto Jqv;
        }
        $Jx = $this->processPhone($Jx, $vZ, $od);
        Jqv:
        if (!empty($Jx)) {
            goto Ccm;
        }
        $this->unset_otp_session_variables();
        Ccm:
        return $Jx;
    }
    public function processEmail($lK, $Cx, $od, $Jx)
    {
        $W5 = $this->form_details[$Cx]["\x65\155\x61\x69\154\x6b\145\171"];
        foreach ($lK as $j1 => $no) {
            if (!($W5 === $no->field_name)) {
                goto txS;
            }
            $OV = $no->value;
            txS:
            LFj:
        }
        JHL:
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto BRZ;
        }
        array_push($Jx, __(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), "\x75\163\145\x72\x2d\162\145\147\x69\163\164\x72\141\x74\x69\157\x6e"));
        BRZ:
        if (SessionUtils::is_email_verified_match($this->form_session_var, $OV)) {
            goto aZj;
        }
        array_push($Jx, __(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), "\165\163\145\162\x2d\162\x65\147\151\x73\x74\162\x61\x74\151\x6f\156"));
        aZj:
        return $Jx;
    }
    public function processPhone($Jx, $vZ, $od)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto eBo;
        }
        if (!SessionUtils::is_phone_verified_match($this->form_session_var, $vZ)) {
            goto Bvz;
        }
        goto bqm;
        eBo:
        array_push($Jx, __(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), "\x75\x73\145\162\x2d\x72\x65\x67\151\x73\x74\162\x61\164\x69\x6f\x6e"));
        goto bqm;
        Bvz:
        array_push($Jx, __(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), "\165\163\x65\162\x2d\162\145\x67\x69\163\x74\162\141\164\151\157\x6e"));
        bqm:
        return $Jx;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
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
        if (!($this->is_form_enabled && ($this->otp_type === $this->type_phone_tag || $this->otp_type === $this->type_both_tag))) {
            goto yHP;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        yHP:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto FRJ;
        }
        return;
        FRJ:
        if (!(!array_key_exists("\x75\x73\145\162\137\x72\145\147\x5f\146\157\x72\155\x5f\146\157\162\155", $_POST) || !check_admin_referer($this->admin_nonce))) {
            goto x0o;
        }
        return;
        x0o:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\x75\x73\x65\162\x5f\x72\x65\x67\x5f\x66\157\162\155\137\x65\156\141\x62\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x75\x73\x65\162\x5f\x72\145\147\x5f\146\x6f\x72\x6d\137\x65\x6e\141\x62\154\x65\137\x74\x79\x70\x65");
        $this->button_text = $this->sanitize_form_post("\165\163\145\162\137\x72\145\x67\x5f\x66\157\x72\155\163\x5f\x62\x75\x74\x74\x6f\156\137\x74\x65\170\x74");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\165\x73\x65\x72\x5f\162\145\147\x5f\x66\x6f\x72\x6d\137\x65\x6e\141\142\154\x65", $this->is_form_enabled);
        update_mo_option("\x75\163\x65\x72\137\x72\145\x67\x5f\x66\157\162\x6d\x5f\x65\156\141\x62\x6c\145\137\x74\x79\160\145", $this->otp_type);
        update_mo_option("\165\x73\145\x72\137\x72\145\x67\137\146\157\x72\155\x73\x5f\x62\x75\x74\x74\157\156\137\x74\x65\170\x74", $this->button_text);
        update_mo_option("\165\163\145\x72\x5f\x72\145\147\x5f\146\x6f\162\155\137\146\x6f\162\x6d\x73", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        foreach (array_filter($od["\165\163\x65\x72\x5f\x72\145\x67\137\x66\x6f\162\155\137\x66\x6f\162\x6d"]["\x66\x6f\162\155"]) as $j1 => $no) {
            $form[$no] = array("\x70\150\157\156\145\x6b\145\171" => $od["\165\x73\x65\x72\x5f\x72\145\147\x5f\x66\x6f\162\x6d\x5f\x66\157\162\155"]["\160\x68\x6f\x6e\145\x6b\x65\x79"][$j1], "\x70\150\157\x6e\x65\x5f\163\x68\x6f\167" => $od["\165\x73\x65\162\x5f\162\145\147\137\146\x6f\x72\155\137\x66\157\162\155"]["\x70\x68\x6f\x6e\145\153\x65\x79"][$j1], "\x65\x6d\141\151\154\153\145\171" => $od["\165\163\145\162\137\162\145\x67\137\146\x6f\x72\155\137\x66\x6f\x72\x6d"]["\145\x6d\141\x69\x6c\x6b\x65\171"][$j1], "\145\155\x61\x69\154\137\163\x68\157\167" => $od["\x75\163\145\162\137\x72\x65\x67\137\146\x6f\x72\x6d\x5f\146\x6f\x72\x6d"]["\x65\x6d\141\151\x6c\153\x65\x79"][$j1]);
            mTq:
        }
        ql1:
        return $form;
    }
}
hRz:
