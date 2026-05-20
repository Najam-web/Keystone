<?php


if (defined("\101\x42\x53\120\x41\x54\x48")) {
    goto lEl;
}
exit;
lEl:
use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Notifications\UmSMSNotification\Helper\UltimateMemberNotificationsList;
$TF = maybe_unserialize(get_umsn_option("\156\157\164\x69\146\x69\143\x61\x74\x69\x6f\156\x5f\x73\145\164\x74\151\x6e\147\x73\137\157\x70\164\151\x6f\156"));
$TF = $TF ? $TF : UltimateMemberNotificationsList::instance();
$mRL = '';
$zad = $TF->get_um_new_customer_notif();
$F6S = $zad->page;
$zLj = $zad->page . "\x5f\163\155\x73\x62\157\x64\x79";
$N2o = $zad->page . "\137\162\145\143\151\160\x69\x65\x6e\x74";
$IBB = maybe_unserialize($zad->recipient);
$IBB = MoUtility::is_blank($IBB) ? "\155\157\142\x69\x6c\145\x5f\x6e\x75\x6d\142\x65\162" : $IBB;
$R0z = $zad->is_enabled ? "\x63\x68\145\x63\153\x65\144" : '';
require UMSN_DIR . "\x2f\x76\151\x65\x77\x73\57\x73\155\x73\156\157\164\151\x66\151\x63\x61\164\x69\x6f\156\x73\x2f\165\155\55\143\x75\163\164\157\155\145\162\55\x73\x6d\x73\55\x74\145\x6d\x70\154\x61\x74\x65\x2e\x70\150\160";
