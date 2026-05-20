<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\101\102\123\120\x41\x54\110")) {
    goto N0d;
}
exit;
N0d:
$TF = get_wc_option("\156\x6f\x74\151\146\x69\143\141\164\151\x6f\156\x5f\x73\145\x74\164\151\x6e\147\163\x5f\157\x70\x74\151\x6f\156");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_order_failed_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\137\163\155\163\x62\157\144\171";
$KQ_ = $zad->page . "\137\163\155\163\x5f\164\x61\x67\163";
$LZ = $zad->page . "\x5f\164\x65\x6d\x70\154\x61\x74\145\x5f\156\x61\155\145";
$N2o = $zad->page . "\x5f\x72\145\143\151\160\151\x65\156\164";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\143\x68\145\x63\x6b\145\144" : '';
require MSN_DIR . "\57\166\151\145\167\163\57\163\x6d\163\x6e\157\x74\151\146\151\143\x61\164\x69\157\x6e\163\57\x77\x63\x2d\x63\x75\163\x74\x6f\x6d\145\x72\55\163\x6d\x73\x2d\164\145\x6d\x70\154\x61\x74\x65\56\160\150\x70";
