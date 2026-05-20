<?php


if (defined("\101\102\x53\120\101\x54\x48")) {
    goto z6;
}
exit;
z6:
use OTP\Handler\Forms\JetEngineForm;
$Ph = JetEngineForm::instance();
$R8 = (bool) $Ph->is_form_enabled() ? "\143\150\145\143\153\x65\144" : '';
$cB = "\x63\150\145\143\153\145\x64" === $R8 ? '' : "\150\x69\144\144\145\156";
$P5 = $Ph->get_otp_type_enabled();
$le = $Ph->get_form_details();
$KQ = admin_url() . "\x65\144\x69\x74\x2e\x70\x68\x70\x3f\160\157\x73\164\x5f\164\x79\160\x65\75\x6a\x65\x74\x2d\x65\x6e\147\151\156\145\55\x62\157\x6f\153\151\156\147";
$sf = $Ph->get_button_text();
$Qa = $Ph->get_phone_html_tag();
$Su = $Ph->get_email_html_tag();
$Z9 = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\145\167\163\57\146\x6f\162\155\163\57\152\x65\x74\145\x6e\x67\x69\156\145\146\x6f\x72\x6d\x2e\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
