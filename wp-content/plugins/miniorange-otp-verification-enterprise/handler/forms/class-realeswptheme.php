<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\120\101\x54\110")) {
    goto CIC;
}
exit;
CIC:
use OTP\Helper\FormSessionVars;
use OTP\Objects\BaseMessages;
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
if (class_exists("\122\145\141\154\145\163\127\x50\x54\x68\x65\155\145")) {
    goto yAm;
}
class RealesWPTheme extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::REALESWP_REGISTER;
        $this->type_phone_tag = "\x6d\x6f\x5f\x72\145\141\x6c\145\x73\137\x70\150\x6f\156\x65\x5f\145\156\x61\142\x6c\x65";
        $this->type_email_tag = "\155\x6f\137\162\145\x61\x6c\145\x73\x5f\145\155\141\151\x6c\137\x65\156\x61\142\154\x65";
        $this->phone_form_id = "\43\160\x68\x6f\156\x65\x53\151\x67\156\x75\x70";
        $this->form_key = "\x52\105\x41\114\x45\123\x5f\122\105\x47\111\123\124\105\x52";
        $this->form_name = mo_("\x52\x65\141\154\145\x73\40\x57\x50\40\x54\150\145\155\145\x20\122\145\147\151\163\164\162\x61\164\151\x6f\x6e\40\x46\x6f\162\155");
        $this->is_form_enabled = get_mo_option("\x72\145\x61\x6c\x65\163\137\145\x6e\141\x62\154\145");
        $this->form_documents = MoFormDocs::REALES_THEME;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\162\145\x61\x6c\x65\163\137\x65\156\141\142\x6c\145\x5f\x74\171\160\145");
        add_action("\x77\x70\x5f\x65\156\x71\x75\x65\165\145\137\x73\x63\162\x69\x70\x74\x73", array($this, "\x65\156\161\165\x65\165\145\x5f\163\x63\162\151\160\164\137\x6f\x6e\x5f\x70\141\x67\145"));
        $this->routeData();
    }
    private function routeData()
    {
        if (array_key_exists("\157\x70\164\x69\x6f\156", $_GET)) {
            goto vYV;
        }
        return;
        vYV:
        switch (trim(sanitize_text_field(wp_unslash($_GET["\x6f\160\164\x69\157\156"])))) {
            case "\x6d\151\x6e\151\x6f\162\x61\x6e\x67\x65\55\x72\145\x61\154\x65\x73\167\x70\55\166\145\162\x69\x66\171":
                if (check_ajax_referer($this->nonce, $this->nonce_key)) {
                    goto P8L;
                }
                wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
                exit;
                P8L:
                $this->send_otp_realeswp_verify(MOUtility::mo_sanitize_array($_POST));
                goto fPN;
            case "\x6d\x69\x6e\151\157\162\x61\x6e\x67\145\55\166\141\x6c\151\x64\141\164\145\x2d\162\x65\141\154\145\x73\x77\160\x2d\x6f\x74\x70":
                if (check_ajax_referer($this->nonce, $this->nonce_key)) {
                    goto xWW;
                }
                wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
                exit;
                xWW:
                $this->reales_validate_otp(MOUtility::mo_sanitize_array($_POST));
                goto fPN;
        }
        m9Y:
        fPN:
    }
    public function enqueue_script_on_page()
    {
        wp_register_script("\x72\x65\x61\154\145\163\167\x70\x53\x63\x72\151\x70\164", MOV_URL . "\x69\x6e\x63\154\x75\144\145\x73\x2f\152\163\x2f\x72\x65\x61\154\x65\x73\x77\x70\x2e\x6d\x69\x6e\x2e\152\x73\77\166\x65\x72\x73\x69\x6f\156\75" . MOV_VERSION, array("\x6a\x71\x75\x65\162\171"), MOV_VERSION, true);
        wp_localize_script("\162\145\141\x6c\x65\x73\x77\x70\123\143\162\151\x70\x74", "\155\x6f\166\x61\x72\163", array("\151\x6d\x67\x55\122\x4c" => MOV_URL . "\x69\x6e\x63\x6c\x75\144\145\x73\57\x69\155\141\147\145\163\x2f\154\157\141\x64\x65\162\x2e\x67\151\x66", "\x66\x69\x65\154\x64\x6e\x61\x6d\145" => $this->otp_type === $this->type_phone_tag ? "\x70\x68\157\x6e\x65\40\x6e\x75\155\142\x65\162" : "\145\155\141\x69\x6c", "\146\151\x65\x6c\144" => $this->otp_type === $this->type_phone_tag ? "\160\150\157\156\x65\x53\x69\147\x6e\x75\160" : "\x65\155\x61\x69\154\123\x69\x67\x6e\x75\160", "\163\x69\x74\145\125\x52\x4c" => site_url(), "\x69\156\x73\x65\x72\164\x41\146\164\145\x72" => $this->otp_type === $this->type_phone_tag ? "\x23\160\150\x6f\x6e\x65\123\151\x67\156\165\160" : "\43\145\x6d\141\x69\154\x53\151\147\156\165\160", "\160\x6c\x61\143\145\110\x6f\154\x64\145\x72" => mo_("\117\124\x50\40\x43\157\144\145"), "\x62\165\x74\164\x6f\156\124\145\170\x74" => mo_("\126\x61\154\x69\x64\141\164\145\40\141\156\x64\x20\123\151\147\x6e\40\125\160"), "\141\x6a\141\x78\x75\162\154" => wp_ajax_url()));
        wp_enqueue_script("\x72\145\141\154\x65\x73\x77\160\123\x63\x72\151\x70\x74");
    }
    private function send_otp_realeswp_verify($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto RIq;
        }
        $this->send_otp_to_email($od);
        goto nTu;
        RIq:
        $this->send_otp_to_phone($od);
        nTu:
    }
    private function send_otp_to_phone($od)
    {
        if (array_key_exists("\165\x73\x65\x72\137\160\x68\x6f\156\145", $od) && !MoUtility::is_blank(sanitize_text_field($od["\165\x73\x65\162\137\160\x68\157\156\x65"]))) {
            goto soy;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto Vis;
        soy:
        SessionUtils::add_phone_verified($this->form_session_var, trim($od["\x75\x73\145\162\137\x70\x68\x6f\156\x65"]));
        $this->send_challenge("\x74\145\163\164", '', null, trim($od["\x75\163\x65\162\x5f\x70\150\157\156\x65"]), VerificationType::PHONE);
        Vis:
    }
    private function send_otp_to_email($od)
    {
        if (array_key_exists("\165\x73\x65\162\x5f\145\x6d\x61\x69\x6c", $od) && !MoUtility::is_blank(sanitize_email($od["\165\163\x65\162\137\x65\x6d\x61\151\154"]))) {
            goto eYw;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto TYP;
        eYw:
        SessionUtils::add_email_verified($this->form_session_var, $od["\165\x73\x65\x72\x5f\x65\155\141\151\x6c"]);
        $this->send_challenge("\164\145\x73\164", $od["\x75\163\x65\162\137\x65\x6d\x61\151\154"], null, $od["\165\x73\x65\162\x5f\145\x6d\x61\151\154"], VerificationType::EMAIL);
        TYP:
    }
    private function reales_validate_otp($od)
    {
        $Vx = !isset($od["\x6f\x74\x70"]) ? sanitize_text_field($od["\x6f\x74\160"]) : '';
        $this->checkIfOTPVerificationHasStarted();
        $this->validateSubmittedFields($od);
        $this->validate_challenge(null, $Vx);
    }
    private function validateSubmittedFields($od)
    {
        $x_ = $this->get_verification_type();
        if (VerificationType::EMAIL === $x_ && !SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\x75\x73\145\162\137\145\155\141\x69\154"]))) {
            goto MhC;
        }
        if (VerificationType::PHONE === $x_ && !SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\165\x73\145\x72\x5f\x70\x68\157\x6e\x65"]))) {
            goto Pr_;
        }
        goto aTq;
        MhC:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        die;
        goto aTq;
        Pr_:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        die;
        aTq:
    }
    private function checkIfOTPVerificationHasStarted()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto q7X;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE), MoConstants::ERROR_JSON_TYPE));
        die;
        q7X:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        wp_send_json(MoUtility::create_json(MoUtility::get_invalid_otp_method(), MoConstants::ERROR_JSON_TYPE));
        die;
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $this->unset_otp_session_variables();
        wp_send_json(MoUtility::create_json(MoMessages::REG_SUCCESS, MoConstants::SUCCESS_JSON_TYPE));
        die;
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto aFT;
        }
        array_push($hG, $this->phone_form_id);
        aFT:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Uyg;
        }
        return;
        Uyg:
        $this->is_form_enabled = $this->sanitize_form_post("\x72\145\x61\154\145\163\137\x65\156\x61\142\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\x72\145\x61\x6c\145\x73\x5f\x65\156\x61\142\x6c\145\x5f\164\x79\160\145");
        update_mo_option("\x72\x65\x61\x6c\145\163\x5f\145\x6e\x61\142\x6c\x65", $this->is_form_enabled);
        update_mo_option("\162\145\x61\x6c\145\163\x5f\145\x6e\141\x62\x6c\x65\x5f\164\171\160\x65", $this->otp_type);
    }
}
yAm:
