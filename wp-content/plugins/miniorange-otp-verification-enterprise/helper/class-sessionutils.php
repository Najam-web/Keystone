<?php


namespace OTP\Helper;

if (defined("\x41\102\123\x50\101\124\110")) {
    goto hJg;
}
exit;
hJg:
use OTP\Objects\FormSessionData;
use OTP\Objects\TransactionSessionData;
use OTP\Objects\VerificationType;
if (class_exists("\123\x65\163\163\x69\157\x6e\125\x74\x69\x6c\x73")) {
    goto MtS;
}
final class SessionUtils
{
    public static function is_otp_initialized($j1)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto iyn;
        }
        return $lK->get_is_initialized();
        iyn:
        return false;
    }
    public static function add_email_or_phone_verified($j1, $eP, $CY)
    {
        switch ($CY) {
            case VerificationType::PHONE:
                self::add_phone_verified($j1, $eP);
                goto sCk;
            case VerificationType::EMAIL:
                self::add_email_verified($j1, $eP);
                goto sCk;
        }
        wG1:
        sCk:
    }
    public static function add_email_submitted($j1, $eP)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto RMz;
        }
        $lK->set_email_submitted($eP);
        MoPHPSessions::add_session_var($j1, $lK);
        RMz:
    }
    public static function add_phone_submitted($j1, $eP)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto ZvQ;
        }
        $lK->set_phone_submitted($eP);
        MoPHPSessions::add_session_var($j1, $lK);
        ZvQ:
    }
    public static function add_email_verified($j1, $eP)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto JR7;
        }
        $lK->set_email_verified($eP);
        MoPHPSessions::add_session_var($j1, $lK);
        JR7:
    }
    public static function add_phone_verified($j1, $eP)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto IfD;
        }
        $lK->set_phone_verified($eP);
        MoPHPSessions::add_session_var($j1, $lK);
        IfD:
    }
    public static function add_status($j1, $eP, $Tm)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto eVT;
        }
        if ($lK->get_is_initialized()) {
            goto ibc;
        }
        return;
        ibc:
        if (!(VerificationType::EMAIL === $Tm)) {
            goto vxU;
        }
        $lK->set_email_verification_status($eP);
        vxU:
        if (!(VerificationType::PHONE === $Tm)) {
            goto ulg;
        }
        $lK->set_phone_verification_status($eP);
        ulg:
        MoPHPSessions::add_session_var($j1, $lK);
        eVT:
    }
    public static function is_status_match($j1, $fX, $Tm)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto oUA;
        }
        switch ($Tm) {
            case VerificationType::EMAIL:
                return $fX === $lK->get_email_verification_status();
            case VerificationType::PHONE:
                return $fX === $lK->get_phone_verification_status();
            case VerificationType::BOTH:
                return $fX === $lK->get_email_verification_status() || $fX === $lK->get_phone_verification_status();
        }
        olu:
        PI0:
        oUA:
        return false;
    }
    public static function is_email_verified_match($j1, $xf)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto Jes;
        }
        return $xf === $lK->get_email_verified();
        Jes:
        return false;
    }
    public static function is_phone_verified_match($j1, $xf)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto tzB;
        }
        return $xf === $lK->get_phone_verified();
        tzB:
        return false;
    }
    public static function set_email_transaction_id($Qw)
    {
        $dI = MoPHPSessions::get_session_var(FormSessionVars::TX_SESSION_ID);
        if ($dI instanceof TransactionSessionData) {
            goto R3N;
        }
        $dI = new TransactionSessionData();
        R3N:
        $dI->set_email_transaction_id($Qw);
        MoPHPSessions::add_session_var(FormSessionVars::TX_SESSION_ID, $dI);
    }
    public static function set_phone_transaction_id($Qw)
    {
        $dI = MoPHPSessions::get_session_var(FormSessionVars::TX_SESSION_ID);
        if ($dI instanceof TransactionSessionData) {
            goto c2n;
        }
        $dI = new TransactionSessionData();
        c2n:
        $dI->set_phone_transaction_id($Qw);
        MoPHPSessions::add_session_var(FormSessionVars::TX_SESSION_ID, $dI);
    }
    public static function get_transaction_id($CY)
    {
        $dI = MoPHPSessions::get_session_var(FormSessionVars::TX_SESSION_ID);
        if (!$dI instanceof TransactionSessionData) {
            goto dSo;
        }
        switch ($CY) {
            case VerificationType::EMAIL:
                return $dI->get_email_transaction_id();
            case VerificationType::PHONE || VerificationType::WHATSAPP:
                return $dI->get_phone_transaction_id();
            case VerificationType::BOTH:
                return MoUtility::is_blank($dI->get_phone_transaction_id()) ? $dI->get_email_transaction_id() : $dI->get_phone_transaction_id();
        }
        hsI:
        fC_:
        dSo:
        return '';
    }
    public static function unset_session($Nm)
    {
        foreach ($Nm as $j1) {
            MoPHPSessions::unset_session($j1);
            unv:
        }
        BvZ:
    }
    public static function is_phone_submitted_and_verified_match($j1)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto Kl3;
        }
        return $lK->get_phone_verified() === $lK->get_phone_submitted();
        Kl3:
        return false;
    }
    public static function is_email_submitted_and_verified_match($j1)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto RE0;
        }
        return $lK->get_email_verified() === $lK->get_email_submitted();
        RE0:
        return false;
    }
    public static function set_form_or_field_id($j1, $eP)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto Qvn;
        }
        $lK->set_field_or_form_id($eP);
        MoPHPSessions::add_session_var($j1, $lK);
        Qvn:
    }
    public static function get_form_or_field_id($j1)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto d33;
        }
        return $lK->get_field_or_form_id();
        d33:
        return '';
    }
    public static function initialize_form($form)
    {
        $lK = new FormSessionData();
        MoPHPSessions::add_session_var($form, $lK->init());
    }
    public static function add_user_in_session($j1, $eP)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto q_E;
        }
        $lK->set_user_submitted($eP);
        MoPHPSessions::add_session_var($j1, $lK);
        q_E:
    }
    public static function get_user_submitted($j1)
    {
        $lK = MoPHPSessions::get_session_var($j1);
        if (!$lK instanceof FormSessionData) {
            goto Zr3;
        }
        return $lK->get_user_submitted();
        Zr3:
        return '';
    }
}
MtS:
