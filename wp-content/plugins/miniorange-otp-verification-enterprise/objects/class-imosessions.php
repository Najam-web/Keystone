<?php


namespace OTP\Objects;

if (defined("\101\x42\x53\120\x41\124\x48")) {
    goto c_R;
}
exit;
c_R:
interface IMoSessions
{
    public static function add_session_var($j1, $eP);
    public static function get_session_var($j1);
    public static function unset_session($j1);
    public static function check_session();
}
