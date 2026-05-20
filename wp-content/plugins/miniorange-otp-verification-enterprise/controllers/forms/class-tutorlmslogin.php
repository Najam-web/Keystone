<?php


if (defined("\101\102\x53\x50\x41\124\110")) {
    goto Oy;
}
exit;
Oy:
use OTP\Handler\Forms\TutorLMSLogin;
$Ph = TutorLMSLogin::instance();
$FD = $Ph->is_form_enabled() ? "\x63\150\x65\x63\153\145\x64" : '';
$GF = "\143\150\x65\143\153\x65\x64" === $FD ? '' : "\163\x74\x79\154\x65\75\x64\x69\163\x70\154\x61\171\72\156\x6f\x6e\145\73";
$pP = $Ph->get_otp_type_enabled();
$ce = $Ph->get_email_html_tag();
$OM = $Ph->get_phone_html_tag();
$TU = $Ph->get_form_name();
$Da = $Ph->get_phone_key_details();
require_once MOV_DIR . "\166\151\145\167\x73\57\x66\157\162\x6d\x73\57\164\165\164\x6f\x72\x6c\x6d\x73\x6c\x6f\147\x69\156\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
