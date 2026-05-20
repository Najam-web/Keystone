<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\120\x41\124\110")) {
    goto bYv;
}
exit;
bYv:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Traits\Instance;
use ReflectionException;
use WC_Emails;
use WC_Social_Login_Provider_Profile;
if (class_exists("\x57\157\157\103\x6f\155\x6d\x65\162\x63\145\123\157\143\151\141\154\x4c\157\x67\151\156\106\x6f\162\x6d")) {
    goto zZP;
}
class WooCommerceSocialLoginForm extends FormHandler implements IFormHandler
{
    use Instance;
    private $oauth_providers = array("\146\x61\143\x65\142\x6f\x6f\x6b", "\164\x77\151\x74\x74\145\x72", "\x67\157\157\147\154\145", "\x61\x6d\x61\x7a\157\156", "\154\151\x6e\x6b\145\x64\111\x6e", "\160\x61\171\x70\x61\x6c", "\x69\x6e\163\x74\141\147\162\x61\155", "\x64\x69\x73\x71\x75\x73", "\x79\x61\150\x6f\x6f", "\x76\x6b");
    protected function __construct()
    {
        $this->is_login_or_social_form = true;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WC_SOCIAL_LOGIN;
        $this->type_phone_tag = "\160\x68\157\x6e\x65";
        $this->phone_form_id = "\43\155\x6f\x5f\x70\x68\157\156\x65\137\x6e\165\155\x62\x65\x72";
        $this->form_key = "\x57\x43\137\123\117\103\x49\x41\x4c\137\114\x4f\107\111\x4e";
        $this->form_name = mo_("\127\x6f\x6f\x43\157\155\155\x65\162\143\x65\40\123\x6f\x63\151\141\x6c\40\x4c\157\x67\151\156\40\50\40\123\115\x53\40\126\145\162\151\146\x69\143\x61\x74\151\157\156\x20\117\156\154\171\40\51");
        $this->is_form_enabled = get_mo_option("\x77\143\137\163\x6f\x63\151\x61\154\x5f\154\157\x67\151\x6e\x5f\x65\x6e\141\x62\154\145");
        $this->form_documents = MoFormDocs::WC_SOCIAL_LOGIN;
        parent::__construct();
    }
    public function handle_form()
    {
        $this->includeRequiredFiles();
        foreach ($this->oauth_providers as $OP) {
            add_filter("\x77\143\x5f\163\x6f\143\x69\141\x6c\x5f\154\157\147\x69\156\137" . $OP . "\x5f\160\162\157\146\151\x6c\x65", array($this, "\155\x6f\137\167\143\137\x73\x6f\x63\151\x61\154\137\x6c\x6f\x67\x69\156\137\160\x72\x6f\x66\151\x6c\145"), 99, 2);
            add_filter("\167\143\x5f\163\157\x63\151\141\154\x5f\x6c\x6f\x67\x69\156\x5f" . $OP . "\137\156\x65\x77\137\165\x73\145\x72\137\x64\x61\x74\141", array($this, "\155\x6f\x5f\x77\143\137\x73\x6f\x63\151\141\154\x5f\154\157\x67\151\x6e"), 99, 2);
            nzI:
        }
        DnY:
        $this->routeData();
    }
    public function routeData()
    {
        if (array_key_exists("\155\157\x5f\145\x78\164\145\x72\x6e\141\154\137\x70\157\160\x75\x70\137\157\160\x74\151\x6f\156", $_REQUEST)) {
            goto VE7;
        }
        return;
        VE7:
        if (check_ajax_referer("\x6d\157\x5f\x70\157\160\x75\160\x5f\157\x70\x74\151\x6f\156\x73", "\x6d\157\x70\x6f\160\x75\160\x5f\167\x70\156\x6f\156\143\145", false)) {
            goto png;
        }
        wp_send_json(MoUtility::create_json("\x4e\157\x74\40\x61\40\166\x61\x6c\151\144\x20\x72\x65\x71\165\x65\x73\x74\40\x21", MoConstants::ERROR_JSON_TYPE));
        png:
        $od = MoUtility::mo_sanitize_array($_POST);
        switch (trim(sanitize_text_field(wp_unslash($_REQUEST["\155\x6f\137\145\x78\164\x65\x72\x6e\x61\x6c\x5f\x70\x6f\x70\x75\x70\x5f\x6f\x70\x74\151\x6f\156"])))) {
            case "\155\x69\x6e\151\x6f\162\x61\156\147\145\x2d\141\x6a\141\170\x2d\157\x74\x70\x2d\147\x65\156\x65\x72\141\x74\x65":
                $this->mo_handle_wc_ajax_send_otp($od);
                goto MMR;
            case "\155\x69\x6e\x69\x6f\x72\x61\156\147\145\x2d\141\x6a\141\170\55\157\164\160\55\x76\x61\154\x69\144\x61\164\145":
                $this->processOTPEntered($od);
                goto MMR;
            case "\x6d\x6f\x5f\x61\152\x61\170\x5f\146\x6f\x72\x6d\137\x76\141\x6c\x69\144\141\164\x65":
                $this->mo_handle_wc_create_user_action($od);
                goto MMR;
        }
        qpa:
        MMR:
    }
    public function includeRequiredFiles()
    {
        if (!function_exists("\x69\163\x5f\x70\x6c\165\147\151\x6e\x5f\x61\143\164\151\166\145")) {
            include_once ABSPATH . "\167\160\x2d\141\144\155\151\x6e\x2f\x69\x6e\143\x6c\165\144\145\x73\57\160\x6c\165\147\151\x6e\56\x70\150\160";
        }
        if (!is_plugin_active("\x77\x6f\x6f\143\x6f\x6d\155\145\162\x63\x65\x2d\x73\x6f\143\x69\141\154\x2d\154\157\x67\151\x6e\57\167\x6f\x6f\x63\x6f\155\155\145\x72\x63\x65\x2d\x73\157\x63\x69\141\154\x2d\x6c\157\147\x69\x6e\56\x70\150\x70")) {
            goto KVq;
        }
        require_once plugin_dir_path(MOV_DIR) . "\167\x6f\157\143\x6f\155\x6d\145\162\143\145\x2d\163\x6f\143\151\x61\154\x2d\x6c\x6f\147\x69\x6e\x2f\x73\162\143\57\x63\154\x61\x73\163\55\167\x63\55\163\157\x63\x69\x61\154\x2d\154\x6f\147\x69\x6e\55\x70\162\x6f\x76\151\x64\x65\162\55\160\162\x6f\x66\x69\154\145\x2e\160\150\160";
        KVq:
    }
    public function mo_wc_social_login_profile($SS, $kW)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        MoPHPSessions::add_session_var("\167\x63\137\x70\162\x6f\x76\x69\x64\145\162", $SS);
        MoPHPSessions::add_session_var("\167\x63\137\160\162\157\x76\x69\x64\x65\x72\137\151\x64", maybe_serialize($kW));
        return $SS;
    }
    public function mo_wc_social_login($X8, $SS)
    {
        $this->send_challenge(null, $X8["\x75\x73\145\x72\x5f\x65\155\141\151\154"], null, null, "\x65\170\x74\145\162\156\141\x6c", null, array("\144\x61\164\141" => $X8, "\x6d\x65\163\x73\x61\x67\x65" => MoMessages::showMessage(MoMessages::PHONE_VALIDATION_MSG), "\x66\157\162\155" => "\x57\x43\x5f\x53\117\103\111\x41\x4c", "\143\x75\x72\154" => MoUtility::current_page_url()), null, $this->form_session_var);
    }
    public function mo_handle_wc_create_user_action($aF)
    {
        if (!(!$this->checkIfVerificationNotStarted() && SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->type_phone_tag))) {
            goto o9l;
        }
        $this->create_new_wc_social_customer($aF);
        o9l:
    }
    public function create_new_wc_social_customer($pW)
    {
        require_once plugin_dir_path(MOV_DIR) . "\x77\157\157\x63\157\x6d\x6d\145\162\143\x65\x2f\x69\156\x63\x6c\x75\x64\145\163\x2f\x63\x6c\x61\163\163\55\x77\x63\55\145\155\141\x69\x6c\x73\56\160\x68\160";
        WC_Emails::init_transactional_emails();
        $fj = MoPHPSessions::get_session_var("\167\x63\137\160\x72\x6f\x76\x69\x64\145\x72");
        $kW = maybe_unserialize(sanitize_text_field(MoPHPSessions::get_session_var("\167\143\137\160\162\x6f\166\151\x64\x65\162\137\151\144")));
        if (!empty($kW)) {
            goto tCA;
        }
        $this->redirect("\x65\x72\162\x6f\x72", 0, "\x77\143\x2d\x73\x6f\143\151\x61\154\55\x6c\x6f\147\151\156\55\155\151\163\163\151\x6e\147\x2d\160\x72\x6f\x76\x69\x64\x65\x72");
        return;
        tCA:
        $this->unset_otp_session_variables();
        $SS = new WC_Social_Login_Provider_Profile($kW, $fj);
        $ye = $pW["\155\157\x5f\160\x68\157\156\x65\x5f\156\x75\x6d\x62\145\x72"];
        $pW = array("\162\157\154\145" => "\143\165\x73\164\x6f\155\x65\162", "\x75\163\x65\162\137\x6c\x6f\147\151\156" => $SS->has_email() ? sanitize_email($SS->get_email()) : $SS->get_nickname(), "\x75\163\145\162\x5f\145\155\x61\151\154" => $SS->get_email(), "\165\163\x65\162\137\160\x61\x73\x73" => wp_generate_password(), "\x66\x69\x72\x73\164\137\156\141\155\145" => $SS->get_first_name(), "\x6c\141\x73\164\137\x6e\141\155\145" => $SS->get_last_name());
        if (!empty($pW["\x75\x73\x65\x72\x5f\x6c\x6f\x67\151\x6e"])) {
            goto U7p;
        }
        $pW["\x75\163\x65\162\x5f\x6c\157\x67\151\x6e"] = $pW["\146\151\x72\163\x74\x5f\156\x61\155\145"] . $pW["\154\141\163\x74\137\x6e\141\x6d\x65"];
        U7p:
        $gV = 1;
        $Q6 = $pW["\165\163\145\162\137\x6c\157\147\x69\x6e"];
        r91:
        if (!username_exists($pW["\x75\x73\145\162\x5f\154\x6f\147\151\x6e"])) {
            goto HXk;
        }
        $pW["\165\163\145\162\137\x6c\x6f\147\x69\x6e"] = $Q6 . $gV;
        $gV++;
        goto r91;
        HXk:
        $Mc = wp_insert_user($pW);
        update_user_meta($Mc, "\142\x69\x6c\154\151\x6e\x67\137\x70\150\157\x6e\x65", MoUtility::process_phone_number($ye));
        update_user_meta($Mc, "\x74\145\154\x65\160\x68\157\156\145", MoUtility::process_phone_number($ye));
        do_action("\x77\157\x6f\x63\157\x6d\x6d\x65\162\x63\145\x5f\x63\162\145\x61\x74\145\x64\137\143\165\x73\x74\157\155\145\162", $Mc, $pW, false);
        $user = get_user_by("\x69\x64", $Mc);
        $SS->update_customer_profile($user->ID, $user);
        $DN = apply_filters("\x77\143\137\x73\x6f\x63\151\x61\x6c\137\x6c\x6f\x67\151\156\137\163\145\x74\137\141\165\x74\x68\x5f\143\157\x6f\x6b\x69\145", '', $user);
        if (!$DN) {
            goto eZv;
        }
        wc_add_notice($DN, "\156\157\x74\x69\x63\145");
        goto xai;
        eZv:
        wc_set_customer_auth_cookie($user->ID);
        update_user_meta($user->ID, "\137\167\143\137\163\157\143\x69\141\154\137\x6c\x6f\147\x69\156\137" . $SS->get_provider_id() . "\137\154\157\x67\151\156\x5f\x74\x69\155\145\x73\x74\141\155\x70", current_time("\x59\57\x6d\x2f\x64\40\110\x3a\151\72\x73"));
        update_user_meta($user->ID, "\137\x77\x63\x5f\x73\x6f\x63\151\x61\154\x5f\154\157\x67\x69\x6e\x5f" . $SS->get_provider_id() . "\137\154\x6f\x67\151\156\137\x74\151\x6d\145\x73\164\x61\155\x70\137\x67\155\164", time());
        do_action("\x77\143\137\163\x6f\x63\151\141\154\x5f\x6c\x6f\x67\x69\156\137\165\163\145\162\137\x61\x75\x74\x68\x65\156\164\x69\x63\141\164\x65\144", $user->ID, $SS->get_provider_id());
        xai:
        if (is_wp_error($Mc)) {
            goto xyv;
        }
        $this->redirect(null, $Mc);
        goto KS1;
        xyv:
        $this->redirect("\x65\162\162\157\x72", 0, $Mc->get_error_code());
        KS1:
    }
    public function redirect($Tm = null, $aG = 0, $KC = "\x77\x63\55\x73\157\143\151\x61\154\x2d\154\x6f\147\x69\x6e\x2d\x65\162\162\x6f\x72")
    {
        $user = get_user_by("\151\144", $aG);
        if (MoUtility::is_blank($user->user_email)) {
            goto Xr3;
        }
        $qF = isset($_SERVER["\110\124\124\x50\137\125\123\105\122\137\x41\107\105\116\x54"]) ? sanitize_text_field(wp_unslash($_SERVER["\110\124\x54\120\x5f\x55\123\105\122\x5f\101\x47\105\x4e\124"])) : null;
        $sF = get_transient("\x77\143\163\154\x5f" . md5(isset($_SERVER["\122\105\115\x4f\x54\x45\x5f\101\104\104\x52"]) ? sanitize_text_field(wp_unslash($_SERVER["\122\x45\x4d\117\124\105\137\101\x44\x44\x52"])) : null . $qF));
        $sF = $sF ? esc_url(urldecode($sF)) : wc_get_page_permalink("\155\171\141\143\x63\x6f\x75\x6e\x74");
        delete_transient("\167\x63\x73\x6c\137" . md5(isset($_SERVER["\122\x45\115\x4f\124\105\137\x41\x44\104\122"]) ? sanitize_text_field(wp_unslash($_SERVER["\x52\105\115\117\124\x45\137\101\104\104\122"])) : null . sanitize_text_field(wp_unslash($_SERVER["\110\x54\x54\x50\x5f\x55\x53\x45\122\137\101\107\x45\116\x54"]))));
        goto gTu;
        Xr3:
        $sF = add_query_arg("\167\143\x2d\x73\x6f\x63\151\141\154\x2d\x6c\157\x67\151\156\x2d\x6d\x69\x73\x73\151\156\147\x2d\x65\155\x61\x69\x6c", "\164\x72\x75\x65", wc_customer_edit_account_url());
        gTu:
        if (!("\145\162\162\157\162" === $Tm)) {
            goto Afh;
        }
        $sF = add_query_arg($KC, "\x74\x72\x75\x65", $sF);
        Afh:
        wp_safe_redirect(esc_url_raw($sF));
        exit;
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        wp_send_json(MoUtility::create_json(MoUtility::get_invalid_otp_method(), MoConstants::ERROR_JSON_TYPE));
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS, MoConstants::SUCCESS_JSON_TYPE));
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function mo_handle_wc_ajax_send_otp($od)
    {
        if ($this->checkIfVerificationNotStarted()) {
            goto e2a;
        }
        $this->send_challenge("\141\x6a\141\x78\137\160\x68\x6f\156\145", '', null, trim($od["\x75\163\145\162\x5f\160\x68\x6f\x6e\x65"]), $this->type_phone_tag, null, $od, null, $this->form_session_var);
        e2a:
    }
    public function processOTPEntered($od)
    {
        if (!$this->checkIfVerificationNotStarted()) {
            goto cvG;
        }
        return;
        cvG:
        $ye = MoPHPSessions::get_session_var("\x70\150\157\156\145\x5f\x6e\x75\155\x62\145\x72\137\x6d\x6f");
        if (strcmp($ye, MoUtility::process_phone_number($od["\x75\163\x65\x72\x5f\x70\150\157\156\x65"])) !== 0) {
            goto LSW;
        }
        $this->validate_challenge($this->type_phone_tag);
        goto me4;
        LSW:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        me4:
    }
    private function checkIfVerificationNotStarted()
    {
        return !SessionUtils::is_otp_initialized($this->form_session_var);
    }
    public function get_phone_number_selector($hG)
    {
        if (!$this->is_form_enabled()) {
            goto Ki6;
        }
        array_push($hG, $this->phone_form_id);
        Ki6:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto Qkk;
        }
        return;
        Qkk:
        $this->is_form_enabled = $this->sanitize_form_post("\167\143\x5f\x73\157\x63\x69\x61\x6c\x5f\154\x6f\147\x69\x6e\x5f\145\x6e\141\x62\154\145");
        update_mo_option("\x77\143\x5f\163\x6f\143\x69\x61\x6c\x5f\154\157\147\151\x6e\x5f\145\x6e\141\x62\x6c\145", $this->is_form_enabled);
    }
    public function get_email_phone_data()
    {
        return array("\145\155\x61\151\x6c" => '', "\160\x68\x6f\x6e\145" => '');
    }
}
zZP:
