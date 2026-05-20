<?php


if (defined("\101\102\123\120\101\124\110")) {
    goto ns;
}
exit;
ns:
define("\127\103\120\x52\137\x44\111\122", plugin_dir_path(__FILE__));
define("\x57\103\x50\122\x5f\x55\x52\114", plugin_dir_url(__FILE__));
define("\x57\103\x50\122\137\x56\x45\x52\123\111\117\x4e", "\61\56\60\x2e\60");
define("\127\x43\x50\122\137\103\x53\x53\137\x55\x52\114", WCPR_URL . "\151\x6e\x63\x6c\x75\144\145\x73\57\x63\163\x73\57\163\x65\164\x74\151\156\147\x73\x2e\x6d\151\x6e\56\143\x73\163\77\x76\x65\x72\x73\151\x6f\x6e\x3d" . WCPR_VERSION);
function get_wcpr_option($xf, $rs = null)
{
    $xf = (null === $rs ? "\x6d\157\x5f\x77\x63\x5f\160\x72\137" : $rs) . $xf;
    return get_mo_option($xf, '');
}
function update_wcpr_option($lH, $no, $rs = null)
{
    $lH = (null === $rs ? "\155\x6f\137\167\x63\x5f\x70\x72\137" : $rs) . $lH;
    update_mo_option($lH, $no, '');
}
