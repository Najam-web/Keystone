<?php


if (defined("\101\x42\123\120\x41\x54\x48")) {
    goto sU;
}
exit;
sU:
use OTP\Handler\Forms\UserRegistrationForm;
$Ph = UserRegistrationForm::instance();
$PA = (bool) $Ph->is_form_enabled() ? "\143\150\x65\x63\x6b\x65\144" : '';
$x6 = "\x63\150\x65\143\x6b\x65\x64" === $PA ? '' : "\150\x69\144\144\x65\x6e";
$Po = $Ph->get_otp_type_enabled();
$mr = $Ph->get_form_details();
$EC = admin_url() . "\x61\x64\155\151\156\56\x70\150\x70\77\x70\141\147\145\x3d\165\163\145\x72\55\x72\x65\147\151\x73\x74\162\141\164\151\x6f\x6e";
$sf = $Ph->get_button_text();
$ox = $Ph->get_phone_html_tag();
$X1 = $Ph->get_email_html_tag();
$KR = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\x65\x77\x73\57\x66\157\x72\x6d\x73\x2f\x75\163\x65\162\x72\x65\x67\x69\163\x74\162\x61\x74\x69\157\x6e\146\157\162\x6d\56\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
