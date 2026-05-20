<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\x41\x42\x53\120\x41\x54\x48")) {
    goto pOa;
}
exit;
pOa:
$TF = get_wc_option("\156\x6f\x74\151\x66\151\x63\141\164\151\x6f\x6e\x5f\x73\x65\164\x74\x69\156\147\x73\137\x6f\x70\164\151\157\x6e");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_order_cancelled_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\137\x73\155\163\142\x6f\x64\171";
$KQ_ = $zad->page . "\137\163\x6d\163\x5f\164\141\147\163";
$LZ = $zad->page . "\x5f\164\145\x6d\160\x6c\x61\x74\x65\137\x6e\x61\155\145";
$N2o = $zad->page . "\x5f\x72\x65\143\x69\160\151\145\156\x74";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\143\x68\145\x63\x6b\145\144" : '';
require MSN_DIR . "\57\166\151\145\167\x73\x2f\163\155\x73\x6e\157\164\151\146\151\x63\141\164\151\x6f\156\163\57\x77\x63\x2d\143\165\163\x74\157\x6d\145\162\55\x73\x6d\163\55\x74\145\x6d\x70\154\141\164\145\56\160\150\160";
