<?php


namespace OTP\Objects;

if (defined("\x41\102\x53\120\x41\124\x48")) {
    goto MOd;
}
exit;
MOd:
interface IGatewayFunctions
{
    public function register_addons();
    public function show_addon_list();
    public function flush_cache();
    public function vlk($post);
    public function hourly_sync();
    public function mclv();
    public function is_gateway_config();
    public function is_mg();
    public function get_application_name();
    public function custom_wp_mail_from_name($Hy);
    public function mo_configure_sms_template($wb);
    public function mo_configure_gateway($wb);
    public function mo_configure_email_template($wb);
    public function show_configuration_page($tc);
    public function template_configuration_page($tc);
    public function mo_send_otp_token($PR, $XZ, $ye, $od);
    public function mo_send_notif(NotificationSettings $BS);
    public function mo_validate_otp_token($Qw, $AQ, $CY);
    public function get_config_page_pointers();
}
