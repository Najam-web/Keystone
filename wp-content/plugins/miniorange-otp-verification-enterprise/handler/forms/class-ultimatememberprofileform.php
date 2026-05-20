<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\x53\x50\x41\124\x48")) {
    goto j20;
}
exit;
j20:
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
use UM\Core\Form;
if (class_exists("\125\x6c\x74\x69\x6d\x61\164\x65\115\145\x6d\142\x65\162\x50\x72\x6f\146\x69\154\145\106\x6f\x72\155")) {
    goto SzT;
}
class UltimateMemberProfileForm extends FormHandler implements IFormHandler
{
    use Instance;
    private $verify_field_key;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::UM_PROFILE_UPDATE;
        $this->type_phone_tag = "\155\157\x5f\165\155\x5f\x70\162\x6f\x66\151\x6c\x65\x5f\x70\x68\157\x6e\x65\x5f\x65\156\x61\x62\x6c\x65";
        $this->type_email_tag = "\x6d\x6f\137\165\x6d\x5f\x70\162\157\x66\151\x6c\145\x5f\x65\155\x61\151\x6c\x5f\145\156\141\x62\154\145";
        $this->type_both_tag = "\x6d\x6f\137\x75\155\137\160\162\157\x66\151\x6c\x65\137\x62\x6f\x74\150\x5f\x65\x6e\x61\142\x6c\145";
        $this->form_key = "\125\114\x54\111\x4d\x41\x54\105\137\x50\x52\117\106\x49\x4c\x45\x5f\106\117\122\x4d";
        $this->verify_field_key = "\x76\145\x72\151\146\x79\x5f\146\151\x65\154\x64";
        $this->form_name = mo_("\125\154\x74\151\x6d\141\x74\145\x20\115\145\155\142\145\x72\x20\120\162\x6f\x66\151\x6c\x65\57\x41\143\143\x6f\165\x6e\164\x20\x46\x6f\162\x6d");
        $this->is_form_enabled = get_mo_option("\x75\x6d\137\x70\162\157\x66\151\x6c\x65\x5f\x65\156\x61\142\154\145");
        $this->restrict_duplicates = get_mo_option("\x75\x6d\137\160\162\x6f\146\151\x6c\x65\x5f\162\145\x73\x74\162\151\x63\x74\x5f\144\x75\160\x6c\x69\x63\141\x74\x65\x73");
        $this->button_text = get_mo_option("\165\155\137\x70\162\x6f\146\151\x6c\145\137\x62\165\x74\x74\x6f\156\137\x74\x65\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\x6c\151\143\153\x20\x48\x65\x72\x65\40\x74\157\40\x73\x65\156\x64\40\x4f\124\x50");
        $this->email_key = "\x75\x73\145\162\x5f\x65\x6d\x61\x69\154";
        $this->phone_key = get_mo_option("\165\155\x5f\160\162\157\146\x69\154\145\137\x70\x68\157\156\x65\137\x6b\145\x79");
        $this->phone_key = $this->phone_key ? $this->phone_key : "\x6d\157\142\151\x6c\145\137\156\165\155\x62\x65\x72";
        $this->phone_form_id = "\x69\156\160\x75\x74\133\156\141\155\x65\x5e\75\x27{$this->phone_key}\47\x5d";
        $this->form_documents = MoFormDocs::UM_PROFILE;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x75\155\137\x70\162\157\x66\151\154\x65\137\x65\x6e\x61\x62\x6c\145\137\x74\x79\x70\x65");
        add_action("\167\x70\x5f\145\x6e\x71\165\x65\x75\x65\x5f\163\x63\x72\x69\160\164\163", array($this, "\155\x69\x6e\151\x6f\x72\141\156\147\145\137\x72\145\147\x69\163\164\x65\162\x5f\x75\155\x5f\163\x63\162\151\160\164"));
        add_action("\165\x6d\x5f\x73\165\x62\x6d\151\x74\137\x61\143\x63\157\165\156\x74\137\145\162\162\x6f\x72\x73\137\150\157\157\153", array($this, "\155\151\156\x69\157\162\x61\x6e\x67\x65\137\x75\x6d\x5f\166\x61\x6c\151\x64\141\x74\151\x6f\156"), 99, 1);
        add_action("\165\x6d\137\x61\x64\x64\x5f\x65\162\x72\157\x72\x5f\x6f\156\137\x66\157\162\155\x5f\163\165\142\155\151\164\x5f\166\141\154\x69\x64\141\164\151\x6f\156", array($this, "\155\x69\156\151\157\162\x61\156\147\x65\137\x75\155\137\x70\162\157\x66\x69\154\145\x5f\x76\x61\154\x69\x64\x61\x74\151\157\156"), 1, 3);
        $this->routeData();
    }
    private function isAccountVerificationEnabled()
    {
        return strcasecmp($this->otp_type, $this->type_email_tag) === 0 || strcasecmp($this->otp_type, $this->type_both_tag) === 0;
    }
    private function isProfileVerificationEnabled()
    {
        return strcasecmp($this->otp_type, $this->type_phone_tag) === 0 || strcasecmp($this->otp_type, $this->type_both_tag) === 0;
    }
    private function routeData()
    {
        if (array_key_exists("\157\160\164\151\157\156", $_GET)) {
            goto wv3;
        }
        return;
        wv3:
        if (check_ajax_referer($this->nonce, "\163\145\143\x75\162\151\x74\x79", false)) {
            goto l0T;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        l0T:
        $od = MoUtility::mo_sanitize_array($_POST);
        switch (trim(sanitize_text_field(wp_unslash($_GET["\157\160\164\151\x6f\x6e"])))) {
            case "\x6d\x69\x6e\x69\x6f\x72\x61\156\x67\x65\55\x75\x6d\55\x61\x63\143\55\141\x6a\x61\170\x2d\166\145\162\x69\146\x79":
                $this->sendAjaxOTPRequest($od);
                goto hTl;
        }
        PV4:
        hTl:
    }
    private function sendAjaxOTPRequest($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $i5 = MoUtility::sanitize_check("\165\x73\145\162\x5f\x70\150\157\156\x65", $od);
        $G6 = MoUtility::sanitize_check("\x75\163\x65\162\137\145\155\141\x69\154", $od);
        $CR = MoUtility::sanitize_check("\x6f\164\160\137\x72\x65\x71\x75\x65\163\x74\137\164\x79\x70\145", $od);
        $this->startOtpTransaction($G6, $i5, $CR);
    }
    private function startOtpTransaction($XZ, $VG, $CR)
    {
        if (strcasecmp($CR, $this->type_phone_tag) === 0) {
            goto XK3;
        }
        SessionUtils::add_email_verified($this->form_session_var, $XZ);
        $this->send_challenge(null, $XZ, null, $VG, VerificationType::EMAIL, null, null);
        goto cqU;
        XK3:
        $this->checkDuplicates($VG, $this->phone_key);
        SessionUtils::add_phone_verified($this->form_session_var, $VG);
        $this->send_challenge(null, $XZ, null, $VG, VerificationType::PHONE, null, null);
        cqU:
    }
    private function checkDuplicates($no, $j1)
    {
        if (!($this->restrict_duplicates && $this->isPhoneNumberAlreadyInUse($no, $j1))) {
            goto R3A;
        }
        $DN = MoMessages::showMessage(MoMessages::PHONE_EXISTS);
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        R3A:
    }
    private function getUserData($j1)
    {
        $current_user = wp_get_current_user();
        if ($j1 === $this->phone_key) {
            goto HKR;
        }
        return $current_user->user_email;
        goto Kw2;
        HKR:
        global $wpdb;
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\x4c\x45\x43\x54\x20\155\145\164\x61\x5f\x76\141\x6c\x75\145\x20\106\x52\x4f\115\40\x60{$wpdb->prefix}\165\x73\145\162\x6d\145\x74\141\140\40\x57\110\x45\x52\105\40\140\x6d\x65\x74\x61\x5f\153\x65\x79\x60\x20\75\x20\x25\x73\40\x41\116\x44\40\140\x75\x73\145\x72\x5f\151\x64\140\40\75\40\x25\x64", array($j1, $current_user->ID)));
        return isset($dB) ? $dB->meta_value : '';
        Kw2:
    }
    private function checkFormSession($form)
    {
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto S89;
        }
        $form->add_error($this->email_key, MoUtility::get_invalid_otp_method());
        $form->add_error($this->phone_key, MoUtility::get_invalid_otp_method());
        goto ZHc;
        S89:
        $this->unset_otp_session_variables();
        ZHc:
    }
    private function getUmFormObj()
    {
        if ($this->isUltimateMemberV2Installed()) {
            goto cVm;
        }
        global $ultimatemember;
        return $ultimatemember->form;
        goto V2Z;
        cVm:
        return UM()->form();
        V2Z:
    }
    private function isUltimateMemberV2Installed()
    {
        if (!function_exists("\x69\163\137\160\154\x75\147\x69\x6e\137\141\x63\164\151\x76\145")) {
            include_once ABSPATH . "\167\160\x2d\x61\144\155\151\156\x2f\x69\x6e\143\x6c\x75\x64\145\163\x2f\x70\154\x75\x67\x69\156\56\x70\x68\160";
        }
        return is_plugin_active("\165\x6c\164\x69\x6d\141\x74\x65\55\x6d\x65\x6d\x62\145\162\x2f\165\154\164\x69\x6d\141\164\x65\x2d\x6d\x65\155\142\x65\162\x2e\160\150\160");
    }
    private function isPhoneNumberAlreadyInUse($ye, $j1)
    {
        global $wpdb;
        MoUtility::process_phone_number($ye);
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\114\105\x43\124\40\140\x75\x73\145\x72\x5f\x69\x64\140\40\106\122\117\x4d\40\x60{$wpdb->prefix}\x75\163\x65\x72\155\145\x74\141\140\40\x57\x48\105\x52\x45\40\x60\155\x65\x74\141\137\x6b\145\x79\x60\x20\x3d\x20\45\163\x20\101\116\104\x20\x60\155\x65\164\141\137\x76\141\x6c\x75\145\140\40\x3d\40\40\45\163", array($j1, $ye)));
        return !MoUtility::is_blank($dB);
    }
    public function miniorange_register_um_script()
    {
        wp_register_script("\x6d\157\x76\x75\x6d\160\162\x6f\x66\x69\154\145", MOV_URL . "\x69\156\143\x6c\165\144\x65\x73\57\152\x73\57\x6d\157\165\155\x70\x72\157\x66\x69\x6c\145\x2e\155\151\156\x2e\152\x73", array("\152\x71\x75\x65\162\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\157\166\165\155\160\162\x6f\x66\x69\x6c\x65", "\155\157\x75\x6d\x61\x63\x76\x61\x72", array("\x73\151\164\145\x55\122\114" => site_url(), "\x6f\x74\x70\124\171\x70\145" => $this->otp_type, "\x65\x6d\141\151\154\x4f\x74\x70\x54\x79\x70\x65" => $this->type_email_tag, "\160\150\157\156\x65\x4f\x74\x70\x54\x79\160\x65" => $this->type_phone_tag, "\142\157\x74\150\x4f\x54\x50\124\171\160\145" => $this->type_both_tag, "\x6e\x6f\x6e\143\145" => wp_create_nonce($this->nonce), "\142\x75\164\164\157\156\124\145\170\164" => mo_($this->button_text), "\151\155\147\125\x52\x4c" => MOV_LOADER_URL, "\146\157\162\155\113\x65\171" => $this->verify_field_key, "\x65\155\141\x69\154\126\x61\154\x75\145" => $this->getUserData($this->email_key), "\x70\x68\x6f\156\x65\x56\x61\x6c\x75\145" => $this->getUserData($this->phone_key), "\x70\x68\x6f\x6e\x65\x4b\x65\x79" => $this->phone_key));
        wp_enqueue_script("\155\x6f\x76\x75\155\x70\162\157\x66\151\x6c\x65");
    }
    private function userHasChangeData($Tm, $NE)
    {
        $od = $this->getUserData($Tm);
        return strcasecmp($od, $NE[$Tm]) !== 0;
    }
    public function miniorange_um_validation($NE, $Tm = "\x75\163\145\162\x5f\145\155\x61\x69\x6c")
    {
        if (!(!(isset($_POST["\x5f\165\155\137\x61\x63\x63\x6f\165\156\164\x5f\164\141\142"]) && sanitize_text_field(wp_unslash($_POST["\137\x75\155\x5f\x61\143\x63\157\x75\x6e\x74\x5f\164\141\x62"])) === "\x67\145\x6e\x65\x72\141\154" && isset($_POST["\165\x73\145\x72\x5f\145\x6d\x61\151\x6c"])) && !isset($_POST["\160\162\x6f\x66\x69\154\145\137\156\x6f\x6e\x63\x65"]))) {
            goto rp9;
        }
        return;
        rp9:
        $h7 = MoUtility::sanitize_check("\155\x6f\144\x65", $NE);
        if (!($this->userHasChangeData($Tm, $NE) && "\162\x65\147\151\163\164\145\x72" !== $h7)) {
            goto orJ;
        }
        $form = $this->getUmFormObj();
        if ($this->isValidationRequired($Tm) && !SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Qvf;
        }
        foreach ($NE as $j1 => $no) {
            if ($j1 === $this->verify_field_key) {
                goto sz5;
            }
            if ($j1 === $this->phone_key) {
                goto fSw;
            }
            $this->checkIntegrity($form, $NE);
            $this->checkFormSession($form);
            goto lKg;
            sz5:
            $this->checkIntegrityAndValidateOTP($form, $no, $NE, $h7);
            goto lKg;
            fSw:
            $this->process_phone_numbers($no, $form);
            lKg:
            u3_:
        }
        C9H:
        goto fhR;
        Qvf:
        $j1 = $this->isProfileVerificationEnabled() && "\x70\162\x6f\x66\151\x6c\145" === $h7 ? $this->phone_key : $this->email_key;
        $form->add_error($j1, MoMessages::showMessage(MoMessages::PLEASE_VALIDATE));
        fhR:
        orJ:
    }
    private function isValidationRequired($Tm)
    {
        return $this->isAccountVerificationEnabled() && "\165\x73\x65\162\x5f\x65\155\141\151\154" === $Tm || $this->isProfileVerificationEnabled() && $Tm === $this->phone_key;
    }
    public function miniorange_um_profile_validation($form, $j1, $NE)
    {
        if (!($j1 === $this->phone_key)) {
            goto x48;
        }
        $this->miniorange_um_validation($NE, $this->phone_key);
        x48:
    }
    private function process_phone_numbers($no, $form)
    {
        global $Oi;
        if (MoUtility::validate_phone_number($no)) {
            goto jT0;
        }
        $DN = str_replace("\x23\x23\x70\150\x6f\156\x65\43\x23", $no, $Oi->get_otp_invalid_format_message());
        $form->add_error($this->phone_key, $DN);
        jT0:
        $this->checkDuplicates($no, $this->phone_key);
    }
    private function checkIntegrityAndValidateOTP($form, $no, array $NE, $h7)
    {
        $this->checkIntegrity($form, $NE);
        if (!($form->count_errors() > 0)) {
            goto BDG;
        }
        return;
        BDG:
        if ($this->isProfileVerificationEnabled() && "\x70\x72\x6f\146\x69\x6c\145" === $h7) {
            goto YQr;
        }
        $this->validate_challenge("\x65\155\141\151\154", null, $no);
        goto jUv;
        YQr:
        $this->validate_challenge("\160\x68\x6f\x6e\x65", null, $no);
        jUv:
        $this->checkFormSession($form);
    }
    private function checkIntegrity($ys, array $NE)
    {
        if (!$this->isProfileVerificationEnabled()) {
            goto z73;
        }
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $NE[$this->phone_key])) {
            goto cy6;
        }
        $ys->add_error($this->phone_key, MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        cy6:
        z73:
        if (!$this->isAccountVerificationEnabled()) {
            goto sLA;
        }
        if (SessionUtils::is_email_verified_match($this->form_session_var, $NE[$this->email_key])) {
            goto uT3;
        }
        $ys->add_error($this->email_key, MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        uT3:
        sLA:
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
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->isProfileVerificationEnabled())) {
            goto LcG;
        }
        array_push($hG, $this->phone_form_id);
        LcG:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto kQI;
        }
        return;
        kQI:
        $this->is_form_enabled = $this->sanitize_form_post("\x75\155\x5f\160\x72\x6f\146\151\154\x65\137\x65\x6e\141\x62\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\x75\155\x5f\x70\162\157\146\x69\x6c\x65\x5f\145\x6e\x61\x62\x6c\145\x5f\164\171\160\x65");
        $this->button_text = $this->sanitize_form_post("\165\x6d\137\x70\162\157\x66\151\x6c\x65\137\x62\x75\x74\x74\157\156\137\164\x65\x78\164");
        $this->restrict_duplicates = $this->sanitize_form_post("\x75\x6d\137\160\162\x6f\x66\x69\154\145\x5f\162\x65\x73\164\x72\x69\x63\x74\137\144\165\x70\154\x69\x63\x61\x74\145\163");
        $this->phone_key = $this->sanitize_form_post("\165\155\137\x70\162\x6f\146\x69\x6c\x65\137\160\x68\x6f\156\145\x5f\x6b\x65\171");
        if (!$this->basic_validation_check(BaseMessages::UM_PROFILE_CHOOSE)) {
            goto DFw;
        }
        update_mo_option("\x75\155\137\160\x72\157\146\x69\154\x65\x5f\x65\156\141\x62\154\145", $this->is_form_enabled);
        update_mo_option("\165\x6d\x5f\x70\x72\157\146\x69\154\x65\x5f\145\x6e\x61\142\154\x65\x5f\164\x79\x70\145", $this->otp_type);
        update_mo_option("\x75\x6d\x5f\160\162\157\146\x69\154\145\x5f\142\165\x74\164\x6f\x6e\137\x74\x65\170\x74", $this->button_text);
        update_mo_option("\165\x6d\137\160\x72\x6f\146\151\x6c\x65\x5f\162\145\163\x74\x72\x69\143\x74\x5f\144\x75\x70\154\151\143\141\x74\x65\163", $this->restrict_duplicates);
        update_mo_option("\x75\x6d\x5f\160\162\x6f\x66\151\x6c\145\x5f\160\150\157\156\x65\137\153\145\x79", $this->phone_key);
        DFw:
    }
}
SzT:
