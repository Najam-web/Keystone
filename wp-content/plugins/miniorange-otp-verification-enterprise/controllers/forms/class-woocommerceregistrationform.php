<?php


if (defined("\101\x42\x53\x50\x41\124\x48")) {
    goto jQ;
}
exit;
jQ:
use OTP\Handler\Forms\WooCommerceRegistrationForm;
use OTP\Helper\MoUtility;
$Ph = WooCommerceRegistrationForm::instance();
$VF = (bool) $Ph->is_form_enabled() ? "\x63\x68\x65\143\153\x65\x64" : '';
$m_ = "\143\x68\x65\143\x6b\x65\x64" === $VF ? '' : "\163\x74\x79\x6c\145\75\x64\151\x73\x70\x6c\141\x79\x3a\156\157\x6e\x65";
$D_ = $Ph->get_otp_type_enabled();
$GV = (bool) $Ph->restrict_duplicates() ? "\143\150\x65\143\153\x65\x64" : '';
$IM = $Ph->get_phone_html_tag();
$vL = $Ph->get_email_html_tag();
$AN = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$ZK = $Ph->redirectToPage();
$B_ = MoUtility::is_blank($ZK) ? '' : get_posts(array("\x74\x69\x74\x6c\145" => $ZK, "\x70\x6f\163\x74\137\x74\x79\x70\145" => "\x70\141\x67\x65"))[0]->ID;
$au = $Ph->is_ajax_form();
$mf = $au ? "\143\x68\x65\x63\x6b\145\144" : '';
$tt = $Ph->get_button_text();
$VV = $Ph->isredirectToPageEnabled() ? "\143\x68\145\x63\153\x65\144" : '';
require_once MOV_DIR . "\x76\x69\145\x77\x73\x2f\x66\157\162\155\x73\x2f\155\157\x77\x6f\157\x63\x6f\155\155\x65\x72\x63\145\162\x65\x67\x69\163\164\x72\141\x74\151\157\x6e\146\x6f\x72\x6d\x2e\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
