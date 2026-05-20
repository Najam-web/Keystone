<?php


if (defined("\x41\102\123\x50\101\124\110")) {
    goto xt;
}
exit;
xt:
use OTP\Handler\Forms\MoWSForms;
$Ph = MoWSForms::instance();
$AU = (bool) $Ph->is_form_enabled() ? "\143\150\145\143\x6b\145\144" : '';
$hh = "\x63\150\145\x63\x6b\x65\x64" === $AU ? '' : "\x73\x74\x79\154\x65\75\x22\144\151\163\160\154\141\x79\x3a\156\157\156\x65\x3b\x22";
$G0 = $Ph->get_otp_type_enabled();
$xi = $Ph->get_form_details();
$UM = admin_url() . "\141\144\155\151\156\56\x70\150\x70\77\x70\141\147\145\75\167\x73\55\146\157\x72\155";
$H9 = $Ph->get_phone_html_tag();
$mR = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$sf = $Ph->get_button_text();
require_once MOV_DIR . "\x76\151\145\x77\x73\x2f\x66\157\162\x6d\x73\57\x6d\157\x77\163\146\157\x72\x6d\x73\x2e\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
