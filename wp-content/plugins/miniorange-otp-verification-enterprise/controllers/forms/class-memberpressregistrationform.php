<?php


if (defined("\101\102\123\x50\x41\124\110")) {
    goto cT;
}
exit;
cT:
use OTP\Handler\Forms\MemberPressRegistrationForm;
$Ph = MemberPressRegistrationForm::instance();
$Pj = $Ph->is_form_enabled() ? "\143\x68\145\143\x6b\145\x64" : '';
$ZZ = "\143\x68\145\143\153\145\144" === $Pj ? '' : "\x68\x69\144\144\145\156";
$vE = $Ph->get_otp_type_enabled();
$k0 = $Ph->get_phone_key_details();
$hj = admin_url() . "\141\x64\x6d\151\x6e\x2e\x70\x68\160\x3f\160\141\147\x65\x3d\x6d\x65\x6d\x62\x65\x72\160\x72\145\x73\163\x2d\157\x70\x74\151\157\156\163\43\x6d\145\x70\162\55\x66\151\145\154\x64\163";
$OC = $Ph->get_phone_html_tag();
$Uz = $Ph->get_email_html_tag();
$Ab = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$Fh = $Ph->bypass_for_logged_in_users() ? "\143\150\145\143\x6b\145\x64" : '';
require_once MOV_DIR . "\x76\151\x65\x77\x73\57\146\x6f\x72\x6d\x73\x2f\x6d\x6f\x6d\x65\155\142\x65\x72\160\x72\145\x73\163\x72\145\147\151\x73\x74\162\141\x74\151\157\156\146\x6f\x72\155\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
