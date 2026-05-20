<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\x41\x42\x53\x50\x41\124\110")) {
    goto oyW;
}
exit;
oyW:
$TF = get_wc_option("\156\157\x74\151\146\151\x63\141\164\151\157\x6e\x5f\163\145\164\164\151\x6e\x67\x73\137\x6f\x70\x74\151\157\x6e");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_order_completed_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\x5f\x73\155\x73\142\157\x64\x79";
$KQ_ = $zad->page . "\x5f\163\155\163\137\x74\x61\147\x73";
$LZ = $zad->page . "\x5f\164\145\x6d\160\x6c\x61\164\145\137\x6e\141\x6d\x65";
$N2o = $zad->page . "\x5f\162\x65\143\151\x70\x69\145\156\164";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\x63\150\x65\x63\153\145\x64" : '';
require MSN_DIR . "\57\166\x69\x65\167\163\x2f\163\x6d\163\156\x6f\x74\151\146\151\x63\141\x74\151\x6f\156\x73\57\167\x63\55\143\x75\163\164\157\x6d\x65\162\x2d\x73\x6d\x73\55\x74\145\x6d\x70\x6c\141\164\145\56\x70\150\x70";
