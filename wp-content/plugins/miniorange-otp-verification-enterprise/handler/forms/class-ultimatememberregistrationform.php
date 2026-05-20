<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\120\x41\124\110")) {
    goto xN7;
}
exit;
xN7:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationLogic;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use um\core\Form;
use WP_Error;
if (class_exists("\x55\x6c\x74\x69\155\141\164\x65\115\145\155\x62\x65\x72\122\145\147\151\163\x74\162\x61\164\x69\157\x6e\106\157\162\x6d")) {
    goto M5B;
}
class UltimateMemberRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = get_mo_option("\165\155\x5f\x69\163\137\x61\152\141\x78\137\146\x6f\162\x6d");
        $this->form_session_var = FormSessionVars::UM_DEFAULT_REG;
        $this->type_phone_tag = "\x6d\157\x5f\x75\155\x5f\160\x68\x6f\156\145\137\x65\x6e\141\x62\x6c\x65";
        $this->type_email_tag = "\x6d\x6f\137\x75\155\x5f\x65\155\141\151\154\x5f\145\x6e\x61\142\x6c\x65";
        $this->type_both_tag = "\155\x6f\137\165\x6d\x5f\142\x6f\x74\150\137\x65\x6e\141\142\154\x65";
        $this->phone_key = get_mo_option("\165\155\x5f\160\150\157\156\x65\137\x6b\145\x79");
        $this->phone_key = $this->phone_key ? $this->phone_key : "\x6d\x6f\x62\151\x6c\x65\x5f\x6e\x75\x6d\142\145\162";
        $this->phone_form_id = "\x69\156\x70\165\164\x5b\x6e\141\155\145\x5e\x3d\x27" . $this->phone_key . "\x27\x5d";
        $this->form_key = "\x55\114\x54\x49\115\101\124\x45\x5f\106\x4f\x52\x4d";
        $this->form_name = mo_("\125\x6c\x74\151\155\141\164\x65\x20\115\x65\x6d\x62\x65\162\x20\122\145\x67\151\163\x74\x72\x61\x74\x69\157\x6e\40\106\x6f\x72\155");
        $this->is_form_enabled = get_mo_option("\165\155\x5f\144\145\146\141\165\x6c\164\x5f\145\156\141\x62\154\145");
        $this->restrict_duplicates = get_mo_option("\x75\155\137\162\145\x73\164\162\151\143\164\x5f\x64\x75\x70\x6c\151\x63\141\x74\145\x73");
        $this->button_text = get_mo_option("\x75\x6d\x5f\142\x75\x74\164\157\156\137\x74\x65\x78\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\154\151\143\153\x20\110\x65\x72\145\40\x74\157\x20\x73\145\156\144\x20\117\124\x50");
        $this->verify_field_meta_key = get_mo_option("\x75\155\x5f\166\x65\x72\151\x66\171\x5f\155\x65\x74\141\137\153\x65\x79");
        $this->form_documents = MoFormDocs::UM_ENABLED;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\165\155\x5f\145\156\x61\x62\x6c\x65\x5f\x74\x79\x70\145");
        if ($this->isUltimateMemberV2Installed()) {
            goto iJh;
        }
        add_action("\x75\x6d\137\163\165\142\x6d\x69\164\137\x66\x6f\x72\155\x5f\x65\162\x72\157\x72\x73\137\x68\x6f\x6f\153\x5f", array($this, "\x6d\151\x6e\x69\157\x72\x61\x6e\147\145\x5f\165\x6d\137\160\x68\157\x6e\x65\x5f\166\141\154\151\144\x61\164\x69\x6f\156"), 99, 1);
        add_action("\165\x6d\x5f\142\x65\146\157\x72\145\x5f\156\145\x77\137\x75\x73\145\162\137\162\145\x67\x69\163\x74\x65\162", array($this, "\155\151\x6e\x69\157\162\141\156\x67\145\137\165\x6d\x5f\x75\163\145\x72\x5f\x72\x65\147\151\x73\164\x72\141\164\x69\x6f\156"), 99, 1);
        goto JSe;
        iJh:
        add_action("\165\x6d\137\163\165\x62\x6d\x69\x74\x5f\x66\x6f\x72\155\x5f\x65\162\162\x6f\x72\x73\137\x68\x6f\157\x6b\137\137\x72\145\147\151\163\x74\x72\x61\164\151\x6f\156", array($this, "\155\151\156\x69\157\162\x61\x6e\147\x65\x5f\x75\x6d\62\x5f\160\150\x6f\x6e\145\137\x76\x61\154\151\x64\141\x74\x69\157\156"), 99, 1);
        add_filter("\x75\155\137\x72\x65\x67\151\163\164\x72\x61\x74\x69\157\156\x5f\x75\x73\x65\162\137\x72\157\x6c\x65", array($this, "\155\151\156\x69\x6f\162\141\x6e\x67\145\x5f\165\155\62\x5f\x75\x73\145\162\x5f\162\145\x67\151\163\164\162\x61\x74\x69\x6f\156"), 99, 2);
        JSe:
        if (!($this->is_ajax_form && $this->otp_type !== $this->type_both_tag)) {
            goto IW6;
        }
        add_action("\167\x70\x5f\145\x6e\x71\x75\145\165\x65\x5f\x73\143\x72\x69\x70\164\163", array($this, "\x6d\151\156\151\157\162\141\156\x67\145\137\162\145\x67\x69\163\164\145\162\x5f\165\155\x5f\163\143\162\151\x70\164"));
        $this->routeData();
        IW6:
    }
    private function isUltimateMemberV2Installed()
    {
        if (!function_exists("\x69\163\x5f\160\x6c\165\147\x69\156\137\x61\x63\x74\x69\x76\x65")) {
            include_once ABSPATH . "\167\x70\x2d\141\x64\x6d\x69\x6e\57\x69\156\x63\154\x75\144\x65\163\x2f\x70\x6c\x75\x67\x69\156\x2e\160\x68\160";
        }
        return is_plugin_active("\x75\154\164\151\155\141\164\145\x2d\155\145\x6d\x62\145\162\57\x75\x6c\x74\x69\x6d\141\x74\145\x2d\x6d\145\x6d\142\145\x72\x2e\160\150\160");
    }
    private function routeData()
    {
        if (array_key_exists("\155\x6f\x5f\165\x6d\162\145\x67\x5f\x6f\x70\x74\151\x6f\156", $_GET)) {
            goto qFt;
        }
        return;
        qFt:
        if (check_ajax_referer($this->nonce, "\x73\x65\143\x75\162\x69\164\x79", false)) {
            goto qtN;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        qtN:
        $od = MoUtility::mo_sanitize_array($_POST);
        $Dd = isset($_GET["\155\157\137\165\155\162\145\147\x5f\157\160\164\x69\x6f\x6e"]) ? sanitize_text_field(wp_unslash($_GET["\155\157\137\165\155\x72\x65\147\137\x6f\x70\x74\x69\157\156"])) : '';
        switch (trim($Dd)) {
            case "\x6d\x69\156\x69\157\x72\x61\x6e\147\145\55\x75\155\55\x61\x6a\x61\x78\55\166\x65\162\151\146\171":
                $this->sendAjaxOTPRequest($od);
                goto Aes;
        }
        pvy:
        Aes:
    }
    private function sendAjaxOTPRequest($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $i5 = MoUtility::sanitize_check("\165\163\x65\x72\x5f\x70\x68\x6f\x6e\x65", $od);
        $G6 = MoUtility::sanitize_check("\x75\x73\145\x72\x5f\x65\x6d\x61\x69\x6c", $od);
        if ($this->otp_type === $this->type_phone_tag) {
            goto RsX;
        }
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        goto TVE;
        RsX:
        $this->checkDuplicates($i5, $this->phone_key, null);
        SessionUtils::add_phone_verified($this->form_session_var, $i5);
        TVE:
        $this->startOtpTransaction(null, $G6, null, $i5, null, null);
    }
    public function miniorange_register_um_script()
    {
        wp_register_script("\x6d\x6f\x76\x75\155", MOV_URL . "\x69\x6e\143\x6c\x75\x64\x65\163\x2f\x6a\163\x2f\165\155\162\145\147\56\x6d\151\156\56\152\x73", array("\x6a\x71\x75\x65\162\171"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\166\165\x6d", "\155\157\165\155\166\141\162", array("\x73\x69\164\145\x55\122\x4c" => site_url(), "\x6f\164\x70\124\171\160\145" => $this->otp_type, "\x6e\x6f\x6e\143\145" => wp_create_nonce($this->nonce), "\142\165\x74\x74\x6f\156\x74\x65\x78\164" => mo_($this->button_text), "\146\x69\145\154\x64" => $this->otp_type === $this->type_phone_tag ? $this->phone_key : "\x75\163\145\162\x5f\x65\x6d\141\151\x6c", "\151\155\x67\x55\x52\x4c" => MOV_LOADER_URL));
        wp_enqueue_script("\x6d\157\x76\x75\155");
    }
    private function isPhoneVerificationEnabled()
    {
        $Vn = $this->get_verification_type();
        return VerificationType::PHONE === $Vn || VerificationType::BOTH === $Vn;
    }
    public function miniorange_um2_user_registration($dU, $NE)
    {
        $Vn = $this->get_verification_type();
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $Vn)) {
            goto YE_;
        }
        if (!SessionUtils::is_otp_initialized($this->form_session_var) && $this->is_ajax_form) {
            goto AcH;
        }
        MoUtility::initialize_transaction($this->form_session_var);
        $NE = $this->extractArgs($NE);
        $this->startOtpTransaction($NE["\165\163\x65\x72\137\154\157\x67\151\x6e"], $NE["\165\x73\x65\x72\137\145\x6d\x61\x69\154"], new WP_Error(), $NE[$this->phone_key], $NE["\x75\163\x65\162\137\x70\x61\x73\x73\x77\157\162\x64"], null);
        goto sIe;
        YE_:
        $this->unset_otp_session_variables();
        return $dU;
        goto sIe;
        AcH:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE), MoConstants::ERROR_JSON_TYPE));
        sIe:
        return $dU;
    }
    private function extractArgs($NE)
    {
        return array("\x75\163\145\x72\x5f\x6c\x6f\x67\x69\156" => $NE["\165\x73\145\x72\x5f\154\x6f\x67\x69\156"], "\x75\x73\x65\162\x5f\x65\x6d\141\x69\154" => $NE["\165\163\145\x72\x5f\x65\155\141\x69\154"], $this->phone_key => $NE[$this->phone_key], "\165\x73\145\162\137\160\141\163\x73\167\157\162\x64" => $NE["\x75\x73\x65\x72\137\160\x61\163\163\x77\x6f\162\144"]);
    }
    public function miniorange_um_user_registration($NE)
    {
        $errors = new WP_Error();
        MoUtility::initialize_transaction($this->form_session_var);
        foreach ($NE as $j1 => $no) {
            if ("\x75\x73\145\162\x5f\154\x6f\147\151\x6e" === $j1) {
                goto crT;
            }
            if ("\x75\x73\145\x72\137\x65\x6d\x61\151\x6c" === $j1) {
                goto CD5;
            }
            if ("\x75\x73\145\x72\x5f\160\x61\x73\163\167\157\x72\x64" === $j1) {
                goto tSM;
            }
            if ($j1 === $this->phone_key) {
                goto CRb;
            }
            $Q3[$j1] = $no;
            goto QV1;
            crT:
            $mo = $no;
            goto QV1;
            CD5:
            $XZ = $no;
            goto QV1;
            tSM:
            $z9 = $no;
            goto QV1;
            CRb:
            $VG = $no;
            QV1:
            ytm:
        }
        U8e:
        $this->startOtpTransaction($mo, $XZ, $errors, $VG, $z9, $Q3);
    }
    private function startOtpTransaction($mo, $XZ, $errors, $VG, $z9, $Q3)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto OBS;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto QUu;
        }
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::EMAIL, $z9, $Q3, null, $this->form_session_var);
        goto QjM;
        OBS:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::PHONE, $z9, $Q3, null, $this->form_session_var);
        goto QjM;
        QUu:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::BOTH, $z9, $Q3, null, $this->form_session_var);
        QjM:
    }
    public function miniorange_um2_phone_validation($NE)
    {
        $form = UM()->form();
        foreach ($NE as $j1 => $no) {
            if ($this->is_ajax_form && $j1 === $this->verify_field_meta_key) {
                goto aJn;
            }
            if ($j1 === $this->phone_key && strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
                goto lTM;
            }
            goto YcE;
            aJn:
            $this->checkIntegrityAndValidateOTP($form, $no, $NE);
            goto YcE;
            lTM:
            $this->process_phone_numbers($no, $j1, $form);
            YcE:
            K3K:
        }
        YQE:
    }
    private function process_phone_numbers($no, $j1, $form = null)
    {
        global $Oi;
        if (MoUtility::validate_phone_number($no)) {
            goto BMi;
        }
        $DN = str_replace("\x23\x23\160\150\x6f\x6e\x65\43\x23", $no, $Oi->get_otp_invalid_format_message());
        $form->add_error($j1, $DN);
        BMi:
        $this->checkDuplicates($no, $j1, $form);
    }
    private function checkDuplicates($no, $j1, $form = null)
    {
        if (!($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($no, $j1))) {
            goto Isl;
        }
        $DN = MoMessages::showMessage(MoMessages::PHONE_EXISTS);
        if ($this->is_ajax_form && SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto FJG;
        }
        $form->add_error($j1, $DN);
        goto j2v;
        FJG:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        j2v:
        Isl:
    }
    private function checkIntegrityAndValidateOTP($form, $no, array $NE)
    {
        $Vn = $this->get_verification_type();
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto mSx;
        }
        $form->add_error($this->verify_field_meta_key, MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
        return;
        mSx:
        $this->checkIntegrity($form, $NE, $Vn);
        $this->validate_challenge($Vn, null, $no);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $Vn)) {
            goto RcF;
        }
        $form->add_error($this->verify_field_meta_key, MoUtility::get_invalid_otp_method());
        RcF:
    }
    public function get_um_dynamic_field_value($rs, $lK)
    {
        foreach ($lK as $j1 => $no) {
            if (!(strpos($j1, $rs . "\x2d") === 0)) {
                goto XY8;
            }
            return sanitize_text_field($no);
            XY8:
            WXV:
        }
        cN7:
        return '';
    }
    public function get_email_phone_data()
    {
        $NE = MoUtility::mo_sanitize_array($_POST);
        $ye = MoUtility::process_phone_number($this->get_um_dynamic_field_value($this->phone_key, $NE));
        $XZ = $this->get_um_dynamic_field_value("\165\163\145\162\x5f\x65\x6d\x61\151\x6c", $NE);
        return array("\145\x6d\141\151\154" => $XZ, "\160\x68\157\156\145" => $ye);
    }
    private function checkIntegrity($ys, array $NE, $Vn)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto gZH;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto E71;
        }
        goto mw3;
        gZH:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $NE[$this->phone_key])) {
            goto W7r;
        }
        $ys->add_error($this->verify_field_meta_key, MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        W7r:
        goto mw3;
        E71:
        if (SessionUtils::is_email_verified_match($this->form_session_var, $NE["\x75\x73\x65\162\x5f\145\x6d\141\151\154"])) {
            goto Dy5;
        }
        $ys->add_error($this->verify_field_meta_key, MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        Dy5:
        mw3:
    }
    public function miniorange_um_phone_validation($NE)
    {
        global $ultimatemember;
        foreach ($NE as $j1 => $no) {
            if ($this->is_ajax_form && $j1 === $this->verify_field_meta_key) {
                goto Gle;
            }
            if ($j1 === $this->phone_key && strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
                goto Wrr;
            }
            goto td3;
            Gle:
            $this->checkIntegrityAndValidateOTP($ultimatemember->form, $no, $NE);
            goto td3;
            Wrr:
            $this->process_phone_numbers($no, $j1, $ultimatemember->form);
            td3:
            cK4:
        }
        bJh:
    }
    private function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\x53\x45\114\105\103\124\x20\140\x75\x73\145\162\x5f\151\x64\x60\40\106\122\117\115\40\x60{$wpdb->prefix}\165\163\145\162\155\x65\164\x61\140\x20\x57\x48\105\122\105\x20\x60\x6d\x65\164\x61\x5f\153\x65\x79\x60\40\75\40\45\x73\x20\101\116\104\40\x60\155\145\164\141\x5f\166\141\154\165\145\x60\x20\75\40\40\45\163", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto C3A;
        }
        return;
        C3A:
        $Vn = $this->get_verification_type();
        $pC = VerificationType::BOTH === $Vn ? true : false;
        if ($this->is_ajax_form) {
            goto qNV;
        }
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $Vn, $pC);
        qNV:
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        if (!function_exists("\x69\163\137\x70\154\165\147\x69\x6e\x5f\x61\x63\164\151\166\145")) {
            include_once ABSPATH . "\x77\x70\55\x61\x64\x6d\x69\x6e\x2f\151\x6e\143\x6c\165\144\145\x73\57\x70\x6c\165\x67\151\156\x2e\160\x68\x70";
        }
        if ($this->isUltimateMemberV2Installed()) {
            goto IY5;
        }
        $this->register_ultimateMember_user($rC, $G6, $z9, $VG, $Q3);
        goto vyz;
        IY5:
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
        vyz:
    }
    public function register_ultimateMember_user($rC, $G6, $z9, $VG, $Q3)
    {
        $NE = array();
        $NE["\165\163\x65\162\137\x6c\157\x67\x69\156"] = $rC;
        $NE["\165\x73\145\x72\x5f\145\155\141\x69\154"] = $G6;
        $NE["\165\x73\x65\162\x5f\x70\x61\x73\x73\x77\x6f\162\x64"] = $z9;
        $NE = array_merge($NE, $Q3);
        $aG = wp_create_user($rC, $z9, $G6);
        $this->unset_otp_session_variables();
        do_action("\x75\155\137\141\146\x74\x65\162\x5f\156\145\x77\x5f\x75\x73\145\x72\x5f\162\x65\147\x69\x73\x74\145\162", $aG, $NE);
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto wQp;
        }
        array_push($hG, $this->phone_form_id);
        wQp:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Lvb;
        }
        return;
        Lvb:
        $this->is_form_enabled = $this->sanitize_form_post("\165\155\x5f\144\145\146\141\x75\x6c\x74\x5f\x65\x6e\x61\x62\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\165\155\137\145\156\141\142\x6c\145\x5f\x74\171\160\x65");
        $this->restrict_duplicates = $this->sanitize_form_post("\165\155\137\x72\x65\163\164\162\151\143\x74\137\x64\x75\160\x6c\x69\x63\x61\164\x65\163");
        $this->is_ajax_form = $this->sanitize_form_post("\x75\x6d\x5f\x69\163\137\141\x6a\141\170\137\146\x6f\162\x6d");
        $this->button_text = $this->sanitize_form_post("\x75\155\x5f\142\165\x74\164\157\x6e\x5f\164\145\x78\164");
        $this->verify_field_meta_key = $this->sanitize_form_post("\165\155\137\166\145\x72\x69\146\171\x5f\x6d\x65\x74\x61\137\153\145\171");
        $this->phone_key = $this->sanitize_form_post("\x75\x6d\137\x70\x68\x6f\x6e\x65\x5f\x6b\145\171");
        if (!$this->basic_validation_check(BaseMessages::UM_CHOOSE)) {
            goto nbi;
        }
        update_mo_option("\165\155\137\x70\150\157\156\x65\x5f\153\x65\171", $this->phone_key);
        update_mo_option("\x75\155\137\144\x65\146\x61\x75\154\164\137\145\x6e\x61\142\154\x65", $this->is_form_enabled);
        update_mo_option("\x75\x6d\137\145\156\x61\142\154\145\137\x74\x79\160\145", $this->otp_type);
        update_mo_option("\165\155\137\x72\145\x73\x74\x72\151\x63\x74\x5f\x64\x75\160\154\151\143\x61\x74\145\x73", $this->restrict_duplicates);
        update_mo_option("\165\x6d\x5f\151\x73\137\141\x6a\141\170\137\146\157\162\x6d", $this->is_ajax_form);
        update_mo_option("\165\x6d\137\x62\x75\164\x74\x6f\x6e\x5f\x74\145\x78\164", $this->button_text);
        update_mo_option("\165\155\137\x76\145\x72\x69\x66\171\137\x6d\145\x74\141\137\153\145\171", $this->verify_field_meta_key);
        nbi:
    }
}
M5B:
