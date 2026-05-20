<?php


if (defined("\x41\x42\x53\120\x41\124\110")) {
    goto AfY;
}
exit;
AfY:
define("\115\123\116\137\x44\x49\x52", plugin_dir_path(__FILE__));
define("\x4d\123\x4e\x5f\x55\122\114", plugin_dir_url(__FILE__));
define("\115\123\116\x5f\x56\105\122\123\x49\117\x4e", "\x31\x2e\60\56\60");
define("\x57\x43\137\115\123\x4e\x5f\x4a\x53\x5f\x55\x52\114", MSN_URL . "\151\x6e\143\154\165\x64\145\x73\x2f\x6a\x73\57\155\157\x5f\x77\143\137\163\x65\164\x74\151\156\x67\x73\56\x6d\151\x6e\x2e\152\163");
function get_wc_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\155\x6f\137\167\143\137\163\x6d\x73\137" : $rs) . $xf;
    return get_mo_option($xf, '');
}
function update_wc_option($lH, $no, $rs = null)
{
    $lH = (null === $rs ? "\x6d\157\137\167\x63\x5f\x73\x6d\163\137" : $rs) . $lH;
    update_mo_option($lH, $no, '');
}
