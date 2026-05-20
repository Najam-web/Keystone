<?php


if (defined("\101\102\x53\120\x41\x54\x48")) {
    goto Gu;
}
exit;
Gu:
use OTP\Addons\CountryCode\Handler\SelectedCountry;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
$Ph = SelectedCountry::instance();
$I2 = $Ph->moAddOnV();
$dc = MoUtility::mllc();
$tc = !$I2 || $dc["\x53\124\x41\124\x55\x53"] ? "\x64\151\x73\141\142\x6c\x65\144" : '';
$nA = wp_get_current_user();
$YV = SC_DIR . "\143\x6f\x6e\164\162\x6f\154\x6c\x65\x72\163\x2f";
$MB = isset($_SERVER["\122\x45\x51\x55\105\123\x54\x5f\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\x51\x55\x45\x53\x54\x5f\x55\122\x49"])) : '';
$ZL = add_query_arg(array("\x70\141\x67\x65" => "\x61\144\x64\157\x6e"), remove_query_arg("\x61\144\x64\x6f\156", $MB));
if (!isset($_GET["\x61\x64\144\x6f\x6e"])) {
    goto P0;
}
switch ($_GET["\141\144\x64\x6f\x6e"]) {
    case "\x73\x65\154\145\x63\x74\x65\144\x63\x6f\x75\156\164\x72\x79\143\x6f\x64\145":
        include $YV . "\x63\154\141\163\x73\55\x63\x6f\165\x6e\x74\x72\171\x63\157\x64\145\x2e\x70\150\160";
        goto fg;
}
X1:
fg:
P0:
