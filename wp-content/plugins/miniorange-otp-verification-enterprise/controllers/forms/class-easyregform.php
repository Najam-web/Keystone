<?php


use OTP\Handler\Forms\EasyRegForm;
$Ph = EasyRegForm::instance();
$Ca = (bool) $Ph->is_form_enabled() ? "\143\x68\x65\x63\x6b\145\x64" : '';
$mm = "\143\150\145\x63\153\145\144" === $Ca ? '' : "\x68\x69\x64\144\145\x6e";
$Mb = $Ph->get_otp_type_enabled();
$l1 = $Ph->get_form_details();
$jl = admin_url() . "\x61\x64\155\151\156\x2e\x70\150\x70\x3f\x70\141\147\x65\75\145\162\x66\157\162\x6d\x73\55\157\166\x65\x72\166\151\145\167";
$sf = $Ph->get_button_text();
$Xx = $Ph->get_phone_html_tag();
$GP = $Ph->get_email_html_tag();
$TU = $Ph->get_form_name();
require_once MOV_DIR . "\166\x69\x65\167\x73\x2f\x66\x6f\x72\155\x73\57\x6d\x6f\145\141\163\x79\x72\x65\147\x66\x6f\x72\x6d\56\x70\150\x70";
get_plugin_form_link($Ph->get_form_documents());
