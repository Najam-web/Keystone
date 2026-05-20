<?php
/**
 * Plugin Name: Email Verification / SMS Verification / Mobile Verification
 * Plugin URI: http://miniorange.com
 * Description: Email & SMS OTP Verification for all forms. WooCommerce SMS Notification. PasswordLess Login. External Gateway for OTP Verification. 24/7 support.
 * Version: 15.4.0
 * Author: miniOrange
 * Author URI: http://miniorange.com
 * Text Domain: miniorange-otp-verification
 * Domain Path: /lang
 * WC requires at least: 2.0.0
 * WC tested up to: 8.2.1
 * License: miniOrange
 * License URI: https://miniorange.com/usecases/miniOrange_User_Agreement.pdf
 *
 * @package miniorange-otp-verification
 */


use OTP\MoInit;
if (defined("\101\102\x53\120\x41\x54\110")) {
    goto Zs3;
}
exit;
Zs3:
define("\x4d\117\x56\137\x50\x4c\x55\x47\x49\x4e\x5f\x4e\x41\115\105", plugin_basename(__FILE__));
$Hm = substr(MOV_PLUGIN_NAME, 0, strpos(MOV_PLUGIN_NAME, "\x2f"));
define("\115\x4f\126\x5f\x4e\x41\115\x45", $Hm);
add_action("\x62\x65\x66\x6f\x72\x65\x5f\x77\157\x6f\x63\157\155\x6d\x65\162\x63\145\x5f\x69\x6e\151\164", function () {
    if (!class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        goto Aof;
    }
    \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility("\143\x75\163\164\x6f\155\137\x6f\x72\x64\x65\162\137\164\x61\x62\154\x65\x73", __FILE__, true);
    Aof:
});
function update_notification_settings_option($lH)
{
    $qsj = $lH . "\x5f\x6f\160\x74\x69\x6f\156";
    if (!(empty(get_option($qsj)) && !empty(get_option($lH)))) {
        goto XUu;
    }
    $sR3 = (array) get_option($lH);
    unset($sR3["\137\x5f\120\x48\x50\137\111\156\x63\157\155\x70\154\145\x74\x65\x5f\103\154\x61\163\163\x5f\x4e\141\x6d\145"]);
    $HAe = array();
    foreach ($sR3 as $ST1 => $c0c) {
        $MN2 = (array) $c0c;
        unset($MN2["\137\137\120\x48\x50\137\x49\x6e\x63\157\155\160\x6c\145\x74\145\137\103\154\x61\163\163\137\x4e\141\155\x65"]);
        $HAe[$ST1] = $MN2;
        mCJ:
    }
    AyH:
    update_option($lH, $HAe);
    XUu:
}
update_notification_settings_option("\155\x6f\137\167\143\x5f\163\155\x73\x5f\156\157\164\x69\146\x69\143\141\x74\x69\x6f\156\x5f\163\145\164\x74\151\156\147\x73");
update_notification_settings_option("\x6d\x6f\137\165\x6d\x5f\x73\x6d\163\137\156\x6f\164\x69\146\x69\x63\x61\x74\151\157\156\x5f\x73\145\164\x74\151\156\147\163");
if (!file_exists(plugin_dir_path(__FILE__) . "\154\151\142\57\154\x69\143\x65\x6e\163\x65\57\x61\165\x74\157\154\x6f\x61\144\145\162\56\160\x68\x70")) {
    goto AOQ;
}
require_once "\x6c\x69\x62\57\154\151\x63\145\156\x73\x65\57\141\165\164\157\154\x6f\141\144\145\x72\56\160\150\x70";
AOQ:
require_once "\141\165\164\x6f\154\157\x61\144\x2e\160\150\160";
MoInit::instance();
