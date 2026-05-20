<?php


namespace OTP\Objects;

if (defined("\101\102\123\x50\x41\x54\110")) {
    goto udD;
}
exit;
udD:
if (class_exists("\116\x6f\164\x69\x66\151\x63\141\x74\151\157\156\x53\145\164\164\151\156\147\x73")) {
    goto kyX;
}
class NotificationSettings
{
    public $send_sms;
    public $send_email;
    public $phone_number;
    public $from_email;
    public $from_name;
    public $to_email;
    public $to_name;
    public $subject;
    public $bcc_email;
    public $message;
    public function __construct()
    {
        if (func_num_args() < 4) {
            goto v1q;
        }
        $this->create_email_notification_settings(func_get_arg(0), func_get_arg(1), func_get_arg(2), func_get_arg(3), func_get_arg(4));
        goto MAQ;
        v1q:
        $this->create_sms_notification_settings(func_get_arg(0), func_get_arg(1));
        MAQ:
    }
    public function create_sms_notification_settings($VG, $DN)
    {
        $this->send_sms = true;
        $this->phone_number = $VG;
        $this->message = $DN;
    }
    public function create_email_notification_settings($dP, $tK, $Ej, $uY, $DN)
    {
        $this->send_email = true;
        $this->from_email = $dP;
        $this->from_name = $tK;
        $this->to_email = $Ej;
        $this->to_name = $Ej;
        $this->subject = $uY;
        $this->bcc_email = '';
        $this->message = $DN;
    }
}
kyX:
