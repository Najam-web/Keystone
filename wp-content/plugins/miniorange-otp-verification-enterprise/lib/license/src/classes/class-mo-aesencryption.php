<?php


namespace OTP\LicenseLibrary\Classes;

if (defined("\101\x42\123\x50\x41\x54\x48")) {
    goto WWw;
}
exit;
WWw:
class Mo_AESEncryption
{
    public static function encrypt_data($od, $j1)
    {
        $j1 = openssl_digest($j1, "\163\x68\141\62\65\66");
        $yB = "\x61\x65\163\55\61\62\x38\x2d\x65\143\142";
        $tOE = openssl_encrypt($od, $yB, $j1, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING);
        return base64_encode($tOE);
    }
    public static function decrypt_data($od, $j1)
    {
        $uBT = base64_decode($od);
        $j1 = openssl_digest($j1, "\163\x68\141\x32\65\x36");
        $yB = "\101\105\x53\x2d\x31\x32\70\x2d\105\103\x42";
        $sNA = openssl_cipher_iv_length($yB);
        $xV = substr($uBT, 0, $sNA);
        $od = substr($uBT, $sNA);
        $VpT = openssl_decrypt($od, $yB, $j1, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING, $xV);
        return $VpT;
    }
}
