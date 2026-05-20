<?php


if (defined("\x41\x42\123\120\101\x54\110")) {
    goto lz;
}
exit;
lz:
use OTP\Handler\Forms\TutorLmsStudentReg;
use OTP\Helper\MoUtility;
$Ph = TutorLmsStudentReg::instance();
$GN = (bool) $Ph->is_form_enabled() ? "\143\x68\x65\x63\x6b\x65\x64" : '';
$P1 = "\143\x68\x65\143\153\145\x64" === $GN ? '' : "\x73\164\171\x6c\x65\75\144\151\163\160\x6c\x61\171\72\156\157\156\145";
$GX = (bool) $Ph->restrict_duplicates() ? "\x63\150\x65\x63\x6b\x65\144" : '';
$kb = $Ph->get_otp_type_enabled();
$m2 = $Ph->get_form_details();
$DS = admin_url() . "\x65\x64\x69\x74\56\160\x68\x70\77\x70\157\163\164\137\164\171\x70\145\75\160\141\147\145";
$Gs = $Ph->get_phone_html_tag();
$oa = $Ph->get_email_html_tag();
$Gf = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$au = $Ph->is_ajax_form();
$mf = $au ? "\x63\150\145\x63\x6b\145\144" : '';
$XW = $Ph->get_button_text();
require MOV_DIR . "\166\151\145\x77\x73\x2f\146\157\x72\155\x73\x2f\164\x75\164\157\x72\x6c\155\x73\x73\x74\x75\x64\x65\x6e\x74\x72\x65\x67\56\160\150\x70";
get_plugin_form_link($Ph->get_form_documents());
