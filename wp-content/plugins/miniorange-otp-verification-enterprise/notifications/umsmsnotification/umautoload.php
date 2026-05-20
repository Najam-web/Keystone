<?php


if (defined("\101\x42\x53\x50\101\x54\110")) {
    goto OMq;
}
exit;
OMq:
define("\125\x4d\123\x4e\137\x44\x49\122", plugin_dir_path(__FILE__));
define("\125\x4d\x53\116\x5f\125\x52\x4c", plugin_dir_url(__FILE__));
define("\x55\x4d\x53\x4e\137\126\x45\122\123\111\x4f\116", "\x31\56\60\x2e\60");
function get_umsn_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\x6d\x6f\x5f\165\x6d\137\x73\x6d\x73\137" : $rs) . $xf;
    return get_mo_option($xf, '');
}
function update_umsn_option($lH, $no, $rs = null)
{
    $lH = (null === $rs ? "\x6d\x6f\137\165\155\137\x73\x6d\x73\137" : $rs) . $lH;
    update_mo_option($lH, $no, '');
}
