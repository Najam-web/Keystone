<?php


if (defined("\101\x42\123\120\101\x54\110")) {
    goto wk;
}
exit;
wk:
use ROC\Handler\ResendControlAddonHandler;
use ROC\Handler\ResendControlHandler;
use OTP\Helper\MoConstants;
use OTP\Helper\MoFormDocs;
$lv = get_mo_rc_option("\157\164\x70\x5f\143\157\x6e\x74\162\157\x6c\x5f\x65\156\141\142\154\145") ? "\143\150\145\143\x6b\145\x64" : '';
$NC = $lv ? '' : "\150\151\x64\x64\145\x6e";
$TS = get_mo_rc_option("\x6f\164\160\137\143\157\156\164\x72\157\154\137\x6c\x69\x6d\151\164") ? get_mo_rc_option("\x6f\164\160\137\143\x6f\x6e\164\162\157\x6c\137\154\151\155\x69\x74") : 2;
$TA = get_mo_rc_option("\157\x74\x70\137\143\x6f\156\x74\162\x6f\x6c\x5f\142\154\x6f\143\153\137\164\151\155\x65") ? get_mo_rc_option("\157\164\160\137\143\157\x6e\164\x72\x6f\154\x5f\x62\x6c\157\143\153\x5f\164\151\x6d\145") : 2;
$Ph = ResendControlAddonHandler::instance();
$m3 = ResendControlHandler::instance();
$n0 = $m3->nonce;
$o8 = get_mo_rc_option("\157\x74\160\x5f\x74\151\155\x65\x72\137\x65\x6e\141\x62\x6c\x65") ? "\x63\x68\145\x63\153\x65\144" : '';
$M4 = $o8 ? '' : "\150\x69\144\144\145\x6e";
$e4 = get_mo_rc_option("\157\x74\x70\x5f\x74\151\155\145\162") ? get_mo_rc_option("\157\x74\160\137\x74\151\x6d\145\162") : 2;
$XJ = $m3->option;
$et = MoFormDocs::LIMIT_OTP_REQUEST_ADDON_LINK["\147\x75\x69\x64\x65\x4c\151\x6e\x6b"];
require MO_ROC_DIR . "\x76\x69\145\x77\163\57\x6c\151\x6d\151\x74\x63\x6f\x6e\164\x72\x6f\154\x2e\160\150\160";
