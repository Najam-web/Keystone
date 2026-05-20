<?php


namespace OTP\Addons\passwordresetwc\Handler;

use OTP\Addons\passwordresetwc\Helper\WCPasswordResetMessages;
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use WC;
use wc\core\Form;
use wc\core\Options;
use wc\core\Password;
use wc\core\User;
use WP_User;
use WP_Error;
class WCPasswordResetHandler extends FormHandler implements IFormHandler
{
    use Instance;
    private $field_key;
    private $is_only_phone_reset;
    private $is_error_exists;
    protected function __construct()
    {
        $this->is_ajax_form = true;
        $this->is_add_on_form = true;
        $this->form_option = "\x77\x63\x5f\160\x61\x73\x73\167\x6f\162\144\x5f\x72\x65\163\x65\164\x5f\150\141\156\144\x6c\145\162";
        $this->form_session_var = FormSessionVars::WC_DEFAULT_PASS;
        $this->type_phone_tag = "\155\x6f\x5f\167\143\x5f\160\x68\x6f\x6e\x65\137\x65\156\x61\x62\154\145";
        $this->type_email_tag = "\155\157\x5f\x77\x63\x5f\x65\155\141\x69\x6c\137\145\x6e\x61\142\x6c\145";
        $this->phone_form_id = '';
        $this->field_key = "\165\163\x65\x72\137\154\x6f\x67\151\156";
        $this->form_key = "\x57\117\117\103\x4f\x4d\115\x45\x52\x43\x45\x5f\120\101\x53\x53\137\x52\x45\123\105\x54";
        $this->form_name = mo_("\127\157\157\x43\x6f\155\155\145\162\x63\x65\x20\x50\x61\x73\163\167\x6f\162\x64\x20\x52\145\x73\145\x74\40\x75\x73\x69\156\147\x20\117\x54\x50");
        $this->is_form_enabled = get_wcpr_option("\x70\141\163\x73\137\145\156\x61\142\x6c\x65") ? true : false;
        $this->generate_otp_action = "\155\157\x5f\167\143\x70\162\x5f\x73\145\x6e\x64\x5f\x6f\x74\x70";
        $this->validate_otp_action = "\155\157\137\x77\143\160\162\137\x76\141\x6c\151\144\141\x74\145\x5f\x6f\164\160";
        $this->button_text = get_wcpr_option("\x70\141\x73\x73\137\142\x75\x74\x74\x6f\x6e\137\x74\145\170\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\122\x65\163\145\x74\x20\x50\x61\163\x73\167\157\x72\144");
        $this->phone_key = get_wcpr_option("\160\141\163\163\x70\150\x6f\156\x65\137\153\145\x79");
        $this->phone_key = $this->phone_key ? $this->phone_key : "\x62\x69\154\x6c\151\156\x67\137\160\x68\x6f\x6e\x65";
        $this->is_only_phone_reset = get_wcpr_option("\157\x6e\x6c\171\137\x70\x68\x6f\x6e\x65\137\x72\x65\163\145\164");
        parent::__construct();
    }
    public function handle_form()
    {
        $this->is_error_exists = false;
        $this->otp_type = get_wcpr_option("\145\156\x61\142\x6c\145\144\137\x74\x79\160\x65");
        if (!$this->is_only_phone_reset) {
            goto gx;
        }
        $this->phone_form_id = "\56\167\157\x6f\x63\157\155\x6d\145\162\x63\145\55\x52\x65\163\145\164\x50\x61\163\x73\x77\157\162\x64\x20\x69\x6e\160\165\x74\43\x75\163\x65\x72\137\x6c\157\147\x69\156";
        gx:
        add_action("\x77\x70\137\x61\152\x61\x78\x5f\156\157\x70\162\151\x76\137" . $this->generate_otp_action, array($this, "\163\145\x6e\x64\137\141\x6a\x61\170\x5f\157\164\160\137\x72\x65\x71\165\145\163\164"));
        add_action("\x77\160\x5f\x61\152\x61\170\137" . $this->generate_otp_action, array($this, "\x73\x65\x6e\144\x5f\141\x6a\141\x78\x5f\x6f\x74\x70\137\x72\x65\x71\x75\145\163\x74"));
        add_action("\x77\x70\137\x61\x6a\141\x78\137\x6e\157\160\162\151\x76\137" . $this->validate_otp_action, array($this, "\x6d\157\137\x76\145\x72\151\x66\171\137\x61\152\141\x78\x5f\x6f\164\160\x5f\162\x65\161\x75\145\x73\164"));
        add_action("\167\x70\x5f\141\152\x61\170\x5f" . $this->validate_otp_action, array($this, "\x6d\157\137\166\145\x72\151\146\x79\137\x61\x6a\x61\x78\x5f\x6f\164\x70\x5f\x72\145\x71\165\x65\163\x74"));
        add_action("\x77\160\x5f\145\156\161\x75\145\x75\145\137\x73\143\x72\x69\160\x74\x73", array($this, "\x6d\x69\156\151\x6f\162\x61\156\x67\145\137\162\x65\147\151\163\164\145\x72\137\167\143\x5f\x73\x63\x72\151\x70\164"));
        add_action("\x6c\157\163\164\x70\x61\163\x73\167\157\162\x64\137\160\157\163\164", array($this, "\143\x68\x65\x63\153\x55\x73\145\x72"), 1, 1);
        add_filter("\x61\154\154\x6f\167\x5f\x70\x61\163\163\x77\x6f\x72\x64\137\x72\145\163\x65\164", array($this, "\x63\x68\145\143\153\151\x66\x65\162\162\x6f\x72\x73"), 1, 2);
    }
    public function checkiferrors($X4, $P2)
    {
        if (!$this->is_error_exists) {
            goto SA;
        }
        return new WP_Error();
        SA:
        return $X4;
    }
    public function checkUser($errors)
    {
        $user = MoUtility::sanitize_check($this->field_key, $_POST);
        if (!isset($errors->errors)) {
            goto aT;
        }
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && MoUtility::validate_phone_number($user))) {
            goto h3;
        }
        $aG = $this->getUser($user);
        if (!$aG) {
            goto c_;
        }
        unset($errors->errors);
        goto hl;
        c_:
        wc_add_notice(__("\127\x65\40\141\162\145\x20\x6e\x6f\x74\40\141\142\x6c\x65\40\164\157\40\146\x69\156\144\x20\141\156\40\x61\143\x63\157\x75\x6e\164\x20\162\x65\x67\151\x73\164\x65\162\145\144\40\x77\x69\164\150\40\x74\x68\141\164\40\x61\x64\144\x72\x65\163\x73\40\157\162\xd\xa\x20\40\40\40\x20\40\x20\40\40\40\x20\40\x20\40\40\x20\165\163\x65\162\x6e\141\155\145\40\157\162\x20\x70\x68\x6f\x6e\145\x20\x6e\x75\155\142\145\x72\x2e", "\x6d\151\x6e\151\157\x72\141\156\x67\x65\x2d\157\164\x70\x2d\166\x65\x72\x69\x66\151\143\x61\x74\151\x6f\156"), "\145\162\162\157\x72");
        return false;
        hl:
        h3:
        aT:
        if (!empty($errors->errors)) {
            goto V9;
        }
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->get_user_and_reset_password($od);
        V9:
    }
    public function send_ajax_otp_request()
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto ls;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        ls:
        $od = MoUtility::mo_sanitize_array($_POST);
        $mo = MoUtility::sanitize_check("\x75\163\145\162\156\141\x6d\x65", $od);
        SessionUtils::add_user_in_session($this->form_session_var, $mo);
        $user = $this->getUser($mo);
        if (!$user) {
            goto Gv;
        }
        $ye = get_user_meta($user->ID, $this->phone_key, true);
        $ye = MoUtility::process_phone_number($ye);
        $this->startOtpTransaction(null, $user->user_email, null, $ye, null, null);
        goto og;
        Gv:
        if ($this->is_only_phone_reset) {
            goto si;
        }
        wp_send_json(MoUtility::create_json(WCPasswordResetMessages::showMessage(WCPasswordResetMessages::WCUSERNAME_NOT_EXIST), MoConstants::ERROR_JSON_TYPE));
        goto Ar;
        si:
        wp_send_json(MoUtility::create_json(WCPasswordResetMessages::showMessage(WCPasswordResetMessages::WCRESET_LABEL_OP), MoConstants::ERROR_JSON_TYPE));
        Ar:
        og:
    }
    public function mo_verify_ajax_otp_request()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto N3;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        N3:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto uQ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        uQ:
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $x_ = $this->get_verification_type();
        $this->checkIntegrity($od);
        $this->validate_challenge($x_, null, $od["\x6f\x74\160\x5f\164\157\x6b\x65\x6e"]);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto Lo;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto ch;
        Lo:
        wp_send_json(MoUtility::create_json(array("\x6d\145\163\x73\x61\x67\145" => mo_("\123\165\143\143\x65\x73\163\41\40\x52\x65\x64\x69\162\145\143\x74\x69\156\147\x20\164\x6f\40\x70\141\163\x73\x77\x6f\x72\x64\40\162\x65\163\145\x74\x20\160\x61\147\145\x2e\x2e\x2e"), "\x72\145\144\x69\x72\x65\x63\x74\x5f\x75\x72\x6c" => $Al), MoConstants::SUCCESS_JSON_TYPE));
        ch:
    }
    private function get_user_and_reset_password($od)
    {
        $mo = $od["\x75\163\x65\x72\x5f\x6c\157\x67\151\156"];
        $user = $this->getUser($mo);
        $aG = $user->ID;
        $j1 = get_password_reset_key($user);
        if (empty($j1->errors)) {
            goto Jp;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_USERNAME), MoConstants::ERROR_JSON_TYPE));
        Jp:
        $UD = $_SERVER["\x48\124\x54\x50\x5f\x4f\122\x49\x47\x49\116"] . $_SERVER["\122\105\x51\125\x45\123\x54\x5f\x55\x52\111"] . "\x3f\x6b\145\x79\75" . $j1 . "\46\x69\x64\75" . $aG;
        wp_safe_redirect($UD);
        exit;
    }
    private function checkIntegrity($od)
    {
        $Qz = SessionUtils::get_user_submitted($this->form_session_var);
        if (!($Qz !== $od["\x75\x73\145\x72\156\x61\155\145"])) {
            goto af;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::USERNAME_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        af:
    }
    public function getUserId($user)
    {
        $user = $this->getUser($user);
        return $user ? $user->ID : false;
    }
    public function getUser($mo)
    {
        if (!$this->is_only_phone_reset) {
            goto wZ;
        }
        if (!MoUtility::validate_phone_number($mo)) {
            goto Tm;
        }
        return $this->get_user_from_phone_number($mo);
        Tm:
        return false;
        wZ:
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && MoUtility::validate_phone_number($mo)) {
            goto GI;
        }
        if (is_email($mo)) {
            goto Eo;
        }
        $user = get_user_by("\154\x6f\x67\151\156", $mo);
        goto JK;
        GI:
        $user = $this->get_user_from_phone_number($mo);
        goto JK;
        Eo:
        $user = get_user_by("\x65\155\x61\x69\154", $mo);
        JK:
        return $user;
    }
    public function get_user_from_phone_number($mo)
    {
        global $wpdb;
        $dB = $wpdb->get_row("\x53\x45\x4c\105\103\x54\40\140\x75\163\145\162\137\151\x64\140\40\x46\x52\x4f\115\x20\140{$wpdb->prefix}\x75\163\145\x72\155\145\164\x61\140\40\x57\110\x45\x52\105\x20\140\x6d\x65\x74\141\137\153\x65\x79\140\40\75\40\47{$this->phone_key}\x27\x20\101\116\x44\40\x60\x6d\145\x74\x61\137\x76\141\x6c\x75\x65\140\x20\75\40\x20\47{$mo}\47");
        if (MoUtility::is_blank($dB)) {
            goto EK;
        }
        $mo = MoUtility::process_phone_number($mo);
        $dB = $wpdb->get_row("\x53\x45\114\105\103\124\40\x60\x75\x73\x65\x72\137\151\144\x60\x20\x46\x52\x4f\115\40\140{$wpdb->prefix}\165\x73\145\162\155\x65\164\x61\x60\x20\x57\x48\x45\x52\x45\x20\140\x6d\145\x74\141\137\153\x65\x79\140\x20\x3d\40\x27{$this->phone_key}\47\40\x41\x4e\104\40\x60\155\x65\164\x61\137\166\141\x6c\x75\x65\140\40\75\40\40\47{$mo}\x27");
        EK:
        return !MoUtility::is_blank($dB) ? get_userdata($dB->user_id) : false;
    }
    private function startOtpTransaction($mo, $XZ, $errors, $VG, $z9, $Q3)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto LP;
        }
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::EMAIL, $z9, $Q3);
        goto VX;
        LP:
        MoUtility::check_if_phone_exist($VG);
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::PHONE, $z9, $Q3);
        VX:
    }
    public function miniorange_register_wc_script()
    {
        wp_register_script("\155\157\167\x63\160\x72", WCPR_URL . "\x69\x6e\x63\154\165\x64\145\163\x2f\152\x73\57\155\157\x77\143\160\x72\x2e\x6d\151\156\56\152\163", array("\152\161\x75\145\x72\171"), MOV_VERSION, false);
        wp_localize_script("\155\x6f\x77\143\160\162", "\155\157\x77\143\160\162\166\x61\162", array("\163\151\x74\x65\125\x52\114" => wp_ajax_url(), "\x6e\157\x6e\x63\x65" => wp_create_nonce($this->nonce), "\142\165\x74\164\157\x6e\x74\x65\x78\164" => mo_($this->button_text), "\x69\x6d\x67\x55\x52\x4c" => MOV_LOADER_URL, "\x61\x63\164\x69\x6f\156" => array("\x73\145\156\144" => $this->generate_otp_action), "\x76\x61\143\x74\151\157\x6e" => $this->validate_otp_action, "\146\x69\x65\154\x64\x4b\x65\171" => $this->field_key, "\162\x65\x73\x65\x74\114\x61\142\145\x6c\124\x65\170\164" => $this->otp_type === $this->type_phone_tag ? $this->is_only_phone_reset ? WCPasswordResetMessages::showMessage(WCPasswordResetMessages::WCRESET_LABEL_OP) : WCPasswordResetMessages::showMessage(WCPasswordResetMessages::WCRESET_LABEL) : WCPasswordResetMessages::showMessage(WCPasswordResetMessages::WCRESET_LABEL_EMAIL_ONLY), "\x70\150\124\x65\x78\x74" => $this->is_only_phone_reset ? mo_("\x45\156\164\x65\x72\40\x59\x6f\x75\162\40\120\150\157\x6e\145\40\x4e\165\155\x62\145\162") : mo_("\105\156\164\145\x72\40\x59\x6f\165\x72\40\x45\x6d\x61\151\154\54\40\125\x73\x65\x72\156\141\155\145\40\x6f\162\40\120\150\x6f\156\x65\40\116\165\155\142\145\162")));
        wp_enqueue_script("\155\157\x77\x63\x70\162");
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
            goto TZ;
        }
        return;
        TZ:
        $this->is_form_enabled = $this->sanitize_form_post("\x77\x63\137\160\x72\x5f\x65\156\x61\x62\154\145");
        $this->button_text = $this->sanitize_form_post("\x77\143\137\x70\x72\x5f\x62\165\x74\x74\157\156\137\x74\145\x78\x74");
        $this->button_text = $this->button_text ? $this->button_text : "\122\145\x73\145\164\40\120\141\x73\163\x77\x6f\162\144";
        $this->otp_type = $this->sanitize_form_post("\x77\x63\137\160\x72\137\x65\x6e\141\x62\154\x65\137\164\x79\x70\x65");
        $this->phone_key = $this->sanitize_form_post("\x77\143\x5f\x70\162\137\x70\150\x6f\156\x65\137\x66\151\x65\x6c\x64\137\153\145\171");
        $this->is_only_phone_reset = $this->sanitize_form_post("\167\x63\x5f\160\162\x5f\x6f\156\x6c\x79\x5f\x70\150\x6f\156\x65");
        update_wcpr_option("\157\x6e\154\x79\x5f\x70\x68\x6f\x6e\x65\x5f\162\145\x73\145\164", $this->is_only_phone_reset);
        update_wcpr_option("\160\141\x73\163\x5f\x65\x6e\141\x62\x6c\145", $this->is_form_enabled);
        update_wcpr_option("\160\x61\x73\x73\x5f\142\165\x74\x74\x6f\x6e\137\164\x65\x78\164", $this->button_text);
        update_wcpr_option("\x65\x6e\x61\x62\154\x65\x64\x5f\164\x79\160\x65", $this->otp_type);
        update_wcpr_option("\160\141\x73\x73\160\x68\157\156\x65\137\x6b\x65\171", $this->phone_key);
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto vW;
        }
        array_push($hG, $this->phone_form_id);
        vW:
        return $hG;
    }
    public function getIsOnlyPhoneReset()
    {
        return $this->is_only_phone_reset;
    }
}
