<?php


use OTP\Notifications\UmSMSNotification\Handler\UltimateMemberSMSNotificationsHandler;
if (defined("\x41\102\x53\120\101\124\x48")) {
    goto x_2;
}
exit;
x_2:
$Ph = UltimateMemberSMSNotificationsHandler::instance();
$I2 = $Ph->moAddOnV();
$nA = wp_get_current_user();
$znC = UMSN_DIR . "\143\x6f\x6e\x74\162\157\x6c\154\x65\162\x73\57";
$ZL = add_query_arg(array("\x70\x61\x67\x65" => "\141\144\x64\157\x6e"), remove_query_arg("\141\144\x64\x6f\156", isset($_SERVER["\122\x45\x51\x55\x45\x53\124\137\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\x45\x51\125\x45\x53\124\x5f\125\x52\x49"])) : ''));
require $znC . "\165\155\55\x73\x6d\163\55\156\x6f\x74\x69\x66\151\x63\141\164\x69\x6f\156\56\x70\150\160";
