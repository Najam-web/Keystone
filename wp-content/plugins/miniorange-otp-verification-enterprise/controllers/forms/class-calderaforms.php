<?php


if (defined("\x41\102\x53\x50\101\x54\x48")) {
    goto M2;
}
exit;
M2:
use OTP\Handler\Forms\CalderaForms;
$Ph = CalderaForms::instance();
$EY = (bool) $Ph->is_form_enabled() ? "\x63\150\145\x63\x6b\x65\x64" : '';
$QW = "\x63\150\145\x63\x6b\145\x64" === $EY ? '' : "\x68\151\144\144\x65\156";
$T4 = $Ph->get_otp_type_enabled();
$g0 = $Ph->get_form_details();
$Zf = admin_url() . "\141\x64\x6d\x69\156\x2e\x70\x68\160\77\x70\x61\x67\x65\x3d\x63\141\154\x64\145\x72\141\x2d\x66\x6f\162\x6d\163";
$sf = $Ph->get_button_text();
$bC = $Ph->get_phone_html_tag();
$ri = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\145\x77\x73\x2f\x66\x6f\162\x6d\x73\57\155\157\143\141\154\144\x65\x72\x61\x66\157\x72\155\x73\x2e\x70\150\160";
get_plugin_form_link($Ph->get_form_documents());
