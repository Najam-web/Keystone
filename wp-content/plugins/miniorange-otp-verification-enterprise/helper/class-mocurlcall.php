<?php


namespace OTP\Helper;

use OTP\Objects\NotificationSettings;
use OTP\Objects\VerificationType;
if (defined("\x41\x42\x53\120\101\124\110")) {
    goto xoA;
}
exit;
xoA:
if (class_exists("\115\157\x63\x55\122\114\x43\x61\154\154")) {
    goto RAr;
}
class MocURLCall
{
    public static function create_customer($XZ, $EU, $z9, $ye = '', $b6 = '', $LL = '')
    {
        $Ij = MoConstants::HOSTNAME . "\57\x6d\157\x61\x73\57\x72\x65\163\x74\57\x63\165\x73\x74\x6f\155\145\162\57\x61\144\144";
        $n4 = MoConstants::DEFAULT_CUSTOMER_KEY;
        $S_ = MoConstants::DEFAULT_API_KEY;
        $GK = array("\143\157\155\160\141\156\171\116\x61\155\x65" => $EU, "\141\x72\x65\x61\x4f\146\111\156\164\145\x72\x65\x73\x74" => MoConstants::AREA_OF_INTEREST, "\x66\x69\x72\x73\164\x6e\x61\x6d\145" => $b6, "\x6c\x61\x73\x74\156\141\155\x65" => $LL, "\145\x6d\141\151\x6c" => $XZ, "\160\150\157\x6e\145" => $ye, "\x70\x61\163\163\167\157\162\144" => $z9);
        $Cu = wp_json_encode($GK);
        $rT = self::create_auth_header($n4, $S_);
        $Qg = self::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    public static function get_customer_key($XZ, $z9)
    {
        $Ij = MoConstants::HOSTNAME . "\x2f\155\x6f\141\163\x2f\162\x65\x73\x74\57\143\x75\x73\164\x6f\x6d\145\x72\x2f\153\145\x79";
        $n4 = MoConstants::DEFAULT_CUSTOMER_KEY;
        $S_ = MoConstants::DEFAULT_API_KEY;
        $GK = array("\145\x6d\141\x69\x6c" => $XZ, "\160\x61\x73\163\167\157\x72\144" => $z9);
        $Cu = wp_json_encode($GK);
        $rT = self::create_auth_header($n4, $S_);
        $Qg = self::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    public static function check_customer($XZ)
    {
        $Ij = MoConstants::HOSTNAME . "\57\x6d\x6f\141\x73\57\162\145\x73\x74\x2f\143\165\x73\164\x6f\x6d\145\162\57\143\150\145\143\153\55\151\x66\x2d\145\170\151\163\164\x73";
        $n4 = MoConstants::DEFAULT_CUSTOMER_KEY;
        $S_ = MoConstants::DEFAULT_API_KEY;
        $GK = array("\x65\155\141\x69\x6c" => $XZ);
        $Cu = wp_json_encode($GK);
        $rT = self::create_auth_header($n4, $S_);
        $Qg = self::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    public static function mo_send_otp_token($PR, $XZ = '', $ye = '')
    {
        $XZ = "\123\115\123" === $PR ? null : $XZ;
        $Ij = MoConstants::HOSTNAME . "\x2f\155\x6f\141\x73\57\141\160\x69\57\141\165\x74\150\57\x63\x68\141\154\154\x65\156\147\145";
        $n4 = get_mo_option("\x61\x64\x6d\x69\156\x5f\143\x75\x73\164\x6f\155\145\162\x5f\x6b\145\x79");
        $S_ = get_mo_option("\x61\x64\155\151\156\137\x61\160\x69\137\x6b\x65\171");
        $GK = array("\143\165\163\x74\x6f\155\145\x72\113\145\x79" => $n4, "\145\155\141\x69\154" => $XZ, "\160\150\157\156\145" => $ye, "\x61\165\164\x68\124\171\160\x65" => $PR, "\x74\x72\x61\x6e\x73\x61\143\164\x69\x6f\156\x4e\x61\155\x65" => MoConstants::AREA_OF_INTEREST);
        $Cu = wp_json_encode($GK);
        $rT = self::create_auth_header($n4, $S_);
        $Qg = self::call_api($Ij, $Cu, $rT);
        $fS = null === $XZ ? VerificationType::PHONE : VerificationType::EMAIL;
        MoUtility::mo_update_sms_email_transations($Qg, $fS);
        return $Qg;
    }
    public static function validate_otp_token($Sa, $AQ)
    {
        $Ij = MoConstants::HOSTNAME . "\57\155\157\141\x73\57\x61\x70\151\57\x61\x75\164\150\57\166\x61\x6c\x69\144\141\x74\x65";
        $n4 = get_mo_option("\141\x64\155\x69\156\x5f\143\x75\163\x74\x6f\x6d\x65\162\137\x6b\x65\x79");
        $S_ = get_mo_option("\141\x64\x6d\x69\x6e\137\141\x70\x69\x5f\x6b\145\171");
        $GK = array("\164\170\111\144" => $Sa, "\x74\x6f\153\x65\x6e" => $AQ);
        $Cu = wp_json_encode($GK);
        $rT = self::create_auth_header($n4, $S_);
        $Qg = self::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    public static function submit_contact_us($Ne, $QC, $el, $k7, $dO = null)
    {
        $current_user = wp_get_current_user();
        $AR = get_mo_option("\x61\x64\155\151\x6e\137\145\x6d\x61\x69\154");
        $Ij = MoConstants::HOSTNAME . "\57\x6d\157\141\x73\57\162\x65\163\164\x2f\x63\x75\x73\164\x6f\155\x65\x72\x2f\x63\x6f\x6e\x74\x61\x63\x74\x2d\x75\x73";
        $el = "\133" . MoConstants::AREA_OF_INTEREST . "\40\50" . MoConstants::PLUGIN_TYPE . "\x29\40\135\x28" . $AR . "\x29\x3a\x20" . $dO . "\40\x2d\x20" . $el . "\40\55\40\106\x6f\162\x6d\40\x6c\151\156\x6b\x20\72" . $k7;
        $n4 = !MoUtility::is_blank(get_mo_option("\x61\x64\x6d\x69\156\x5f\x63\165\x73\164\x6f\x6d\145\x72\x5f\x6b\x65\171")) ? get_mo_option("\141\x64\155\151\x6e\137\143\165\163\x74\157\155\145\162\x5f\153\x65\171") : MoConstants::DEFAULT_CUSTOMER_KEY;
        $S_ = !MoUtility::is_blank(get_mo_option("\141\144\x6d\x69\156\x5f\x61\x70\x69\137\153\145\x79")) ? get_mo_option("\x61\x64\155\151\156\x5f\141\x70\x69\x5f\x6b\x65\x79") : MoConstants::DEFAULT_API_KEY;
        $GK = array("\146\151\x72\163\x74\x4e\x61\155\145" => $current_user->user_firstname, "\x6c\x61\x73\164\x4e\141\155\145" => $current_user->user_lastname, "\143\157\155\x70\141\156\x79" => isset($_SERVER["\x53\105\x52\126\x45\122\137\x4e\101\115\105"]) ? sanitize_text_field(wp_unslash($_SERVER["\x53\105\122\x56\x45\122\x5f\116\101\115\105"])) : null, "\x65\x6d\x61\151\154" => $Ne, "\x63\143\105\x6d\141\x69\154" => MoConstants::FEEDBACK_EMAIL, "\x70\x68\157\x6e\x65" => $QC, "\x71\x75\x65\x72\x79" => $el);
        $Dn = wp_json_encode($GK);
        $rT = self::create_auth_header($n4, $S_);
        $Qg = self::call_api($Ij, $Dn, $rT);
        return true;
    }
    public static function check_customer_ln($n4, $S_, $oL, $q7 = "\104\x45\115\x4f")
    {
        $Ij = MoConstants::HOSTNAME . "\57\x6d\x6f\141\163\57\x72\x65\163\164\x2f\143\x75\163\x74\x6f\x6d\145\162\x2f\154\x69\x63\x65\x6e\163\x65";
        $GK = array("\143\165\x73\164\157\155\x65\162\x49\144" => $n4, "\141\x70\160\x6c\x69\143\x61\x74\x69\157\156\116\141\x6d\x65" => $oL, "\x6c\151\143\x65\156\x73\x65\x54\171\160\x65" => $q7);
        $Cu = wp_json_encode($GK);
        $rT = self::create_auth_header($n4, $S_);
        $Qg = self::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    public static function create_auth_header($n4, $S_)
    {
        $Mv = self::get_timestamp();
        if (!MoUtility::is_blank($Mv)) {
            goto vqO;
        }
        $Mv = round(microtime(true) * 1000);
        $Mv = number_format($Mv, 0, '', '');
        vqO:
        $LX = $n4 . $Mv . $S_;
        $rT = hash("\163\150\x61\x35\61\62", $LX);
        $iF = array("\103\x6f\156\x74\145\156\x74\55\x54\171\x70\145" => "\141\160\160\x6c\x69\143\x61\x74\x69\157\x6e\57\x6a\x73\157\156", "\x43\165\163\164\157\155\x65\162\x2d\113\x65\171" => $n4, "\124\151\x6d\x65\x73\x74\x61\x6d\160" => $Mv, "\x41\165\164\150\x6f\162\151\172\x61\164\x69\157\x6e" => $rT);
        return $iF;
    }
    public static function get_timestamp()
    {
        $Ij = MoConstants::HOSTNAME . "\x2f\x6d\x6f\141\x73\57\x72\145\x73\x74\x2f\155\157\x62\x69\154\145\57\147\x65\x74\x2d\x74\151\x6d\145\163\164\x61\x6d\x70";
        return self::call_api($Ij, null, null);
    }
    public static function call_api($Ij, $i9, $Wt = array("\x43\157\x6e\x74\145\x6e\x74\55\124\171\160\145" => "\x61\x70\160\154\151\x63\141\164\x69\157\156\x2f\x6a\163\157\x6e"), $yB = "\x50\117\x53\x54")
    {
        $NE = array("\155\x65\x74\x68\157\x64" => $yB, "\142\x6f\x64\x79" => $i9, "\164\x69\x6d\x65\157\x75\164" => "\x31\x30\60\x30\x30", "\x72\145\144\x69\162\145\143\x74\151\157\156" => "\x31\60", "\150\164\x74\160\166\x65\162\163\151\x6f\x6e" => "\x31\56\60", "\142\x6c\157\143\153\151\156\x67" => true, "\x68\145\x61\x64\145\x72\163" => $Wt, "\x73\x73\x6c\x76\145\x72\151\146\171" => MOV_SSL_VERIFY);
        $Qg = wp_remote_post($Ij, $NE);
        if (!is_wp_error($Qg)) {
            goto Qol;
        }
        wp_die(wp_kses("\123\157\155\x65\x74\x68\151\156\147\x20\x77\145\156\x74\40\167\162\x6f\x6e\x67\72\40\x3c\x62\x72\57\x3e\40{$Qg->get_error_message()}", array("\142\x72" => array())));
        Qol:
        return wp_remote_retrieve_body($Qg);
    }
    public static function send_notif(NotificationSettings $BS)
    {
        $p2 = GatewayFunctions::instance();
        return $p2->mo_send_notif($BS);
    }
}
RAr:
