<?php


if (defined("\x41\x42\x53\x50\x41\x54\110")) {
    goto vL;
}
exit;
vL:
use OTP\Handler\Forms\MoWPUserManagerForm;
$Ph = MoWPUserManagerForm::instance();
$bD = (bool) $Ph->is_form_enabled() ? "\143\x68\145\x63\x6b\145\144" : '';
$vC = "\143\x68\x65\143\153\x65\144" === $bD ? '' : "\x68\151\x64\x64\x65\x6e";
$dz = $Ph->get_otp_type_enabled();
$ZC = admin_url() . "\x61\x64\155\151\x6e\x2e\x70\x68\160\x3f\160\141\147\145\75\167\x70\x75\155\x2d\x72\145\x67\x69\163\164\x72\141\164\151\x6f\156\55\146\157\x72\x6d\x73\43\57";
$dV = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\151\145\x77\x73\57\146\x6f\x72\x6d\163\57\x6d\x6f\167\160\x75\x73\x65\x72\155\141\x6e\x61\147\145\x72\146\x6f\162\x6d\56\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
