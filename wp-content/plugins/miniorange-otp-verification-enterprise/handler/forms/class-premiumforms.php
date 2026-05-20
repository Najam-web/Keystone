<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\x53\120\101\124\x48")) {
    goto c3D;
}
exit;
c3D:
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Traits\Instance;
use OTP\Helper\MoFormDocs;
use OTP\Helper\PremiumFeatureList;
if (class_exists("\x50\162\x65\155\x69\x75\155\x46\157\x72\x6d\163")) {
    goto X6Q;
}
class PremiumForms extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->form_name = isset($_GET["\146\157\162\x6d\x5f\156\x61\155\x65"]["\x6e\141\155\x65"]) ? sanitize_text_field(wp_unslash($_GET["\x66\x6f\162\155\137\x6e\x61\155\x65"]["\156\141\x6d\145"])) : '';
        $this->form_documents = MoFormDocs::PREMIUM_FORM_LINK;
        parent::__construct();
    }
    public function handle_form()
    {
        return '';
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        return '';
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        return '';
    }
    public function unset_otp_session_variables()
    {
        return '';
    }
    public function get_phone_number_selector($hG)
    {
        return $hG;
    }
    public function handle_form_options()
    {
        return '';
    }
}
X6Q:
