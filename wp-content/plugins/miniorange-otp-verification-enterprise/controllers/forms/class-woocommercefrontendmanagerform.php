<?php


if (defined("\101\102\123\120\101\124\110")) {
    goto DF;
}
exit;
DF:
use OTP\Handler\Forms\WooCommerceFrontendManagerForm;
$Ph = WooCommerceFrontendManagerForm::instance();
$a0 = (bool) $Ph->is_form_enabled() ? "\143\150\x65\143\x6b\x65\144" : '';
$by = "\x63\x68\145\143\153\x65\x64" === $a0 ? '' : "\150\151\144\x64\145\156";
$X7 = $Ph->get_otp_type_enabled();
$Rd = $Ph->get_form_details();
$sf = $Ph->get_button_text();
$v1 = $Ph->get_phone_html_tag();
$Ow = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$dm = $Ph->restrict_duplicates() ? "\143\150\x65\143\153\145\x64" : '';
require_once MOV_DIR . "\166\x69\145\x77\x73\x2f\x66\x6f\x72\155\x73\57\x77\x6f\157\x63\157\x6d\x6d\x65\x72\143\145\x66\x72\x6f\156\x74\145\156\144\x6d\x61\x6e\x61\147\145\162\146\157\x72\x6d\x2e\160\150\160";
get_plugin_form_link($Ph->get_form_documents());
