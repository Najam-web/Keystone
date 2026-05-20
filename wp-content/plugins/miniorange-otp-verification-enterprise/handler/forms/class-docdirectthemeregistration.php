<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\x50\x41\124\110")) {
    goto P9;
}
exit;
P9:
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
use OTP\Objects\BaseMessages;
if (class_exists("\104\157\x63\x44\151\x72\x65\x63\164\124\x68\x65\x6d\x65\x52\145\x67\151\163\164\162\141\164\x69\x6f\156")) {
    goto w1;
}
class DocDirectThemeRegistration extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::DOCDIRECT_REG;
        $this->type_phone_tag = "\x6d\x6f\x5f\x64\x6f\x63\144\x69\x72\x65\x63\x74\x5f\160\150\157\x6e\x65\137\145\x6e\x61\142\x6c\145";
        $this->type_email_tag = "\155\157\137\144\157\143\x64\x69\x72\145\143\164\137\145\155\141\151\x6c\137\145\156\x61\142\154\145";
        $this->form_key = "\104\x4f\103\x44\111\122\105\103\124\x5f\x54\110\x45\x4d\105";
        $this->form_name = mo_("\x44\157\x63\40\x44\151\x72\x65\x63\164\40\124\x68\x65\155\145\x20\x62\x79\x20\124\150\x65\x6d\x6f\107\x72\x61\x70\x68\x69\143\163");
        $this->is_form_enabled = get_mo_option("\x64\157\143\x64\x69\162\145\143\164\137\x65\156\x61\x62\x6c\x65");
        $this->phone_form_id = "\x69\156\160\165\x74\133\x6e\x61\155\x65\75\160\x68\x6f\156\x65\137\156\x75\x6d\142\145\x72\135";
        $this->form_documents = MoFormDocs::DOCDIRECT_THEME;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\144\x6f\x63\144\x69\x72\x65\x63\164\x5f\x65\156\141\142\x6c\145\137\164\171\x70\145");
        add_action("\167\160\137\x65\156\x71\165\x65\165\145\137\163\x63\162\x69\160\x74\163", array($this, "\141\x64\x64\123\143\162\x69\160\x74\x54\x6f\122\145\x67\x69\163\x74\162\x61\164\x69\157\x6e\x50\x61\x67\145"));
        add_action("\167\x70\x5f\x61\152\141\170\137\144\157\143\x64\x69\162\145\143\164\137\x75\x73\x65\162\137\162\145\147\x69\x73\x74\x72\141\164\x69\x6f\156", array($this, "\x6d\x6f\137\166\141\x6c\x69\144\141\x74\145\x5f\x64\157\x63\x64\x69\x72\145\x63\164\x5f\165\x73\x65\x72\137\162\145\147\x69\x73\164\162\x61\164\x69\x6f\x6e"), 1);
        add_action("\167\x70\x5f\x61\152\141\x78\x5f\156\x6f\x70\x72\151\166\x5f\x64\x6f\143\144\151\x72\145\143\164\x5f\165\x73\145\162\137\x72\x65\x67\x69\x73\x74\162\x61\164\151\x6f\x6e", array($this, "\x6d\x6f\137\x76\141\x6c\151\144\x61\x74\x65\x5f\144\x6f\143\144\151\x72\145\x63\164\137\x75\163\x65\162\x5f\162\145\147\x69\x73\164\162\141\x74\151\157\x6e"), 1);
        $this->routeData();
    }
    public function routeData()
    {
        if (array_key_exists("\x6f\160\164\151\x6f\156", $_GET)) {
            goto u6;
        }
        return;
        u6:
        switch (trim(sanitize_text_field(wp_unslash($_GET["\x6f\160\x74\151\157\156"])))) {
            case "\x6d\x69\156\x69\x6f\x72\141\x6e\147\x65\x2d\x64\157\x63\x64\x69\x72\145\x63\x74\55\166\x65\x72\x69\146\171":
                if (check_ajax_referer($this->nonce, $this->nonce_key)) {
                    goto U_;
                }
                wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
                exit;
                U_:
                $od = MoUtility::mo_sanitize_array($_POST);
                $this->startOTPVerificationProcess($od);
                goto AC;
        }
        yD:
        AC:
    }
    public function addScriptToRegistrationPage()
    {
        wp_register_script("\x64\157\143\x64\x69\162\x65\143\x74", MOV_URL . "\151\156\143\x6c\165\144\x65\x73\57\x6a\x73\x2f\x64\x6f\x63\x64\151\x72\145\x63\x74\56\x6d\x69\x6e\x2e\x6a\x73\77\x76\x65\162\x73\151\157\x6e\75" . MOV_VERSION, array("\x6a\x71\165\x65\162\x79"), MOV_VERSION, true);
        wp_localize_script("\x64\157\143\144\x69\x72\x65\143\x74", "\155\157\x64\x6f\143\144\151\x72\x65\x63\164", array("\151\x6d\x67\125\x52\114" => MOV_URL . "\x69\x6e\143\154\x75\144\x65\163\x2f\x69\155\x61\x67\145\x73\x2f\154\157\x61\144\x65\162\56\147\151\146", "\x62\x75\x74\164\157\156\124\145\170\164" => mo_("\x43\154\x69\143\153\40\x48\145\162\145\x20\164\157\40\126\x65\162\151\x66\x79\x20\x59\157\x75\x72\163\145\154\x66"), "\x69\x6e\163\145\162\x74\101\x66\x74\x65\162" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x69\x6e\x70\165\x74\x5b\156\141\x6d\x65\x3d\160\150\157\x6e\145\x5f\156\x75\155\142\x65\162\x5d" : "\151\x6e\x70\165\x74\133\x6e\141\155\x65\75\145\x6d\x61\x69\x6c\135", "\x70\x6c\141\143\145\110\x6f\154\144\x65\x72" => mo_("\117\124\x50\40\x43\157\x64\x65"), "\x73\151\x74\x65\125\x52\x4c" => site_url()));
        wp_enqueue_script("\144\157\x63\144\151\162\145\x63\x74");
    }
    public function startOtpVerificationProcess($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto LK;
        }
        $this->send_otp_to_email($od);
        goto nV;
        LK:
        $this->send_otp_to_phone($od);
        nV:
    }
    public function send_otp_to_phone($od)
    {
        if (array_key_exists("\165\163\145\162\x5f\160\x68\x6f\x6e\145", $od) && !MoUtility::is_blank($od["\x75\x73\x65\x72\x5f\x70\150\x6f\156\145"])) {
            goto Iv;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto aC;
        Iv:
        SessionUtils::add_phone_verified($this->form_session_var, trim($od["\165\163\x65\x72\137\x70\150\x6f\156\145"]));
        $this->send_challenge("\164\x65\x73\164", '', null, trim($od["\165\163\x65\x72\x5f\160\150\x6f\156\145"]), VerificationType::PHONE);
        aC:
    }
    public function send_otp_to_email($od)
    {
        if (array_key_exists("\165\x73\x65\x72\x5f\x65\155\x61\151\x6c", $od) && !MoUtility::is_blank($od["\x75\x73\x65\x72\x5f\145\155\x61\x69\x6c"])) {
            goto xl;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto rv;
        xl:
        SessionUtils::add_email_verified($this->form_session_var, $od["\x75\163\145\162\x5f\145\x6d\x61\x69\154"]);
        $this->send_challenge("\x74\145\x73\164", $od["\165\163\145\162\x5f\x65\x6d\x61\x69\x6c"], null, $od["\165\163\x65\162\x5f\x65\x6d\x61\x69\154"], VerificationType::EMAIL);
        rv:
    }
    public function mo_validate_docdirect_user_registration()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfVerificationNotStarted($od);
        $this->checkIfVerificationCodeNotEntered($od);
        $this->handle_otp_token_submitted($od);
    }
    public function checkIfVerificationNotStarted()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto B0;
        }
        echo wp_json_encode(array("\164\171\160\x65" => "\x65\x72\x72\157\162", "\155\x65\163\x73\141\147\145" => MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE)));
        die;
        B0:
    }
    public function checkIfVerificationCodeNotEntered($od)
    {
        if (!(!array_key_exists("\155\x6f\137\166\145\x72\151\x66\171", $od) || MoUtility::is_blank(sanitize_text_field($od["\x6d\x6f\x5f\x76\x65\162\x69\x66\x79"])))) {
            goto ac;
        }
        echo wp_json_encode(array("\164\x79\160\x65" => "\x65\162\162\157\x72", "\155\145\163\x73\141\147\x65" => MoMessages::showMessage(MoMessages::ENTER_VERIFICATION_CODE)));
        die;
        ac:
    }
    public function handle_otp_token_submitted($od)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto SE;
        }
        $this->processEmail($od);
        goto xK;
        SE:
        $this->process_phone_number($od);
        xK:
        $this->validate_challenge($this->get_verification_type(), "\155\157\137\x76\x65\x72\x69\x66\x79", null);
    }
    public function process_phone_number($od)
    {
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\x70\x68\157\156\x65\x5f\156\x75\x6d\x62\x65\162"]))) {
            goto GS;
        }
        echo wp_json_encode(array("\164\171\160\145" => "\x65\162\x72\x6f\x72", "\155\145\163\x73\141\x67\x65" => MoMessages::showMessage(MoMessages::PHONE_MISMATCH)));
        die;
        GS:
    }
    public function processEmail($od)
    {
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\145\x6d\x61\x69\x6c"]))) {
            goto BR;
        }
        echo wp_json_encode(array("\x74\x79\160\x65" => "\x65\x72\x72\157\x72", "\x6d\145\x73\x73\x61\x67\145" => MoMessages::showMessage(MoMessages::EMAIL_MISMATCH)));
        die;
        BR:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Fr;
        }
        return;
        Fr:
        echo wp_json_encode(array("\x74\x79\160\x65" => "\x65\x72\162\x6f\162", "\155\145\x73\x73\x61\147\145" => MoUtility::get_invalid_otp_method()));
        die;
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $this->unset_otp_session_variables();
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto LH;
        }
        array_push($hG, $this->phone_form_id);
        LH:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\141\x6e\141\147\x65\137\x6f\160\x74\x69\x6f\156\163") || !check_admin_referer($this->admin_nonce))) {
            goto QG;
        }
        return;
        QG:
        $this->otp_type = $this->sanitize_form_post("\144\x6f\143\144\151\162\145\143\164\137\x65\x6e\141\x62\x6c\145\137\x74\x79\160\145");
        $this->is_form_enabled = $this->sanitize_form_post("\x64\x6f\143\x64\x69\162\145\143\x74\x5f\145\156\x61\x62\x6c\145");
        update_mo_option("\x64\x6f\143\144\151\x72\x65\x63\164\x5f\145\x6e\141\142\x6c\x65", $this->is_form_enabled);
        update_mo_option("\x64\157\x63\x64\x69\162\145\x63\x74\137\145\x6e\x61\142\154\145\137\164\x79\160\145", $this->otp_type);
    }
}
w1:
