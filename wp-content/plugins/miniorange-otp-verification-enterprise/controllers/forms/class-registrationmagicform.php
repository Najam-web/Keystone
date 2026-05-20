<?php


if (defined("\101\102\x53\x50\x41\124\110")) {
    goto JD;
}
exit;
JD:
use OTP\Handler\Forms\RegistrationMagicForm;
$Ph = RegistrationMagicForm::instance();
$FG = $Ph->is_form_enabled() ? "\x63\x68\145\x63\153\145\x64" : '';
$W1 = "\143\x68\145\x63\x6b\x65\144" === $FG ? '' : "\x68\x69\144\144\145\156";
$SY = $Ph->get_otp_type_enabled();
$l6 = admin_url() . "\141\144\155\x69\156\56\160\150\x70\77\160\141\x67\x65\75\x72\x6d\137\x66\157\x72\155\137\155\x61\156\x61\147\145";
$e8 = $Ph->get_form_details();
$Nl = $Ph->get_phone_html_tag();
$iP = $Ph->get_email_html_tag();
$fx = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$dm = $Ph->restrict_duplicates() ? "\x63\150\145\x63\153\x65\144" : '';
require_once MOV_DIR . "\166\x69\145\x77\163\57\146\157\x72\155\x73\x2f\x6d\157\x72\x65\147\x69\x73\164\x72\x61\x74\x69\157\x6e\x6d\x61\x67\151\x63\x66\x6f\x72\x6d\x2e\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
