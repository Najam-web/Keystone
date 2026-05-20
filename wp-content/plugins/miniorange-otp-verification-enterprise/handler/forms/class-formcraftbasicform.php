<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\123\x50\101\x54\110")) {
    goto mL;
}
exit;
mL:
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
if (class_exists("\x46\157\162\155\x43\162\x61\x66\x74\x42\x61\x73\151\143\x46\x6f\x72\x6d")) {
    goto Ch;
}
class FormCraftBasicForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::FORMCRAFT;
        $this->type_phone_tag = "\155\157\137\146\x6f\162\155\x63\162\141\146\x74\x5f\x70\x68\x6f\x6e\x65\x5f\145\156\141\x62\154\x65";
        $this->type_email_tag = "\155\x6f\137\146\x6f\x72\x6d\143\162\141\146\164\x5f\145\x6d\141\x69\x6c\x5f\145\x6e\141\x62\x6c\145";
        $this->form_key = "\x46\117\x52\115\x43\122\101\106\124\x42\101\123\x49\x43";
        $this->form_name = mo_("\106\x6f\x72\155\103\x72\141\x66\x74\x20\102\x61\x73\x69\143\x20\50\x46\162\145\145\40\x56\145\162\x73\x69\157\x6e\x29");
        $this->is_form_enabled = get_mo_option("\146\157\162\155\143\162\x61\x66\164\137\145\156\141\x62\x6c\145");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::FORMCRAFT_BASIC_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        if ($this->isFormCraftPluginInstalled()) {
            goto bj;
        }
        return;
        bj:
        $this->otp_type = get_mo_option("\146\157\162\155\x63\162\141\x66\164\137\145\156\x61\x62\x6c\145\x5f\x74\171\x70\145");
        $this->form_details = maybe_unserialize(get_mo_option("\146\x6f\x72\155\x63\x72\141\x66\164\x5f\x6f\164\160\x5f\x65\x6e\141\142\x6c\x65\x64"));
        if (!empty($this->form_details)) {
            goto BG;
        }
        return;
        BG:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\x5b\x64\141\x74\x61\x2d\x69\144\75" . $j1 . "\135\x20\x69\x6e\160\165\164\133\156\x61\155\x65\x3d" . $no["\x70\150\x6f\156\145\x6b\x65\171"] . "\x5d");
            Ug:
        }
        Dh:
        add_action("\167\160\x5f\x61\x6a\x61\170\137\146\157\x72\155\143\162\141\146\164\x5f\142\141\x73\x69\143\x5f\146\157\162\155\x5f\163\165\x62\155\x69\164", array($this, "\x76\141\154\x69\x64\x61\x74\x65\137\146\157\x72\x6d\143\162\141\146\x74\x5f\146\x6f\162\x6d\x5f\x73\165\x62\155\x69\x74"), 1);
        add_action("\x77\x70\137\x61\x6a\x61\170\x5f\x6e\x6f\160\x72\x69\166\137\x66\x6f\x72\155\143\x72\x61\x66\164\x5f\142\141\163\x69\143\x5f\x66\157\162\x6d\137\163\165\142\155\x69\x74", array($this, "\166\141\154\151\144\x61\164\x65\x5f\146\157\x72\155\x63\x72\141\x66\164\137\146\157\162\155\x5f\x73\165\142\x6d\x69\164"), 1);
        add_action("\x77\160\x5f\141\152\141\x78\137\x75\x6e\163\145\x74\137\x66\x6f\162\155\x63\162\x61\146\164\x5f\x62\x61\x73\151\143\x5f\x73\x65\163\163\151\x6f\x6e", array($this, "\165\x6e\163\145\164\x5f\157\164\160\x5f\163\x65\x73\x73\x69\157\156\x5f\x76\x61\162\x69\x61\142\x6c\x65\x73"));
        add_action("\167\160\137\x61\152\x61\x78\137\x6e\157\x70\162\151\166\x5f\x75\156\x73\x65\x74\137\x66\157\162\x6d\x63\x72\x61\x66\164\137\142\x61\x73\151\143\x5f\x73\x65\x73\163\151\x6f\x6e", array($this, "\165\x6e\x73\x65\164\x5f\x6f\x74\x70\x5f\163\x65\163\163\x69\x6f\156\x5f\166\141\x72\x69\141\x62\154\x65\x73"));
        add_action("\167\x70\137\x65\156\x71\x75\x65\165\x65\x5f\163\x63\162\151\x70\164\x73", array($this, "\145\156\x71\x75\145\165\x65\137\163\143\x72\x69\160\x74\x5f\157\x6e\137\160\x61\x67\145"));
        $this->routeData();
    }
    private function routeData()
    {
        if (array_key_exists("\155\157\x5f\x66\157\x72\x6d\x63\x72\141\146\x74\x5f\142\x61\x73\151\143\137\x6f\x70\x74\x69\157\x6e", $_GET)) {
            goto XQ;
        }
        return;
        XQ:
        if (check_ajax_referer($this->nonce, "\163\145\143\165\x72\x69\164\171", false)) {
            goto Ts;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        Ts:
        $od = MoUtility::mo_sanitize_array($_POST);
        switch (trim(isset($_GET["\155\157\x5f\146\x6f\162\155\143\x72\x61\146\x74\137\142\141\x73\151\x63\x5f\x6f\160\164\151\x6f\x6e"]) ? sanitize_text_field(wp_unslash($_GET["\155\x6f\137\146\x6f\x72\x6d\x63\x72\141\146\164\137\142\x61\x73\151\x63\x5f\157\160\164\151\x6f\156"])) : '')) {
            case "\x6d\151\156\x69\157\x72\x61\156\147\x65\55\x66\157\x72\155\143\x72\x61\x66\164\55\166\x65\x72\151\146\x79":
                $this->handle_formcraft_form($od);
                goto ex;
            case "\x6d\151\156\151\157\x72\x61\156\147\145\55\x66\157\x72\155\143\x72\141\146\x74\55\x66\x6f\x72\155\x2d\157\x74\x70\x2d\145\156\x61\x62\x6c\x65\144":
                wp_send_json($this->isVerificationEnabledForThisForm(isset($od["\x66\157\162\155\x5f\151\x64"]) ? sanitize_text_field(wp_unslash($od["\x66\x6f\162\x6d\x5f\151\144"])) : ''));
                goto ex;
        }
        Mb:
        ex:
    }
    private function handle_formcraft_form($od)
    {
        if ($this->isVerificationEnabledForThisForm(isset($od["\x66\x6f\162\x6d\x5f\x69\144"]) ? sanitize_text_field(wp_unslash($od["\x66\157\162\155\x5f\151\x64"])) : '')) {
            goto oa;
        }
        return;
        oa:
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto cS;
        }
        $this->send_otp_to_email($od);
        goto N6;
        cS:
        $this->send_otp_to_phone($od);
        N6:
    }
    private function send_otp_to_phone($od)
    {
        if (array_key_exists("\165\163\x65\162\137\x70\x68\x6f\x6e\145", $od) && !MoUtility::is_blank($od["\x75\163\145\162\x5f\x70\x68\157\156\x65"])) {
            goto rr;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto yo;
        rr:
        SessionUtils::add_phone_verified($this->form_session_var, $od["\x75\x73\x65\162\x5f\x70\x68\x6f\x6e\145"]);
        $this->send_challenge("\x74\x65\x73\164", '', null, trim($od["\x75\163\x65\x72\x5f\x70\150\x6f\x6e\x65"]), VerificationType::PHONE);
        yo:
    }
    private function send_otp_to_email($od)
    {
        if (array_key_exists("\165\x73\x65\162\137\145\x6d\x61\x69\x6c", $od) && !MoUtility::is_blank($od["\x75\163\x65\x72\137\145\155\141\151\x6c"])) {
            goto oN;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto Vx;
        oN:
        SessionUtils::add_email_verified($this->form_session_var, $od["\x75\x73\145\x72\x5f\x65\155\141\151\154"]);
        $this->send_challenge("\x74\145\163\x74", $od["\165\163\x65\162\x5f\x65\155\x61\x69\154"], null, $od["\165\163\x65\x72\137\145\155\x61\151\x6c"], VerificationType::EMAIL);
        Vx:
    }
    public function validate_formcraft_form_submit()
    {
        $Ol = wp_create_nonce("\x66\x6f\162\x6d\143\x72\141\x66\x74\137\156\x6f\x6e\143\145");
        if (!(!wp_verify_nonce($Ol, "\x66\x6f\162\x6d\x63\x72\x61\146\x74\x5f\156\x6f\156\x63\145") === 1)) {
            goto aR;
        }
        return;
        aR:
        $od = MoUtility::mo_sanitize_array($_POST);
        $Cx = sanitize_text_field($od["\151\144"]);
        if ($this->isVerificationEnabledForThisForm($Cx)) {
            goto mu;
        }
        return;
        mu:
        $this->checkIfVerificationNotStarted($Cx);
        $lK = $this->form_details[$Cx];
        $CY = $this->get_verification_type();
        if (VerificationType::PHONE === $CY && !SessionUtils::is_phone_verified_match($this->form_session_var, isset($od[$lK["\160\150\157\x6e\x65\x6b\x65\171"]]) ? sanitize_text_field(wp_unslash($od[$lK["\x70\x68\x6f\x6e\x65\153\145\x79"]])) : '')) {
            goto vf;
        }
        if (VerificationType::EMAIL === $CY && !SessionUtils::is_email_verified_match($this->form_session_var, isset($od[$lK["\145\155\141\151\x6c\153\145\x79"]]) ? sanitize_text_field(wp_unslash($od[$lK["\x65\155\x61\x69\x6c\x6b\x65\171"]])) : '')) {
            goto dl;
        }
        goto Oc;
        vf:
        $this->sendJSONErrorMessage(array("\x65\x72\x72\x6f\162\x73" => array($this->form_details[$Cx]["\160\150\157\x6e\145\153\x65\171"] => MoMessages::showMessage(MoMessages::PHONE_MISMATCH))));
        goto Oc;
        dl:
        $this->sendJSONErrorMessage(array("\145\x72\x72\x6f\162\163" => array($this->form_details[$Cx]["\145\155\x61\151\x6c\x6b\145\171"] => MoMessages::showMessage(MoMessages::EMAIL_MISMATCH))));
        Oc:
        if (MoUtility::sanitize_check($od, $lK["\x76\145\162\151\146\x79\113\145\x79"])) {
            goto F4;
        }
        $this->sendJSONErrorMessage(array("\x65\162\x72\157\x72\x73" => array($this->form_details[$Cx]["\x76\x65\x72\151\x66\171\x4b\x65\x79"] => MoUtility::get_invalid_otp_method())));
        F4:
        SessionUtils::set_form_or_field_id($this->form_session_var, $Cx);
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $CY)) {
            goto AI;
        }
        $this->validate_challenge($CY, null, isset($od[$lK["\x76\x65\x72\151\x66\171\113\x65\171"]]) ? sanitize_text_field(wp_unslash($od[$lK["\x76\x65\162\x69\146\171\113\145\171"]])) : '');
        AI:
    }
    public function enqueue_script_on_page()
    {
        wp_register_script("\x66\157\x72\155\143\162\x61\x66\164\x73\143\162\151\x70\164", MOV_URL . "\151\x6e\x63\154\x75\144\145\163\x2f\152\x73\57\146\157\162\155\143\x72\x61\146\x74\142\x61\163\x69\x63\56\x6d\x69\x6e\56\x6a\163\77\x76\x65\x72\163\151\157\x6e\75" . MOV_VERSION, array("\x6a\x71\165\145\x72\171"), MOV_VERSION, false);
        wp_localize_script("\146\x6f\162\155\143\x72\141\x66\x74\163\x63\162\x69\x70\164", "\x6d\157\146\x63\x76\141\x72\x73", array("\151\x6d\147\x55\x52\114" => MOV_LOADER_URL, "\x66\x6f\162\155\x43\x72\x61\146\164\106\157\162\x6d\163" => $this->form_details, "\163\151\164\x65\125\x52\114" => site_url(), "\141\x6a\141\x78\125\x52\114" => wp_ajax_url(), "\156\157\x6e\x63\x65" => wp_create_nonce($this->nonce), "\157\x74\x70\x54\171\x70\x65" => $this->otp_type, "\x62\165\164\164\x6f\156\124\x65\170\164" => mo_("\x43\x6c\x69\143\153\40\x68\145\x72\x65\40\x74\157\x20\163\145\156\144\x20\117\124\x50"), "\x62\165\164\x74\x6f\156\x54\151\164\x6c\x65" => $this->otp_type === $this->type_phone_tag ? mo_("\x50\x6c\x65\x61\163\145\40\x65\x6e\x74\x65\162\x20\141\40\120\x68\x6f\156\145\40\x4e\165\x6d\142\x65\162\40\x74\157\x20\x65\156\141\x62\x6c\x65\x20\164\150\x69\x73\40\146\151\x65\154\144\56") : mo_("\x50\x6c\145\141\x73\x65\40\x65\156\x74\x65\162\x20\x61\x6e\40\x65\155\x61\x69\x6c\40\x61\x64\x64\x72\x65\x73\163\40\164\x6f\40\145\x6e\x61\142\x6c\x65\40\164\150\x69\x73\x20\146\151\145\x6c\144\56"), "\141\x6a\141\170\165\x72\x6c" => wp_ajax_url(), "\x74\171\x70\x65\120\150\x6f\156\x65" => $this->type_phone_tag, "\143\x6f\x75\x6e\164\162\x79\x44\162\x6f\160" => get_mo_option("\x73\150\x6f\x77\137\x64\162\x6f\x70\x64\157\x77\x6e\137\157\x6e\137\146\x6f\x72\155")));
        wp_enqueue_script("\x66\157\162\x6d\x63\x72\141\x66\x74\163\x63\162\x69\160\x74");
    }
    public function isVerificationEnabledForThisForm($Cx)
    {
        return array_key_exists($Cx, $this->form_details);
    }
    private function sendJSONErrorMessage($errors)
    {
        $Qg["\146\x61\x69\154\x65\144"] = mo_("\x50\154\x65\141\163\x65\40\143\x6f\x72\162\x65\x63\x74\40\x74\150\145\x20\145\x72\x72\157\x72\x73");
        $Qg["\145\162\162\x6f\x72\163"] = $errors;
        echo wp_json_encode($Qg);
        die;
    }
    private function checkIfVerificationNotStarted($Cx)
    {
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto vX;
        }
        return;
        vX:
        $K6 = MoMessages::showMessage(MoMessages::PLEASE_VALIDATE);
        if ($this->otp_type === $this->type_phone_tag) {
            goto hT;
        }
        $this->sendJSONErrorMessage(array("\145\x72\x72\157\162\163" => array($this->form_details[$Cx]["\x65\x6d\141\151\x6c\153\x65\x79"] => $K6)));
        goto an;
        hT:
        $this->sendJSONErrorMessage(array("\x65\162\162\x6f\162\163" => array($this->form_details[$Cx]["\160\150\157\156\145\x6b\x65\171"] => $K6)));
        an:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto sA;
        }
        return;
        sA:
        $BV = SessionUtils::get_form_or_field_id($this->form_session_var);
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
        $this->sendJSONErrorMessage(array("\x65\162\162\157\162\163" => array($this->form_details[$BV]["\166\x65\162\151\x66\171\113\x65\x79"] => MoUtility::get_invalid_otp_method())));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
        wp_send_json(MoUtility::create_json("\165\x6e\163\x65\164\40\x76\x61\162\151\141\142\x6c\x65\x20\x73\x75\x63\x63\x65\163\x73", MoConstants::SUCCESS_JSON_TYPE));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto j2;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        j2:
        return $hG;
    }
    private function isFormCraftPluginInstalled()
    {
        return MoUtility::get_active_plugin_version("\x46\x6f\162\x6d\103\x72\x61\x66\164") < 3 ? false : true;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto oW;
        }
        return;
        oW:
        if (!(!array_key_exists("\x66\x6f\x72\x6d\x63\162\141\146\x74\x5f\146\157\x72\x6d", $_POST) || !current_user_can("\155\x61\156\141\x67\x65\137\157\x70\x74\151\157\156\x73") || !check_admin_referer($this->admin_nonce))) {
            goto c3;
        }
        return;
        c3:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!(isset($od["\155\x6f\x5f\x63\165\163\x74\157\155\145\x72\137\166\x61\154\151\x64\141\x74\151\x6f\156\137\146\x6f\x72\155\x63\x72\141\x66\164\137\145\156\x61\142\154\x65"]) && !$this->isFormCraftPluginInstalled())) {
            goto V0;
        }
        $DN = MoMessages::showMessage(MoMessages::PLUGIN_INSTALL, array("\146\157\x72\x6d\x6e\x61\x6d\145" => $this->form_name));
        do_action("\x6d\x6f\137\x72\x65\147\151\x73\x74\162\141\x74\x69\157\156\x5f\x73\150\x6f\x77\x5f\x6d\x65\163\163\x61\x67\x65", $DN, MoConstants::ERROR);
        return;
        V0:
        foreach (array_filter($od["\146\157\x72\155\143\162\141\146\164\137\146\x6f\162\155"]["\146\x6f\162\x6d"]) as $j1 => $no) {
            $no = sanitize_text_field($no);
            $lK = $this->getFormCraftFormDataFromID($no);
            if (!MoUtility::is_blank($lK)) {
                goto l5;
            }
            goto Bk;
            l5:
            $Jg = $this->getFieldIDs($od, $j1, $lK);
            $form[$no] = array("\x65\x6d\141\x69\154\153\x65\x79" => $Jg["\x65\x6d\141\151\x6c\113\x65\171"], "\160\150\157\x6e\145\x6b\x65\171" => $Jg["\x70\150\x6f\156\x65\x4b\145\x79"], "\166\x65\162\151\146\171\113\x65\171" => $Jg["\x76\145\x72\151\x66\x79\x4b\145\x79"], "\160\x68\157\x6e\145\137\x73\150\157\x77" => isset($od["\146\157\x72\155\143\x72\141\146\164\137\146\157\x72\x6d"]["\x70\x68\157\156\145\x6b\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\146\x6f\162\155\x63\162\x61\x66\164\x5f\146\x6f\162\x6d"]["\x70\150\157\156\145\x6b\145\x79"][$j1])) : '', "\145\x6d\x61\x69\154\137\x73\150\157\167" => isset($od["\146\157\x72\155\x63\x72\x61\x66\x74\137\x66\x6f\162\155"]["\x65\155\x61\151\x6c\153\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\x6f\162\x6d\143\x72\141\x66\x74\x5f\146\x6f\x72\x6d"]["\x65\x6d\x61\151\154\153\145\171"][$j1])) : '', "\x76\x65\162\151\146\x79\x5f\163\150\x6f\x77" => isset($od["\146\157\162\155\143\x72\141\146\x74\137\x66\x6f\x72\x6d"]["\166\x65\162\151\x66\171\113\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\x6f\x72\x6d\x63\162\141\x66\164\137\x66\x6f\162\x6d"]["\166\x65\162\x69\146\x79\113\x65\171"][$j1])) : '');
            Bk:
        }
        AX:
        $this->is_form_enabled = $this->sanitize_form_post("\x66\157\x72\x6d\143\x72\x61\x66\x74\x5f\145\156\x61\x62\x6c\x65");
        $this->otp_type = $this->sanitize_form_post("\x66\x6f\162\x6d\143\162\x61\x66\x74\x5f\x65\x6e\141\142\154\145\x5f\x74\x79\160\x65");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\146\x6f\162\x6d\143\162\x61\146\164\137\x65\156\x61\x62\154\145", $this->is_form_enabled);
        update_mo_option("\x66\157\x72\155\143\162\x61\x66\x74\x5f\145\156\x61\142\154\x65\x5f\x74\171\x70\x65", $this->otp_type);
        update_mo_option("\146\x6f\x72\155\143\162\141\146\164\x5f\x6f\164\x70\x5f\x65\x6e\x61\142\x6c\145\x64", maybe_serialize($this->form_details));
    }
    private function getFieldIDs($od, $j1, $lK)
    {
        $Jg = array("\x65\155\x61\x69\x6c\113\145\171" => '', "\x70\x68\x6f\156\x65\113\x65\171" => '', "\166\x65\162\x69\x66\x79\113\145\x79" => '');
        if (!empty($od)) {
            goto sb;
        }
        return $Jg;
        sb:
        foreach ($lK as $form) {
            if (!(strcasecmp($form["\x65\x6c\x65\155\x65\x6e\164\x44\145\146\141\x75\x6c\x74\163"]["\155\x61\151\x6e\x5f\x6c\x61\x62\x65\x6c"], sanitize_text_field($od["\146\x6f\162\155\143\162\141\146\164\x5f\146\157\162\x6d"]["\145\x6d\141\151\154\153\145\171"][$j1])) === 0)) {
                goto g7;
            }
            $Jg["\x65\155\x61\151\x6c\x4b\x65\x79"] = $form["\151\144\145\156\x74\151\146\x69\145\162"];
            g7:
            if (!(strcasecmp($form["\x65\154\x65\155\x65\156\164\104\145\146\x61\x75\x6c\164\163"]["\155\141\151\x6e\137\154\x61\x62\145\x6c"], sanitize_text_field($od["\x66\x6f\x72\x6d\x63\x72\141\146\x74\x5f\146\157\x72\x6d"]["\x70\150\x6f\x6e\x65\153\x65\171"][$j1])) === 0)) {
                goto ui;
            }
            $Jg["\x70\150\157\x6e\x65\x4b\145\171"] = $form["\151\x64\x65\x6e\164\151\x66\x69\x65\x72"];
            ui:
            if (!(strcasecmp($form["\x65\154\145\155\145\156\164\x44\x65\146\x61\165\x6c\164\163"]["\x6d\141\x69\156\x5f\154\141\142\145\x6c"], sanitize_text_field($od["\x66\x6f\x72\x6d\x63\162\x61\x66\x74\x5f\x66\x6f\x72\x6d"]["\166\145\x72\151\x66\171\113\145\x79"][$j1])) === 0)) {
                goto ew;
            }
            $Jg["\x76\145\x72\x69\146\171\113\145\x79"] = $form["\x69\144\x65\x6e\164\x69\x66\151\145\162"];
            ew:
            Wq:
        }
        Rl:
        return $Jg;
    }
    private function getFormCraftFormDataFromID($Cx)
    {
        global $wpdb;
        $Ed = $wpdb->get_var($wpdb->prepare("\x53\105\114\105\x43\x54\x20\155\145\x74\x61\x5f\x62\x75\151\154\144\145\162\x20\106\122\117\x4d\x20{$wpdb->prefix}\x66\x6f\x72\155\143\x72\141\x66\x74\x5f\142\137\146\157\162\155\163\x20\x57\110\x45\122\x45\40\151\144\x3d\40\45\163", array($Cx)));
        $Ed = json_decode(stripcslashes($Ed), 1);
        return $Ed["\146\x69\x65\x6c\144\x73"];
    }
}
Ch:
