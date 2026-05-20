<?php


namespace OTP\LicenseLibrary\Exceptions;

if (defined("\101\102\x53\x50\x41\124\x48")) {
    goto gaG;
}
exit;
gaG:
class Mo_License_Missing_Or_Invalid_Customer_Key_Exception extends \Exception
{
    const MESSAGE = "\115\x49\123\x53\111\116\107\x5f\x4f\122\137\x49\116\126\101\x4c\111\104\x5f\103\x55\123\124\117\115\105\122\x5f\x4b\x45\x59";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
