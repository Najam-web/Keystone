<?php


if (defined("\x41\102\123\120\101\x54\110")) {
    goto uz;
}
exit;
uz:
use OTP\Handler\Forms\Edumareg;
$Ph = Edumareg::instance();
$Fk = $Ph->is_form_enabled() ? "\143\150\x65\143\153\x65\144" : '';
$A5 = "\x63\x68\x65\x63\x6b\145\x64" === $Fk ? '' : "\x68\x69\144\x64\x65\x6e";
$wI = $Ph->get_otp_type_enabled();
$gj = $Ph->get_phone_html_tag();
$fB = $Ph->get_phone_key_details();
$sq = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$Oy = $Ph->restrict_duplicates() ? "\x63\x68\x65\143\153\x65\x64" : '';
require_once MOV_DIR . "\166\x69\145\x77\x73\x2f\146\157\x72\x6d\x73\57\x6d\x6f\145\144\x75\x6d\141\x72\145\147\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
