<?php


if (defined("\x41\102\x53\x50\101\x54\x48")) {
    goto d3;
}
exit;
d3:
use OTP\Handler\MoActionHandlerHandler;
use OTP\Helper\MoUtility;
use OTP\Objects\TabDetails;
use OTP\Objects\SubTabDetails;
use OTP\Helper\MoConstants;
$I2 = MoUtility::micr();
$C3 = MoUtility::mclv();
$Xb = MoUtility::is_gateway_config();
$h0 = MoUtility::micv();
$dc = Moutility::mllc();
$tc = ($I2 && $C3 || strcmp(MOV_TYPE, "\x4d\x69\x6e\x69\117\162\x61\x6e\x67\145\x47\x61\164\145\167\x61\x79") === 0) && !$dc["\123\124\x41\x54\125\123"] ? '' : "\144\151\163\141\x62\154\145\144";
$nA = wp_get_current_user();
$XZ = get_mo_option("\x61\144\x6d\151\x6e\x5f\x65\x6d\141\151\154");
$ye = get_mo_option("\141\x64\155\x69\156\137\x70\150\x6f\156\x65");
$YV = MOV_DIR . "\143\157\x6e\164\x72\x6f\154\x6c\145\162\163\57";
$dT = MoActionHandlerHandler::instance();
$jV = get_mo_option("\x6d\x6f\137\x68\151\144\145\x5f\163\x6d\163\137\x6e\157\164\151\143\145");
$jC = TabDetails::instance();
$jS = SubTabDetails::instance();
echo "\15\xa\74\x64\151\x76\40\151\x64\75\42\155\157\55\155\141\151\x6e\x2d\157\x75\164\145\162\55\144\151\x76\42\x3e";
require_once $YV . "\x74\151\x74\154\x65\142\x61\162\x2e\160\x68\x70";
echo "\x20\x20\xd\xa\x20\40\x20\40\x3c\x64\x69\x76\x20\143\x6c\x61\x73\163\x3d\x27\167\55\146\x75\x6c\x6c\40\x66\154\145\x78\x27\76";
require_once $YV . "\x6e\x61\x76\x62\x61\162\56\x70\x68\160";
echo "\x20\x20\x3c\144\x69\166\40\x63\154\141\163\x73\75\x22\146\x6c\145\170\x2d\x31\x20\x70\55\155\x6f\55\163\x6d\x22\76";
require_once $YV . "\141\144\155\x69\x6e\55\x6d\145\163\x73\x61\147\145\x62\141\x72\56\160\x68\x70";
echo "\x20\40\x20\x20\40\40\x3c\x64\x69\x76\40\143\x6c\x61\163\163\x3d\42\x62\147\x2d\155\x6f\55\160\162\151\x6d\141\x72\171\55\x62\x67\40\x72\x6f\x75\156\x64\145\144\x2d\155\x6f\x2d\x73\x6d\157\x6f\164\150\x20\x6d\157\55\x6d\141\x69\156\55\x63\x6f\x6e\164\145\156\x74\x22\x3e\xd\xa\40\x20\x20\40\x20\40\40\x20\40\40\40\40\x20\40\x20\40\74\144\x69\x76\40\151\144\75\x22\155\x6f\x62\x6c\x6f\143\x6b\x22\x20\x63\154\x61\x73\163\x3d\42\155\x6f\137\x63\165\163\164\x6f\x6d\x65\x72\x5f\166\141\x6c\151\144\141\x74\x69\157\156\x2d\x6d\x6f\x64\x61\x6c\x2d\142\x61\x63\x6b\x64\x72\x6f\160\x20\x64\x61\x73\150\x62\157\x61\x72\x64\42\76" . "\x3c\x69\x6d\147\40\x73\x72\143\x3d\42" . esc_url(MOV_LOADER_URL) . "\x22\x3e" . "\x3c\x2f\144\x69\166\x3e";
require $YV . "\163\x75\142\x74\141\142\x73\56\160\x68\160";
echo "\40\x20\x20\x20\x20\x20\x20\x20\x20\x20\x3c\144\151\166\76";
if (!isset($_GET["\160\x61\x67\x65"])) {
    goto UC;
}
foreach ($jC->tab_details as $Tj) {
    if (!(sanitize_text_field(wp_unslash($_GET["\x70\x61\147\145"])) === $Tj->menu_slug)) {
        goto EW;
    }
    require_once $YV . $Tj->view;
    EW:
    M5:
}
BI:
do_action("\x6d\157\137\157\164\x70\x5f\166\145\162\151\x66\151\x63\141\x74\x69\157\x6e\137\x61\x64\144\x5f\x6f\156\x5f\x63\x6f\x6e\164\162\157\154\154\145\x72");
UC:
echo "\40\x20\x20\40\40\40\x20\40\40\40\x20\74\x2f\144\151\x76\76\15\12\40\40\x20\x20\40\40\40\x20\40\40\x20\x20\74\57\144\x69\166\76\15\12\40\x20\x20\40\40\40\40\40\x3c\57\x64\151\x76\x3e\15\xa\x20\x20\x20\40\74\57\x64\x69\x76\x3e\xd\xa\74\x2f\144\151\x76\76";
require $YV . "\143\157\x6e\x74\x61\143\x74\165\163\56\x70\x68\160";
