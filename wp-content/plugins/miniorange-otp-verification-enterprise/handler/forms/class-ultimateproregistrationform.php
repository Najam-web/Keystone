<?php


namespace OTP\Handler\Forms;

if (defined("\101\102\123\120\101\x54\110")) {
    goto x6f;
}
exit;
x6f:
use OTP\Helper\FormSessionVars;
use OTP\Objects\BaseMessages;
use OTP\Helper\MoMessages;
use OTP\Helper\MoConstants;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\x55\x6c\164\x69\x6d\x61\164\x65\x50\162\157\122\x65\x67\151\163\x74\162\x61\164\151\x6f\x6e\106\157\162\155")) {
    goto IfP;
}
class UltimateProRegistrationForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::ULTIMATE_PRO;
        $this->phone_form_id = "\x69\x6e\x70\x75\x74\x5b\156\141\x6d\x65\75\160\x68\x6f\156\x65\135";
        $this->form_key = "\125\x4c\124\111\x4d\101\124\105\x5f\x4d\x45\x4d\x5f\120\x52\x4f";
        $this->type_phone_tag = "\x6d\x6f\137\x75\154\x74\x69\160\x72\157\x5f\160\x68\157\156\145\x5f\145\x6e\x61\x62\x6c\145";
        $this->type_email_tag = "\155\x6f\137\165\154\x74\151\160\162\x6f\x5f\x65\155\141\151\x6c\137\x65\156\141\142\154\x65";
        $this->form_name = mo_("\x55\154\x74\151\155\x61\164\x65\40\115\145\155\x62\145\162\163\x68\x69\160\x20\x50\162\x6f\40\x46\157\x72\x6d");
        $this->is_form_enabled = get_mo_option("\165\x6c\164\151\160\x72\x6f\137\x65\156\141\x62\154\x65");
        $this->form_documents = MoFormDocs::UM_PRO_LINK;
        $this->validate_otp_action = "\155\151\156\151\x6f\162\x61\x6e\147\x65\55\165\x6c\x74\x69\55\x6d\145\155\x62\x65\x72\x73\x68\x69\160\x2d\x70\x72\x6f\55\166\145\x72\151\x66\171\55\143\157\144\x65";
        parent::__construct();
    }
    public function handle_form()
    {
        $this->otp_type = get_mo_option("\x75\x6c\164\151\x70\x72\157\x5f\x74\171\x70\x65");
        if (!$this->is_form_enabled) {
            goto usB;
        }
        add_action("\x77\160\x5f\145\156\x71\x75\145\165\145\x5f\x73\143\x72\151\x70\164\x73", array($this, "\x72\x65\147\151\163\x74\x65\162\x5f\165\x6c\164\151\x5f\166\145\x72\151\146\171\137\x73\x63\x72\151\x70\x74"));
        usB:
        add_action("\x77\160\137\x61\152\141\x78\x5f{$this->validate_otp_action}", array($this, "\160\x72\157\x63\x65\163\163\x46\x6f\x72\155\x41\x6e\x64\126\x61\154\x69\x64\141\x74\x65\x4f\124\x50"));
        add_action("\167\x70\x5f\x61\x6a\141\170\137\156\x6f\160\162\x69\166\x5f{$this->validate_otp_action}", array($this, "\x70\162\x6f\143\145\x73\163\x46\x6f\162\155\x41\x6e\144\126\x61\154\151\x64\x61\164\145\x4f\x54\120"));
        if (!(strcasecmp($this->otp_type, $this->type_phone_tag) === 0)) {
            goto eE3;
        }
        add_shortcode("\x6d\157\x5f\160\150\157\x6e\x65", array($this, "\x70\x68\157\x6e\145\x5f\x73\150\x6f\x72\164\x63\157\144\145"));
        eE3:
        if (!(strcasecmp($this->otp_type, $this->type_email_tag) === 0)) {
            goto HeW;
        }
        add_shortcode("\155\x6f\x5f\x65\155\x61\151\x6c", array($this, "\x65\x6d\x61\151\154\x5f\163\150\x6f\162\164\x63\x6f\x64\x65"));
        HeW:
        $this->routeData();
    }
    private function routeData()
    {
        if (array_key_exists("\157\x70\x74\x69\x6f\x6e", $_GET)) {
            goto j4R;
        }
        return;
        j4R:
        switch (trim(sanitize_text_field(wp_unslash($_GET["\157\160\164\x69\x6f\156"])))) {
            case "\x6d\151\156\151\x6f\x72\141\x6e\x67\145\55\165\x6c\x74\x69":
                if (check_ajax_referer($this->nonce, $this->nonce_key)) {
                    goto YsP;
                }
                wp_send_json(MoUtility::create_json(MoMessages::showMessage(BaseMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
                exit;
                YsP:
                $this->handle_ulti_form(MoUtility::mo_sanitize_array($_POST));
                goto zDr;
        }
        dci:
        zDr:
    }
    public function phone_shortcode()
    {
        $Hb = "\x3c\144\x69\166\x20\x63\x6c\141\x73\163\x3d\40\47\155\157\x6c\x6f\x61\x64\145\162\x27\x3e\x3c\x2f\x64\x69\166\76";
        $hx = "\x3c\x64\x69\166\40\163\164\x79\154\x65\x3d\47\155\x61\162\147\x69\x6e\x2d\x74\x6f\160\x3a\40\x32\x25\73\47\76\74\142\x75\x74\164\x6f\156\40\x74\171\160\x65\x3d\47\142\x75\164\x74\x6f\156\47\x20\x63\x6c\x61\x73\163\75\x27\142\x75\164\x74\157\x6e\40\x61\x6c\x74\x27\40\x73\164\x79\154\145\75\x27\167\x69\144\164\x68\x3a\x31\x30\60\x25\x3b\150\x65\x69\x67\x68\164\x3a\63\60\x70\170\x3b";
        $hx .= "\x66\157\x6e\x74\x2d\146\x61\155\x69\x6c\x79\72\x20\122\x6f\142\157\x74\157\x3b\146\x6f\156\164\55\x73\x69\x7a\145\72\40\x31\62\160\170\40\41\x69\x6d\x70\157\162\x74\141\x6e\164\x3b\x27\x20\151\144\75\x27\155\151\156\x69\157\x72\x61\156\x67\145\x5f\x6f\164\x70\137\x74\x6f\153\x65\156\137\163\x75\142\155\151\164\47\x20\164\x69\x74\x6c\x65\75\47\x50\154\x65\x61\x73\145\40\105\156\164\x65\x72\x20\141\x6e\x20\x70\150\157\156\x65\x20\164\x6f\40\x65\156\x61\x62\154\145\40\x74\x68\151\163\56\x27\x3e";
        $hx .= "\x43\x6c\x69\143\x6b\x20\x48\145\162\145\40\x74\x6f\x20\x56\145\x72\x69\146\171\40\120\x68\157\x6e\x65\74\x2f\x62\165\164\x74\x6f\156\x3e\x3c\57\x64\151\x76\76\74\x64\x69\166\x20\163\164\x79\154\145\x3d\47\155\141\162\147\x69\156\55\x74\157\160\72\x32\45\47\76\74\x64\151\x76\x20\x69\x64\x3d\x27\155\157\137\155\x65\163\x73\141\x67\x65\47\x20\x68\151\x64\x64\x65\x6e\75\47\x27\x20";
        $hx .= "\163\164\171\x6c\145\75\x27\x62\x61\x63\153\147\x72\x6f\x75\156\x64\x2d\x63\157\x6c\157\x72\x3a\x20\x23\x66\x37\146\66\x66\x37\x3b\x70\x61\144\144\x69\156\x67\72\40\x31\x65\155\x20\62\145\x6d\40\x31\x65\155\40\x33\56\x35\145\155\x3b\47\47\x3e\74\57\144\151\x76\76\x3c\57\144\151\x76\x3e";
        $Nx = "\74\163\x63\x72\x69\x70\x74\76\152\x51\x75\x65\x72\171\x28\x64\157\143\165\x6d\145\x6e\x74\51\56\x72\145\141\144\x79\x28\146\x75\156\143\164\x69\x6f\156\x28\x29\173\44\x6d\x6f\x3d\152\121\x75\x65\162\x79\73\40\x76\141\x72\40\x64\x69\x76\x45\x6c\145\155\145\156\x74\x20\x3d\x20\x22" . $hx . "\x22\x3b\x20";
        $Nx .= "\44\x6d\157\x28\42\x69\x6e\x70\x75\x74\x5b\156\141\155\145\75\x70\150\x6f\156\145\x5d\x22\51\56\143\x68\141\156\x67\145\50\x66\x75\156\x63\164\151\157\156\50\51\173\x20\x69\x66\x28\x21\44\x6d\x6f\50\164\150\151\163\51\x2e\166\x61\154\x28\x29\x29\x7b\40\44\155\x6f\x28\x22\x23\155\151\156\x69\x6f\x72\x61\x6e\x67\x65\x5f\157\164\x70\137\164\x6f\x6b\x65\x6e\x5f\163\x75\142\x6d\x69\x74\42\x29\56\x70\162\157\x70\x28\42\144\151\163\141\x62\154\x65\x64\42\x2c\164\x72\165\x65\51\x3b";
        $Nx .= "\x20\x7d\145\154\x73\x65\173\x20\x24\155\157\50\42\43\155\x69\156\x69\x6f\162\141\x6e\147\145\x5f\157\164\x70\137\x74\157\153\x65\x6e\x5f\163\165\142\155\x69\164\42\x29\x2e\x70\162\x6f\x70\x28\42\x64\151\x73\141\142\x6c\145\x64\x22\x2c\146\141\154\163\145\51\73\x20\175\40\x7d\x29\73";
        $Nx .= "\40\x24\x6d\157\x28\x64\x69\166\x45\154\x65\155\145\x6e\x74\51\x2e\151\x6e\x73\145\x72\164\x41\x66\164\145\162\50\x24\x6d\157\50\x20\42\x69\x6e\x70\x75\164\133\x6e\x61\x6d\145\x3d\160\150\x6f\x6e\145\135\42\x29\51\x3b\x20\x24\x6d\157\x28\42\x23\x6d\x69\156\151\x6f\162\141\x6e\x67\x65\137\157\x74\160\x5f\164\157\x6b\x65\156\137\x73\x75\142\155\x69\164\42\51\56\143\154\151\143\x6b\50\x66\165\156\x63\x74\151\x6f\156\50\x6f\51\173\40";
        $Nx .= "\x76\x61\162\x20\145\75\x24\155\157\x28\42\x69\x6e\160\165\164\x5b\156\x61\155\x65\75\160\x68\157\156\145\135\x22\x29\56\x76\x61\154\x28\x29\73\40\44\155\157\x28\x22\x23\155\157\137\155\x65\163\163\141\147\x65\42\51\56\x65\x6d\x70\x74\171\50\x29\x2c\x24\155\157\50\42\x23\x6d\x6f\x5f\x6d\145\x73\x73\141\147\x65\42\x29\56\x61\160\x70\x65\x6e\x64\x28\42" . $Hb . "\x22\51\54";
        $Nx .= "\44\155\157\50\42\x23\x6d\x6f\137\x6d\x65\x73\163\141\147\x65\42\x29\56\163\150\157\167\50\51\54\x24\155\157\56\141\152\x61\x78\x28\173\165\x72\x6c\x3a\42" . site_url() . "\57\77\157\160\x74\x69\x6f\x6e\x3d\155\x69\x6e\151\157\x72\x61\156\147\x65\x2d\165\x6c\164\151\x22\x2c\x74\x79\160\145\72\x22\x50\117\123\124\x22\54";
        $Nx .= "\x64\x61\x74\141\x3a\x7b\163\x65\143\x75\x72\x69\x74\171\72\42" . wp_create_nonce($this->nonce) . "\x22\x2c\x20\x75\x73\145\162\x5f\160\x68\157\x6e\x65\x3a\145\175\54\x63\x72\157\x73\x73\x44\x6f\x6d\141\151\156\72\41\60\54\144\141\x74\141\124\x79\160\x65\72\x22\152\163\x6f\156\42\54\163\x75\143\x63\145\x73\163\72\146\x75\x6e\x63\164\151\x6f\x6e\x28\157\51\x7b\40\151\146\50\x6f\x2e\x72\145\163\165\x6c\x74\75\x3d\42\163\165\x63\143\145\163\163\42\51\x7b\44\155\x6f\x28\42\43\x6d\157\137\x6d\x65\x73\163\x61\147\x65\x22\x29\x2e\145\x6d\160\164\171\x28\51\54";
        $Nx .= "\44\x6d\157\50\42\43\x6d\x6f\x5f\155\145\x73\x73\x61\147\145\42\x29\56\x61\160\x70\x65\x6e\144\x28\157\x2e\x6d\x65\163\163\x61\147\145\x29\x2c\x24\x6d\x6f\50\42\x23\x6d\x6f\137\155\x65\x73\x73\x61\147\145\x22\51\x2e\143\163\163\50\x22\142\x6f\162\144\145\162\55\164\x6f\160\42\54\42\63\160\170\x20\x73\157\154\x69\144\40\147\162\x65\x65\x6e\42\x29\54";
        $Nx .= "\44\155\x6f\x28\42\151\x6e\160\165\164\x5b\x6e\141\x6d\145\x3d\145\x6d\x61\x69\x6c\x5f\x76\145\x72\151\x66\171\x5d\x22\x29\x2e\x66\157\x63\x75\163\50\51\175\x65\154\x73\145\173\44\155\x6f\50\x22\43\x6d\157\x5f\x6d\x65\x73\163\141\x67\x65\x22\x29\56\x65\x6d\x70\164\171\x28\x29\x2c\44\x6d\x6f\x28\42\x23\155\x6f\x5f\155\145\163\x73\141\x67\x65\x22\x29\56\141\x70\160\x65\156\144\x28\157\56\155\145\x73\x73\141\x67\x65\51\54";
        $Nx .= "\x24\x6d\x6f\x28\x22\x23\155\x6f\137\155\145\x73\x73\141\147\145\x22\51\56\143\x73\x73\50\x22\x62\157\162\x64\145\162\55\164\x6f\x70\42\54\x22\63\160\x78\40\x73\x6f\154\x69\144\40\162\145\x64\42\51\x2c\x24\x6d\157\50\42\151\156\x70\165\x74\x5b\x6e\141\155\x65\75\160\150\x6f\x6e\145\x5f\166\x65\x72\x69\x66\x79\135\42\51\56\x66\x6f\x63\165\x73\x28\x29\x7d\40\73\x7d\54";
        $Nx .= "\145\x72\162\157\x72\72\146\165\156\x63\164\151\x6f\156\50\157\x2c\145\54\x6e\x29\x7b\175\175\51\175\51\73\x7d\x29\73\74\57\x73\x63\x72\151\x70\164\x3e";
        return $Nx;
    }
    public function email_shortcode()
    {
        $Hb = "\x3c\144\x69\x76\40\x63\x6c\141\163\x73\x3d\40\47\155\x6f\x6c\157\x61\x64\x65\x72\x27\76\74\x2f\x64\151\x76\76";
        $hx = "\74\x64\151\166\x20\163\x74\171\x6c\145\75\47\155\x61\162\x67\x69\156\x2d\x74\x6f\160\x3a\40\x32\x25\73\x27\x3e\74\x62\x75\x74\164\x6f\156\40\164\x79\160\x65\75\47\x62\165\164\x74\x6f\x6e\47\40\144\x69\163\141\142\154\x65\x64\75\x27\144\x69\163\141\142\x6c\145\x64\47\x20\143\x6c\x61\x73\163\x3d\x27\142\x75\x74\x74\157\156\x20\x61\154\x74\47\x20";
        $hx .= "\163\164\171\154\145\75\47\167\151\x64\164\x68\x3a\61\60\x30\x25\x3b\x68\145\151\147\x68\x74\x3a\63\60\x70\x78\73\146\x6f\156\164\55\146\x61\x6d\151\x6c\171\x3a\x20\x52\157\142\x6f\x74\x6f\x3b\146\x6f\156\x74\x2d\x73\151\172\145\72\x20\x31\62\160\x78\x20\x21\151\x6d\160\x6f\162\164\141\x6e\x74\x3b\x27\x20\151\x64\75\x27\x6d\x69\156\x69\157\x72\x61\x6e\147\145\137\x6f\x74\x70\137\x74\157\153\x65\156\x5f\163\165\x62\155\151\x74\47\x20";
        $hx .= "\164\151\x74\154\x65\75\x27\120\154\x65\x61\163\145\x20\x45\156\x74\145\162\40\x61\156\40\145\x6d\141\151\x6c\40\164\x6f\40\x65\x6e\x61\142\x6c\x65\40\164\x68\151\x73\x2e\x27\76\x43\154\151\x63\153\40\110\x65\162\145\40\x74\x6f\40\126\x65\162\x69\146\171\40\x79\x6f\165\x72\x20\x65\x6d\141\x69\x6c\x3c\57\142\165\x74\164\157\x6e\x3e\x3c\57\x64\x69\x76\76\74\144\151\x76\40\163\x74\171\x6c\145\x3d\47\x6d\x61\x72\147\x69\x6e\x2d\164\x6f\160\x3a\62\x25\47\76";
        $hx .= "\x3c\x64\x69\x76\x20\x69\x64\x3d\47\155\157\x5f\155\x65\x73\x73\x61\147\145\47\40\150\151\x64\144\x65\x6e\x3d\47\47\x20\x73\164\171\x6c\145\x3d\47\142\x61\143\x6b\x67\x72\x6f\x75\x6e\144\55\143\157\x6c\x6f\x72\x3a\x20\x23\x66\67\x66\x36\x66\x37\73\x70\x61\144\144\x69\x6e\147\72\40\x31\145\155\40\62\x65\155\40\x31\145\155\40\63\x2e\65\x65\x6d\73\47\x27\76\74\57\144\151\x76\76\74\x2f\x64\x69\166\76";
        $Nx = "\x3c\x73\x63\162\151\160\164\x3e\152\x51\x75\x65\162\x79\50\144\157\143\x75\x6d\145\156\164\x29\56\x72\145\x61\x64\x79\50\146\x75\156\x63\x74\x69\x6f\156\x28\51\173\x24\155\157\75\152\121\165\x65\x72\x79\73\40\x76\141\162\40\144\x69\x76\105\154\145\x6d\x65\156\x74\40\x3d\x20\x22" . $hx . "\42\73\x20";
        $Nx .= "\44\x6d\157\x28\42\151\156\160\x75\x74\x5b\x6e\x61\x6d\145\x3d\x75\x73\x65\x72\137\x65\x6d\x61\x69\x6c\x5d\x22\51\56\143\x68\x61\156\147\x65\x28\146\x75\x6e\x63\x74\151\x6f\156\x28\x29\x7b\x20\x69\146\50\41\44\155\157\50\164\150\x69\x73\x29\56\166\x61\154\x28\51\x29\x7b\x20";
        $Nx .= "\44\155\x6f\x28\42\43\x6d\151\156\151\x6f\162\141\x6e\x67\145\x5f\157\x74\160\x5f\x74\157\x6b\145\x6e\137\x73\x75\x62\155\x69\164\x22\x29\x2e\160\162\x6f\x70\50\42\x64\x69\163\x61\142\x6c\145\144\42\54\x74\x72\165\145\x29\x3b\40\x7d\145\x6c\x73\x65\x7b\40";
        $Nx .= "\44\155\157\x28\x22\x23\x6d\x69\156\x69\157\x72\x61\156\147\x65\x5f\157\x74\x70\137\x74\157\153\x65\x6e\137\163\165\x62\x6d\151\x74\42\51\56\160\162\157\x70\x28\x22\x64\151\163\141\142\x6c\145\144\x22\54\146\141\154\163\x65\51\73\40\175\x20\x7d\x29\x3b\40";
        $Nx .= "\44\x6d\x6f\x28\144\151\166\x45\154\x65\155\145\156\x74\51\56\151\156\163\x65\x72\x74\101\x66\x74\145\162\50\44\x6d\x6f\50\40\x22\x69\x6e\x70\165\x74\x5b\x6e\x61\155\x65\x3d\x75\x73\145\x72\137\145\x6d\x61\151\154\x5d\x22\x29\51\73\40\44\155\x6f\x28\x22\x23\155\x69\x6e\x69\x6f\162\141\156\147\145\x5f\x6f\164\160\137\x74\x6f\x6b\145\x6e\x5f\163\165\x62\x6d\x69\x74\42\51\56\x63\x6c\x69\x63\153\x28\146\x75\156\143\164\x69\x6f\x6e\x28\x6f\51\x7b\40";
        $Nx .= "\x76\141\x72\x20\x65\x3d\44\x6d\x6f\50\x22\151\x6e\x70\x75\x74\x5b\156\141\155\x65\x3d\165\163\145\x72\137\145\x6d\141\x69\154\135\x22\x29\56\166\x61\x6c\x28\51\x3b\40\x24\155\x6f\x28\x22\43\x6d\157\137\155\145\x73\163\x61\x67\145\42\51\x2e\x65\155\x70\x74\x79\50\51\54\44\x6d\x6f\50\42\x23\155\157\x5f\x6d\145\163\x73\x61\147\145\x22\51\x2e\x61\160\160\145\156\144\x28\42" . $Hb . "\x22\51\54";
        $Nx .= "\44\155\x6f\x28\42\x23\155\157\x5f\x6d\145\x73\163\141\x67\145\x22\x29\x2e\163\150\157\x77\50\x29\x2c\44\155\x6f\x2e\x61\152\x61\170\x28\x7b\165\x72\154\72\42" . site_url() . "\57\x3f\157\160\164\x69\157\x6e\75\x6d\x69\156\151\157\162\x61\x6e\147\145\55\x75\x6c\164\x69\42\x2c\164\x79\160\145\72\42\120\117\x53\x54\42\x2c\144\x61\164\141\x3a\173\x73\x65\x63\x75\162\151\x74\x79\72\x22" . wp_create_nonce($this->nonce) . "\42\x2c\40\x75\163\145\x72\x5f\x65\155\141\151\x6c\x3a\x65\175\x2c\x63\x72\x6f\163\163\x44\x6f\155\141\151\x6e\72\41\x30\x2c\144\x61\x74\x61\x54\x79\x70\145\72\x22\x6a\x73\157\x6e\x22\54\x73\x75\x63\x63\145\x73\163\72\146\x75\156\143\164\151\x6f\x6e\x28\x6f\51\173\x20\151\x66\50\157\x2e\x72\x65\x73\x75\x6c\164\x3d\x3d\x22\163\165\x63\143\145\x73\x73\42\51\173\x24\x6d\x6f\50\x22\x23\x6d\x6f\x5f\x6d\145\x73\x73\141\147\145\x22\x29\56\145\155\160\x74\x79\x28\x29\54\44\x6d\x6f\50\x22\x23\155\157\x5f\155\x65\x73\x73\x61\x67\x65\x22\51\56\x61\160\x70\145\x6e\x64\x28\157\x2e\155\145\x73\163\x61\147\x65\x29\x2c\44\x6d\x6f\x28\x22\43\155\157\137\155\x65\x73\163\x61\x67\145\x22\51\x2e\x63\x73\x73\50\x22\x62\x6f\x72\x64\145\x72\55\164\157\160\42\x2c\x22\63\x70\170\x20\x73\x6f\154\x69\x64\40\147\x72\145\145\x6e\42\x29\54\44\155\x6f\x28\x22\151\x6e\x70\x75\x74\x5b\156\x61\x6d\145\75\x65\x6d\141\x69\154\x5f\x76\145\162\151\x66\171\135\42\51\56\x66\157\143\165\163\50\51\x7d\145\x6c\163\x65\x7b\x24\155\157\50\42\43\x6d\x6f\x5f\x6d\x65\163\x73\141\x67\x65\42\51\x2e\145\x6d\160\164\x79\x28\51\54\44\155\157\50\42\x23\x6d\x6f\137\x6d\145\x73\163\141\147\x65\42\51\x2e\141\160\x70\145\156\x64\x28\157\56\x6d\x65\163\163\141\147\x65\51\54\x24\155\x6f\50\42\x23\x6d\x6f\x5f\x6d\x65\163\x73\x61\x67\x65\42\x29\x2e\143\163\163\50\42\142\157\162\x64\x65\x72\x2d\x74\x6f\x70\x22\x2c\42\63\x70\x78\40\x73\x6f\154\151\x64\x20\162\x65\144\42\51\x2c\x24\x6d\x6f\50\x22\151\156\160\165\164\133\x6e\141\x6d\145\x3d\160\x68\157\x6e\x65\x5f\166\x65\162\151\x66\171\135\x22\51\x2e\x66\x6f\143\x75\x73\50\51\175\40\73\x7d\54\x65\x72\x72\x6f\162\x3a\x66\165\156\x63\164\151\x6f\x6e\50\x6f\x2c\145\54\156\51\173\175\175\x29\x7d\51\73\175\51\73\x3c\x2f\163\143\x72\x69\160\x74\76";
        return $Nx;
    }
    private function handle_ulti_form($od)
    {
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto Ge5;
        }
        SessionUtils::add_email_verified($this->form_session_var, $od["\165\163\145\162\x5f\x65\155\141\x69\x6c"]);
        $this->send_challenge('', $od["\x75\163\x65\162\x5f\145\x6d\x61\151\x6c"], null, null, VerificationType::EMAIL);
        goto s1h;
        Ge5:
        SessionUtils::add_phone_verified($this->form_session_var, $od["\165\x73\x65\x72\137\160\x68\x6f\156\x65"]);
        $this->send_challenge('', null, null, $od["\165\163\x65\x72\137\x70\150\x6f\x6e\x65"], VerificationType::PHONE);
        s1h:
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, "\x73\145\143\165\162\x69\x74\171", false)) {
            goto dIY;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), MoConstants::ERROR_JSON_TYPE));
        dIY:
        MoPHPSessions::check_session();
        $this->checkIfOTPSent();
        $this->checkIntegrityAndValidateOTP($_POST);
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        MoPHPSessions::check_session();
        $od["\x6f\164\x70\124\171\x70\145"] = strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\160\x68\x6f\x6e\x65" : "\145\x6d\141\151\154";
        $this->checkIntegrity($od);
        $this->validate_challenge(sanitize_text_field($od["\x6f\x74\160\x54\x79\160\145"]), null, sanitize_text_field($od["\157\164\x70\x5f\x74\x6f\x6b\145\x6e"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $od["\157\164\160\124\171\160\x65"])) {
            goto l7c;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto Yt_;
        l7c:
        if (!(VerificationType::PHONE === $od["\157\x74\160\124\x79\160\x65"])) {
            goto CSC;
        }
        SessionUtils::add_phone_submitted($this->form_session_var, sanitize_text_field($od["\x75\163\x65\x72\137\x70\150\x6f\156\x65"]));
        CSC:
        if (!(VerificationType::EMAIL === $od["\157\x74\x70\x54\171\x70\x65"])) {
            goto pCH;
        }
        SessionUtils::add_email_submitted($this->form_session_var, sanitize_email($od["\165\x73\x65\162\x5f\145\155\x61\151\x6c"]));
        pCH:
        $this->unset_otp_session_variables();
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        Yt_:
    }
    private function checkIfOTPSent()
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto JhF;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_VERIFY_CODE), MoConstants::ERROR_JSON_TYPE));
        JhF:
    }
    private function checkIntegrity($od)
    {
        if (!(VerificationType::PHONE === $od["\x6f\x74\x70\x54\171\160\x65"])) {
            goto muw;
        }
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\x75\163\145\x72\x5f\x70\x68\x6f\156\145"]))) {
            goto wP_;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        wP_:
        muw:
        if (!(VerificationType::EMAIL === $od["\157\x74\160\x54\x79\x70\x65"])) {
            goto Wic;
        }
        if (SessionUtils::is_email_verified_match($this->form_session_var, is_email($od["\165\x73\145\162\137\x65\x6d\x61\x69\154"]) ? sanitize_email($od["\x75\163\145\x72\x5f\145\x6d\141\151\x6c"]) : sanitize_text_field($od["\165\x73\145\162\x5f\x65\155\141\151\154"]))) {
            goto qwO;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        qwO:
        Wic:
    }
    public function register_ulti_verify_script()
    {
        wp_register_script("\165\x6c\x74\x69\157\x74\160\x62\x75\164\x74\157\156\x73\143\x72\151\x70\164", MOV_URL . "\151\x6e\143\x6c\x75\x64\145\163\57\x6a\163\57\155\157\165\154\x74\x69\160\x72\x6f\56\x6d\151\156\x2e\x6a\163", array("\152\x71\165\x65\x72\x79"), MOV_VERSION, false);
        wp_localize_script("\x75\154\x74\151\x6f\164\160\142\x75\164\164\157\156\x73\143\162\151\160\164", "\155\x6f\165\x6c\164\x69\166\141\x72", array("\x73\x69\164\145\x55\122\114" => wp_ajax_url(), "\156\x6f\156\143\145" => wp_create_nonce($this->nonce), "\157\x74\x70\x54\171\160\145" => $this->otp_type, "\x76\141\x63\164\x69\157\x6e" => $this->validate_otp_action, "\146\157\x72\155\x44\145\164\141\151\x6c\x73" => $this->form_details, "\x62\x75\164\164\x6f\156\164\145\170\x74" => mo_($this->button_text), "\151\155\x67\x55\x52\114" => MOV_URL . "\x69\156\143\x6c\x75\x64\145\163\x2f\151\x6d\141\147\145\163\x2f\x6c\157\x61\144\x65\x72\x2e\x67\151\x66"));
        wp_enqueue_script("\165\x6c\x74\x69\157\164\160\142\x75\164\164\x6f\156\x73\x63\162\151\160\x74");
    }
    private function validateAndProcessOTP(&$PF, $Tm, $AQ)
    {
        $x_ = $this->get_verification_type();
        $this->validate_challenge($x_, null, $AQ);
        if (!SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $x_)) {
            goto Pff;
        }
        $this->unset_otp_session_variables();
        $PF = array("\164\x79\160\x65" => $Tm, "\x76\141\x6c\x75\x65" => 1);
        goto SKm;
        Pff:
        $PF = array("\164\171\160\x65" => $Tm, "\x76\x61\x6c\165\145" => MoUtility::get_invalid_otp_method());
        SKm:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto I29;
        }
        array_push($hG, $this->phone_form_id);
        I29:
        return $hG;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto dAJ;
        }
        return;
        dAJ:
        $this->is_form_enabled = $this->sanitize_form_post("\165\154\x74\x69\x70\x72\x6f\x5f\x65\x6e\x61\x62\154\x65");
        $this->otp_type = $this->sanitize_form_post("\x75\154\x74\151\x70\162\157\x5f\x74\171\x70\x65");
        update_mo_option("\165\x6c\164\x69\x70\162\157\137\145\156\x61\142\x6c\x65", $this->is_form_enabled);
        update_mo_option("\165\x6c\x74\151\x70\x72\157\137\164\171\160\145", $this->otp_type);
    }
}
IfP:
