<?php


if (defined("\x41\102\x53\120\101\124\x48")) {
    goto Gb;
}
exit;
Gb:
use OTP\Handler\Forms\MoUMPasswordReset;
$Ph = MoUMPasswordReset::instance();
$sJ = $Ph->is_form_enabled() ? "\x63\x68\x65\143\x6b\x65\x64" : '';
$wa = "\x63\x68\x65\143\153\x65\144" === $sJ ? '' : "\163\x74\171\154\x65\75\144\151\x73\160\x6c\x61\x79\72\x6e\x6f\x6e\x65";
$Wj = $Ph->get_otp_type_enabled();
$Mo = $Ph->get_email_html_tag();
$hi = $Ph->get_phone_html_tag();
$CK = $Ph->get_phone_key_details();
$Hu = $Ph->getIsOnlyPhoneReset() ? "\x63\x68\x65\143\153\145\x64" : '';
$TU = $Ph->get_form_name();
$x2 = $Ph->get_button_text();
require_once MOV_DIR . "\x76\x69\x65\167\x73\57\x66\157\x72\155\163\57\x6d\157\165\x6d\x70\x61\163\163\167\x6f\162\x64\162\145\163\145\x74\56\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
