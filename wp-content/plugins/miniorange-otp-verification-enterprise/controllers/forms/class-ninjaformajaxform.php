<?php


if (defined("\x41\x42\123\x50\101\x54\x48")) {
    goto gO;
}
exit;
gO:
use OTP\Handler\Forms\NinjaFormAjaxForm;
$Ph = NinjaFormAjaxForm::instance();
$m5 = $Ph->is_form_enabled() ? "\x63\x68\x65\143\x6b\x65\144" : '';
$eH = "\x63\x68\145\143\153\x65\144" === $m5 ? '' : "\163\164\171\154\145\x3d\144\151\x73\x70\154\x61\x79\x3a\x6e\157\x6e\x65";
$Rw = $Ph->get_otp_type_enabled();
$qv = admin_url() . "\x61\x64\x6d\x69\156\56\160\x68\x70\77\160\x61\147\145\75\x6e\x69\156\x6a\141\55\146\x6f\x72\155\x73";
$tn = $Ph->get_form_details();
$fr = $Ph->get_phone_html_tag();
$cl = $Ph->get_email_html_tag();
$sf = $Ph->get_button_text();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\145\167\x73\x2f\146\x6f\x72\155\163\x2f\155\x6f\x6e\x69\156\152\x61\x66\x6f\x72\155\141\152\x61\x78\146\157\x72\155\x2e\160\150\160";
get_plugin_form_link($Ph->get_form_documents());
