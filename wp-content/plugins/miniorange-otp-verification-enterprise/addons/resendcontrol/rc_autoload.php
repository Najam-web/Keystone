<?php


use ROC\RcSplClassLoader;
use ROC\Handler\ResendControlAddonHandler;
use OTP\Helper\MoUtility;
use OTP\Helper\AddOnList;
if (defined("\x41\x42\123\x50\101\124\110")) {
    goto Yw;
}
exit;
Yw:
define("\115\x4f\137\122\117\103\137\104\111\x52", plugin_dir_path(__FILE__));
define("\x4d\117\137\122\117\103\x5f\125\x52\114", plugin_dir_url(__FILE__));
if (class_exists("\x4f\x54\120\x5c\110\145\x6c\x70\x65\x72\134\101\144\144\117\156\x4c\151\x73\x74")) {
    goto IH;
}
return;
IH:
require "\x63\154\x61\x73\163\x2d\162\143\163\160\x6c\143\x6c\x61\x73\x73\154\157\x61\144\x65\x72\x2e\x70\150\160";
$NK = new RcSplClassLoader("\122\x4f\x43", realpath(__DIR__ . DIRECTORY_SEPARATOR . "\x2e\x2e"));
$NK->register();
$W0 = AddOnList::instance();
$Ph = ResendControlAddonHandler::instance();
$W0->add($Ph->getAddOnKey(), $Ph);
add_action("\x6d\x6f\137\157\164\160\x5f\x76\x65\162\x69\x66\151\143\x61\x74\151\x6f\156\137\x61\x64\x64\137\157\156\137\x63\157\x6e\164\162\157\x6c\x6c\145\x72", "\x6d\157\x5f\163\x68\x6f\x77\x5f\x61\x64\144\157\156\x5f\163\145\x74\x74\151\x6e\147\x73\x5f\160\141\147\145", 1, 1);
function mo_show_addon_settings_page()
{
    require MO_ROC_DIR . "\143\157\156\x74\162\x6f\x6c\154\x65\x72\x73\57\x6d\141\x69\156\55\x63\157\156\164\x72\157\x6c\x6c\x65\x72\56\x70\x68\160";
}
function get_mo_rc_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\x6d\157\137\162\x63\x5f\x73\155\x73\x5f" : $rs) . $xf;
    return apply_filters("\147\145\164\x5f\x6d\157\137\157\x70\164\151\x6f\x6e", get_site_option($xf));
}
function update_mo_rc_option($lH, $no, $rs = null)
{
    $lH = (null === $rs ? "\x6d\157\137\x72\x63\x5f\x73\155\x73\137" : $rs) . $lH;
    update_site_option($lH, apply_filters("\x75\160\x64\x61\x74\145\137\x6d\x6f\x5f\157\x70\164\151\157\x6e", $no, $lH));
}
function moroc_($xf)
{
    return $xf;
}
function is_morc_polylang_installed()
{
    return function_exists("\160\x6c\x6c\137\x5f") && function_exists("\x70\154\154\x5f\x72\x65\x67\151\x73\x74\145\162\x5f\x73\x74\x72\x69\x6e\x67");
}
