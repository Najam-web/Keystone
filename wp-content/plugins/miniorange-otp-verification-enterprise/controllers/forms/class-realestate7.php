<?php


if (defined("\101\102\123\120\101\124\x48")) {
    goto xU;
}
exit;
xU:
use OTP\Handler\Forms\RealEstate7;
$Ph = RealEstate7::instance();
$wt = $Ph->is_form_enabled() ? "\143\x68\x65\x63\x6b\x65\x64" : '';
$X0 = "\143\x68\x65\143\x6b\145\x64" === $wt ? '' : "\x68\151\144\x64\145\156";
$dL = $Ph->get_otp_type_enabled();
$tg = $Ph->get_phone_html_tag();
$PE = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$Gd = $Ph->get_verify_button_text();
require_once MOV_DIR . "\166\151\145\167\x73\x2f\x66\x6f\162\155\x73\57\155\x6f\162\x65\x61\x6c\x65\163\x74\x61\164\x65\67\x2e\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
