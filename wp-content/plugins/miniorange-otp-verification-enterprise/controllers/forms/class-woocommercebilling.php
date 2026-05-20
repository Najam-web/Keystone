<?php


if (defined("\101\x42\x53\120\101\x54\110")) {
    goto Xj;
}
exit;
Xj:
use OTP\Handler\Forms\WooCommerceBilling;
$Ph = WooCommerceBilling::instance();
$Ox = (bool) $Ph->is_form_enabled() ? "\x63\x68\x65\x63\x6b\145\x64" : '';
$zs = "\x63\x68\x65\143\153\x65\x64" === $Ox ? '' : "\x68\151\144\144\x65\x6e";
$ch = $Ph->get_otp_type_enabled();
$cF = $Ph->get_phone_html_tag();
$rg = $Ph->get_email_html_tag();
$GV = (bool) $Ph->restrict_duplicates() ? "\x63\x68\145\143\153\145\x64" : '';
$sf = $Ph->get_button_text();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\145\x77\x73\57\x66\157\162\155\163\57\155\157\x77\157\157\x63\157\155\155\145\x72\x63\x65\142\151\154\x6c\151\x6e\x67\x2e\160\150\x70";
get_plugin_form_link($Ph->get_form_documents());
