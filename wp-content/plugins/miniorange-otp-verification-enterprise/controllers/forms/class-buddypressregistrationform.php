<?php


if (defined("\x41\x42\123\120\x41\124\x48")) {
    goto Hj;
}
exit;
Hj:
use OTP\Handler\Forms\BuddyPressRegistrationForm;
$Ph = BuddyPressRegistrationForm::instance();
$D3 = $Ph->is_form_enabled() ? "\x63\150\x65\x63\x6b\145\144" : '';
$qa = "\143\x68\x65\x63\153\145\x64" === $D3 ? '' : "\x68\151\x64\144\x65\x6e";
$HR = $Ph->get_otp_type_enabled();
$iS = admin_url() . "\165\x73\145\162\x73\56\x70\150\x70\77\x70\141\x67\x65\x3d\142\160\55\160\162\157\146\x69\154\145\55\x73\145\x74\x75\160";
$v0 = $Ph->get_phone_key_details();
$GY = $Ph->disable_auto_activation() ? "\143\150\145\143\153\145\x64" : '';
$bO = $Ph->get_phone_html_tag();
$KA = $Ph->get_email_html_tag();
$HP = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$dm = $Ph->restrict_duplicates() ? "\x63\150\x65\143\153\x65\x64" : '';
require_once MOV_DIR . "\166\x69\145\x77\163\57\x66\157\162\155\x73\57\155\157\142\165\x64\x64\171\160\x72\145\x73\x73\x72\x65\147\x69\163\164\x72\141\164\151\157\156\x66\157\162\x6d\x2e\x70\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
