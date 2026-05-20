<?php


if (defined("\x41\102\x53\120\x41\124\x48")) {
    goto KQ;
}
exit;
KQ:
use OTP\Handler\Forms\MultiSiteFormRegistration;
$Ph = MultiSiteFormRegistration::instance();
$Z2 = $Ph->is_form_enabled() ? "\x63\150\145\143\153\145\144" : '';
$Y_ = "\x63\150\x65\x63\153\x65\144" === $Z2 ? '' : "\x68\x69\144\144\145\x6e";
$lA = $Ph->get_otp_type_enabled();
$tM = $Ph->get_phone_html_tag();
$ff = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\151\x65\x77\163\x2f\146\157\x72\x6d\x73\57\x6d\x6f\155\x75\154\164\151\x73\x69\x74\145\x66\157\x72\155\162\145\147\151\x73\164\x72\141\164\151\x6f\x6e\x2e\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
