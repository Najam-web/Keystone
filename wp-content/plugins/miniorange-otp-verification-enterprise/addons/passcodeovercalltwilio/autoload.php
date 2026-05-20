<?php


if (defined("\101\x42\x53\120\x41\124\110")) {
    goto dX;
}
exit;
dX:
define("\x4d\117\x43\137\x44\x49\122", plugin_dir_path(__FILE__));
define("\115\x4f\x43\x5f\125\122\x4c", plugin_dir_url(__FILE__));
define("\115\117\x43\x5f\x56\105\x52\x53\111\x4f\x4e", "\61\x2e\x30\x2e\x30");
function get_moc_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\155\157\x5f\157\x74\160\137\143\141\x6c\154\x5f" : $rs) . $xf;
    return get_mo_option($xf, '');
}
function update_moc_option($lH, $no, $rs = null)
{
    $lH = (null === $rs ? "\155\157\x5f\157\164\x70\137\x63\x61\x6c\154\137" : $rs) . $lH;
    update_mo_option($lH, $no, '');
}
