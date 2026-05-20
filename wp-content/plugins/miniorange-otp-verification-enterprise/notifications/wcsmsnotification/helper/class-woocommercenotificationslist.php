<?php


namespace OTP\Notifications\WcSMSNotification\Helper;

if (defined("\x41\x42\123\120\101\x54\x48")) {
    goto pSc;
}
exit;
pSc:
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceAdminOrderstatusNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceCutomerNoteNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceNewCustomerNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceOrderCancelledNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceOrderCompletedNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceOrderFailedNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceOrderOnHoldNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceOrderPendingNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceOrderProcessingNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceOrderRefundedNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceProductLowStockNotification;
use OTP\Notifications\WcSMSNotification\Helper\Notifications\WooCommerceProductOutOfStockNotification;
use OTP\Traits\Instance;
if (class_exists("\127\x6f\x6f\103\x6f\x6d\x6d\145\162\143\145\116\157\164\x69\x66\151\x63\141\x74\151\157\x6e\163\114\151\163\164")) {
    goto Zii;
}
class WooCommerceNotificationsList
{
    use Instance;
    public $wc_new_customer_notif;
    public $wc_customer_note_notif;
    public $wc_admin_order_status_notif;
    public $wc_order_on_hold_notif;
    public $wc_order_processing_notif;
    public $wc_order_completed_notif;
    public $wc_order_refunded_notif;
    public $wc_order_cancelled_notif;
    public $wc_order_failed_notif;
    public $wc_order_pending_notif;
    public $wc_product_is_in_low_stock_notif;
    public $wc_product_is_out_of_stock_notif;
    protected function __construct()
    {
        $this->wc_new_customer_notif = WooCommerceNewCustomerNotification::getInstance();
        $this->wc_customer_note_notif = WooCommerceCutomerNoteNotification::getInstance();
        $this->wc_admin_order_status_notif = WooCommerceAdminOrderstatusNotification::getInstance();
        $this->wc_order_on_hold_notif = WooCommerceOrderOnHoldNotification::getInstance();
        $this->wc_order_processing_notif = WooCommerceOrderProcessingNotification::getInstance();
        $this->wc_order_completed_notif = WooCommerceOrderCompletedNotification::getInstance();
        $this->wc_order_refunded_notif = WooCommerceOrderRefundedNotification::getInstance();
        $this->wc_order_cancelled_notif = WooCommerceOrderCancelledNotification::getInstance();
        $this->wc_order_failed_notif = WooCommerceOrderFailedNotification::getInstance();
        $this->wc_order_pending_notif = WooCommerceOrderPendingNotification::getInstance();
        if (!file_exists(MSN_DIR . "\150\145\154\x70\x65\162\x2f\x6e\157\164\x69\146\x69\143\141\164\x69\157\156\x73\x2f\143\x6c\141\x73\163\55\x77\157\157\x63\x6f\155\155\145\162\143\x65\x70\x72\x6f\x64\165\x63\164\154\157\x77\163\164\x6f\143\153\156\x6f\x74\151\x66\x69\143\141\x74\x69\x6f\x6e\56\160\x68\160")) {
            goto tXA;
        }
        $this->wc_product_is_in_low_stock_notif = WooCommerceProductLowStockNotification::getInstance();
        tXA:
        if (!file_exists(MSN_DIR . "\x68\x65\x6c\x70\x65\x72\57\156\157\x74\x69\x66\151\x63\141\164\151\157\156\163\57\x63\x6c\x61\163\x73\55\167\x6f\x6f\x63\157\155\x6d\145\162\x63\145\160\x72\157\144\x75\143\164\157\165\164\x6f\146\163\164\x6f\143\153\x6e\x6f\164\x69\x66\x69\143\x61\164\151\x6f\x6e\56\x70\150\160")) {
            goto GuZ;
        }
        $this->wc_product_is_out_of_stock_notif = WooCommerceProductOutOfStockNotification::getInstance();
        GuZ:
    }
    public function get_wc_new_customer_notif()
    {
        return $this->wc_new_customer_notif;
    }
    public function get_wc_customer_note_notif()
    {
        return $this->wc_customer_note_notif;
    }
    public function get_wc_admin_order_status_notif()
    {
        return $this->wc_admin_order_status_notif;
    }
    public function get_wc_order_on_hold_notif()
    {
        return $this->wc_order_on_hold_notif;
    }
    public function get_wc_order_processing_notif()
    {
        return $this->wc_order_processing_notif;
    }
    public function get_wc_order_completed_notif()
    {
        return $this->wc_order_completed_notif;
    }
    public function get_wc_order_refunded_notif()
    {
        return $this->wc_order_refunded_notif;
    }
    public function get_wc_order_cancelled_notif()
    {
        return $this->wc_order_cancelled_notif;
    }
    public function get_wc_order_failed_notif()
    {
        return $this->wc_order_failed_notif;
    }
    public function get_wc_order_pending_notif()
    {
        return $this->wc_order_pending_notif;
    }
    public function get_wc_product_low_stock_notif()
    {
        return $this->wc_product_is_in_low_stock_notif;
    }
    public function get_wc_product_out_of_stock_notif()
    {
        return $this->wc_product_is_out_of_stock_notif;
    }
}
Zii:
