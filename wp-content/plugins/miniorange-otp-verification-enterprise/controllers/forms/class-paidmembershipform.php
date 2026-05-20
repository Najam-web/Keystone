<?php


if (defined("\x41\x42\x53\120\x41\x54\x48")) {
    goto Vc;
}
exit;
Vc:
use OTP\Handler\Forms\PaidMembershipForm;
$Ph = PaidMembershipForm::instance();
$xG = $Ph->is_form_enabled() ? "\143\x68\x65\143\x6b\x65\x64" : '';
$VC = "\x63\x68\x65\x63\x6b\145\x64" === $xG ? '' : "\x68\151\x64\x64\145\156";
$o2 = $Ph->get_otp_type_enabled();
$QJ = $Ph->get_phone_html_tag();
$N0 = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$Pb = (bool) $Ph->restrict_duplicates() ? "\143\x68\x65\x63\153\x65\x64" : '';
require_once MOV_DIR . "\x76\x69\x65\167\163\57\x66\x6f\162\x6d\163\x2f\155\x6f\160\141\x69\x64\155\x65\x6d\x62\145\x72\163\x68\x69\x70\146\157\x72\x6d\56\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
