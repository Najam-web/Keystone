<?php


if (defined("\x41\102\x53\120\x41\x54\110")) {
    goto Ks;
}
exit;
Ks:
use OTP\Handler\Forms\WpMemberForm;
$Ph = WpMemberForm::instance();
$iX = (bool) $Ph->is_form_enabled() ? "\x63\x68\x65\x63\153\x65\x64" : '';
$su = "\x63\150\145\x63\153\145\x64" === $iX ? '' : "\x68\151\x64\144\145\156";
$jI = $Ph->get_otp_type_enabled();
$jf = admin_url() . "\141\x64\x6d\151\156\56\160\x68\x70\x3f\160\141\x67\145\x3d\167\160\155\x65\155\x2d\163\145\164\x74\151\x6e\x67\163\46\164\141\142\x3d\x66\151\145\x6c\x64\163";
$ix = $Ph->get_phone_html_tag();
$as = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$A9 = $Ph->get_phone_key_details();
require_once MOV_DIR . "\x76\x69\145\167\163\x2f\146\157\162\155\163\x2f\x6d\x6f\x77\160\x6d\145\155\142\145\162\x66\x6f\162\x6d\x2e\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
