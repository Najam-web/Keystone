<?php


use OTP\Addons\passwordresetwc\Handler\WCPasswordResetAddOnHandler;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
$Ph = WCPasswordResetAddOnHandler::instance();
$I2 = $Ph->moAddOnV();
$dc = MoUtility::mllc();
$tc = !$I2 || $dc["\123\124\101\x54\x55\x53"] ? "\144\x69\x73\x61\x62\154\x65\144" : '';
$ua = wp_get_current_user();
$YV = WCPR_DIR . "\x63\x6f\x6e\x74\162\157\154\154\145\x72\163\57";
$MB = isset($_SERVER["\x52\x45\x51\x55\x45\x53\x54\x5f\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\x45\x51\125\x45\x53\124\137\x55\x52\111"])) : '';
$ZL = add_query_arg(array("\160\141\x67\x65" => "\x61\x64\x64\x6f\x6e"), remove_query_arg("\x61\x64\144\157\156", $MB));
if (!isset($_GET["\141\144\x64\157\156"])) {
    goto CH;
}
switch ($_GET["\141\x64\x64\x6f\x6e"]) {
    case "\167\x63\x70\x72\137\156\157\164\x69\x66":
        include $YV . "\x77\x63\160\141\163\163\x77\x6f\x72\144\162\145\163\x65\x74\x2e\160\x68\x70";
        goto F1;
}
mV:
F1:
CH:
