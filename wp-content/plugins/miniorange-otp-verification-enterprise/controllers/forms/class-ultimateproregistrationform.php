<?php


if (defined("\x41\x42\123\x50\x41\124\x48")) {
    goto i_;
}
exit;
i_:
use OTP\Handler\Forms\UltimateProRegistrationForm;
$Ph = UltimateProRegistrationForm::instance();
$zH = (bool) $Ph->is_form_enabled() ? "\x63\x68\x65\143\153\x65\144" : '';
$lL = "\x63\150\x65\x63\153\x65\144" === $zH ? '' : "\x68\151\x64\x64\x65\x6e";
$jw = $Ph->get_otp_type_enabled();
$oi = admin_url() . "\141\144\x6d\151\x6e\56\160\150\x70\x3f\x70\141\147\145\75\151\150\x63\137\x6d\141\156\x61\147\x65\46\x74\x61\x62\75\162\x65\x67\151\x73\x74\145\x72\46\163\165\142\164\x61\x62\x3d\143\165\x73\x74\157\x6d\137\x66\x69\145\154\144\163";
$ba = $Ph->get_phone_html_tag();
$Iq = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\151\145\167\x73\57\x66\157\x72\155\x73\57\155\x6f\x75\154\x74\x69\155\141\x74\145\160\x72\x6f\162\x65\x67\151\x73\x74\x72\x61\x74\x69\x6f\x6e\x66\x6f\162\155\x2e\160\150\x70";
get_plugin_form_link($Ph->get_form_documents());
