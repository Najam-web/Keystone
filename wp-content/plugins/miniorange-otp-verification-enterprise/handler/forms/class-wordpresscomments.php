<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\123\x50\101\x54\x48")) {
    goto Fua;
}
exit;
Fua:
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
use WP_Comment;
if (class_exists("\127\x6f\x72\144\x50\162\145\163\x73\x43\157\x6d\155\x65\x6e\164\163")) {
    goto PIC;
}
class WordPressComments extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WPCOMMENT;
        $this->phone_form_id = "\151\x6e\x70\x75\x74\133\x6e\x61\x6d\145\x3d\x70\x68\157\x6e\x65\x5d";
        $this->form_key = "\127\x50\103\x4f\x4d\115\x45\x4e\x54";
        $this->type_phone_tag = "\x6d\x6f\137\x77\x70\x63\157\155\155\x65\x6e\164\137\160\x68\157\156\145\137\x65\156\141\142\154\x65";
        $this->type_email_tag = "\x6d\x6f\137\x77\x70\143\157\155\x6d\145\x6e\x74\x5f\145\155\x61\151\154\x5f\x65\156\x61\x62\x6c\x65";
        $this->form_name = mo_("\x57\157\162\144\120\x72\x65\163\163\40\103\157\x6d\155\x65\x6e\164\40\x46\x6f\162\155");
        $this->is_form_enabled = get_mo_option("\x77\x70\x63\157\x6d\155\x65\x6e\164\137\x65\156\x61\142\x6c\x65");
        $this->form_documents = MoFormDocs::WP_COMMENT_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\160\x63\157\x6d\x6d\x65\156\x74\137\x65\156\x61\142\x6c\145\x5f\x74\171\160\x65");
        $this->by_pass_login = get_mo_option("\167\x70\143\x6f\155\155\x65\x6e\x74\137\x65\156\x61\x62\x6c\x65\x5f\146\157\162\x5f\x6c\157\147\147\145\x64\151\x6e\137\x75\163\x65\162\x73");
        if (!$this->by_pass_login) {
            goto E5t;
        }
        add_filter("\x63\x6f\155\x6d\145\156\x74\x5f\146\157\162\155\137\x64\x65\x66\x61\x75\x6c\x74\137\146\x69\145\x6c\x64\163", array($this, "\x61\144\x64\137\143\x75\x73\x74\157\x6d\x5f\x66\151\x65\x6c\144\163"), 99, 1);
        goto Bo1;
        E5t:
        add_action("\x63\x6f\x6d\155\x65\156\164\137\146\x6f\x72\x6d\x5f\x6c\x6f\x67\x67\x65\144\137\x69\156\x5f\141\x66\164\x65\x72", array($this, "\x61\144\x64\x5f\x73\x63\162\x69\x70\164\163\137\x61\156\x64\137\x61\144\144\x69\x74\x69\x6f\x6e\141\154\137\146\x69\x65\x6c\x64\163"), 1);
        add_action("\x63\x6f\155\155\x65\x6e\164\137\x66\x6f\162\155\x5f\141\146\x74\x65\162\x5f\146\151\x65\x6c\x64\x73", array($this, "\141\x64\144\x5f\163\x63\162\151\x70\x74\x73\137\x61\x6e\144\137\141\x64\144\151\164\151\157\x6e\x61\x6c\x5f\x66\151\145\154\144\163"), 1);
        Bo1:
        add_filter("\x70\162\145\160\162\157\143\145\163\x73\x5f\x63\x6f\155\x6d\145\156\164", array($this, "\166\x65\x72\151\146\x79\x5f\x63\x6f\155\155\x65\156\x74\137\155\145\x74\141\137\144\x61\164\x61"), 1, 1);
        add_action("\x63\157\x6d\x6d\x65\156\x74\137\160\x6f\163\164", array($this, "\x73\141\166\145\137\x63\157\x6d\155\145\156\x74\137\x6d\145\x74\x61\x5f\x64\141\164\x61"), 1, 1);
        add_action("\141\x64\144\x5f\x6d\145\164\x61\137\x62\157\170\145\163\x5f\x63\157\x6d\x6d\x65\156\x74", array($this, "\x65\170\x74\145\156\144\137\x63\x6f\155\155\145\156\164\x5f\141\x64\144\x5f\x6d\145\164\141\x5f\x62\x6f\x78"), 1, 1);
        add_action("\x65\144\151\x74\137\143\x6f\155\x6d\145\x6e\x74", array($this, "\145\x78\164\x65\156\x64\137\143\157\x6d\155\145\x6e\x74\x5f\x65\x64\x69\x74\x5f\155\145\x74\x61\146\151\x65\154\x64\x73"), 1, 1);
        $G4 = wp_create_nonce("\x77\160\137\x63\x6f\155\x6d\145\x6e\164\x73\x5f\x6e\157\x6e\x63\145");
        if (!(!wp_verify_nonce($G4, "\167\x70\137\143\157\x6d\x6d\145\156\x74\x73\137\x6e\157\156\143\x65") === 1)) {
            goto cAt;
        }
        return;
        cAt:
        $aF = MoUtility::mo_sanitize_array($_POST);
        $B2 = MoUtility::mo_sanitize_array($_GET);
        $this->routeData($aF, $B2);
    }
    private function routeData($aF, $B2)
    {
        if (array_key_exists("\x6f\x70\x74\x69\x6f\156", $B2)) {
            goto AIa;
        }
        return;
        AIa:
        switch (trim(sanitize_text_field($B2["\x6f\160\164\151\157\x6e"]))) {
            case "\x6d\157\55\x63\x6f\155\x6d\145\x6e\x74\x73\55\x76\145\x72\x69\146\171":
                $this->startOTPVerificationProcess($aF);
                goto pA2;
        }
        z7i:
        pA2:
    }
    private function startOTPVerificationProcess($B2)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        $G6 = is_email($B2["\165\x73\145\x72\x5f\145\155\141\151\x6c"]) ? sanitize_email($B2["\x75\163\x65\162\137\x65\155\141\x69\x6c"]) : sanitize_text_field($B2["\165\163\x65\x72\137\145\155\141\x69\x6c"]);
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0 && MoUtility::sanitize_check("\165\163\145\x72\137\x65\x6d\141\x69\x6c", $B2)) {
            goto cUk;
        }
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && MoUtility::sanitize_check("\165\x73\145\162\x5f\160\150\x6f\x6e\145", $B2)) {
            goto FGV;
        }
        $DN = strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? MoMessages::showMessage(MoMessages::ENTER_PHONE) : MoMessages::showMessage(MoMessages::ENTER_EMAIL);
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        goto Bfx;
        cUk:
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge('', $G6, null, '', VerificationType::EMAIL);
        goto Bfx;
        FGV:
        SessionUtils::add_phone_verified($this->form_session_var, trim(sanitize_text_field($B2["\165\163\145\162\137\160\150\157\156\145"])));
        $this->send_challenge('', '', null, trim(sanitize_text_field($B2["\165\x73\145\162\137\160\150\157\156\x65"])), VerificationType::PHONE);
        Bfx:
    }
    public function extend_comment_edit_metafields($wY)
    {
        $G4 = wp_create_nonce("\x77\x70\x5f\x63\x6f\x6d\x6d\145\156\x74\163\x5f\x6e\x6f\x6e\x63\145");
        if (wp_verify_nonce($G4, "\167\x70\x5f\143\x6f\x6d\x6d\145\x6e\164\163\137\156\x6f\156\143\x65")) {
            goto W3S;
        }
        return;
        W3S:
        $aF = MoUtility::mo_sanitize_array($_POST);
        if (!(!isset($aF["\x65\x78\x74\145\156\x64\137\143\157\x6d\155\145\x6e\164\137\165\160\x64\x61\x74\x65"]) || !wp_verify_nonce(sanitize_text_field($aF["\145\170\x74\x65\156\144\x5f\x63\157\155\x6d\x65\x6e\164\137\165\x70\144\x61\164\x65"]), "\145\x78\x74\145\x6e\144\x5f\143\157\x6d\x6d\x65\156\x74\x5f\165\160\144\141\164\145"))) {
            goto pXC;
        }
        return;
        pXC:
        if (isset($aF["\x70\x68\157\156\x65"]) && sanitize_text_field($aF["\x70\150\x6f\156\145"]) !== '') {
            goto Nhz;
        }
        delete_comment_meta($wY, "\x70\150\x6f\156\x65");
        goto pPH;
        Nhz:
        $ye = sanitize_text_field($aF["\x70\150\x6f\x6e\x65"]);
        $ye = wp_filter_nohtml_kses($ye);
        update_comment_meta($wY, "\160\150\157\x6e\145", $ye);
        pPH:
    }
    public function extend_comment_add_meta_box()
    {
        add_meta_box("\x74\151\164\154\145", mo_("\x45\x78\x74\x72\141\40\x46\x69\145\154\144\x73"), array($this, "\x65\170\164\145\156\x64\x5f\x63\157\x6d\155\145\156\x74\x5f\x6d\145\x74\141\x5f\142\157\170"), "\x63\157\x6d\155\x65\156\x74", "\x6e\157\162\x6d\x61\x6c", "\x68\151\x67\150");
    }
    private function extend_comment_meta_box($se)
    {
        $ye = get_comment_meta($se->comment_ID, "\x70\x68\157\x6e\145", true);
        wp_nonce_field("\145\x78\x74\145\x6e\x64\x5f\x63\x6f\x6d\x6d\x65\156\x74\x5f\165\160\144\x61\x74\x65", "\145\170\x74\x65\x6e\x64\137\143\157\155\155\x65\156\164\137\x75\160\x64\141\164\x65", false);
        echo "\x3c\164\141\142\x6c\x65\x20\x63\x6c\x61\163\163\75\42\x66\157\x72\155\x2d\164\x61\x62\x6c\145\40\145\144\x69\x74\143\157\155\155\x65\156\164\42\76\15\12\40\x20\40\40\40\x20\x20\x20\40\x20\x20\x20\40\x20\40\x20\x3c\164\142\157\x64\171\76\15\xa\40\40\x20\40\x20\40\x20\x20\x20\40\40\40\x20\x20\x20\40\74\164\x72\x3e\15\xa\40\x20\x20\x20\x20\x20\40\40\x20\x20\x20\x20\x20\x20\40\x20\40\x20\40\x20\x3c\164\144\x20\x63\154\141\x73\163\75\x22\146\x69\x72\163\164\x22\x3e\74\x6c\141\x62\145\154\x20\146\x6f\x72\75\x22\160\x68\x6f\156\145\x22\x3e" . esc_html(mo_("\x50\x68\x6f\x6e\145")) . "\x3a\x3c\x2f\x6c\x61\142\x65\x6c\x3e\x3c\57\164\144\x3e\15\12\40\x20\40\x20\x20\40\40\40\x20\x20\x20\x20\40\x20\x20\40\x20\x20\40\x20\74\x74\144\76\x3c\151\x6e\x70\165\x74\40\x74\x79\x70\145\75\x22\x74\145\170\164\x22\40\x6e\141\x6d\x65\75\42\x70\150\157\x6e\x65\x22\x20\163\x69\x7a\145\x3d\x22\x33\60\x22\x20\x76\141\154\165\x65\75\42" . esc_attr($ye) . "\x22\40\x69\x64\x3d\x22\160\150\x6f\156\x65\42\76\x3c\x2f\164\x64\76\xd\xa\40\x20\x20\x20\x20\x20\40\40\40\40\x20\40\40\40\x20\40\x3c\57\164\x72\76\15\12\40\40\40\40\x20\40\40\40\x20\40\40\40\x20\x20\x20\40\x3c\57\x74\x62\x6f\x64\x79\76\xd\12\x20\x20\x20\x20\40\40\40\40\40\x20\x20\40\x3c\x2f\164\x61\x62\154\145\x3e";
    }
    public function verify_comment_meta_data($Db)
    {
        if (!(isset($_POST["\137\167\x70\x5f\165\156\x66\151\154\x74\x65\x72\145\144\x5f\150\x74\x6d\x6c\137\143\157\155\155\145\156\164"]) && isset($_POST["\143\157\x6d\x6d\145\156\164\x5f\x70\157\163\164\x5f\x49\104"]))) {
            goto w71;
        }
        if (wp_verify_nonce(sanitize_key($_POST["\x5f\x77\x70\x5f\165\156\146\x69\154\x74\x65\x72\145\144\137\x68\164\155\154\137\143\x6f\x6d\155\x65\156\164"]), "\x75\156\x66\151\x6c\164\x65\162\x65\x64\x2d\150\x74\155\154\55\x63\157\155\155\145\x6e\164\137" . sanitize_text_field(wp_unslash($_POST["\143\157\x6d\155\145\x6e\164\137\x70\x6f\163\164\137\x49\104"])))) {
            goto m2M;
        }
        return;
        m2M:
        w71:
        $aF = MoUtility::mo_sanitize_array($_POST);
        $x_ = $this->get_verification_type();
        if (!($this->by_pass_login && is_user_logged_in())) {
            goto auk;
        }
        return $Db;
        auk:
        if (!(!isset($aF["\x70\150\x6f\x6e\x65"]) && strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto tBt;
        }
        wp_die("\x3c\163\x74\162\157\x6e\x67\76\105\162\162\157\162\72\x3c\57\163\x74\162\157\156\x67\x3e\40" . esc_attr(MoMessages::showMessage(MoMessages::WPCOMMNENT_PHONE_ENTER)), "\103\x6f\155\155\145\x6e\x74\x20\x53\165\x62\155\x69\x73\x73\x69\157\x6e\40\x46\141\151\x6c\165\162\x65", array("\142\x61\143\x6b\x5f\154\x69\156\153" => true));
        tBt:
        if (isset($aF["\166\145\x72\x69\146\171\157\164\160"])) {
            goto n8t;
        }
        wp_die("\x3c\x73\x74\x72\157\156\147\76\105\162\162\x6f\x72\72\74\x2f\x73\x74\x72\157\x6e\x67\x3e\40" . esc_attr(MoMessages::showMessage(MoMessages::WPCOMMNENT_VERIFY_ENTER)), "\103\157\x6d\155\x65\156\x74\x20\123\x75\142\155\x69\163\163\x69\157\x6e\40\x46\141\x69\154\165\162\x65", array("\x62\141\143\153\137\154\x69\x6e\x6b" => true));
        n8t:
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Uv9;
        }
        wp_die("\74\163\164\162\x6f\156\147\x3e\x45\x72\x72\x6f\x72\72\x3c\x2f\x73\164\162\x6f\156\147\76\40" . esc_attr(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE)), "\x43\157\155\x6d\x65\156\164\x20\x53\165\x62\155\x69\x73\x73\x69\157\x6e\40\106\141\x69\154\x75\162\x65", array("\x62\141\x63\x6b\137\154\151\156\153" => true));
        Uv9:
        if (!(VerificationType::EMAIL === $x_ && !SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($aF["\145\x6d\x61\x69\154"])))) {
            goto EQC;
        }
        wp_die("\74\163\164\162\157\156\147\x3e\105\x72\162\157\x72\72\x3c\57\163\x74\162\x6f\156\147\76\x20" . esc_attr(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH)), "\x43\x6f\x6d\x6d\145\156\x74\40\123\165\x62\x6d\151\163\x73\x69\157\x6e\x20\x46\141\x69\154\165\x72\x65", array("\142\141\143\x6b\137\x6c\151\x6e\x6b" => true));
        EQC:
        if (!(VerificationType::PHONE === $x_ && !SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($aF["\x70\150\x6f\156\x65"])))) {
            goto Osa;
        }
        wp_die("\x3c\163\164\162\157\x6e\147\76\105\162\162\157\x72\72\x3c\57\x73\164\x72\157\x6e\x67\76\40" . esc_attr(MoMessages::showMessage(MoMessages::PHONE_MISMATCH)), "\x43\157\x6d\155\x65\156\164\40\x53\x75\x62\x6d\x69\163\x73\151\x6f\x6e\x20\x46\x61\x69\154\165\162\145", array("\x62\141\143\x6b\137\154\x69\x6e\x6b" => true));
        Osa:
        $this->validate_challenge($x_, null, sanitize_text_field($aF["\x76\x65\162\x69\146\x79\x6f\164\x70"]));
        return $Db;
    }
    public function add_scripts_and_additional_fields()
    {
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto nsq;
        }
        echo wp_kses($this->getFieldHTML("\x65\155\141\x69\154"), MoUtility::mo_allow_html_array());
        nsq:
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto ldb;
        }
        echo wp_kses($this->getFieldHTML("\x70\150\157\x6e\145"), MoUtility::mo_allow_html_array());
        ldb:
        echo wp_kses($this->getFieldHTML("\x76\145\162\151\146\171\x6f\x74\160"), MoUtility::mo_allow_html_array());
    }
    public function add_custom_fields($GK)
    {
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto HF7;
        }
        $GK["\145\155\141\151\154"] = $this->getFieldHTML("\x65\155\141\x69\154");
        HF7:
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto mcl;
        }
        $GK["\x70\x68\x6f\x6e\x65"] = $this->getFieldHTML("\160\x68\x6f\x6e\x65");
        mcl:
        $GK["\166\x65\x72\x69\146\171\157\x74\x70"] = $this->getFieldHTML("\166\x65\162\x69\146\x79\x6f\x74\160");
        return $GK;
    }
    private function getFieldHTML($vS)
    {
        $So = array("\145\155\141\151\x6c" => (!is_user_logged_in() && !$this->by_pass_login ? '' : "\74\160\x20\x63\x6c\141\x73\163\75\42\x63\157\x6d\155\145\x6e\x74\x2d\146\x6f\x72\x6d\x2d\145\155\141\151\154\42\76" . "\74\x6c\x61\142\x65\154\x20\146\157\162\75\x22\x65\x6d\141\x69\x6c\42\x3e" . mo_("\x45\x6d\x61\151\154\x20\x2a") . "\74\57\x6c\x61\x62\x65\154\76" . "\x3c\x69\x6e\x70\165\164\x20\151\144\x3d\42\145\155\x61\x69\154\x22\40\156\141\x6d\145\x3d\42\x65\x6d\x61\x69\x6c\x22\x20\x74\171\x70\145\75\42\x74\x65\170\x74\42\40\163\151\172\x65\x3d\x22\63\60\x22\40\x20\164\x61\x62\151\156\x64\x65\x78\75\x22\64\42\x20\57\x3e" . "\x3c\57\160\76") . $this->get_otp_html_content("\x65\x6d\x61\151\x6c"), "\160\x68\157\156\x65" => "\74\160\40\143\154\x61\x73\163\x3d\42\143\x6f\155\x6d\x65\156\164\x2d\x66\x6f\x72\x6d\55\x65\x6d\141\x69\x6c\x22\76" . "\x3c\x6c\141\x62\145\154\x20\146\x6f\162\75\42\160\150\157\x6e\x65\x22\x3e" . mo_("\x50\150\157\156\x65\x20\52") . "\74\x2f\x6c\x61\x62\145\154\x3e" . "\74\x69\156\160\x75\x74\40\151\x64\75\42\160\x68\x6f\156\x65\42\x20\x6e\141\155\x65\75\42\160\x68\x6f\156\x65\42\x20\164\171\160\145\x3d\x22\164\x65\170\x74\42\40\x73\x69\x7a\145\x3d\42\x33\x30\x22\x20\40\164\141\142\x69\x6e\144\x65\170\x3d\x22\x34\x22\40\57\x3e" . "\x3c\57\x70\x3e" . $this->get_otp_html_content("\160\x68\x6f\x6e\145"), "\x76\x65\x72\x69\x66\x79\x6f\x74\160" => "\x3c\160\40\143\154\141\163\x73\75\x22\143\157\155\x6d\x65\x6e\164\55\146\x6f\x72\155\x2d\145\155\x61\151\154\x22\x3e" . "\x3c\154\141\x62\x65\x6c\x20\x66\157\162\75\x22\166\145\162\x69\146\x79\x6f\x74\x70\42\x3e" . mo_("\x56\x65\x72\x69\146\151\x63\x61\164\151\x6f\156\x20\x43\157\144\145") . "\74\57\154\x61\x62\145\x6c\76" . "\74\151\x6e\160\165\x74\40\151\144\x3d\42\x76\x65\x72\151\x66\x79\157\x74\x70\42\x20\x6e\x61\155\x65\75\42\x76\145\x72\x69\146\171\x6f\x74\x70\42\x20\x74\x79\160\x65\75\42\164\145\170\x74\x22\x20\163\x69\172\x65\75\42\x33\x30\42\40\x20\164\141\142\151\x6e\x64\x65\170\x3d\x22\x34\x22\40\x2f\x3e" . "\74\x2f\x70\76\74\x62\162\76");
        return $So[$vS];
    }
    private function get_otp_html_content($Cx)
    {
        $Hb = "\74\x64\x69\x76\x20\143\x6c\141\163\163\x3d\40\x27\x6d\x6f\154\x6f\x61\x64\145\x72\47\76\74\x2f\x64\x69\x76\x3e";
        $Nx = "\74\x64\x69\166\40\163\x74\x79\154\x65\75\42\x6d\141\162\147\x69\x6e\x2d\x62\x6f\x74\164\157\x6d\x3a\x33\x25\x22\76\74\151\156\x70\165\x74\x20\x74\x79\x70\x65\75\x22\142\x75\x74\x74\157\x6e\42\x20\143\x6c\141\x73\x73\x3d\42\142\165\x74\164\157\x6e\x20\x61\x6c\x74\42\40\x73\x74\171\154\145\75\42\x77\151\x64\x74\150\x3a\61\60\60\x25\x22\40\x69\x64\75\x22\155\x69\156\x69\x6f\162\x61\x6e\x67\145\137\157\164\160\137\164\x6f\153\145\156\137\163\165\x62\x6d\x69\x74\x22\40";
        $Nx .= strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\164\151\164\x6c\x65\x3d\42\120\x6c\145\x61\163\x65\40\x45\x6e\x74\x65\x72\40\141\x20\160\150\157\156\x65\x20\156\165\155\142\x65\162\40\164\x6f\x20\145\x6e\x61\142\154\145\40\164\x68\x69\163\x2e\x22\x20" : "\x74\151\x74\154\145\x3d\42\x50\x6c\x65\141\163\x65\40\x45\x6e\x74\x65\162\40\141\x20\x65\155\x61\151\154\40\156\165\155\142\x65\x72\x20\x74\157\40\145\x6e\141\142\x6c\145\x20\164\x68\x69\163\x2e\42\x20";
        $Nx .= strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\166\141\x6c\x75\x65\x3d\x22\103\154\x69\x63\x6b\x20\x68\145\x72\x65\40\164\x6f\x20\x76\x65\162\151\x66\171\x20\x79\157\x75\x72\x20\120\x68\157\x6e\145\42\x3e" : "\x76\141\x6c\x75\145\x3d\42\x43\154\x69\x63\153\40\x68\145\x72\x65\x20\164\x6f\x20\x76\145\x72\x69\146\171\40\x79\x6f\x75\162\x20\105\x6d\x61\151\154\42\x3e";
        $Nx .= "\74\144\151\166\x20\x69\144\x3d\42\x6d\x6f\x5f\155\145\x73\x73\x61\x67\145\42\x20\x68\151\x64\144\x65\x6e\75\42\42\40\163\x74\x79\154\x65\x3d\42\x62\141\x63\153\x67\162\157\165\156\x64\x2d\143\x6f\x6c\157\x72\x3a\40\x23\x66\67\x66\x36\x66\x37\x3b\160\141\x64\x64\151\x6e\x67\x3a\x20\61\x65\x6d\40\x32\145\x6d\x20\x31\145\x6d\x20\x33\x2e\65\145\x6d\x3b\42\x3e\x3c\x2f\144\x69\x76\76\x3c\x2f\x64\151\166\76";
        $Nx .= "\x3c\x73\143\162\x69\160\164\x3e\x6a\121\165\145\162\x79\50\x64\x6f\x63\165\155\145\156\x74\x29\56\x72\145\x61\144\x79\50\x66\165\156\x63\x74\151\157\156\x28\x29\173\44\x6d\x6f\75\x6a\x51\x75\145\162\x79\x3b\44\155\157\50\x22\43\155\x69\x6e\151\x6f\x72\x61\x6e\x67\145\x5f\x6f\164\x70\137\164\157\153\x65\x6e\x5f\163\165\x62\x6d\151\x74\x22\x29\56\143\x6c\x69\x63\x6b\x28\x66\165\x6e\x63\x74\x69\x6f\x6e\50\x6f\51\173";
        $Nx .= "\x76\x61\x72\x20\145\x3d\x24\x6d\x6f\50\42\151\156\x70\165\x74\x5b\156\x61\x6d\x65\x3d" . $Cx . "\135\x22\x29\x2e\x76\141\x6c\x28\x29\x3b\x24\155\157\50\x22\x23\x6d\157\137\155\145\163\x73\x61\147\x65\42\51\56\145\155\x70\x74\x79\x28\51\x2c\44\155\x6f\x28\42\x23\x6d\157\137\155\145\163\x73\141\x67\x65\42\51\x2e\x61\x70\x70\x65\x6e\144\x28\42" . $Hb . "\x22\x29\54";
        $Nx .= "\44\x6d\157\x28\x22\x23\155\x6f\x5f\x6d\145\163\163\x61\x67\x65\42\x29\x2e\x73\x68\157\x77\50\x29\x2c\x24\155\x6f\56\x61\x6a\141\170\x28\173\x75\162\x6c\x3a\42" . site_url() . "\x2f\77\157\160\164\151\x6f\x6e\75\x6d\157\55\143\x6f\x6d\155\x65\x6e\164\x73\55\166\x65\x72\151\146\171\x22\x2c\x74\171\160\145\x3a\42\120\117\123\124\x22\54";
        $Nx .= "\x64\x61\x74\x61\x3a\x7b\165\163\145\162\x5f\x70\x68\x6f\x6e\x65\72\x65\x2c\x75\x73\x65\x72\x5f\x65\x6d\x61\151\x6c\72\x65\x7d\x2c\x63\x72\x6f\x73\163\x44\x6f\155\x61\x69\x6e\72\x21\60\54\x64\141\x74\141\124\x79\x70\145\72\x22\x6a\x73\157\x6e\x22\54\x73\165\143\x63\145\163\163\72\146\165\x6e\143\164\x69\157\x6e\x28\157\x29\173\40\151\146\50\x6f\x2e\162\x65\163\165\154\164\75\x3d\x3d\x22\163\165\143\143\x65\163\163\x22\51\173";
        $Nx .= "\x24\155\157\50\42\x23\x6d\x6f\137\155\145\163\163\x61\x67\x65\x22\x29\56\x65\x6d\x70\x74\x79\x28\51\54\44\x6d\157\50\x22\43\155\157\137\x6d\x65\x73\163\141\147\145\42\51\56\141\x70\x70\x65\156\144\50\157\56\155\x65\x73\x73\141\x67\145\51\x2c\44\x6d\157\x28\x22\43\155\x6f\x5f\155\145\163\163\141\147\x65\42\x29\x2e\x63\x73\163\50\42\x62\157\162\144\145\162\55\x74\x6f\x70\x22\x2c\42\x33\x70\170\40\163\157\154\x69\x64\x20\x67\162\145\145\x6e\x22\x29\x2c";
        $Nx .= "\x24\155\157\x28\42\x69\x6e\160\x75\164\x5b\156\141\x6d\x65\x3d\x65\155\141\151\154\x5f\x76\x65\162\x69\146\171\135\42\51\56\146\x6f\x63\x75\x73\x28\51\175\145\x6c\x73\x65\x7b\44\x6d\157\x28\x22\x23\x6d\157\x5f\x6d\145\x73\163\x61\147\x65\x22\x29\x2e\x65\x6d\x70\x74\171\50\x29\54\x24\x6d\x6f\50\x22\43\x6d\157\x5f\x6d\145\x73\163\x61\147\145\42\51\x2e\x61\x70\160\x65\156\144\x28\x6f\x2e\x6d\145\163\x73\141\147\145\x29\54";
        $Nx .= "\44\155\x6f\50\42\x23\x6d\157\x5f\155\145\163\x73\141\x67\145\42\x29\56\x63\x73\x73\50\42\142\x6f\162\144\145\x72\x2d\164\x6f\160\42\x2c\x22\x33\x70\x78\40\x73\157\154\x69\x64\x20\x72\145\144\x22\x29\54\x24\x6d\157\50\x22\x69\x6e\x70\165\164\x5b\x6e\141\155\145\75\160\150\x6f\156\x65\x5f\x76\x65\162\151\x66\171\x5d\x22\51\x2e\x66\x6f\x63\x75\x73\50\x29\x7d\40\x3b\175\x2c";
        $Nx .= "\x65\x72\162\x6f\162\x3a\146\165\156\x63\164\151\x6f\156\x28\157\54\x65\x2c\156\51\173\175\x7d\51\x7d\x29\x3b\x7d\51\73\74\x2f\163\x63\162\151\160\x74\x3e";
        return $Nx;
    }
    public function save_comment_meta_data($wY)
    {
        $G4 = wp_create_nonce("\167\x70\137\143\157\x6d\155\145\x6e\164\x73\x5f\x6e\157\x6e\x63\145");
        if (wp_verify_nonce($G4, "\x77\160\137\x63\157\x6d\155\145\156\164\163\x5f\x6e\x6f\x6e\143\x65")) {
            goto ssb;
        }
        return;
        ssb:
        $aF = MoUtility::mo_sanitize_array($_POST);
        if (!(isset($aF["\160\x68\x6f\156\x65"]) && sanitize_text_field($aF["\x70\x68\157\156\145"]) !== '')) {
            goto J2J;
        }
        $ye = sanitize_text_field($aF["\x70\x68\x6f\x6e\145"]);
        $ye = wp_filter_nohtml_kses($ye);
        add_comment_meta($wY, "\x70\150\x6f\156\x65", $ye);
        J2J:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        wp_die("\74\x73\164\x72\x6f\x6e\147\76\105\x72\162\157\162\x3a\x3c\x2f\163\x74\x72\157\x6e\147\x3e\40" . esc_attr(MoUtility::get_invalid_otp_method()), "\103\x6f\x6d\x6d\145\156\164\40\x53\x75\x62\x6d\151\x73\163\151\157\x6e\40\x46\141\151\x6c\x75\162\x65", array("\x62\141\x63\x6b\x5f\154\x69\156\153" => true));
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
            goto PlW;
        }
        array_push($hG, $this->phone_form_id);
        PlW:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Gbp;
        }
        return;
        Gbp:
        $this->is_form_enabled = $this->sanitize_form_post("\167\x70\x63\157\155\x6d\145\x6e\164\137\x65\x6e\141\x62\154\145");
        $this->otp_type = $this->sanitize_form_post("\x77\x70\143\x6f\155\x6d\x65\156\x74\137\145\156\141\142\154\145\x5f\164\x79\160\x65");
        $this->by_pass_login = $this->sanitize_form_post("\x77\160\x63\157\155\155\145\x6e\164\137\145\156\141\142\154\145\x5f\146\157\162\x5f\x6c\157\147\x67\145\x64\x69\x6e\x5f\x75\x73\x65\x72\x73");
        update_mo_option("\167\160\x63\x6f\155\155\145\x6e\164\137\145\156\x61\x62\x6c\x65", $this->is_form_enabled);
        update_mo_option("\167\160\143\x6f\x6d\155\145\156\x74\x5f\x65\156\141\142\x6c\145\x5f\164\x79\x70\x65", $this->otp_type);
        update_mo_option("\167\160\143\x6f\x6d\155\x65\156\164\x5f\x65\156\141\142\154\145\137\x66\157\162\137\154\x6f\x67\x67\x65\144\151\x6e\137\165\x73\x65\162\163", $this->by_pass_login);
    }
}
PIC:
