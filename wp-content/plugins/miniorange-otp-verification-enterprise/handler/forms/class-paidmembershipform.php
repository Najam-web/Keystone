<?php


namespace OTP\Handler\Forms;

if (defined("\x41\x42\x53\x50\x41\x54\x48")) {
    goto Sl;
}
exit;
Sl:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Helper\MoMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\120\141\x69\144\115\145\155\142\145\162\163\x68\151\x70\x46\x6f\x72\155")) {
    goto tIg;
}
class PaidMembershipForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = false;
        $this->form_session_var = FormSessionVars::PMPRO_REGISTRATION;
        $this->form_key = "\120\115\137\120\122\x4f\137\106\117\x52\115";
        $this->form_name = mo_("\120\141\x69\144\40\115\145\155\x62\145\x72\x53\x68\151\160\x20\120\x72\x6f\40\122\x65\147\x69\163\x74\x72\x61\164\151\x6f\156\40\x46\157\x72\x6d");
        $this->phone_form_id = "\151\x6e\x70\165\x74\133\x6e\141\x6d\x65\75\160\x68\x6f\x6e\x65\x5f\x70\141\x69\144\x6d\x65\155\142\x65\x72\163\150\151\160\x5d";
        $this->type_phone_tag = "\x70\x6d\160\x72\157\x5f\x70\150\157\156\145\137\145\x6e\x61\142\x6c\145";
        $this->type_email_tag = "\160\155\x70\x72\157\137\x65\x6d\141\151\x6c\137\x65\x6e\141\x62\x6c\145";
        $this->is_form_enabled = get_mo_option("\160\155\x70\162\x6f\137\145\x6e\x61\x62\x6c\145");
        $this->form_documents = MoFormDocs::PAID_MEMBERSHIP_PRO;
        $this->restrict_duplicates = get_mo_option("\x70\155\x70\x72\157\137\162\x65\x73\164\x72\151\x63\164\x5f\144\x75\x70\154\x69\143\141\164\145\x73");
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x70\x6d\x70\x72\x6f\x5f\x6f\164\x70\137\x74\171\x70\145");
        add_action("\x77\160\x5f\145\156\161\x75\x65\x75\145\x5f\x73\143\x72\x69\x70\164\x73", array($this, "\163\x68\x6f\167\x5f\x70\x68\x6f\x6e\145\x5f\146\x69\x65\154\144\x5f\x6f\156\x5f\160\x61\x67\145"));
        add_filter("\160\x6d\x70\162\157\137\x72\145\147\151\x73\164\162\141\164\151\157\x6e\x5f\x63\150\x65\x63\x6b\x73", array($this, "\x70\141\x69\144\115\x65\155\x62\x65\162\x73\150\151\160\120\x72\157\122\x65\147\x69\163\164\162\x61\164\x69\x6f\x6e\x43\x68\145\x63\x6b"), 1, 1);
        add_action("\x75\x73\145\162\137\x72\145\x67\151\163\x74\x65\x72", array($this, "\155\x69\x6e\x69\x6f\162\x61\x6e\x67\145\137\x72\145\147\151\x73\164\162\141\164\x69\x6f\156\137\x73\141\x76\x65"), 10, 1);
    }
    public function miniorange_registration_save($aG)
    {
        if (!isset($_POST["\x70\150\x6f\x6e\x65\137\160\141\151\x64\155\x65\x6d\142\145\162\x73\150\x69\x70"])) {
            goto oj;
        }
        update_user_meta($aG, "\x6d\157\x5f\160\x68\x6f\x6e\145\x5f\156\x75\155\142\x65\x72", MoUtility::process_phone_number(sanitize_text_field(wp_unslash($_POST["\160\x68\157\156\145\x5f\160\x61\151\x64\155\x65\x6d\x62\x65\x72\163\150\x69\x70"]))));
        oj:
    }
    public function paidMembershipProRegistrationCheck($yo)
    {
        global $xQ;
        if (!("\x70\x6d\160\162\157\x5f\145\x72\162\x6f\x72" === $xQ)) {
            goto oz;
        }
        return $yo;
        oz:
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto jy;
        }
        $this->unset_otp_session_variables();
        return $yo;
        jy:
        if (!($this->get_verification_type() === VerificationType::PHONE && !$this->validatePhone($_POST))) {
            goto J_y;
        }
        return false;
        J_y:
        MoUtility::initialize_transaction($this->form_session_var);
        $this->startOTPVerificationProcess($_POST);
    }
    private function startOTPVerificationProcess($od)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto AX0;
        }
        if (strcasecmp($this->otp_type, $this->type_email_tag) === 0) {
            goto EWz;
        }
        goto jsM;
        AX0:
        $this->send_challenge('', '', null, trim(sanitize_text_field($od["\x70\150\x6f\156\145\137\x70\141\151\144\x6d\145\155\x62\145\x72\x73\x68\x69\160"])), "\x70\150\157\x6e\145", null, null, null, $this->form_session_var);
        goto jsM;
        EWz:
        $this->send_challenge('', sanitize_email($od["\x62\145\x6d\x61\151\154"]), null, sanitize_email($od["\142\x65\x6d\x61\151\154"]), "\145\155\x61\151\154", null, null, null, $this->form_session_var);
        jsM:
    }
    public function validatePhone($od)
    {
        global $YR, $xQ, $Oi, $Vw;
        $vZ = sanitize_text_field($od["\x70\150\x6f\x6e\145\x5f\160\141\151\x64\x6d\x65\x6d\142\145\x72\x73\150\x69\160"]);
        if (!$this->restrict_duplicates) {
            goto Rfw;
        }
        global $wpdb;
        $RG = $wpdb->get_var($wpdb->prepare("\123\105\x4c\105\x43\124\40\x75\163\145\162\137\x69\144\x20\106\x52\x4f\115\40{$wpdb->usermeta}\x20\x57\x48\x45\122\x45\x20\155\145\x74\x61\x5f\153\x65\171\40\x3d\40\47\x6d\x6f\x5f\160\150\157\156\x65\x5f\156\x75\155\x62\145\x72\47\x20\x41\116\104\40\x6d\145\164\141\137\166\x61\154\x75\x65\x20\x3d\40\x25\x73", $vZ));
        if (!$RG) {
            goto F7O;
        }
        $DN = MoMessages::showMessage(MoMessages::PHONE_EXISTS);
        $xQ = "\x70\x6d\x70\162\157\x5f\x65\x72\x72\x6f\x72";
        $Vw = false;
        $YR = apply_filters("\x70\x6d\160\162\157\137\x73\145\x74\137\x6d\145\163\163\141\x67\x65", $DN, $xQ);
        return false;
        F7O:
        Rfw:
        if (MoUtility::validate_phone_number($vZ)) {
            goto b5Q;
        }
        $DN = str_replace("\x23\x23\x70\150\157\x6e\145\x23\43", $vZ, $Oi->get_otp_invalid_format_message());
        $xQ = "\160\155\x70\x72\157\137\x65\x72\162\157\x72";
        $Vw = false;
        $YR = apply_filters("\x70\155\x70\162\157\137\163\145\164\137\x6d\x65\163\163\141\147\x65", $DN, $xQ);
        return false;
        b5Q:
        return true;
    }
    public function show_phone_field_on_page()
    {
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto iiE;
        }
        wp_enqueue_script("\x70\141\x69\144\155\x65\x6d\142\x65\162\x73\150\151\160\x73\x63\162\x69\x70\164", MOV_URL . "\x69\156\x63\x6c\165\x64\145\x73\57\x6a\163\57\x70\141\151\x64\155\145\155\142\x65\x72\x73\x68\x69\x70\x70\162\157\x2e\155\151\x6e\56\152\x73\77\166\x65\x72\x73\x69\x6f\156\x3d" . MOV_VERSION, array("\x6a\161\165\145\162\x79"), MOV_VERSION, false);
        iiE:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        $x_ = $this->get_verification_type();
        $pC = VerificationType::BOTH === $x_ ? true : false;
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), $x_, $pC);
    }
    public function get_email_phone_data()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $ye = trim($od["\x70\x68\x6f\x6e\145\137\160\141\151\x64\155\x65\155\142\145\162\x73\x68\151\160"]);
        $XZ = sanitize_email($od["\142\145\x6d\x61\151\154"]);
        return array("\145\155\x61\x69\x6c" => $XZ, "\160\150\157\156\x65" => MoUtility::process_phone_number($ye));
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
        if (!(self::is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto igF;
        }
        array_push($hG, $this->phone_form_id);
        igF:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\x6d\141\156\x61\x67\x65\137\157\160\164\151\157\156\163") || !check_admin_referer($this->admin_nonce))) {
            goto ri_;
        }
        return;
        ri_:
        $this->is_form_enabled = $this->sanitize_form_post("\160\x6d\160\x72\x6f\x5f\145\156\x61\142\154\x65");
        $this->otp_type = $this->sanitize_form_post("\x70\x6d\160\162\157\x5f\x63\157\156\x74\141\143\x74\x5f\x74\171\x70\x65");
        $this->restrict_duplicates = $this->sanitize_form_post("\x70\155\x70\162\157\x5f\162\145\x73\x74\162\x69\x63\x74\137\x64\x75\x70\x6c\x69\143\x61\164\x65\x73");
        update_mo_option("\160\155\x70\162\x6f\x5f\x65\156\x61\142\154\x65", $this->is_form_enabled);
        update_mo_option("\160\x6d\x70\162\157\137\157\164\x70\x5f\x74\x79\160\x65", $this->otp_type);
        update_mo_option("\x70\x6d\160\x72\157\x5f\x72\x65\x73\164\x72\151\x63\x74\x5f\144\165\160\154\x69\143\x61\164\x65\x73", $this->restrict_duplicates);
    }
}
tIg:
