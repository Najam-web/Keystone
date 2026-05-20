<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\120\101\124\110")) {
    goto Ra;
}
exit;
Ra:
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
use WP_User;
if (class_exists("\x4d\157\125\115\120\x61\163\x73\x77\x6f\162\144\x52\145\163\145\x74")) {
    goto iu;
}
class MoUMPasswordReset extends FormHandler implements IFormHandler
{
    use Instance;
    private $field_key;
    private $is_only_phone_reset;
    protected function __construct()
    {
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::UM_PASS_RESET;
        $this->type_phone_tag = "\155\x6f\137\x75\x6d\137\x70\150\x6f\x6e\145\x5f\x65\x6e\141\x62\x6c\145";
        $this->type_email_tag = "\155\x6f\x5f\165\155\x5f\x65\x6d\141\151\x6c\137\x65\156\141\x62\154\145";
        $this->phone_form_id = '';
        $this->field_key = "\165\x73\145\x72\156\x61\155\x65\137\142";
        $this->form_key = "\x55\115\x5f\120\x41\123\x53\x5f\122\105\123\105\x54";
        $this->form_name = mo_("\125\154\164\x69\155\x61\x74\x65\40\x4d\145\155\x62\145\x72\x20\120\141\163\163\167\157\x72\x64\x20\x52\x65\163\145\x74\40\106\x6f\162\x6d");
        $this->is_form_enabled = get_option("\x6d\x6f\x5f\165\155\137\x70\162\x5f\x70\x61\x73\163\x5f\145\156\x61\142\154\145") ? true : false;
        $this->phone_key = get_option("\x6d\x6f\x5f\165\155\x5f\x70\162\137\x70\x61\x73\x73\x70\x68\x6f\156\x65\137\153\x65\x79");
        $this->phone_key = $this->phone_key ? $this->phone_key : "\155\157\142\x69\154\x65\x5f\156\165\x6d\x62\x65\x72";
        $this->form_documents = MoFormDocs::UM_PASS_RESET_FORM_LINK;
        $this->generate_otp_action = "\155\157\x5f\165\x6d\x70\162\137\163\x65\156\x64\137\x6f\164\x70";
        $this->validate_otp_action = "\x6d\157\x5f\165\x6d\x70\x72\x5f\x76\x61\154\151\x64\x61\x74\145\137\157\164\x70";
        $this->button_text = get_option("\x6d\x6f\137\x75\x6d\x5f\x70\x72\x5f\160\141\x73\163\137\142\x75\x74\x74\157\x6e\137\164\145\170\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\123\x65\x6e\144\40\117\124\120");
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_option("\155\x6f\x5f\165\155\x5f\160\162\x5f\145\156\141\x62\154\x65\144\137\x74\171\160\x65");
        $this->is_only_phone_reset = get_option("\x6d\157\137\x75\155\x5f\x70\x72\x5f\x6f\x6e\154\x79\x5f\x70\150\x6f\x6e\x65\x5f\x72\145\163\145\x74");
        if (!$this->is_only_phone_reset) {
            goto vP;
        }
        $this->phone_form_id = "\x69\x6e\x70\165\164\x23\x75\163\x65\162\x6e\x61\155\145\x5f\142";
        vP:
        add_action("\167\160\137\x61\152\141\x78\x5f\x6e\157\160\162\151\x76\137" . $this->generate_otp_action, array($this, "\x73\x65\156\144\137\141\x6a\x61\x78\x5f\x6f\x74\160\137\x72\145\x71\165\x65\163\x74"));
        add_action("\x77\x70\x5f\x61\152\141\170\x5f" . $this->generate_otp_action, array($this, "\x73\x65\x6e\x64\137\x61\152\141\x78\x5f\157\164\x70\x5f\162\x65\161\165\x65\x73\x74"));
        add_action("\167\160\137\141\152\x61\x78\x5f\x6e\x6f\x70\162\x69\166\137" . $this->validate_otp_action, array($this, "\x6d\x6f\137\166\145\162\x69\x66\x79\137\x61\x6a\141\x78\137\x6f\164\160\x5f\x72\x65\161\165\x65\163\164"));
        add_action("\x77\160\137\141\152\141\x78\x5f" . $this->validate_otp_action, array($this, "\x6d\x6f\x5f\x76\x65\x72\151\x66\x79\137\x61\152\141\170\x5f\157\x74\x70\x5f\x72\145\161\x75\x65\163\x74"));
        add_action("\x77\x70\x5f\145\156\161\x75\145\x75\145\x5f\163\x63\162\151\160\x74\163", array($this, "\x6d\151\x6e\151\157\162\x61\156\147\x65\137\x72\145\x67\x69\x73\164\x65\162\137\165\155\x5f\163\143\x72\x69\x70\x74"));
        add_action("\x75\155\x5f\162\x65\x73\145\164\137\x70\141\x73\x73\x77\157\162\144\137\145\x72\162\x6f\162\x73\x5f\150\157\x6f\153", array($this, "\x75\155\137\x72\x65\x73\x65\164\x5f\x70\141\x73\x73\x77\x6f\162\x64\x5f\x65\x72\x72\157\162\163\x5f\x68\x6f\x6f\x6b"), 99);
        add_action("\x75\x6d\x5f\162\145\x73\145\x74\137\x70\141\163\x73\167\x6f\x72\144\x5f\x70\162\x6f\143\145\x73\163\137\150\x6f\x6f\x6b", array($this, "\x75\x6d\137\x72\145\x73\145\164\x5f\x70\141\x73\163\x77\x6f\162\144\137\x70\162\x6f\x63\x65\163\163\x5f\150\157\157\x6b"), 1);
    }
    public function send_ajax_otp_request()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto sO;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        sO:
        MoUtility::initialize_transaction($this->form_session_var);
        $od = MoUtility::mo_sanitize_array($_POST);
        $mo = MoUtility::sanitize_check("\165\x73\x65\162\x6e\x61\155\x65", $od);
        $user = $this->getUser($mo);
        SessionUtils::add_user_in_session($this->form_session_var, $mo);
        if (!$user) {
            goto tP;
        }
        SessionUtils::add_user_in_session($this->form_session_var, $mo);
        $ye = get_user_meta($user->ID, $this->phone_key, true);
        $this->startOtpTransaction($user->user_email, $ye, $od);
        goto eR;
        tP:
        if ($this->is_only_phone_reset) {
            goto wF;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::USERNAME_NOT_EXIST), MoConstants::ERROR_JSON_TYPE));
        goto o4;
        wF:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::RESET_LABEL_OP), MoConstants::ERROR_JSON_TYPE));
        o4:
        eR:
    }
    private function startOtpTransaction($XZ, $VG, $od)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto U2;
        }
        $this->send_challenge($od["\165\x73\x65\162\x6e\141\x6d\145"], $XZ, null, $VG, VerificationType::EMAIL);
        goto Ng;
        U2:
        if (!empty($VG)) {
            goto Q2;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_NOT_FOUND), MoConstants::ERROR_JSON_TYPE));
        Q2:
        $this->send_challenge($od["\x75\163\x65\162\156\x61\x6d\x65"], $XZ, null, $VG, VerificationType::PHONE);
        Ng:
    }
    public function miniorange_register_um_script()
    {
        wp_register_script("\155\157\165\x6d\160\x72", MOV_URL . "\x69\x6e\x63\x6c\165\144\x65\x73\x2f\x6a\163\x2f\155\x6f\165\155\160\141\163\x73\x72\145\163\145\164\x2e\155\x69\156\56\x6a\x73", array("\x6a\x71\165\x65\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\165\x6d\160\x72", "\155\157\165\x6d\x70\162\166\141\162", array("\163\x69\x74\x65\125\x52\x4c" => wp_ajax_url(), "\156\x6f\x6e\x63\145" => wp_create_nonce($this->nonce), "\x62\x75\x74\164\x6f\x6e\164\x65\x78\x74" => mo_($this->button_text), "\x61\143\x74\x69\157\x6e" => array("\163\x65\156\x64" => $this->generate_otp_action), "\166\141\143\x74\151\x6f\x6e" => $this->validate_otp_action, "\146\x69\145\154\144\x4b\x65\x79" => $this->field_key, "\x72\x65\x73\145\164\114\141\x62\145\154\124\145\x78\x74" => MoMessages::showMessage($this->is_only_phone_reset ? MoMessages::RESET_LABEL_OP : MoMessages::RESET_LABEL), "\160\x68\124\145\170\164" => $this->is_only_phone_reset ? mo_("\x45\156\164\x65\162\x20\x59\x6f\x75\x72\x20\x50\150\157\156\x65\40\116\165\x6d\142\145\x72") : mo_("\105\x6e\164\145\162\40\131\x6f\165\162\x20\x45\x6d\141\x69\154\x2c\x20\125\x73\x65\x72\x6e\141\x6d\145\40\157\x72\40\120\150\157\x6e\145\40\116\x75\155\142\x65\x72")));
        wp_enqueue_script("\155\157\x75\155\160\x72");
    }
    public function mo_verify_ajax_otp_request()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto uP;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        uP:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Zz;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        Zz:
    }
    public function um_reset_password_errors_hook()
    {
        $form = $this->getum_formObj();
        $od = MoUtility::mo_sanitize_array($_POST);
        $mo = MoUtility::sanitize_check($this->field_key, $od);
        if (!isset($form->errors)) {
            goto UJ;
        }
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && MoUtility::validate_phone_number($mo))) {
            goto R9;
        }
        $user = $this->getUserFromPhoneNumber($mo);
        if (!$user) {
            goto CD;
        }
        $form->errors = null;
        if (isset($form->errors)) {
            goto Ab;
        }
        $this->check_reset_password_limit($form, $user->ID);
        Ab:
        goto eC;
        CD:
        $form->add_error($this->field_key, MoMessages::showMessage(MoMessages::USERNAME_NOT_EXIST));
        eC:
        R9:
        UJ:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $x_ = $this->get_verification_type();
        $this->checkIntegrity($od);
        $this->validate_challenge($x_, null, $od["\x6f\x74\x70\137\164\157\153\145\156"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto pk;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto Bq;
        pk:
        wp_send_json(MoUtility::create_json("\x53\165\143\143\145\x73\x73\41\x20\x52\145\144\x69\162\x65\143\164\x69\156\x67\40\x74\157\40\x74\x68\x65\40\x70\x61\x73\163\167\x6f\162\x64\x20\x72\145\x73\145\164\x20\x70\141\147\x65\56\56\x2e\56", MoConstants::SUCCESS_JSON_TYPE));
        $this->get_user_and_reset_password($od);
        Bq:
    }
    private function checkIntegrity($od)
    {
        $Qz = SessionUtils::get_user_submitted($this->form_session_var);
        if (!($Qz !== $od["\x75\163\x65\x72\x6e\x61\155\x65"])) {
            goto rd;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::USERNAME_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        rd:
    }
    private function get_user_and_reset_password($od)
    {
        $mo = $od["\165\163\145\162\x6e\x61\155\x65"];
        $user = $this->getUser($mo);
        $aG = $user->ID;
        $j1 = get_password_reset_key($user);
        if (empty($j1->errors)) {
            goto np;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_USERNAME), MoConstants::ERROR_JSON_TYPE));
        np:
        $UD = $_SERVER["\110\x54\x54\120\137\x4f\122\111\x47\111\116"] . $_SERVER["\x52\x45\121\x55\x45\x53\x54\x5f\x55\122\x49"] . "\77\x6b\x65\x79\75" . $j1 . "\46\151\x64\x3d" . $aG;
        wp_safe_redirect($UD);
        exit;
    }
    public function um_reset_password_process_hook()
    {
        $user = MoUtility::sanitize_check("\x75\x73\145\162\156\141\155\145\137\x62", $_POST);
        $user = $this->getUser(trim($user));
        $AK = $this->getUmpwd_obj();
        um_fetch_user($user->ID);
        $this->getUmUserObj()->password_reset();
        wp_safe_redirect($AK->reset_url());
        exit;
    }
    public function getUser($mo)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && MoUtility::validate_phone_number($mo)) {
            goto I_;
        }
        if ($this->is_only_phone_reset && !MoUtility::validate_phone_number($mo)) {
            goto HD;
        }
        if (is_email($mo) && !$this->is_only_phone_reset) {
            goto n7;
        }
        $user = get_user_by("\154\157\147\151\x6e", $mo);
        goto yd;
        I_:
        $mo = MoUtility::process_phone_number($mo);
        $user = $this->getUserFromPhoneNumber($mo);
        goto yd;
        HD:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::RESET_LABEL_OP), MoConstants::ERROR_JSON_TYPE));
        goto yd;
        n7:
        $user = get_user_by("\145\155\x61\x69\x6c", $mo);
        yd:
        return $user;
    }
    private function getum_formObj()
    {
        if ($this->isUltimateMemberV2Installed()) {
            goto GP;
        }
        global $ultimatemember;
        return $ultimatemember->form;
        goto ND;
        GP:
        return UM()->form();
        ND:
    }
    private function getUmpwd_obj()
    {
        if ($this->isUltimateMemberV2Installed()) {
            goto Om;
        }
        global $ultimatemember;
        return $ultimatemember->password;
        goto EQ;
        Om:
        return UM()->password();
        EQ:
    }
    private function getUmUserObj()
    {
        if ($this->isUltimateMemberV2Installed()) {
            goto IC;
        }
        global $ultimatemember;
        return $ultimatemember->user;
        goto Un;
        IC:
        return UM()->user();
        Un:
    }
    private function getUmOptions()
    {
        if ($this->isUltimateMemberV2Installed()) {
            goto v4;
        }
        global $ultimatemember;
        return $ultimatemember->options;
        goto aD;
        v4:
        return UM()->options();
        aD:
    }
    private function getUserFromPhoneNumber($mo)
    {
        global $wpdb;
        $dB = $wpdb->get_row($wpdb->prepare("\x53\x45\x4c\105\x43\124\x20\140\x75\163\x65\162\x5f\x69\144\140\40\106\122\x4f\115\40\140{$wpdb->prefix}\165\x73\x65\x72\x6d\145\x74\141\140\40\127\110\105\122\x45\x20\x60\155\145\x74\141\x5f\153\x65\x79\140\x20\75\x20\45\x73\40\x41\x4e\104\40\x60\155\x65\x74\x61\x5f\166\x61\x6c\x75\145\x60\40\75\40\45\x73", array($this->phone_key, $mo)));
        return !MoUtility::is_blank($dB) ? get_userdata($dB->user_id) : false;
    }
    public function check_reset_password_limit($form, $aG)
    {
        $U8 = (int) get_user_meta($aG, "\160\141\x73\163\x77\x6f\x72\144\x5f\162\x73\164\x5f\x61\164\164\145\155\160\164\x73", true);
        $EE = user_can(intval($aG), "\155\141\156\x61\x67\145\x5f\157\x70\x74\x69\157\156\x73");
        if (!$this->getUmOptions()->get("\145\156\141\x62\x6c\145\x5f\x72\145\163\x65\164\x5f\160\141\163\163\167\x6f\x72\x64\x5f\154\151\x6d\x69\x74")) {
            goto OQ;
        }
        if ($this->getUmOptions()->get("\x64\x69\x73\x61\142\x6c\145\x5f\141\144\x6d\x69\156\137\x72\145\163\145\164\137\x70\141\163\x73\x77\157\x72\144\137\x6c\151\155\151\164") && $EE) {
            goto L5;
        }
        $Vp = $this->getUmOptions()->get("\x72\145\x73\x65\x74\x5f\160\x61\x73\163\x77\157\x72\144\x5f\154\151\x6d\151\164\x5f\x6e\x75\155\x62\145\x72");
        if ($U8 >= $Vp) {
            goto ox;
        }
        update_user_meta($aG, "\160\141\163\163\x77\157\x72\144\137\x72\163\164\137\141\164\164\145\155\160\164\163", $U8 + 1);
        goto D2;
        ox:
        $form->add_error($this->field_key, __("\x59\x6f\165\40\x68\x61\166\x65\x20\162\x65\141\x63\x68\x65\x64\x20\164\x68\145\40\x6c\x69\155\151\x74\40\x66\157\162\x20\x72\x65\161\x75\x65\x73\164\151\156\x67\40\160\x61\163\163\x77\157\x72\x64\40\42\56\15\12\x20\40\x20\40\x20\40\40\40\40\x20\40\x20\40\x20\x20\x20\40\40\40\40\x22\x63\150\141\156\x67\145\x20\146\157\x72\40\164\x68\151\163\x20\165\x73\145\162\40\x61\154\x72\145\141\x64\x79\x2e\x20\103\x6f\156\x74\141\x63\164\x20\x73\x75\160\x70\x6f\x72\164\x20\x69\x66\40\x79\157\165\x20\143\141\156\156\x6f\164\40\x6f\x70\x65\x6e\x20\x74\x68\x65\40\x65\x6d\x61\x69\x6c", "\155\x69\156\151\x6f\x72\141\156\147\x65\55\157\x74\x70\x2d\x76\x65\x72\x69\x66\151\x63\141\164\151\x6f\156"));
        D2:
        goto Cf;
        L5:
        return;
        Cf:
        OQ:
    }
    private function isUltimateMemberV2Installed()
    {
        if (!function_exists("\x69\x73\137\x70\154\165\147\151\x6e\x5f\141\143\x74\151\166\x65")) {
            include_once ABSPATH . "\167\160\x2d\x61\144\x6d\x69\x6e\x2f\151\156\x63\154\x75\144\x65\163\57\x70\154\x75\x67\x69\x6e\56\160\x68\160";
        }
        return is_plugin_active("\x75\154\x74\x69\155\x61\164\x65\x2d\155\145\155\142\145\162\x2f\x75\x6c\x74\x69\x6d\x61\x74\145\x2d\155\145\155\142\x65\x72\56\160\150\160");
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto iK;
        }
        return;
        iK:
        $this->is_form_enabled = $this->sanitize_form_post("\x75\155\137\160\141\163\163\137\x72\x65\x73\x65\x74\x5f\x65\x6e\x61\142\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x75\x6d\137\160\141\x73\163\x5f\x72\145\x73\x65\164\x5f\x65\156\x61\142\x6c\x65\137\x74\x79\160\x65");
        $this->phone_key = $this->sanitize_form_post("\x75\155\x5f\160\141\163\163\137\162\x65\163\x65\x74\x5f\146\x69\x65\154\x64\x5f\153\145\x79");
        $this->is_only_phone_reset = $this->sanitize_form_post("\x75\x6d\137\x70\x61\x73\163\137\162\x65\163\x65\164\x5f\157\x6e\154\x79\x5f\x70\150\x6f\156\x65");
        $this->button_text = $this->sanitize_form_post("\165\155\x5f\x70\162\137\x62\x75\x74\164\x6f\x6e\x5f\x74\x65\170\x74");
        update_option("\x6d\157\137\x75\155\137\x70\x72\x5f\x70\141\163\x73\137\x65\156\x61\x62\154\x65", $this->is_form_enabled);
        update_option("\155\157\x5f\165\x6d\137\x70\x72\x5f\145\156\x61\x62\x6c\x65\144\x5f\164\x79\160\145", $this->otp_type);
        update_option("\155\157\x5f\x75\x6d\137\160\162\x5f\x70\141\x73\163\x5f\142\165\164\x74\x6f\156\x5f\164\x65\170\x74", $this->button_text);
        update_option("\155\x6f\137\165\x6d\x5f\x70\x72\137\160\141\x73\x73\160\150\157\156\145\x5f\153\145\x79", $this->phone_key);
        update_option("\x6d\x6f\x5f\165\155\x5f\160\x72\137\x6f\x6e\154\x79\137\x70\150\x6f\x6e\x65\137\162\145\163\145\x74", $this->is_only_phone_reset);
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto X8;
        }
        array_push($hG, $this->phone_form_id);
        X8:
        return $hG;
    }
    public function getIsOnlyPhoneReset()
    {
        return $this->is_only_phone_reset;
    }
}
iu:
