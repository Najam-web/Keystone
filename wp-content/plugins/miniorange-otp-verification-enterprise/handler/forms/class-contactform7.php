<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\123\x50\x41\x54\110")) {
    goto qI;
}
exit;
qI:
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
use WPCF7_FormTag;
use WPCF7_Validation;
if (class_exists("\103\157\156\x74\x61\143\x74\x46\157\162\x6d\67")) {
    goto oO;
}
class ContactForm7 extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::CF7_FORMS;
        $this->type_phone_tag = "\155\157\137\143\146\67\x5f\x63\157\x6e\164\141\x63\164\x5f\160\x68\x6f\156\145\x5f\x65\156\141\142\x6c\x65";
        $this->type_email_tag = "\x6d\157\x5f\143\x66\67\137\143\x6f\x6e\164\141\x63\x74\x5f\145\155\141\x69\x6c\x5f\x65\156\141\142\x6c\145";
        $this->form_key = "\x43\106\x37\x5f\106\117\x52\115";
        $this->form_name = mo_("\x43\x6f\156\x74\141\143\164\40\106\157\x72\155\40\x37\x20\55\x20\x43\157\x6e\x74\x61\143\164\40\x46\x6f\162\155");
        $this->is_form_enabled = get_mo_option("\x63\x66\67\x5f\x63\x6f\x6e\164\141\x63\164\x5f\x65\156\141\x62\x6c\145");
        $this->generate_otp_action = "\155\x69\156\x69\157\x72\x61\x6e\147\x65\x2d\x63\x66\67\x2d\143\157\156\x74\141\143\164";
        $this->form_documents = MoFormDocs::CF7_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x63\x66\67\x5f\143\x6f\156\x74\141\143\x74\x5f\164\171\160\145");
        $this->email_key = get_mo_option("\143\x66\x37\137\145\155\x61\151\x6c\x5f\x6b\x65\x79");
        $this->phone_key = "\155\x6f\x5f\x70\x68\x6f\156\x65";
        $this->phone_form_id = array("\56\x63\x6c\x61\163\x73\137" . $this->phone_key, "\151\156\x70\165\x74\133\156\141\155\145\75" . $this->phone_key . "\135");
        add_filter("\x77\160\x63\x66\67\x5f\166\141\154\x69\x64\x61\164\x65\137\164\x65\170\x74\52", array($this, "\166\x61\154\151\144\x61\x74\145\106\x6f\162\155\120\x6f\x73\x74"), 1, 2);
        add_filter("\167\x70\143\x66\x37\137\x76\141\x6c\151\x64\x61\x74\x65\x5f\x65\155\x61\x69\x6c\x2a", array($this, "\x76\141\154\x69\144\x61\x74\x65\106\157\162\x6d\120\x6f\x73\164"), 1, 2);
        add_filter("\167\x70\143\x66\67\x5f\x76\x61\x6c\x69\144\141\164\x65\x5f\145\x6d\x61\x69\x6c", array($this, "\x76\x61\154\x69\x64\x61\x74\x65\x46\x6f\x72\155\x50\x6f\x73\x74"), 1, 2);
        add_filter("\x77\160\x63\146\x37\137\x76\x61\154\x69\144\141\164\145\x5f\x74\x65\x6c\x2a", array($this, "\x76\141\154\x69\x64\x61\x74\x65\x46\x6f\162\155\120\157\x73\164"), 1, 2);
        add_action("\x77\160\143\146\x37\x5f\142\145\146\157\162\x65\137\163\x65\156\144\x5f\155\x61\151\154", array($this, "\x75\x6e\163\x65\x74\137\x73\145\x73\163\x69\157\x6e"), 1, 1);
        add_shortcode("\x6d\x6f\137\x76\x65\x72\x69\146\171\137\x65\x6d\141\x69\154", array($this, "\x63\x66\x37\x5f\163\150\x6f\162\164\x63\x6f\x64\x65"));
        add_shortcode("\155\x6f\x5f\166\x65\162\x69\x66\171\137\160\150\157\156\x65", array($this, "\x63\146\67\x5f\x73\x68\x6f\162\x74\143\157\x64\x65"));
        add_action("\167\160\137\145\156\x71\x75\x65\x75\145\x5f\163\x63\162\x69\x70\164\163", array($this, "\x6d\151\156\x69\x6f\x72\x61\x6e\x67\145\x5f\x63\146\67\137\x73\143\x72\x69\160\x74"));
        add_action("\x77\160\137\141\x6a\141\170\137\156\x6f\x70\162\x69\x76\x5f{$this->generate_otp_action}", array($this, "\x68\141\x6e\144\154\145\137\143\146\x37\137\143\x6f\156\x74\x61\x63\x74\x5f\146\157\162\x6d"));
        add_action("\167\160\137\x61\152\x61\170\137{$this->generate_otp_action}", array($this, "\150\141\156\x64\x6c\x65\x5f\143\146\67\x5f\x63\x6f\x6e\164\141\x63\x74\x5f\146\x6f\x72\x6d"));
    }
    public function handle_cf7_contact_form()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto q7;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        q7:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoUtility::initialize_transaction($this->form_session_var);
        $G6 = isset($od["\x75\163\145\x72\137\x65\155\x61\151\x6c"]) ? is_email($od["\x75\x73\145\162\x5f\x65\x6d\x61\x69\154"]) ? sanitize_email(wp_unslash($od["\x75\x73\x65\162\137\145\x6d\141\151\x6c"])) : sanitize_text_field(wp_unslash($od["\x75\163\145\162\137\145\x6d\x61\151\154"])) : '';
        $uv = isset($od["\x75\163\145\x72\x5f\160\150\x6f\x6e\x65"]) ? sanitize_text_field(wp_unslash($od["\165\x73\x65\x72\137\160\x68\x6f\x6e\x65"])) : '';
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0 && $G6) {
            goto Ff;
        }
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && $uv) {
            goto OF;
        }
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto nn;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto xT;
        nn:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        xT:
        goto l7;
        Ff:
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge("\164\x65\x73\x74", $G6, null, $G6, VerificationType::EMAIL);
        goto l7;
        OF:
        SessionUtils::add_phone_verified($this->form_session_var, trim($uv));
        $this->send_challenge("\164\145\163\x74", '', null, trim($uv), VerificationType::PHONE);
        l7:
    }
    public function validateFormPost($ia, $Vi)
    {
        $Vi = new WPCF7_FormTag($Vi);
        $l4 = $Vi->name;
        $no = isset($_POST[$l4]) ? trim(wp_unslash(strtr((string) sanitize_text_field(wp_unslash($_POST[$l4])), "\xa", "\x20"))) : '';
        if (!("\145\x6d\x61\151\x6c" === $Vi->basetype && $l4 === $this->email_key && strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto YY;
        }
        SessionUtils::add_email_submitted($this->form_session_var, $no);
        YY:
        if (!("\x74\145\x6c" === $Vi->basetype && $l4 === $this->phone_key && strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto eG;
        }
        SessionUtils::add_phone_submitted($this->form_session_var, $no);
        eG:
        if (!("\164\145\170\164" === $Vi->basetype && "\145\155\141\151\x6c\x5f\166\x65\x72\x69\146\171" === $l4 || "\164\x65\170\164" === $Vi->basetype && "\160\150\x6f\156\x65\x5f\x76\145\x72\151\146\x79" === $l4)) {
            goto x2;
        }
        $this->checkIfVerificationCodeNotEntered($l4, $ia, $Vi);
        $this->checkIfVerificationNotStarted($ia, $Vi);
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto mo;
        }
        $this->processEmail($ia, $Vi);
        mo:
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto DZ;
        }
        $this->process_phone_number($ia, $Vi);
        DZ:
        if (!empty($ia->get_invalid_fields())) {
            goto Y1;
        }
        if ($this->processOTPEntered($l4)) {
            goto ml;
        }
        $ia->invalidate($Vi, MoUtility::get_invalid_otp_method());
        ml:
        Y1:
        x2:
        return $ia;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    private function processOTPEntered($l4)
    {
        $x_ = $this->get_verification_type();
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto Dr;
        }
        $this->validate_challenge($x_, $l4, null);
        Dr:
        return SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_);
    }
    private function processEmail(&$ia, $Vi)
    {
        if (SessionUtils::is_email_submitted_and_verified_match($this->form_session_var)) {
            goto yq;
        }
        $ia->invalidate($Vi, mo_(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH)));
        yq:
    }
    private function process_phone_number(&$ia, $Vi)
    {
        if (Sessionutils::is_phone_submitted_and_verified_match($this->form_session_var)) {
            goto tt;
        }
        $ia->invalidate($Vi, mo_(MoMessages::showMessage(MoMessages::PHONE_MISMATCH)));
        tt:
    }
    private function checkIfVerificationNotStarted(&$ia, $Vi)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Jh;
        }
        $ia->invalidate($Vi, mo_(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE)));
        Jh:
    }
    private function checkIfVerificationCodeNotEntered($l4, &$ia, $Vi)
    {
        if (MoUtility::sanitize_check($l4, $_REQUEST)) {
            goto mk;
        }
        $ia->invalidate($Vi, wpcf7_get_message("\151\156\x76\x61\x6c\151\144\x5f\x72\x65\x71\x75\x69\162\145\144"));
        mk:
    }
    public function cf7_shortcode($ez)
    {
        return;
    }
    public function miniorange_cf7_script()
    {
        wp_register_script("\x6d\x6f\x63\146\x37", MOV_URL . "\x69\156\143\154\165\144\x65\x73\57\152\163\57\x6d\157\x63\x66\67\x2e\155\x69\156\56\152\163", array("\152\161\x75\145\162\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\157\143\x66\67", "\155\157\x63\x66\x37", array("\x73\151\x74\145\x55\122\114" => wp_ajax_url(), "\x6f\x74\160\x54\x79\x70\x65" => $this->otp_type, "\156\157\156\143\x65" => wp_create_nonce($this->nonce), "\146\x69\145\154\144" => $this->otp_type === $this->type_phone_tag ? "\155\157\x5f\160\150\157\x6e\x65" : $this->email_key, "\151\x6d\147\125\x52\x4c" => MOV_LOADER_URL, "\147\141\143\x74\x69\x6f\156" => $this->generate_otp_action));
        wp_enqueue_script("\x6d\157\143\x66\67");
    }
    public function unset_session($ia)
    {
        $this->unset_otp_session_variables();
        return $ia;
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled && $this->otp_type === $this->type_phone_tag)) {
            goto ev;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        ev:
        return $hG;
    }
    private function emailKeyValidationCheck()
    {
        if (!($this->otp_type === $this->type_email_tag && MoUtility::is_blank($this->email_key))) {
            goto yI;
        }
        do_action("\x6d\x6f\x5f\162\x65\147\x69\x73\164\162\141\164\x69\157\156\137\163\150\157\167\x5f\155\x65\163\163\x61\x67\145", MoMessages::showMessage(BaseMessages::CF7_PROVIDE_EMAIL_KEY), MoConstants::ERROR);
        return false;
        yI:
        return true;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Vo;
        }
        return;
        Vo:
        $this->is_form_enabled = $this->sanitize_form_post("\x63\x66\x37\x5f\143\157\156\x74\141\143\x74\x5f\145\x6e\x61\x62\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\143\x66\67\x5f\x63\157\x6e\x74\x61\x63\x74\137\164\171\x70\145");
        $this->email_key = $this->sanitize_form_post("\x63\x66\67\137\x65\155\x61\151\154\x5f\146\151\x65\x6c\144\x5f\153\145\x79");
        if (!($this->basic_validation_check(BaseMessages::CF7_CHOOSE) && $this->emailKeyValidationCheck())) {
            goto Se;
        }
        update_mo_option("\x63\x66\67\137\143\157\x6e\164\x61\143\164\137\145\x6e\141\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\x63\146\67\137\143\x6f\x6e\x74\x61\x63\164\x5f\x74\171\x70\145", $this->otp_type);
        update_mo_option("\143\146\x37\x5f\x65\x6d\x61\151\154\x5f\153\x65\171", $this->email_key);
        Se:
    }
}
oO:
