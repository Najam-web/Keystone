<?php


namespace OTP\Objects;

if (defined("\x41\x42\123\x50\101\x54\x48")) {
    goto ES4;
}
exit;
ES4:
interface MoITemplate
{
    public function build($FX, $GOt, $DN, $CY, $pC);
    public function parse($FX, $DN, $CY, $pC);
    public function get_defaults($GG);
    public function show_preview();
    public function save_popup();
    public static function instance();
    public function get_template_key();
    public function get_template_editor_id();
}
