<?php


if (defined("\x41\x42\123\120\x41\124\110")) {
    goto Ub;
}
exit;
Ub:
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Objects\Tabs;
use OTP\Helper\MoUtility;
use OTP\Helper\FormList;
$Bx = remove_query_arg(array("\x61\x64\144\x6f\x6e", "\x66\157\x72\155", "\x73\x75\142\160\141\147\145"), isset($_SERVER["\x52\105\x51\x55\105\x53\124\x5f\125\x52\111"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\x45\121\125\x45\x53\x54\x5f\125\122\111"])) : '');
$up = add_query_arg(array("\160\x61\147\145" => $jC->tab_details[Tabs::ACCOUNT]->menu_slug), $Bx);
$Zh = MoConstants::FAQ_URL;
$n0 = $dT->get_nonce_value();
$NO = MoUtility::micr();
$un = MoUtility::mclv();
$o5 = strcmp(MOV_TYPE, "\115\151\156\151\x4f\162\x61\156\x67\x65\107\141\164\x65\167\x61\171") === 0;
$xE = get_mo_option("\143\165\x73\164\157\x6d\x65\x5f\147\x61\164\145\167\141\171\137\x74\x79\x70\x65");
$XC = get_mo_option("\x6d\x6f\x5f\x74\162\141\x6e\x73\141\143\x74\151\157\x6e\x5f\x6e\x6f\x74\151\x63\145");
$pD = get_mo_option("\145\155\x61\151\154\x5f\164\162\141\156\163\x61\x63\x74\151\157\156\163\137\x72\x65\155\x61\151\156\x69\x6e\147");
$DR = get_mo_option("\160\x68\x6f\156\145\137\164\162\x61\156\163\141\143\164\x69\157\156\163\x5f\162\145\155\141\x69\x6e\x69\156\x67");
$SX = get_mo_option("\167\150\x61\x74\x73\141\160\x70\137\164\x72\x61\x6e\163\141\143\164\151\x6f\156\x73\x5f\162\x65\x6d\x61\x69\x6e\x69\x6e\x67", "\155\x6f\167\x70\137\143\x75\163\x74\x6f\155\x65\x72\137\x76\x61\154\x69\144\x61\x74\151\157\156\x5f");
$VN = get_mo_option("\x73\x6d\x74\x70\137\x65\x6e\141\x62\154\145\x5f\164\x79\x70\x65");
$QL = get_mo_option("\x6d\157\x5f\x77\150\141\x74\x73\x61\x70\160\x5f\145\156\x61\x62\154\145");
$Nn = get_mo_option("\x6d\157\137\x77\150\x61\164\x73\141\160\160\137\164\171\160\145");
$Wd = get_mo_option("\x6d\x6f\x5f\163\155\163\x5f\x61\x73\x5f\x62\141\x63\153\x75\x70");
$xc = $QL && $Nn && "\155\x6f\137\167\150\x61\164\163\141\x70\x70" === $Nn;
$Fj = $o5 || $VN && "\x6d\157\x5f\x73\x6d\x74\x70\137\145\156\141\142\x6c\145" === $VN;
$oo = get_mo_option("\x63\x75\x73\164\x6f\155\145\162\x5f\154\x69\143\x65\x6e\x73\145\137\x70\x6c\x61\156");
$Ia = $pD + $DR;
$Cz = $Ia < 15 ? "\155\157\55\141\143\x74\151\x76\145\x2d\x6e\157\164\151\x63\x65\x2d\142\141\162" : '';
$C1 = null;
if (!$NO) {
    goto xM;
}
if ($xc) {
    goto v9;
}
if ($o5) {
    goto TI;
}
if ("\115\x6f\x47\141\x74\x65\x77\141\x79" === $xE) {
    goto y_;
}
if ($Fj) {
    goto cU;
}
goto bT;
v9:
if ($o5 || "\115\x6f\107\141\164\x65\167\x61\x79" === $xE && $Fj) {
    goto Og;
}
if ("\115\x6f\x47\x61\x74\145\167\x61\171" === $xE && !$Fj) {
    goto qT;
}
if ("\115\157\x47\x61\164\x65\x77\141\171" !== $xE && $Fj) {
    goto JS;
}
$C1 = "\127\x68\x61\164\163\x41\160\160\72\x20" . esc_attr($SX);
goto ly;
Og:
$C1 = "\x57\150\141\164\163\x41\160\x70\72\x20" . esc_attr($SX) . "\40\40\x7c\40\40\x53\115\x53\x3a\x20" . esc_attr($DR) . "\x20\x7c\x20\105\155\x61\151\154\72\x20" . esc_attr($pD);
goto ly;
qT:
$C1 = "\x57\150\141\164\163\x41\160\x70\x3a\x20" . esc_attr($SX) . "\x20\x20\x7c\40\x20\x53\x4d\123\72\40" . esc_attr($DR);
goto ly;
JS:
$C1 = "\127\150\x61\x74\163\x41\160\x70\x3a\x20" . esc_attr($SX) . "\x20\40\x7c\40\105\x6d\x61\151\x6c\72\x20" . esc_attr($pD);
ly:
goto bT;
TI:
$C1 = "\x53\x4d\123\72\x20" . esc_attr($DR) . "\40\174\x20\105\155\141\151\x6c\x3a\x20" . esc_attr($pD);
goto bT;
y_:
if ($Fj) {
    goto GJ;
}
$C1 = "\123\x4d\123\72\40" . esc_attr($DR);
goto X6;
GJ:
$C1 = "\x53\x4d\x53\x3a\40" . esc_attr($DR) . "\x20\x7c\x20\105\155\141\151\154\x3a\40" . esc_attr($pD);
X6:
goto bT;
cU:
$C1 = "\x45\155\141\x69\x6c\x3a\x20" . esc_attr($pD);
bT:
xM:
$bH = is_null($C1) ? "\x68\x69\144\x64\x65\156" : '';
$jV = get_mo_option("\155\x6f\137\150\151\144\145\x5f\163\x6d\163\x5f\x6e\157\x74\x69\x63\x65");
$g_ = "\155\157\137\150\151\x64\x65\x5f\x73\155\x73\137\x6e\x6f\164\x69\x63\x65" !== $jV;
$mw = get_mo_option("\x6d\157\x5f\x73\145\154\145\x63\x74\x65\144\x5f\143\x6f\x75\x6e\x74\162\171\137\155\x6f\x64\x61\x6c\137\144\151\x73\x6d\x69\163\x73\x65\144\x5f\164\x73");
$pe = get_mo_option("\x73\x65\x6c\145\x63\164\137\x63\157\x75\156\164\162\171\x5f\x74\171\160\x65", "\x6d\157\137\x73\143\137\x63\x6f\144\145\137");
$nx = time();
$YE = !$pe && (empty($mw) || (int) $nx - (int) $mw > 3 * DAY_IN_SECONDS);
$l3 = isset($_GET["\160\x61\147\145"]) ? sanitize_text_field(wp_unslash($_GET["\160\x61\x67\x65"])) : '';
$ZL = isset($_GET["\x61\144\144\x6f\x6e"]) ? sanitize_text_field(wp_unslash($_GET["\x61\144\144\x6f\x6e"])) : '';
$fc = "\141\144\144\x6f\156" === $l3 && "\x73\x65\x6c\145\x63\164\145\x64\x63\x6f\165\x6e\x74\162\171\143\157\x64\x65" === $ZL;
$MB = isset($_SERVER["\x52\x45\x51\125\105\123\x54\137\x55\x52\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\x51\x55\x45\123\124\137\x55\x52\x49"])) : '';
$jd = add_query_arg(array("\160\141\147\x65" => "\141\x64\144\157\156", "\x61\x64\x64\x6f\x6e" => "\163\x65\x6c\145\x63\164\x65\x64\x63\x6f\x75\156\x74\162\x79\x63\x6f\144\145"), $MB);
$cr = get_mo_option("\x6d\157\x5f\164\x72\141\156\163\x61\x63\164\x69\157\x6e\137\154\x6f\147\163\x5f\x6d\x6f\x64\x61\154\137\144\151\x73\155\x69\x73\163\x65\144\x5f\x74\163");
$ci = get_mo_option("\x69\163\137\x6d\157\137\162\x65\160\x6f\x72\x74\137\x65\156\141\x62\154\145\144");
$VJ = FormList::instance();
$RX = $VJ->get_enabled_forms();
$pz = !empty($RX);
$Pn = !$ci && $NO && $un && "\x6d\157\x72\145\160\157\162\164\151\x6e\x67" !== $l3 && !$fc && $pz && (empty($cr) || (int) $nx - (int) $cr > 7 * DAY_IN_SECONDS);
$ig = add_query_arg(array("\x70\141\147\x65" => "\155\157\162\x65\160\x6f\x72\164\151\x6e\x67"), $MB);
$ZV = false;
$cs = null;
if ($NO && is_array($XC) && $DR + $pD <= 50 && ("\x4d\x6f\107\x61\x74\x65\x77\141\x79" === $xE || $o5)) {
    goto xZ;
}
$ed = array("\62\61" => "\x35\x30", "\62" => "\x31\60", "\60" => "\61");
update_mo_option("\x6d\157\137\164\162\141\x6e\163\x61\143\164\151\x6f\156\137\x6e\x6f\x74\151\x63\145", $ed);
goto q2;
xZ:
$Oz = $DR + $pD;
foreach ($XC as $j1 => $no) {
    if (!(in_array($no, $XC, true) && $Oz <= $no && $Oz >= $j1)) {
        goto Fh;
    }
    $ZV = true;
    $cs = $j1;
    goto oV;
    Fh:
    tb:
}
oV:
q2:
require MOV_DIR . "\166\151\x65\167\163\57\x74\151\164\x6c\x65\142\141\x72\56\x70\150\160";
