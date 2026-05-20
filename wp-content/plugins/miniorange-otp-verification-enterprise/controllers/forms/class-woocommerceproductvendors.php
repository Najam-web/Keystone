<?php


if (defined("\101\102\123\120\x41\124\110")) {
    goto kT;
}
exit;
kT:
use OTP\Handler\Forms\WooCommerceProductVendors;
$Ph = WooCommerceProductVendors::instance();
$Mw = (bool) $Ph->is_form_enabled() ? "\x63\150\145\143\x6b\x65\x64" : '';
$Kg = "\143\x68\x65\143\153\x65\144" === $Mw ? '' : "\150\x69\x64\x64\x65\x6e";
$ug = $Ph->get_otp_type_enabled();
$pf = (bool) $Ph->restrict_duplicates() ? "\x63\x68\x65\143\x6b\x65\x64" : '';
$g6 = $Ph->get_phone_html_tag();
$t3 = $Ph->get_email_html_tag();
$xI = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$au = $Ph->is_ajax_form();
$mf = $au ? "\x63\150\145\143\153\145\144" : '';
$Sf = $Ph->get_button_text();
require_once MOV_DIR . "\166\x69\x65\x77\163\57\x66\157\162\x6d\163\x2f\155\x6f\167\157\x6f\143\x6f\x6d\155\145\162\143\x65\x70\162\x6f\144\165\x63\x74\x76\x65\156\x64\157\162\x73\56\160\150\160";
get_plugin_form_link($Ph->get_form_documents());
