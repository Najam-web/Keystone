<?php


if (defined("\101\102\x53\120\x41\x54\110")) {
    goto CI;
}
exit;
CI:
use OTP\Handler\Forms\PieRegistrationForm;
$Ph = PieRegistrationForm::instance();
$U0 = $Ph->is_form_enabled() ? "\143\x68\145\143\153\145\144" : '';
$tj = "\143\150\145\143\153\145\144" === $U0 ? '' : "\x68\x69\144\x64\x65\x6e";
$w3 = $Ph->get_otp_type_enabled();
$E6 = $Ph->get_phone_key_details();
$av = $Ph->get_phone_html_tag();
$UX = $Ph->get_email_html_tag();
$bA = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\145\167\163\x2f\x66\x6f\162\x6d\163\57\155\x6f\160\151\145\162\145\147\x69\x73\164\162\141\164\151\157\x6e\x66\157\x72\155\56\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
