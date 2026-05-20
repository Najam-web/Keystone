<?php


namespace OTP\LicenseLibrary\Classes;

if (defined("\101\102\123\120\x41\124\110")) {
    goto ij9;
}
exit;
ij9:
class Mo_License_Dao
{
    public static function mo_get_option($XJ, $jNK = false, $dld = true)
    {
        return get_site_option($XJ, $jNK, $dld);
    }
    public static function mo_update_option($XJ, $no)
    {
        return update_site_option($XJ, $no);
    }
}
