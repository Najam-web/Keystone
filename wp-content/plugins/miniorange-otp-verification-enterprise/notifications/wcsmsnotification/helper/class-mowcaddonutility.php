<?php


namespace OTP\Notifications\WcSMSNotification\Helper;

if (defined("\x41\x42\123\120\x41\124\110")) {
    goto Mni;
}
exit;
Mni:
use OTP\Helper\MoUtility;
use WC_Order;
if (class_exists("\115\x6f\x57\x63\101\144\x64\x4f\156\125\x74\151\154\x69\164\171")) {
    goto Kjp;
}
class MoWcAddOnUtility
{
    public static function get_admin_phone_number()
    {
        $TF = get_wc_option("\x6e\x6f\x74\x69\x66\151\x63\x61\x74\x69\x6f\x6e\x5f\163\x65\164\164\x69\156\x67\163\x5f\157\160\x74\151\x6f\156");
        if (!$TF) {
            goto DpF;
        }
        $zad = $TF->get_wc_admin_order_status_notif();
        $IBB = maybe_unserialize($zad->recipient);
        DpF:
        return !empty($IBB) ? $IBB : '';
    }
    public static function get_customer_number_from_order($Y4)
    {
        $aG = $Y4->get_user_id();
        $ye = $Y4->get_billing_phone();
        return !empty($ye) ? $ye : get_user_meta($aG, "\142\x69\x6c\154\151\156\x67\137\x70\x68\157\156\145", true);
    }
    public static function is_addon_activated()
    {
        MoUtility::is_addon_activated();
    }
}
Kjp:
