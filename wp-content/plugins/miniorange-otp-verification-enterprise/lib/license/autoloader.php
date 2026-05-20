<?php


if (defined("\x41\x42\123\x50\101\x54\x48")) {
    goto W3L;
}
exit;
W3L:
spl_autoload_register("\155\157\x5f\157\164\x70\137\x6c\151\x63\145\156\163\145\137\x63\154\x61\163\163\x65\x73\137\x61\165\164\157\154\157\141\x64\145\162");
function mo_otp_license_classes_autoloader($CF)
{
    $Mh = "\x4f\124\x50\134\114\151\143\145\156\x73\145\x4c\151\x62\162\141\162\x79";
    if (!(strpos($CF, $Mh) !== 0)) {
        goto Fjp;
    }
    return;
    Fjp:
    $uVQ = __DIR__ . DIRECTORY_SEPARATOR . "\163\x72\143";
    $CbU = strtolower(str_replace("\134", DIRECTORY_SEPARATOR, substr($CF, strlen($Mh))));
    $P3 = strrchr($CbU, DIRECTORY_SEPARATOR);
    $U6U = "\143\154\x61\x73\163\55" . str_replace("\137", "\55", str_replace(DIRECTORY_SEPARATOR, '', $P3)) . "\56\160\x68\x70";
    $pDT = str_replace($P3, DIRECTORY_SEPARATOR . $U6U, $CbU);
    $aNL = $uVQ . $pDT;
    if (!file_exists($aNL)) {
        goto aQ1;
    }
    require_once $aNL;
    aQ1:
}
