<?php


namespace OTP\Handler;

if (defined("\x41\102\x53\x50\x41\x54\110")) {
    goto HY;
}
exit;
HY:
use OTP\Helper\FormSessionVars;
use OTP\Helper\GatewayFunctions;
use OTP\Helper\MoMessages;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseActionHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use OTP\Helper\MoConstants;
use ROC\Handler\ResendControlHandler;
if (class_exists("\x46\x6f\162\155\101\143\x74\x69\157\156\110\141\x6e\144\154\x65\x72")) {
    goto XL;
}
class FormActionHandler extends BaseActionHandler
{
    use Instance;
    protected function __construct()
    {
        parent::__construct();
        add_action("\x69\x6e\x69\x74", array($this, "\x68\x61\x6e\x64\x6c\145\137\x66\157\x72\x6d\101\x63\164\x69\x6f\156\x73"), 1);
        add_action("\155\157\137\166\141\154\x69\x64\x61\x74\x65\137\x6f\x74\x70", array($this, "\x76\x61\x6c\151\x64\141\164\x65\x4f\x54\x50"), 1, 3);
        add_action("\155\x6f\137\147\x65\x6e\x65\x72\141\x74\145\x5f\157\164\x70", array($this, "\x63\x68\x61\154\154\x65\156\x67\x65"), 2, 9);
        add_filter("\x6d\157\137\146\x69\x6c\164\145\x72\x5f\x70\150\x6f\x6e\x65\137\142\145\x66\157\162\145\137\x61\160\x69\137\x63\x61\x6c\x6c", array($this, "\146\151\154\x74\x65\x72\120\150\157\156\145"), 1, 1);
    }
    public function challenge($rC, $G6, $errors, $VG = null, $CY = "\x65\155\141\151\154", $z9 = '', $Q3 = null, $pC = false, $bx = null)
    {
        $VG = MoUtility::process_phone_number($VG);
        $ja = MoUtility::encrypt_password($z9);
        MoPHPSessions::add_session_var("\143\165\x72\162\x65\156\164\x5f\x75\x72\x6c", MoUtility::current_page_url());
        MoPHPSessions::add_session_var("\x75\x73\x65\x72\x5f\145\155\x61\x69\x6c", $G6);
        MoPHPSessions::add_session_var("\x75\x73\145\x72\x5f\154\157\x67\x69\x6e", $rC);
        MoPHPSessions::add_session_var("\165\x73\145\162\x5f\160\x61\x73\163\x77\x6f\162\144", $ja);
        MoPHPSessions::add_session_var("\x70\x68\x6f\x6e\x65\x5f\x6e\165\155\x62\145\x72\x5f\155\157", $VG);
        MoPHPSessions::add_session_var("\145\x78\x74\162\141\137\x64\141\x74\141", $Q3);
        if (is_null($bx)) {
            goto Jb;
        }
        MoPHPSessions::add_session_var("\x66\157\162\x6d\137\163\x65\163\163\x69\157\156\x5f\166\141\162", $bx);
        Jb:
        $this->handleOTPAction($rC, $G6, $VG, $CY, $pC, $Q3);
    }
    private function handleResendOTP($CY, $pC)
    {
        $G6 = MoPHPSessions::get_session_var("\x75\x73\145\162\137\145\x6d\x61\x69\154");
        $rC = MoPHPSessions::get_session_var("\x75\163\x65\x72\137\154\157\147\151\x6e");
        $VG = MoPHPSessions::get_session_var("\x70\150\x6f\156\x65\137\156\x75\x6d\142\145\162\137\155\x6f");
        $Q3 = MoPHPSessions::get_session_var("\x65\x78\x74\x72\141\137\x64\141\164\x61");
        $bx = MoPHPSessions::get_session_var("\x66\157\162\x6d\137\x73\x65\163\x73\151\x6f\156\x5f\166\141\162");
        do_action("\x6d\x6f\137\x67\145\156\145\x72\x61\x74\x65\137\157\164\160", $rC, $G6, null, $VG, $CY, null, $Q3, $pC, $bx);
        $this->handleOTPAction($rC, $G6, $VG, $CY, $pC, $Q3);
    }
    private function handleOTPAction($rC, $G6, $VG, $CY, $pC, $Q3)
    {
        if (!(MoPHPSessions::get_session_var("\x6d\x6f\137\142\154\157\143\153\145\144\x5f\164\151\x6d\x65") && time() - MoPHPSessions::get_session_var("\x6d\x6f\x5f\x62\154\x6f\x63\x6b\x65\x64\137\164\151\155\x65") < get_mo_option("\157\164\x70\x5f\x74\151\155\145\162", "\155\157\137\x72\143\137\x73\x6d\x73\x5f") * 60)) {
            goto yw;
        }
        apply_filters("\155\x6f\137\x61\x64\144\x5f\x73\x63\x72\151\x70\164", '');
        yw:
        if (!get_mo_option("\x6f\x74\160\137\x74\151\155\x65\162\x5f\145\x6e\141\x62\154\x65", "\155\x6f\137\162\143\137\163\155\x73\137")) {
            goto TA;
        }
        $this->check_if_user_is_blocked($rC, $CY);
        TA:
        global $Oi, $j8;
        switch ($CY) {
            case VerificationType::PHONE:
                $Oi->handle_logic($rC, $G6, $VG, $CY, $pC);
                goto F9;
            case VerificationType::EMAIL:
                $j8->handle_logic($rC, $G6, $VG, $CY, $pC);
                goto F9;
            case VerificationType::BOTH:
                miniorange_verification_user_choice($rC, $G6, $VG, MoMessages::showMessage(MoMessages::CHOOSE_METHOD), $CY);
                goto F9;
            case VerificationType::EXTERNAL:
                mo_external_phone_validation_form($Q3["\x63\x75\162\x6c"], $G6, $Q3["\155\145\x73\163\x61\x67\145"], $Q3["\146\x6f\162\x6d"], $Q3["\144\x61\164\x61"]);
                goto F9;
        }
        gt:
        F9:
    }
    private function handleGoBackAction()
    {
        $Ij = MoPHPSessions::get_session_var("\x63\x75\162\162\145\x6e\x74\137\x75\x72\154");
        do_action("\x75\x6e\163\145\x74\137\x73\145\163\163\x69\x6f\x6e\137\x76\141\x72\x69\141\142\x6c\145");
        header("\x6c\157\x63\141\164\x69\157\x6e\x3a" . $Ij);
    }
    private function check_if_user_is_blocked($rC, $CY)
    {
        $au = apply_filters("\x69\163\137\141\152\x61\170\x5f\146\157\162\155", false);
        $KY = (int) MoPHPSessions::get_session_var("\x4d\x4f\137\117\124\x50\x5f\x42\114\117\103\113\x45\x44\137\x54\x49\115\105");
        if (!(!$au && !$KY)) {
            goto zN;
        }
        MoPHPSessions::add_session_var("\115\117\137\117\x54\120\137\x42\114\117\103\113\105\x44\137\x54\111\x4d\x45", time() - 1);
        zN:
        $Si = (int) MoPHPSessions::get_session_var("\115\117\137\x4f\124\120\137\102\x4c\x4f\103\x4b\x45\104\137\124\x49\x4d\105");
        $q9 = get_mo_option("\157\x74\x70\137\x74\151\x6d\145\x72", "\x6d\x6f\137\x72\143\137\x73\155\x73\x5f") * 60;
        $dZ = !$au ? time() - 1 : time();
        $jP = max(0, $q9 - ($dZ - $Si));
        if (!($jP <= 0 || $dZ === $Si)) {
            goto qu;
        }
        MoPHPSessions::unset_session("\x4d\117\x5f\x4f\x54\x50\x5f\102\x4c\117\103\x4b\105\x44\x5f\x54\x49\x4d\x45");
        return;
        qu:
        $yO = gmdate("\x69\72\163", $jP);
        $DN = MoMessages::showMessage(MoMessages::USER_IS_BLOCKED, array("\162\145\155\x61\x69\x6e\151\x6e\x67\x5f\164\151\x6d\145" => $yO));
        if (($au || "\x61\152\x61\x78\137\x70\150\x6f\x6e\x65" === $rC) && "\145\170\164\145\x72\156\141\x6c" !== $CY) {
            goto I5;
        }
        ResendControlHandler::mo_get_timer_script("\160\x6f\160\55\165\x70", '');
        miniorange_site_otp_validation_form(null, null, null, MoMessages::showMessage(MoMessages::USER_IS_BLOCKED, array("\x72\145\155\141\151\156\151\156\147\x5f\164\x69\x6d\145" => $yO)), null, null);
        goto fY;
        I5:
        $DN .= ResendControlHandler::mo_get_resend_timer_script("\141\152\141\x78\x5f\x66\x6f\x72\x6d", '', $jP);
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        fY:
    }
    public function validateOTP($CY, $vF, $Zb)
    {
        $rC = MoPHPSessions::get_session_var("\x75\x73\x65\162\137\154\x6f\x67\x69\x6e");
        $G6 = MoPHPSessions::get_session_var("\x75\163\x65\162\137\x65\155\x61\151\154");
        $VG = MoPHPSessions::get_session_var("\160\150\x6f\156\x65\x5f\x6e\165\155\x62\x65\162\137\155\x6f");
        $z9 = MoPHPSessions::get_session_var("\x75\x73\x65\162\x5f\x70\141\x73\x73\167\x6f\x72\144");
        $Q3 = MoPHPSessions::get_session_var("\x65\x78\164\x72\141\137\x64\141\x74\x61");
        $bx = MoPHPSessions::get_session_var("\146\157\x72\155\137\163\145\163\x73\x69\157\x6e\x5f\x76\x61\162");
        $au = apply_filters("\x69\x73\x5f\141\152\141\x78\137\146\157\162\x6d", false);
        if ($au) {
            goto Pg;
        }
        $this->mo_check_integrity($rC, $G6, $z9, $VG, $CY, $bx);
        Pg:
        $Qw = Sessionutils::get_transaction_id($CY);
        $ZH = MoUtility::sanitize_check($vF, MoUtility::mo_sanitize_array($_REQUEST));
        $ZH = !$ZH ? $Zb : $ZH;
        if (is_null(esc_attr($Qw))) {
            goto qJ;
        }
        $p2 = GatewayFunctions::instance();
        $in = $p2->mo_validate_otp_token($Qw, $ZH, $CY);
        $jo = "\x53\x55\x43\x43\x45\x53\x53" === $in["\x73\x74\141\164\165\163"] ? "\x4f\x54\120\137\x56\x45\x52\x49\x46\111\x45\104" : "\126\x45\x52\x49\x46\x49\103\x41\124\111\x4f\116\x5f\106\x41\x49\114\105\x44";
        apply_filters("\155\157\x5f\x75\x70\144\x61\x74\145\137\x72\x65\160\157\x72\x74\x69\x6e\x67", $Qw, $jo);
        switch ($in["\163\164\x61\164\x75\163"]) {
            case "\x53\125\x43\103\105\123\x53":
                $this->onValidationSuccess($rC, $G6, $z9, $VG, $Q3, $CY);
                goto jA;
            default:
                $this->onValidationFailed($rC, $G6, $VG, $CY);
                goto jA;
        }
        Dp:
        jA:
        qJ:
    }
    private function mo_check_integrity($rC, $G6, $z9, $VG, $CY, $bx)
    {
        $c7 = apply_filters("\155\x6f\137\157\x74\160\x5f\166\145\162\151\146\151\x63\x61\x74\151\157\156\x5f\x6d\x69\163\155\141\164\143\150\137\146\x6f\x72\137\160\x6f\x70\x75\x70\137\x66\x6f\x72\155\x73", array());
        if (!(empty($c7) || !is_array($c7))) {
            goto pM;
        }
        return;
        pM:
        if (!(VerificationType::PHONE === $CY)) {
            goto GD;
        }
        $ye = $c7["\160\x68\x6f\156\145"];
        if (!(!isset($ye) || empty(trim($ye)))) {
            goto Ur;
        }
        return;
        Ur:
        if (!SessionUtils::is_phone_verified_match($bx, $ye)) {
            goto J8;
        }
        if (VerificationType::EMAIL === $CY) {
            goto X2;
        }
        goto j7;
        J8:
        miniorange_site_otp_validation_form(null, $G6, $VG, MoMessages::showMessage(MoMessages::PHONE_MISMATCH), $CY, false);
        goto j7;
        X2:
        $XZ = $c7["\x65\x6d\x61\151\154"];
        if (!(!isset($XZ) || empty(trim($XZ)))) {
            goto xr;
        }
        return;
        xr:
        if (SessionUtils::is_email_verified_match($bx, $XZ)) {
            goto vo;
        }
        miniorange_site_otp_validation_form(null, $G6, $VG, MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), $CY, false);
        vo:
        j7:
        GD:
    }
    private function onValidationSuccess($rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $eN = array_key_exists("\162\145\144\x69\162\145\x63\x74\x5f\164\x6f", $_POST) ? esc_url_raw(wp_unslash($_POST["\162\x65\x64\x69\x72\145\143\164\x5f\x74\157"])) : '';
        $z9 = MoUtility::decrypt_password($z9);
        do_action("\157\164\160\137\166\x65\162\151\x66\x69\x63\x61\x74\x69\157\156\137\x73\165\x63\143\145\163\x73\146\165\x6c", $eN, $rC, $G6, $z9, $VG, $Q3, $CY);
    }
    private function onValidationFailed($rC, $G6, $VG, $CY)
    {
        do_action("\x6f\164\x70\137\166\x65\x72\151\146\151\x63\141\x74\x69\157\x6e\137\x66\x61\x69\154\x65\x64", $rC, $G6, $VG, $CY);
    }
    private function handleOTPChoice($aF)
    {
        $rC = MoPHPSessions::get_session_var("\x75\163\x65\x72\137\x6c\x6f\x67\151\x6e");
        $G6 = MoPHPSessions::get_session_var("\165\x73\x65\162\137\145\155\x61\151\154");
        $uv = MoPHPSessions::get_session_var("\160\150\157\156\145\137\156\165\155\142\145\162\137\155\157");
        $OR = MoPHPSessions::get_session_var("\165\x73\x65\x72\x5f\160\141\163\163\167\157\x72\x64");
        $Q3 = MoPHPSessions::get_session_var("\x65\x78\164\162\x61\137\144\x61\164\141");
        $a3 = MoPHPSessions::get_session_var("\x66\157\162\x6d\137\x73\x65\163\163\151\157\156\x5f\x76\141\162");
        $x_ = strcasecmp($aF["\x6d\157\137\143\x75\x73\x74\x6f\x6d\145\x72\137\x76\x61\154\151\144\141\164\151\157\x6e\x5f\x6f\164\x70\137\143\150\157\151\x63\x65"], "\165\x73\x65\x72\137\x65\x6d\141\x69\154\137\166\x65\x72\151\146\151\x63\141\x74\151\x6f\x6e") === 0 ? VerificationType::EMAIL : VerificationType::PHONE;
        $this->challenge($rC, $G6, null, $uv, $x_, $OR, $Q3, true);
    }
    public function filterPhone($ye)
    {
        return str_replace("\53", '', $ye);
    }
    public function handle_formActions()
    {
        if (!(!isset($_POST["\155\157\160\157\160\x75\x70\x5f\167\160\x6e\157\156\143\145"]) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST["\155\x6f\160\x6f\160\165\x70\x5f\167\x70\x6e\x6f\156\x63\x65"])), "\155\157\x5f\x70\157\160\165\160\137\x6f\x70\x74\x69\x6f\x6e\x73"))) {
            goto Px;
        }
        return;
        Px:
        if (!array_key_exists("\x6f\160\x74\151\x6f\156", $_REQUEST)) {
            goto Ak;
        }
        $pC = MoUtility::sanitize_check("\146\162\x6f\155\x5f\x62\157\x74\x68", $_POST);
        $CY = MoUtility::sanitize_check("\157\x74\160\x5f\164\x79\160\x65", $_POST);
        $od = MoUtility::mo_sanitize_array($_POST);
        $PJ = MoUtility::mo_sanitize_array($_REQUEST);
        $XJ = trim(wp_unslash($PJ["\x6f\160\164\151\157\x6e"]));
        switch ($XJ) {
            case "\166\141\x6c\x69\144\141\x74\x69\x6f\156\137\x67\157\x42\x61\143\153":
                $this->handleGoBackAction();
                goto XP;
            case "\155\151\156\151\157\162\141\156\147\145\x2d\x76\141\154\x69\x64\x61\164\x65\x2d\157\164\160\55\146\157\x72\155":
                $this->validateOTP($CY, "\155\157\137\x6f\x74\160\x5f\164\157\x6b\145\156", null);
                goto XP;
            case "\x76\145\162\x69\x66\151\x63\141\x74\x69\157\x6e\x5f\x72\145\163\x65\156\x64\137\157\x74\160":
                $this->handleResendOTP($CY, $pC);
                goto XP;
            case "\155\x69\156\x69\157\x72\141\156\x67\145\x2d\166\x61\154\x69\144\x61\x74\145\55\157\164\x70\x2d\x63\150\x6f\151\x63\145\x2d\x66\x6f\162\155":
                $this->handleOTPChoice($od);
                goto XP;
            default:
                miniorange_site_otp_validation_form("\156\165\154\x6c", "\156\x75\154\154", "\156\x75\154\x6c", MoMessages::showMessage(MoMessages::INVALID_OP), $CY, $pC);
                goto XP;
        }
        ou:
        XP:
        Ak:
    }
}
XL:
