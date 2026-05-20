<?php


if (defined("\x41\102\123\x50\x41\124\110")) {
    goto l2;
}
exit;
l2:
use OTP\Handler\Forms\FormMaker;
$Ph = FormMaker::instance();
$K2 = (bool) $Ph->is_form_enabled() ? "\143\x68\145\143\153\145\x64" : '';
$ay = "\143\150\145\x63\153\145\x64" === $K2 ? '' : "\150\x69\x64\144\145\x6e";
$Vg = admin_url() . "\x61\x64\x6d\151\156\x2e\160\x68\160\x3f\x70\141\147\x65\75\155\141\x6e\141\147\145\x5f\146\x6d";
$e6 = $Ph->get_otp_type_enabled();
$X5 = $Ph->get_email_html_tag();
$TL = $Ph->get_phone_html_tag();
$Uu = $Ph->get_form_details();
$TU = $Ph->get_form_name();
$sf = $Ph->get_button_text();
require_once MOV_DIR . "\x76\x69\x65\x77\x73\57\x66\157\x72\x6d\163\x2f\155\157\x66\157\x72\155\x6d\x61\153\x65\x72\x2e\160\150\x70";
get_plugin_form_link($Ph->get_form_documents());
