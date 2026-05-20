<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\x53\x50\x41\x54\110")) {
    goto fDz;
}
exit;
fDz:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
use WP_Error;
use WP_User;
if (class_exists("\x57\120\114\157\x67\151\156\x46\157\x72\155")) {
    goto Ct1;
}
class WPLoginForm extends FormHandler implements IFormHandler
{
    use Instance;
    private $save_phone_numbers;
    private $by_pass_admin;
    private $allow_login_through_phone;
    private $skip_password_check;
    private $user_label;
    private $delay_otp;
    private $delay_otp_interval;
    private $skip_pass_fallback;
    private $create_user_action;
    private $time_stamp_meta_key = "\155\157\166\137\154\141\163\164\137\x76\x65\x72\x69\x66\x69\x65\x64\137\x64\164\x74\155";
    private $redirect_to_page;
    private $redirect_after_login;
    private $login_with_otp_button_text;
    private $login_with_pass_button_text;
    private $login_with_pass_button_css;
    protected function __construct()
    {
        $this->is_login_or_social_form = true;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WP_LOGIN_REG_PHONE;
        $this->form_session_var2 = FormSessionVars::WP_DEFAULT_LOGIN;
        $this->phone_form_id = "\43\x6d\157\137\x70\x68\157\x6e\145\137\156\165\x6d\142\x65\x72";
        $this->type_phone_tag = "\x6d\157\137\x77\x70\137\154\x6f\147\151\x6e\x5f\x70\x68\157\x6e\x65\137\145\156\x61\142\x6c\145";
        $this->type_email_tag = "\155\157\x5f\167\160\137\154\x6f\147\151\156\137\x65\155\141\151\x6c\137\145\x6e\x61\x62\154\x65";
        $this->form_key = "\x57\120\x5f\104\105\x46\101\125\x4c\124\x5f\114\117\107\111\116";
        $this->form_name = mo_("\x57\157\x72\144\120\162\145\163\163\x20\57\40\x57\157\x6f\x43\x6f\x6d\155\145\x72\143\145\x20\x2f\x20\125\x6c\164\x69\x6d\141\x74\145\x20\115\145\155\x62\x65\162\x20\114\157\x67\151\156\x20\x46\157\162\x6d");
        $this->is_form_enabled = get_mo_option("\x77\160\x5f\x6c\157\147\x69\156\137\145\156\x61\x62\x6c\x65");
        $this->user_label = get_mo_option("\x77\x70\x5f\165\163\x65\x72\x6e\141\155\145\x5f\x6c\141\x62\x65\x6c\137\164\145\170\164");
        $this->user_label = $this->user_label ? mo_($this->user_label) : mo_("\125\x73\145\x72\156\x61\x6d\x65\54\40\x45\55\x6d\x61\151\154\40\x6f\162\x20\120\x68\157\156\x65\x20\116\157\56");
        $this->skip_password_check = get_mo_option("\x77\x70\x5f\x6c\157\147\x69\156\x5f\x73\x6b\151\x70\x5f\x70\141\x73\163\x77\x6f\162\144");
        $this->allow_login_through_phone = get_mo_option("\167\x70\137\154\157\147\151\x6e\137\141\154\x6c\157\x77\137\x70\x68\x6f\156\x65\137\154\x6f\147\x69\156");
        $this->skip_pass_fallback = get_mo_option("\x77\x70\137\x6c\x6f\147\151\156\137\163\153\x69\160\137\x70\141\163\163\167\x6f\162\x64\137\146\141\154\x6c\142\141\x63\153");
        $this->delay_otp = get_mo_option("\x77\160\x5f\x6c\157\147\x69\x6e\x5f\x64\145\x6c\141\171\137\x6f\x74\x70");
        $this->delay_otp_interval = get_mo_option("\x77\x70\137\x6c\x6f\x67\x69\156\137\x64\x65\x6c\x61\171\137\x6f\x74\160\137\x69\156\x74\x65\x72\166\141\x6c");
        $this->login_with_otp_button_text = get_mo_option("\167\x70\137\154\157\x67\151\156\x5f\x77\x69\164\x68\x5f\x6f\164\160\x5f\142\x75\x74\164\x6f\156\x5f\164\145\x78\164") ? get_mo_option("\167\160\x5f\x6c\x6f\x67\151\x6e\137\x77\151\164\150\137\x6f\164\160\137\142\x75\164\x74\x6f\156\x5f\164\x65\170\164") : mo_("\114\x6f\147\x69\x6e\x20\x57\151\164\150\x20\x4f\124\120");
        $this->login_with_pass_button_text = get_mo_option("\x77\x70\137\154\x6f\x67\x69\x6e\x5f\167\x69\x74\x68\x5f\x70\x61\x73\163\x5f\x62\x75\x74\164\157\x6e\137\164\x65\170\164") ? get_mo_option("\167\x70\x5f\154\157\147\151\156\x5f\167\x69\164\x68\x5f\x70\x61\163\163\x5f\x62\x75\x74\164\157\x6e\137\164\145\170\x74") : mo_("\x4c\x6f\x67\x69\156\40\x57\151\x74\150\x20\x50\x61\x73\x73\x77\157\x72\x64");
        $this->login_with_pass_button_css = get_mo_option("\x77\160\x5f\154\157\x67\151\x6e\137\167\x69\164\x68\x5f\160\x61\x73\163\137\x62\x75\164\x74\x6f\x6e\x5f\143\163\163");
        $this->delay_otp_interval = $this->delay_otp_interval ? $this->delay_otp_interval : 43800;
        $this->form_documents = MoFormDocs::LOGIN_FORM;
        if (!($this->skip_password_check || $this->allow_login_through_phone)) {
            goto ZX9;
        }
        add_action("\154\157\147\x69\156\137\145\156\x71\165\145\165\145\x5f\x73\143\162\151\160\x74\x73", array($this, "\x6d\151\x6e\x69\x6f\162\x61\156\147\x65\137\x72\x65\147\151\163\x74\145\162\x5f\154\x6f\x67\x69\x6e\x5f\163\143\162\x69\x70\x74"));
        add_action("\167\160\x5f\145\156\x71\165\145\165\145\137\x73\x63\x72\151\160\x74\x73", array($this, "\x6d\151\x6e\151\157\x72\141\x6e\147\145\x5f\162\145\x67\x69\163\x74\145\162\x5f\x6c\x6f\147\151\156\x5f\x73\x63\x72\x69\x70\x74"));
        ZX9:
        parent::__construct();
    }
    protected function get_phone_key_option_name()
    {
        return "\x77\160\137\x6c\x6f\x67\x69\156\137\x6b\145\171";
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\167\x70\137\154\157\147\x69\x6e\x5f\x65\156\x61\142\x6c\145\x5f\x74\171\160\x65");
        $this->save_phone_numbers = get_mo_option("\167\x70\x5f\x6c\157\147\x69\x6e\137\x72\x65\x67\x69\163\164\x65\x72\x5f\x70\x68\157\156\x65");
        $this->by_pass_admin = get_mo_option("\x77\x70\x5f\x6c\x6f\147\151\x6e\137\142\x79\x70\x61\163\163\x5f\x61\144\155\151\156");
        $this->restrict_duplicates = get_mo_option("\x77\160\137\x6c\x6f\x67\x69\156\137\x72\145\163\164\162\151\143\164\x5f\144\x75\160\154\151\x63\x61\x74\145\163");
        $this->redirect_after_login = get_mo_option("\167\160\x5f\x6c\x6f\147\151\156\x5f\x72\145\144\x69\162\x65\x63\x74\x69\x6f\156\137\145\156\141\x62\154\x65");
        $this->redirect_to_page = get_mo_option("\x6c\157\147\151\156\x5f\143\165\163\164\x6f\155\137\162\x65\144\151\162\145\143\164");
        add_filter("\141\x75\164\150\145\x6e\x74\x69\x63\141\x74\x65", array($this, "\155\157\x5f\x68\141\x6e\144\154\145\x5f\x6d\x6f\137\167\x70\137\x6c\157\x67\x69\x6e"), 99, 3);
        add_action("\x77\160\x5f\141\152\x61\x78\x5f\x6d\x6f\x2d\x61\144\155\x69\x6e\55\x63\150\145\143\x6b", array($this, "\x69\163\101\x64\155\151\x6e"));
        add_action("\x77\160\137\141\x6a\x61\x78\137\156\x6f\x70\162\x69\166\137\x6d\x6f\x2d\141\x64\155\x69\156\55\x63\x68\x65\x63\x6b", array($this, "\151\163\101\x64\155\x69\156"));
        if (!class_exists("\x55\115")) {
            goto PDE;
        }
        add_filter("\167\160\x5f\x61\165\x74\x68\x65\x6e\x74\151\x63\x61\164\145\137\165\163\x65\162", array($this, "\x6d\x6f\137\147\145\x74\137\x61\156\x64\x5f\x72\x65\x74\x75\x72\x6e\137\165\x73\145\x72"), 99, 2);
        add_filter("\165\x6d\137\x63\x75\163\164\157\155\137\141\x75\x74\150\x65\x6e\x74\151\143\141\x74\145\137\145\162\162\x6f\162\137\143\x6f\144\x65\x73", array($this, "\155\x6f\x5f\147\145\164\137\x75\155\137\x66\x6f\162\155\137\145\162\x72\x6f\162\x73"), 99, 1);
        PDE:
        $this->routeData();
    }
    public function isAdmin()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto XzZ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        exit;
        XzZ:
        $aF = MoUtility::mo_sanitize_array($_POST);
        $mo = MoUtility::sanitize_check("\165\163\145\x72\156\x61\x6d\145", $aF);
        $user = is_email($mo) ? get_user_by("\x65\x6d\x61\x69\154", $mo) : get_user_by("\154\157\147\151\156", $mo);
        if (!(!$user && $this->allow_login_through_phone && $this->check_phone_length($mo))) {
            goto Qig;
        }
        $user = $this->getUserFromPhoneNumber($mo);
        Qig:
        if ($user) {
            goto BGp;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_USERNAME), MoConstants::ERROR_JSON_TYPE));
        BGp:
        $EE = user_can($user, "\155\x61\x6e\x61\x67\x65\137\x6f\x70\x74\x69\x6f\156\163");
        $Tm = $EE ? MoConstants::SUCCESS_JSON_TYPE : MoConstants::ERROR_JSON_TYPE;
        $DN = $EE ? mo_("\x41\144\155\151\156\x20\165\x73\x65\x72") : mo_("\116\157\x74\40\x61\156\40\x61\x64\155\x69\156\x20\165\163\145\x72");
        wp_send_json(MoUtility::create_json($DN, $Tm));
    }
    public function mo_get_um_form_errors($errors)
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $BV = MoUtility::sanitize_check("\146\x6f\x72\x6d\x5f\151\144", $od);
        $mo = MoUtility::sanitize_check("\x75\x73\x65\162\x6e\141\x6d\145\x2d" . $BV, $od);
        $z9 = MoUtility::sanitize_check("\165\163\x65\x72\x5f\x70\141\x73\163\167\x6f\x72\x64\x2d" . $BV, $od);
        $user = $this->getUser($mo, $od, $z9);
        if (!is_wp_error($user)) {
            goto n6O;
        }
        array_push($errors, $user->get_error_code());
        n6O:
        return $errors;
    }
    private function routeData()
    {
        if (array_key_exists("\x6d\157\137\x65\170\164\x65\x72\156\x61\x6c\137\x70\157\160\165\x70\x5f\157\160\x74\x69\x6f\x6e", $_REQUEST)) {
            goto OPB;
        }
        return;
        OPB:
        if (check_ajax_referer("\x6d\157\x5f\160\x6f\160\165\x70\x5f\x6f\x70\164\151\x6f\156\163", "\x6d\157\x70\x6f\160\x75\x70\x5f\x77\x70\x6e\x6f\x6e\x63\145", false)) {
            goto x1g;
        }
        wp_send_json(MoUtility::create_json("\x4e\157\164\x20\141\x20\166\x61\x6c\151\x64\x20\x72\x65\161\165\145\163\x74\x20\41", MoConstants::ERROR_JSON_TYPE));
        x1g:
        $aF = MoUtility::mo_sanitize_array($_POST);
        switch (trim(sanitize_text_field(wp_unslash($_REQUEST["\x6d\x6f\x5f\145\170\164\x65\162\156\x61\x6c\x5f\x70\x6f\x70\x75\160\x5f\x6f\160\x74\x69\x6f\x6e"])))) {
            case "\155\151\156\151\157\x72\x61\x6e\147\145\x2d\141\x6a\x61\x78\x2d\x6f\x74\x70\55\x67\x65\x6e\x65\162\141\x74\x65":
                $this->mo_handle_wp_login_ajax_send_otp($aF);
                goto ivu;
            case "\x6d\151\156\151\x6f\162\x61\156\x67\x65\x2d\x61\152\141\x78\55\x6f\x74\160\55\166\x61\x6c\x69\144\x61\x74\x65":
                $this->mo_handle_wp_login_ajax_form_validate_action($aF);
                goto ivu;
            case "\x6d\157\137\141\152\x61\170\137\x66\x6f\162\x6d\x5f\x76\141\x6c\x69\x64\x61\x74\145":
                $this->mo_handle_wp_login_create_user_action($aF);
                goto ivu;
        }
        MAO:
        ivu:
    }
    public function miniorange_register_login_script()
    {
        wp_register_script("\x6d\157\x6c\157\147\151\156", MOV_URL . "\x69\x6e\x63\x6c\165\x64\x65\x73\x2f\x6a\x73\57\x6c\x6f\147\x69\x6e\146\157\x72\x6d\x2e\x6d\151\156\x2e\x6a\163", array("\152\x71\165\x65\x72\171"), MOV_VERSION, true);
        wp_localize_script("\155\x6f\x6c\157\x67\151\x6e", "\155\x6f\166\141\162\154\x6f\147\151\156", array("\x75\x73\145\162\x4c\141\142\x65\154" => $this->allow_login_through_phone && $this->get_verification_type() === VerificationType::PHONE ? $this->user_label : null, "\x73\153\151\x70\120\167\x64\x43\150\145\x63\153" => $this->skip_password_check, "\163\x6b\151\x70\120\167\144\106\x61\154\x6c\x62\x61\x63\153" => $this->skip_pass_fallback, "\154\x6f\147\151\156\x4f\124\120\102\x75\164\164\157\x6e\124\x65\170\164" => $this->login_with_otp_button_text, "\x6c\x6f\147\151\156\x50\x61\x73\163\x42\x75\x74\164\157\x6e\124\145\x78\164" => $this->login_with_pass_button_text, "\x6c\x6f\x67\151\156\120\x61\x73\163\x42\165\x74\164\157\x6e\103\123\x53" => $this->login_with_pass_button_css, "\x69\163\x41\x64\x6d\151\x6e\101\x63\164\x69\x6f\156" => "\x6d\x6f\55\141\x64\x6d\x69\x6e\x2d\x63\150\145\143\153", "\156\157\156\143\x65" => wp_create_nonce($this->nonce), "\142\171\120\141\x73\163\101\x64\155\x69\156" => $this->by_pass_admin, "\x73\x69\x74\x65\125\122\114" => wp_ajax_url()));
        wp_enqueue_script("\155\157\154\157\147\x69\x6e");
    }
    public function mo_get_and_return_user($mo, $z9)
    {
        $aF = MoUtility::mo_sanitize_array($_POST);
        if (!is_object($mo)) {
            goto yrj;
        }
        return $mo;
        yrj:
        $user = $this->getUser($mo, $aF, $z9);
        if (!is_wp_error($user)) {
            goto m22;
        }
        return $user;
        m22:
        UM()->login()->auth_id = $user->data->ID;
        UM()->form()->errors = null;
        return $user;
    }
    private function byPassLogin($user, $Xj)
    {
        $G9 = get_userdata($user->data->ID);
        $dU = $G9->roles;
        return in_array("\141\144\x6d\151\x6e\x69\163\164\x72\141\x74\157\162", $dU, true) && $this->by_pass_admin || $Xj || $this->delayOTPProcess($user->data->ID);
    }
    private function mo_handle_wp_login_create_user_action($aF)
    {
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $this->get_verification_type())) {
            goto Ulo;
        }
        return;
        Ulo:
        $vo = function ($aF) {
            $mo = MoPHPSessions::get_session_var("\154\x6f\147\x69\156\137\x75\163\x65\x72\x5f\155\157");
            if ($mo) {
                goto Z33;
            }
            $ed = array_filter($aF, function ($j1) {
                return strpos($j1, "\x75\x73\145\162\x6e\141\x6d\x65") === 0;
            }, ARRAY_FILTER_USE_KEY);
            $mo = !empty($ed) ? array_shift($ed) : $mo;
            Z33:
            return is_email($mo) ? get_user_by("\145\x6d\141\151\154", $mo) : get_user_by("\x6c\157\x67\151\x6e", $mo);
        };
        $user = $vo($aF);
        $ye = MoPHPSessions::get_session_var("\160\150\x6f\156\145\137\x6e\165\155\142\x65\x72\137\155\157");
        $ye = $ye ? $ye : '';
        update_user_meta($user->data->ID, $this->get_phone_key_details(), $ye);
        $this->login_wp_user($user->data->user_login);
    }
    private function login_wp_user($sy, $Q3 = null)
    {
        $user = is_email($sy) ? get_user_by("\x65\x6d\x61\151\x6c", $sy) : get_user_by("\154\157\x67\151\156", $sy);
        $user = $user ? $user : ($this->allowLoginThroughPhone() && $this->check_phone_length($sy) ? $this->getUserFromPhoneNumber($sy) : '');
        if (!$user) {
            goto iZU;
        }
        wp_set_auth_cookie($user->data->ID, true);
        if (!($this->delay_otp && $this->delay_otp_interval > 0)) {
            goto M83;
        }
        update_user_meta($user->data->ID, $this->time_stamp_meta_key, time());
        M83:
        $this->unset_otp_session_variables();
        do_action("\x77\160\137\154\x6f\147\x69\156", $user->user_login, $user);
        iZU:
        if ("\x72\x65\144\x69\x72\145\x63\164\137\x74\x6f\137\x74\x68\x65\x5f\160\x61\x67\x65" === $this->redirect_after_login) {
            goto j1q;
        }
        $Uo = MoUtility::is_blank($Q3) ? site_url() : $Q3;
        wp_safe_redirect($Uo);
        exit;
        goto s8A;
        j1q:
        wp_safe_redirect(get_permalink(get_posts(array("\164\151\164\154\x65" => $this->redirect_to_page, "\160\x6f\x73\164\137\x74\x79\x70\145" => "\160\x61\x67\x65"))[0]->ID));
        exit;
        s8A:
    }
    public function mo_handle_mo_wp_login($user, $mo, $z9)
    {
        $aF = MoUtility::mo_sanitize_array($_POST);
        $OU = MoUtility::mo_sanitize_array($_REQUEST);
        if (!(isset($aF["\x6d\x65\160\162\x5f\x70\162\157\x63\145\x73\x73\137\163\151\x67\x6e\165\x70\137\146\x6f\162\x6d"]) && $aF["\155\x65\160\x72\x5f\x70\x72\x6f\x63\x65\163\163\137\x73\x69\147\156\x75\160\x5f\146\x6f\x72\155"])) {
            goto aoc;
        }
        return;
        aoc:
        if (MoUtility::is_blank($mo)) {
            goto oJ2;
        }
        $user = $this->getUser($mo, $aF, $z9);
        if (!is_wp_error($user)) {
            goto wPA;
        }
        return $user;
        wPA:
        if (!class_exists("\125\115")) {
            goto q1q;
        }
        $aG = $user->ID;
        um_fetch_user($aG);
        $fX = um_user("\141\143\x63\157\165\156\x74\137\163\164\x61\164\165\x73");
        switch ($fX) {
            case "\151\x6e\141\143\164\151\166\145":
            case "\x61\x77\141\151\164\x69\156\x67\137\141\x64\155\151\x6e\137\162\145\x76\151\145\167":
            case "\x61\167\141\x69\164\151\156\x67\x5f\145\155\x61\x69\154\137\x63\x6f\156\146\151\162\155\141\x74\151\x6f\156":
            case "\x72\x65\152\145\x63\164\145\x64":
                um_reset_user();
                wp_safe_redirect(add_query_arg("\x65\x72\162", esc_attr($fX), UM()->permalinks()->get_current_url()));
                exit;
        }
        j8l:
        YWD:
        q1q:
        $Xj = $this->skip_otp_process($z9, $aF, $user);
        if (!$this->byPassLogin($user, $Xj)) {
            goto pqc;
        }
        return $user;
        pqc:
        apply_filters("\x6d\x6f\x5f\155\141\163\x74\145\162\x5f\157\x74\x70\x5f\163\145\156\144\137\165\163\x65\162", $user);
        MoPHPSessions::add_session_var("\154\x6f\x67\151\156\137\x75\x73\145\162\137\x6d\157", $mo);
        $this->startOTPVerificationProcess($user, $mo, $z9, $OU);
        oJ2:
        return $user;
    }
    private function startOTPVerificationProcess($user, $mo, $z9, $OU)
    {
        $CY = $this->get_verification_type();
        if (!(SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $CY) || SessionUtils::is_status_match($this->form_session_var2, self::VALIDATED, $CY))) {
            goto cHW;
        }
        return;
        cHW:
        if (VerificationType::PHONE === $CY) {
            goto MaH;
        }
        if (VerificationType::EMAIL === $CY) {
            goto aUO;
        }
        goto c21;
        MaH:
        $VG = get_user_meta($user->data->ID, $this->get_phone_key_details(), true);
        $VG = $this->check_phone_length($VG);
        $this->askPhoneAndStartVerification($user, $this->get_phone_key_details(), $mo, $VG);
        $this->fetchPhoneAndStartVerification($mo, $z9, $VG, $OU);
        goto c21;
        aUO:
        $XZ = $user->data->user_email;
        $this->startEmailVerification($mo, $XZ, $z9, $OU);
        c21:
    }
    private function getUser($mo, $aF, $z9 = null)
    {
        $user = is_email($mo) ? get_user_by("\x65\155\x61\x69\154", $mo) : get_user_by("\x6c\x6f\x67\151\156", $mo);
        if (!(!$user && $this->allow_login_through_phone && $this->check_phone_length($mo))) {
            goto U06;
        }
        $user = $this->getUserFromPhoneNumber($mo);
        U06:
        if (!($user && !$this->isLoginWithOTP($aF, $user->roles))) {
            goto xAO;
        }
        $user = wp_authenticate_username_password(null, $user->data->user_login, $z9);
        xAO:
        return $user ? $user : new WP_Error("\x49\116\x56\101\x4c\x49\104\137\x55\x53\105\x52\116\x41\115\105", mo_("\40\x3c\x62\76\x45\122\x52\117\x52\x3a\74\57\x62\x3e\x20\x49\156\166\141\154\x69\x64\x20\x55\x73\x65\162\x4e\x61\155\x65\x2e\40"));
    }
    private function getUserFromPhoneNumber($ye)
    {
        $b3 = $this->get_user_from_db($ye);
        if (!MoUtility::is_blank($b3)) {
            goto U0N;
        }
        if (!MoUtility::is_country_code_appended($ye)) {
            goto RRl;
        }
        $oC = MoUtility::get_country_code($ye);
        $qB = substr($ye, strlen($oC));
        $b3 = $this->get_user_from_db($qB);
        goto zwk;
        RRl:
        $ye = MoUtility::process_phone_number($ye);
        $b3 = $this->get_user_from_db($ye);
        zwk:
        U0N:
        return !MoUtility::is_blank($b3) ? get_userdata($b3->user_id) : false;
    }
    private function get_user_from_db($ye)
    {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare("\x53\105\114\105\x43\x54\40\140\x75\163\x65\162\137\151\x64\x60\x20\106\x52\117\x4d\x20\x60{$wpdb->prefix}\x75\x73\145\x72\155\x65\164\x61\140" . "\x57\x48\x45\122\105\40\140\x6d\x65\164\141\137\153\x65\171\x60\x20\x3d\40\x25\163\x20\101\116\x44\40\x60\x6d\145\164\141\x5f\166\141\x6c\165\x65\x60\x20\x3d\40\x25\x73", array($this->get_phone_key_details(), $ye)));
    }
    private function askPhoneAndStartVerification($user, $j1, $mo, $VG)
    {
        if (MoUtility::is_blank($VG)) {
            goto f3e;
        }
        return;
        f3e:
        if (!$this->savePhoneNumbers()) {
            goto Xpy;
        }
        MoUtility::initialize_transaction($this->form_session_var);
        $this->send_challenge(null, $user->data->user_login, null, null, "\x65\x78\x74\145\x72\156\x61\x6c", null, array("\x64\x61\164\x61" => array("\x75\163\145\162\137\154\x6f\147\151\x6e" => $mo), "\155\145\x73\x73\141\147\145" => MoMessages::showMessage(MoMessages::REGISTER_PHONE_LOGIN), "\x66\x6f\162\155" => $j1, "\143\x75\x72\154" => MoUtility::current_page_url()), null, $this->form_session_var);
        goto BX5;
        Xpy:
        miniorange_site_otp_validation_form(null, null, null, MoMessages::showMessage(MoMessages::PHONE_NOT_FOUND), null, null);
        BX5:
    }
    private function fetchPhoneAndStartVerification($mo, $z9, $VG, $OU)
    {
        MoUtility::initialize_transaction($this->form_session_var2);
        $eN = isset($OU["\x72\145\x64\151\162\x65\x63\x74\x5f\x74\x6f"]) ? sanitize_text_field($OU["\162\x65\x64\151\x72\145\x63\164\x5f\164\157"]) : MoUtility::current_page_url();
        $this->send_challenge($mo, null, null, $VG, VerificationType::PHONE, $z9, $eN, false, $this->form_session_var);
    }
    private function startEmailVerification($mo, $XZ, $z9, $OU)
    {
        MoUtility::initialize_transaction($this->form_session_var2);
        $eN = isset($OU["\162\145\144\151\x72\x65\143\164\137\164\x6f"]) ? sanitize_text_field($OU["\x72\x65\144\x69\162\x65\143\x74\x5f\x74\157"]) : MoUtility::current_page_url();
        $this->send_challenge($mo, $XZ, null, null, VerificationType::EMAIL, $z9, $eN, false, $this->form_session_var);
    }
    private function mo_handle_wp_login_ajax_send_otp($aF)
    {
        $uv = $aF["\x75\163\145\x72\137\x70\x68\x6f\x6e\145"];
        if ($this->restrict_duplicates() && !MoUtility::is_blank($this->getUserFromPhoneNumber($uv))) {
            goto AhO;
        }
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Vso;
        }
        goto YDZ;
        AhO:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_EXISTS), MoConstants::ERROR_JSON_TYPE));
        goto YDZ;
        Vso:
        $this->send_challenge("\141\x6a\141\x78\x5f\160\x68\157\x6e\x65", '', null, $uv, VerificationType::PHONE, null, $aF, null, $this->form_session_var);
        YDZ:
    }
    private function mo_handle_wp_login_ajax_form_validate_action($aF)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto Q1p;
        }
        return;
        Q1p:
        $ye = MoPHPSessions::get_session_var("\160\150\157\156\x65\137\156\x75\155\x62\x65\162\137\x6d\157");
        if (strcmp($ye, $this->check_phone_length($aF["\165\x73\x65\x72\137\x70\150\x6f\x6e\145"]))) {
            goto wE3;
        }
        $this->validate_challenge($this->get_verification_type());
        goto j8U;
        wE3:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        j8U:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto KKt;
        }
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
        wp_send_json(MoUtility::create_json(MoUtility::get_invalid_otp_method(), MoConstants::ERROR_JSON_TYPE));
        KKt:
        if (!SessionUtils::is_otp_initialized($this->form_session_var2)) {
            goto PSA;
        }
        miniorange_site_otp_validation_form($rC, $G6, $VG, MoUtility::get_invalid_otp_method(), "\x70\x68\157\156\x65", false);
        PSA:
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        if (!(!isset($_POST["\155\157\x70\157\x70\x75\160\x5f\x77\x70\x6e\157\156\x63\145"]) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST["\155\157\x70\x6f\x70\165\x70\137\167\x70\156\x6f\x6e\x63\x65"])), "\155\157\x5f\160\x6f\x70\165\x70\x5f\x6f\x70\164\x69\x6f\x6e\163"))) {
            goto c0R;
        }
        return;
        c0R:
        $aF = MoUtility::mo_sanitize_array($_POST);
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto ndh;
        }
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
        wp_send_json(MoUtility::create_json('', MoConstants::SUCCESS_JSON_TYPE));
        ndh:
        if (!SessionUtils::is_otp_initialized($this->form_session_var2)) {
            goto hh1;
        }
        $mo = MoUtility::is_blank($rC) ? MoUtility::sanitize_check("\154\157\147", $aF) : $rC;
        $mo = MoUtility::is_blank($mo) ? MoUtility::sanitize_check("\165\x73\145\162\156\141\x6d\145", $aF) : $mo;
        $this->login_wp_user($mo, $Q3);
        hh1:
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var, $this->form_session_var2));
    }
    public function get_phone_number_selector($hG)
    {
        if (!$this->is_form_enabled()) {
            goto hYJ;
        }
        array_push($hG, $this->phone_form_id);
        hYJ:
        return $hG;
    }
    private function isLoginWithOTP($aF, $IX = array())
    {
        if (!(in_array("\141\x64\155\151\156\x69\x73\164\x72\141\x74\x6f\162", $IX, true) && $this->by_pass_admin)) {
            goto G_k;
        }
        return false;
        G_k:
        return MoUtility::sanitize_check("\167\x70\x2d\x73\x75\142\x6d\x69\164", $aF) === $this->login_with_otp_button_text || MoUtility::sanitize_check("\x6c\x6f\x67\151\x6e", $aF) === $this->login_with_otp_button_text || MoUtility::sanitize_check("\x6c\157\x67\x69\156\x74\x79\x70\145", $aF) === $this->login_with_otp_button_text;
    }
    private function skip_otp_process($z9, $aF, $user)
    {
        $G9 = get_userdata($user->data->ID);
        return $this->skip_password_check && $this->skip_pass_fallback && isset($z9) && !$this->isLoginWithOTP($aF, $G9->roles);
    }
    private function check_phone_length($ye)
    {
        if (!$ye) {
            goto e6D;
        }
        $Oa = MoUtility::process_phone_number($ye);
        $B6 = strlen($Oa);
        return $B6 >= 6 && $B6 <= 16 ? $Oa : '';
        e6D:
        return;
    }
    private function delayOTPProcess($aG)
    {
        if (!($this->delay_otp && $this->delay_otp_interval < 0)) {
            goto i7o;
        }
        return true;
        i7o:
        $oc = get_user_meta($aG, $this->time_stamp_meta_key, true);
        if (!MoUtility::is_blank($oc)) {
            goto imS;
        }
        return false;
        imS:
        $Fv = time() - $oc;
        return $this->delay_otp && $Fv < $this->delay_otp_interval * 60;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto kcb;
        }
        return;
        kcb:
        if (!(!current_user_can("\155\141\156\x61\147\145\x5f\157\160\164\151\157\x6e\163") || !check_admin_referer($this->admin_nonce))) {
            goto BGt;
        }
        return;
        BGt:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->is_form_enabled = $this->sanitize_form_post("\167\160\137\154\157\147\151\x6e\137\145\x6e\x61\x62\x6c\145");
        $this->save_phone_numbers = $this->sanitize_form_post("\167\160\x5f\x6c\x6f\x67\x69\x6e\137\x72\145\147\x69\163\164\x65\162\x5f\160\x68\x6f\156\x65");
        $this->by_pass_admin = $this->sanitize_form_post("\x77\160\x5f\154\157\x67\151\x6e\137\142\x79\x70\141\163\x73\x5f\141\144\x6d\x69\x6e");
        $this->phone_key = $this->sanitize_form_post("\167\x70\137\154\x6f\147\x69\156\x5f\160\150\x6f\156\145\137\146\151\145\154\x64\x5f\153\145\171");
        $this->allow_login_through_phone = $this->sanitize_form_post("\167\x70\137\154\x6f\147\151\x6e\137\141\154\x6c\x6f\167\x5f\160\150\157\x6e\145\x5f\x6c\x6f\147\x69\x6e");
        $this->restrict_duplicates = $this->sanitize_form_post("\x77\x70\x5f\154\157\147\151\x6e\137\x72\x65\163\x74\x72\151\143\x74\137\x64\x75\160\x6c\x69\143\x61\x74\145\163");
        $this->otp_type = $this->sanitize_form_post("\x77\x70\137\154\157\147\x69\x6e\137\x65\156\x61\x62\x6c\x65\x5f\164\171\x70\145");
        $this->skip_password_check = $this->sanitize_form_post("\x77\160\137\154\157\x67\151\156\137\163\x6b\x69\x70\137\x70\x61\x73\x73\167\x6f\162\144");
        $this->user_label = $this->sanitize_form_post("\x77\160\137\x75\x73\145\x72\156\141\x6d\145\x5f\x6c\141\x62\x65\x6c\137\x74\x65\170\x74");
        $this->skip_pass_fallback = $this->sanitize_form_post("\167\160\137\x6c\x6f\147\151\156\137\163\x6b\151\x70\137\x70\x61\x73\x73\x77\x6f\x72\144\x5f\146\x61\154\x6c\142\x61\143\153");
        $this->delay_otp = $this->sanitize_form_post("\x77\x70\137\154\x6f\147\151\156\x5f\144\x65\x6c\x61\171\x5f\157\x74\x70");
        $this->delay_otp_interval = $this->sanitize_form_post("\x77\x70\137\x6c\x6f\147\x69\156\137\144\145\x6c\x61\171\x5f\157\164\160\137\x69\156\x74\x65\162\x76\x61\154");
        $this->redirect_after_login = $this->sanitize_form_post("\167\160\137\x6c\x6f\x67\x69\x6e\137\x72\145\144\151\162\x65\x63\164\x69\157\x6e\x5f\x65\x6e\x61\x62\x6c\145");
        $this->login_with_otp_button_text = $this->sanitize_form_post("\167\x70\x5f\x6c\157\147\x69\156\x5f\167\151\164\x68\137\157\x74\160\137\x62\x75\164\164\x6f\x6e\137\x74\145\x78\x74");
        $this->login_with_pass_button_text = $this->sanitize_form_post("\167\x70\137\x6c\x6f\x67\151\156\x5f\x77\x69\164\x68\x5f\160\x61\163\x73\137\142\165\164\x74\x6f\156\x5f\164\145\x78\164");
        $this->login_with_pass_button_css = $this->sanitize_form_post("\167\160\137\x6c\x6f\x67\151\x6e\x5f\167\151\x74\150\x5f\x70\141\x73\x73\x5f\142\x75\164\x74\x6f\156\x5f\x63\163\163");
        $this->redirect_to_page = isset($od["\x6d\x6f\137\x6c\157\x67\x69\x6e\x5f\160\x61\147\x65\137\151\144"]) ? get_the_title($od["\x6d\x6f\x5f\x6c\x6f\147\151\156\137\x70\141\147\145\137\x69\144"]) : "\115\171\x20\101\143\x63\157\165\x6e\x74";
        update_mo_option("\x77\160\x5f\154\x6f\x67\151\x6e\137\145\x6e\x61\142\x6c\145\x5f\x74\x79\x70\x65", $this->otp_type);
        update_mo_option("\x77\x70\x5f\x6c\157\x67\151\156\x5f\145\x6e\141\x62\154\145", $this->is_form_enabled);
        update_mo_option("\x77\160\x5f\154\157\147\x69\156\x5f\162\x65\147\151\x73\164\x65\x72\137\x70\150\157\x6e\145", $this->save_phone_numbers);
        update_mo_option("\x77\x70\137\154\157\x67\x69\156\x5f\142\x79\x70\141\163\x73\137\141\144\155\151\156", $this->by_pass_admin);
        update_mo_option("\167\160\x5f\x6c\157\x67\151\156\x5f\153\145\171", $this->phone_key);
        update_mo_option("\167\x70\x5f\x6c\157\x67\x69\x6e\137\141\154\154\157\x77\137\160\x68\157\156\x65\x5f\154\x6f\147\151\156", $this->allow_login_through_phone);
        update_mo_option("\x77\160\137\154\157\147\151\x6e\x5f\x72\x65\163\x74\162\x69\143\x74\137\x64\x75\x70\x6c\x69\143\x61\x74\x65\163", $this->restrict_duplicates);
        update_mo_option("\x77\160\137\x6c\x6f\x67\x69\156\x5f\163\153\x69\x70\137\160\141\163\163\x77\x6f\x72\x64", $this->skip_password_check && $this->is_form_enabled);
        update_mo_option("\x77\160\x5f\x6c\157\x67\x69\x6e\137\x73\153\x69\x70\x5f\160\141\x73\x73\167\x6f\162\144\x5f\x66\x61\x6c\x6c\142\141\x63\x6b", $this->skip_pass_fallback);
        update_mo_option("\167\x70\137\165\x73\145\162\x6e\x61\x6d\145\x5f\154\x61\142\x65\x6c\137\x74\x65\170\164", $this->user_label);
        update_mo_option("\167\160\x5f\154\x6f\147\x69\156\137\144\x65\154\x61\x79\137\x6f\x74\160", $this->delay_otp && $this->is_form_enabled);
        update_mo_option("\167\x70\x5f\154\157\x67\151\x6e\x5f\x64\145\154\x61\171\137\157\164\x70\x5f\151\x6e\164\145\x72\166\141\154", $this->delay_otp_interval);
        update_mo_option("\x77\x70\137\x6c\x6f\147\x69\x6e\137\162\x65\x64\x69\x72\x65\143\164\151\157\x6e\137\145\156\141\x62\154\x65", $this->redirect_after_login);
        update_mo_option("\154\157\147\151\x6e\x5f\x63\x75\x73\x74\x6f\x6d\137\x72\145\x64\x69\162\x65\x63\164", $this->redirect_to_page);
        update_mo_option("\167\160\137\154\x6f\x67\151\x6e\137\x77\x69\164\150\x5f\160\141\163\x73\x5f\x62\x75\x74\164\157\x6e\x5f\x74\x65\170\164", $this->login_with_pass_button_text);
        update_mo_option("\x77\160\x5f\154\x6f\x67\151\156\x5f\x77\x69\x74\x68\x5f\160\141\x73\x73\137\142\x75\x74\164\x6f\156\x5f\x63\163\163", $this->login_with_pass_button_css);
        update_mo_option("\167\x70\137\x6c\x6f\147\151\156\x5f\167\151\x74\x68\137\157\x74\160\137\142\x75\x74\164\x6f\x6e\137\164\x65\x78\164", $this->login_with_otp_button_text);
    }
    public function savePhoneNumbers()
    {
        return $this->save_phone_numbers;
    }
    public function byPassCheckForAdmins()
    {
        return $this->by_pass_admin;
    }
    public function allowLoginThroughPhone()
    {
        return $this->allow_login_through_phone;
    }
    public function getSkipPasswordCheck()
    {
        return $this->skip_password_check;
    }
    public function getUserLabel()
    {
        return mo_($this->user_label);
    }
    public function getSkipPasswordCheckFallback()
    {
        return $this->skip_pass_fallback;
    }
    public function isDelayOtp()
    {
        return $this->delay_otp;
    }
    public function getDelayOtpInterval()
    {
        return $this->delay_otp_interval;
    }
    public function select_redirection_after_login()
    {
        return $this->redirect_after_login;
    }
    public function redirectToPage()
    {
        return $this->redirect_to_page;
    }
    public function get_login_with_pass_button_text()
    {
        return $this->login_with_pass_button_text;
    }
    public function get_login_with_pass_button_css()
    {
        return $this->login_with_pass_button_css;
    }
    public function get_login_with_otp_button_text()
    {
        return $this->login_with_otp_button_text;
    }
    public function get_email_phone_data()
    {
        $od = MoUtility::mo_sanitize_array($_POST);
        $ye = isset($od["\160\x68\157\156\145\137\x6e\165\155\x62\145\162\x5f\155\157"]) ? $od["\x70\x68\x6f\x6e\145\137\x6e\165\x6d\x62\145\x72\x5f\155\157"] : '';
        return array("\x65\x6d\141\151\154" => '', "\160\x68\x6f\156\x65" => $ye);
    }
}
Ct1:
