<?php


if (defined("\x41\102\x53\120\x41\124\x48")) {
    goto cl;
}
exit;
cl:
use OTP\Addons\PasscodeOverCalltwilio\Handler\VerifyOverVoice;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
$I2 = VerifyOverVoice::instance()->moAddOnV();
$dc = MoUtility::mllc();
$tc = !$I2 || $dc["\123\124\101\x54\x55\x53"] ? "\144\151\x73\141\x62\x6c\145\144" : '';
$YV = MOC_DIR . "\143\157\x6e\x74\x72\157\154\154\x65\162\163\x2f";
$MB = isset($_SERVER["\122\x45\x51\125\105\x53\x54\x5f\x55\x52\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\121\x55\x45\x53\124\137\125\122\x49"])) : '';
$ZL = add_query_arg(array("\x70\x61\147\145" => "\x61\x64\144\157\156"), remove_query_arg("\141\x64\x64\157\x6e", $MB));
if (!isset($_GET["\x61\x64\144\x6f\x6e"])) {
    goto CG;
}
switch ($_GET["\141\x64\x64\157\x6e"]) {
    case "\155\157\137\157\x74\x70\137\157\x76\x65\162\137\x63\x61\154\154":
        include $YV . "\157\164\x70\x2d\157\x76\145\162\x2d\x76\157\151\x63\x65\56\160\x68\160";
        goto g3;
}
kY:
g3:
CG:
