<?php


if (defined("\101\x42\123\120\101\124\110")) {
    goto sM;
}
exit;
sM:
use OTP\Handler\Forms\WPFormsPlugin;
$Ph = WPFormsPlugin::instance();
$Zo = (bool) $Ph->is_form_enabled() ? "\x63\150\145\143\x6b\145\144" : '';
$NY = "\x63\150\x65\143\153\145\144" === $Zo ? '' : "\x73\x74\x79\x6c\145\x3d\42\144\151\x73\x70\154\x61\171\72\156\x6f\x6e\145\73\42";
$u7 = $Ph->get_otp_type_enabled();
$pl = $Ph->get_form_details();
$MH = admin_url() . "\141\x64\x6d\x69\156\x2e\160\x68\160\x3f\160\x61\x67\145\75\x77\x70\x66\157\x72\x6d\x73\x2d\x6f\x76\145\162\166\x69\x65\x77";
$sf = $Ph->get_button_text();
$RD = $Ph->get_phone_html_tag();
$IG = $Ph->get_email_html_tag();
$Ew = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$OQ = $Ph->get_enter_otp_field_text();
$Gd = $Ph->get_verify_button_text();
require_once MOV_DIR . "\166\x69\x65\167\163\x2f\146\x6f\162\x6d\163\x2f\x6d\x6f\167\x70\x66\157\x72\155\x73\160\154\x75\x67\x69\156\x2e\160\150\x70";
get_plugin_form_link($Ph->get_form_documents());
