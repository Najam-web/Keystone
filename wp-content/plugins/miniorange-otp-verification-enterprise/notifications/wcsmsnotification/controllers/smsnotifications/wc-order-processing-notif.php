<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\x41\102\123\120\x41\124\110")) {
    goto JUr;
}
exit;
JUr:
$TF = get_wc_option("\x6e\157\x74\x69\146\151\x63\141\164\151\x6f\156\137\x73\145\x74\164\x69\x6e\147\x73\x5f\157\160\164\151\157\x6e");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_order_processing_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\137\163\155\x73\142\x6f\144\171";
$KQ_ = $zad->page . "\x5f\163\155\x73\137\x74\x61\x67\163";
$LZ = $zad->page . "\137\x74\145\155\160\x6c\x61\x74\145\137\x6e\x61\x6d\145";
$N2o = $zad->page . "\137\162\145\143\151\x70\x69\x65\x6e\x74";
$IBB = $zad->recipient;
$R0z = $zad->is_enabled ? "\143\150\x65\143\153\145\x64" : '';
require MSN_DIR . "\57\x76\x69\145\x77\163\x2f\x73\155\x73\156\157\164\x69\146\151\x63\141\164\151\157\156\163\57\167\x63\55\143\x75\x73\x74\157\155\x65\162\55\163\x6d\163\55\164\145\155\160\154\141\x74\x65\x2e\x70\150\160";
