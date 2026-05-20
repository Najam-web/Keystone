<?php


namespace OTP\Objects;

if (defined("\101\102\x53\x50\x41\x54\x48")) {
    goto WTt;
}
exit;
WTt:
use OTP\Helper\MoPHPSessions;
if (class_exists("\123\115\123\116\157\x74\151\x66\151\x63\x61\164\x69\x6f\x6e")) {
    goto p4J;
}
abstract class SMSNotification
{
    public $page;
    public $is_enabled;
    public $tool_tip_header;
    public $tool_tip_body;
    public $recipient;
    public $sms_body;
    public $template_name;
    public $sms_tags;
    public $default_sms_body;
    public $title;
    public $available_tags;
    public $page_header;
    public $page_description;
    public $notification_type;
    public function __construct()
    {
    }
    public abstract function send_sms(array $NE);
    public function set_notif_in_session($lX)
    {
        MoPHPSessions::add_session_var("\x6d\x6f\137\141\x64\144\157\156\x5f\x6e\157\x74\x69\146\137\x74\171\160\145", $this->page);
    }
    public function set_is_enabled($ftW)
    {
        $this->is_enabled = $ftW;
        return $this;
    }
    public function set_recipient($E4B)
    {
        $this->recipient = $E4B;
        return $this;
    }
    public function set_sms_body($HTE)
    {
        $this->sms_body = $HTE;
        return $this;
    }
    public function set_template_name($LZ)
    {
        $this->template_name = $LZ;
        return $this;
    }
    public function set_sms_tags($Gh)
    {
        $this->sms_tags = $Gh;
        return $this;
    }
}
p4J:
