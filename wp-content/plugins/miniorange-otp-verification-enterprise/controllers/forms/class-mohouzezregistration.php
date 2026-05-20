<?php


if (defined("\101\102\123\x50\101\x54\110")) {
    goto EM;
}
exit;
EM:
use OTP\Handler\Forms\MoHouzezRegistration;
$Ph = MoHouzezRegistration::instance();
$yZ = (bool) $Ph->is_form_enabled() ? "\143\150\145\x63\153\145\x64" : '';
$fs = "\x63\x68\145\143\x6b\x65\x64" === $yZ ? '' : "\x73\164\x79\x6c\145\x3d\42\x64\x69\163\x70\154\x61\171\72\156\157\156\145\x3b\42";
$ax = $Ph->get_otp_type_enabled();
$a6 = $Ph->get_phone_html_tag();
$tE = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\151\x65\x77\163\57\x66\157\162\155\163\x2f\x6d\157\x68\157\x75\x7a\145\x7a\162\145\147\151\163\164\x72\x61\164\151\157\156\56\160\150\160";
get_plugin_form_link($Ph->get_form_documents());
