<?php


namespace OTP\Helper;

if (defined("\101\102\x53\x50\x41\x54\110")) {
    goto z8v;
}
exit;
z8v:
if (class_exists("\115\x6f\x45\x78\143\145\x70\x74\x69\x6f\156")) {
    goto R77;
}
class MoException extends \Exception
{
    private $mo_code;
    public function __construct($sL, $DN, $vm)
    {
        $this->mo_code = $sL;
        parent::__construct($DN, $vm, null);
    }
    public function getmo_code()
    {
        return $this->mo_code;
    }
}
R77:
