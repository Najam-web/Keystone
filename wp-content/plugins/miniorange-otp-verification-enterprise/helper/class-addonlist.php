<?php


namespace OTP\Helper;

if (defined("\x41\102\x53\x50\101\124\110")) {
    goto L5j;
}
exit;
L5j:
use OTP\Objects\BaseAddOnHandler;
use OTP\Traits\Instance;
if (class_exists("\x41\144\x64\117\156\114\x69\x73\164")) {
    goto QgF;
}
final class AddOnList
{
    use Instance;
    private $add_ons;
    private function __construct()
    {
        $this->add_ons = array();
    }
    public function add($j1, $form)
    {
        $this->add_ons[$j1] = $form;
    }
    public function get_list()
    {
        return $this->add_ons;
    }
}
QgF:
