<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\123\x50\101\124\x48")) {
    goto KG;
}
exit;
KG:
namespace OTP\Handler\Forms;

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
use WP_Error;
if (class_exists("\115\x6f\x41\x52\x4d\145\155\x62\x65\x72\x52\145\147\x69\x73\x74\162\141\x74\x69\157\156\106\x6f\x72\155")) {
    goto LX;
}
class MoARMemberRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::AR_MEMBER_FORM;
        $this->type_phone_tag = "\155\157\x5f\x61\x72\x6d\145\x6d\142\145\162\x5f\x70\x68\157\156\x65\x5f\x65\x6e\141\x62\x6c\145";
        $this->type_email_tag = "\155\x6f\137\141\x72\x6d\145\155\142\145\x72\x5f\145\155\x61\151\154\137\x65\156\x61\x62\x6c\145";
        $this->form_key = "\x41\122\x5f\x4d\105\x4d\x42\x45\x52\x5f\106\x4f\x52\x4d";
        $this->form_name = mo_("\x41\122\115\x65\155\142\x65\x72\x20\x52\145\147\151\x73\x74\x72\x61\x74\x69\x6f\x6e\40\106\157\162\x6d");
        $this->is_form_enabled = get_mo_option("\141\x72\155\145\155\x62\145\x72\137\x65\156\141\142\154\145");
        $this->button_text = get_mo_option("\x61\x72\155\x65\x6d\x62\x65\162\x5f\x62\165\x74\164\157\156\137\x74\145\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\154\151\x63\x6b\x20\110\145\162\x65\40\x74\x6f\x20\163\145\156\144\40\117\124\120");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::AR_MEMBER_FORM_LINK;
        $this->generate_otp_action = "\155\x69\x6e\151\x6f\x72\141\156\x67\145\137\141\162\x6d\x65\155\x62\145\162\137\x67\x65\x6e\145\x72\141\164\145\x5f\157\x74\160";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\141\x72\x6d\145\155\x62\145\x72\137\145\x6e\141\x62\x6c\x65\x5f\164\x79\160\145");
        $this->form_details = maybe_unserialize(get_mo_option("\141\162\x6d\x65\x6d\x62\145\162\137\146\157\162\155\163"));
        if (!empty($this->form_details)) {
            goto PS;
        }
        return;
        PS:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\x69\x6e\x70\x75\x74\133\156\x61\155\x65\x3d" . $no["\160\150\x6f\156\x65\x6b\x65\171"]);
            add_filter("\x72\145\x67\151\163\164\x65\162\137\160\157\x73\164", array($this, "\x76\141\x6c\151\144\x61\164\x65\106\157\x72\155"), 99, 3);
            tz:
        }
        Kv:
        add_action("\167\x70\137\x61\x6a\x61\x78\137{$this->generate_otp_action}", array($this, "\x6d\x6f\137\163\x65\x6e\x64\137\x6f\164\160"));
        add_action("\167\160\137\x61\152\141\170\x5f\x6e\x6f\160\x72\x69\166\137{$this->generate_otp_action}", array($this, "\x6d\x6f\137\163\x65\156\x64\137\157\x74\x70"));
        add_action("\x77\160\137\x65\156\x71\x75\x65\165\x65\137\163\143\x72\151\x70\x74\x73", array($this, "\155\151\x6e\151\x6f\162\141\x6e\147\x65\137\x72\145\147\x69\163\x74\145\x72\x5f\141\x72\155\145\155\x62\145\162\137\163\143\x72\151\160\x74"));
    }
    public function miniorange_register_armember_script()
    {
        wp_register_script("\x6d\157\141\162\x6d\145\x6d\142\145\162", MOV_URL . "\151\x6e\x63\154\x75\x64\145\163\x2f\152\163\57\x61\x72\155\x65\155\x62\x65\162\x2e\155\x69\156\x2e\152\x73", array("\152\161\165\x65\x72\171"), MOV_VERSION, true);
        wp_localize_script("\155\x6f\141\162\155\145\x6d\x62\145\162", "\155\x6f\x61\x72\155\x65\x6d\142\145\162", array("\163\151\164\145\125\x52\114" => wp_ajax_url(), "\x6f\164\x70\x5f\164\171\x70\x65" => $this->otp_type, "\x66\157\x72\155\x6b\145\171" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x70\x68\157\x6e\x65\153\145\171" : "\x65\155\x61\x69\x6c\x6b\x65\x79", "\156\157\156\x63\x65" => wp_create_nonce($this->nonce), "\142\165\164\164\x6f\x6e\164\145\x78\164" => mo_($this->button_text), "\151\x6d\x67\125\122\114" => MOV_LOADER_URL, "\146\157\162\x6d\x73" => $this->form_details, "\147\x65\x6e\x65\162\x61\x74\x65\125\122\x4c" => $this->generate_otp_action));
        wp_enqueue_script("\155\x6f\141\x72\x6d\145\x6d\142\x65\162");
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, "\163\x65\x63\165\162\151\x74\171", false)) {
            goto vk;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        vk:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto Ty;
        }
        $this->mo_processEmailAndStartOTPVerificationProcess($od);
        goto xN;
        Ty:
        $this->mo_processPhoneAndStartOTPVerificationProcess($od);
        xN:
    }
    private function mo_processEmailAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\165\163\x65\162\x5f\145\x6d\x61\x69\x6c", $od)) {
            goto en;
        }
        $this->setSessionAndStartOTPVerification($od["\x75\x73\x65\x72\137\x65\155\141\151\x6c"], $od["\x75\163\x65\162\137\145\155\x61\x69\154"], null, VerificationType::EMAIL);
        goto Xx;
        en:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        Xx:
    }
    private function mo_processPhoneAndStartOTPVerificationProcess($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\x72\x5f\160\150\x6f\x6e\x65", $od)) {
            goto ck;
        }
        $this->setSessionAndStartOTPVerification(trim($od["\165\163\x65\x72\x5f\160\150\157\x6e\145"]), null, trim($od["\x75\x73\145\x72\137\x70\x68\157\156\145"]), VerificationType::PHONE);
        goto aQ;
        ck:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        aQ:
    }
    private function setSessionAndStartOTPVerification($hp, $G6, $VG, $CY)
    {
        SessionUtils::add_email_or_phone_verified($this->form_session_var, $hp, $CY);
        $this->send_challenge('', $G6, null, $VG, $CY);
    }
    public function validateForm($L3, $G6, $d6)
    {
        if (empty($d6)) {
            goto Hd;
        }
        if (!$d6->get_error_code()) {
            goto Nz;
        }
        return;
        Nz:
        Hd:
        $SE = MoUtility::mo_sanitize_array($_POST);
        $Cx = $SE["\x61\x72\x6d\137\x66\x6f\162\155\x5f\x69\x64"];
        $lK = $this->form_details[$Cx];
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto NT;
        }
        $d6->add("\141\x72\155\137\x72\145\147\x5f\145\x72\162\x6f\162", MoMessages::showMessage(MoMessages::PLEASE_VALIDATE));
        return $d6;
        NT:
        if (!array_key_exists($lK["\166\145\x72\x69\x66\171\x4b\145\x79"], $SE)) {
            goto Ny;
        }
        $d6 = $this->processMismatch($d6, $SE, $lK);
        if (is_null($d6)) {
            goto z0;
        }
        if (!$d6->get_error_code()) {
            goto o6;
        }
        return $d6;
        o6:
        z0:
        $d6 = $this->processOTPEntered($SE[$lK["\166\145\162\151\x66\x79\113\x65\x79"]], $d6);
        Ny:
        return $d6;
    }
    public function processMismatch($d6, $SE, $lK)
    {
        $x_ = $this->get_verification_type();
        if ("\x70\x68\157\x6e\145" === $x_) {
            goto JA;
        }
        if ("\145\155\141\x69\x6c" === $x_) {
            goto Ad;
        }
        goto UV;
        JA:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($SE[$lK["\160\x68\x6f\x6e\145\153\x65\171"]]))) {
            goto Vz;
        }
        $d6->add("\141\x72\155\137\x72\145\x67\137\x65\162\162\157\162", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        Vz:
        goto UV;
        Ad:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($SE[$lK["\x65\x6d\141\x69\154\153\x65\x79"]]))) {
            goto QI;
        }
        $d6->add("\x61\x72\155\137\162\x65\x67\x5f\x65\x72\x72\157\162", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        QI:
        UV:
        return $d6;
    }
    private function processOTPEntered($zT, $d6)
    {
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, $zT);
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto xs;
        }
        $this->unset_otp_session_variables();
        goto L_;
        xs:
        $d6->add("\141\162\155\x5f\162\145\x67\x5f\x65\x72\x72\x6f\162", "\111\156\x76\x61\154\x69\x64\x20\117\124\120");
        L_:
        return $d6;
    }
    private function processEmail($zT)
    {
        return SessionUtils::is_email_verified_match($this->form_session_var, $zT) ? $zT : new WP_Error("\x45\x4d\101\111\114\137\x4d\111\123\115\x41\124\x43\x48", MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
    }
    private function processPhone($zT)
    {
        return SessionUtils::is_phone_verified_match($this->form_session_var, $zT) ? $zT : new WP_Error("\120\x48\x4f\x4e\105\x5f\x4d\x49\x53\x4d\x41\124\103\110", MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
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
        SessionUtils::unset_session(array($this->form_session_var, $this->tx_session_id));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto ov;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        ov:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\155\x61\156\x61\x67\145\x5f\x6f\160\164\151\157\x6e\x73") || !check_admin_referer($this->admin_nonce))) {
            goto y0;
        }
        return;
        y0:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->is_form_enabled = $this->sanitize_form_post("\141\x72\x6d\x65\155\x62\145\162\x5f\x65\156\x61\142\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\141\162\x6d\145\155\142\145\162\137\x65\156\x61\x62\x6c\x65\137\164\x79\x70\145");
        $this->button_text = $this->sanitize_form_post("\x61\x72\x6d\145\155\142\x65\x72\137\142\x75\x74\x74\157\156\137\164\145\170\164");
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\141\162\x6d\145\x6d\142\145\162\x5f\x65\156\x61\x62\154\145", $this->is_form_enabled);
        update_mo_option("\141\162\155\x65\x6d\142\x65\x72\137\x65\156\141\142\x6c\x65\x5f\x74\171\160\x65", $this->otp_type);
        update_mo_option("\141\162\x6d\x65\155\x62\145\x72\x5f\x62\165\164\x74\x6f\156\x5f\164\145\170\x74", $this->button_text);
        update_mo_option("\141\x72\x6d\x65\155\x62\x65\162\137\x66\157\x72\x6d\163", maybe_serialize($this->form_details));
    }
    protected function parseFormDetails($od)
    {
        $form = array();
        if (!(!array_key_exists("\141\162\x6d\x65\x6d\x62\x65\x72\x5f\x66\x6f\162\155", $od) || !$this->is_form_enabled)) {
            goto qH;
        }
        return $form;
        qH:
        foreach (array_filter($od["\141\x72\x6d\x65\155\x62\x65\162\137\146\x6f\162\x6d"]["\146\157\x72\155"]) as $j1 => $no) {
            $j1 = sanitize_text_field($j1);
            $form[sanitize_text_field($no)] = array("\x65\x6d\x61\x69\154\153\x65\171" => sanitize_text_field($od["\x61\162\x6d\x65\155\x62\145\162\137\146\x6f\x72\155"]["\x65\x6d\x61\151\x6c\x6b\145\x79"][$j1]), "\160\x68\x6f\x6e\x65\x6b\x65\171" => sanitize_text_field($od["\141\162\155\x65\155\x62\145\162\137\x66\157\162\x6d"]["\x70\150\x6f\156\145\153\145\171"][$j1]), "\x76\145\162\x69\x66\x79\x4b\145\x79" => sanitize_text_field($od["\141\162\x6d\145\155\x62\x65\x72\x5f\146\157\162\x6d"]["\166\x65\x72\x69\146\171\x4b\x65\171"][$j1]), "\x70\150\x6f\156\x65\137\163\x68\x6f\x77" => sanitize_text_field($od["\141\x72\x6d\x65\x6d\x62\x65\x72\137\146\x6f\x72\155"]["\160\x68\x6f\156\145\x6b\x65\x79"][$j1]), "\145\x6d\141\x69\x6c\x5f\163\x68\157\167" => sanitize_text_field($od["\141\162\x6d\145\155\142\145\x72\137\146\x6f\162\x6d"]["\145\x6d\141\151\x6c\x6b\x65\171"][$j1]), "\x76\145\162\x69\x66\x79\x5f\x73\150\x6f\x77" => sanitize_text_field($od["\141\x72\x6d\x65\155\142\x65\162\x5f\146\157\x72\x6d"]["\x76\145\162\151\146\171\x4b\145\x79"][$j1]));
            ya:
        }
        nu:
        return $form;
    }
}
LX:
