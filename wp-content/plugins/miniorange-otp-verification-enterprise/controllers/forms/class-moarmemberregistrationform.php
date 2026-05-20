<?php


if (defined("\x41\102\123\x50\x41\124\x48")) {
    goto LS;
}
exit;
LS:
use OTP\Handler\Forms\MoARMemberRegistrationForm;
$Ph = MoARMemberRegistrationForm::instance();
$Ut = (bool) $Ph->is_form_enabled() ? "\143\x68\x65\x63\153\145\144" : '';
$HY = "\143\150\145\x63\153\x65\144" === $Ut ? '' : "\163\x74\171\154\x65\x3d\42\144\x69\163\x70\x6c\x61\171\x3a\x6e\157\x6e\x65\x3b\42";
$s2 = $Ph->get_otp_type_enabled();
$tz = $Ph->get_form_details();
$Om = admin_url() . "\141\x64\155\151\156\x2e\160\x68\x70\77\x70\x61\x67\145\x3d\141\162\155\x5f\x6d\141\x6e\141\147\145\137\146\157\x72\x6d\x73";
$sf = $Ph->get_button_text();
$oI = $Ph->get_phone_html_Tag();
$qR = $Ph->get_email_html_Tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\151\145\167\163\57\x66\x6f\162\x6d\x73\x2f\155\157\141\x72\155\x65\x6d\142\x65\x72\162\x65\x67\x69\x73\x74\162\x61\164\151\157\156\146\157\x72\x6d\56\160\x68\160";
get_plugin_form_link($Ph->get_form_documents());
