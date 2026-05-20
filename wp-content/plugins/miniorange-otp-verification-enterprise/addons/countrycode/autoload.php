<?php


if (defined("\x41\102\x53\x50\101\x54\x48")) {
    goto KS;
}
exit;
KS:
define("\x53\x43\x5f\104\111\x52", plugin_dir_path(__FILE__));
define("\x53\x43\137\125\122\114", plugin_dir_url(__FILE__));
function get_sc_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\x6d\x6f\x5f\163\143\x5f\143\157\144\145\x5f" : $rs) . $xf;
    return get_mo_option($xf, '');
}
function update_sc_option($lH, $no, $rs = null)
{
    $lH = (null === $rs ? "\155\x6f\x5f\x73\x63\x5f\x63\157\144\145\137" : $rs) . $lH;
    update_mo_option($lH, $no, '');
}
