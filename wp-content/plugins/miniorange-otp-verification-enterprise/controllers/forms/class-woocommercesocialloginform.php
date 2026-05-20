<?php


if (defined("\101\x42\x53\x50\x41\124\110")) {
    goto gI;
}
exit;
gI:
use OTP\Handler\Forms\WooCommerceSocialLoginForm;
$Ph = WooCommerceSocialLoginForm::instance();
$Sz = (bool) $Ph->is_form_enabled() ? "\x63\150\145\x63\x6b\145\144" : '';
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\x69\x65\167\x73\57\x66\157\162\x6d\163\57\155\157\167\x6f\157\143\x6f\x6d\155\145\162\x63\145\163\x6f\x63\151\141\x6c\x6c\157\x67\x69\x6e\146\x6f\162\x6d\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
