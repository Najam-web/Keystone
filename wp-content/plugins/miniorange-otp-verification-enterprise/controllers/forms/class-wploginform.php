<?php


if (defined("\101\102\123\120\101\x54\x48")) {
    goto j6;
}
exit;
j6:
use OTP\Handler\Forms\WPLoginForm;
use OTP\Helper\MoUtility;
$Ph = WPLoginForm::instance();
$sK = (bool) $Ph->is_form_enabled() ? "\143\150\145\x63\x6b\x65\144" : '';
$KK = "\143\x68\145\143\153\x65\x64" === $sK ? '' : "\163\x74\171\154\x65\75\144\151\163\160\x6c\141\171\x3a\x6e\157\156\145";
$MI = (bool) $Ph->savePhoneNumbers() ? "\143\150\x65\143\x6b\x65\144" : '';
$a7 = $Ph->get_phone_key_details();
$wz = (bool) $Ph->byPassCheckForAdmins() ? "\143\x68\x65\x63\153\x65\x64" : '';
$zQ = (bool) $Ph->allowLoginThroughPhone() ? "\x63\150\145\143\153\x65\144" : '';
$IN = (bool) $Ph->restrict_duplicates() ? "\143\x68\x65\143\153\x65\144" : '';
$MJ = $Ph->get_otp_type_enabled();
$F4 = $Ph->get_phone_html_tag();
$qj = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$zP = $Ph->getSkipPasswordCheck() ? "\143\x68\145\143\153\x65\144" : '';
$N_ = $Ph->getSkipPasswordCheck() ? "\x62\154\x6f\x63\153" : "\150\151\x64\x64\x65\156";
$Tk = $Ph->getSkipPasswordCheckFallback() ? "\x63\x68\x65\143\x6b\x65\144" : '';
$gb = $Ph->getUserLabel();
$Vq = $Ph->isDelayOtp() ? "\143\150\145\x63\153\145\144" : '';
$w1 = $Ph->isDelayOtp() ? "\x62\154\157\143\153" : "\150\151\144\144\145\x6e";
$ac = $Ph->getDelayOtpInterval();
$ZK = $Ph->redirectToPage();
$M1 = $Ph->select_redirection_after_login();
$Qf = $Ph->get_login_with_otp_button_text();
$nv = $Ph->get_login_with_pass_button_text();
$dk = $Ph->get_login_with_pass_button_css();
$SC = "\162\x65\144\x69\162\x65\x63\164\137\x74\x6f\x5f\144\x65\146\x61\165\154\x74";
$jg = "\x72\145\x64\x69\x72\145\143\x74\137\x74\157\x5f\x74\150\145\x5f\160\141\147\x65";
$B_ = MoUtility::is_blank($ZK) ? '' : get_posts(array("\164\151\x74\154\x65" => $ZK, "\160\157\163\164\x5f\x74\x79\160\145" => "\160\x61\147\x65"))[0]->ID;
require_once MOV_DIR . "\x76\x69\145\x77\163\x2f\x66\x6f\x72\x6d\x73\x2f\x6d\x6f\x77\x70\154\x6f\147\x69\x6e\x66\x6f\162\155\56\160\150\160";
get_plugin_form_link($Ph->get_form_documents());
