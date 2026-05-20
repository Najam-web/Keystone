<?php


namespace OTP\Handler\Forms;

if (defined("\101\x42\123\x50\101\124\x48")) {
    goto LVb;
}
exit;
LVb:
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
if (class_exists("\x57\160\x4d\145\x6d\142\145\x72\x46\x6f\162\x6d")) {
    goto ftb;
}
class WpMemberForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WPMEMBER_REG;
        $this->email_key = "\x75\x73\x65\x72\x5f\145\x6d\x61\151\x6c";
        $this->phone_key = get_mo_option("\167\160\x5f\x6d\x65\x6d\x62\x65\x72\137\162\x65\x67\137\160\x68\x6f\156\x65\137\146\151\x65\x6c\x64\137\x6b\145\x79");
        $this->phone_form_id = "\151\156\160\165\164\x5b\x6e\x61\x6d\145\75{$this->phone_key}\x5d";
        $this->form_key = "\127\x50\x5f\x4d\105\x4d\x42\105\122\137\106\117\122\x4d";
        $this->type_phone_tag = "\x6d\x6f\x5f\x77\160\155\145\x6d\142\145\162\x5f\x72\x65\147\137\x70\x68\157\x6e\145\x5f\145\156\x61\142\x6c\x65";
        $this->type_email_tag = "\x6d\x6f\137\x77\160\x6d\x65\x6d\142\x65\x72\x5f\x72\145\147\x5f\x65\155\141\x69\154\137\x65\x6e\141\x62\x6c\145";
        $this->form_name = mo_("\x57\x50\x2d\x4d\x65\155\x62\x65\162\163");
        $this->is_form_enabled = get_mo_option("\167\160\137\155\145\x6d\x62\145\x72\137\162\x65\x67\137\x65\x6e\x61\142\x6c\x65");
        $this->form_documents = MoFormDocs::WP_MEMBER_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\x70\x5f\155\145\155\142\145\162\137\162\x65\147\x5f\x65\x6e\141\142\x6c\x65\137\x74\171\160\145");
        add_filter("\167\x70\x6d\145\x6d\137\162\145\147\151\163\x74\145\x72\x5f\x66\x6f\162\155\x5f\162\x6f\x77\x73", array($this, "\x77\x70\x6d\x65\x6d\x62\145\x72\x5f\141\x64\144\x5f\x62\165\164\x74\x6f\156"), 99, 2);
        add_action("\x77\x70\x6d\145\155\137\x70\162\x65\x5f\x72\x65\x67\151\163\x74\145\x72\x5f\x64\141\x74\141", array($this, "\x76\141\154\x69\144\141\x74\x65\137\167\x70\155\145\x6d\142\145\x72\137\x73\x75\x62\x6d\151\164"), 99, 1);
        if (!(!isset($_POST["\167\x70\155\x65\x6d\137\x73\145\x63\165\x72\151\x74\x79\137\x6e\x6f\156\x63\145"]) || !array_key_exists("\x6f\x70\x74\x69\x6f\156", $_REQUEST))) {
            goto Kvr;
        }
        return;
        Kvr:
        if (wp_verify_nonce(sanitize_key($_POST["\167\x70\155\x65\155\x5f\x73\x65\x63\x75\x72\151\164\171\137\x6e\x6f\156\143\x65"]), "\x77\160\155\145\155\137\x6c\x6f\x6e\147\x66\x6f\x72\x6d\x5f\x6e\157\156\x63\145")) {
            goto wHf;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        wHf:
        $aF = MoUtility::mo_sanitize_array($_POST);
        $OU = MoUtility::mo_sanitize_array($_REQUEST);
        $this->routeData($aF, $OU);
    }
    private function routeData($aF, $OU)
    {
        switch (trim(sanitize_text_field($OU["\x6f\160\164\x69\x6f\156"]))) {
            case "\155\x69\156\151\x6f\162\x61\x6e\x67\x65\55\x77\160\x6d\145\155\x62\145\x72\55\x66\x6f\x72\155":
                $this->handle_wp_member_form($aF);
                goto dsP;
        }
        Tzi:
        dsP:
    }
    private function handle_wp_member_form($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (!($this->otp_type === $this->type_email_tag)) {
            goto Klx;
        }
        $this->processEmailAndStartOTPVerificationProcess($od);
        Klx:
        if (!($this->otp_type === $this->type_phone_tag)) {
            goto wki;
        }
        $this->processPhoneAndStartOTPVerificationProcess($od);
        wki:
    }
    private function processEmailAndStartOTPVerificationProcess($od)
    {
        if (MoUtility::sanitize_check("\x75\x73\145\162\x5f\x65\x6d\x61\151\154", $od)) {
            goto ciT;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto RzS;
        ciT:
        $G6 = sanitize_email($od["\165\x73\145\162\137\145\x6d\x61\x69\x6c"]);
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge(null, $G6, null, '', VerificationType::EMAIL, null, null, false);
        RzS:
    }
    private function processPhoneAndStartOTPVerificationProcess($od)
    {
        if (MoUtility::sanitize_check("\x75\163\x65\162\x5f\160\150\157\156\x65", $od)) {
            goto Vjl;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto tLo;
        Vjl:
        $uv = sanitize_text_field($od["\x75\x73\x65\162\137\160\150\x6f\x6e\145"]);
        SessionUtils::add_phone_verified($this->form_session_var, $uv);
        $this->send_challenge(null, '', null, $uv, VerificationType::PHONE, null, null, false);
        tLo:
    }
    public function wpmember_add_button($qI, $Vi)
    {
        foreach ($qI as $j1 => $SD) {
            if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0 && $j1 === $this->phone_key) {
                goto Ciq;
            }
            if (strcasecmp($this->otp_type, $this->type_email_tag) === 0 && $j1 === $this->email_key) {
                goto IzQ;
            }
            goto A1P;
            Ciq:
            $qI[$j1]["\x66\151\145\154\144"] .= $this->add_shortcode_to_wpmember("\x70\x68\x6f\156\x65", $SD["\x6d\145\x74\141"]);
            goto u21;
            goto A1P;
            IzQ:
            $qI[$j1]["\x66\x69\x65\x6c\144"] .= $this->add_shortcode_to_wpmember("\145\155\x61\x69\x6c", $SD["\x6d\145\x74\x61"]);
            goto u21;
            A1P:
            H14:
        }
        u21:
        return $qI;
    }
    public function validate_wpmember_submit($GK)
    {
        global $wpmem_themsg;
        $CY = $this->get_verification_type();
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto lcw;
        }
        if (!$this->validate_submitted($GK, $CY)) {
            goto m63;
        }
        goto GnV;
        lcw:
        $wpmem_themsg = MoMessages::showMessage(MoMessages::PLEASE_VALIDATE);
        goto GnV;
        m63:
        return;
        GnV:
        $this->validate_challenge($CY, null, $GK["\166\141\x6c\151\144\x61\164\x65\x5f\157\x74\x70"]);
    }
    private function validate_submitted($GK, $CY)
    {
        global $wpmem_themsg;
        if (VerificationType::EMAIL === $CY && !SessionUtils::is_email_verified_match($this->form_session_var, $GK[$this->email_key])) {
            goto oZL;
        }
        if (VerificationType::PHONE === $CY && !SessionUtils::is_phone_verified_match($this->form_session_var, $GK[$this->phone_key])) {
            goto F6w;
        }
        return true;
        goto kSy;
        oZL:
        $wpmem_themsg = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        return false;
        goto kSy;
        F6w:
        $wpmem_themsg = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        return false;
        kSy:
    }
    private function add_shortcode_to_wpmember($O6, $SD)
    {
        $Hb = "\74\x64\x69\166\x20\x63\x6c\141\163\x73\x3d\x20\x27\155\x6f\154\157\141\x64\x65\162\47\76\x3c\57\x64\151\166\x3e";
        $RW = "\74\144\151\x76\x20\x73\x74\x79\154\145\75\x27\x6d\x61\162\x67\x69\x6e\x2d\164\157\160\x3a\x20\62\45\x3b\47\76\74\142\x75\x74\164\157\156\x20\164\171\160\x65\75\47\142\x75\164\x74\x6f\156\x27\40\x63\154\141\x73\x73\x3d\x27\x62\x75\x74\x74\157\x6e\x20\x61\x6c\164\x27\40\163\164\x79\x6c\x65\75\47\x77\x69\x64\x74\150\x3a\61\60\x30\x25\73\x68\x65\x69\147\150\x74\72\x33\60\160\170\73";
        $RW .= "\x66\157\156\x74\x2d\146\x61\x6d\151\154\171\x3a\x20\122\x6f\142\157\x74\x6f\x3b\x66\x6f\156\x74\55\x73\151\x7a\x65\72\x20\x31\x32\160\x78\40\41\x69\155\160\x6f\x72\x74\141\x6e\164\73\47\40\x69\144\75\47\x6d\151\156\151\157\162\141\156\147\145\x5f\x6f\x74\160\137\164\157\153\145\x6e\x5f\x73\x75\142\x6d\151\164\47\x20";
        $RW .= "\x74\x69\164\x6c\145\x3d\47\x50\x6c\145\x61\163\x65\40\x45\x6e\164\x65\162\40\141\156\40\x27" . $O6 . "\47\164\x6f\40\x65\x6e\x61\142\154\145\40\x74\150\x69\x73\x2e\x27\76\x43\154\x69\143\x6b\x20\110\145\x72\145\x20\164\157\x20\x56\145\162\151\146\x79\x20" . $O6 . "\74\57\142\165\x74\164\157\156\x3e\x3c\57\144\x69\166\76";
        $RW .= "\x3c\144\x69\166\x20\163\164\x79\x6c\145\x3d\x27\x6d\x61\x72\x67\x69\x6e\x2d\x74\157\160\72\62\x25\47\x3e\74\x64\x69\x76\40\151\x64\75\x27\x6d\x6f\137\x6d\x65\163\x73\x61\147\x65\x27\x20\150\x69\x64\144\145\x6e\75\x27\47\x20\x73\x74\x79\154\145\x3d\x27\x62\x61\x63\153\147\x72\x6f\x75\x6e\144\x2d\143\x6f\x6c\157\x72\72\x20\x23\146\67\146\x36\146\x37\x3b\160\141\x64\144\151\x6e\x67\x3a\x20";
        $RW .= "\61\x65\x6d\40\62\145\155\x20\61\145\x6d\x20\x33\56\x35\145\x6d\x3b\x27\76\74\x2f\x64\x69\x76\x3e\x3c\57\x64\151\x76\76";
        $RW .= "\74\163\143\162\151\160\x74\76\152\121\165\145\x72\171\50\144\x6f\x63\x75\x6d\x65\x6e\x74\51\x2e\162\145\141\144\x79\x28\x66\165\x6e\x63\164\x69\x6f\156\50\x29\173\44\155\157\75\152\x51\x75\145\162\171\x3b\x24\155\x6f\50\42\x23\x6d\151\156\x69\x6f\162\x61\x6e\147\x65\x5f\157\x74\160\x5f\x74\x6f\153\x65\x6e\x5f\163\165\x62\155\151\164\42\51\x2e\143\x6c\x69\143\x6b\x28\x66\165\x6e\x63\164\151\x6f\x6e\50\157\51\173\40";
        $RW .= "\166\x61\162\40\145\x3d\x24\155\157\x28\42\151\156\160\165\164\133\156\x61\155\x65\75" . $SD . "\135\42\x29\x2e\166\141\154\x28\x29\x3b\x20\x76\x61\162\40\x6e\75\x24\x6d\x6f\50\x22\43\x5f\167\x70\155\145\x6d\137\162\x65\x67\151\163\x74\x65\x72\x5f\x6e\157\156\143\x65\x22\51\x2e\166\141\x6c\x28\x29\x3b\x24\x6d\x6f\x28\x22\43\x6d\x6f\137\155\145\163\x73\141\147\x65\42\x29\x2e\145\155\160\164\171\x28\x29\x2c\44\155\x6f\x28\42\x23\155\x6f\137\x6d\x65\x73\x73\141\147\145\42\51\x2e\x61\160\160\x65\x6e\144\x28\42" . $Hb . "\x22\x29\x2c";
        $RW .= "\44\155\157\x28\x22\43\x6d\x6f\x5f\x6d\145\163\163\141\147\x65\42\x29\56\163\150\x6f\167\50\x29\54\x24\x6d\x6f\56\x61\x6a\141\x78\50\x7b\x75\162\x6c\x3a\42" . site_url() . "\57\x3f\157\160\164\x69\x6f\156\75\155\151\156\x69\157\162\141\156\x67\145\55\167\160\x6d\x65\155\142\x65\162\55\146\x6f\x72\x6d\x22\x2c\x74\x79\160\145\x3a\42\x50\x4f\x53\x54\x22\54";
        $RW .= "\x64\x61\x74\141\x3a\173\165\163\x65\x72\x5f" . $O6 . "\x3a\x65\54\x20\x77\160\155\x65\155\x5f\x73\x65\x63\165\162\x69\164\x79\137\156\x6f\x6e\143\x65\x3a\40\x6e\175\x2c\x63\x72\x6f\163\163\104\x6f\x6d\x61\151\x6e\x3a\41\x30\x2c\144\141\x74\x61\x54\x79\160\x65\72\x22\x6a\x73\157\156\x22\54\163\165\143\143\x65\163\x73\72\x66\x75\156\x63\x74\151\157\x6e\x28\157\x29\173\x20";
        $RW .= "\x69\x66\x28\157\56\162\x65\163\165\154\x74\75\75\x3d\x22\163\165\x63\143\145\163\163\42\x29\173\44\x6d\x6f\x28\x22\x23\155\x6f\137\155\145\163\163\x61\147\145\42\x29\x2e\145\155\x70\x74\x79\x28\51\54\x24\155\157\x28\42\x23\155\157\137\155\x65\x73\x73\x61\147\145\x22\51\56\x61\x70\160\x65\156\x64\50\157\x2e\155\145\163\163\141\147\x65\51\54";
        $RW .= "\x24\x6d\x6f\x28\42\x23\x6d\157\137\155\145\x73\163\141\x67\x65\x22\51\x2e\x63\x73\163\x28\42\142\x6f\x72\x64\145\x72\55\164\157\160\x22\x2c\x22\x33\160\170\x20\x73\157\x6c\151\144\40\147\x72\145\x65\156\42\51\x2c\44\155\x6f\50\42\x69\156\x70\x75\164\133\156\141\x6d\x65\75\145\x6d\141\x69\154\137\166\145\x72\x69\146\171\135\x22\51\x2e\146\x6f\x63\x75\163\x28\51\175\145\x6c\x73\145\173";
        $RW .= "\x24\x6d\157\x28\x22\43\x6d\x6f\x5f\x6d\145\x73\163\141\147\145\x22\51\56\x65\x6d\x70\x74\171\x28\x29\x2c\x24\155\x6f\50\42\43\x6d\x6f\137\155\145\163\x73\x61\147\x65\x22\51\x2e\x61\160\x70\x65\156\144\50\157\x2e\x6d\x65\163\x73\141\147\145\x29\54\x24\x6d\157\x28\x22\43\x6d\157\x5f\155\145\x73\x73\141\147\x65\x22\x29\56\x63\163\x73\x28\x22\x62\157\162\x64\x65\x72\x2d\164\x6f\x70\42\54\42\x33\x70\170\40\x73\157\x6c\x69\x64\x20\x72\145\144\x22\x29";
        $RW .= "\x2c\44\x6d\x6f\50\x22\x69\x6e\x70\165\x74\133\x6e\141\155\x65\75\x70\x68\x6f\156\x65\137\166\145\162\x69\146\x79\135\x22\51\x2e\146\157\143\x75\x73\x28\x29\x7d\x20\73\x7d\x2c\x65\162\162\x6f\162\72\x66\165\x6e\143\x74\151\x6f\x6e\x28\x6f\54\145\x2c\156\x29\173\175\x7d\51\x7d\x29\x3b\x7d\x29\73\74\57\163\143\162\151\x70\164\x3e";
        return $RW;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        global $wpmem_themsg;
        $wpmem_themsg = MoUtility::get_invalid_otp_method();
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
            goto fZr;
        }
        array_push($hG, $this->phone_form_id);
        fZr:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto t_9;
        }
        return;
        t_9:
        $this->is_form_enabled = $this->sanitize_form_post("\167\x70\137\155\145\155\142\x65\162\137\x72\145\x67\x5f\x65\156\x61\142\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\167\160\x5f\155\x65\x6d\142\145\x72\x5f\162\145\147\137\x65\x6e\x61\x62\154\x65\x5f\164\x79\160\145");
        $this->phone_key = $this->sanitize_form_post("\167\x70\x5f\155\145\155\x62\145\162\137\x72\145\147\137\x70\x68\157\156\145\x5f\146\x69\x65\x6c\x64\137\153\145\x79");
        if (!$this->basic_validation_check(BaseMessages::WP_MEMBER_CHOOSE)) {
            goto Ju2;
        }
        update_mo_option("\167\x70\137\155\145\155\142\x65\x72\x5f\162\x65\x67\x5f\160\x68\x6f\156\x65\137\146\x69\145\154\x64\x5f\153\x65\x79", $this->phone_key);
        update_mo_option("\167\x70\x5f\x6d\145\x6d\142\145\x72\x5f\162\x65\x67\x5f\145\156\141\x62\x6c\x65", $this->is_form_enabled);
        update_mo_option("\167\160\137\155\x65\x6d\x62\145\162\x5f\x72\145\x67\x5f\145\x6e\x61\x62\x6c\145\137\x74\x79\x70\145", $this->otp_type);
        Ju2:
    }
}
ftb:
