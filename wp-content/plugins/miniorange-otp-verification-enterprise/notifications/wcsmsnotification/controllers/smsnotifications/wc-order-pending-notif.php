<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\101\x42\123\x50\x41\x54\x48")) {
    goto xKp;
}
exit;
xKp:
$TF = get_wc_option("\x6e\x6f\164\x69\x66\151\x63\x61\x74\151\x6f\156\137\x73\x65\x74\164\151\156\147\x73\137\157\x70\164\151\157\156");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_order_pending_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\137\x73\x6d\x73\142\x6f\x64\171";
$KQ_ = $zad->page . "\x5f\x73\155\163\137\164\x61\x67\x73";
$LZ = $zad->page . "\137\x74\x65\x6d\160\x6c\141\x74\x65\x5f\156\141\155\x65";
$N2o = $zad->page . "\x5f\162\x65\x63\151\160\151\x65\156\x74";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\143\x68\145\x63\x6b\145\x64" : '';
require MSN_DIR . "\57\166\151\145\x77\163\57\x73\155\163\156\157\164\x69\146\151\143\141\164\151\157\156\163\57\x77\x63\55\x63\165\x73\164\157\155\145\162\55\x73\155\x73\x2d\164\x65\155\160\154\141\x74\145\56\160\x68\160";
