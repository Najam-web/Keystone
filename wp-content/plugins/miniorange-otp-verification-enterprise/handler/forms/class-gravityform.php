<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\x53\120\101\x54\x48")) {
    goto cy;
}
exit;
cy:
use GF_Field;
use GFAPI;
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
if (class_exists("\x47\162\x61\x76\x69\x74\x79\106\x6f\162\x6d")) {
    goto Jz;
}
class GravityForm extends FormHandler implements IFormHandler
{
    use Instance;
    public $button_css;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::GF_FORMS;
        $this->type_phone_tag = "\x6d\x6f\137\147\146\x5f\x63\157\156\164\x61\143\x74\137\x70\150\157\156\x65\x5f\145\156\141\x62\154\145";
        $this->type_email_tag = "\x6d\x6f\x5f\147\x66\x5f\143\x6f\x6e\164\141\143\164\137\145\155\x61\x69\x6c\137\x65\156\141\x62\154\x65";
        $this->form_key = "\107\122\101\x56\111\x54\x59\137\x46\117\x52\115";
        $this->form_name = mo_("\x47\x72\x61\x76\x69\164\171\40\x46\157\x72\155");
        $this->is_form_enabled = get_mo_option("\x67\146\x5f\x63\157\156\x74\x61\143\x74\137\x65\x6e\x61\x62\x6c\145");
        $this->phone_form_id = "\56\147\x69\x6e\x70\165\x74\x5f\143\x6f\x6e\x74\141\151\156\145\x72\x5f\160\x68\157\x6e\x65";
        $this->button_text = get_mo_option("\147\146\x5f\x62\x75\x74\164\x6f\x6e\137\164\x65\170\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\x6c\151\x63\x6b\40\x48\x65\162\x65\40\164\157\40\x73\145\156\x64\x20\117\x54\x50");
        $this->generate_otp_action = "\155\x6f\137\x67\x72\x61\x76\151\164\171\x5f\x73\x65\x6e\x64\137\157\164\160";
        $this->button_css = get_mo_option("\x67\146\x5f\142\x75\164\164\x6f\x6e\x5f\x63\163\163");
        $this->form_documents = MoFormDocs::GF_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\147\146\137\143\157\156\x74\141\143\x74\x5f\164\x79\160\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\x67\146\137\x6f\x74\x70\x5f\x65\156\x61\142\x6c\x65\144"));
        if (!empty($this->form_details)) {
            goto vZ;
        }
        return;
        vZ:
        add_action("\x77\x70\x5f\145\156\161\x75\x65\x75\x65\x5f\163\143\162\151\160\x74\163", array($this, "\x6d\151\x6e\151\x6f\162\x61\156\147\x65\x5f\147\x72\141\x76\x69\164\x79\x5f\x73\x63\162\x69\160\x74"));
        add_filter("\x67\x66\x6f\162\x6d\x5f\146\151\x65\x6c\x64\137\166\141\154\151\144\141\164\x69\157\x6e", array($this, "\x76\x61\154\x69\144\x61\x74\145\137\x66\x6f\x72\155\x5f\x73\165\142\155\151\164"), 1, 5);
        add_action("\147\146\157\x72\x6d\x5f\160\162\145\137\163\165\x62\155\x69\163\163\x69\157\x6e", array($this, "\155\157\x5f\x67\162\x61\x76\151\x74\x79\x5f\x75\156\163\145\x74\x5f\163\145\163\x73\x69\x6f\156"));
        add_action("\167\160\137\141\152\x61\x78\137\x6e\x6f\160\162\151\166\137" . $this->generate_otp_action, array($this, "\150\x61\156\x64\154\x65\x47\x66\106\157\162\155"));
        add_action("\x77\160\x5f\x61\x6a\141\170\x5f" . $this->generate_otp_action, array($this, "\150\141\156\x64\x6c\145\x47\146\106\x6f\162\155"));
    }
    public function handleGfForm()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto h2;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        h2:
        $B2 = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if (!($this->otp_type === $this->type_email_tag)) {
            goto eP;
        }
        $this->processEmailAndStartOTPVerificationProcess($B2);
        eP:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto Uv;
        }
        $this->processPhoneAndStartOTPVerificationProcess($B2);
        Uv:
    }
    public function miniorange_gravity_script()
    {
        wp_register_script("\x6d\x6f\x67\x72\x61\x76\151\x74\x79", MOV_URL . "\151\x6e\x63\x6c\165\144\x65\163\57\152\x73\57\155\157\x67\x72\141\x76\x69\x74\x79\56\155\151\x6e\x2e\152\x73", array("\x6a\161\165\145\x72\171"), MOV_VERSION, true);
        wp_localize_script("\x6d\157\147\162\x61\166\151\164\x79", "\155\157\147\162\141\166\x69\x74\171", array("\x73\151\164\145\125\x52\x4c" => wp_ajax_url(), "\x6e\157\156\143\145" => wp_create_nonce($this->nonce), "\x6f\x74\x70\124\x79\x70\145" => $this->otp_type, "\142\x75\164\164\x6f\x6e\124\145\x78\x74" => $this->button_text, "\142\x75\164\164\x6f\156\x43\x53\123" => $this->button_css, "\x70\150\x6f\156\145\146\151\x65\154\x64" => $this->phone_key, "\145\155\141\x69\154\146\151\145\154\144" => $this->email_key, "\x67\141\143\164\151\x6f\156" => $this->generate_otp_action, "\x66\x6f\x72\155\x44\x65\164\x61\151\x6c\163" => $this->form_details, "\151\163\x44\x72\x6f\160\144\157\x77\x6e\105\x6e\141\x62\154\145\x64" => get_mo_option("\x73\150\157\167\x5f\x64\162\157\x70\144\x6f\x77\156\137\157\156\x5f\x66\157\162\x6d")));
        wp_enqueue_script("\155\157\x67\x72\141\x76\x69\164\171");
    }
    private function processEmailAndStartOTPVerificationProcess($B2)
    {
        if (MoUtility::sanitize_check("\x75\163\x65\162\x5f\x65\x6d\x61\x69\154", $B2)) {
            goto EG;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto Mq;
        EG:
        SessionUtils::add_email_verified($this->form_session_var, $B2["\x75\x73\145\x72\137\145\x6d\141\x69\154"]);
        $this->send_challenge('', $B2["\x75\163\x65\x72\x5f\145\155\141\x69\154"], null, $B2["\x75\x73\x65\162\137\145\x6d\x61\x69\154"], VerificationType::EMAIL);
        Mq:
    }
    private function processPhoneAndStartOTPVerificationProcess($B2)
    {
        if (MoUtility::sanitize_check("\165\x73\145\x72\137\160\x68\x6f\156\x65", $B2)) {
            goto LQ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto Tb;
        LQ:
        SessionUtils::add_phone_verified($this->form_session_var, trim($B2["\x75\x73\145\162\137\160\150\157\156\145"]));
        $this->send_challenge('', '', null, trim($B2["\165\x73\145\x72\x5f\160\x68\x6f\x6e\x65"]), VerificationType::PHONE);
        Tb:
    }
    public function mo_gravity_unset_session($form)
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto nT;
        }
        $this->unset_otp_session_variables();
        nT:
    }
    public function validate_form_submit($gA, $no, $form, $SD)
    {
        $BV = "\146\157\162\x6d\111\144";
        $ds = MoUtility::sanitize_check($SD->{$BV}, $this->form_details);
        $i_ = isset($_POST["\x67\146\x6f\x72\155\x5f\x73\165\142\x6d\x69\x74"]) ? sanitize_text_field(wp_unslash($_POST["\147\x66\157\x72\155\x5f\x73\165\x62\x6d\x69\x74"])) : '';
        if (!($ds && true === $gA["\151\x73\137\x76\x61\154\151\144"] && array_key_exists($i_, $this->form_details))) {
            goto tD;
        }
        if (strpos($SD->label, $ds["\x76\145\162\x69\x66\171\113\x65\171"]) !== false && SessionUtils::is_otp_initialized($this->form_session_var) && !SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto pc;
        }
        if ($this->isEmailOrPhoneField($SD, $ds)) {
            goto LA;
        }
        goto qF;
        pc:
        $gA = $this->validate_otp($gA, $no);
        goto qF;
        LA:
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto cZ;
        }
        $gA = array("\x69\163\x5f\166\141\x6c\x69\x64" => null, "\x6d\x65\163\x73\x61\x67\145" => MoMessages::showMessage(MoMessages::PLEASE_VALIDATE));
        goto RM;
        cZ:
        $gA = $this->validate_submitted_email_or_phone($gA["\x69\x73\x5f\x76\141\x6c\151\144"], $no, $gA);
        RM:
        qF:
        tD:
        return $gA;
    }
    private function validate_otp($gA, $no)
    {
        $CY = $this->get_verification_type();
        if (MoUtility::is_blank($no)) {
            goto K8;
        }
        $this->validate_challenge($CY, null, $no);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $CY)) {
            goto k4;
        }
        $gA = array("\x69\x73\x5f\x76\141\154\151\144" => null, "\155\145\x73\x73\x61\147\x65" => MoUtility::get_invalid_otp_method());
        k4:
        goto gq;
        K8:
        $gA = array("\151\x73\137\166\141\x6c\x69\144" => null, "\155\x65\163\163\141\x67\x65" => MoUtility::get_invalid_otp_method());
        gq:
        return $gA;
    }
    private function validate_submitted_email_or_phone($HC, $no, $gA)
    {
        $CY = $this->get_verification_type();
        if (!$HC) {
            goto Ho;
        }
        if (VerificationType::EMAIL === $CY && !SessionUtils::is_email_verified_match($this->form_session_var, $no)) {
            goto TN;
        }
        if (VerificationType::PHONE === $CY && !SessionUtils::is_phone_verified_match($this->form_session_var, $no)) {
            goto zr;
        }
        goto AV;
        TN:
        return array("\x69\x73\x5f\x76\141\x6c\151\x64" => null, "\x6d\x65\x73\163\x61\x67\145" => MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        goto AV;
        zr:
        return array("\151\163\137\x76\x61\154\151\x64" => null, "\155\x65\163\163\x61\147\145" => MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        AV:
        Ho:
        return $gA;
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
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto wv;
        }
        foreach ($this->form_details as $j1 => $Kt) {
            $G3 = sprintf("\x25\x73\x5f\45\x64\137\x25\x64", "\x69\156\160\x75\164", $j1, $Kt["\160\x68\x6f\156\145\x6b\x65\171"]);
            array_push($hG, sprintf("\45\163\40\43\x25\x73", $this->phone_form_id, $G3));
            My:
        }
        PW:
        wv:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\141\156\x61\147\145\x5f\x6f\160\x74\x69\157\x6e\163") || !check_admin_referer($this->admin_nonce))) {
            goto sB;
        }
        return;
        sB:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!(isset($od["\x6d\x6f\x5f\x63\x75\163\x74\x6f\x6d\x65\162\x5f\166\141\x6c\x69\144\141\x74\x69\157\x6e\137\x67\x66\x5f\x63\x6f\x6e\x74\141\x63\x74\x5f\x65\156\141\x62\154\145"]) && !MoUtility::get_active_plugin_version("\107\x72\141\166\x69\x74\x79\40\x46\x6f\x72\155\x73"))) {
            goto MP;
        }
        $DN = MoMessages::showMessage(MoMessages::PLUGIN_INSTALL, array("\146\x6f\162\155\x6e\x61\155\x65" => $this->form_name));
        do_action("\155\x6f\137\162\145\147\x69\x73\164\x72\141\x74\x69\157\x6e\137\163\150\x6f\x77\137\x6d\145\163\x73\141\147\x65", $DN, MoConstants::ERROR);
        return;
        MP:
        $this->is_form_enabled = $this->sanitize_form_post("\147\146\137\x63\157\156\164\141\x63\164\x5f\x65\156\141\x62\154\x65");
        $this->otp_type = $this->sanitize_form_post("\x67\146\137\x63\x6f\156\x74\141\143\164\137\x74\x79\x70\x65");
        $this->button_text = $this->sanitize_form_post("\x67\146\x5f\x62\165\164\x74\x6f\156\x5f\164\x65\x78\x74");
        $this->button_css = $this->sanitize_form_post("\x67\146\137\x62\165\x74\164\157\156\137\143\163\163");
        $Qk = $this->parseform_datails($od);
        $this->form_details = is_array($Qk) ? $Qk : '';
        update_mo_option("\147\x66\x5f\x6f\164\x70\137\x65\156\x61\142\x6c\145\x64", maybe_serialize($this->form_details));
        update_mo_option("\147\146\137\x63\157\x6e\164\141\143\164\137\145\156\x61\x62\x6c\145", $this->is_form_enabled);
        update_mo_option("\x67\146\x5f\143\x6f\156\164\x61\x63\x74\x5f\x74\171\160\145", $this->otp_type);
        update_mo_option("\x67\146\x5f\142\x75\164\x74\x6f\156\x5f\x74\145\x78\x74", $this->button_text);
        update_mo_option("\x67\x66\137\142\x75\x74\x74\157\x6e\x5f\x63\x73\x73", $this->button_css);
    }
    private function parseform_datails($od)
    {
        $Qk = array();
        $aw = function ($mO, $lf, $Tm) {
            foreach ($mO as $SD) {
                if (!(get_class($SD) === $Tm && $SD["\154\141\x62\145\154"] === $lf)) {
                    goto Yp;
                }
                return $SD["\151\x64"];
                Yp:
                QH:
            }
            ob:
            return null;
        };
        $form = null;
        if (!(!array_key_exists("\147\162\x61\166\x69\164\x79\x5f\146\157\162\155", $od) || !$this->is_form_enabled)) {
            goto Sg;
        }
        return array();
        Sg:
        $od = MoUtility::mo_sanitize_array($od);
        foreach (array_filter($od["\147\162\x61\166\x69\164\x79\x5f\146\x6f\x72\x6d"]["\146\x6f\x72\x6d"]) as $j1 => $no) {
            $lK = GFAPI::get_form($no);
            $wV = isset($od["\147\x72\141\x76\x69\x74\x79\137\146\x6f\x72\x6d"]["\145\x6d\141\x69\154\x6b\x65\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\x67\x72\x61\166\x69\x74\171\x5f\x66\157\162\155"]["\145\x6d\x61\151\x6c\153\145\171"][$j1])) : '';
            $Y0 = isset($od["\147\x72\141\x76\151\x74\x79\x5f\x66\x6f\162\x6d"]["\x70\x68\157\x6e\145\x6b\145\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\x67\162\x61\x76\x69\x74\x79\x5f\x66\x6f\x72\155"]["\160\150\x6f\156\x65\153\x65\171"][$j1])) : '';
            $Qk[sanitize_text_field($no)] = array("\x65\x6d\x61\151\154\153\145\171" => $aw($lK["\146\151\x65\154\144\163"], $wV, "\107\106\137\x46\151\145\154\144\137\x45\x6d\x61\151\x6c"), "\x70\x68\157\x6e\x65\153\x65\x79" => $aw($lK["\146\151\145\154\x64\x73"], $Y0, "\107\x46\x5f\x46\151\145\x6c\144\x5f\120\150\157\156\x65"), "\166\145\162\151\146\171\113\145\171" => isset($od["\147\x72\x61\x76\151\x74\171\137\x66\x6f\162\155"]["\166\145\162\x69\146\171\x4b\145\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\147\162\141\166\x69\164\171\137\x66\157\x72\155"]["\x76\x65\162\151\146\x79\113\x65\171"][$j1])) : '', "\x70\150\157\156\x65\137\163\x68\x6f\x77" => isset($od["\x67\162\x61\x76\151\164\x79\137\x66\157\x72\155"]["\160\x68\157\x6e\x65\x6b\145\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\147\x72\141\166\151\164\x79\137\x66\157\x72\x6d"]["\160\x68\x6f\156\x65\153\x65\x79"][$j1])) : '', "\x65\x6d\x61\151\x6c\137\x73\150\157\x77" => isset($od["\147\162\141\x76\x69\x74\171\x5f\146\157\162\155"]["\145\155\x61\151\x6c\x6b\x65\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\147\162\x61\x76\x69\x74\171\x5f\146\157\162\x6d"]["\145\155\141\x69\x6c\153\145\171"][$j1])) : '', "\x76\x65\162\x69\146\171\x5f\x73\150\x6f\167" => isset($od["\x67\162\x61\166\151\x74\x79\137\x66\157\x72\155"]["\166\x65\x72\x69\x66\x79\113\x65\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\147\x72\x61\x76\x69\164\x79\137\x66\x6f\162\x6d"]["\x76\145\162\151\x66\x79\x4b\x65\x79"][$j1])) : '');
            I8:
        }
        sg:
        return $Qk;
    }
    private function isEmailOrPhoneField($SD, $xs)
    {
        return $this->otp_type === $this->type_phone_tag && $SD->id === $xs["\160\150\x6f\x6e\145\153\x65\171"] || $this->otp_type === $this->type_email_tag && $SD->id === $xs["\x65\155\x61\x69\x6c\153\145\171"];
    }
}
Jz:
