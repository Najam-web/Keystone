<?php


if (defined("\x41\102\x53\120\101\x54\110")) {
    goto XO;
}
exit;
XO:
use OTP\Handler\Forms\PremiumForms;
use OTP\Helper\PremiumFeatureList;
use OTP\Objects\Tabs;
$w6 = PremiumFeatureList::instance();
$w6 = $w6->get_premium_forms();
$Ph = PremiumForms::instance();
$TU = $Ph->get_form_name();
$BI = isset($_GET["\x66\x6f\162\x6d\137\156\141\x6d\145"]["\x70\x6c\141\156\x5f\156\141\155\145"]) ? sanitize_text_field(wp_unslash($_GET["\146\157\x72\155\137\x6e\x61\155\145"]["\x70\x6c\141\x6e\x5f\x6e\x61\x6d\145"])) : '';
$Pw = add_query_arg(array("\160\141\147\x65" => $jC->tab_details[Tabs::PRICING]->menu_slug), $Bx);
require_once MOV_DIR . "\166\x69\145\x77\163\x2f\146\157\162\155\x73\x2f\160\x72\145\155\151\x75\155\146\157\162\155\163\x2e\160\x68\x70";
get_plugin_form_link($Ph->get_form_documents());
