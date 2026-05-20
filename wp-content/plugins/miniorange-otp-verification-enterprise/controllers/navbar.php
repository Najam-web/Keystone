<?php


if (defined("\x41\102\123\120\101\x54\x48")) {
    goto Vn;
}
exit;
Vn:
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Objects\Tabs;
use OTP\Helper\MoUtility;
$Tb = isset($_SERVER["\122\x45\121\x55\105\x53\124\x5f\125\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\x51\x55\105\123\124\137\x55\122\x49"])) : null;
$Bx = remove_query_arg(array("\x61\x64\x64\157\156", "\146\x6f\x72\x6d", "\163\x75\x62\160\x61\x67\145"), $Tb);
$up = add_query_arg(array("\160\141\x67\145" => $jC->tab_details[Tabs::ACCOUNT]->menu_slug), $Bx);
$Zh = MoConstants::FAQ_URL;
$xW = MoMessages::showMessage(MoMessages::REGISTER_WITH_US, array("\165\x72\154" => $up));
$qi = MoMessages::showMessage(MoMessages::ACTIVATE_PLUGIN, array("\x75\162\154" => $up));
$zx = isset($_GET["\160\141\147\145"]) ? sanitize_text_field(wp_unslash($_GET["\x70\141\x67\x65"])) : '';
$Pw = add_query_arg(array("\x70\141\x67\145" => $jC->tab_details[Tabs::PRICING]->menu_slug), $Bx);
$n0 = $dT->get_nonce_value();
$NO = MoUtility::micr();
$o5 = strcmp(MOV_TYPE, "\x4d\151\156\x69\117\x72\x61\156\x67\145\x47\x61\x74\x65\167\141\171") === 0;
require_once MOV_DIR . "\166\x69\x65\167\x73\57\156\x61\x76\x62\141\x72\x2e\160\150\160";
