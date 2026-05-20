<?php


namespace OTP\Notifications\WcSMSNotification\Helper;

if (defined("\101\x42\x53\120\101\124\110")) {
    goto DRA;
}
exit;
DRA:
use ReflectionClass;
if (class_exists("\x57\143\x4f\x72\x64\x65\x72\x53\164\141\x74\165\x73")) {
    goto Cc7;
}
final class WcOrderStatus
{
    const PROCESSING = "\x70\162\157\x63\145\x73\163\151\156\x67";
    const ON_HOLD = "\157\156\x2d\150\157\154\144";
    const CANCELLED = "\x63\141\x6e\x63\145\x6c\x6c\x65\144";
    const PENDING = "\x70\x65\x6e\x64\x69\x6e\x67";
    const FAILED = "\146\141\x69\154\x65\144";
    const COMPLETED = "\x63\157\155\160\x6c\x65\164\x65\x64";
    const REFUNDED = "\x72\145\146\165\x6e\144\145\x64";
    const OUT_OF_STOCK = "\157\165\164\55\157\146\x2d\163\x74\x6f\143\153";
    const LOW_STOCK = "\x6c\157\167\x2d\163\x74\x6f\143\153";
    public static function get_all_status()
    {
        $PEz = new ReflectionClass(self::class);
        return array_values($PEz->getConstants());
    }
}
Cc7:
