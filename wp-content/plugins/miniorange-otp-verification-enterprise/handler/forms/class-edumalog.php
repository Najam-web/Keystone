<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\x50\101\124\110")) {
    goto Zx;
}
exit;
Zx:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Helper\MoMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use WP_Error;
use WP_User;
if (class_exists("\105\x64\x75\x6d\141\154\157\x67")) {
    goto S7;
}
class Edumalog extends FormHandler implements IFormHandler
{
    use Instance;
    private $by_pass_admin;
    protected function __construct()
    {
        $this->is_login_or_social_form = true;
        $this->form_session_var = FormSessionVars::EDUMALOG;
        $this->type_phone_tag = "\x6d\157\x5f\x65\x64\165\x6d\141\x6c\x6f\147\x5f\160\x68\x6f\156\145\x5f\x65\156\141\x62\x6c\145";
        $this->type_email_tag = "\155\157\137\x65\144\x75\155\x61\154\x6f\147\x5f\x65\x6d\x61\151\x6c\x5f\x65\x6e\141\x62\x6c\x65";
        $this->form_key = "\x45\104\x55\115\101\x5f\x4c\117\107\111\x4e";
        $this->form_name = mo_("\105\144\165\155\141\x20\x54\150\x65\155\145\x20\x4c\x6f\147\151\x6e\40\x46\x6f\x72\x6d");
        $this->is_form_enabled = get_mo_option("\x65\x64\x75\155\141\x6c\157\x67\x5f\x65\x6e\141\x62\x6c\x65");
        $this->phone_form_id = "\151\156\160\x75\164\x5b\x6e\141\x6d\145\x3d\x70\150\157\156\x65\x5f\x6e\165\155\142\145\x72\135";
        $this->form_documents = MoFormDocs::EDUMA_LOG;
        parent::__construct();
    }
    protected function get_phone_key_option_name()
    {
        return "\x65\144\x75\x6d\x61\x6c\157\x67\137\160\x68\157\x6e\145\137\x66\x69\145\154\144\x5f\153\145\x79";
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x65\x64\165\155\x61\x6c\x6f\x67\137\x65\x6e\x61\142\154\145\137\164\x79\160\x65");
        $this->by_pass_admin = get_mo_option("\x65\x64\165\155\x61\154\x6f\147\137\142\171\160\x61\x73\x73\x5f\x61\144\x6d\x69\156");
        add_action("\x6c\157\x67\x69\156\137\x65\x6e\161\165\145\165\x65\137\x73\143\162\151\160\x74\x73", array($this, "\x6d\x69\x6e\x69\157\162\x61\156\x67\145\x5f\x72\145\147\151\163\164\x65\162\137\x6c\157\147\x69\156\137\163\143\162\151\x70\x74"));
        add_action("\167\x70\x5f\x65\156\161\165\145\165\x65\x5f\163\143\x72\x69\160\x74\163", array($this, "\155\x69\x6e\151\157\x72\x61\156\147\x65\137\x72\x65\x67\151\x73\164\x65\x72\137\154\x6f\147\x69\156\137\163\143\x72\151\x70\x74"));
        add_filter("\x61\x75\164\x68\x65\x6e\164\x69\143\141\164\145", array($this, "\x68\x61\x6e\144\154\x65\137\155\x6f\137\145\x64\165\155\x61\x5f\154\157\x67\151\x6e"), 10, 3);
    }
    public function handle_mo_eduma_login($user, $mo, $z9)
    {
        $aF = MoUtility::mo_sanitize_array($_POST);
        if (array_key_exists("\145\x64\165\x6d\x61\x5f\154\157\x67\x69\156\137\165\x73\145\162", $aF)) {
            goto Eu;
        }
        return;
        Eu:
        if (MoUtility::is_blank($mo)) {
            goto hk;
        }
        $user = $this->getUser($mo, $z9);
        $G9 = get_userdata($user->data->ID);
        $dU = $G9->roles;
        if (!($this->by_pass_admin && in_array("\141\x64\x6d\x69\156\x69\x73\164\x72\x61\164\x6f\x72", $dU, true))) {
            goto LL;
        }
        return;
        LL:
        if (!is_wp_error($user)) {
            goto gU;
        }
        return $user;
        gU:
        $this->startOTPVerificationProcess($user, $mo, $z9);
        hk:
        return $user;
    }
    public function startOTPVerificationProcess($user, $mo, $z9)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::PHONE)) {
            goto xC;
        }
        $this->unset_otp_session_variables();
        return;
        xC:
        if ($this->otp_type === $this->type_phone_tag) {
            goto N2;
        }
        if ($this->otp_type === $this->type_email_tag) {
            goto x5;
        }
        goto BS;
        N2:
        $VG = get_user_meta($user->data->ID, $this->get_phone_key_details(), true);
        if (!empty($VG)) {
            goto De;
        }
        miniorange_site_otp_validation_form(null, null, null, MoMessages::showMessage(MoMessages::PHONE_NOT_FOUND), null, null);
        De:
        $VG = $this->check_phone_length($VG);
        $this->fetchPhoneAndStartVerification($mo, $z9, $VG);
        goto BS;
        x5:
        $XZ = $user->data->user_email;
        $this->startEmailVerification($mo, $XZ);
        BS:
    }
    public function startEmailVerification($mo, $XZ)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $this->send_challenge($mo, $XZ, null, null, VerificationType::EMAIL, null, null, null, $this->form_session_var);
    }
    public function fetchPhoneAndStartVerification($mo, $z9, $VG)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $OU = MoUtility::mo_sanitize_array($_REQUEST);
        $eN = isset($OU["\162\145\144\x69\x72\x65\143\x74\137\164\x6f"]) ? sanitize_text_field($OU["\162\x65\x64\x69\162\x65\143\x74\x5f\164\157"]) : MoUtility::current_page_url();
        $this->send_challenge($mo, null, null, $VG, VerificationType::PHONE, $z9, $eN, false, $this->form_session_var);
    }
    private function check_phone_length($ye)
    {
        $Oa = MoUtility::process_phone_number($ye);
        return strlen($Oa) >= 5 ? $Oa : '';
    }
    public function getUser($mo, $z9 = null)
    {
        $user = is_email($mo) ? get_user_by("\145\x6d\141\151\154", $mo) : get_user_by("\154\x6f\147\151\156", $mo);
        if (!($this->type_phone_tag && MoUtility::validate_phone_number($mo))) {
            goto X5;
        }
        $mo = MoUtility::process_phone_number($mo);
        $user = $this->getUserFromPhoneNumber($mo);
        X5:
        $user = wp_authenticate_username_password(null, $user->data->user_login, $z9);
        return $user ? $user : new WP_Error("\x49\x4e\126\x41\x4c\111\104\x5f\125\x53\x45\122\x4e\101\115\105", mo_("\x20\74\142\76\x45\x52\x52\x4f\122\x3a\74\57\142\76\40\111\x6e\166\141\154\x69\144\40\x55\x73\145\x72\116\x61\x6d\x65\56\x20"));
    }
    public function getUserFromPhoneNumber($mo)
    {
        global $wpdb;
        $dB = $wpdb->get_row($wpdb->prepare("\x53\105\x4c\105\x43\124\x20\x60\x75\163\145\x72\x5f\151\144\x60\40\106\x52\117\115\x20\140{$wpdb->prefix}\165\163\145\x72\x6d\145\164\x61\140" . "\127\110\105\122\x45\x20\x60\155\x65\x74\141\137\153\x65\171\140\40\x3d\40\45\163\x20\101\x4e\104\x20\140\155\x65\164\141\x5f\166\x61\154\x75\x65\x60\40\x3d\x20\45\163", array($this->get_phone_key_details(), $mo)));
        return !MoUtility::is_blank($dB) ? get_userdata($dB->user_id) : false;
    }
    public function miniorange_register_login_script()
    {
        wp_register_script("\145\144\165\165\155\x61\154\x6f\147", MOV_URL . "\151\156\x63\x6c\165\x64\145\x73\x2f\x6a\163\x2f\145\x64\165\x6d\x61\154\157\x67\56\155\x69\156\56\x6a\163", array("\x6a\x71\165\x65\162\x79"), MOV_VERSION, true);
        wp_localize_script("\145\144\x75\165\x6d\x61\x6c\x6f\x67", "\145\x64\165\165\x6d\x61\154\x6f\x67", array("\x6f\x74\x70\x5f\x74\171\x70\x65" => $this->get_verification_type(), "\x73\151\164\x65\x55\122\x4c" => wp_ajax_url()));
        wp_enqueue_script("\145\x64\165\x75\155\x61\154\157\x67");
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto kh;
        }
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), "\x70\x68\157\156\145", false);
        kh:
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        if (!(!isset($_POST["\x6d\157\160\x6f\x70\x75\160\x5f\167\160\x6e\x6f\156\x63\145"]) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST["\x6d\157\x70\157\160\165\160\x5f\x77\160\x6e\157\156\x63\145"])), "\155\x6f\x5f\160\157\160\x75\x70\x5f\x6f\160\164\151\157\156\163"))) {
            goto Mo;
        }
        return;
        Mo:
        $od = MoUtility::mo_sanitize_array($_POST);
        $mo = MoUtility::is_blank($rC) ? MoUtility::sanitize_check("\x6c\157\x67", $od) : $rC;
        $mo = MoUtility::is_blank($mo) ? MoUtility::sanitize_check("\x75\163\x65\162\x6e\x61\155\145", $od) : $mo;
        $this->login_wp_user($mo, $Q3);
    }
    public function login_wp_user($sy, $Q3 = null)
    {
        $user = is_email($sy) ? get_user_by("\x65\x6d\141\x69\x6c", $sy) : (MoUtility::validate_phone_number($sy) ? $this->getUserFromPhoneNumber(MoUtility::process_phone_number($sy)) : get_user_by("\x6c\x6f\147\x69\156", $sy));
        wp_set_auth_cookie($user->data->ID);
        $this->unset_otp_session_variables();
        do_action("\x77\160\x5f\x6c\x6f\x67\x69\x6e", $user->user_login, $user);
        $Uo = MoUtility::is_blank($Q3) ? site_url() : $Q3;
        wp_safe_redirect($Uo);
        exit;
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->form_session_var, $this->tx_session_id));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto gu;
        }
        array_push($hG, $this->phone_form_id);
        gu:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\141\156\x61\147\x65\x5f\x6f\160\164\151\x6f\156\x73") || !check_admin_referer($this->admin_nonce))) {
            goto T1;
        }
        return;
        T1:
        $this->otp_type = $this->sanitize_form_post("\145\x64\x75\155\x61\x6c\157\x67\137\x65\x6e\x61\x62\154\145\x5f\164\171\x70\145");
        $this->is_form_enabled = $this->sanitize_form_post("\145\144\165\x6d\141\154\157\x67\x5f\145\156\x61\142\x6c\145");
        $this->phone_key = $this->sanitize_form_post("\x65\144\x75\x6d\x61\154\157\x67\137\x70\150\157\x6e\145\137\x66\x69\x65\154\x64\x5f\x6b\x65\x79");
        $this->by_pass_admin = $this->sanitize_form_post("\x65\x64\165\155\141\154\x6f\x67\137\x62\x79\160\141\x73\x73\x5f\141\x64\x6d\151\156");
        update_mo_option("\145\144\165\155\x61\x6c\x6f\x67\137\145\156\x61\x62\154\145", $this->is_form_enabled);
        update_mo_option("\x65\144\x75\155\x61\x6c\157\147\x5f\x65\x6e\x61\x62\x6c\x65\x5f\x74\171\160\145", $this->otp_type);
        update_mo_option("\145\x64\x75\x6d\141\x6c\x6f\x67\x5f\x70\150\x6f\x6e\x65\x5f\x66\x69\x65\154\144\137\153\145\x79", $this->phone_key);
        update_mo_option("\x65\144\165\155\141\154\157\147\x5f\142\x79\x70\141\x73\163\137\141\x64\x6d\151\156", $this->by_pass_admin);
    }
    public function byPassCheckForAdmins()
    {
        return $this->by_pass_admin;
    }
    public function get_email_phone_data()
    {
        return array("\145\155\141\151\154" => '', "\160\x68\157\x6e\x65" => '');
    }
}
S7:
