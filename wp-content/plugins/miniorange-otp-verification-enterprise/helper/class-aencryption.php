<?php


namespace OTP\Helper;

if (defined("\101\102\123\120\x41\124\x48")) {
    goto MId;
}
exit;
MId:
if (class_exists("\x41\105\x6e\143\162\x79\160\164\151\157\x6e")) {
    goto I2m;
}
class AEncryption
{
    public static function encrypt_data($xf, $cE)
    {
        $ia = '';
        $BE = strlen($xf);
        $Dv = 0;
        GE6:
        if (!($Dv < $BE)) {
            goto ksY;
        }
        $Bt = substr($xf, $Dv, 1);
        $ww = substr($cE, $Dv % strlen($cE) - 1, 1);
        $Bt = chr(ord($Bt) + ord($ww));
        $ia .= $Bt;
        mh1:
        $Dv++;
        goto GE6;
        ksY:
        return base64_encode($ia);
    }
    public static function decrypt_data($xf, $cE)
    {
        $ia = '';
        $xf = base64_decode($xf, true);
        $BE = strlen($xf);
        $Dv = 0;
        Euq:
        if (!($Dv < $BE)) {
            goto Got;
        }
        $Bt = substr($xf, $Dv, 1);
        $ww = substr($cE, $Dv % strlen($cE) - 1, 1);
        $Bt = chr(ord($Bt) - ord($ww));
        $ia .= $Bt;
        HXZ:
        $Dv++;
        goto Euq;
        Got:
        return $ia;
    }
}
I2m:
