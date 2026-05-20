<?php


if (defined("\101\x42\x53\120\101\124\x48")) {
    goto aI;
}
exit;
aI:
use OTP\Handler\Forms\FormidableForm;
$Ph = FormidableForm::instance();
$AM = $Ph->is_form_enabled() ? "\x63\150\x65\x63\153\x65\x64" : '';
$Ye = "\x63\150\145\x63\x6b\x65\144" === $AM ? '' : "\150\151\x64\144\145\x6e";
$tu = $Ph->get_otp_type_enabled();
$Ug = admin_url() . "\141\x64\155\x69\156\x2e\x70\150\160\77\x70\141\x67\x65\x3d\x66\157\x72\155\151\x64\141\142\154\145";
$u2 = $Ph->get_form_details();
$E4 = $Ph->get_phone_html_tag();
$CW = $Ph->get_email_html_tag();
$sf = $Ph->get_button_text();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\145\x77\x73\57\146\x6f\162\155\163\x2f\155\x6f\x66\157\x72\x6d\x69\144\x61\142\x6c\x65\146\157\x72\155\x2e\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
