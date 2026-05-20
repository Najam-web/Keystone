<?php


if (defined("\101\102\x53\120\101\x54\110")) {
    goto tg;
}
exit;
tg:
use OTP\Handler\Forms\ForminatorForm;
$Ph = ForminatorForm::instance();
$h4 = (bool) $Ph->is_form_enabled() ? "\143\150\145\x63\153\145\x64" : '';
$aK = "\x63\150\145\x63\153\x65\144" === $h4 ? '' : "\x68\x69\144\144\145\156";
$wB = $Ph->get_otp_type_enabled();
$my = $Ph->get_form_details();
$WE = admin_url() . "\x61\x64\155\x69\156\56\160\150\x70\77\x70\x61\x67\145\x3d\x66\x6f\x72\x6d\x69\156\x61\x74\157\x72\x2d\x63\x66\157\162\155";
$sf = $Ph->get_button_text();
$hA = $Ph->get_phone_html_tag();
$z2 = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\x65\x77\163\x2f\146\x6f\162\155\x73\57\x66\x6f\x72\x6d\x69\156\141\164\x6f\162\146\157\162\155\x2e\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
