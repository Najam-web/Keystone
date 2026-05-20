<?php


if (defined("\101\102\123\x50\x41\x54\110")) {
    goto rb;
}
exit;
rb:
use OTP\Handler\Forms\MoElementorPro;
$Ph = MoElementorPro::instance();
$XF = (bool) $Ph->is_form_enabled() ? "\x63\150\145\x63\153\x65\x64" : '';
$iW = "\x63\x68\x65\143\153\145\144" === $XF ? '' : "\150\151\x64\x64\x65\x6e";
$bu = $Ph->get_otp_type_enabled();
$vr = $Ph->get_form_details();
$IO = admin_url() . "\141\x64\155\x69\x6e\x2e\x70\150\x70\77\x70\141\x67\x65\x3d\167\160\146\157\x72\155\x73\x2d\157\x76\x65\x72\166\x69\x65\x77";
$Ho = $Ph->get_button_text();
$OQ = $Ph->get_enter_otp_field_text();
$Gd = $Ph->get_verify_button_text();
$L0 = $Ph->get_phone_html_tag();
$eI = $Ph->get_email_html_tag();
$Bh = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\145\x77\x73\x2f\146\157\162\x6d\163\57\155\157\x65\x6c\145\x6d\145\156\x74\157\162\x70\x72\157\56\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
