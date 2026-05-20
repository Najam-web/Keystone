<?php


if (defined("\x41\x42\123\x50\101\124\x48")) {
    goto pU;
}
exit;
pU:
use OTP\Addons\ipbasedropdown\Handler\IpBaseCountry;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
$Ph = IpBaseCountry::instance();
$I2 = $Ph->moAddOnV();
$dc = MoUtility::mllc();
$tc = !$I2 || $dc["\x53\124\x41\124\125\123"] ? "\x64\x69\163\x61\x62\154\145\x64" : '';
$nA = wp_get_current_user();
$YV = IBC_DIR . "\143\x6f\x6e\x74\162\157\x6c\154\145\x72\163\x2f";
$MB = isset($_SERVER["\122\x45\121\125\x45\x53\124\137\125\x52\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\x51\x55\105\x53\124\x5f\125\x52\x49"])) : '';
$ZL = add_query_arg(array("\160\x61\x67\145" => "\x61\144\x64\x6f\x6e"), remove_query_arg("\x61\x64\144\157\x6e", $MB));
if (!isset($_GET["\x61\x64\x64\x6f\156"])) {
    goto Ig;
}
switch ($_GET["\141\144\x64\157\156"]) {
    case "\x65\x6e\141\x62\x6c\145\x69\x70\142\x61\x73\145\143\x6f\165\x6e\x74\162\171\x63\157\x64\145":
        include $YV . "\143\x6c\141\163\163\x2d\x69\160\x62\x61\163\x65\x64\x72\x6f\x70\144\x6f\167\156\x2e\160\x68\x70";
        goto Fb;
}
ve:
Fb:
Ig:
