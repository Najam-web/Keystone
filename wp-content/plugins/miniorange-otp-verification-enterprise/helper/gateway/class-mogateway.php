<?php


namespace OTP\Helper\Gateway;

if (defined("\x41\102\123\120\101\124\x48")) {
    goto IGY;
}
exit;
IGY:
use OTP\Objects\IGatewayType;
use OTP\Traits\Instance;
use OTP\Helper\GatewayType;
use OTP\Helper\MocURLCall;
use OTP\Helper\MoMessages;
use OTP\Helper\MoConstants;
use OTP\Helper\MoUtility;
use OTP\Objects\NotificationSettings;
use OTP\Objects\VerificationType;
if (class_exists("\x4d\157\107\x61\164\x65\x77\141\x79")) {
    goto iwg;
}
class MoGateway implements IGatewayType
{
    use Instance;
    private $gateway_url;
    public $gateway_name;
    public $gateway_type;
    public function __construct()
    {
        $this->gateway_name = "\x6d\151\x6e\x69\x4f\x72\x61\156\x67\x65\x20\107\141\x74\x65\167\141\171";
        $this->gateway_type = "\x4d\x6f\x47\x61\x74\145\167\141\x79";
    }
    public function send_otp_request($DN, $ye)
    {
        $DN = str_replace("\x20", "\53", $DN);
        $Ij = MoConstants::HOSTNAME . "\57\155\157\x61\163\x2f\x61\160\x69\x2f\x70\154\x75\147\x69\x6e\x2f\156\157\164\x69\x66\171\x2f\163\x65\156\x64";
        $n4 = get_mo_option("\x61\144\x6d\x69\156\x5f\x63\165\x73\164\157\x6d\x65\x72\x5f\153\145\x79");
        $S_ = get_mo_option("\x61\144\155\x69\x6e\137\141\160\151\x5f\x6b\x65\x79");
        $GK = array("\x63\x75\163\x74\157\155\145\x72\113\145\171" => $n4, "\163\145\156\x64\105\x6d\x61\x69\154" => false, "\163\145\x6e\144\x53\x4d\x53" => true, "\x73\155\x73" => array("\143\165\163\x74\x6f\155\145\x72\x4b\145\x79" => $n4, "\x70\150\x6f\156\x65\116\165\x6d\x62\145\162" => $ye, "\x6d\x65\x73\163\x61\x67\x65" => $DN));
        $Cu = wp_json_encode($GK);
        $rT = MocURLCall::create_auth_header($n4, $S_);
        $Qg = MocURLCall::call_api($Ij, $Cu, $rT);
        MoUtility::mo_update_sms_email_transations($Qg, VerificationType::PHONE);
        return $Qg;
    }
    public function handle_gateway_response($Qg, $DN, $ye)
    {
        return apply_filters("\x6d\157\137\x63\165\163\x74\157\x6d\x5f\x67\x61\164\x65\167\141\x79\137\x72\145\163\160\157\x6e\x73\145", $Qg, $DN, $ye);
    }
    public function get_gateway_config_view($tc, $VH)
    {
        $Bx = remove_query_arg(array("\141\144\144\157\x6e", "\x66\157\162\155", "\x73\165\142\160\141\147\x65"), isset($_SERVER["\x52\x45\x51\x55\105\x53\124\137\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\121\x55\105\123\x54\x5f\125\122\111"])) : '');
        $Pw = add_query_arg(array("\x70\141\x67\x65" => "\x6d\157\x6f\164\x70\160\162\151\x63\x69\x6e\x67"), $Bx);
        return "\74\144\x69\166\40\x63\x6c\x61\163\163\x3d\x22\155\x6f\x5f\157\164\160\137\156\157\164\x65\40\155\162\55\x6d\x6f\x2d\x31\60\42\x3e\xd\12\x20\40\x20\x20\40\x20\x20\40\x20\x20\x20\40\40\x20\x20\40\x20\x20\x20\40\103\x6c\151\143\x6b\x20\x68\145\x72\145\40\164\x6f\x20\74\141\40\163\164\171\x6c\145\75\x22\x63\165\x72\163\x6f\x72\x3a\160\x6f\151\x6e\x74\145\x72\x3b\42\40\x74\x61\162\x67\x65\x74\x3d\x22\x5f\142\x6c\141\x6e\x6b\x22\x20\150\x72\145\146\75\x22" . esc_url(MOV_PORTAL) . "\57\x69\156\151\x74\151\141\x6c\x69\172\x65\x50\x61\x79\155\145\x6e\164\x3f\x72\x65\x71\165\145\163\164\x4f\x72\151\x67\x69\156\75\167\x70\x5f\x6f\164\160\137\x76\x65\162\x69\146\x69\x63\141\x74\x69\x6f\x6e\x5f\142\x61\x73\x69\x63\x5f\x70\x6c\141\156\x22\76\74\x75\x3e\x3c\151\76\162\145\x63\150\141\162\x67\145\40\171\x6f\x75\x72\x20\155\151\156\x69\x4f\162\141\x6e\x67\x65\x20\x61\143\143\157\165\156\164\x2e\x3c\x2f\151\x3e\74\57\165\76\x3c\x2f\x61\76\xd\12\40\x20\40\40\x20\40\x20\x20\40\40\x20\40\40\40\x20\x20\74\x2f\x64\151\166\x3e";
    }
    public function save_gateway_details($wb)
    {
    }
}
iwg:
