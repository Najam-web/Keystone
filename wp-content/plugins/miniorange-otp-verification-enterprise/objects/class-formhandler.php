<?php


namespace OTP\Objects;

if (defined("\101\x42\123\120\x41\124\110")) {
    goto Dsh;
}
exit;
Dsh:
use OTP\Helper\FormList;
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Helper\MoPHPSessions;
if (class_exists("\106\x6f\162\x6d\x48\x61\x6e\x64\x6c\145\162")) {
    goto PGg;
}
class FormHandler
{
    protected $type_phone_tag;
    protected $type_email_tag;
    protected $type_both_tag;
    protected $form_key;
    protected $verify_field_meta_key;
    protected $form_name;
    protected $otp_type;
    protected $phone_form_id;
    protected $is_form_enabled;
    protected $restrict_duplicates;
    protected $by_pass_login;
    protected $is_login_or_social_form;
    protected $is_ajax_form;
    protected $phone_key;
    protected $email_key;
    protected $button_text;
    protected $button_css;
    protected $verify_button_text;
    protected $enter_otp_text;
    protected $form_details;
    protected $disable_auto_activate;
    protected $form_session_var;
    protected $form_session_var2;
    protected $nonce = "\146\157\162\155\x5f\156\157\156\143\x65";
    protected $admin_nonce = "\x6d\157\137\x61\144\x6d\x69\x6e\137\x61\143\164\151\x6f\x6e\x73";
    protected $tx_session_id = FormSessionVars::TX_SESSION_ID;
    protected $form_option = "\x6d\157\x5f\143\x75\163\164\157\x6d\145\162\x5f\x76\141\154\151\x64\141\x74\x69\x6f\156\x5f\x73\145\x74\x74\151\x6e\x67\163";
    protected $generate_otp_action;
    protected $validate_otp_action;
    protected $nonce_key = "\163\145\143\x75\162\x69\164\171";
    protected $is_add_on_form = false;
    protected $form_documents = array();
    const VALIDATED = "\126\101\114\x49\104\x41\124\x45\x44";
    const VERIFICATION_FAILED = "\166\145\162\x69\x66\151\143\141\x74\151\x6f\156\137\146\141\151\x6c\x65\x64";
    const VALIDATION_CHECKED = "\x76\x61\x6c\151\x64\141\x74\x69\x6f\x6e\103\150\145\x63\153\145\x64";
    protected function __construct()
    {
        add_action("\x61\144\155\151\x6e\x5f\x69\x6e\x69\164", array($this, "\x68\x61\x6e\x64\154\x65\x5f\x66\157\162\155\x5f\157\160\164\x69\x6f\156\163"), 2);
        if ($this->is_form_enabled()) {
            goto LCg;
        }
        return;
        LCg:
        add_action("\151\x6e\x69\x74", array($this, "\150\141\x6e\144\154\145\x5f\x66\157\x72\x6d"), 1);
        add_filter("\155\157\137\160\x68\157\156\x65\x5f\144\162\x6f\160\x64\x6f\x77\x6e\137\x73\145\x6c\x65\x63\x74\157\x72", array($this, "\147\x65\x74\137\160\150\157\156\x65\137\156\x75\155\x62\x65\x72\137\163\x65\x6c\x65\143\x74\x6f\x72"), 1, 1);
        add_filter("\151\163\x5f\141\152\141\170\x5f\146\157\x72\x6d", array($this, "\151\163\137\141\x6a\x61\170\x5f\146\157\x72\x6d\137\x69\x6e\137\x70\154\x61\171"), 1, 1);
        $au = apply_filters("\x69\163\x5f\141\x6a\x61\x78\x5f\x66\157\162\x6d", false);
        if (!(SessionUtils::is_otp_initialized($this->form_session_var) || SessionUtils::is_otp_initialized($this->form_session_var2))) {
            goto Ku5;
        }
        add_action("\157\164\160\137\x76\145\162\151\x66\x69\x63\x61\x74\151\157\x6e\137\x73\x75\x63\143\145\163\163\x66\165\154", array($this, "\150\141\156\x64\154\145\137\160\x6f\x73\164\137\166\145\x72\x69\146\151\x63\x61\164\151\x6f\x6e"), 1, 7);
        add_action("\157\x74\160\x5f\166\x65\x72\x69\146\151\x63\141\164\x69\x6f\156\x5f\x66\x61\151\154\145\x64", array($this, "\x68\141\x6e\144\154\145\137\x66\x61\151\154\x65\x64\137\x76\x65\x72\x69\146\151\x63\x61\x74\151\157\156"), 1, 4);
        if ($au) {
            goto KTf;
        }
        add_filter("\x6d\157\137\157\164\160\x5f\x76\x65\162\151\x66\x69\143\141\164\151\x6f\x6e\137\x6d\x69\163\x6d\x61\164\x63\150\137\146\157\162\137\x70\x6f\160\165\x70\x5f\x66\157\x72\155\163", array($this, "\x67\145\x74\137\145\x6d\141\151\154\137\x70\x68\157\156\x65\x5f\x64\141\164\141"));
        KTf:
        add_action("\x75\x6e\x73\x65\164\x5f\x73\145\x73\163\151\x6f\x6e\137\x76\x61\162\x69\141\x62\154\x65", array($this, "\165\156\x73\x65\x74\x5f\157\x74\160\137\163\145\163\163\151\157\156\137\166\141\162\x69\141\x62\154\145\x73"), 1, 0);
        Ku5:
        add_filter("\x69\163\137\x6c\157\x67\x69\x6e\x5f\x6f\x72\x5f\x73\x6f\143\x69\x61\154\137\x66\x6f\162\x6d", array($this, "\151\163\137\x6c\157\147\x69\x6e\x5f\x6f\x72\137\x73\157\x63\151\x61\x6c\x5f\146\157\x72\x6d"), 1, 1);
        if (!(get_mo_option("\141\165\164\157\146\x69\154\x6c\137\x6f\164\x70\137\x65\156\141\x62\x6c\x65\x64") && wp_is_mobile())) {
            goto vSH;
        }
        add_action("\x77\160\x5f\x65\156\x71\165\x65\x75\x65\137\163\143\162\151\x70\x74\x73", array($this, "\155\157\x5f\x61\165\164\x6f\146\x69\x6c\x6c\137\x73\143\x72\151\160\164\137\x6c\157\x61\x64"));
        vSH:
        add_action("\x77\160\137\145\156\161\165\x65\165\145\137\163\143\x72\151\160\x74\163", array($this, "\155\157\x5f\x6f\x74\160\137\x61\154\x70\x68\x61\156\x75\155\x65\x72\151\x63\137\x73\x63\x72\x69\x70\164"));
        $rx = FormList::instance();
        $rx->add($this->get_form_key(), $this);
    }
    public function is_login_or_social_form($aUb)
    {
        return SessionUtils::is_otp_initialized($this->form_session_var) || SessionUtils::is_otp_initialized($this->form_session_var2) ? $this->get_is_login_or_social_form() : $aUb;
    }
    public function mo_otp_alphanumeric_script()
    {
        wp_register_script("\155\157\157\x74\x70\141\x6c\160\150\141\156\165\155\x65\162\x69\143", MOV_URL . "\151\x6e\x63\x6c\x75\x64\x65\163\57\x6a\163\57\155\x6f\x6f\164\160\x61\154\160\150\141\156\x75\155\145\162\x69\143\56\x6d\x69\156\56\x6a\163", array("\x6a\x71\x75\145\162\x79"), MOV_VERSION, true);
        wp_localize_script("\155\157\x6f\164\160\x61\154\160\x68\141\x6e\165\155\x65\162\151\143", "\155\157\x6f\x74\160\141\x6c\160\x68\141\x6e\165\155\145\162\x69\143", array("\x69\156\x70\165\164\x5f\160\141\164\x74\x65\162\x6e" => MoConstants::POPUP_INPUT_PATTERN));
        wp_enqueue_script("\x6d\x6f\x6f\x74\x70\x61\154\160\150\141\156\165\155\145\x72\x69\143");
    }
    public function mo_autofill_script_load()
    {
        wp_register_script("\155\157\141\165\164\x6f\x66\151\154\x6c", MOV_URL . "\x69\156\x63\x6c\165\144\145\163\57\x6a\x73\57\155\x6f\x61\165\164\x6f\146\151\154\154\x2e\x6d\151\156\56\152\x73", array("\x6a\161\x75\x65\162\x79"), MOV_VERSION, true);
        wp_localize_script("\155\x6f\x61\165\164\x6f\146\151\x6c\154", "\155\157\141\165\164\157\146\x69\x6c\154", array());
        wp_enqueue_script("\155\157\141\165\164\x6f\x66\151\154\154");
    }
    public function is_ajax_form_in_play($Uf)
    {
        return SessionUtils::is_otp_initialized($this->form_session_var) ? $this->is_ajax_form : $Uf;
    }
    public function sanitize_form_post($Q1, $rs = null)
    {
        $Q1 = (null === $rs ? "\x6d\157\x5f\x63\x75\163\164\x6f\155\145\x72\x5f\166\141\154\x69\144\x61\164\x69\x6f\x6e\x5f" : '') . $Q1;
        if (!(!current_user_can("\x6d\x61\x6e\141\x67\x65\137\157\160\x74\151\x6f\x6e\x73") || !check_admin_referer($this->admin_nonce))) {
            goto fAO;
        }
        return;
        fAO:
        return MoUtility::sanitize_check($Q1, $_POST);
    }
    public function send_challenge($rC, $G6, $errors, $VG = null, $CY = "\x65\x6d\141\151\x6c", $z9 = '', $Q3 = null, $pC = false, $bx = null)
    {
        if (empty($this->form_name)) {
            goto lAs;
        }
        MoPHPSessions::add_session_var("\x63\165\162\162\x65\156\x74\x5f\146\157\162\155\x5f\156\141\x6d\145", $this->form_name);
        lAs:
        do_action("\x6d\x6f\137\x67\x65\156\x65\162\141\x74\x65\137\157\x74\160", $rC, $G6, $errors, $VG, $CY, $z9, $Q3, $pC, $bx);
    }
    public function validate_challenge($CY, $MgO = "\155\157\x5f\157\x74\x70\x5f\164\x6f\x6b\x65\156", $AQ = null)
    {
        do_action("\x6d\x6f\137\166\141\x6c\151\144\x61\x74\x65\x5f\157\x74\x70", $CY, $MgO, $AQ);
    }
    public function basic_validation_check($DN)
    {
        if (!($this->is_form_enabled() && MoUtility::is_blank($this->otp_type))) {
            goto bPF;
        }
        do_action("\155\x6f\137\162\x65\147\151\163\164\x72\x61\164\x69\157\156\x5f\x73\x68\157\x77\137\x6d\145\163\163\141\x67\145", MoMessages::showMessage($DN), MoConstants::ERROR);
        return false;
        bPF:
        return true;
    }
    public function get_verification_type()
    {
        $upk = array($this->type_phone_tag => VerificationType::PHONE, $this->type_email_tag => VerificationType::EMAIL, $this->type_both_tag => VerificationType::BOTH);
        return MoUtility::is_blank($this->otp_type) ? false : $upk[$this->otp_type];
    }
    protected function validate_ajax_request()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Ba_;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        Ba_:
    }
    protected function ajax_processing_fields()
    {
        $upk = array($this->type_phone_tag => array(VerificationType::PHONE), $this->type_email_tag => array(VerificationType::EMAIL), $this->type_both_tag => array(VerificationType::PHONE, VerificationType::EMAIL));
        return $upk[$this->otp_type];
    }
    public function get_phone_html_tag()
    {
        return $this->type_phone_tag;
    }
    public function get_email_html_tag()
    {
        return $this->type_email_tag;
    }
    public function get_both_html_tag()
    {
        return $this->type_both_tag;
    }
    public function get_form_key()
    {
        return $this->form_key;
    }
    public function get_verify_field_key()
    {
        return $this->verify_field_meta_key;
    }
    public function get_form_name()
    {
        return $this->form_name;
    }
    public function get_otp_type_enabled()
    {
        return $this->otp_type;
    }
    public function disable_auto_activation()
    {
        return $this->disable_auto_activate;
    }
    public function get_phone_key_details()
    {
        $Yur = $this->get_phone_key_option_name();
        if (empty($Yur)) {
            goto Z0i;
        }
        return get_mo_option($Yur);
        Z0i:
        return $this->phone_key;
    }
    protected function get_phone_key_option_name()
    {
        return null;
    }
    public function get_email_key_details()
    {
        return $this->email_key;
    }
    public function is_form_enabled()
    {
        return $this->is_form_enabled;
    }
    public function get_button_text()
    {
        return mo_($this->button_text);
    }
    public function get_button_css()
    {
        return mo_($this->button_css);
    }
    public function get_verify_button_text()
    {
        return mo_($this->verify_button_text);
    }
    public function get_enter_otp_field_text()
    {
        return mo_($this->enter_otp_text);
    }
    public function get_form_details()
    {
        return $this->form_details;
    }
    public function restrict_duplicates()
    {
        return $this->restrict_duplicates;
    }
    public function bypass_for_logged_in_users()
    {
        return $this->by_pass_login;
    }
    public function get_is_login_or_social_form()
    {
        return (bool) $this->is_login_or_social_form;
    }
    public function get_form_option()
    {
        return $this->form_option;
    }
    public function is_ajax_form()
    {
        return $this->is_ajax_form;
    }
    public function is_add_on_form()
    {
        return $this->is_add_on_form;
    }
    public function get_form_documents()
    {
        return $this->form_documents;
    }
}
PGg:
