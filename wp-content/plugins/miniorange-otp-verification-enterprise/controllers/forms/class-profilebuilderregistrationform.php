<?php


if (defined("\101\102\x53\120\x41\x54\110")) {
    goto Qo;
}
exit;
Qo:
use OTP\Handler\Forms\ProfileBuilderRegistrationForm;
$Ph = ProfileBuilderRegistrationForm::instance();
$FB = $Ph->is_form_enabled() ? "\143\x68\x65\143\153\145\x64" : '';
$N7 = "\x63\150\145\143\153\x65\x64" === $FB ? '' : "\150\x69\144\x64\145\156";
$hb = $Ph->get_otp_type_enabled();
$Sd = $Ph->get_phone_key_details();
$j2 = admin_url() . "\x61\144\155\151\156\56\160\x68\160\x3f\160\x61\x67\x65\75\155\x61\156\141\147\x65\55\x66\x69\x65\x6c\144\x73";
$u4 = $Ph->get_phone_html_tag();
$xb = $Ph->get_email_html_tag();
$FH = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\145\x77\163\57\x66\x6f\x72\x6d\x73\x2f\155\x6f\x70\162\x6f\146\151\x6c\145\142\x75\x69\154\x64\x65\162\x72\145\147\x69\x73\164\162\x61\164\151\x6f\x6e\146\x6f\x72\155\x2e\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
