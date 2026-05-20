<?php


if (defined("\101\102\x53\x50\x41\124\x48")) {
    goto cJ;
}
exit;
cJ:
use OTP\Helper\GatewayFunctions;
$p2 = GatewayFunctions::instance();
$p2->show_configuration_page($tc);
