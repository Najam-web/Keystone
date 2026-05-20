<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\120\x41\x54\x48")) {
    goto wTu;
}
exit;
wTu:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\126\151\x73\x75\141\154\x46\157\x72\x6d\x42\165\151\x6c\x64\x65\162")) {
    goto P35;
}
class VisualFormBuilder extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::VISUAL_FORM;
        $this->type_phone_tag = "\x6d\157\137\x76\151\x73\165\141\154\x5f\146\157\162\155\137\x70\x68\x6f\x6e\x65\137\x65\156\x61\x62\x6c\x65";
        $this->type_email_tag = "\x6d\157\x5f\166\x69\x73\x75\x61\154\137\x66\x6f\x72\155\x5f\x65\x6d\x61\151\154\137\145\x6e\x61\142\154\145";
        $this->type_both_tag = "\155\157\137\166\151\163\x75\x61\154\x5f\146\157\x72\x6d\137\x62\x6f\164\150\137\x65\156\x61\142\154\145";
        $this->form_key = "\126\x49\x53\125\101\x4c\x5f\106\117\122\115";
        $this->form_name = mo_("\126\151\163\x75\141\x6c\40\106\157\x72\155\40\102\165\151\x6c\x64\x65\162");
        $this->phone_form_id = array();
        $this->is_form_enabled = get_mo_option("\x76\x69\x73\165\141\154\x5f\x66\x6f\162\x6d\x5f\145\x6e\141\x62\154\145");
        $this->button_text = get_mo_option("\x76\151\163\165\141\x6c\137\x66\157\162\155\137\163\x65\156\144\157\164\x70\137\x62\x75\164\x74\x6f\x6e\137\x74\x65\170\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\x6c\151\x63\153\40\x48\x65\x72\145\x20\164\157\40\x73\x65\156\x64\x20\x4f\x54\120");
        $this->enter_otp_text = get_mo_option("\166\151\163\165\x61\154\137\146\157\x72\155\137\145\156\164\x65\x72\x6f\x74\160\137\146\x69\x65\154\144\137\x74\x65\170\x74");
        $this->enter_otp_text = !MoUtility::is_blank($this->enter_otp_text) ? $this->enter_otp_text : mo_("\105\156\x74\145\x72\40\117\x54\x50\40\x48\145\x72\145");
        $this->generate_otp_action = "\x6d\x69\x6e\151\157\162\x61\x6e\x67\x65\55\x76\146\x2d\163\x65\x6e\x64\x2d\x6f\164\160";
        $this->validate_otp_action = "\x6d\151\156\x69\x6f\x72\141\x6e\147\145\55\166\146\x2d\x76\x65\x72\151\x66\x79\x2d\x63\x6f\144\x65";
        $this->form_documents = MoFormDocs::VISUAL_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x76\x69\x73\165\141\154\137\x66\x6f\x72\x6d\137\145\x6e\x61\142\x6c\x65\137\164\x79\160\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\x76\x69\163\165\141\x6c\x5f\x66\157\x72\155\x5f\157\164\160\x5f\145\x6e\141\x62\154\145\144"));
        if (!(empty($this->form_details) || !$this->is_form_enabled)) {
            goto TY8;
        }
        return;
        TY8:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\x23" . $no["\160\x68\157\156\x65\153\x65\x79"]);
            Uq2:
        }
        ZyC:
        add_action("\x77\160\137\145\x6e\x71\x75\x65\x75\x65\x5f\x73\x63\162\x69\160\164\163", array($this, "\x6d\157\x5f\x65\156\161\x75\145\x75\x65\x5f\166\x66"));
        add_action("\x77\160\137\141\x6a\141\170\137{$this->generate_otp_action}", array($this, "\155\157\x5f\163\x65\156\144\137\x6f\x74\x70\137\166\x66\137\141\x6a\x61\x78\x28\51"));
        add_action("\167\x70\x5f\141\x6a\x61\170\x5f\x6e\157\x70\x72\x69\166\137{$this->generate_otp_action}", array($this, "\x6d\x6f\x5f\163\145\x6e\x64\137\x6f\164\x70\137\166\146\x5f\141\x6a\141\170"));
        add_action("\x77\160\137\x61\152\x61\x78\137{$this->validate_otp_action}", array($this, "\x70\x72\x6f\x63\x65\163\x73\106\x6f\x72\x6d\101\156\x64\126\x61\x6c\151\x64\x61\164\145\x4f\124\x50"));
        add_action("\167\x70\x5f\x61\152\x61\x78\137\156\x6f\160\x72\x69\166\x5f{$this->validate_otp_action}", array($this, "\x70\162\x6f\143\145\163\x73\106\x6f\162\155\x41\x6e\x64\x56\x61\x6c\x69\x64\x61\x74\x65\x4f\x54\x50"));
    }
    public function mo_enqueue_vf()
    {
        wp_register_script("\166\146\x73\143\162\151\x70\164", MOV_URL . "\x69\156\x63\154\165\144\x65\x73\57\x6a\163\57\x76\x66\x73\143\162\151\160\164\56\x6d\x69\156\56\152\x73", array("\152\161\x75\145\162\x79"), MOV_VERSION, true);
        wp_localize_script("\166\x66\x73\143\x72\151\160\x74", "\x6d\157\x76\146\166\141\162", array("\163\x69\164\145\125\122\x4c" => wp_ajax_url(), "\x6f\164\x70\x54\171\160\x65" => strcasecmp($this->otp_type, $this->type_phone_tag), "\146\x6f\x72\x6d\x44\145\x74\141\151\x6c\x73" => $this->form_details, "\142\x75\x74\x74\x6f\x6e\164\x65\x78\164" => $this->button_text, "\151\x6d\x67\x55\122\x4c" => MOV_LOADER_URL, "\146\151\x65\154\144\x54\145\170\x74" => mo_($this->enter_otp_text), "\x67\x6e\x6f\x6e\143\x65" => wp_create_nonce($this->nonce), "\x6e\157\156\x63\145\113\145\x79" => wp_create_nonce($this->nonce_key), "\x76\156\x6f\x6e\x63\145" => wp_create_nonce($this->nonce), "\147\x61\x63\x74\151\157\156" => $this->generate_otp_action, "\166\141\x63\164\x69\x6f\x6e" => $this->validate_otp_action));
        wp_enqueue_script("\x76\146\163\x63\x72\x69\160\x74");
    }
    public function mo_send_otp_vf_ajax()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto OMg;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        OMg:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ($this->otp_type === $this->type_phone_tag) {
            goto CV8;
        }
        $this->mo_send_vf_otp_to_email($od);
        goto HsE;
        CV8:
        $this->mo_send_vf_otp_to_phone($od);
        HsE:
    }
    public function mo_send_vf_otp_to_phone($od)
    {
        if (!MoUtility::sanitize_check("\x75\163\145\162\x5f\160\x68\x6f\156\x65", $od)) {
            goto i_t;
        }
        $this->startOTPVerification(sanitize_text_field(trim($od["\x75\x73\x65\162\x5f\x70\150\157\x6e\x65"])), null, sanitize_text_field(trim($od["\x75\x73\145\x72\x5f\160\150\157\x6e\x65"])), VerificationType::PHONE);
        goto n8G;
        i_t:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        n8G:
    }
    public function mo_send_vf_otp_to_email($od)
    {
        if (!MoUtility::sanitize_check("\165\163\x65\162\137\x65\x6d\x61\151\x6c", $od)) {
            goto qDn;
        }
        $this->startOTPVerification(sanitize_email($od["\x75\163\145\x72\137\145\155\141\x69\154"]), sanitize_email($od["\x75\163\145\x72\x5f\145\155\x61\151\154"]), null, VerificationType::EMAIL);
        goto MeL;
        qDn:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        MeL:
    }
    private function startOTPVerification($hp, $G6, $VG, $CY)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (VerificationType::PHONE === $CY) {
            goto Ozx;
        }
        SessionUtils::add_email_verified($this->form_session_var, $hp);
        goto ieV;
        Ozx:
        SessionUtils::add_phone_verified($this->form_session_var, $hp);
        ieV:
        $this->send_challenge('', $G6, null, $VG, $CY);
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto AKb;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        AKb:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfVerificationNotStarted();
        $this->checkIntegrityAndValidateOTP($od);
    }
    public function checkIfVerificationNotStarted()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto AXB;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        AXB:
    }
    private function checkIntegrityAndValidateOTP($post)
    {
        $this->checkIntegrity($post);
        $this->validate_challenge($this->get_verification_type(), null, sanitize_text_field($post["\157\x74\x70\137\x74\157\153\x65\x6e"]));
    }
    private function checkIntegrity($post)
    {
        if ($this->isPhoneVerificationEnabled()) {
            goto MML;
        }
        if (!SessionUtils::is_email_verified_match($this->form_session_var, sanitize_text_field($post["\x73\x75\x62\137\x66\x69\x65\154\x64"]))) {
            goto TOk;
        }
        goto MLU;
        MML:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($post["\x73\x75\142\x5f\146\x69\145\x6c\x64"]))) {
            goto Ovm;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        Ovm:
        goto MLU;
        TOk:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        MLU:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        wp_send_json(MoUtility::create_json(MoUtility::get_invalid_otp_method(), MoConstants::ERROR_JSON_TYPE));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $this->unset_otp_session_variables();
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS, MoConstants::SUCCESS_JSON_TYPE));
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled && $this->isPhoneVerificationEnabled())) {
            goto ceu;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        ceu:
        return $hG;
    }
    private function isPhoneVerificationEnabled()
    {
        $x_ = $this->get_verification_type();
        return VerificationType::PHONE === $x_ || VerificationType::BOTH === $x_;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\141\156\141\147\x65\x5f\x6f\160\164\151\x6f\156\x73") || !check_admin_referer($this->admin_nonce))) {
            goto f4y;
        }
        return;
        f4y:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!function_exists("\x69\x73\137\160\x6c\165\x67\x69\156\x5f\x61\143\x74\x69\166\x65")) {
            include_once ABSPATH . "\167\160\x2d\141\144\155\151\x6e\57\x69\x6e\143\x6c\165\144\145\x73\57\160\154\165\147\151\156\56\x70\150\x70";
        }
        if (!(isset($od["\155\x6f\137\143\x75\163\164\x6f\155\145\x72\137\166\x61\x6c\151\x64\141\164\x69\157\x6e\x5f\166\x69\x73\165\141\154\137\146\x6f\162\x6d\x5f\x65\156\141\x62\154\145"]) && !is_plugin_active("\x76\x69\163\165\141\x6c\x2d\146\157\162\x6d\x2d\x62\x75\x69\154\x64\145\162\x2f\166\151\x73\x75\141\154\55\146\157\162\x6d\55\142\x75\x69\x6c\x64\x65\162\56\x70\150\x70"))) {
            goto trj;
        }
        $DN = MoMessages::showMessage(MoMessages::PLUGIN_INSTALL, array("\x66\x6f\x72\x6d\156\x61\155\x65" => $this->form_name));
        do_action("\x6d\x6f\x5f\x72\145\147\151\163\x74\162\x61\164\x69\x6f\156\137\x73\x68\157\x77\137\x6d\x65\x73\x73\141\x67\x65", $DN, MoConstants::ERROR);
        return;
        trj:
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\166\151\x73\165\x61\x6c\137\146\x6f\162\x6d\x5f\x65\x6e\141\142\154\145");
        $this->otp_type = $this->sanitize_form_post("\166\x69\163\165\141\x6c\x5f\x66\x6f\x72\x6d\137\145\x6e\141\142\x6c\x65\x5f\164\171\160\145");
        $this->form_details = !empty($form) ? $form : '';
        $this->button_text = $this->sanitize_form_post("\x76\x69\x73\x75\x61\x6c\x5f\x66\x6f\x72\155\x5f\163\x65\156\x64\157\x74\160\x5f\142\165\x74\x74\x6f\x6e\137\x74\145\x78\164");
        $this->enter_otp_text = $this->sanitize_form_post("\166\151\x73\x75\141\154\137\146\157\x72\x6d\137\x65\x6e\x74\145\162\x6f\164\160\137\146\151\145\154\144\137\x74\145\170\164");
        if (!$this->basic_validation_check(BaseMessages::VISUAL_FORM_CHOOSE)) {
            goto Qzy;
        }
        update_mo_option("\x76\x69\163\165\141\154\x5f\146\157\x72\x6d\137\x73\145\x6e\144\157\x74\x70\x5f\142\x75\164\x74\157\x6e\x5f\x74\145\x78\x74", $this->button_text);
        update_mo_option("\x76\151\163\x75\x61\154\137\146\157\162\x6d\x5f\x65\156\x74\145\162\x6f\x74\160\137\x66\151\145\154\144\137\x74\x65\x78\x74", $this->enter_otp_text);
        update_mo_option("\x76\151\x73\165\x61\x6c\x5f\146\x6f\x72\x6d\x5f\x65\x6e\x61\142\x6c\x65", $this->is_form_enabled);
        update_mo_option("\166\x69\x73\x75\141\x6c\x5f\146\x6f\x72\x6d\x5f\145\x6e\141\x62\x6c\145\x5f\164\x79\160\x65", $this->otp_type);
        update_mo_option("\166\151\x73\165\141\x6c\137\x66\x6f\162\155\137\157\x74\x70\137\145\x6e\x61\x62\x6c\145\144", maybe_serialize($this->form_details));
        Qzy:
    }
    public function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\x76\151\163\165\x61\x6c\x5f\x66\157\x72\155", $od)) {
            goto Jbd;
        }
        return array();
        Jbd:
        $od = MoUtility::mo_sanitize_array($od);
        foreach (array_filter($od["\x76\151\163\165\141\154\137\146\x6f\x72\x6d"]["\x66\157\162\155"]) as $j1 => $no) {
            $form[$no] = array("\x65\155\141\151\154\153\145\x79" => $this->getFieldID(sanitize_text_field($od["\x76\151\163\165\x61\154\137\x66\157\x72\155"]["\145\155\x61\x69\x6c\153\x65\x79"][$j1]), $no), "\160\x68\x6f\x6e\145\x6b\x65\171" => $this->getFieldID(sanitize_text_field($od["\166\151\x73\x75\141\x6c\137\146\157\162\155"]["\x70\150\157\156\145\x6b\145\x79"][$j1]), $no), "\160\x68\157\156\x65\137\163\x68\x6f\167" => sanitize_text_field($od["\166\151\163\165\141\x6c\137\146\157\162\155"]["\160\150\157\x6e\145\153\145\x79"][$j1]), "\x65\155\141\x69\x6c\137\x73\x68\157\167" => sanitize_text_field($od["\x76\x69\x73\165\141\x6c\x5f\x66\157\162\155"]["\145\155\141\x69\154\153\145\171"][$j1]));
            J9k:
        }
        ZMn:
        return $form;
    }
    private function getFieldID($j1, $BV)
    {
        global $wpdb;
        $ia = $wpdb->get_row($wpdb->prepare("\x53\x45\114\105\103\x54\x20\52\40\106\122\117\115\x20\x60{$wpdb->prefix}\166\151\x73\x75\x61\154\137\146\157\162\155\x5f\x62\165\151\154\144\x65\162\137\x66\151\145\x6c\x64\163\x60\x20\x57\110\105\x52\x45\x20\140\146\x69\x65\x6c\144\x5f\x6e\x61\155\x65\140\40\x3d\x20\45\163\40\x41\x4e\104\40\x60\x66\157\162\155\x5f\x69\x64\140\x20\x3d\x20\45\x64\x3b", array($j1, intval($BV))));
        return !MoUtility::is_blank($ia) ? "\x76\x66\x62\55" . $ia->field_id : '';
    }
}
P35:
