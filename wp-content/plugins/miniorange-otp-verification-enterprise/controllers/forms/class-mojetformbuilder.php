<?php


if (defined("\x41\102\123\x50\101\124\110")) {
    goto Xm;
}
exit;
Xm:
use OTP\Handler\Forms\MoJetFormBuilder;
$Ph = MoJetFormBuilder::instance();
$Hr = (bool) $Ph->is_form_enabled() ? "\143\150\145\x63\x6b\x65\144" : '';
$L_ = $Ph->get_otp_type_enabled();
$Bu = $Ph->get_form_details();
$sf = $Ph->get_button_text();
$Gd = $Ph->get_verify_button_text();
$r3 = $Ph->get_phone_html_tag();
$KX = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$dK = admin_url() . "\145\x64\151\x74\x2e\160\150\160\77\x70\x6f\x73\164\137\x74\x79\160\145\75\x6a\145\x74\55\x66\x6f\162\155\55\x62\x75\151\154\144\145\x72";
require_once MOV_DIR . "\x76\x69\x65\x77\x73\57\146\x6f\162\155\163\57\155\x6f\x6a\145\164\x66\x6f\162\x6d\x62\165\x69\154\144\x65\x72\56\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
