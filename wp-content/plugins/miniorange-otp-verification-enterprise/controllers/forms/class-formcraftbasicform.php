<?php


if (defined("\101\x42\123\x50\101\124\110")) {
    goto qC;
}
exit;
qC:
use OTP\Handler\Forms\FormCraftBasicForm;
$Ph = FormCraftBasicForm::instance();
$ju = $Ph->is_form_enabled() ? "\x63\150\x65\143\x6b\145\x64" : '';
$Eb = "\x63\150\x65\143\153\x65\144" === $ju ? '' : "\x68\151\x64\x64\x65\x6e";
$wZ = $Ph->get_otp_type_enabled();
$rr = admin_url() . "\x61\144\155\151\x6e\56\x70\150\160\x3f\x70\141\x67\x65\75\146\x6f\x72\155\x63\x72\141\146\164\x5f\x62\141\163\x69\x63\137\144\141\163\x68\142\x6f\141\x72\x64";
$OK = $Ph->get_form_details();
$vv = $Ph->get_phone_html_tag();
$Gz = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\145\x77\x73\57\146\157\162\155\163\x2f\x6d\157\146\x6f\x72\x6d\x63\162\141\146\164\x62\141\x73\151\143\146\157\162\x6d\x2e\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
