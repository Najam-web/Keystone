<?php


use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\WcSMSNotification\Helper\WooCommerceNotificationsList;
if (defined("\101\x42\x53\x50\101\124\110")) {
    goto HmA;
}
exit;
HmA:
$TF = get_wc_option("\x6e\157\164\x69\146\151\143\141\x74\151\157\156\137\163\x65\164\x74\x69\x6e\x67\x73\137\157\x70\164\151\157\156");
$TF = $TF ? maybe_unserialize($TF) : WooCommerceNotificationsList::instance();
$zad = $TF->get_wc_product_out_of_stock_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\137\163\155\x73\142\x6f\144\x79";
$KQ_ = $zad->page . "\x5f\163\x6d\163\137\x74\141\147\163";
$LZ = $zad->page . "\x5f\x74\x65\155\160\x6c\x61\164\145\137\x6e\x61\155\x65";
$N2o = $zad->page . "\137\162\145\143\151\x70\151\145\156\164";
$IBB = maybe_unserialize($zad->recipient);
$IBB = is_array($IBB) ? implode("\x3b", $IBB) : $IBB;
$R0z = $zad->is_enabled ? "\143\x68\145\x63\153\145\144" : '';
require MSN_DIR . "\x2f\166\151\145\167\163\57\163\x6d\163\156\x6f\x74\151\x66\151\143\141\x74\x69\x6f\x6e\163\57\x77\x63\55\141\x64\155\x69\x6e\55\163\155\x73\55\x74\x65\155\160\x6c\x61\164\145\56\x70\150\x70";
