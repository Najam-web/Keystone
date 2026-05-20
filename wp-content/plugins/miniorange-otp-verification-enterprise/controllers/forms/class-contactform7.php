<?php


if (defined("\101\x42\123\x50\101\124\x48")) {
    goto En;
}
exit;
En:
use OTP\Handler\Forms\ContactForm7;
$Ph = ContactForm7::instance();
$k8 = (bool) $Ph->is_form_enabled() ? "\x63\150\145\x63\153\x65\144" : '';
$BC = "\x63\150\145\143\153\x65\144" === $k8 ? '' : "\x68\x69\144\144\x65\x6e";
$be = $Ph->get_otp_type_enabled();
$Z1 = admin_url() . "\x61\144\155\x69\156\56\160\150\160\x3f\160\x61\147\x65\x3d\x77\x70\143\x66\x37";
$kn = $Ph->get_email_key_details();
$DO = $Ph->get_phone_html_tag();
$Un = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\x76\151\x65\x77\163\57\x66\157\162\x6d\163\57\155\x6f\x63\x6f\156\x74\x61\143\x74\146\x6f\162\155\67\x2e\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
