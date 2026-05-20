<?php


if (defined("\101\102\123\120\x41\124\110")) {
    goto Dw;
}
exit;
Dw:
use OTP\Handler\Forms\MemberPressSingleCheckoutForm;
$Ph = MemberPressSingleCheckoutForm::instance();
$E3 = $Ph->is_form_enabled() ? "\x63\150\145\x63\x6b\145\x64" : '';
$mJ = "\143\x68\x65\143\153\145\144" === $E3 ? '' : "\163\x74\171\154\x65\75\x64\x69\x73\160\x6c\x61\171\72\x6e\157\x6e\x65";
$A3 = $Ph->get_otp_type_enabled();
$bs = $Ph->get_phone_key_details();
$y_ = admin_url() . "\x61\x64\155\151\x6e\x2e\160\150\x70\x3f\160\x61\x67\x65\75\155\145\155\142\x65\x72\160\x72\x65\x73\x73\55\157\x70\x74\151\x6f\156\163\x23\x6d\x65\160\162\55\146\x69\x65\x6c\x64\163";
$kv = $Ph->get_phone_html_tag();
$dC = $Ph->get_email_html_tag();
$ab = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$Sh = $Ph->bypass_for_logged_in_users() ? "\x63\x68\145\143\153\x65\x64" : '';
require_once MOV_DIR . "\x76\x69\x65\x77\x73\57\146\157\x72\155\x73\x2f\155\x6f\x6d\x65\x6d\x62\145\x72\x70\162\145\x73\163\163\x69\156\147\x6c\145\x63\x68\145\x63\153\157\165\164\146\x6f\162\155\x2e\160\150\x70";
get_plugin_form_link($Ph->get_form_documents());
