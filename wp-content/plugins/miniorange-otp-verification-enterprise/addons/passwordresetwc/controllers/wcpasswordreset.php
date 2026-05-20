<?php


use OTP\Addons\passwordresetwc\Handler\WCPasswordResetHandler;
use OTP\Handler\MoActionHandlerHandler;
use OTP\Helper\MoFormDocs;
$Ph = WCPasswordResetHandler::instance();
$dT = MoActionHandlerHandler::instance();
$vO = $Ph->is_form_enabled() ? "\143\150\145\x63\x6b\145\x64" : '';
$bb = "\143\150\145\x63\153\145\x64" === $vO ? '' : "\x68\151\144\x64\145\156";
$kk = $Ph->get_otp_type_enabled();
$he = $Ph->get_phone_html_tag();
$Ns = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
$cX = $Ph->get_button_text();
$n0 = $dT->get_nonce_value();
$uG = $Ph->get_form_option();
$Xd = $Ph->get_phone_key_details();
$yf = $Ph->getIsOnlyPhoneReset() ? "\143\150\x65\x63\153\145\144" : '';
$et = MoFormDocs::WOOCOMMERCE_PASSWORD_RESET_ADDON_LINK["\x67\165\x69\x64\145\x4c\151\156\153"];
if (!($kk === $Ns)) {
    goto aW;
}
$yf = '';
update_wcpr_option("\x6f\x6e\x6c\x79\x5f\x70\x68\157\156\x65\x5f\162\145\163\x65\x74", $yf);
aW:
require WCPR_DIR . "\x76\x69\145\167\x73\57\167\x63\x70\141\163\163\167\157\x72\x64\162\x65\163\145\x74\56\x70\x68\x70";
