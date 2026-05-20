<?php


if (defined("\x41\102\123\120\101\x54\x48")) {
    goto z4;
}
exit;
z4:
$ur = isset($_SERVER["\x52\x45\x51\125\x45\x53\x54\137\125\122\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\x51\x55\105\x53\124\x5f\125\x52\111"])) : '';
$qe = add_query_arg(array("\141\x64\144\157\156" => "\x77\x6f\157\143\157\155\x6d\145\x72\143\145\x5f\156\x6f\x74\x69\x66"), $ur);
$jp = add_query_arg(array("\x61\x64\144\157\x6e" => "\143\165\x73\x74\x6f\155"), $ur);
$X_ = add_query_arg(array("\x61\144\x64\x6f\156" => "\x75\x6d\137\156\157\164\x69\x66"), $ur);
$P0 = add_query_arg(array("\x61\x64\x64\x6f\156" => "\x75\155\160\162\x5f\156\x6f\164\x69\x66"), $ur);
$si = add_query_arg(array("\141\144\144\x6f\156" => "\167\x63\160\162\x5f\x6e\157\x74\151\x66"), $ur);
if (!isset($_GET["\141\x64\144\157\x6e"])) {
    goto dN;
}
return;
dN:
require_once MOV_DIR . "\x76\x69\x65\x77\163\57\x61\144\144\x2d\157\156\x2e\x70\x68\160";
