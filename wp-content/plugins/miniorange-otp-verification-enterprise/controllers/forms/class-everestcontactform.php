<?php


if (defined("\101\x42\x53\120\x41\124\x48")) {
    goto ak;
}
exit;
ak:
use OTP\Handler\Forms\EverestContactForm;
$Ph = EverestContactForm::instance();
$sU = (bool) $Ph->is_form_enabled() ? "\143\150\145\x63\153\145\x64" : '';
$y0 = "\x63\150\x65\143\153\x65\144" === $sU ? '' : "\x68\151\144\144\145\x6e";
$fd = $Ph->get_otp_type_enabled();
$fk = $Ph->get_form_details();
$Wn = admin_url() . "\x61\x64\155\151\156\56\160\x68\160\77\x70\x61\x67\145\x3d\x65\166\146\55\x62\x75\151\154\144\x65\162";
$sf = $Ph->get_button_text();
$ij = $Ph->get_phone_html_tag();
$K0 = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\145\167\163\x2f\146\157\x72\x6d\x73\x2f\x6d\x6f\145\166\x65\162\145\163\164\x63\157\x6e\x74\x61\143\x74\146\x6f\162\x6d\56\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
