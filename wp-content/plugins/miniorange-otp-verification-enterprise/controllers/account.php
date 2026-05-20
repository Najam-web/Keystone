<?php


if (defined("\101\102\123\120\x41\x54\110")) {
    goto WZ;
}
exit;
WZ:
use OTP\Handler\MoRegistrationHandler;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
$Ij = MOV_PORTAL . "\57\166\x69\x65\x77\x6c\x69\143\145\156\163\145";
$Ph = MoRegistrationHandler::instance();
if (get_mo_option("\x72\x65\x67\151\x73\x74\162\141\x74\x69\x6f\x6e\137\163\164\141\164\x75\x73") === "\x4d\x4f\137\117\x54\x50\137\x44\x45\114\x49\126\x45\122\x45\x44\x5f\123\x55\103\103\105\123\x53" || get_mo_option("\162\145\147\x69\x73\164\x72\141\x74\151\157\156\x5f\x73\164\x61\x74\165\x73") === "\115\117\137\x4f\x54\x50\x5f\126\101\x4c\111\x44\101\124\111\117\x4e\137\x46\101\111\x4c\x55\122\105" || get_mo_option("\x72\x65\x67\151\x73\164\x72\x61\164\x69\157\x6e\137\x73\x74\x61\164\x75\x73") === "\x4d\117\137\117\124\120\137\104\105\114\111\x56\105\x52\x45\x44\137\x46\101\111\x4c\125\122\x45") {
    goto cg;
}
if (get_mo_option("\x76\145\162\x69\x66\x79\x5f\143\x75\x73\x74\x6f\155\x65\162")) {
    goto Ip;
}
if (!MoUtility::micr()) {
    goto su;
}
if (MoUtility::micr() && !MoUtility::mclv()) {
    goto cB;
}
$Mc = get_mo_option("\x61\144\155\x69\x6e\137\143\165\x73\164\x6f\x6d\145\162\x5f\x6b\145\x79");
$S_ = get_mo_option("\141\144\x6d\x69\x6e\137\x61\160\151\137\153\145\171");
$ZH = get_mo_option("\143\165\163\x74\x6f\x6d\145\162\x5f\164\x6f\153\x65\x6e");
$uL = MoUtility::mclv() && !MoUtility::is_mg();
$n0 = $dT->get_nonce_value();
$JM = $Ph->get_nonce_value();
require_once MOV_DIR . "\x76\151\x65\167\163\x2f\141\x63\x63\x6f\x75\x6e\164\57\x70\162\x6f\x66\x69\154\x65\x2e\160\x68\x70";
goto wq;
cg:
$yc = get_mo_option("\141\x64\155\151\x6e\137\160\x68\157\156\145") ? get_mo_option("\141\x64\x6d\151\x6e\x5f\x70\150\x6f\x6e\x65") : '';
$n0 = $Ph->get_nonce_value();
require_once MOV_DIR . "\166\151\x65\x77\163\x2f\141\x63\143\157\165\156\164\57\166\145\162\151\146\171\56\160\x68\160";
goto wq;
Ip:
$eM = get_mo_option("\x61\x64\155\x69\x6e\x5f\145\x6d\x61\x69\154") ? get_mo_option("\x61\144\155\x69\x6e\137\x65\x6d\x61\151\x6c") : '';
$n0 = $Ph->get_nonce_value();
require_once MOV_DIR . "\166\x69\x65\167\163\x2f\x61\143\x63\157\165\156\x74\57\x6c\x6f\x67\x69\x6e\56\160\150\x70";
goto wq;
su:
$nA = wp_get_current_user();
$yc = get_mo_option("\x61\x64\155\151\156\137\160\150\157\156\x65") ? get_mo_option("\141\x64\155\x69\156\x5f\x70\150\x6f\156\x65") : '';
$n0 = $Ph->get_nonce_value();
delete_site_option("\160\141\163\x73\x77\x6f\x72\x64\137\155\151\163\x6d\x61\x74\143\x68");
update_mo_option("\x6e\145\167\x5f\x72\x65\x67\x69\163\164\x72\141\164\151\157\x6e", "\x74\x72\165\145");
require_once MOV_DIR . "\x76\x69\145\x77\163\x2f\x61\143\143\x6f\x75\156\x74\x2f\x72\x65\147\151\163\164\x65\162\x2e\x70\150\x70";
goto wq;
cB:
$n0 = $Ph->get_nonce_value();
require_once MOV_DIR . "\x76\151\x65\x77\x73\57\x61\x63\x63\157\x75\x6e\x74\x2f\166\x65\x72\151\x66\x79\x2d\154\153\x2e\160\150\160";
wq:
