<?php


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
use WP_Error;
if (class_exists("\115\x6f\127\120\125\163\x65\162\x4d\141\156\141\147\x65\162\x46\x6f\x72\155")) {
    goto Qp;
}
class MoWPUserManagerForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::WP_USER_MANAGER;
        $this->type_email_tag = "\155\x6f\x5f\x77\x70\137\165\x73\x65\x72\137\155\x61\x6e\x61\x67\145\x72\x5f\145\155\141\x69\154\x5f\145\156\141\142\154\145";
        $this->form_key = "\x57\x50\x5f\x55\x53\x45\122\137\115\x41\116\101\107\105\x52";
        $this->form_name = mo_("\x57\120\40\125\x73\x65\x72\x20\x4d\141\x6e\141\147\145\x72\40\x52\145\147\x69\x73\x74\x72\141\x74\x69\x6f\x6e\40\x46\x6f\x72\x6d");
        $this->is_form_enabled = get_mo_option("\167\160\137\x75\x73\x65\162\137\155\x61\156\x61\x67\145\162\137\145\x6e\141\x62\x6c\145");
        $this->form_documents = MoFormDocs::WP_USER_MANAGER_FORMS_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\160\137\x75\163\145\162\x5f\155\x61\156\x61\x67\x65\162\x5f\145\156\x61\142\x6c\145\x5f\164\x79\160\145");
        add_filter("\x73\x75\x62\x6d\x69\x74\137\x77\x70\165\x6d\137\x66\157\162\x6d\137\166\x61\154\x69\x64\x61\x74\145\x5f\146\x69\145\x6c\x64\163", array($this, "\x6d\157\137\x73\145\x6e\x64\x5f\x6f\164\x70\x5f\142\x65\146\157\x72\145\x5f\x72\x65\147\151\163\x74\162\x61\x74\151\x6f\x6e"), 99, 4);
    }
    public function mo_send_otp_before_registration($errors, $mo, $z9, $XZ)
    {
        if (empty($errors->errors)) {
            goto BA;
        }
        return $errors;
        BA:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, VerificationType::EMAIL)) {
            goto ZA;
        }
        MoUtility::initialize_transaction($this->form_session_var);
        $G6 = $od["\165\x73\x65\x72\137\x65\155\x61\x69\x6c"];
        $this->send_challenge($mo, $G6, $errors, null, VerificationType::EMAIL, null, null, null, $this->form_session_var);
        goto NU;
        ZA:
        $this->unset_otp_session_variables();
        return $errors;
        NU:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
    }
    public function get_email_phone_data()
    {
        $XZ = isset($_POST["\165\163\145\162\x5f\x65\x6d\141\x69\x6c"]) ? sanitize_text_field(wp_unslash($_POST["\165\163\145\162\137\x65\155\x61\x69\154"])) : '';
        $ye = '';
        return array("\145\155\x61\x69\154" => $XZ, "\160\x68\x6f\156\x65" => $ye);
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
        if (!($this->is_form_enabled() && VerificationType::PHONE)) {
            goto ZN;
        }
        array_push($hG, $this->phone_form_id);
        ZN:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto WY;
        }
        return;
        WY:
        $this->is_form_enabled = $this->sanitize_form_post("\x77\160\x5f\x75\x73\145\x72\137\x6d\x61\156\141\x67\x65\x72\137\x65\156\x61\x62\154\145");
        $this->otp_type = $this->sanitize_form_post("\167\160\x5f\165\163\x65\x72\137\155\x61\156\x61\147\x65\162\137\x65\x6e\x61\x62\x6c\145\137\164\171\160\x65");
        update_mo_option("\167\x70\x5f\165\163\x65\162\x5f\x6d\x61\156\141\147\x65\x72\x5f\145\x6e\x61\142\154\x65\x5f\164\171\160\x65", $this->otp_type);
        update_mo_option("\x77\x70\x5f\x75\163\145\162\x5f\155\x61\156\141\x67\x65\162\x5f\145\156\141\142\x6c\145", $this->is_form_enabled);
    }
}
Qp:
