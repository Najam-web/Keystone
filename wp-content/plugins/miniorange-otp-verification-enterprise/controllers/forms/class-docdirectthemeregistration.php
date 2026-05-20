<?php


if (defined("\x41\x42\x53\x50\101\124\110")) {
    goto B5;
}
exit;
B5:
use OTP\Handler\Forms\DocDirectThemeRegistration;
$Ph = DocDirectThemeRegistration::instance();
$bz = $Ph->is_form_enabled() ? "\x63\150\x65\143\x6b\145\144" : '';
$SW = "\x63\x68\145\x63\153\x65\144" === $bz ? '' : "\150\151\x64\144\x65\x6e";
$CH = $Ph->get_otp_type_enabled();
$nR = $Ph->get_phone_html_tag();
$pb = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\151\145\x77\163\x2f\x66\x6f\162\x6d\163\x2f\x6d\x6f\144\157\x63\144\151\x72\145\143\164\x74\x68\145\x6d\145\x72\145\147\151\x73\164\x72\141\x74\x69\x6f\156\x2e\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
