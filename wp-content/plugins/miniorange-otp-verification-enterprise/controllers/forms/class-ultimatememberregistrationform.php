<?php


if (defined("\101\x42\x53\120\101\124\110")) {
    goto sD;
}
exit;
sD:
use OTP\Handler\Forms\UltimateMemberRegistrationForm;
$Ph = UltimateMemberRegistrationForm::instance();
$A2 = $Ph->is_form_enabled() ? "\x63\150\145\143\153\145\144" : '';
$xN = "\143\150\x65\143\x6b\x65\x64" === $A2 ? '' : "\163\x74\171\154\145\75\x64\x69\x73\160\x6c\x61\171\72\156\x6f\x6e\145";
$dJ = $Ph->get_otp_type_enabled();
$aa = admin_url() . "\145\x64\151\164\x2e\x70\x68\160\x3f\x70\157\x73\164\x5f\164\171\x70\x65\75\x75\155\137\x66\x6f\x72\x6d";
$dD = $Ph->get_phone_html_tag();
$UR = $Ph->get_email_html_tag();
$cG = $Ph->get_both_html_tag();
$nk = $Ph->restrict_duplicates() ? "\143\150\x65\x63\153\x65\144" : '';
$TU = $Ph->get_form_name();
$Ae = $Ph->get_button_text();
$au = $Ph->is_ajax_form();
$mf = $au ? "\143\x68\145\143\153\145\x64" : '';
$at = $Ph->get_verify_field_key();
$Jb = $Ph->get_phone_key_details();
require_once MOV_DIR . "\x76\x69\x65\x77\163\x2f\146\x6f\162\x6d\163\x2f\155\x6f\165\x6c\x74\151\155\141\164\145\x6d\145\x6d\x62\145\162\x72\145\x67\x69\163\164\162\x61\164\151\x6f\156\146\x6f\162\155\x2e\160\150\160";
get_plugin_form_link($Ph->get_form_documents());
