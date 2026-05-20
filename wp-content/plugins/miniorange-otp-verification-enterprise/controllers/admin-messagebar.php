<?php


if (defined("\101\102\123\x50\x41\x54\110")) {
    goto Tg;
}
exit;
Tg:
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Objects\Tabs;
use OTP\Helper\MoUtility;
$Bx = remove_query_arg(array("\141\x64\144\157\156", "\146\157\x72\x6d", "\163\x75\142\160\141\x67\x65"), isset($_SERVER["\x52\x45\121\x55\105\x53\124\137\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\x45\121\125\x45\123\124\x5f\125\122\111"])) : '');
$xW = MoMessages::showMessage(MoMessages::REGISTER_WITH_US, array("\x75\162\154" => $up));
$qi = MoMessages::showMessage(MoMessages::ACTIVATE_PLUGIN, array("\165\x72\x6c" => $up));
$VH = add_query_arg(array("\x70\141\x67\145" => $jC->tab_details[Tabs::GATEWAY]->menu_slug), $Bx);
$nM = MoMessages::showMessage(MoMessages::CONFIG_GATEWAY, array("\x75\162\154" => $VH));
$DR = get_mo_option("\x70\150\x6f\156\145\x5f\x74\x72\x61\156\163\x61\x63\x74\151\x6f\x6e\x73\x5f\x72\x65\x6d\x61\151\x6e\151\x6e\147");
$oo = get_mo_option("\x63\165\163\164\x6f\x6d\x65\162\x5f\x6c\x69\143\x65\156\x73\145\137\160\154\141\x6e");
$o5 = strcmp(MOV_TYPE, "\x4d\151\x6e\x69\x4f\162\x61\156\147\x65\107\141\164\145\167\141\171") === 0;
require MOV_DIR . "\x76\151\x65\x77\163\x2f\141\x64\155\151\156\x2d\x6d\x65\x73\x73\141\147\x65\x62\x61\x72\x2e\160\150\160";
