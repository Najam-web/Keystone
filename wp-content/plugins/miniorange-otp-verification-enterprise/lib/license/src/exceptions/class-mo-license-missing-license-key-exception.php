<?php


namespace OTP\LicenseLibrary\Exceptions;

if (defined("\101\x42\123\120\101\124\110")) {
    goto kDl;
}
exit;
kDl:
class Mo_License_Missing_License_Key_Exception extends \Exception
{
    const MESSAGE = "\115\x49\x53\x53\111\116\107\137\114\111\x43\105\116\x53\105\137\x4b\105\131";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
