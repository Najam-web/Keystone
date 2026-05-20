<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\101\x42\123\x50\x41\x54\x48")) {
    goto W5o;
}
exit;
W5o:
$TF = get_wc_option("\x6e\x6f\164\151\146\151\143\x61\x74\151\x6f\x6e\x5f\163\145\x74\x74\151\156\147\163\x5f\157\160\x74\151\x6f\156");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_customer_note_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\x5f\163\155\x73\142\157\x64\171";
$KQ_ = $zad->page . "\137\x73\155\x73\137\x74\x61\x67\x73";
$LZ = $zad->page . "\137\x74\145\x6d\160\154\x61\164\x65\137\x6e\141\155\145";
$N2o = $zad->page . "\137\162\x65\x63\151\x70\151\x65\156\164";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\x63\150\x65\x63\x6b\145\x64" : '';
require MSN_DIR . "\57\x76\x69\145\x77\x73\57\x73\x6d\x73\156\x6f\x74\151\146\x69\143\141\x74\151\157\x6e\x73\x2f\x77\143\x2d\x63\165\163\164\x6f\155\x65\x72\55\163\x6d\163\x2d\x74\x65\x6d\160\154\141\x74\x65\56\160\150\160";
