<?php


if (defined("\101\x42\x53\x50\101\x54\x48")) {
    goto LM;
}
exit;
LM:
use OTP\Handler\Forms\WordPressComments;
$Ph = WordPressComments::instance();
$v5 = (bool) $Ph->is_form_enabled() ? "\143\150\x65\x63\x6b\145\x64" : '';
$Lb = "\143\x68\x65\143\153\x65\x64" === $v5 ? '' : "\x68\x69\144\x64\145\156";
$AC = $Ph->get_otp_type_enabled();
$oe = $Ph->bypass_for_logged_in_users() ? "\x63\150\145\143\153\145\x64" : '';
$qx = $Ph->get_phone_html_tag();
$FV = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\x65\167\x73\x2f\x66\x6f\162\155\x73\x2f\x6d\x6f\167\x6f\162\144\x70\x72\x65\163\x73\x63\157\155\155\145\156\x74\x73\56\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
