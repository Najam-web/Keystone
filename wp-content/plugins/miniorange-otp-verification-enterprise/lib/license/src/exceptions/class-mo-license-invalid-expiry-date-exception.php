<?php


namespace OTP\LicenseLibrary\Exceptions;

if (defined("\x41\102\x53\120\x41\x54\110")) {
    goto Z8X;
}
exit;
Z8X:
class Mo_License_Invalid_Expiry_Date_Exception extends \Exception
{
    const MESSAGE = "\115\111\x53\123\x49\x4e\107\137\x4f\x52\137\x49\116\x56\x41\114\x49\x44\137\105\x58\120\x49\122\x59\x5f\104\x41\x54\105";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
