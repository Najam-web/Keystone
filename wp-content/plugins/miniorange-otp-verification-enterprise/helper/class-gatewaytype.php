<?php


namespace OTP\Helper;

if (defined("\101\102\123\120\x41\x54\x48")) {
    goto u0I;
}
exit;
u0I:
use OTP\Objects\IGatewayType;
use OTP\Traits\Instance;
if (class_exists("\x47\141\164\x65\167\141\x79\x54\x79\x70\145")) {
    goto P8r;
}
class GatewayType implements IGatewayType
{
    use Instance;
    private $gateway_type;
    public function __construct()
    {
        $ry = get_mo_option("\143\x75\x73\x74\157\x6d\x65\x5f\147\x61\164\x65\167\141\171\x5f\164\171\x70\145");
        $ry = "\117\124\x50\134\110\145\154\x70\145\162\x5c\x47\141\164\x65\x77\x61\x79\x5c" . ($ry ? $ry : "\x4d\x6f\107\141\164\x65\167\x61\x79\x55\x52\x4c");
        $this->gateway_type = $ry::instance();
    }
    public function handle_gateway_response($Qg, $DN, $ye)
    {
        return $this->gateway_type->handle_gateway_response($Qg, $DN, $ye);
    }
    public function send_otp_request($DN, $ye)
    {
        return $this->gateway_type->send_otp_request($DN, $ye);
    }
    public function get_gateway_config_view($tc, $VH)
    {
        return $this->gateway_type->get_gateway_config_view($tc, $VH);
    }
    public function save_gateway_details($wb)
    {
        $this->gateway_type->save_gateway_details($wb);
    }
}
P8r:
