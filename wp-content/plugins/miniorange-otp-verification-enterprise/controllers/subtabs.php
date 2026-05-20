<?php


if (defined("\x41\102\123\120\101\124\x48")) {
    goto fM;
}
exit;
fM:
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Objects\Tabs;
use OTP\Helper\MoUtility;
$Bx = remove_query_arg(array("\x61\144\x64\x6f\156", "\x66\x6f\162\x6d", "\x73\165\142\x70\x61\147\145"), isset($_SERVER["\x52\105\x51\125\x45\x53\x54\x5f\125\x52\111"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\105\x51\125\105\x53\124\137\125\x52\111"])) : '');
$up = add_query_arg(array("\160\141\147\145" => $jC->tab_details[Tabs::ACCOUNT]->menu_slug), $Bx);
$Zh = MoConstants::FAQ_URL;
$xW = MoMessages::showMessage(MoMessages::REGISTER_WITH_US, array("\165\162\x6c" => $up));
$qi = MoMessages::showMessage(MoMessages::ACTIVATE_PLUGIN, array("\x75\162\154" => $up));
$nM = MoMessages::showMessage(MoMessages::CONFIG_GATEWAY, array("\x75\162\154" => $VH));
$zx = isset($_GET["\x70\141\147\145"]) ? sanitize_text_field(wp_unslash($_GET["\x70\x61\x67\145"])) : '';
$Pw = add_query_arg(array("\x70\141\x67\x65" => $jC->tab_details[Tabs::PRICING]->menu_slug), $Bx);
$n0 = $dT->get_nonce_value();
$NO = MoUtility::micr();
$o5 = strcmp(MOV_TYPE, "\x4d\x69\156\151\x4f\x72\x61\156\x67\145\107\141\x74\145\x77\141\x79") === 0;
require MOV_DIR . "\166\x69\x65\x77\163\57\163\x75\x62\x74\x61\x62\x73\x2e\x70\150\160";
