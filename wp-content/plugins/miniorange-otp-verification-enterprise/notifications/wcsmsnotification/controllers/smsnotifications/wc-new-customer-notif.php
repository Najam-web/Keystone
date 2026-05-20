<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\x41\x42\x53\x50\101\x54\x48")) {
    goto MB6;
}
exit;
MB6:
$TF = get_wc_option("\x6e\x6f\164\x69\146\x69\143\141\164\x69\x6f\x6e\x5f\x73\145\164\x74\x69\x6e\147\163\137\157\x70\164\151\x6f\x6e");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$mRL = '';
$zad = $TF->get_wc_new_customer_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\x5f\163\155\x73\142\x6f\144\171";
$KQ_ = $zad->page . "\x5f\163\155\163\x5f\x74\141\x67\x73";
$LZ = $zad->page . "\137\x74\x65\x6d\160\154\141\x74\x65\x5f\x6e\141\155\x65";
$N2o = $zad->page . "\137\162\145\143\151\x70\x69\x65\x6e\164";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\143\150\145\143\153\x65\144" : '';
require MSN_DIR . "\x2f\166\x69\x65\x77\163\x2f\x73\x6d\x73\x6e\157\x74\x69\146\151\x63\x61\164\151\x6f\x6e\x73\x2f\x77\x63\55\x63\x75\163\164\157\x6d\145\162\55\x73\x6d\x73\55\164\x65\155\160\154\x61\164\145\56\x70\x68\160";
