<?php


if (defined("\x41\102\123\120\x41\x54\x48")) {
    goto dd;
}
exit;
dd:
use OTP\Handler\Forms\MoFluentConversationForm;
$Ph = MoFluentConversationForm::instance();
$Ea = (bool) $Ph->is_form_enabled() ? "\x63\x68\x65\x63\153\x65\144" : '';
$wq = $Ph->get_otp_type_enabled();
$V3 = $Ph->get_form_details();
$R7 = admin_url() . "\141\144\155\x69\156\x2e\160\150\x70\77\160\x61\147\x65\75\x66\154\165\x65\156\164\137\x66\x6f\162\155\163";
$jb = $Ph->get_phone_html_tag();
$Ok = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\145\167\163\57\146\x6f\162\x6d\163\x2f\x6d\x6f\146\x6c\x75\x65\x6e\164\143\x6f\156\x76\145\x72\163\141\164\151\157\156\x66\157\x72\x6d\56\160\150\160";
get_plugin_form_link($Ph->get_form_documents());
