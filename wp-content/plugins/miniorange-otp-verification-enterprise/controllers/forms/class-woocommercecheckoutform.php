<?php


if (defined("\x41\102\123\x50\x41\x54\110")) {
    goto sS;
}
exit;
sS:
use OTP\Handler\Forms\WooCommerceCheckOutForm;
use OTP\Handler\Forms\MoWCCheckoutNew;
$Ph = mo_is_block_based_checkout() ? MoWCCheckoutNew::instance() : WooCommerceCheckOutForm::instance();
$An = $Ph->is_form_enabled() ? "\x63\x68\145\143\x6b\145\144" : '';
$ae = "\143\150\145\x63\x6b\x65\144" === $An ? '' : "\x73\164\171\x6c\145\75\x64\x69\163\160\154\141\171\x3a\x6e\157\156\145";
$Mt = $Ph->get_otp_type_enabled();
$hc = $Ph->isGuestCheckoutOnlyEnabled() ? "\143\150\x65\x63\x6b\145\144" : '';
$AL = $Ph->isPopUpEnabled() ? "\143\x68\145\x63\153\x65\144" : '';
$WZ = $Ph->getPaymentMethods();
$We = $Ph->isSelectivePaymentEnabled() ? "\143\x68\145\x63\153\x65\144" : '';
$qd = "\x63\150\145\143\153\x65\144" === $We ? '' : "\150\151\x64\x64\145\x6e";
$rO = $Ph->get_phone_html_tag();
$M2 = $Ph->get_email_html_tag();
$sf = $Ph->get_button_text();
$TU = $Ph->get_form_name();
$dm = $Ph->restrict_duplicates() ? "\x63\150\x65\143\153\145\x64" : '';
require_once MOV_DIR . "\x76\x69\x65\167\163\57\146\157\x72\x6d\x73\57\x6d\157\167\x6f\x6f\143\x6f\155\155\x65\x72\143\145\143\x68\x65\x63\x6b\x6f\165\164\x66\x6f\162\x6d\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
