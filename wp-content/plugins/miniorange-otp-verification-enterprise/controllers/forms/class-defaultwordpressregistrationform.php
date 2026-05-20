<?php


if (defined("\101\102\x53\120\x41\x54\110")) {
    goto nw;
}
exit;
nw:
use OTP\Handler\Forms\DefaultWordPressRegistrationForm;
$Ph = DefaultWordPressRegistrationForm::instance();
$bK = (bool) $Ph->is_form_enabled() ? "\143\150\145\x63\x6b\145\x64" : '';
$Ot = "\x63\x68\145\x63\153\x65\144" === $bK ? '' : "\163\164\x79\154\x65\75\x64\151\x73\x70\x6c\141\171\72\x6e\157\x6e\x65";
$lG = $Ph->get_otp_type_enabled();
$oy = (bool) $Ph->restrict_duplicates() ? "\143\x68\145\x63\x6b\145\x64" : '';
$U2 = $Ph->get_phone_html_tag();
$iz = $Ph->get_email_html_tag();
$vN = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$XG = $Ph->disable_auto_activation() ? '' : "\143\x68\x65\x63\153\145\x64";
require_once MOV_DIR . "\x76\x69\145\167\163\57\146\x6f\x72\155\x73\57\155\x6f\x64\145\x66\x61\165\154\x74\x77\x6f\162\144\160\x72\x65\163\163\x72\145\x67\151\163\164\x72\141\x74\x69\x6f\156\x66\x6f\x72\155\56\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
