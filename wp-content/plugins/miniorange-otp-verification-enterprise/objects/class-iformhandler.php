<?php


namespace OTP\Objects;

if (defined("\101\102\123\x50\x41\124\x48")) {
    goto e2B;
}
exit;
e2B:
interface IFormHandler
{
    public function unset_otp_session_variables();
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY);
    public function handle_failed_verification($rC, $G6, $VG, $CY);
    public function handle_form();
    public function handle_form_options();
    public function get_phone_number_selector($hG);
    public function is_login_or_social_form($aUb);
    public function is_ajax_form_in_play($Uf);
    public function get_phone_html_tag();
    public function get_email_html_tag();
    public function get_both_html_tag();
    public function get_form_key();
    public function get_form_name();
    public function get_otp_type_enabled();
    public function disable_auto_activation();
    public function get_phone_key_details();
    public function is_form_enabled();
    public function get_email_key_details();
    public function get_button_text();
    public function get_button_css();
    public function get_form_details();
    public function get_verification_type();
    public function get_form_documents();
}
