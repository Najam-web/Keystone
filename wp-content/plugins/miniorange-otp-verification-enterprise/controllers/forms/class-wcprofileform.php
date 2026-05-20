<?php


if (defined("\101\102\x53\x50\101\124\110")) {
    goto KM;
}
exit;
KM:
use OTP\Handler\Forms\WcProfileForm;
$Ph = WcProfileForm::instance();
$WD = $Ph->is_form_enabled() ? "\x63\150\x65\143\x6b\x65\x64" : '';
$uc = "\143\x68\x65\x63\153\x65\144" === $WD ? '' : "\150\151\x64\x64\145\156";
$tQ = $Ph->get_otp_type_enabled();
$WP = $Ph->get_phone_key_details();
$gf = admin_url() . "\155\x79\x2d\x61\x63\143\x6f\x75\156\x74\57\145\144\x69\164\55\141\143\x63\157\165\x6e\x74\x2f";
$K1 = $Ph->get_phone_html_tag();
$dh = $Ph->get_email_html_tag();
$gh = $Ph->restrict_duplicates() ? "\x63\x68\x65\143\153\145\x64" : '';
$TU = $Ph->get_form_name();
$Q5 = $Ph->get_button_text();
require_once MOV_DIR . "\x76\x69\145\x77\163\57\146\x6f\162\x6d\x73\57\155\157\167\143\x70\x72\x6f\x66\151\154\x65\x66\157\x72\x6d\56\x70\150\160";
get_plugin_form_link($Ph->get_form_documents());
