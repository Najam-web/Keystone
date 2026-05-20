<?php


if (defined("\x41\102\x53\x50\101\x54\x48")) {
    goto pu;
}
exit;
pu:
use OTP\Handler\Forms\RealesWPTheme;
$Ph = RealesWPTheme::instance();
$BX = $Ph->is_form_enabled() ? "\143\150\x65\x63\153\145\x64" : '';
$C8 = "\143\150\x65\143\153\145\144" === $BX ? '' : "\150\151\144\144\x65\156";
$B1 = $Ph->get_otp_type_enabled();
$zA = $Ph->get_phone_html_tag();
$tW = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\151\x65\x77\163\57\146\x6f\162\x6d\163\x2f\155\x6f\x72\145\141\x6c\x65\163\167\x70\164\x68\x65\x6d\145\x2e\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
