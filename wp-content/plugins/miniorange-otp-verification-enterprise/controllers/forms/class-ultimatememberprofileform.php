<?php


if (defined("\x41\102\123\x50\x41\x54\x48")) {
    goto ux;
}
exit;
ux:
use OTP\Handler\Forms\UltimateMemberProfileForm;
$Ph = UltimateMemberProfileForm::instance();
$KJ = $Ph->is_form_enabled() ? "\x63\150\x65\143\x6b\x65\144" : '';
$Gp = "\143\150\x65\143\153\145\x64" === $KJ ? '' : "\150\x69\144\144\x65\156";
$sI = $Ph->get_otp_type_enabled();
$bQ = $Ph->get_phone_key_details();
$jF = admin_url() . "\x65\144\x69\164\56\x70\150\160\77\x70\x6f\163\164\137\x74\x79\160\145\x3d\x75\155\x5f\x66\157\x72\x6d";
$h5 = $Ph->get_phone_html_tag();
$M3 = $Ph->get_email_html_tag();
$Rt = $Ph->get_both_html_tag();
$oT = $Ph->restrict_duplicates() ? "\x63\150\145\143\x6b\x65\144" : '';
$TU = $Ph->get_form_name();
$k1 = $Ph->get_button_text();
require_once MOV_DIR . "\x76\x69\145\167\x73\x2f\146\x6f\162\155\163\57\x6d\x6f\x75\154\x74\151\155\x61\x74\145\155\x65\x6d\142\145\162\160\x72\x6f\146\151\154\x65\x66\157\x72\x6d\x2e\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
