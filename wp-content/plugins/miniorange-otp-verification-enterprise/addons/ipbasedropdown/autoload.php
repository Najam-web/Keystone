<?php


if (defined("\101\x42\123\x50\101\x54\110")) {
    goto Pk;
}
exit;
Pk:
define("\x49\102\103\x5f\x44\x49\122", plugin_dir_path(__FILE__));
define("\x49\x42\x43\137\125\122\114", plugin_dir_url(__FILE__));
function get_ipbase_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\155\x6f\137\163\x63\x5f\143\157\x64\145\137" : $rs) . $xf;
    return get_mo_option($xf, '');
}
function update_ipbase_option($lH, $no, $rs = null)
{
    $lH = (null === $rs ? "\155\x6f\x5f\x73\x63\137\x63\157\144\x65\x5f" : $rs) . $lH;
    update_mo_option($lH, $no, '');
}
