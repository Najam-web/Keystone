<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\x50\101\124\110")) {
    goto Xw;
}
exit;
Xw:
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
if (class_exists("\x4d\x6f\127\123\106\157\162\x6d\163")) {
    goto CR;
}
class MoWSForms extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::MO_WS_FORMS;
        $this->phone_form_id = array();
        $this->form_key = "\115\117\137\127\123\137\106\x4f\x52\x4d\123";
        $this->type_phone_tag = "\x6d\x6f\137\x77\163\x66\x6f\x72\155\137\160\x68\x6f\x6e\145\137\145\x6e\x61\142\x6c\x65";
        $this->type_email_tag = "\155\157\x5f\167\163\x66\x6f\x72\155\x5f\x65\155\x61\151\x6c\137\x65\156\141\x62\154\x65";
        $this->form_name = mo_("\127\123\40\x46\157\162\x6d\40\55\x20\103\157\x6e\164\141\143\x74\x20\x46\157\x72\155\x73");
        $this->is_form_enabled = get_mo_option("\x6d\157\x5f\x77\x73\146\x6f\162\155\163\137\x65\156\x61\142\x6c\x65");
        $this->button_text = get_mo_option("\167\x73\146\157\x72\155\163\x5f\163\x65\x6e\x64\157\x74\x70\x5f\x62\165\164\164\157\156\137\164\145\170\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : mo_("\x53\x65\x6e\x64\x20\x4f\x54\120");
        $this->generate_otp_action = "\155\x6f\x2d\167\x73\146\x6f\x72\x6d\x2d\163\145\x6e\144\55\x6f\x74\160";
        $this->form_documents = MoFormDocs::WS_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x6d\x6f\137\167\163\x66\157\x72\x6d\163\137\x65\156\141\142\x6c\145\x5f\x74\171\160\x65");
        $this->form_details = maybe_unserialize(get_mo_option("\x6d\x6f\137\167\x73\x66\x6f\x72\x6d\x5f\146\x6f\x72\155\x73"));
        if (!empty($this->form_details)) {
            goto ij;
        }
        return;
        ij:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto ny;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\43\167\163\146\55" . $j1 . "\55\146\151\x65\x6c\144\55" . $no["\160\150\x6f\x6e\x65\x6b\x65\171"]);
            b0:
        }
        so:
        ny:
        add_action("\x77\160\137\x65\x6e\161\165\145\165\x65\x5f\x73\x63\x72\x69\x70\x74\163", array($this, "\155\x6f\137\145\x6e\x71\165\145\165\145\137\x77\x73\x66\157\162\155\x73"));
        add_action("\167\160\137\x61\152\x61\x78\x5f{$this->generate_otp_action}", array($this, "\x6d\x6f\x5f\163\145\x6e\x64\x5f\157\x74\x70"));
        add_action("\167\160\x5f\x61\x6a\141\170\137\x6e\157\160\x72\x69\166\137{$this->generate_otp_action}", array($this, "\155\x6f\x5f\x73\145\x6e\x64\x5f\x6f\x74\160"));
        add_filter("\x77\163\x66\x5f\163\165\142\x6d\x69\164\137\146\151\x65\x6c\x64\137\x76\141\154\151\144\141\x74\x65", array($this, "\x70\x72\x6f\143\145\163\163\137\x66\157\162\x6d\137\x61\x6e\144\137\166\141\x6c\151\x64\141\x74\145\x5f\x6f\x74\160"), 1, 6);
    }
    public function mo_enqueue_wsforms()
    {
        wp_register_script("\155\157\167\163\x66\157\x72\x6d\163", MOV_URL . "\x69\156\143\x6c\x75\144\x65\163\57\x6a\x73\x2f\x6d\157\x77\163\x66\157\x72\155\x73\56\155\151\156\x2e\152\163", array("\x6a\x71\x75\145\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\x77\x73\146\x6f\x72\155\163", "\155\157\x77\x73\x66\157\162\155\x73", array("\x73\151\164\145\125\122\x4c" => wp_ajax_url(), "\157\x74\160\124\x79\160\x65" => $this->ajax_processing_fields(), "\x66\x6f\162\x6d\x44\x65\164\141\151\x6c\163" => $this->form_details, "\142\165\164\x74\157\156\x74\145\170\x74" => $this->button_text, "\156\x6f\x6e\x63\145" => wp_create_nonce($this->nonce), "\156\x6f\156\143\x65\x4b\145\171" => wp_create_nonce($this->nonce_key), "\141\x63\164\151\157\156" => $this->generate_otp_action));
        wp_enqueue_script("\x6d\x6f\167\x73\146\157\162\155\x73");
    }
    public function mo_send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto IZ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        IZ:
        $aF = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        if ($this->otp_type === $this->type_phone_tag) {
            goto Zv;
        }
        $this->process_email_and_send_otp($aF);
        goto Ni;
        Zv:
        $this->process_phone_and_send_otp($aF);
        Ni:
    }
    private function process_phone_and_send_otp($od)
    {
        if (!MoUtility::sanitize_check("\165\x73\x65\x72\137\160\x68\x6f\156\x65", $od)) {
            goto jW;
        }
        $uv = sanitize_text_field($od["\165\x73\x65\162\137\160\x68\x6f\x6e\145"]);
        SessionUtils::add_phone_verified($this->form_session_var, $uv);
        $this->send_challenge('', null, null, $uv, VerificationType::PHONE);
        goto Bv;
        jW:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        Bv:
    }
    private function process_email_and_send_otp($od)
    {
        if (!MoUtility::sanitize_check("\x75\x73\145\162\137\145\155\141\151\154", $od)) {
            goto lP;
        }
        $G6 = sanitize_text_field($od["\x75\x73\x65\x72\x5f\x65\155\x61\x69\x6c"]);
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge('', $G6, null, null, VerificationType::EMAIL);
        goto Mw;
        lP:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        Mw:
    }
    public function process_form_and_validate_otp($errors, $W5, $rv, $MK, $Bf, $ak)
    {
        $aF = MoUtility::mo_sanitize_array($_POST);
        $BV = $ak->form_id;
        $lK = $this->form_details[$BV];
        if (empty($errors)) {
            goto Qf;
        }
        return $errors;
        Qf:
        if (array_key_exists($BV, $this->form_details)) {
            goto Br;
        }
        return $errors;
        Br:
        $errors = $this->check_if_otp_sent($errors, $lK, $aF, $W5, $rv);
        return $errors;
    }
    private function check_if_otp_sent($errors, $lK, $aF, $W5)
    {
        $fL = $this->otp_type === $this->type_phone_tag ? $lK["\160\x68\x6f\x6e\x65\x6b\x65\171"] : $lK["\145\155\141\151\x6c\153\x65\171"];
        switch ($W5) {
            case intval($fL):
                if (!(intval($fL) === $W5)) {
                    goto z3;
                }
                if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
                    goto Pb;
                }
                $errors = $this->check_Integrity_And_Validate_OTP($errors, $aF, $lK, $W5, $fL);
                goto w4;
                Pb:
                $errors[] = array("\141\x63\164\151\157\x6e" => "\x6d\x65\163\163\141\147\x65", "\x6d\145\x73\163\141\x67\x65" => MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE));
                w4:
                z3:
                goto gm;
        }
        hU:
        gm:
        return $errors;
    }
    private function check_Integrity_And_Validate_OTP($errors, $od, $lK, $W5, $fL)
    {
        $errors = $this->check_integrity($errors, $od, $W5, $fL);
        if (!empty($errors)) {
            goto MY;
        }
        $errors = $this->check_validation($errors, $od, $lK, $W5, $fL);
        MY:
        return $errors;
    }
    private function check_integrity($errors, $od, $W5, $fL)
    {
        if ($this->otp_type === $this->type_phone_tag) {
            goto FJ;
        }
        if ($this->otp_type === $this->type_email_tag) {
            goto RQ;
        }
        goto Ro;
        FJ:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\x66\x69\145\x6c\144\137" . $fL])) {
            goto dh;
        }
        if (!(intval($fL) === $W5)) {
            goto ts;
        }
        $errors[] = array("\141\x63\164\151\157\x6e" => "\x6d\x65\163\163\x61\x67\145", "\155\145\x73\x73\141\147\x65" => MoMessages::showMessage(MoMessages::PHONE_MISMATCH));
        ts:
        dh:
        goto Ro;
        RQ:
        if (SessionUtils::is_email_verified_match($this->form_session_var, $od["\146\x69\x65\x6c\144\137" . $fL])) {
            goto tI;
        }
        if (!(intval($fL) === $W5)) {
            goto vj;
        }
        $errors[] = array("\x61\143\x74\151\157\x6e" => "\x6d\145\163\x73\x61\x67\145", "\155\145\x73\x73\141\147\145" => MoMessages::showMessage(MoMessages::EMAIL_MISMATCH));
        vj:
        tI:
        Ro:
        return $errors;
    }
    private function check_validation($errors, $od, $lK, $W5, $fL)
    {
        $XH = $lK["\x76\145\162\x69\146\171\x6b\145\x79"];
        $AQ = $od["\146\151\145\x6c\144\137" . $XH];
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, $AQ);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto OB;
        }
        if (!(intval($fL) === $W5)) {
            goto o8;
        }
        $errors[] = array("\141\x63\164\x69\x6f\156" => "\x6d\x65\163\x73\x61\x67\145", "\155\x65\163\x73\x61\147\x65" => MoMessages::showMessage(MoMessages::INVALID_OTP));
        o8:
        return $errors;
        OB:
        $this->unset_otp_session_variables();
        return $errors;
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
        if (!($this->is_form_enabled && $this->otp_type === $this->type_phone_tag)) {
            goto G4;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        G4:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto ng;
        }
        return;
        ng:
        if (!(!current_user_can("\155\141\156\x61\147\145\x5f\157\x70\x74\x69\157\156\x73") || !check_admin_referer($this->admin_nonce))) {
            goto uh;
        }
        return;
        uh:
        $od = MoUtility::mo_sanitize_array($_POST);
        $form = $this->parseFormDetails($od);
        $this->is_form_enabled = $this->sanitize_form_post("\x6d\x6f\x5f\x77\163\146\157\162\155\137\145\x6e\x61\142\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x6d\x6f\x5f\167\163\x66\157\x72\x6d\x5f\145\x6e\x61\142\x6c\145\x5f\x74\171\x70\145");
        $this->form_details = !empty($form) ? $form : '';
        $this->button_text = $this->sanitize_form_post("\167\163\146\x6f\162\x6d\163\x5f\163\145\x6e\144\x6f\164\x70\x5f\142\165\x74\164\157\156\x5f\x74\x65\x78\x74");
        update_mo_option("\155\x6f\137\x77\x73\146\157\x72\155\163\x5f\x65\156\x61\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\x6d\x6f\x5f\x77\x73\x66\x6f\162\155\x73\x5f\145\156\x61\x62\154\x65\x5f\164\x79\x70\x65", $this->otp_type);
        update_mo_option("\x6d\157\137\167\163\x66\x6f\162\x6d\x5f\x66\x6f\x72\155\x73", maybe_serialize($this->form_details));
        update_mo_option("\x77\163\x66\x6f\x72\155\163\137\x73\145\x6e\144\157\164\x70\137\142\x75\164\164\157\x6e\x5f\x74\x65\x78\x74", $this->button_text);
    }
    private function parseFormDetails($od)
    {
        $form = array();
        if (array_key_exists("\167\163\146\x6f\162\x6d\163\137\x66\157\x72\x6d", $od)) {
            goto fP;
        }
        return $form;
        fP:
        foreach (array_filter($od["\167\x73\x66\157\x72\155\x73\x5f\146\x6f\x72\x6d"]["\146\157\162\155"]) as $j1 => $no) {
            $form[sanitize_text_field($no)] = array("\x70\150\157\156\x65\x6b\145\x79" => sanitize_text_field($od["\x77\163\x66\157\x72\155\x73\x5f\x66\x6f\x72\155"]["\x70\x68\x6f\156\145\x6b\x65\x79"][$j1]), "\x70\x68\157\156\145\137\163\x68\157\x77" => sanitize_text_field($od["\x77\163\146\157\x72\x6d\163\137\x66\157\162\x6d"]["\x70\x68\157\156\x65\153\145\x79"][$j1]), "\x65\x6d\141\151\x6c\153\145\171" => sanitize_text_field($od["\167\x73\x66\x6f\162\155\163\x5f\x66\x6f\x72\155"]["\x65\x6d\x61\x69\x6c\153\145\x79"][$j1]), "\x65\155\x61\151\154\x5f\x73\150\157\167" => sanitize_text_field($od["\167\163\x66\x6f\162\x6d\163\x5f\146\x6f\x72\155"]["\145\155\x61\x69\x6c\x6b\145\x79"][$j1]), "\166\145\162\x69\146\x79\x6b\145\171" => sanitize_text_field($od["\x77\163\x66\157\x72\155\x73\x5f\146\x6f\162\155"]["\166\145\x72\151\146\171\x4b\145\171"][$j1]), "\166\145\162\151\146\171\x5f\x73\x68\157\x77" => sanitize_text_field($od["\167\x73\x66\157\162\155\163\137\x66\x6f\162\155"]["\x76\145\x72\151\146\x79\x4b\145\171"][$j1]));
            x7:
        }
        zP:
        return $form;
    }
}
CR:
