<?php


if (defined("\101\x42\x53\x50\x41\124\110")) {
    goto BF;
}
exit;
BF:
use OTP\Handler\Forms\VisualFormBuilder;
$Ph = VisualFormBuilder::instance();
$QV = $Ph->is_form_enabled() ? "\x63\150\x65\x63\x6b\145\x64" : '';
$Ko = "\x63\150\x65\143\153\x65\x64" === $QV ? '' : "\150\151\x64\144\x65\x6e";
$q5 = $Ph->get_otp_type_enabled();
$eK = admin_url() . "\x61\x64\x6d\x69\156\x2e\160\150\160\x3f\x70\x61\x67\x65\75\166\x69\x73\165\141\x6c\x2d\x66\x6f\x72\155\x2d\x62\165\151\154\144\x65\162";
$tO = $Ph->get_form_details();
$ux = $Ph->get_phone_html_tag();
$y1 = $Ph->get_email_html_tag();
$sf = $Ph->get_button_text();
$TU = $Ph->get_form_name();
$OQ = $Ph->get_enter_otp_field_text();
require_once MOV_DIR . "\166\x69\145\167\163\57\x66\157\162\x6d\163\x2f\155\157\x76\x69\163\165\x61\x6c\x66\x6f\x72\x6d\142\165\151\x6c\x64\145\x72\x2e\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
