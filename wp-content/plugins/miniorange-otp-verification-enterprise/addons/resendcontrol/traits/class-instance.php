<?php


namespace ROC\Traits;

if (defined("\101\x42\x53\120\101\124\x48")) {
    goto il;
}
exit;
il:
trait Instance
{
    private static $instance = null;
    public static function instance()
    {
        if (!is_null(self::$instance)) {
            goto xS;
        }
        self::$instance = new self();
        xS:
        return self::$instance;
    }
}
