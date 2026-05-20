<?php


if (defined("\x41\102\123\120\x41\x54\110")) {
    goto Wa;
}
exit;
Wa:
use OTP\Addons\ipbasedropdown\Handler\EnableIpBaseCountryCode;
use OTP\Handler\MoActionHandlerHandler;
use OTP\Helper\MoFormDocs;
$Ph = EnableIpBaseCountryCode::instance();
$dT = MoActionHandlerHandler::instance();
$hO = $Ph->get_is_ip_base_addon_enabled() ? "\x63\x68\145\143\x6b\145\144" : '';
$n0 = $dT->get_nonce_value();
$n0 = $dT->get_nonce_value();
$et = MoFormDocs::GEOLOCATION_COUNTRY_CODE_ADDON_LINK["\x67\x75\x69\x64\145\114\151\156\x6b"];
require IBC_DIR . "\x76\x69\x65\167\163\x2f\151\x70\142\141\x73\x65\144\x72\x6f\160\x64\157\167\156\56\x70\x68\160";
