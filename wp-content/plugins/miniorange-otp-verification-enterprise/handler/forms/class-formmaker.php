<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\x50\x41\x54\110")) {
    goto CC;
}
exit;
CC:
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
if (class_exists("\x46\157\x72\155\115\141\153\145\x72")) {
    goto QL;
}
class FormMaker extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::FORM_MAKER;
        $this->type_phone_tag = "\155\157\x5f\x66\157\x72\155\137\x6d\x61\153\x65\162\137\160\x68\x6f\x6e\x65\137\x65\156\141\x62\x6c\145";
        $this->type_email_tag = "\x6d\157\x5f\x66\157\x72\x6d\137\x6d\141\153\145\162\x5f\145\155\x61\x69\x6c\x5f\x65\156\141\142\154\x65";
        $this->form_name = mo_("\x46\x6f\x72\x6d\x20\x4d\x61\x6b\x65\162\40\x46\x6f\162\x6d");
        $this->form_key = "\x46\x4f\x52\115\x5f\115\x41\113\105\122";
        $this->is_form_enabled = get_mo_option("\146\x6f\162\155\155\141\x6b\145\x72\x5f\x65\156\x61\x62\154\145");
        $this->otp_type = get_mo_option("\146\157\x72\x6d\x6d\x61\x6b\x65\x72\x5f\145\156\141\x62\154\x65\x5f\164\171\x70\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\x66\157\162\x6d\155\141\x6b\145\x72\137\x6f\164\160\x5f\x65\156\141\x62\154\145\144"));
        $this->button_text = get_mo_option("\x66\157\162\x6d\x6d\x61\x6b\x65\162\137\x62\x75\x74\x74\157\x6e\137\164\145\x78\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x43\x6c\x69\143\x6b\40\110\x65\x72\x65\40\x74\157\40\163\x65\x6e\144\40\x4f\124\x50");
        $this->form_documents = MoFormDocs::FORMMAKER;
        parent::__construct();
        if (!$this->is_form_enabled) {
            goto c9;
        }
        add_action("\x77\160\x5f\145\x6e\x71\165\x65\x75\x65\137\163\143\x72\151\160\x74\x73", array($this, "\x72\145\147\151\x73\x74\x65\x72\x5f\x66\155\x5f\142\x75\x74\164\157\x6e\x5f\x73\143\x72\x69\x70\x74"));
        c9:
    }
    public function handle_form()
    {
        $this->routeData();
    }
    private function routeData()
    {
        if (array_key_exists("\155\157\137\146\x72\x6d\137\157\160\x74\151\x6f\x6e", $_GET)) {
            goto ES;
        }
        return;
        ES:
        if (check_ajax_referer($this->nonce, "\x73\145\x63\165\162\151\x74\x79", false)) {
            goto X7;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        X7:
        $XJ = isset($_GET["\x6d\x6f\137\146\x72\155\x5f\157\160\x74\x69\x6f\156"]) ? sanitize_text_field(wp_unslash($_GET["\155\x6f\x5f\x66\x72\x6d\x5f\x6f\x70\x74\151\x6f\x6e"])) : '';
        $od = MoUtility::mo_sanitize_array($_POST);
        switch (trim($XJ)) {
            case "\155\151\x6e\151\157\x72\141\x6e\x67\x65\55\x66\155\55\x61\152\x61\170\x2d\166\145\162\x69\146\171":
                $this->mo_send_otp_fm_ajax_verify($od);
                goto tW;
            case "\x6d\x69\156\x69\157\x72\141\156\147\145\x2d\146\155\55\166\x65\x72\x69\146\171\x2d\143\x6f\x64\x65":
                $this->mo_validate_otp($od);
                goto tW;
        }
        LN:
        tW:
    }
    private function mo_validate_otp($post)
    {
        $this->validate_challenge($this->get_verification_type(), null, sanitize_text_field($post["\x6f\x74\160\x5f\x74\x6f\x6b\145\156"]));
    }
    private function mo_send_otp_fm_ajax_verify($od)
    {
        if ($this->otp_type === $this->type_phone_tag) {
            goto mS;
        }
        $this->mo_send_fm_ajax_otp_to_email($od);
        goto gA;
        mS:
        $this->mo_send_fm_ajax_otp_to_phone($od);
        gA:
    }
    private function mo_send_fm_ajax_otp_to_phone($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\x65\x72\137\x70\x68\x6f\x6e\145", $od)) {
            goto yb;
        }
        $this->sendOTP(trim($od["\165\163\145\162\x5f\160\x68\157\156\145"]), null, trim($od["\165\163\x65\x72\137\160\x68\x6f\156\145"]), VerificationType::PHONE);
        goto Aj;
        yb:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        Aj:
    }
    private function mo_send_fm_ajax_otp_to_email($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\162\x5f\145\155\141\151\154", $od)) {
            goto dM;
        }
        $this->sendOTP($od["\x75\x73\x65\162\x5f\145\155\x61\151\154"], $od["\x75\163\145\x72\137\145\155\141\151\154"], null, VerificationType::EMAIL);
        goto eq;
        dM:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        eq:
    }
    private function checkPhoneOrEmailIntegrity($rd)
    {
        if ($this->get_verification_type() === VerificationType::PHONE) {
            goto Sj;
        }
        return SessionUtils::is_email_verified_match($this->form_session_var, $rd);
        goto sX;
        Sj:
        return SessionUtils::is_phone_verified_match($this->form_session_var, $rd);
        sX:
    }
    private function sendOTP($hp, $G6, $VS, $CY)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (VerificationType::PHONE === $CY) {
            goto i4;
        }
        SessionUtils::add_email_verified($this->form_session_var, $hp);
        goto me;
        i4:
        SessionUtils::add_phone_verified($this->form_session_var, $hp);
        me:
        $this->send_challenge('', $G6, null, $VS, $CY);
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto kt;
        }
        return;
        kt:
        wp_send_json(MoUtility::create_json(MoUtility::get_invalid_otp_method(), MoConstants::ERROR_JSON_TYPE));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $Uq = !empty(sanitize_text_field(wp_unslash($_POST["\x73\165\x62\137\x66\151\x65\154\144"]))) ? sanitize_text_field(wp_unslash($_POST["\x73\x75\142\x5f\x66\x69\145\154\x64"])) : '';
        if ($this->checkPhoneOrEmailIntegrity(sanitize_text_field($Uq))) {
            goto Rj;
        }
        if ($this->otp_type === $this->type_phone_tag) {
            goto hp;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        goto r9;
        Rj:
        $this->unset_otp_session_variables();
        wp_send_json(MoUtility::create_json(self::VALIDATED, MoConstants::SUCCESS_JSON_TYPE));
        goto r9;
        hp:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        r9:
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->get_verification_type() === VerificationType::PHONE)) {
            goto VK;
        }
        array_push($hG, $this->phone_form_id);
        VK:
        return $hG;
    }
    public function register_fm_button_script()
    {
        wp_register_script("\x66\x6d\x6f\164\160\x62\x75\x74\x74\x6f\156\163\x63\162\151\160\x74", MOV_URL . "\151\x6e\143\x6c\x75\144\x65\163\57\152\163\x2f\146\x6f\x72\155\155\x61\153\145\x72\x2e\x6d\x69\156\56\x6a\x73", array("\152\161\165\145\x72\171"), MOV_VERSION, true);
        wp_localize_script("\x66\155\x6f\164\x70\x62\x75\x74\x74\x6f\x6e\163\x63\162\x69\160\x74", "\x6d\x6f\x66\155\x76\x61\x72", array("\163\151\164\x65\125\x52\114" => site_url(), "\157\164\160\x54\x79\x70\145" => $this->otp_type, "\146\157\x72\155\x44\x65\164\x61\x69\154\163" => $this->form_details, "\156\157\x6e\143\x65" => wp_create_nonce($this->nonce), "\142\165\x74\164\x6f\156\x74\145\170\x74" => mo_($this->button_text), "\x69\x6d\147\125\x52\x4c" => MOV_URL . "\x69\x6e\x63\x6c\165\x64\x65\x73\x2f\x69\x6d\141\x67\145\x73\x2f\x6c\x6f\x61\x64\145\162\56\147\151\x66"));
        wp_enqueue_script("\146\155\157\x74\160\x62\165\164\x74\157\156\x73\143\x72\151\160\164");
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\x61\156\x61\x67\x65\x5f\x6f\160\x74\151\x6f\156\x73") || !check_admin_referer($this->admin_nonce))) {
            goto UD;
        }
        return;
        UD:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        $this->otp_type = $this->sanitize_form_post("\146\155\x5f\x65\x6e\x61\142\154\145\137\x74\171\160\x65");
        $this->is_form_enabled = $this->sanitize_form_post("\146\x6d\x5f\145\x6e\x61\142\154\x65");
        $this->button_text = $this->sanitize_form_post("\146\x6d\137\x62\x75\x74\164\157\156\x5f\164\x65\170\164");
        if (!$this->basic_validation_check(BaseMessages::FORMMAKER_CHOOSE)) {
            goto EN;
        }
        update_mo_option("\146\x6f\x72\155\155\x61\153\145\162\x5f\145\156\141\142\154\x65", $this->is_form_enabled);
        update_mo_option("\146\157\x72\155\155\141\x6b\x65\162\x5f\x65\156\141\142\154\145\x5f\x74\171\x70\145", $this->otp_type);
        update_mo_option("\x66\x6f\162\155\155\x61\x6b\145\162\137\157\164\160\x5f\145\x6e\x61\x62\x6c\x65\144", maybe_serialize($this->form_details));
        update_mo_option("\146\x6f\x72\x6d\x6d\141\153\x65\162\x5f\142\x75\x74\x74\157\x6e\137\x74\145\170\164", $this->button_text);
        EN:
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\x66\157\162\x6d\x6d\141\153\x65\x72\x5f\x66\x6f\162\155", $od)) {
            goto WD;
        }
        return array();
        WD:
        $QY = isset($od["\146\x6f\x72\x6d\x6d\141\153\x65\162\137\146\x6f\x72\155"]["\x66\x6f\x72\155"]) ? MoUtility::mo_sanitize_array(wp_unslash($od["\146\x6f\x72\x6d\155\141\x6b\145\162\x5f\146\x6f\x72\x6d"]["\146\x6f\162\155"])) : '';
        foreach (array_filter($QY) as $j1 => $no) {
            $no = sanitize_text_field($no);
            $form[$no] = array("\x65\155\x61\x69\x6c\153\x65\171" => isset($od["\146\157\x72\155\155\x61\153\x65\x72\x5f\x66\157\162\x6d"]["\145\155\x61\151\x6c\153\x65\x79"][$j1]) ? $this->mo_get_efield_id(sanitize_text_field(wp_unslash($od["\x66\x6f\162\x6d\x6d\x61\x6b\x65\x72\137\146\x6f\x72\x6d"]["\x65\155\x61\151\154\153\145\171"][$j1])), $no) : '', "\x70\150\x6f\156\145\153\145\x79" => isset($od["\146\x6f\162\155\x6d\x61\x6b\x65\x72\137\x66\x6f\x72\x6d"]["\x70\x68\157\156\x65\153\x65\x79"][$j1]) ? $this->mo_get_efield_id(sanitize_text_field(wp_unslash($od["\146\157\162\155\x6d\x61\x6b\x65\162\137\x66\157\162\155"]["\x70\x68\157\x6e\x65\153\145\171"][$j1])), $no) : '', "\166\x65\x72\151\146\171\113\x65\x79" => isset($od["\146\157\162\155\155\x61\153\x65\162\137\x66\157\x72\155"]["\166\145\162\151\x66\171\x4b\x65\x79"][$j1]) ? $this->mo_get_efield_id(sanitize_text_field(wp_unslash($od["\146\x6f\x72\x6d\x6d\x61\x6b\145\162\137\146\x6f\162\x6d"]["\x76\145\162\x69\146\x79\x4b\x65\x79"][$j1])), $no) : '', "\x70\150\157\x6e\x65\137\x73\150\157\167" => isset($od["\x66\157\162\155\155\141\153\x65\162\x5f\x66\157\x72\x6d"]["\160\x68\x6f\156\x65\x6b\145\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\146\157\162\155\x6d\x61\153\145\x72\137\146\x6f\162\x6d"]["\x70\x68\x6f\x6e\x65\x6b\x65\x79"][$j1])) : '', "\x65\x6d\x61\151\154\x5f\163\150\x6f\167" => isset($od["\x66\x6f\162\155\155\x61\x6b\x65\162\x5f\x66\x6f\x72\155"]["\x65\155\x61\x69\154\x6b\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\146\x6f\162\x6d\x6d\x61\x6b\145\162\137\146\x6f\162\x6d"]["\x65\x6d\x61\151\x6c\153\x65\171"][$j1])) : '', "\166\145\162\151\x66\x79\137\x73\150\157\167" => isset($od["\x66\x6f\162\x6d\155\141\x6b\145\x72\x5f\x66\157\x72\155"]["\x76\x65\x72\x69\146\171\113\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\146\157\162\x6d\155\x61\153\145\162\x5f\x66\157\x72\x6d"]["\x76\145\162\151\x66\171\113\x65\171"][$j1])) : '');
            r4:
        }
        QZ:
        return $form;
    }
    private function mo_get_efield_id($ga, $form)
    {
        global $wpdb;
        $f5 = $wpdb->get_row($wpdb->prepare("\123\105\114\105\x43\124\40\52\40\106\x52\117\115\x20{$wpdb->prefix}\146\157\162\155\155\x61\x6b\x65\162\40\x77\150\145\x72\145\x20\140\x69\144\x60\x20\75\x20\45\x73", array($form)));
        if (!MoUtility::is_blank($f5)) {
            goto FY;
        }
        return '';
        FY:
        $GK = explode("\x2a\x3a\52\x6e\145\167\137\146\151\145\x6c\144\52\72\x2a", $f5->form_fields);
        $TN = array();
        $mV = array();
        $zI = array();
        foreach ($GK as $SD) {
            $Q7 = explode("\x2a\x3a\52\x69\144\x2a\x3a\x2a", $SD);
            if (MoUtility::is_blank($Q7)) {
                goto lU;
            }
            array_push($TN, $Q7[0]);
            if (!array_key_exists(1, $Q7)) {
                goto RZ;
            }
            $Q7 = explode("\52\x3a\x2a\164\x79\160\x65\52\72\x2a", $Q7[1]);
            array_push($mV, $Q7[0]);
            $Q7 = explode("\52\72\x2a\167\137\146\151\145\x6c\x64\x5f\x6c\x61\x62\145\154\52\72\x2a", $Q7[1]);
            RZ:
            array_push($zI, $Q7[0]);
            lU:
            qX:
        }
        VJ:
        $j1 = array_search($ga, $zI, true);
        return "\x23\x77\144\146\157\x72\155\137" . $TN[$j1] . "\137\145\x6c\145\x6d\x65\156\164" . $form;
    }
}
QL:
