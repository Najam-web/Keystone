<?php


namespace OTP\LicenseLibrary\Exceptions;

if (defined("\x41\102\123\120\x41\124\x48")) {
    goto Voi;
}
exit;
Voi:
class Mo_License_Missing_Customer_Email_Exception extends \Exception
{
    const MESSAGE = "\x4d\111\x53\x53\111\x4e\107\x5f\x43\125\123\124\x4f\x4d\x45\x52\137\x45\115\101\x49\x4c";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
