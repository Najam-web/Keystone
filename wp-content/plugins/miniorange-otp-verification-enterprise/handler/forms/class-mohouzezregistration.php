<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\120\101\124\x48")) {
    goto wb;
}
exit;
wb:
namespace OTP\Handler\Forms;

use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\BaseMessages;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\115\x6f\110\157\165\x7a\145\172\122\x65\x67\151\x73\164\x72\x61\164\x69\x6f\x6e")) {
    goto HT;
}
class MoHouzezRegistration extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::HOUZEZ_REG;
        $this->type_phone_tag = "\155\x6f\x5f\x68\x6f\x75\x7a\x65\x7a\137\x70\x68\157\156\145\137\145\156\x61\x62\154\x65";
        $this->type_email_tag = "\x6d\x6f\x5f\150\157\165\172\x65\x7a\137\x65\x6d\x61\151\x6c\137\145\x6e\x61\x62\154\145";
        $this->form_key = "\110\117\x55\x5a\105\x5a\137\x52\x45\107";
        $this->form_name = mo_("\110\157\165\172\145\172\40\x52\145\x67\151\x73\x74\162\141\x74\x69\157\156\40\x66\157\x72\155");
        $this->is_form_enabled = get_mo_option("\x68\x6f\165\x7a\x65\x7a\137\145\x6e\x61\x62\x6c\x65");
        $this->phone_form_id = "\x69\156\x70\x75\164\x5b\x6e\141\x6d\x65\x3d\160\x68\157\156\145\137\156\165\155\142\145\x72\135";
        $this->form_documents = MoFormDocs::HOUZEZ_REG_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\150\157\x75\172\x65\172\137\x65\x6e\141\x62\154\x65\x5f\164\171\x70\145");
        add_action("\x77\160\137\x65\156\161\x75\x65\165\x65\137\163\x63\162\x69\160\164\x73", array($this, "\141\144\144\x53\143\162\151\160\164\x54\157\122\x65\147\x69\163\x74\x72\x61\164\x69\157\x6e\120\x61\147\145"));
        add_action("\150\x6f\x75\x7a\x65\172\137\142\145\x66\157\162\145\x5f\162\x65\x67\151\163\x74\x65\162", array($this, "\155\x6f\x5f\166\x61\154\151\x64\141\x74\145\137\x68\x6f\165\x7a\145\x7a\x5f\x75\x73\x65\x72\x5f\x72\x65\147\x69\x73\164\x72\141\164\x69\x6f\x6e"), 1);
        $this->routeData();
    }
    public function routeData()
    {
        if (array_key_exists("\x6f\x70\x74\x69\157\x6e", $_GET)) {
            goto hY;
        }
        return;
        hY:
        switch (trim(sanitize_text_field(wp_unslash($_GET["\157\160\x74\x69\x6f\x6e"])))) {
            case "\x6d\x69\x6e\151\157\162\x61\x6e\147\145\x2d\150\157\165\x7a\145\172\x2d\166\145\162\x69\x66\x79":
                if (check_ajax_referer($this->nonce, $this->nonce_key)) {
                    goto Fu;
                }
                wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
                exit;
                Fu:
                $this->startOTPVerificationProcess($_POST);
                goto pB;
        }
        kU:
        pB:
    }
    public function addScriptToRegistrationPage()
    {
        wp_register_script("\150\157\165\172\145\172\137\x6c\x6f\x67\151\156", MOV_URL . "\151\156\x63\x6c\x75\144\x65\163\57\x6a\x73\x2f\x6d\157\150\x6f\x75\172\145\x7a\x72\x65\147\151\163\164\162\x61\x74\x69\x6f\x6e\56\x6d\151\156\x2e\x6a\163", array("\x6a\x71\165\145\162\x79"), MOV_VERSION, true);
        wp_localize_script("\150\x6f\x75\x7a\x65\x7a\x5f\x6c\x6f\147\151\156", "\x6d\157\x68\157\x75\x7a\x65\172", array("\156\157\x6e\x63\x65" => wp_create_nonce($this->nonce), "\151\x6d\x67\125\122\x4c" => MOV_URL . "\151\156\x63\x6c\165\x64\145\x73\57\x69\x6d\141\147\145\x73\x2f\154\x6f\141\144\x65\x72\56\147\x69\146", "\x62\x75\x74\x74\157\156\124\x65\x78\164" => mo_("\123\145\156\x64\40\117\x54\x50"), "\x69\x6e\163\145\162\164\x41\x66\x74\145\x72\123\x65\154\145\143\x74\157\162" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x69\x6e\x70\x75\164\x5b\x6e\141\155\x65\75\160\150\157\156\x65\137\x6e\165\155\142\145\x72\x5d" : "\x69\156\x70\165\x74\x5b\x6e\x61\155\145\75\x75\x73\x65\x72\145\x6d\x61\151\x6c\135", "\x70\x6c\141\x63\145\110\157\154\x64\x65\x72" => mo_("\x4f\124\120\40\x43\x6f\144\145"), "\x73\x69\164\x65\x55\x52\x4c" => site_url()));
        wp_enqueue_script("\150\157\x75\172\x65\172\x5f\x6c\x6f\x67\151\x6e");
    }
    public function startOtpVerificationProcess($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto sl;
        }
        $this->send_otp_to_email($od);
        goto S4;
        sl:
        $this->send_otp_to_phone($od);
        S4:
    }
    public function send_otp_to_phone($od)
    {
        if (array_key_exists("\x75\163\x65\x72\x5f\160\x68\157\x6e\x65", $od) && !MoUtility::is_blank($od["\x75\x73\x65\162\x5f\x70\150\157\x6e\x65"])) {
            goto B9;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto zO;
        B9:
        SessionUtils::add_phone_verified($this->form_session_var, trim($od["\x75\163\145\x72\137\x70\x68\157\x6e\145"]));
        $this->send_challenge("\164\145\163\164", '', null, trim($od["\165\163\x65\x72\x5f\160\x68\157\x6e\x65"]), VerificationType::PHONE);
        zO:
    }
    public function send_otp_to_email($od)
    {
        if (array_key_exists("\165\163\145\x72\137\x65\155\141\151\154", $od) && !MoUtility::is_blank($od["\165\163\x65\162\137\145\x6d\141\x69\154"])) {
            goto fx;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto Vd;
        fx:
        SessionUtils::add_email_verified($this->form_session_var, $od["\x75\x73\145\x72\137\145\x6d\141\x69\x6c"]);
        $this->send_challenge("\164\x65\x73\x74", $od["\165\163\x65\162\137\145\155\x61\151\x6c"], null, $od["\x75\x73\x65\162\x5f\x65\155\141\151\x6c"], VerificationType::EMAIL);
        Vd:
    }
    public function mo_validate_houzez_user_registration()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIfVerificationNotStarted($od);
        $this->checkIfVerificationCodeNotEntered($od);
        $this->handle_otp_token_submitted($od);
    }
    public function checkIfVerificationNotStarted($od)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto j8;
        }
        echo wp_json_encode(array("\163\165\x63\143\145\163\x73" => false, "\x6d\163\x67" => MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE)));
        die;
        j8:
    }
    public function checkIfVerificationCodeNotEntered($od)
    {
        if (!(!array_key_exists("\155\x6f\137\166\145\162\x69\x66\171", $od) || MoUtility::is_blank(sanitize_text_field($od["\x6d\x6f\137\x76\x65\162\x69\x66\x79"])))) {
            goto lr;
        }
        echo wp_json_encode(array("\163\x75\x63\143\145\163\163" => false, "\155\x73\x67" => MoMessages::showMessage(MoMessages::ENTER_VERIFICATION_CODE)));
        die;
        lr:
    }
    public function handle_otp_token_submitted($od)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto VT;
        }
        $this->processEmail($od);
        goto PF;
        VT:
        $this->processPhoneNumber($od);
        PF:
        $this->validate_challenge($this->get_verification_type(), "\x6d\157\x5f\166\x65\162\151\x66\x79", null);
    }
    public function processPhoneNumber($od)
    {
        if (SessionUtils::is_phone_verified_match($this->form_session_var, $od["\160\x68\x6f\156\145\x5f\156\x75\155\x62\145\162"])) {
            goto DV;
        }
        echo wp_json_encode(array("\x73\x75\x63\x63\145\x73\x73" => false, "\155\x73\147" => MoMessages::showMessage(MoMessages::PHONE_MISMATCH)));
        die;
        DV:
    }
    public function processEmail($od)
    {
        if (SessionUtils::is_email_verified_match($this->form_session_var, $od["\165\x73\x65\162\145\x6d\x61\151\x6c"])) {
            goto hQ;
        }
        echo wp_json_encode(array("\163\x75\x63\x63\145\163\x73" => false, "\x6d\x73\x67" => MoMessages::showMessage(MoMessages::EMAIL_MISMATCH)));
        die;
        hQ:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto q8;
        }
        return;
        q8:
        echo wp_json_encode(array("\x73\165\143\x63\145\163\163" => false, "\x6d\x73\147" => MoUtility::get_invalid_otp_method()));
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
            goto Kg;
        }
        array_push($hG, $this->phone_form_id);
        Kg:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto FB;
        }
        return;
        FB:
        $this->otp_type = $this->sanitize_form_post("\150\157\165\x7a\x65\172\x5f\145\156\141\142\x6c\145\137\x74\171\x70\145");
        $this->is_form_enabled = $this->sanitize_form_post("\x68\x6f\x75\172\x65\x7a\137\x65\156\141\x62\x6c\145");
        update_mo_option("\150\157\165\172\x65\x7a\137\x65\x6e\141\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\150\x6f\x75\172\x65\x7a\x5f\x65\156\141\x62\x6c\145\x5f\x74\x79\160\x65", $this->otp_type);
    }
}
HT:
