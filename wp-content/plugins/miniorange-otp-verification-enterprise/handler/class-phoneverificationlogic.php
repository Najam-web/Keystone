<?php


namespace OTP\Handler;

if (defined("\101\102\x53\x50\101\x54\x48")) {
    goto Ge;
}
exit;
Ge:
use OTP\Helper\FormSessionVars;
use OTP\Helper\GatewayFunctions;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormSessionData;
use OTP\Objects\VerificationLogic;
use OTP\Traits\Instance;
use OTP\LicenseLibrary\Mo_License_Service;
use OTP\Helper\MoPHPSessions;
if (class_exists("\120\150\x6f\156\x65\x56\145\x72\x69\146\151\143\141\164\x69\x6f\156\x4c\157\x67\x69\x63")) {
    goto fW;
}
final class PhoneVerificationLogic extends VerificationLogic
{
    use Instance;
    public function handle_logic($rC, $G6, $VG, $CY, $pC)
    {
        $this->checkIfUserRegistered($CY, $pC);
        $wj = MoUtility::validate_phone_number($VG);
        $Zt = MoUtility::check_for_selected_country_addon($VG);
        $DN = MoMessages::showMessage(MoMessages::BLOCKED_COUNTRY);
        $dc = MoUtility::mllc();
        $zM = MoMessages::showMessage(MoMessages::ERROR_OTP_PHONE);
        if (!$dc["\123\124\101\124\x55\123"]) {
            goto HB;
        }
        if ($this->is_ajax_form()) {
            goto TK;
        }
        miniorange_site_otp_validation_form(null, null, null, $zM, $CY, $pC);
        goto rj;
        TK:
        wp_send_json(MoUtility::create_json($zM, MoConstants::ERROR_JSON_TYPE));
        rj:
        HB:
        if (!($wj && $Zt)) {
            goto sR;
        }
        if ($this->is_ajax_form()) {
            goto Xt;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto Us;
        Xt:
        wp_send_json(MoUtility::create_json($DN, MoConstants::COUNTRY_BLOCKED_ERROR));
        Us:
        sR:
        switch ($wj) {
            case 0:
                $this->handle_not_matched($VG, $CY, $pC);
                goto h8;
            case 1:
                $this->handle_matched($rC, $G6, $VG, $CY, $pC);
                goto h8;
        }
        jB:
        h8:
    }
    private function checkIfUserRegistered($CY, $pC)
    {
        if (MoUtility::micr()) {
            goto I1;
        }
        $DN = MoMessages::showMessage(MoMessages::NEED_TO_REGISTER);
        if ($this->is_ajax_form()) {
            goto rm;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto dU;
        rm:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        dU:
        I1:
    }
    public function handle_matched($rC, $G6, $VG, $CY, $pC)
    {
        $DN = str_replace("\x23\43\160\x68\x6f\x6e\145\43\x23", $VG, $this->get_is_blocked_message());
        if ($this->is_blocked($G6, $VG)) {
            goto yV;
        }
        do_action("\155\x6f\137\x67\154\x6f\142\x61\154\x6c\x79\x5f\x62\141\156\156\145\x64\137\160\150\x6f\x6e\x65\137\x63\x68\145\x63\153", $VG, $this->is_ajax_form(), $CY, $pC);
        if ($this->is_ajax_form()) {
            goto mC;
        }
        $bx = MoPHPSessions::get_session_var("\146\x6f\162\155\137\163\x65\163\x73\151\x6f\156\x5f\166\141\162");
        SessionUtils::add_phone_verified($bx, $VG);
        mC:
        $this->start_otp_verification($rC, $G6, $VG, $CY, $pC);
        goto vd;
        yV:
        if ($this->is_ajax_form()) {
            goto G7;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto pD;
        G7:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        pD:
        vd:
    }
    public function start_otp_verification($rC, $G6, $VG, $CY, $pC)
    {
        do_action("\x6d\157\137\x67\145\x6e\x65\162\141\x74\x65\137\x6f\x72\x5f\162\145\163\145\x6e\144\x5f\x6f\164\160", $rC, $G6, $VG, $CY, $pC);
        $p2 = GatewayFunctions::instance();
        $Cb = "\x53\115\x53";
        if (!(!$p2->is_mg() && !get_mo_option("\x63\x75\163\164\157\155\145\137\x67\141\164\145\x77\141\171\x5f\x74\x79\x70\145"))) {
            goto PB;
        }
        $this->handle_otp_sent_failed($rC, $G6, $VG, $CY, $pC, []);
        return;
        PB:
        $in = $p2->mo_send_otp_token($Cb, '', $VG);
        switch ($in["\x73\x74\141\x74\165\x73"]) {
            case "\123\125\103\103\105\123\123":
                $this->handle_otp_sent($rC, $G6, $VG, $CY, $pC, $in);
                goto w2;
            default:
                $this->handle_otp_sent_failed($rC, $G6, $VG, $CY, $pC, $in);
                goto w2;
        }
        DS:
        w2:
    }
    public function handle_not_matched($VG, $CY, $pC)
    {
        $DN = str_replace("\x23\x23\160\x68\x6f\156\x65\x23\x23", $VG, $this->get_otp_invalid_format_message());
        if ($this->is_ajax_form()) {
            goto nm;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto yl;
        nm:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        yl:
    }
    public function handle_otp_sent_failed($rC, $G6, $VG, $CY, $pC, $in)
    {
        $DN = str_replace("\43\43\x70\x68\x6f\x6e\x65\x23\43", $VG, $this->get_otp_sent_failed_message());
        if ($this->is_ajax_form()) {
            goto zQ;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto gV;
        zQ:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        gV:
    }
    public function handle_otp_sent($rC, $G6, $VG, $CY, $pC, $in)
    {
        SessionUtils::set_phone_transaction_id($in["\164\170\111\x64"]);
        $q2 = MoUtility::mo_mask_phone_number($VG);
        $DN = str_replace("\x23\43\160\150\157\156\145\43\x23", $q2, $this->get_otp_sent_message());
        apply_filters("\x6d\157\x5f\163\164\x61\x72\164\137\x72\145\x70\x6f\162\x74\151\x6e\147", $in["\164\x78\111\x64"], $VG, $VG, $CY, $DN, "\117\x54\x50\x5f\123\105\x4e\x54");
        if ($this->is_ajax_form()) {
            goto Z0;
        }
        miniorange_site_otp_validation_form($rC, $G6, $VG, $DN, $CY, $pC);
        goto sz;
        Z0:
        wp_send_json(MoUtility::create_json($DN, MoConstants::SUCCESS_JSON_TYPE));
        sz:
    }
    public function get_otp_sent_message()
    {
        $FQ = get_mo_option("\x73\165\143\143\145\x73\x73\137\x70\150\x6f\x6e\145\x5f\155\145\x73\163\141\x67\145", "\155\x6f\137\157\164\x70\x5f");
        return $FQ ? mo_($FQ) : MoMessages::showMessage(MoMessages::OTP_SENT_PHONE);
    }
    public function get_otp_sent_failed_message()
    {
        $rj = get_mo_option("\x65\162\x72\157\x72\x5f\160\x68\157\156\x65\137\155\145\x73\163\141\147\x65", "\155\157\x5f\x6f\x74\160\137");
        $rj = $rj ? mo_($rj) : MoMessages::showMessage(MoMessages::ERROR_OTP_PHONE);
        $rj = apply_filters("\155\157\x5f\147\145\164\137\x6f\164\x70\x5f\x73\145\x6e\x74\x5f\146\141\151\154\x65\x64\x5f\155\x65\x73\x73\141\147\145", $rj);
        return $rj;
    }
    public function get_otp_invalid_format_message()
    {
        $il = get_mo_option("\x69\156\166\x61\154\151\x64\x5f\x70\x68\157\x6e\145\137\155\145\163\163\141\147\145", "\155\x6f\137\x6f\164\x70\137");
        return $il ? mo_($il) : MoMessages::showMessage(MoMessages::ERROR_PHONE_FORMAT);
    }
    public function is_blocked($G6, $VG)
    {
        $pN = explode("\73", get_mo_option("\142\x6c\x6f\143\x6b\145\x64\x5f\x70\x68\157\156\145\x5f\156\x75\x6d\x62\x65\x72\x73"));
        $pN = apply_filters("\155\x6f\x5f\142\154\157\143\x6b\x65\144\x5f\x70\150\x6f\156\145\163", $pN, $VG);
        return in_array($VG, $pN, true);
    }
    public function get_is_blocked_message()
    {
        $Kk = get_mo_option("\x62\154\x6f\143\153\x65\144\137\x70\x68\157\156\145\137\x6d\145\163\163\141\147\x65", "\x6d\157\137\157\x74\160\137");
        return $Kk ? mo_($Kk) : MoMessages::showMessage(MoMessages::ERROR_PHONE_BLOCKED);
    }
}
fW:
