<?php


if (defined("\x41\102\123\x50\101\x54\x48")) {
    goto vJ;
}
exit;
vJ:
use OTP\Handler\Forms\Edumalog;
$Ph = Edumalog::instance();
$Pp = $Ph->is_form_enabled() ? "\x63\150\x65\x63\153\x65\x64" : '';
$io = "\143\150\145\x63\x6b\x65\x64" === $Pp ? '' : "\x68\151\x64\144\x65\x6e";
$YL = $Ph->get_otp_type_enabled();
$cR = $Ph->get_phone_html_tag();
$Mf = $Ph->get_email_html_tag();
$hD = $Ph->get_phone_key_details();
$TU = $Ph->get_form_name();
$mH = $Ph->byPassCheckForAdmins() ? "\143\x68\x65\143\153\145\x64" : '';
require_once MOV_DIR . "\166\x69\x65\x77\163\57\146\x6f\162\155\x73\x2f\155\x6f\145\x64\165\x6d\141\154\x6f\x67\56\160\x68\160";
get_plugin_form_link($Ph->get_form_documents());
