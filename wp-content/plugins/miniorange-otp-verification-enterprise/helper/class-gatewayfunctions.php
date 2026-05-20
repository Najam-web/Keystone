<?php


namespace OTP\Helper;

if (defined("\101\102\123\x50\x41\x54\x48")) {
    goto T_B;
}
exit;
T_B:
use OTP\Objects\IGatewayFunctions;
use OTP\Objects\NotificationSettings;
use OTP\Traits\Instance;
if (class_exists("\x47\x61\164\x65\167\x61\x79\x46\165\156\x63\164\x69\157\156\x73")) {
    goto sVs;
}
class GatewayFunctions implements IGatewayFunctions
{
    use Instance;
    private $gateway;
    private $plugin_type_to_class = array("\115\x69\x6e\x69\x4f\x72\x61\156\x67\x65\107\x61\x74\x65\x77\x61\x79" => "\x4f\x54\120\134\x48\x65\x6c\x70\145\x72\x5c\x4d\151\x6e\x69\x4f\x72\141\156\x67\145\107\x61\164\x65\x77\x61\x79", "\103\165\163\164\157\x6d\107\141\x74\x65\167\x61\x79\127\x69\164\150\101\144\144\157\156\163" => "\x4f\124\x50\134\x48\x65\154\x70\x65\x72\134\103\x75\163\164\x6f\155\x47\x61\x74\x65\167\x61\x79\127\x69\x74\150\101\144\x64\157\156\x73", "\103\x75\x73\164\157\155\107\x61\x74\145\x77\x61\171\x57\x69\164\x68\157\165\164\101\144\x64\x6f\156\x73" => "\x4f\124\120\134\110\x65\x6c\x70\x65\162\134\103\165\163\164\x6f\x6d\x47\141\164\x65\x77\x61\171\127\x69\x74\x68\157\165\x74\101\144\x64\157\x6e\163", "\124\x77\x69\154\151\x6f\x47\141\x74\x65\x77\x61\171\x57\151\x74\150\x41\x64\x64\x6f\x6e\x73" => "\117\124\x50\134\x48\x65\x6c\160\145\x72\134\124\x77\x69\x6c\x69\x6f\x47\x61\x74\145\x77\141\171\127\151\164\x68\x41\144\144\x6f\156\x73", "\x45\x6e\x74\x65\162\160\x72\151\163\145\x47\x61\x74\x65\x77\x61\x79\x57\151\x74\x68\x41\144\x64\157\x6e\163" => "\117\124\x50\134\110\x65\x6c\x70\145\x72\x5c\x45\x6e\164\x65\162\x70\x72\x69\x73\145\107\x61\x74\x65\x77\x61\171\x57\x69\164\x68\x41\144\144\157\x6e\x73", "\x57\157\157\x43\x6f\x6d\x6d\x65\162\143\145\127\151\x74\150\x41\144\144\157\x6e\163" => "\x4f\x54\120\x5c\110\x65\154\160\145\162\134\x57\x6f\x6f\x43\157\155\x6d\145\162\143\x65\127\x69\x74\150\x41\x64\x64\157\x6e\x73");
    public function __construct()
    {
        $FL = $this->plugin_type_to_class[MOV_TYPE];
        if (class_exists($FL)) {
            goto Xtn;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        goto J1k;
        Xtn:
        $this->gateway = $FL::instance();
        J1k:
    }
    public function is_mg()
    {
        return $this->gateway->is_mg();
    }
    public function loadAddons($aT)
    {
        $this->gateway->loadAddons($aT);
    }
    public function register_addons()
    {
        $this->gateway->register_addons();
    }
    public function show_addon_list()
    {
        $this->gateway->show_addon_list();
    }
    public function hourly_sync()
    {
        $this->gateway->hourly_sync();
    }
    public function custom_wp_mail_from_name($Hy)
    {
        return $this->gateway->custom_wp_mail_from_name($Hy);
    }
    public function flush_cache()
    {
        $this->gateway->flush_cache();
    }
    public function vlk($post)
    {
        $this->gateway->vlk($post);
    }
    public function mo_configure_sms_template($wb)
    {
        return $this->gateway->mo_configure_sms_template($wb);
    }
    public function mo_configure_gateway($wb)
    {
        $this->gateway->mo_configure_gateway($wb);
    }
    public function mo_configure_email_template($wb)
    {
        $this->gateway->mo_configure_email_template($wb);
    }
    public function mo_send_otp_token($PR, $XZ, $ye, $od = array())
    {
        return $this->gateway->mo_send_otp_token($PR, $XZ, $ye, $od);
    }
    public function mclv()
    {
        return $this->gateway->mclv();
    }
    public function is_gateway_config()
    {
        return $this->gateway->is_gateway_config();
    }
    public function show_configuration_page($tc)
    {
        $this->gateway->show_configuration_page($tc);
    }
    public function template_configuration_page($tc)
    {
        $this->gateway->template_configuration_page($tc);
    }
    public function mo_validate_otp_token($Qw, $AQ, $CY)
    {
        return $this->gateway->mo_validate_otp_token($Qw, $AQ, $CY);
    }
    public function mo_send_notif(NotificationSettings $BS)
    {
        return $this->gateway->mo_send_notif($BS);
    }
    public function get_application_name()
    {
        return $this->gateway->get_application_name();
    }
    public function get_config_page_pointers()
    {
        return $this->gateway->get_config_page_pointers();
    }
}
sVs:
