<?php


if (defined("\101\102\x53\x50\x41\124\x48")) {
    goto DM;
}
exit;
DM:
use OTP\Handler\Forms\WpEmemberForm;
$Ph = WpEmemberForm::instance();
$Kn = $Ph->is_form_enabled() ? "\143\x68\x65\143\x6b\145\x64" : '';
$Ly = "\x63\150\x65\x63\x6b\145\x64" === $Kn ? '' : "\x68\151\x64\x64\x65\156";
$dW = $Ph->get_otp_type_enabled();
$dt = admin_url() . "\x61\144\x6d\151\x6e\56\160\150\160\77\160\x61\147\x65\75\145\x4d\x65\x6d\142\145\x72\x5f\x73\145\x74\x74\x69\x6e\x67\163\137\x6d\145\x6e\165\x26\164\x61\x62\75\x34";
$Er = $Ph->get_phone_html_tag();
$zc = $Ph->get_email_html_tag();
$lt = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\x65\x77\163\x2f\146\x6f\162\x6d\163\x2f\x6d\157\167\160\x65\x6d\145\x6d\x62\145\x72\146\157\162\155\56\160\x68\160";
get_plugin_form_link($Ph->get_form_documents());
