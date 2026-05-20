<?php


namespace OTP\Traits;

if (defined("\101\x42\x53\120\x41\124\110")) {
    goto FBU;
}
exit;
FBU:
trait Instance
{
    private static $instance = null;
    public static function instance()
    {
        if (!is_null(self::$instance)) {
            goto Ybb;
        }
        self::$instance = new self();
        Ybb:
        return self::$instance;
    }
}
