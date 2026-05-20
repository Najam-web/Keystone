<?php


if (defined("\101\102\x53\x50\101\124\x48")) {
    goto Yi;
}
exit;
Yi:
use OTP\Handler\Forms\FluentForm;
$Ph = FluentForm::instance();
$jn = (bool) $Ph->is_form_enabled() ? "\143\x68\145\x63\x6b\x65\x64" : '';
$ZE = "\143\x68\145\143\153\x65\144" === $jn ? '' : "\163\164\x79\x6c\145\75\x64\x69\163\160\x6c\141\x79\x3a\156\157\x6e\145\x3b";
$mU = $Ph->get_otp_type_enabled();
$Ud = $Ph->get_form_details();
$tq = admin_url() . "\x61\x64\x6d\151\x6e\x2e\x70\150\160\x3f\x70\141\x67\145\75\146\154\165\145\x6e\x74\x5f\x66\x6f\x72\x6d\x73";
$nQ = $Ph->get_phone_html_tag();
$Jt = $Ph->get_email_html_tag();
$mY = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\145\x77\x73\57\x66\157\162\x6d\163\57\146\x6c\165\145\x6e\164\146\157\x72\x6d\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
