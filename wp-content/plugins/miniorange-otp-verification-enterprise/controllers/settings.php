<?php


if (defined("\x41\102\x53\x50\x41\x54\x48")) {
    goto JZ;
}
exit;
JZ:
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
use OTP\Objects\Tabs;
use OTP\Helper\PremiumFeatureList;
use OTP\Objects\TabDetails;
$K8 = admin_url() . "\145\x64\151\164\x2e\x70\x68\160\77\x70\x6f\x73\x74\x5f\x74\171\x70\x65\x3d\160\141\x67\145";
$DX = MoUtility::micv() ? "\167\x70\137\x6f\164\160\x5f\x76\145\x72\151\146\151\x63\x61\164\151\x6f\x6e\x5f\165\160\147\162\141\144\x65\x5f\160\154\141\x6e" : "\x77\x70\x5f\157\x74\160\x5f\x76\145\x72\x69\146\x69\143\141\x74\151\157\x6e\137\x62\x61\163\151\143\137\x70\154\141\156";
$n0 = $dT->get_nonce_value();
$kw = add_query_arg(array("\160\x61\147\145" => $jC->tab_details[Tabs::FORMS]->menu_slug, "\x66\x6f\162\x6d" => "\x63\x6f\x6e\x66\x69\147\165\x72\145\144\137\146\157\162\x6d\163\x23\143\157\156\146\x69\x67\x75\162\x65\x64\x5f\146\x6f\162\x6d\163"));
$f8 = add_query_arg("\160\x61\147\x65", $jC->tab_details[Tabs::FORMS]->menu_slug . "\43\x66\x6f\162\x6d\137\x73\145\x61\x72\143\x68", remove_query_arg(array("\x66\157\162\x6d")));
$TU = isset($_GET["\146\x6f\162\x6d"]) ? sanitize_text_field(wp_unslash($_GET["\x66\157\162\155"])) : false;
if (!("\115\x6f\x57\103\x43\150\145\x63\x6b\x6f\165\x74\x4e\145\167" === $TU)) {
    goto cM;
}
$TU = "\127\x6f\157\x43\x6f\155\155\x65\162\143\145\103\x68\145\143\x6b\x4f\x75\164\x46\x6f\x72\155";
cM:
$bw = "\x63\x6f\156\x66\151\147\x75\x72\x65\144\137\x66\x6f\x72\x6d\x73" === $TU;
$YG = $jC->tab_details[Tabs::OTP_SETTINGS];
$No = $YG->url;
$Qm = $jC->tab_details[Tabs::ADD_ONS];
$ZL = $Qm->url;
$Bz = PremiumFeatureList::instance();
$kg = $Bz->get_both_email_phone_addon_forms();
$jC = TabDetails::instance();
$RV = $jC->tab_details[Tabs::ADD_ONS];
$MB = isset($_SERVER["\x52\105\x51\x55\105\x53\x54\x5f\125\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\105\121\125\x45\123\124\x5f\125\122\x49"])) : '';
$vy = add_query_arg(array("\x70\x61\147\145" => $RV->menu_slug), $MB);
$zz = MoConstants::FEEDBACK_EMAIL;
require_once MOV_DIR . "\x76\x69\145\167\x73\57\163\145\x74\164\x69\x6e\x67\x73\56\x70\x68\x70";
