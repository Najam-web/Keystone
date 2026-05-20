<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\x50\x41\x54\110")) {
    goto PGE;
}
exit;
PGE:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use WP_Error;
use WP_User;
if (class_exists("\124\165\x74\x6f\162\114\115\123\x4c\157\x67\x69\156")) {
    goto SCl;
}
class TutorLMSLogin extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::TUTOR_LMS_LOGIN;
        $this->type_phone_tag = "\x6d\x6f\x5f\164\x75\x74\x6f\162\137\154\x6d\x73\137\x6c\157\147\151\x6e\137\160\x68\x6f\x6e\145\x5f\x65\156\x61\142\x6c\145";
        $this->type_email_tag = "\155\157\137\x74\165\x74\157\x72\137\x6c\155\x73\x5f\x6c\x6f\x67\x69\156\x5f\145\155\x61\151\x6c\x5f\145\x6e\x61\142\x6c\145";
        $this->form_key = "\124\125\124\x4f\x52\137\x4c\x4d\x53\137\x4c\x4f\107\x49\116";
        $this->form_name = mo_("\124\x75\164\157\162\40\114\115\123\x20\x4c\157\x67\x69\x6e\x20\x46\x6f\162\x6d");
        $this->is_form_enabled = get_mo_option("\x74\165\x74\x6f\x72\x5f\154\155\163\x5f\x6c\157\147\x69\156\x5f\145\156\x61\142\x6c\x65");
        $this->form_documents = MoFormDocs::TUTOR_LMS_LOGIN_FORM_LINK;
        $this->generate_otp_action = "\155\157\x5f\x74\165\164\157\x72\x5f\x6c\x6d\x73\x5f\154\157\x67\151\x6e\x5f\163\145\156\144\x5f\157\x74\160";
        $this->validate_otp_action = "\x6d\x6f\137\x74\x75\164\157\162\137\154\155\163\x5f\x76\x61\x6c\151\x64\x61\164\145\137\x6f\x74\160";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\164\x75\x74\157\162\137\x6c\x6d\163\137\154\157\x67\151\x6e\137\x65\x6e\141\x62\154\145\137\164\x79\x70\145");
        $this->phone_key = get_mo_option("\x74\x75\164\157\x72\137\154\x6d\163\x5f\154\x6f\x67\151\156\137\x70\x68\x6f\x6e\145\x5f\x6b\145\171") ? get_mo_option("\x74\165\x74\x6f\162\x5f\x6c\155\x73\137\x6c\x6f\147\x69\156\x5f\160\150\157\156\145\137\153\x65\x79") : "\165\163\x65\162\137\x70\x68\157\156\x65";
        add_action("\x6c\157\x67\x69\156\x5f\145\x6e\161\x75\145\165\145\137\x73\x63\162\151\x70\164\x73", array($this, "\x6d\x69\156\151\157\162\141\156\147\145\137\162\x65\x67\151\163\164\145\x72\x5f\154\x6f\x67\x69\x6e\x5f\163\x63\162\x69\x70\x74"));
        add_action("\167\x70\x5f\x65\156\x71\165\145\165\145\137\163\143\x72\151\x70\164\163", array($this, "\x6d\151\156\151\157\162\x61\x6e\x67\x65\137\x72\x65\x67\x69\x73\164\145\162\x5f\x6c\157\x67\151\x6e\x5f\163\143\x72\x69\160\164"));
        add_action("\x77\x70\137\x61\x6a\x61\170\137\x6e\157\160\162\151\x76\x5f" . $this->generate_otp_action, array($this, "\x6d\x6f\x5f\164\x75\x74\157\162\x5f\154\155\163\137\x6c\157\x67\x69\x6e\137\163\145\x6e\144\137\x6f\164\x70"));
        add_action("\167\160\x5f\141\152\x61\170\137" . $this->generate_otp_action, array($this, "\155\157\137\x74\165\x74\157\x72\137\154\155\x73\137\x6c\x6f\x67\x69\x6e\137\163\145\x6e\x64\137\x6f\164\x70"));
        add_action("\x77\160\137\141\152\141\x78\x5f\156\157\160\162\x69\166\137" . $this->validate_otp_action, array($this, "\155\157\x5f\150\x61\156\144\154\x65\x5f\x74\x75\x74\157\162\137\154\x6d\163\x5f\x6c\157\147\x69\x6e"));
        add_action("\x77\160\x5f\141\152\x61\170\137" . $this->validate_otp_action, array($this, "\x6d\x6f\x5f\150\x61\156\x64\154\x65\137\164\x75\x74\157\162\137\154\155\163\x5f\154\x6f\147\x69\x6e"));
        add_filter("\x74\x75\164\157\x72\x5f\x70\162\157\143\x65\x73\163\x5f\x6c\x6f\147\x69\156\x5f\x65\162\162\x6f\x72\x73", array($this, "\x6d\157\x5f\x63\x68\x65\x63\x6b\137\142\x65\146\157\162\145\137\x6f\x74\x70\x5f\166\x65\x72\x69\x66\x69\x63\141\164\151\157\x6e"), 99, 3);
        add_filter("\164\165\x74\157\x72\x5f\154\157\x67\x69\x6e\x5f\x63\162\145\x64\x65\156\164\151\141\x6c\163", array($this, "\x6d\x6f\137\163\150\157\167\137\154\x6f\x67\151\x6e\137\x65\x72\x72\157\x72\163"), 99, 1);
    }
    public function miniorange_register_login_script()
    {
        wp_register_script("\155\x6f\x74\x75\164\x6f\162\x5f\x6c\x6d\x73\137\154\157\147\151\156", MOV_URL . "\x69\x6e\143\154\x75\x64\145\x73\x2f\152\163\57\x6d\157\x74\165\164\157\162\154\155\163\x6c\x6f\x67\151\156\x2e\x6d\151\156\x2e\x6a\163", array("\x6a\x71\x75\145\162\171"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\x74\165\x74\x6f\x72\x5f\154\155\163\x5f\x6c\x6f\147\151\156", "\x6d\x6f\164\x75\164\x6f\162\x5f\154\155\x73\137\x6c\x6f\147\151\x6e", array("\x66\x69\x65\x6c\144" => strcasecmp($this->otp_type, $this->type_email_tag) === 0 ? "\151\x6e\160\165\x74\x5b\x6e\x61\x6d\x65\75\x20\125\x73\145\162\x6e\141\x6d\x65\x5d" : "\x69\x6e\160\x75\164\133\x6e\141\x6d\145\x3d\x50\141\x73\163\167\157\162\144\x5d", "\163\x69\x74\x65\125\x52\114" => wp_ajax_url(), "\157\164\x70\x74\171\160\145" => $this->ajax_processing_fields(), "\x69\x6d\147\125\122\x4c" => MOV_LOADER_URL, "\156\x6f\x6e\143\145" => wp_create_nonce($this->nonce), "\x67\x61\x63\x74\151\x6f\x6e" => $this->generate_otp_action, "\x76\x61\143\x74\x69\157\x6e" => $this->validate_otp_action));
        wp_enqueue_script("\155\x6f\164\165\x74\x6f\162\x5f\154\x6d\163\137\x6c\x6f\x67\x69\156");
    }
    public function mo_check_before_otp_verification($gA, $mo, $z9)
    {
        if (!$gA->get_error_code()) {
            goto Gkx;
        }
        return $gA;
        Gkx:
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto PUi;
        }
        $gA = new WP_Error("\x45\116\124\105\122\137\x56\105\122\x49\106\131\137\103\x4f\x44\x45", MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
        MoPHPSessions::add_session_var("\x69\163\x5f\157\x74\x70\137\x76\145\x72\x69\x66\151\145\144", "\156\157\x74\x5f\x76\x65\x72\151\x66\x69\145\144");
        return $gA;
        PUi:
        return $gA;
    }
    public function mo_show_login_errors($od)
    {
        if (!MoPHPSessions::get_session_var("\x69\163\x5f\157\164\160\137\x76\145\162\151\x66\x69\145\x64")) {
            goto V1q;
        }
        $od = array("\165\163\145\162\x5f\x6c\157\x67\x69\x6e" => '', "\x75\x73\145\162\137\x70\141\163\x73\x77\157\x72\x64" => '', "\162\145\155\x65\x6d\142\145\162" => '');
        V1q:
        return $od;
    }
    public function mo_tutor_lms_login_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto ES7;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        ES7:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (array_key_exists("\x65\155\x61\151\x6c", $od) && !MoUtility::is_blank($od["\145\155\x61\x69\154"])) {
            goto dUk;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_USERNAME), MoConstants::ERROR_JSON_TYPE));
        goto W_3;
        dUk:
        $user = sanitize_text_field($od["\x65\155\141\151\x6c"]);
        $z9 = sanitize_text_field($od["\165\163\x65\x72\x5f\x70\x61\x73\163"]);
        $oH = $this->getUser($user, $z9);
        $VG = get_user_meta($oH->data->ID, $this->phone_key, true);
        $nL = wp_authenticate($user, $z9);
        if (is_wp_error($nL)) {
            goto jjW;
        }
        MoUtility::initialize_transaction($this->form_session_var);
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto jPY;
        }
        $this->process_email_verification($oH);
        jPY:
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto VhB;
        }
        $this->process_phone_verification($VG);
        VhB:
        goto nWH;
        jjW:
        $K6 = $nL->get_error_message();
        $KC = $nL->get_error_code();
        if ($KC) {
            goto Kgs;
        }
        wp_send_json(MoUtility::create_json("\124\150\x65\x20\x70\141\163\163\x77\x6f\162\x64\40\171\157\x75\40\x65\156\x74\145\162\x65\x64\40\146\157\x72\x20\x74\x68\145\40\x75\x73\145\x72\x6e\141\155\x65\40\x27{$user}\47\x20\151\163\40\151\156\x63\x6f\x72\x72\x65\x63\x74", MoConstants::ERROR_JSON_TYPE));
        goto yTP;
        Kgs:
        wp_send_json(MoUtility::create_json($K6, MoConstants::ERROR_JSON_TYPE));
        yTP:
        nWH:
        W_3:
    }
    private function process_phone_verification($VG)
    {
        if (!$VG) {
            goto Vfk;
        }
        SessionUtils::add_phone_verified($this->form_session_var, $VG);
        $this->send_challenge(null, $VG, null, $VG, VerificationType::PHONE);
        goto gqo;
        Vfk:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_NOT_FOUND), MoConstants::ERROR_JSON_TYPE));
        gqo:
    }
    private function process_email_verification($oH)
    {
        $G6 = $oH->user_email;
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge(null, $G6, null, $G6, VerificationType::EMAIL);
    }
    public function mo_handle_tutor_lms_login()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto j55;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        j55:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto lx1;
        }
        $this->start_otp_verification_process($od);
        goto NfV;
        lx1:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        NfV:
    }
    private function start_otp_verification_process($od)
    {
        $x_ = $this->get_verification_type();
        $this->checkIntegrity($od);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto q2t;
        }
        $this->validate_challenge($x_, null, sanitize_text_field($od["\x6f\x74\x70"]));
        q2t:
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto l_G;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto S6P;
        l_G:
        wp_send_json(MoUtility::create_json("\126\x61\x6c\x69\x64\x61\x74\145\x64\54\x20\114\157\147\147\151\x6e\x67\40\151\156\x2e\56\x2e\56", MoConstants::SUCCESS_JSON_TYPE));
        $this->unset_otp_session_variables();
        S6P:
    }
    private function getUser($mo, $z9)
    {
        $user = is_email($mo) ? get_user_by("\145\155\x61\x69\x6c", $mo) : get_user_by("\154\157\147\x69\x6e", $mo);
        $user = wp_authenticate_username_password(null, $user->data->user_login, $z9);
        return $user ? $user : new WP_Error("\111\x4e\x56\x41\x4c\111\104\137\x55\x53\x45\122\116\101\x4d\x45", mo_("\x20\74\142\x3e\x45\x52\x52\x4f\122\x3a\74\57\142\76\40\x49\156\166\141\x6c\151\144\x20\125\x73\145\162\116\x61\155\x65\56\x20"));
    }
    private function checkIntegrity($od)
    {
        $oH = $this->getUser($od["\145\x6d\x61\x69\154"], $od["\x75\x73\x65\x72\x5f\x70\x61\x73\x73"]);
        $G6 = $oH->user_email;
        $VG = get_user_meta($oH->data->ID, $this->phone_key, true);
        $CY = $this->get_verification_type();
        if ("\x70\x68\157\x6e\145" === $CY) {
            goto de4;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, $G6)) {
            goto eCC;
        }
        goto QzC;
        de4:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $VG)) {
            goto KY7;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        KY7:
        goto QzC;
        eCC:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        QzC:
    }
    private function isPhoneVerificationEnabled()
    {
        $CY = $this->get_verification_type();
        return VerificationType::PHONE === $CY || VerificationType::BOTH === $CY;
    }
    public function handle_failed_verification($rC, $XZ, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function handle_post_verification($eN, $rC, $XZ, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function unset_otp_session_variables()
    {
        MoPHPSessions::unset_session("\x69\163\x5f\x6f\x74\160\x5f\166\x65\x72\151\146\151\x65\144");
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!(self::is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto Pk_;
        }
        array_push($hG, $this->phone_form_id);
        Pk_:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto yL8;
        }
        return;
        yL8:
        $this->is_ajax_form_in_play(true);
        $this->is_form_enabled = $this->sanitize_form_post("\164\x75\x74\157\162\x5f\x6c\155\x73\x5f\154\x6f\147\151\156\x5f\145\156\x61\x62\154\145");
        $this->otp_type = $this->sanitize_form_post("\164\165\x74\157\162\137\154\155\163\137\x6c\157\147\151\156\137\145\156\x61\x62\154\145\137\164\x79\x70\x65");
        $this->phone_key = $this->sanitize_form_post("\164\165\x74\157\162\x5f\154\155\x73\137\154\157\147\x69\156\x5f\160\x68\x6f\156\145\137\x6d\x65\x74\141\137\x6b\145\171");
        update_mo_option("\164\x75\x74\157\x72\137\x6c\x6d\163\137\154\x6f\x67\x69\156\137\x65\156\x61\142\x6c\x65\x5f\x74\x79\x70\x65", $this->otp_type);
        update_mo_option("\x74\x75\164\157\x72\x5f\154\x6d\x73\137\x6c\157\147\151\156\x5f\x65\x6e\x61\142\154\x65", $this->is_form_enabled);
        update_mo_option("\x74\165\164\x6f\x72\137\154\x6d\x73\137\154\x6f\147\x69\156\x5f\x70\150\x6f\x6e\145\137\153\x65\171", $this->phone_key);
    }
}
SCl:
