<?php


if (defined("\101\102\x53\x50\x41\124\x48")) {
    goto hJ;
}
exit;
hJ:
use OTP\Handler\Forms\FormCraftPremiumForm;
$Ph = FormCraftPremiumForm::instance();
$rh = $Ph->is_form_enabled() ? "\143\150\x65\x63\153\x65\x64" : '';
$rG = "\x63\x68\145\143\153\145\x64" === $rh ? '' : "\150\151\x64\x64\145\x6e";
$uJ = $Ph->get_otp_type_enabled();
$j6 = admin_url() . "\141\144\155\x69\x6e\x2e\160\150\x70\x3f\160\141\147\x65\75\x66\x6f\x72\155\x63\x72\141\x66\164\55\x64\x61\x73\150\142\157\141\162\144";
$eY = $Ph->get_form_details();
$CE = $Ph->get_phone_html_tag();
$er = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\151\145\x77\163\x2f\x66\x6f\x72\x6d\163\57\155\x6f\x66\157\x72\155\143\162\141\146\164\x70\162\x65\155\x69\165\155\146\x6f\x72\x6d\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
