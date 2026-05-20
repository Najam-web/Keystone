<?php


namespace OTP\Objects;

if (defined("\101\102\123\x50\x41\x54\110")) {
    goto yaD;
}
exit;
yaD:
if (class_exists("\x56\145\162\151\x66\x69\x63\141\164\x69\x6f\x6e\114\157\x67\151\x63")) {
    goto XEh;
}
abstract class VerificationLogic
{
    public abstract function handle_logic($rC, $G6, $VG, $CY, $pC);
    public abstract function handle_otp_sent($rC, $G6, $VG, $CY, $pC, $in);
    public abstract function handle_otp_sent_failed($rC, $G6, $VG, $CY, $pC, $in);
    public abstract function get_otp_sent_message();
    public abstract function get_otp_sent_failed_message();
    public abstract function get_otp_invalid_format_message();
    public abstract function get_is_blocked_message();
    public abstract function handle_matched($rC, $G6, $VG, $CY, $pC);
    public abstract function handle_not_matched($VG, $CY, $pC);
    public abstract function start_otp_verification($rC, $G6, $VG, $CY, $pC);
    public abstract function is_blocked($G6, $VG);
    public static function is_ajax_form()
    {
        if (!(isset($_REQUEST["\x6d\x6f\x5f\145\170\164\145\162\x6e\141\154\x5f\160\157\x70\165\x70\137\x6f\160\x74\x69\x6f\156"]) && in_array($_REQUEST["\x6d\x6f\x5f\145\x78\164\x65\x72\156\141\154\x5f\160\x6f\x70\165\x70\137\x6f\x70\x74\151\157\x6e"], array("\155\151\156\151\157\x72\141\156\x67\x65\55\x61\x6a\x61\170\x2d\x6f\164\160\x2d\147\145\156\145\162\141\164\x65", "\155\151\156\x69\157\x72\x61\x6e\147\145\x2d\141\x6a\x61\170\55\x6f\164\x70\x2d\166\x61\154\151\x64\141\164\x65", "\155\157\137\x61\x6a\x61\170\137\146\x6f\162\x6d\x5f\x76\x61\x6c\151\144\141\x74\145")))) {
            goto x9w;
        }
        return true;
        x9w:
        return (bool) apply_filters("\x69\x73\x5f\x61\x6a\141\170\137\x66\157\162\x6d", false);
    }
}
XEh:
