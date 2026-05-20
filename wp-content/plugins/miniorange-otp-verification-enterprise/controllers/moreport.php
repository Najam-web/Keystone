<?php


use OTP\Helper\MoUtility;
if (defined("\x41\102\123\120\101\x54\110")) {
    goto Dt;
}
exit;
Dt:
$kF = gmdate("\x59\55\155\x2d\x64\40\110\x3a\151");
$rE = (int) $kF - 60 * 60;
$P4 = gmdate("\x59\55\155\x2d\x64\40\x48\72\151", strtotime("\55\x31\40\144\141\171\x73"));
$dc = MoUtility::mllc();
$tc = !file_exists(MOV_DIR . "\x68\145\x6c\160\x65\162\57\x63\154\141\163\x73\x2d\155\x6f\x72\x65\x70\x6f\162\x74\151\156\x67\x2e\160\150\160") || $dc["\x53\x54\x41\x54\x55\x53"] ? "\x64\x69\x73\141\142\154\x65\x64" : '';
$wx = !file_exists(MOV_DIR . "\150\x65\x6c\x70\145\162\x2f\x63\154\141\163\163\55\x6d\157\x72\x65\x70\157\162\164\x69\x6e\x67\x2e\x70\150\160") ? "\164\162\x75\x65" : '';
$n0 = $dT->get_nonce_value();
$xz = get_mo_option("\x69\163\x5f\x6d\x6f\x5f\162\x65\x70\157\x72\x74\x5f\x65\x6e\141\142\154\145\x64") ? "\143\150\145\143\x6b\145\144" : '';
require_once MOV_DIR . "\x76\x69\x65\167\x73\x2f\155\x6f\x72\x65\x70\x6f\162\164\56\160\x68\160";
