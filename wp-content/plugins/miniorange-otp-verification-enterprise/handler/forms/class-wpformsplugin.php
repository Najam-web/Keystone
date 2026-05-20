<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\x50\x41\124\110")) {
    goto m0K;
}
exit;
m0K:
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
if (class_exists("\127\x50\x46\x6f\162\x6d\163\x50\x6c\165\x67\151\x6e")) {
    goto xzp;
}
class WPFormsPlugin extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WPFORM;
        $this->phone_form_id = array();
        $this->form_key = "\x57\x50\x46\117\x52\x4d\x53";
        $this->type_phone_tag = "\155\x6f\137\x77\160\x66\157\162\155\x5f\x70\150\x6f\156\x65\137\145\x6e\141\x62\x6c\x65";
        $this->type_email_tag = "\x6d\x6f\137\x77\160\x66\x6f\162\x6d\x5f\x65\155\141\151\x6c\137\145\156\141\142\154\x65";
        $this->type_both_tag = "\x6d\157\137\167\x70\x66\x6f\162\155\x5f\x62\x6f\x74\x68\137\145\x6e\x61\142\x6c\145";
        $this->form_name = mo_("\127\120\x46\x6f\x72\x6d\163");
        $this->is_form_enabled = get_mo_option("\x77\x70\146\x6f\x72\x6d\x5f\x65\156\x61\142\x6c\145");
        $this->button_text = get_mo_option("\x77\x70\x66\157\162\155\163\x5f\163\x65\x6e\144\x6f\x74\160\137\142\x75\164\164\x6f\x6e\x5f\x74\145\x78\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x53\x65\x6e\144\x20\x4f\124\120");
        $this->verify_button_text = get_mo_option("\x77\x70\146\157\x72\x6d\163\137\166\145\162\x69\146\171\137\x62\x75\x74\164\157\156\137\164\145\170\164");
        $this->verify_button_text = !MoUtility::is_blank($this->verify_button_text) ? $this->verify_button_text : mo_("\x56\145\x72\151\x66\x79\40\117\x54\120");
        $this->enter_otp_text = get_mo_option("\x77\x70\x66\x6f\x72\155\x73\137\145\x6e\164\x65\x72\157\164\160\x5f\x66\151\x65\154\x64\x5f\164\x65\170\164");
        $this->enter_otp_text = !MoUtility::is_blank($this->enter_otp_text) ? $this->enter_otp_text : mo_("\105\x6e\164\x65\162\x20\x4f\x54\x50\40\110\x65\x72\145");
        $this->generate_otp_action = "\x6d\x69\x6e\151\x6f\x72\x61\x6e\x67\x65\55\x77\160\x66\x6f\x72\155\x2d\x73\145\x6e\144\x2d\x6f\x74\160";
        $this->validate_otp_action = "\x6d\151\x6e\151\x6f\162\141\x6e\147\145\x2d\x77\x70\x66\x6f\162\155\x2d\166\145\x72\151\x66\171\55\x63\x6f\x64\x65";
        $this->form_documents = MoFormDocs::WP_FORMS_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\x70\146\x6f\162\155\137\145\156\141\x62\x6c\x65\x5f\x74\x79\160\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\167\x70\x66\157\x72\x6d\x5f\x66\157\x72\155\163"));
        if (!empty($this->form_details)) {
            goto AOW;
        }
        return;
        AOW:
        if (!($this->otp_type === $this->type_phone_tag || $this->otp_type === $this->type_both_tag)) {
            goto c6a;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\x23\x77\160\x66\x6f\162\155\163\55" . $j1 . "\55\x66\x69\x65\154\144\x5f" . $no["\160\150\157\x6e\145\x6b\145\171"]);
            bYV:
        }
        DWd:
        c6a:
        add_filter("\x77\x70\x66\157\x72\155\163\137\x70\x72\157\143\x65\x73\163\x5f\x69\156\x69\164\151\x61\154\137\145\x72\x72\x6f\x72\163", array($this, "\166\141\x6c\151\x64\x61\x74\x65\x46\x6f\162\x6d"), 1, 2);
        add_action("\x77\160\x5f\145\156\x71\165\x65\x75\x65\137\x73\143\162\x69\x70\164\163", array($this, "\155\157\x5f\x65\x6e\161\x75\x65\x75\x65\137\x77\x70\x66\x6f\162\x6d\163"));
        add_action("\167\160\x5f\x61\152\x61\x78\137{$this->generate_otp_action}", array($this, "\x73\145\156\144\137\157\164\x70"));
        add_action("\x77\x70\137\141\152\x61\170\x5f\x6e\x6f\160\x72\151\x76\x5f{$this->generate_otp_action}", array($this, "\x73\x65\x6e\144\137\x6f\164\160"));
        add_action("\167\160\137\141\152\x61\x78\137{$this->validate_otp_action}", array($this, "\x70\162\x6f\x63\x65\x73\x73\106\157\x72\155\x41\156\144\x56\141\x6c\151\144\x61\164\145\117\x54\x50"));
        add_action("\x77\x70\137\141\x6a\x61\x78\x5f\156\x6f\160\x72\151\166\x5f{$this->validate_otp_action}", array($this, "\x70\162\x6f\x63\x65\x73\163\106\157\162\x6d\x41\156\144\126\x61\x6c\151\x64\x61\x74\145\117\124\x50"));
    }
    public function mo_enqueue_wpforms()
    {
        wp_register_script("\x6d\157\167\160\x66\x6f\x72\x6d\x73", MOV_URL . "\x69\x6e\143\154\165\x64\x65\163\57\152\x73\x2f\x6d\157\167\x70\146\157\162\155\x73\x2e\155\x69\x6e\56\x6a\163", array("\x6a\161\165\145\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\x77\x70\146\x6f\162\155\163", "\155\157\x77\160\x66\157\x72\x6d\163", array("\x73\x69\x74\x65\125\x52\114" => wp_ajax_url(), "\157\164\x70\124\x79\x70\145" => $this->ajax_processing_fields(), "\146\157\162\x6d\104\145\164\141\151\154\x73" => $this->form_details, "\142\165\x74\164\x6f\x6e\164\145\170\x74" => $this->button_text, "\x76\x61\x6c\151\144\x61\164\x65\144" => $this->getSessionDetails(), "\x69\x6d\x67\x55\122\114" => MOV_LOADER_URL, "\x66\x69\x65\154\144\124\145\x78\x74" => mo_($this->enter_otp_text), "\x76\x65\x72\x69\x66\x79\102\x75\x74\x74\157\x6e\124\145\170\x74" => mo_($this->verify_button_text), "\147\x6e\157\156\143\145" => wp_create_nonce($this->nonce), "\x6e\157\156\143\145\113\145\171" => wp_create_nonce($this->nonce_key), "\166\156\x6f\x6e\x63\x65" => wp_create_nonce($this->nonce), "\x67\x61\x63\x74\x69\157\156" => $this->generate_otp_action, "\x76\x61\x63\164\151\157\156" => $this->validate_otp_action));
        wp_enqueue_script("\155\157\x77\x70\x66\157\x72\x6d\163");
    }
    private function getSessionDetails()
    {
        return array(VerificationType::EMAIL => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL), VerificationType::PHONE => SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE));
    }
    public function send_otp()
    {
        if (!isset($_POST[$this->nonce_key])) {
            goto GC8;
        }
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto bSg;
        }
        return;
        bSg:
        GC8:
        $aF = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ("\155\157\137\167\x70\146\x6f\x72\155\137" . sanitize_text_field($aF["\x6f\x74\160\124\171\x70\x65"]) . "\x5f\x65\x6e\141\x62\154\x65" === $this->type_phone_tag) {
            goto sNA;
        }
        $this->processEmailAndSendOTP($aF);
        goto JcC;
        sNA:
        $this->processPhoneAndSendOTP($aF);
        JcC:
    }
    private function processEmailAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\162\x5f\x65\155\x61\x69\x6c", $od)) {
            goto MkX;
        }
        $G6 = sanitize_email($od["\x75\x73\x65\x72\137\145\155\x61\x69\154"]);
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge('', $G6, null, null, VerificationType::EMAIL);
        goto l7D;
        MkX:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        l7D:
    }
    private function processPhoneAndSendOTP($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\162\137\x70\150\157\156\145", $od)) {
            goto r3q;
        }
        $uv = sanitize_text_field($od["\x75\163\x65\x72\137\160\x68\x6f\156\145"]);
        SessionUtils::add_phone_verified($this->form_session_var, $uv);
        $this->send_challenge('', null, null, $uv, VerificationType::PHONE);
        goto cXI;
        r3q:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        cXI:
    }
    public function processFormAndValidateOTP()
    {
        if (!isset($_POST[$this->nonce_key])) {
            goto z0f;
        }
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Opy;
        }
        return;
        Opy:
        z0f:
        $aF = MoUtility::mo_sanitize_array($_POST);
        $this->validate_ajax_request();
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($aF);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto fOm;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        fOm:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge(sanitize_text_field($od["\157\x74\x70\124\x79\x70\145"]), null, sanitize_text_field($od["\157\x74\160\x5f\164\x6f\153\145\x6e"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, sanitize_text_field($od["\x6f\x74\x70\124\171\160\x65"]))) {
            goto F_6;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto Oyq;
        F_6:
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        Oyq:
    }
    private function checkIntegrity($od)
    {
        if ("\x70\150\157\156\145" === $od["\157\x74\x70\124\171\x70\x65"]) {
            goto ScD;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\x75\x73\x65\162\137\x65\x6d\141\151\x6c"]))) {
            goto zGN;
        }
        goto tsC;
        ScD:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\x75\x73\145\x72\x5f\160\x68\157\x6e\x65"]))) {
            goto eBs;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        eBs:
        goto tsC;
        zGN:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        tsC:
    }
    public function validateForm($errors, $lK)
    {
        $aF = MoUtility::mo_sanitize_array($_POST);
        $Cx = $lK["\151\144"];
        if (array_key_exists($Cx, $this->form_details)) {
            goto mLv;
        }
        return $errors;
        mLv:
        $lK = $this->form_details[$Cx];
        if (empty($errors)) {
            goto OfL;
        }
        return $errors;
        OfL:
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto ywA;
        }
        $W5 = $this->otp_type === $this->type_email_tag ? $lK["\x65\x6d\x61\151\154\x6b\x65\171"] : $lK["\x70\x68\x6f\x6e\x65\x6b\x65\171"];
        $errors[$Cx][$W5] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        return $errors;
        ywA:
        if (!($this->otp_type === $this->type_email_tag || $this->otp_type === $this->type_both_tag)) {
            goto uY4;
        }
        $errors = $this->processEmail($lK, $errors, $Cx, $aF);
        uY4:
        if (!($this->otp_type === $this->type_phone_tag || $this->otp_type === $this->type_both_tag)) {
            goto HIy;
        }
        $errors = $this->processPhone($lK, $errors, $Cx, $aF);
        HIy:
        if (!empty($errors)) {
            goto ndm;
        }
        $this->unset_otp_session_variables();
        ndm:
        return $errors;
    }
    private function processEmail($lK, $errors, $Cx, $aF)
    {
        $W5 = $lK["\x65\155\141\151\154\153\x65\x79"];
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto ZkD;
        }
        $errors[$Cx][$W5] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        ZkD:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_text_field($aF["\x77\160\146\157\162\x6d\163"]["\x66\x69\145\154\x64\163"][$W5]))) {
            goto fYZ;
        }
        $errors[$Cx][$W5] = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        fYZ:
        return $errors;
    }
    private function processPhone($lK, $errors, $Cx, $aF)
    {
        $W5 = $lK["\x70\x68\x6f\156\x65\x6b\145\171"];
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto Ybn;
        }
        $errors[$Cx][$W5] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        Ybn:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($aF["\167\x70\146\157\x72\x6d\x73"]["\x66\151\145\x6c\x64\x73"][$W5]))) {
            goto DSh;
        }
        $errors[$Cx][$W5] = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        DSh:
        return $errors;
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
            goto Qkp;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        Qkp:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto W17;
        }
        return;
        W17:
        if (!(!current_user_can("\x6d\141\156\x61\147\145\x5f\157\160\x74\151\x6f\156\x73") || !check_admin_referer($this->admin_nonce))) {
            goto dU4;
        }
        return;
        dU4:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $N5 = array();
        $lq = array();
        foreach ($form as $BV => $Xt) {
            if (isset($Xt["\x65\162\x72\157\x72"]) || empty($Xt["\145\x6d\x61\151\x6c\137\x73\150\157\x77"]) && empty($Xt["\x70\x68\x6f\x6e\145\137\x73\150\157\x77"])) {
                goto W3M;
            }
            $N5[$BV] = $Xt;
            goto DY2;
            W3M:
            $lq[] = $BV;
            DY2:
            rEK:
        }
        YvH:
        if (!(empty($N5) && isset($od["\155\157\x5f\143\165\x73\x74\x6f\155\145\x72\137\x76\141\154\x69\x64\141\164\x69\x6f\156\x5f\x77\x70\x66\157\162\155\137\145\156\x61\x62\x6c\145"]))) {
            goto cE0;
        }
        $DN = MoMessages::showMessage(MoMessages::INVALID_FORM_DETAILS);
        do_action("\155\x6f\x5f\162\145\147\x69\163\164\x72\141\x74\151\157\x6e\137\x73\150\157\x77\137\x6d\x65\x73\163\141\147\145", $DN, MoConstants::ERROR);
        return;
        cE0:
        if (empty($lq)) {
            goto rJ8;
        }
        $m9 = implode("\x2c\40", $lq);
        $DN = MoMessages::showMessage(MoMessages::INVALID_PHONE_EMAIL_LABEL, array("\x66\x6f\x72\155\137\x69\144\163" => $m9));
        do_action("\x6d\x6f\x5f\x72\145\147\x69\x73\x74\162\x61\164\151\x6f\156\x5f\163\150\157\x77\137\x6d\x65\x73\163\141\x67\x65", $DN, MoConstants::ERROR);
        rJ8:
        $this->is_form_enabled = $this->sanitize_form_post("\x77\x70\x66\x6f\x72\155\x5f\145\x6e\x61\x62\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x77\x70\x66\x6f\x72\x6d\x5f\145\x6e\x61\142\154\145\x5f\x74\171\160\x65");
        $this->button_text = $this->sanitize_form_post("\167\x70\x66\x6f\162\155\x73\137\163\145\156\x64\157\164\x70\x5f\142\165\164\164\157\156\x5f\164\145\170\x74");
        $this->verify_button_text = $this->sanitize_form_post("\167\x70\146\157\x72\x6d\163\137\166\x65\x72\x69\146\171\137\x62\165\x74\x74\x6f\156\137\164\x65\170\164");
        $this->enter_otp_text = $this->sanitize_form_post("\x77\x70\146\x6f\162\155\x73\137\145\156\164\145\x72\157\164\160\137\x66\151\x65\154\x64\x5f\x74\x65\170\164");
        $this->form_details = $N5;
        update_mo_option("\167\x70\146\x6f\162\155\x5f\x65\x6e\141\142\154\x65", $this->is_form_enabled);
        update_mo_option("\x77\x70\146\157\x72\x6d\137\x65\x6e\141\142\154\145\x5f\164\171\x70\145", $this->otp_type);
        update_mo_option("\x77\160\x66\157\162\x6d\x73\137\x73\x65\156\x64\157\164\160\x5f\x62\x75\x74\164\157\x6e\137\164\x65\170\x74", $this->button_text);
        update_mo_option("\167\160\146\157\x72\155\x73\137\x76\145\x72\x69\146\171\137\x62\165\x74\164\x6f\156\137\164\x65\x78\164", $this->verify_button_text);
        update_mo_option("\167\160\x66\157\162\155\163\x5f\145\x6e\x74\x65\x72\157\164\x70\x5f\x66\x69\x65\154\144\137\x74\145\x78\164", $this->enter_otp_text);
        update_mo_option("\167\160\x66\157\162\155\x5f\x66\157\x72\x6d\163", maybe_serialize($this->form_details));
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\167\160\x66\x6f\x72\x6d\x5f\146\x6f\162\155", $od)) {
            goto cOW;
        }
        return $form;
        cOW:
        foreach (array_filter($od["\167\160\x66\157\162\155\137\146\157\162\x6d"]["\x66\x6f\x72\155"]) as $j1 => $no) {
            $lK = $this->getFormDataFromID($no);
            if (!MoUtility::is_blank($lK)) {
                goto lng;
            }
            $form[$no] = array("\145\162\162\x6f\x72" => "\x49\156\x76\141\154\151\144\x20\x6f\x72\40\x6d\151\x73\x73\x69\x6e\147\40\146\x6f\162\x6d\x20\x64\141\x74\x61\56");
            goto l9k;
            lng:
            $Jg = $this->getFieldIDs($od, $j1, $lK);
            $form[sanitize_text_field($no)] = array("\x65\x6d\141\x69\154\153\x65\x79" => $Jg["\x65\x6d\x61\x69\154\x4b\x65\x79"], "\160\x68\x6f\x6e\x65\x6b\x65\x79" => $Jg["\x70\150\157\x6e\145\113\x65\171"], "\x70\x68\x6f\156\145\x5f\163\150\x6f\x77" => sanitize_text_field($od["\167\160\x66\157\162\x6d\x5f\146\x6f\162\x6d"]["\x70\150\157\156\145\x6b\145\171"][$j1]), "\145\155\141\x69\x6c\x5f\163\x68\x6f\167" => sanitize_text_field($od["\x77\160\146\x6f\x72\155\x5f\x66\x6f\162\x6d"]["\145\x6d\x61\x69\154\153\145\171"][$j1]));
            l9k:
        }
        ZRB:
        return $form;
    }
    private function getFormDataFromID($Cx)
    {
        $form = MoUtility::is_blank($Cx) ? null : get_post(absint($Cx));
        if (!(!is_null($form) && isset($form->post_content))) {
            goto EPm;
        }
        return wp_unslash(json_decode($form->post_content));
        EPm:
        return '';
    }
    private function getFieldIDs($od, $j1, $lK)
    {
        $Jg = array("\145\x6d\x61\151\x6c\113\145\x79" => '', "\x70\x68\x6f\x6e\145\x4b\x65\x79" => '');
        if (!empty($od)) {
            goto Wza;
        }
        return $Jg;
        Wza:
        if (!(isset($lK->fields) && is_object($lK->fields))) {
            goto W6e;
        }
        foreach ($lK->fields as $SD) {
            if (property_exists($SD, "\154\x61\142\145\x6c")) {
                goto tEq;
            }
            goto S2A;
            tEq:
            if (!(strcasecmp($SD->label, $od["\x77\160\x66\x6f\x72\155\x5f\146\x6f\x72\155"]["\145\x6d\141\x69\154\x6b\x65\171"][$j1]) === 0)) {
                goto ApL;
            }
            $Jg["\145\155\141\x69\x6c\x4b\145\x79"] = $SD->id;
            ApL:
            if (!(strcasecmp($SD->label, $od["\x77\160\146\157\x72\155\137\146\x6f\162\x6d"]["\160\x68\157\x6e\145\153\x65\171"][$j1]) === 0)) {
                goto aB2;
            }
            $Jg["\x70\150\x6f\x6e\145\x4b\x65\x79"] = $SD->id;
            aB2:
            S2A:
        }
        TUv:
        W6e:
        return $Jg;
    }
}
xzp:
