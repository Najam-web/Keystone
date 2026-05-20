<?php


namespace OTP\LicenseLibrary\Exceptions;

if (defined("\101\102\x53\x50\101\x54\110")) {
    goto mnm;
}
exit;
mnm:
class Mo_License_Grace_Expired_Exception extends \Exception
{
    const MESSAGE = "\x4c\111\103\105\x4e\x53\105\x5f\107\122\101\x43\105\x5f\105\130\x50\x49\122\x45\104";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
