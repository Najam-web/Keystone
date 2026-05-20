<?php


namespace OTP\Objects;

use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
if (defined("\x41\x42\x53\x50\101\124\x48")) {
    goto d25;
}
exit;
d25:
if (class_exists("\x42\x61\163\x65\x41\x63\164\151\157\x6e\x48\141\156\144\x6c\x65\162")) {
    goto eeQ;
}
class BaseActionHandler
{
    protected $nonce;
    protected $nonce_key;
    protected function __construct()
    {
    }
    protected function is_valid_request()
    {
        if (!(!current_user_can("\155\x61\156\x61\x67\x65\x5f\x6f\x70\x74\x69\157\156\x73") || !check_admin_referer($this->nonce))) {
            goto P_l;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        P_l:
        return true;
    }
    protected function is_valid_ajax_request($j1)
    {
        if (check_ajax_referer($this->nonce, $j1)) {
            goto wbZ;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        wbZ:
    }
    public function get_nonce_value()
    {
        return $this->nonce;
    }
}
eeQ:
