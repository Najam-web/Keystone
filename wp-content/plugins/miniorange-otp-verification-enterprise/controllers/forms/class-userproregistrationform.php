<?php


if (defined("\x41\102\123\120\x41\124\110")) {
    goto xL;
}
exit;
xL:
use OTP\Handler\Forms\UserProRegistrationForm;
$Ph = UserProRegistrationForm::instance();
$sE = $Ph->is_form_enabled() ? "\143\150\145\143\153\145\144" : '';
$Wp = "\143\150\145\143\x6b\145\x64" === $sE ? '' : "\150\x69\x64\144\x65\156";
$wC = $Ph->get_otp_type_enabled();
$Cg = admin_url() . "\x61\144\155\151\x6e\x2e\x70\x68\x70\x3f\160\141\x67\145\x3d\165\163\x65\162\x70\x72\157\x26\164\x61\142\75\146\x69\145\x6c\x64\x73";
$W4 = $Ph->disable_auto_activation() ? "\143\x68\145\x63\153\x65\x64" : '';
$Dt = $Ph->get_phone_html_tag();
$Js = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\151\x65\x77\163\x2f\x66\x6f\x72\x6d\x73\57\155\157\x75\x73\145\x72\160\x72\157\162\145\x67\151\163\x74\162\x61\x74\x69\157\156\x66\157\162\155\x2e\160\150\x70";
get_plugin_form_link($Ph->get_form_documents());
