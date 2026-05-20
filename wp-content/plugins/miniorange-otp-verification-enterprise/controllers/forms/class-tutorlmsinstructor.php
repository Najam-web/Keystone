<?php


if (defined("\x41\102\x53\x50\101\124\110")) {
    goto C8;
}
exit;
C8:
use OTP\Handler\Forms\TutorLMSInstructor;
use OTP\Helper\MoUtility;
$Ph = TutorLMSInstructor::instance();
$JQ = (bool) $Ph->is_form_enabled() ? "\x63\x68\x65\143\153\145\144" : '';
$xZ = "\143\x68\145\x63\x6b\x65\x64" === $JQ ? '' : "\163\164\171\x6c\145\x3d\x22\144\x69\163\x70\154\x61\171\72\x6e\x6f\x6e\145\42";
$kI = (bool) $Ph->restrict_duplicates() ? "\x63\150\145\143\153\x65\144" : '';
$eE = $Ph->get_otp_type_enabled();
$nK = $Ph->get_form_details();
$br = $Ph->get_phone_html_tag();
$mL = $Ph->get_email_html_tag();
$qo = $Ph->get_both_html_tag();
$TU = $Ph->get_form_name();
$au = $Ph->is_ajax_form();
$mf = $au ? "\143\150\145\143\153\145\x64" : '';
$yy = $Ph->get_button_text();
require MOV_DIR . "\166\151\x65\x77\163\57\x66\157\x72\155\x73\x2f\164\165\x74\157\x72\154\155\163\x69\x6e\x73\164\x72\165\x63\x74\157\162\x2e\x70\x68\160";
get_plugin_form_link($Ph->get_form_documents());
