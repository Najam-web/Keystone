<?php


use OTP\Helper\FormList;
use OTP\Helper\FormSessionData;
use OTP\Helper\MoUtility;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\MoOTPSplClassLoader;
use OTP\LicenseLibrary\Classes\Mo_License_Library;
use OTP\Helper\MoConstants;
if (defined("\x41\x42\123\x50\x41\124\110")) {
    goto Ll;
}
exit;
Ll:
define("\115\117\x56\137\x44\x49\x52", plugin_dir_path(__FILE__));
define("\x4d\117\126\137\x55\122\x4c", plugin_dir_url(__FILE__));
$DD = json_decode(initialize_package_json());
define("\x4d\117\x56\137\126\x45\122\123\111\117\x4e", $DD->version);
define("\115\x4f\x56\137\x54\131\120\105", $DD->type);
define("\115\117\126\x5f\x48\117\123\124", $DD->hostname);
define("\115\117\126\137\x50\117\122\124\101\114", $DD->portal);
define("\115\117\x56\x5f\104\105\x46\x41\125\x4c\x54\x5f\x43\x55\x53\124\117\115\105\x52\113\x45\x59", $DD->dcustomerkey);
define("\x4d\117\x56\x5f\x44\105\x46\101\125\x4c\x54\x5f\x41\120\111\x4b\105\x59", $DD->dapikey);
define("\115\x4f\126\137\x53\123\x4c\137\x56\105\122\x49\x46\x59", $DD->sslverify);
define("\115\x4f\126\137\x43\x53\123\x5f\x55\x52\x4c", MOV_URL . "\151\x6e\143\154\165\x64\x65\163\57\x63\163\163\57\x6d\x6f\137\143\165\x73\164\x6f\x6d\145\x72\137\x76\x61\x6c\151\x64\141\164\151\157\156\137\x73\x74\171\x6c\x65\x2e\x6d\151\156\56\143\x73\x73\x3f\x76\145\162\163\151\157\156\75" . MOV_VERSION);
define("\115\x4f\x56\x5f\106\x4f\x52\115\x5f\x43\123\123", MOV_URL . "\x69\156\x63\x6c\165\144\x65\x73\57\x63\x73\163\x2f\155\x6f\x5f\146\157\x72\x6d\x73\x5f\143\x73\x73\x2e\155\x69\156\56\x63\163\x73\x3f\x76\x65\162\x73\x69\157\156\75" . MOV_VERSION);
define("\115\x4f\x5f\x49\116\x54\x54\105\114\x49\x4e\120\x55\124\137\103\x53\x53", MOV_URL . "\x69\x6e\x63\x6c\x75\144\145\163\x2f\143\163\163\57\151\156\164\154\124\145\x6c\111\x6e\x70\165\x74\56\155\x69\156\x2e\x63\163\163\77\166\145\x72\163\151\x6f\x6e\75" . MOV_VERSION);
define("\x4d\x4f\x56\x5f\112\123\137\x55\x52\114", MOV_URL . "\x69\156\x63\x6c\x75\144\x65\163\x2f\152\x73\57\x73\145\x74\164\x69\x6e\147\x73\56\155\151\156\x2e\152\163\77\x76\145\x72\x73\x69\157\156\75" . MOV_VERSION);
define("\x4d\117\126\x5f\x46\105\x45\x44\102\101\x43\x4b\x5f\112\123", MOV_URL . "\x69\156\143\154\165\144\145\163\x2f\x6a\x73\57\x6d\157\x5f\146\x65\x65\x64\x62\141\x63\153\x2e\155\x69\x6e\x2e\152\163\77\x76\145\162\163\x69\157\x6e\75" . MOV_VERSION);
define("\x56\x41\114\x49\x44\101\124\111\117\116\137\x4a\123\x5f\x55\122\x4c", MOV_URL . "\x69\156\x63\154\x75\144\x65\x73\x2f\152\x73\x2f\146\157\162\x6d\126\141\x6c\x69\144\x61\164\151\x6f\156\x2e\155\x69\x6e\56\152\x73\x3f\x76\x65\162\163\x69\x6f\x6e\75" . MOV_VERSION);
define("\115\117\x5f\x49\x4e\124\x54\x45\x4c\111\116\120\x55\x54\x5f\112\x53", MOV_URL . "\x69\156\143\x6c\x75\144\145\163\x2f\x6a\163\57\x69\x6e\x74\x6c\124\x65\x6c\111\156\x70\165\164\x2e\x6d\151\156\x2e\x6a\163\77\166\x65\x72\x73\x69\157\156\75" . MOV_VERSION);
define("\x4d\117\x5f\x44\122\x4f\x50\x44\x4f\x57\116\137\x4a\x53", MOV_URL . "\x69\156\x63\154\165\x64\145\x73\x2f\x6a\163\57\144\162\157\160\x64\157\167\156\x2e\155\x69\156\x2e\x6a\163\x3f\166\145\162\x73\151\x6f\156\x3d" . MOV_VERSION);
define("\115\x4f\126\137\114\x4f\101\104\x45\122\x5f\125\x52\114", MOV_URL . "\x69\x6e\x63\154\x75\144\145\x73\x2f\x69\155\141\147\145\163\x2f\154\x6f\x61\144\x65\x72\x2e\147\x69\x66");
define("\115\x4f\x56\x5f\x44\x4f\116\x41\x54\x45", MOV_URL . "\x69\156\143\x6c\165\144\x65\x73\x2f\x69\x6d\x61\147\x65\x73\57\x64\x6f\x6e\x61\164\x65\56\x70\x6e\147");
define("\x4d\x4f\x56\137\x50\x41\131\x50\x41\x4c", MOV_URL . "\151\x6e\x63\x6c\x75\x64\145\163\x2f\151\x6d\x61\147\x65\x73\x2f\160\141\x79\160\141\154\56\x70\156\x67");
define("\115\117\x56\137\127\x48\x41\x54\123\x41\x50\120", MOV_URL . "\x69\156\143\x6c\165\144\145\163\x2f\x69\155\x61\x67\x65\x73\57\164\157\x75\162\x49\x63\x6f\156\x73\57\x77\150\x61\164\x73\101\160\x70\56\x73\x76\x67");
define("\x4d\x4f\126\x5f\x4e\x45\x54\x42\101\x4e\x4b", MOV_URL . "\151\156\x63\154\165\x64\x65\163\57\x69\155\141\x67\145\163\x2f\x6e\x65\164\x62\141\156\153\x69\156\147\x2e\160\156\x67");
define("\115\x4f\x56\137\103\x41\122\x44", MOV_URL . "\x69\156\143\154\165\144\x65\163\57\151\155\141\x67\145\x73\x2f\143\x61\162\144\x2e\x70\156\147");
define("\115\117\x56\x5f\x4c\117\x47\117\137\x55\x52\x4c", MOV_URL . "\x69\x6e\x63\x6c\x75\144\x65\x73\x2f\x69\x6d\x61\147\x65\x73\x2f\154\157\x67\x6f\56\160\x6e\x67");
define("\115\117\x56\137\111\103\117\116", MOV_URL . "\x69\156\x63\x6c\x75\x64\x65\x73\x2f\x69\x6d\141\147\x65\163\57\155\x69\156\151\x6f\x72\x61\x6e\x67\x65\x5f\x69\143\x6f\x6e\x2e\x70\156\147");
define("\115\x4f\126\137\111\103\117\116\137\x47\x49\x46", MOV_URL . "\151\x6e\x63\154\165\144\145\x73\x2f\151\x6d\x61\x67\x65\x73\57\155\x6f\137\151\143\157\x6e\56\147\x69\146");
define("\115\117\x5f\103\125\x53\x54\117\x4d\137\106\117\x52\x4d", MOV_URL . "\x69\156\143\x6c\x75\x64\145\x73\57\x6a\163\57\143\x75\x73\164\157\155\106\157\x72\155\56\x6a\x73\77\166\x65\x72\163\x69\157\156\x3d" . MOV_VERSION);
define("\115\117\126\x5f\101\x44\x44\117\116\137\104\111\x52", MOV_DIR . "\141\144\144\x6f\x6e\163\57");
define("\115\x4f\x56\137\125\123\105\137\120\x4f\114\131\x4c\x41\116\x47", true);
define("\115\x4f\x5f\124\105\x53\124\x5f\115\117\x44\x45", $DD->testmode);
define("\115\x4f\x5f\106\101\x49\x4c\137\x4d\x4f\104\105", $DD->failmode);
define("\x4d\117\x56\x5f\123\x45\123\x53\x49\x4f\x4e\x5f\x54\131\120\105", $DD->session);
define("\x4d\117\126\x5f\x4d\101\x49\x4c\137\x4c\117\x47\x4f", MOV_URL . "\151\x6e\143\x6c\x75\x64\x65\163\x2f\x69\x6d\141\147\x65\163\57\155\x6f\x5f\163\165\160\160\x6f\162\164\x5f\x69\143\x6f\x6e\56\x70\156\x67");
define("\115\117\x56\x5f\117\106\106\x45\x52\123\x5f\x4c\x4f\x47\117", MOV_URL . "\151\x6e\143\x6c\165\x64\x65\163\x2f\x69\x6d\x61\x67\x65\163\x2f\155\157\x5f\x73\x61\x6c\x65\137\x69\x63\x6f\x6e\x2e\x70\156\147");
define("\x4d\117\x56\137\106\105\101\x54\125\122\x45\123\x5f\107\122\x41\x50\110\111\x43", MOV_URL . "\x69\156\x63\154\165\x64\145\163\57\x69\x6d\141\147\145\163\x2f\x6d\x6f\137\x66\x65\141\x74\x75\x72\x65\x73\137\147\162\x61\160\x68\151\x63\56\x70\156\147");
define("\115\117\x56\x5f\x54\x59\120\105\x5f\x50\114\x41\x4e", $DD->typeplan);
define("\x4d\x4f\x56\137\x4c\111\103\105\x4e\x53\x45\137\116\101\x4d\105", $DD->licensename);
define("\115\117\x56\x5f\x43\x53\123", MOV_URL . "\151\x6e\143\154\165\x64\x65\x73\x2f\143\x73\x73\x2f\x6d\157\x5f\146\x65\145\x64\142\x61\143\x6b\137\156\157\164\151\x63\x65\x2e\155\x69\x6e\56\x63\163\163\x3f\x76\x65\162\163\151\x6f\x6e\75" . MOV_VERSION);
define("\x4d\x4f\x56\x5f\115\101\x49\x4e\x5f\x43\x53\123", MOV_URL . "\x69\x6e\x63\x6c\165\144\145\163\x2f\x63\x73\163\x2f\x6d\x6f\x2d\x6d\141\x69\x6e\x2e\x6d\x69\156\56\143\163\163\x3f\166\x65\162\x73\x69\157\156\x3d" . MOV_VERSION);
require "\143\154\141\x73\x73\55\155\157\x6f\164\160\163\160\154\x63\154\141\163\163\x6c\157\141\144\145\x72\x2e\160\x68\160";
$NK = new MoOTPSplClassLoader("\117\x54\x50", realpath(__DIR__ . DIRECTORY_SEPARATOR . "\56\56"));
$NK->register();
require_once "\166\x69\145\167\x73\57\143\x6f\155\155\x6f\156\55\145\x6c\x65\x6d\x65\x6e\164\x73\x2e\x70\150\x70";
if (!file_exists(MOV_DIR . MoConstants::LICENCE_SERVICE_FILE)) {
    goto LU;
}
new Mo_License_Library();
LU:
$Jd = "\162\145\x73\145\x6e\144\x63\x6f\156\164\162\157\154\57\x6d\x69\x6e\x69\157\x72\141\156\147\x65\x2d\162\x63\x2d\166\x61\x6c\151\x64\141\164\151\157\x6e\56\160\x68\160";
if (!function_exists("\x64\x65\141\143\x74\151\x76\141\x74\x65\137\160\154\165\x67\151\x6e\163")) {
    require_once ABSPATH . "\x77\160\x2d\141\x64\x6d\x69\x6e\x2f\151\156\x63\154\x75\x64\x65\x73\x2f\x70\154\165\x67\x69\x6e\x2e\x70\x68\x70";
}
if (!function_exists("\151\x73\137\160\x6c\165\147\151\x6e\x5f\141\x63\x74\x69\x76\145")) {
    include_once ABSPATH . "\x77\x70\55\141\144\x6d\x69\156\57\x69\156\x63\x6c\x75\x64\x65\x73\x2f\x70\154\x75\147\151\156\56\x70\150\x70";
}
if (!is_plugin_active($Jd)) {
    goto jC;
}
deactivate_plugins($Jd);
jC:
function initialize_forms()
{
    $SJ = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(MOV_DIR . "\150\x61\156\144\154\x65\162\x2f\x66\157\x72\x6d\x73", RecursiveDirectoryIterator::SKIP_DOTS), RecursiveIteratorIterator::LEAVES_ONLY);
    foreach ($SJ as $nT) {
        $e9 = $nT->getFilename();
        $e9 = str_replace("\x63\x6c\x61\x73\x73\55", '', $e9);
        if (!("\x6d\157\x77\143\x63\150\145\x63\x6b\x6f\165\x74\x6e\145\x77\x2e\x70\x68\x70" === $e9 || "\x77\x6f\x6f\x63\x6f\155\155\x65\162\x63\145\143\x68\x65\143\153\x6f\165\164\146\x6f\162\155\56\160\150\160" === $e9)) {
            goto hX;
        }
        $zG = mo_is_block_based_checkout() ? "\117\x54\120\134\x48\x61\x6e\144\154\145\x72\x5c\x46\157\x72\x6d\163\x5c" . str_replace("\56\160\150\160", '', "\x6d\x6f\x77\143\143\x68\x65\x63\x6b\x6f\165\164\156\145\x77\56\160\x68\x70") : "\x4f\x54\120\134\x48\x61\x6e\144\154\145\x72\x5c\x46\x6f\162\x6d\163\134" . str_replace("\x2e\160\x68\x70", '', "\167\x6f\x6f\x63\157\x6d\x6d\145\x72\x63\x65\143\x68\x65\143\153\157\x75\164\146\157\162\x6d\56\160\x68\160");
        hX:
        $zG = "\117\x54\x50\x5c\x48\141\x6e\144\x6c\145\x72\134\106\x6f\x72\155\x73\x5c" . str_replace("\56\160\150\x70", '', $e9);
        $rx = FormList::instance();
        $VJ = $zG::instance();
        $rx->add($VJ->get_form_key(), $VJ);
        cu:
    }
    rp:
}
function mo_is_block_based_checkout()
{
    if (!function_exists("\x69\x73\x5f\x70\154\x75\147\x69\156\x5f\141\143\164\151\x76\x65")) {
        include_once ABSPATH . "\167\x70\55\141\x64\155\151\x6e\x2f\x69\x6e\143\x6c\165\144\145\163\x2f\x70\154\165\x67\x69\156\56\160\150\160";
    }
    if (is_plugin_active("\167\157\157\x63\157\155\155\x65\162\x63\145\57\167\157\x6f\143\157\155\155\x65\162\143\145\56\160\150\160")) {
        goto yJ;
    }
    return false;
    yJ:
    if (!class_exists(Automattic\WooCommerce\Internal\Utilities\BlocksUtil::class)) {
        goto BY;
    }
    return WC_Blocks_Utils::has_block_in_page(wc_get_page_id("\x63\x68\x65\143\x6b\157\165\164"), "\167\x6f\x6f\x63\157\155\155\x65\162\143\x65\57\x63\150\145\143\153\157\x75\x74");
    BY:
}
function admin_post_url()
{
    return admin_url("\x61\x64\155\x69\x6e\55\x70\x6f\163\164\x2e\160\150\x70");
}
function wp_ajax_url()
{
    return admin_url("\x61\x64\155\151\x6e\55\x61\152\141\x78\x2e\160\x68\x70");
}
function mo_($xf)
{
    return $xf;
}
function mo_esc_string($xf, $Tm)
{
    if ("\141\164\164\x72" === $Tm) {
        goto Ok;
    }
    if ("\165\x72\154" === $Tm) {
        goto eh;
    }
    goto tH;
    Ok:
    return esc_attr($xf);
    goto tH;
    eh:
    return esc_url($xf);
    tH:
    return esc_attr($xf);
}
function get_mo_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\155\157\137\143\165\x73\164\x6f\155\145\162\x5f\166\x61\x6c\x69\144\x61\164\x69\x6f\156\137" : $rs) . $xf;
    return apply_filters("\x67\145\x74\x5f\x6d\x6f\137\x6f\x70\164\x69\157\x6e", get_site_option($xf));
}
function update_mo_option($xf, $no, $rs = null)
{
    $xf = (null === $rs ? "\x6d\x6f\137\143\x75\163\164\157\155\145\162\x5f\166\x61\154\x69\x64\x61\x74\151\x6f\x6e\x5f" : $rs) . $xf;
    update_site_option($xf, apply_filters("\165\x70\x64\x61\x74\145\x5f\155\157\x5f\157\x70\x74\151\x6f\x6e", $no, $xf));
}
function delete_mo_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\155\157\137\143\165\x73\x74\x6f\155\145\162\x5f\166\141\154\151\x64\141\164\151\x6f\156\137" : $rs) . $xf;
    delete_site_option($xf);
}
function get_mo_class($cx)
{
    $P3 = get_class($cx);
    return substr($P3, strrpos($P3, "\x5c") + 1);
}
function initialize_package_json()
{
    $Dr = wp_json_encode(array("\x6e\141\x6d\145" => "\155\151\156\x69\157\162\x61\156\147\145\x2d\x6f\164\160\x2d\166\145\x72\151\146\151\143\141\164\x69\157\x6e\x2d\x65\x6e\164\x65\162\160\162\x69\163\x65", "\x76\145\162\x73\x69\x6f\156" => "\61\65\x2e\x33\56\x39", "\x74\171\160\145" => "\x45\156\164\145\x72\160\162\x69\163\x65\107\141\x74\145\x77\141\171\x57\x69\x74\x68\101\x64\144\x6f\x6e\x73", "\164\145\163\164\155\157\x64\145" => false, "\x66\x61\x69\x6c\x6d\x6f\x64\145" => false, "\150\157\x73\x74\156\x61\155\145" => "\150\164\164\x70\163\72\57\x2f\154\x6f\147\x69\x6e\x2e\170\x65\143\x75\162\x69\x66\x79\x2e\x63\157\x6d", "\x70\x6f\x72\164\x61\x6c" => "\150\164\164\160\x73\x3a\57\57\x70\157\x72\x74\141\x6c\56\155\151\x6e\x69\157\162\x61\156\x67\x65\x2e\x63\157\x6d", "\144\x63\x75\163\x74\157\155\x65\162\x6b\145\171" => "\61\66\x35\x35\x35", "\144\x61\x70\x69\153\x65\171" => "\146\106\144\x32\130\143\166\x54\x47\104\145\155\x5a\166\142\167\61\142\x63\x55\x65\x73\x4e\112\127\x45\x71\x4b\x62\x62\x55\x71", "\x73\x73\154\x76\x65\x72\x69\146\171" => false, "\163\145\x73\x73\151\x6f\x6e" => "\124\x52\x41\116\123\x49\x45\116\124", "\x74\171\160\x65\160\x6c\x61\x6e" => "\x77\160\137\x65\155\x61\151\154\x5f\x76\x65\x72\151\146\151\143\x61\164\x69\157\156\x5f\x69\x6e\164\162\141\156\145\x74\x5f\145\156\164\x65\x72\x70\162\x69\163\145\137\160\154\141\x6e", "\154\x69\143\x65\156\163\145\x6e\141\x6d\145" => "\127\x50\137\105\x4d\101\111\114\x5f\126\x45\x52\111\x46\x49\103\101\x54\111\117\116\x5f\111\x4e\x54\122\x41\x4e\105\x54\x5f\x45\116\x54\x45\x52\x50\122\111\123\x45\137\x50\114\101\116"));
    return $Dr;
}
