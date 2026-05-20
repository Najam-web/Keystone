<?php


if (defined("\101\x42\x53\x50\101\x54\110")) {
    goto Lg;
}
exit;
Lg:
use OTP\Handler\Forms\GravityForm;
$Ph = GravityForm::instance();
$V2 = $Ph->is_form_enabled() ? "\143\150\145\x63\153\x65\144" : '';
$zZ = "\x63\150\x65\143\153\145\144" === $V2 ? '' : "\163\164\171\x6c\145\75\x64\x69\x73\x70\154\x61\171\72\x6e\157\156\x65";
$mT = $Ph->get_otp_type_enabled();
$bY = admin_url() . "\x61\144\x6d\151\x6e\56\160\x68\x70\x3f\160\x61\x67\x65\75\147\x66\137\145\144\151\x74\x5f\x66\x6f\x72\155\x73";
$WQ = $Ph->get_form_details();
$Lz = $Ph->get_email_html_tag();
$us = $Ph->get_phone_html_tag();
$TU = $Ph->get_form_name();
$L4 = $Ph->get_button_text();
$zu = $Ph->get_button_css();
require_once MOV_DIR . "\x76\x69\145\167\x73\x2f\146\157\x72\x6d\163\x2f\x6d\x6f\x67\162\x61\x76\151\x74\x79\146\157\x72\155\56\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
