<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\x41\x42\123\x50\101\x54\110")) {
    goto yv2;
}
exit;
yv2:
$TF = get_wc_option("\x6e\x6f\164\x69\x66\151\143\141\x74\151\x6f\156\137\x73\145\x74\164\x69\x6e\147\163\137\157\x70\164\x69\x6f\156");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_order_on_hold_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\137\163\x6d\x73\x62\x6f\x64\x79";
$KQ_ = $zad->page . "\x5f\163\x6d\x73\x5f\x74\x61\147\x73";
$LZ = $zad->page . "\137\x74\145\155\x70\154\141\164\145\x5f\x6e\x61\x6d\x65";
$N2o = $zad->page . "\137\x72\145\143\x69\x70\x69\x65\156\x74";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\x63\x68\x65\143\x6b\x65\x64" : '';
require MSN_DIR . "\x2f\166\151\145\x77\x73\x2f\163\x6d\x73\156\x6f\x74\x69\x66\x69\x63\141\x74\x69\157\156\x73\x2f\167\143\x2d\x63\x75\163\x74\x6f\x6d\145\162\x2d\163\155\x73\55\x74\145\155\160\154\x61\164\145\x2e\160\x68\160";
