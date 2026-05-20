<?php


namespace OTP\Notifications\UmSMSNotification\Helper;

if (defined("\x41\x42\x53\x50\101\124\110")) {
    goto lC1;
}
exit;
lC1:
use OTP\Notifications\UmSMSNotification\Helper\Notifications\UltimateMemberNewCustomerNotification;
use OTP\Notifications\UmSMSNotification\Helper\Notifications\UltimateMemberNewUserAdminNotification;
use OTP\Traits\Instance;
if (class_exists("\125\x6c\x74\x69\x6d\141\164\145\115\145\x6d\x62\x65\162\116\157\x74\151\146\151\x63\x61\164\x69\x6f\x6e\163\x4c\x69\x73\164")) {
    goto lY4;
}
class UltimateMemberNotificationsList
{
    public $um_new_customer_notif;
    public $um_new_user_admin_notif;
    use Instance;
    protected function __construct()
    {
        $this->um_new_customer_notif = UltimateMemberNewCustomerNotification::getInstance();
        $this->um_new_user_admin_notif = UltimateMemberNewUserAdminNotification::getInstance();
    }
    public function get_um_new_customer_notif()
    {
        return $this->um_new_customer_notif;
    }
    public function get_um_new_user_admin_notif()
    {
        return $this->um_new_user_admin_notif;
    }
}
lY4:
