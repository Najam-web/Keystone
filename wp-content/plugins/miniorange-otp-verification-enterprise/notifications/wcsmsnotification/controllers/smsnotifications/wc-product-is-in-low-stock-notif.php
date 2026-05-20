<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\x41\x42\123\x50\101\x54\110")) {
    goto s5k;
}
exit;
s5k:
$TF = get_wc_option("\x6e\x6f\x74\x69\146\x69\143\141\164\151\157\x6e\137\163\145\164\x74\x69\x6e\147\x73\137\157\160\164\x69\157\x6e");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_product_low_stock_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\x5f\163\155\163\142\157\144\x79";
$KQ_ = $zad->page . "\137\163\155\163\x5f\164\141\147\x73";
$LZ = $zad->page . "\x5f\164\x65\x6d\160\x6c\x61\164\145\137\156\141\x6d\145";
$N2o = $zad->page . "\x5f\x72\145\x63\x69\x70\151\x65\156\164";
$IBB = maybe_unserialize($zad->recipient);
$IBB = is_array($IBB) ? implode("\x3b", $IBB) : $IBB;
$R0z = $zad->is_enabled ? "\143\x68\145\143\153\145\x64" : '';
require MSN_DIR . "\x2f\x76\151\145\x77\x73\57\x73\x6d\163\156\x6f\164\x69\146\x69\143\x61\x74\151\157\x6e\x73\x2f\167\x63\55\141\x64\x6d\151\x6e\55\x73\155\163\55\164\145\155\x70\x6c\141\x74\145\56\x70\x68\160";
