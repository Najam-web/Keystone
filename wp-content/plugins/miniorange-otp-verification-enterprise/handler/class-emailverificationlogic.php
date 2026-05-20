<?php


namespace OTP\Handler;

if (defined("\101\102\123\120\x41\124\110")) {
    goto n5;
}
exit;
n5:
use OTP\Helper\FormSessionVars;
use OTP\Helper\GatewayFunctions;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\VerificationLogic;
use OTP\Traits\Instance;
use OTP\LicenseLibrary\Mo_License_Service;
use OTP\Helper\MoPHPSessions;
if (class_exists("\x45\x6d\x61\x69\x6c\x56\x65\x72\151\146\x69\x63\141\x74\x69\157\x6e\x4c\157\x67\151\143")) {
    goto Si;
}
final class EmailVerificationLogic extends VerificationLogic
{
    use Instance;
    public function handle_logic($rC, $G6, $VG, $CY, $pC)
    {
        $this->checkIfUserRegistered($CY, $pC);
        $dc = MoUtility::mllc();
        $zM = MoMessages::showMessage(MoMessages::ERROR_OTP_EMAIL);
        if (!$dc["\123\x54\101\x54\x55\x53"]) {
            goto dy;
        }
        if ($this->is_ajax_form()) {
            goto Gz;
        }
        miniorange_site_otp_validation_form(null, null, null, $zM, $CY, $pC);
        goto xF;
        Gz:
        wp_send_json(MoUtility::create_json($zM, MoConstants::ERROR_JSON_TYPE));
        xF:
        dy:
        if (is_email($G6)) {
            goto Q_;
        }
        $this->handle_not_matched($G6, $CY, $pC);
        goto J9;
        Q_:
        $this->handle_matched($rC, $G6, $VG, $CY, $pC);
        J9:
    }
    private function checkIfUserRegistered($CY, $pC)
    {
        if (MoUtility::micr()) {
            goto zi;
        }
        $DN = MoMessages::showMessage(MoMessages::NEED_TO_REGISTER);
        if ($this->is_ajax_form()) {
            goto Gp;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto uY;
        Gp:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        uY:
        zi:
    }
    public function handle_matched($rC, $G6, $VG, $CY, $pC)
    {
        $DN = str_replace("\43\43\145\x6d\141\x69\x6c\x23\43", $G6, $this->get_is_blocked_message());
        if ($this->is_blocked($G6, $VG)) {
            goto XY;
        }
        if ($this->is_ajax_form()) {
            goto Z8;
        }
        $bx = MoPHPSessions::get_session_var("\146\157\162\x6d\x5f\x73\145\x73\163\x69\157\156\x5f\x76\x61\162");
        SessionUtils::add_email_verified($bx, $G6);
        Z8:
        $this->start_otp_verification($rC, $G6, $VG, $CY, $pC);
        goto VH;
        XY:
        if ($this->is_ajax_form()) {
            goto m4;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto Zn;
        m4:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        Zn:
        VH:
    }
    public function handle_not_matched($G6, $CY, $pC)
    {
        $DN = str_replace("\43\x23\145\x6d\141\x69\154\43\x23", $G6, $this->get_otp_invalid_format_message());
        if ($this->is_ajax_form()) {
            goto gW;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto KU;
        gW:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        KU:
    }
    public function start_otp_verification($rC, $G6, $VG, $CY, $pC)
    {
        do_action("\x6d\157\137\147\x65\156\x65\x72\x61\164\x65\x5f\157\162\137\162\145\x73\x65\156\x64\x5f\x6f\164\160", $rC, $G6, $VG, $CY, $pC);
        $p2 = GatewayFunctions::instance();
        $in = $p2->mo_send_otp_token("\x45\115\x41\111\114", $G6, '');
        switch ($in["\x73\x74\x61\164\165\x73"]) {
            case "\x53\x55\x43\103\x45\x53\123":
                $this->handle_otp_sent($rC, $G6, $VG, $CY, $pC, $in);
                goto JM;
            default:
                $this->handle_otp_sent_failed($rC, $G6, $VG, $CY, $pC, $in);
                goto JM;
        }
        E_:
        JM:
    }
    public function handle_otp_sent($rC, $G6, $VG, $CY, $pC, $in)
    {
        SessionUtils::set_email_transaction_id($in["\164\x78\x49\x64"]);
        $sa = MoUtility::mo_mask_email($G6);
        $DN = str_replace("\43\43\x65\155\141\151\154\43\43", $sa, $this->get_otp_sent_message());
        apply_filters("\155\x6f\x5f\163\x74\141\x72\x74\137\x72\x65\x70\x6f\162\164\x69\156\147", $in["\164\170\111\x64"], $G6, $G6, $CY, $DN, "\117\x54\x50\137\x53\105\x4e\124");
        if ($this->is_ajax_form()) {
            goto q_;
        }
        miniorange_site_otp_validation_form($rC, $G6, $VG, $DN, $CY, $pC);
        goto Nf;
        q_:
        wp_send_json(MoUtility::create_json($DN, MoConstants::SUCCESS_JSON_TYPE));
        Nf:
    }
    public function handle_otp_sent_failed($rC, $G6, $VG, $CY, $pC, $in)
    {
        $DN = str_replace("\43\x23\x65\x6d\x61\x69\154\43\x23", $G6, $this->get_otp_sent_failed_message());
        if ($this->is_ajax_form()) {
            goto Hx;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto VL;
        Hx:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        VL:
    }
    public function get_otp_sent_message()
    {
        $f1 = get_mo_option("\163\165\x63\143\145\x73\163\x5f\145\155\141\151\x6c\137\x6d\x65\163\163\x61\x67\145", "\x6d\157\137\157\x74\160\x5f");
        return $f1 ? mo_($f1) : MoMessages::showMessage(MoMessages::OTP_SENT_EMAIL);
    }
    public function get_otp_sent_failed_message()
    {
        $rj = get_mo_option("\x65\162\162\x6f\162\x5f\x65\x6d\141\151\x6c\137\155\145\163\163\141\147\145", "\x6d\x6f\x5f\x6f\164\160\137");
        return $rj ? mo_($rj) : MoMessages::showMessage(MoMessages::ERROR_OTP_EMAIL);
    }
    public function is_blocked($G6, $VG)
    {
        $fM = explode("\x3b", get_mo_option("\x62\x6c\x6f\x63\153\x65\x64\x5f\x64\157\x6d\141\151\156\163"));
        $fM = apply_filters("\155\157\137\142\154\x6f\143\153\145\x64\137\145\155\x61\151\x6c\137\x64\x6f\155\x61\x69\x6e\163", $fM);
        return in_array(MoUtility::get_domain($G6), $fM, true);
    }
    public function get_is_blocked_message()
    {
        $Nv = get_mo_option("\x62\154\157\x63\153\x65\x64\137\x65\155\x61\x69\154\137\155\145\x73\x73\141\147\x65", "\x6d\157\137\157\x74\160\137");
        return $Nv ? mo_($Nv) : MoMessages::showMessage(MoMessages::ERROR_EMAIL_BLOCKED);
    }
    public function get_otp_invalid_format_message()
    {
        $DN = get_mo_option("\x69\156\x76\141\154\x69\144\137\x65\155\141\151\x6c\137\x6d\145\163\x73\x61\147\145", "\155\157\x5f\x6f\164\x70\x5f");
        return $DN ? mo_($DN) : MoMessages::showMessage(MoMessages::ERROR_EMAIL_FORMAT);
    }
}
Si:
