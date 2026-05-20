<?php


if (defined("\x41\x42\x53\x50\x41\x54\x48")) {
    goto dn;
}
exit;
dn:
use OTP\Addons\CountryCode\Handler\SelectedCountryCode;
use OTP\Handler\MoActionHandlerHandler;
use OTP\Helper\MoFormDocs;
$Ph = SelectedCountryCode::instance();
$dT = MoActionHandlerHandler::instance();
$f2 = $Ph->get_sc_type();
$pe = $Ph->get_is_enabled();
$Sc = $Ph->get_is_block_country_enabled();
$n0 = $dT->get_nonce_value();
$UJ = $Ph->get_is_country_allowed();
$ck = $Ph->get_is_country_blocked();
$n0 = $dT->get_nonce_value();
$et = MoFormDocs::SELECTED_COUNTRY_CODE_ADDON_LINK["\147\x75\x69\x64\145\x4c\151\x6e\x6b"];
require SC_DIR . "\166\151\145\167\163\x2f\143\x6f\x75\156\x74\162\x79\143\157\144\x65\56\x70\x68\160";
