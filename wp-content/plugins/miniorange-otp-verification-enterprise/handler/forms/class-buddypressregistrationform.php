<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\x50\101\x54\x48")) {
    goto o2;
}
exit;
o2:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use WP_Error;
use BP_Signup;
use WP_User;
if (class_exists("\102\x75\x64\x64\171\120\162\x65\163\x73\122\145\x67\x69\163\x74\162\141\x74\x69\x6f\156\x46\157\x72\155")) {
    goto HF;
}
class BuddyPressRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::BUDDYPRESS_REG;
        $this->type_phone_tag = "\x6d\157\137\x62\142\160\137\x70\150\x6f\x6e\x65\x5f\x65\x6e\x61\x62\154\x65";
        $this->type_email_tag = "\x6d\157\137\x62\x62\x70\x5f\145\155\x61\x69\154\137\145\x6e\141\142\x6c\x65";
        $this->type_both_tag = "\x6d\157\137\x62\x62\x70\137\x62\157\164\x68\x5f\x65\156\141\142\154\x65\144";
        $this->form_key = "\102\x50\137\x44\105\x46\101\125\x4c\x54\x5f\106\117\122\x4d";
        $this->form_name = mo_("\102\x75\144\x64\x79\120\162\x65\x73\163\40\x2f\40\102\x75\x64\144\x79\102\x6f\x73\x73\40\122\x65\147\x69\163\164\x72\x61\x74\151\x6f\156\x20\x46\157\x72\x6d");
        $this->is_form_enabled = get_mo_option("\142\142\x70\x5f\x64\x65\x66\141\x75\x6c\x74\x5f\145\x6e\x61\142\x6c\x65");
        $this->form_documents = MoFormDocs::BBP_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->phone_key = get_mo_option("\x62\142\160\x5f\x70\150\157\x6e\145\137\x6b\x65\x79");
        $this->otp_type = get_mo_option("\x62\x62\160\x5f\145\x6e\x61\142\x6c\x65\137\164\171\160\145");
        $this->disable_auto_activate = get_mo_option("\x62\x62\x70\137\x64\x69\163\x61\142\154\x65\137\141\x63\x74\151\x76\x61\164\151\157\x6e");
        $this->phone_form_id = "\x69\156\x70\165\x74\133\156\141\155\x65\x3d\146\151\145\x6c\144\137" . $this->moBBPgetphoneFieldId() . "\135";
        $this->restrict_duplicates = get_mo_option("\x62\x62\160\137\x72\145\x73\164\x72\151\143\x74\137\x64\x75\x70\x6c\151\x63\141\164\145\x73");
        add_filter("\142\160\x5f\x72\145\x67\151\x73\x74\x72\141\x74\x69\x6f\x6e\x5f\156\x65\145\x64\163\137\141\x63\164\151\x76\141\164\x69\x6f\156", array($this, "\146\x69\170\x5f\x73\x69\x67\156\165\160\137\x66\157\x72\x6d\137\166\141\x6c\151\x64\x61\164\x69\x6f\156\137\x74\x65\170\x74"));
        add_filter("\142\x70\x5f\143\157\162\x65\137\x73\x69\x67\x6e\x75\160\x5f\x73\145\156\x64\137\141\143\164\151\x76\141\164\151\157\x6e\x5f\153\145\171", array($this, "\x64\151\x73\x61\x62\x6c\145\137\x61\143\164\x69\166\x61\x74\151\157\x6e\x5f\x65\x6d\x61\x69\154"));
        add_filter("\142\x70\x5f\163\x69\147\x6e\x75\160\137\165\x73\145\x72\155\x65\164\x61", array($this, "\155\151\156\151\157\162\141\156\147\145\x5f\x62\160\137\x75\x73\145\x72\137\x72\145\147\x69\x73\x74\x72\141\x74\151\x6f\156"), 1, 1);
        add_action("\142\x70\x5f\x73\x69\x67\156\x75\x70\x5f\166\141\x6c\151\x64\141\x74\x65", array($this, "\166\141\154\151\144\x61\x74\x65\117\x54\120\x52\145\161\165\x65\x73\164"), 99, 0);
        if (!$this->disable_auto_activate) {
            goto fQ;
        }
        add_action("\142\160\x5f\x63\x6f\x72\x65\x5f\x73\x69\x67\156\165\x70\137\165\x73\x65\162", array($this, "\x6d\x6f\x5f\x61\143\164\x69\166\141\164\145\137\142\142\160\x5f\x75\163\x65\x72"), 1, 5);
        fQ:
    }
    public function fix_signup_form_validation_text()
    {
        return $this->disable_auto_activate ? false : true;
    }
    public function disable_activation_email()
    {
        return $this->disable_auto_activate ? false : true;
    }
    private function isPhoneVerificationEnabled()
    {
        $CY = $this->get_verification_type();
        return VerificationType::PHONE === $CY || VerificationType::BOTH === $CY;
    }
    public function validateOTPRequest()
    {
        if ($this->isPhoneVerificationEnabled() && !is_null($this->moBBPgetphoneFieldId())) {
            goto WU;
        }
        return;
        WU:
        global $bp, $Oi;
        $nU = "\146\151\145\x6c\x64\x5f" . $this->moBBPgetphoneFieldId();
        if (isset($_POST[$nU]) && !MoUtility::validate_phone_number(sanitize_text_field(wp_unslash($_POST[$nU])))) {
            goto wK;
        }
        if ($this->isPhoneNumberAlreadyInUse(sanitize_text_field(wp_unslash($_POST[$nU])))) {
            goto X9;
        }
        goto Oj;
        wK:
        $bp->signup->errors[$nU] = str_replace("\43\43\160\x68\157\x6e\x65\43\43", sanitize_text_field(wp_unslash($_POST[$nU])), $Oi->get_otp_invalid_format_message());
        goto Oj;
        X9:
        $bp->signup->errors[$nU] = mo_("\x50\x68\x6f\156\145\40\156\165\155\142\x65\x72\x20\141\x6c\x72\145\141\144\x79\x20\151\156\x20\x75\163\145\56\x20\x50\154\145\141\x73\145\40\x45\156\x74\x65\162\40\141\40\x64\151\146\x66\145\x72\x65\156\164\x20\x50\x68\157\x6e\x65\x20\156\165\x6d\x62\145\x72\56");
        Oj:
    }
    private function isPhoneNumberAlreadyInUse($ye)
    {
        if (!$this->restrict_duplicates) {
            goto EH;
        }
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $nU = $this->moBBPgetphoneFieldId();
        $dB = $wpdb->get_row($wpdb->prepare("\x53\x45\114\105\x43\x54\x20\140\x75\x73\x65\162\137\151\x64\140\40\x46\122\x4f\x4d\x20\140{$wpdb->prefix}\142\x70\137\x78\160\x72\157\146\x69\x6c\145\x5f\144\x61\x74\141\140\x20\x57\x48\x45\122\x45\x20\140\146\x69\x65\x6c\144\137\x69\x64\x60\x20\75\40\x25\x73\40\x41\x4e\104\x20\x60\x76\x61\154\x75\x65\x60\x20\75\x20\40\45\163", array($nU, $ye)));
        return !MoUtility::is_blank($dB);
        EH:
        return false;
    }
    private function checkIfVerificationIsComplete()
    {
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto Wx;
        }
        $this->unset_otp_session_variables();
        return true;
        Wx:
        return false;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function miniorange_bp_user_registration($X8)
    {
        if (!$this->checkIfVerificationIsComplete()) {
            goto vB;
        }
        return $X8;
        vB:
        MoUtility::initialize_transaction($this->form_session_var);
        $errors = new WP_Error();
        $VG = null;
        foreach ($_POST as $j1 => $no) {
            if ("\163\x69\147\156\165\x70\137\165\x73\145\162\x6e\x61\x6d\145" === $j1) {
                goto OJ;
            }
            if ("\163\151\x67\x6e\x75\160\137\x65\155\141\x69\154" === $j1) {
                goto rD;
            }
            if ("\163\x69\147\156\165\x70\137\x70\x61\x73\x73\167\157\162\x64" === $j1) {
                goto CT;
            }
            $Q3[$j1] = $no;
            goto Nj;
            OJ:
            $mo = $no;
            goto Nj;
            rD:
            $XZ = $no;
            goto Nj;
            CT:
            $z9 = $no;
            Nj:
            Dc:
        }
        IN:
        $bf = $this->moBBPgetphoneFieldId();
        if (!isset($_POST["\146\x69\x65\x6c\144\137" . $bf])) {
            goto Xy;
        }
        $VG = sanitize_text_field(wp_unslash($_POST["\146\151\x65\x6c\x64\x5f" . $bf]));
        Xy:
        $Q3["\x75\163\x65\162\x6d\x65\164\141"] = $X8;
        $this->startVerificationProcess($mo, $XZ, $errors, $VG, $z9, $Q3);
        return $X8;
    }
    private function startVerificationProcess($mo, $XZ, $errors, $VG, $z9, $Q3)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto BP;
        }
        if (strcasecmp($this->otp_type, $this->type_both_tag) === 0) {
            goto YM;
        }
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::EMAIL, $z9, $Q3, null, $this->form_session_var);
        goto Ed;
        BP:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::PHONE, $z9, $Q3, null, $this->form_session_var);
        goto Ed;
        YM:
        $this->send_challenge($mo, $XZ, $errors, $VG, VerificationType::BOTH, $z9, $Q3, null, $this->form_session_var);
        Ed:
    }
    public function get_email_phone_data()
    {
        $XZ = isset($_POST["\163\151\147\x6e\x75\160\137\145\155\141\151\154"]) ? sanitize_text_field(wp_unslash($_POST["\x73\x69\147\x6e\x75\x70\x5f\x65\x6d\x61\x69\x6c"])) : '';
        $G3 = $this->moBBPgetphoneFieldId();
        $ye = isset($_POST["\x66\151\x65\154\144\137" . $G3]) ? sanitize_text_field(wp_unslash($_POST["\x66\151\x65\x6c\x64\x5f" . $G3])) : '';
        $ye = MoUtility::process_phone_number($ye);
        return array("\145\x6d\141\151\x6c" => $XZ, "\160\x68\x6f\x6e\x65" => $ye);
    }
    public function mo_activate_bbp_user($aG, $rC)
    {
        $fR = $this->moBBPgetActivationKey($rC);
        bp_core_activate_signup($fR);
        BP_Signup::validate($fR);
        $BH = new WP_User($aG);
        $BH->add_role("\x73\165\142\163\143\x72\151\142\145\x72");
    }
    private function moBBPgetActivationKey($rC)
    {
        global $wpdb;
        return $wpdb->get_var($wpdb->prepare("\x53\x45\114\105\103\124\40\x61\x63\x74\x69\x76\141\x74\151\x6f\x6e\137\x6b\x65\x79\40\x46\122\x4f\115\40{$wpdb->prefix}\x73\151\147\x6e\165\x70\x73\x20\x57\110\105\x52\x45\x20\x61\x63\164\x69\x76\145\x20\75\40\47\x30\47\40\101\x4e\x44\x20\165\x73\x65\x72\x5f\x6c\x6f\x67\151\x6e\40\x3d\40\45\x73", array($rC)));
    }
    private function moBBPgetphoneFieldId()
    {
        global $wpdb;
        $this->phone_key = $this->phone_key ? $this->phone_key : get_mo_option("\142\142\160\137\160\150\x6f\x6e\x65\x5f\x6b\x65\x79");
        return $wpdb->get_var($wpdb->prepare("\123\x45\114\x45\103\x54\40\151\x64\40\x46\x52\x4f\115\x20{$wpdb->prefix}\142\160\x5f\x78\x70\162\157\146\151\154\145\x5f\x66\151\x65\x6c\144\163\x20\x77\150\145\x72\145\x20\156\x61\155\145\40\x3d\x20\x25\x73", array($this->phone_key)));
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->form_session_var, $this->tx_session_id));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->isPhoneVerificationEnabled())) {
            goto lO;
        }
        array_push($hG, $this->phone_form_id);
        lO:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto MB;
        }
        return;
        MB:
        $this->is_form_enabled = $this->sanitize_form_post("\142\142\160\137\x64\x65\146\x61\165\154\x74\137\145\156\141\x62\154\x65");
        $this->disable_auto_activate = $this->sanitize_form_post("\142\142\160\137\x64\x69\163\141\142\154\x65\x5f\x61\x63\164\151\x76\x61\x74\x69\x6f\x6e");
        $this->otp_type = $this->sanitize_form_post("\x62\142\x70\x5f\x65\x6e\x61\x62\x6c\145\x5f\164\171\160\145");
        $this->phone_key = $this->sanitize_form_post("\x62\x62\160\x5f\160\150\x6f\x6e\145\137\153\x65\171");
        $this->restrict_duplicates = $this->sanitize_form_post("\142\142\160\137\x72\145\163\x74\162\x69\143\164\137\x64\x75\x70\154\151\143\141\164\145\163");
        if (!$this->basic_validation_check(BaseMessages::BP_CHOOSE)) {
            goto sm;
        }
        update_mo_option("\142\x62\x70\137\x64\x65\x66\x61\165\x6c\x74\x5f\x65\156\141\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\x62\142\160\x5f\144\x69\163\141\142\154\x65\x5f\141\x63\164\151\166\x61\x74\x69\157\156", $this->disable_auto_activate);
        update_mo_option("\142\142\160\x5f\x65\x6e\141\x62\x6c\x65\x5f\x74\171\x70\x65", $this->otp_type);
        update_mo_option("\x62\x62\160\137\x72\x65\163\164\162\151\143\164\137\x64\x75\x70\154\x69\143\141\x74\x65\x73", $this->restrict_duplicates);
        update_mo_option("\x62\142\x70\x5f\160\150\157\x6e\x65\137\153\145\x79", $this->phone_key);
        sm:
    }
}
HF:
