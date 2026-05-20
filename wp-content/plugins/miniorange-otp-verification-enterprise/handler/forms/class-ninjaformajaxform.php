<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\x50\x41\124\110")) {
    goto iP;
}
exit;
iP:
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
if (class_exists("\x4e\x69\156\152\141\x46\157\x72\x6d\101\152\141\170\106\x6f\162\x6d")) {
    goto WF;
}
class NinjaFormAjaxForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::NINJA_FORM_AJAX;
        $this->type_phone_tag = "\155\157\137\156\x69\156\x6a\141\x5f\146\157\162\155\x5f\x70\150\157\156\x65\137\x65\x6e\x61\142\154\x65";
        $this->type_email_tag = "\x6d\x6f\x5f\x6e\151\156\152\141\137\x66\x6f\162\155\137\145\x6d\141\x69\154\x5f\x65\156\x61\142\x6c\145";
        $this->type_both_tag = "\x6d\157\x5f\156\x69\156\152\x61\137\x66\157\x72\x6d\x5f\142\157\x74\150\137\x65\156\x61\142\x6c\x65";
        $this->form_key = "\116\x49\x4e\112\x41\x5f\x46\117\122\x4d\x5f\101\112\x41\x58";
        $this->form_name = mo_("\116\151\156\x6a\x61\x20\106\x6f\162\x6d\x73\x20\x28\40\101\142\157\x76\x65\x20\166\145\162\x73\151\157\x6e\40\x33\56\60\40\x29");
        $this->is_form_enabled = get_mo_option("\156\x6a\x61\137\x65\156\x61\x62\154\145");
        $this->button_text = get_mo_option("\156\x6a\141\x5f\x62\x75\164\x74\157\x6e\137\164\x65\170\164");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\103\x6c\151\143\153\40\x48\x65\162\x65\40\164\157\40\163\x65\156\x64\40\117\x54\120");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::NINJA_FORMS_AJAX_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\156\151\x6e\152\141\137\x66\x6f\162\155\x5f\x65\x6e\x61\x62\154\145\137\164\x79\160\145");
        $this->form_details = maybe_unserialize(get_mo_option("\x6e\151\x6e\152\x61\x5f\146\157\x72\155\x5f\x6f\x74\x70\137\x65\x6e\x61\x62\154\x65\x64"));
        if (!empty($this->form_details)) {
            goto Al;
        }
        return;
        Al:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\151\x6e\160\x75\x74\133\x69\144\x3d\x6e\x66\55\146\x69\145\154\144\x2d" . $no["\160\x68\157\156\x65\153\145\171"] . "\x5d");
            Qv:
        }
        No:
        add_action("\x6e\151\x6e\152\x61\x5f\x66\x6f\x72\155\163\x5f\141\x66\164\x65\162\x5f\x66\157\162\x6d\137\144\x69\x73\x70\x6c\141\171", array($this, "\x65\x6e\161\x75\x65\x75\145\137\156\x6a\x5f\146\x6f\162\155\137\163\143\162\151\x70\x74"), 99, 1);
        add_filter("\x6e\x69\156\x6a\141\x5f\x66\x6f\x72\155\x73\137\x73\165\142\x6d\x69\164\137\x64\x61\x74\141", array($this, "\x6d\x6f\137\x68\x61\156\x64\154\145\137\156\152\x5f\x61\152\x61\x78\x5f\x66\157\162\x6d\137\163\x75\x62\x6d\x69\164"), 99, 1);
        $CY = $this->get_verification_type();
        $this->routeData();
    }
    private function routeData()
    {
        if (array_key_exists("\x6e\x69\156\152\x61\x5f\146\x6f\x72\x6d\x5f\x6f\160\164\x69\x6f\156", $_GET)) {
            goto dF;
        }
        return;
        dF:
        if (check_ajax_referer($this->nonce, "\x73\x65\143\x75\162\151\x74\x79", false)) {
            goto Vg;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        Vg:
        $od = MoUtility::mo_sanitize_array($_POST);
        switch (trim(sanitize_text_field(wp_unslash($_GET["\156\x69\x6e\x6a\x61\x5f\x66\157\162\x6d\137\x6f\160\164\151\157\156"])))) {
            case "\155\151\156\x69\157\162\141\x6e\147\x65\x2d\156\x6a\55\x61\152\x61\170\55\x76\145\162\x69\146\x79":
                $this->mo_send_otp_nj_ajax_verify($od);
                goto HX;
        }
        pt:
        HX:
    }
    public function enqueue_nj_form_script($BV)
    {
        if (!array_key_exists($BV, $this->form_details)) {
            goto bL;
        }
        $lK = $this->form_details[$BV];
        $r0 = array_keys($this->form_details);
        wp_register_script("\156\152\x73\143\162\151\x70\x74", MOV_URL . "\151\156\x63\x6c\165\144\145\163\x2f\x6a\163\57\156\151\156\152\141\x66\157\x72\155\141\x6a\141\x78\56\155\151\156\x2e\152\x73", array("\x6a\x71\165\145\x72\171"), MOV_VERSION, true);
        wp_localize_script("\x6e\152\163\143\x72\x69\x70\164", "\155\157\156\x69\156\x6a\x61\166\x61\162\163", array("\151\x6d\147\125\x52\x4c" => MOV_URL . "\151\x6e\143\x6c\x75\144\145\x73\x2f\x69\155\141\147\x65\163\x2f\x6c\157\141\144\x65\162\56\x67\x69\146", "\163\x69\x74\145\125\122\x4c" => site_url(), "\x6f\164\160\x54\x79\160\145" => $this->otp_type === $this->type_phone_tag ? VerificationType::PHONE : VerificationType::EMAIL, "\x66\157\162\x6d\x73" => $this->form_details, "\156\157\x6e\x63\145" => wp_create_nonce($this->nonce), "\146\x6f\x72\155\113\145\171\x56\141\x6c\x73" => $r0, "\x62\x75\164\164\x6f\x6e\x74\145\x78\x74" => mo_($this->button_text), "\x66\157\x72\155\111\144" => $BV));
        wp_enqueue_script("\x6e\x6a\163\143\162\151\160\x74");
        bL:
        return $BV;
    }
    public function mo_handle_nj_ajax_form_submit($od)
    {
        if (array_key_exists($od["\x69\x64"], $this->form_details)) {
            goto iC;
        }
        return $od;
        iC:
        $lK = $this->form_details[$od["\151\144"]];
        $od = $this->checkIfOtpVerificationStarted($lK, $od);
        if (!isset($od["\145\x72\x72\157\162\x73"]["\146\x69\145\154\144\x73"])) {
            goto Nq;
        }
        return $od;
        Nq:
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto Du;
        }
        $od = $this->processEmail($lK, $od);
        Du:
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto iW;
        }
        $od = $this->processPhone($lK, $od);
        iW:
        if (isset($od["\145\x72\x72\x6f\162\x73"]["\x66\x69\145\x6c\x64\163"])) {
            goto DX;
        }
        $od = $this->processOTPEntered($od, $lK);
        DX:
        return $od;
    }
    private function processOTPEntered($od, $lK)
    {
        $Xg = $lK["\166\x65\162\151\146\x79\113\145\x79"];
        $CY = $this->get_verification_type();
        $this->validate_challenge($CY, null, $od["\x66\151\x65\154\x64\163"][$Xg]["\166\x61\x6c\x75\145"]);
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $CY)) {
            goto bW;
        }
        $this->unset_otp_session_variables();
        goto PH;
        bW:
        $od["\x65\x72\162\x6f\162\x73"]["\x66\151\x65\x6c\144\x73"][$Xg] = MoUtility::get_invalid_otp_method();
        PH:
        return $od;
    }
    private function checkIfOtpVerificationStarted($lK, $od)
    {
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto UX;
        }
        return $od;
        UX:
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto yv;
        }
        $od["\x65\162\x72\x6f\x72\163"]["\x66\151\x65\154\144\163"][$lK["\x70\x68\x6f\156\145\153\x65\171"]] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        goto eA;
        yv:
        $od["\145\x72\162\157\162\163"]["\146\x69\145\154\144\x73"][$lK["\145\x6d\141\x69\154\153\x65\171"]] = MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE);
        eA:
        return $od;
    }
    private function processEmail($lK, $od)
    {
        $W5 = $lK["\145\x6d\x61\x69\154\x6b\145\171"];
        if (SessionUtils::is_email_verified_match($this->form_session_var, $od["\x66\x69\x65\x6c\144\x73"][$W5]["\166\141\154\x75\145"])) {
            goto st;
        }
        $od["\x65\162\x72\157\x72\x73"]["\146\x69\x65\x6c\x64\163"][$W5] = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        st:
        return $od;
    }
    private function processPhone($lK, $od)
    {
        $W5 = $lK["\160\150\x6f\156\x65\x6b\x65\171"];
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\146\x69\x65\x6c\x64\x73"][$W5]["\x76\x61\x6c\165\x65"])) {
            goto tl;
        }
        $od["\145\x72\162\x6f\162\x73"]["\146\x69\145\154\x64\163"][$W5] = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        tl:
        return $od;
    }
    private function mo_send_otp_nj_ajax_verify($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto zc;
        }
        $this->mo_send_nj_ajax_otp_to_email($od);
        goto yR;
        zc:
        $this->mo_send_nj_ajax_otp_to_phone($od);
        yR:
    }
    private function mo_send_nj_ajax_otp_to_phone($od)
    {
        if (!array_key_exists("\x75\163\x65\162\x5f\x70\150\157\156\x65", $od) || !isset($od["\165\163\x65\x72\x5f\160\150\x6f\156\x65"])) {
            goto xV;
        }
        $this->setSessionAndStartOTPVerification(trim($od["\x75\x73\x65\x72\137\160\150\x6f\x6e\x65"]), null, trim($od["\x75\163\x65\162\x5f\160\x68\157\156\145"]), VerificationType::PHONE);
        goto Xz;
        xV:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        Xz:
    }
    private function mo_send_nj_ajax_otp_to_email($od)
    {
        if (!array_key_exists("\x75\163\145\162\x5f\145\x6d\x61\151\x6c", $od) || !isset($od["\x75\x73\145\162\x5f\145\155\x61\151\x6c"])) {
            goto qy;
        }
        $this->setSessionAndStartOTPVerification($od["\x75\x73\x65\162\x5f\x65\x6d\141\x69\x6c"], $od["\165\x73\145\x72\137\x65\155\141\151\x6c"], null, VerificationType::EMAIL);
        goto d6;
        qy:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        d6:
    }
    private function setSessionAndStartOTPVerification($hp, $G6, $VG, $CY)
    {
        if (VerificationType::PHONE === $CY) {
            goto fI;
        }
        SessionUtils::add_email_verified($this->form_session_var, $hp);
        goto sC;
        fI:
        SessionUtils::add_phone_verified($this->form_session_var, $hp);
        sC:
        $this->send_challenge('', $G6, null, $VG, $CY);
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
            goto P3;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        P3:
        return $hG;
    }
    private function getFieldId($Cx, $od)
    {
        global $wpdb;
        if (!("\145\x6d\x61\151\x6c" === $od)) {
            goto Wl;
        }
        return $wpdb->get_var($wpdb->prepare("\x53\x45\114\105\x43\x54\40\x69\144\40\x46\x52\117\x4d\40{$wpdb->prefix}\x6e\146\x33\137\146\151\x65\154\x64\163\40\x77\x68\x65\162\145\x20\140\160\141\162\145\x6e\x74\x5f\151\144\x60\x3d\40\x25\x64\x20\x61\156\x64\40\40\140\x6b\145\x79\140\x20\x3d\40\x25\163", array($Cx, $od)));
        Wl:
        return $wpdb->get_var($wpdb->prepare("\123\105\x4c\x45\103\124\x20\x69\x64\x20\x46\x52\x4f\x4d\x20{$wpdb->prefix}\156\x66\x33\137\146\x69\145\x6c\x64\163\40\167\150\x65\162\145\x20\x60\x6b\x65\x79\140\40\75\40\45\163", array($od)));
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto kj;
        }
        return;
        kj:
        if (!(isset($_POST["\155\157\137\143\165\x73\x74\x6f\x6d\145\162\137\166\x61\154\151\144\x61\x74\151\x6f\156\x5f\x6e\x69\156\152\141\137\146\157\162\x6d\x5f\x65\x6e\x61\x62\x6c\145"]) || !current_user_can("\x6d\141\156\141\147\145\x5f\157\160\x74\151\x6f\x6e\163") || !check_admin_referer($this->admin_nonce))) {
            goto Pp;
        }
        return;
        Pp:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->form_details = !empty($form) ? $form : '';
        $this->otp_type = $this->sanitize_form_post("\156\152\141\137\x65\x6e\141\x62\154\x65\x5f\164\x79\160\145");
        $this->is_form_enabled = $this->sanitize_form_post("\x6e\152\x61\x5f\145\156\141\142\x6c\x65");
        $this->button_text = $this->sanitize_form_post("\x6e\x6a\141\x5f\x62\x75\x74\164\x6f\x6e\x5f\164\x65\170\164");
        update_mo_option("\x6e\x69\156\152\x61\137\146\x6f\x72\x6d\137\x65\x6e\x61\x62\x6c\145", 0);
        update_mo_option("\156\x6a\141\137\145\x6e\x61\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\156\x69\156\152\141\137\x66\157\x72\155\137\145\x6e\x61\142\x6c\145\137\x74\171\x70\x65", $this->otp_type);
        update_mo_option("\156\151\156\x6a\141\x5f\x66\157\x72\155\137\157\x74\x70\x5f\145\x6e\141\x62\154\145\x64", maybe_serialize($this->form_details));
        update_mo_option("\x6e\x6a\141\x5f\x62\165\164\164\x6f\x6e\137\164\145\x78\x74", $this->button_text);
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\x6e\151\156\152\x61\x5f\141\152\141\x78\x5f\146\x6f\x72\x6d", $od)) {
            goto pz;
        }
        return array();
        pz:
        foreach (array_filter($od["\156\x69\x6e\x6a\141\x5f\141\x6a\x61\x78\x5f\146\157\162\x6d"]["\x66\157\x72\155"]) as $j1 => $no) {
            $form[sanitize_text_field($no)] = array("\145\x6d\x61\x69\x6c\153\145\171" => $this->getFieldId(sanitize_text_field($no), sanitize_text_field($od["\156\x69\x6e\x6a\x61\x5f\x61\x6a\x61\x78\x5f\146\157\162\155"]["\x65\x6d\141\151\x6c\x6b\x65\x79"][$j1])), "\160\x68\157\156\x65\x6b\x65\171" => $this->getFieldId($no, $od["\x6e\151\x6e\x6a\141\x5f\x61\152\x61\170\137\146\157\x72\x6d"]["\x70\150\157\156\145\x6b\x65\171"][$j1]), "\166\145\162\151\x66\171\113\x65\x79" => $this->getFieldId(sanitize_text_field($no), sanitize_text_field($od["\156\151\156\x6a\141\137\x61\x6a\141\x78\137\x66\x6f\162\x6d"]["\x76\145\162\151\146\x79\x4b\x65\171"][$j1])), "\160\150\x6f\x6e\x65\x5f\163\150\x6f\x77" => sanitize_text_field($od["\x6e\x69\156\x6a\141\137\x61\152\141\x78\137\146\157\162\x6d"]["\160\150\x6f\156\x65\153\x65\171"][$j1]), "\145\155\141\151\154\x5f\163\x68\x6f\x77" => sanitize_text_field($od["\156\x69\x6e\x6a\141\137\141\152\x61\170\x5f\x66\x6f\x72\x6d"]["\x65\x6d\x61\x69\x6c\x6b\x65\x79"][$j1]), "\166\x65\x72\x69\146\x79\137\163\x68\x6f\167" => sanitize_text_field($od["\156\x69\156\x6a\x61\x5f\x61\x6a\141\170\137\x66\157\x72\x6d"]["\166\145\162\151\x66\171\x4b\x65\x79"][$j1]));
            yh:
        }
        Rw:
        return $form;
    }
}
WF:
