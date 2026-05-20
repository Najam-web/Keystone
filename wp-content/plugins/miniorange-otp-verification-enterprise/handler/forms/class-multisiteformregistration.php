<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\120\101\124\x48")) {
    goto Va;
}
exit;
Va:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use OTP\Helper\MoMessages;
use ReflectionException;
if (class_exists("\x4d\x75\154\164\151\x53\151\x74\145\x46\x6f\162\x6d\x52\145\x67\151\163\x74\x72\141\164\151\x6f\156")) {
    goto Ps;
}
class MultiSiteFormRegistration extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::MULTISITE;
        $this->phone_form_id = "\x23\155\165\154\164\x69\x73\x69\x74\x65\137\165\163\145\162\x5f\x70\x68\x6f\156\145";
        $this->type_phone_tag = "\x6d\x6f\137\x6d\165\x6c\x74\x69\163\151\x74\145\x5f\x63\x6f\x6e\x74\x61\x63\164\137\160\x68\157\156\x65\137\145\x6e\141\142\x6c\x65";
        $this->type_email_tag = "\x6d\157\x5f\155\165\154\x74\151\x73\x69\x74\x65\137\143\x6f\156\164\141\x63\x74\137\x65\155\x61\151\x6c\137\145\x6e\141\x62\154\x65";
        $this->form_key = "\127\x50\x5f\123\111\x47\116\x55\x50\x5f\x46\x4f\122\115";
        $this->form_name = mo_("\127\157\x72\144\x50\162\x65\x73\163\40\x4d\165\x6c\164\x69\x73\151\x74\145\40\x53\x69\x67\156\x55\160\x20\x46\157\162\x6d");
        $this->is_form_enabled = get_mo_option("\155\x75\154\x74\x69\x73\151\x74\x65\x5f\x65\x6e\141\x62\x6c\145");
        $this->phone_key = "\x74\x65\154\x65\160\150\157\156\145";
        $this->form_documents = MoFormDocs::MULTISITE_REG_FORM;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\155\x75\154\x74\x69\163\x69\164\145\x5f\x6f\164\160\137\x74\171\x70\x65");
        add_action("\167\160\x5f\145\156\161\x75\x65\x75\145\137\163\143\162\x69\160\x74\163", array($this, "\x61\144\x64\137\155\x75\154\164\x69\x73\x69\164\x65\137\x73\143\162\x69\160\164\x73"));
        add_action("\165\x73\x65\x72\137\x72\x65\147\151\x73\x74\x65\162", array($this, "\163\141\166\x65\x50\x68\x6f\156\x65\116\x75\155\142\145\162"), 10, 1);
        $this->routeData();
    }
    public function routeData()
    {
        $i4 = wp_create_nonce("\155\x75\x6c\164\x69\163\151\x74\145\137\156\157\x6e\143\x65");
        if (!(!wp_verify_nonce($i4, "\x6d\x75\x6c\x74\151\163\x69\164\145\x5f\156\x6f\x6e\x63\x65") === 1)) {
            goto mX;
        }
        return;
        mX:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (array_key_exists("\x6f\x70\164\x69\x6f\x6e", $od)) {
            goto Z2;
        }
        return;
        Z2:
        switch (trim(sanitize_text_field(wp_unslash($od["\157\160\x74\x69\x6f\x6e"])))) {
            case "\x6d\x75\154\x74\x69\x73\151\164\145\137\162\x65\x67\151\x73\x74\x65\162":
                $this->sanitizeAndRouteData($od);
                goto wl;
            case "\x6d\x69\156\151\x6f\162\x61\156\147\x65\x2d\166\x61\154\x69\144\141\164\x65\x2d\x6f\164\x70\x2d\146\x6f\162\155":
                $this->startValidation();
                goto wl;
        }
        C3:
        wl:
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
        $this->unset_otp_session_variables();
    }
    public function savePhoneNumber($aG)
    {
        $VG = MoPHPSessions::get_session_var("\x70\x68\x6f\156\145\137\156\165\x6d\142\x65\x72\x5f\x6d\x6f");
        if (!$VG) {
            goto OL;
        }
        update_user_meta($aG, $this->phone_key, $VG);
        OL:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Ue;
        }
        return;
        Ue:
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
    }
    public function get_email_phone_data()
    {
        $XZ = isset($_POST["\x75\163\145\162\x5f\x65\155\x61\151\154"]) ? sanitize_text_field(wp_unslash($_POST["\165\163\x65\162\x5f\145\x6d\x61\x69\154"])) : '';
        $ye = isset($_POST["\x6d\x75\154\164\151\x73\151\x74\145\x5f\x75\163\x65\162\x5f\x70\x68\x6f\156\145\137\x6d\x69\156\x69\157\162\141\156\147\x65"]) ? sanitize_text_field(wp_unslash($_POST["\155\165\x6c\x74\151\163\151\164\x65\137\x75\x73\x65\x72\137\160\x68\x6f\x6e\x65\x5f\x6d\151\x6e\x69\157\x72\141\156\x67\x65"])) : '';
        return array("\145\x6d\141\x69\154" => $XZ, "\160\150\x6f\156\145" => $ye);
    }
    private function sanitizeAndRouteData($B2)
    {
        $ia = wpmu_validate_user_signup(isset($B2["\165\x73\145\162\137\x6e\x61\x6d\x65"]) ? wp_unslash($B2["\x75\x73\x65\x72\137\x6e\141\155\x65"]) : '', isset($B2["\165\163\x65\x72\x5f\145\155\141\x69\154"]) ? wp_unslash($B2["\165\x73\x65\x72\x5f\x65\x6d\141\151\154"]) : '');
        $errors = $ia["\x65\162\x72\x6f\x72\x73"];
        if (!$errors->get_error_code()) {
            goto z2;
        }
        return false;
        z2:
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto JO;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto Ya;
        }
        goto TP;
        JO:
        $this->processPhone($B2);
        goto TP;
        Ya:
        $this->processEmail($B2);
        TP:
        return false;
    }
    private function startValidation()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Z4;
        }
        return;
        Z4:
        $x_ = $this->get_verification_type();
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto wn;
        }
        return;
        wn:
        $this->validate_challenge($x_);
    }
    public function add_multisite_scripts()
    {
        wp_register_script("\x6d\x75\154\164\x69\163\151\x74\x65\163\x63\162\x69\x70\x74", MOV_URL . "\151\x6e\143\154\165\x64\145\163\x2f\x6a\163\57\x6d\165\154\x74\151\163\x69\164\x65\x2e\155\151\156\56\x6a\x73", array("\152\161\165\145\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\x75\154\164\151\x73\x69\x74\145\x73\x63\x72\x69\160\x74", "\155\165\x6c\x74\x69\163\x69\164\x65\x73\143\x72\x69\x70\x74", array("\x70\x68\157\x6e\145\x45\x6e\x61\x62\154\x65\144" => "\160\150\157\156\x65" === $this->get_verification_type() ? true : false));
        wp_enqueue_script("\155\165\154\x74\x69\x73\x69\164\145\x73\143\x72\151\x70\x74");
    }
    private function processPhone($B2)
    {
        if (isset($B2["\155\x75\154\x74\x69\163\x69\x74\x65\137\165\163\x65\x72\x5f\x70\150\157\x6e\145\x5f\x6d\151\156\151\x6f\162\141\x6e\147\x65"])) {
            goto Wm;
        }
        return;
        Wm:
        $this->send_challenge('', '', null, trim($B2["\155\x75\x6c\164\x69\163\x69\x74\x65\x5f\165\x73\x65\x72\137\x70\x68\x6f\x6e\x65\x5f\155\151\x6e\x69\157\162\141\156\x67\145"]), VerificationType::PHONE, null, null, null, $this->form_session_var);
    }
    private function processEmail($B2)
    {
        if (isset($B2["\165\163\145\162\137\145\x6d\x61\151\154"])) {
            goto a3;
        }
        return;
        a3:
        $this->send_challenge('', $B2["\x75\163\x65\x72\x5f\145\x6d\x61\151\x6c"], null, null, VerificationType::EMAIL, null, null, null, $this->form_session_var);
    }
    public function get_phone_number_selector($hG)
    {
        if (!self::is_form_enabled()) {
            goto XR;
        }
        array_push($hG, $this->phone_form_id);
        XR:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto PU;
        }
        return;
        PU:
        $this->is_form_enabled = $this->sanitize_form_post("\x6d\x75\154\164\x69\163\x69\x74\x65\x5f\x65\x6e\x61\142\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\155\x75\154\164\x69\163\x69\x74\145\x5f\143\157\x6e\x74\x61\143\x74\137\x74\x79\x70\x65");
        update_mo_option("\155\x75\x6c\164\x69\163\x69\164\145\137\145\x6e\141\142\x6c\x65", $this->is_form_enabled);
        update_mo_option("\155\165\x6c\164\151\x73\151\x74\145\x5f\x6f\x74\160\137\x74\171\160\x65", $this->otp_type);
    }
}
Ps:
