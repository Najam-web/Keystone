<?php


if (defined("\101\102\123\x50\x41\124\x48")) {
    goto QN;
}
exit;
QN:
use ROC\Handler\ResendControlAddonHandler;
$I2 = ResendControlAddonHandler::instance()->moAddOnV();
$tc = !$I2 ? "\144\151\x73\x61\x62\154\x65\x64" : '';
$YV = MO_ROC_DIR . "\x63\157\x6e\x74\x72\157\154\x6c\x65\162\163\57";
$MB = isset($_SERVER["\x52\x45\x51\125\105\x53\124\x5f\125\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\x52\x45\121\x55\x45\x53\124\137\125\122\111"])) : '';
$ZL = add_query_arg(array("\160\x61\147\145" => "\x61\x64\x64\x6f\156"), remove_query_arg("\x61\x64\144\157\156", $MB));
if (!isset($_GET["\141\x64\x64\x6f\x6e"])) {
    goto p3;
}
switch ($_GET["\x61\144\144\x6f\156"]) {
    case "\157\x74\160\x5f\143\157\x6e\x74\162\x6f\154":
        include $YV . "\x63\154\x61\163\163\x2d\154\151\155\x69\164\x63\x6f\x6e\164\162\x6f\154\x2e\x70\150\x70";
        goto ay;
}
Bp:
ay:
p3:
