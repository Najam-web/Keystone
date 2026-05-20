<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\x50\101\x54\110")) {
    goto L6;
}
exit;
L6:
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoPHPSessions;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\BaseMessages;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Helper\Templates\DefaultPopup;
use OTP\Traits\Instance;
use ReflectionException;
use WC_Checkout;
use WP_Error;
if (class_exists("\115\157\127\103\x43\x68\x65\143\x6b\157\165\x74\x4e\145\167")) {
    goto o1;
}
class MoWCCheckoutNew extends FormHandler implements IFormHandler
{
    use Instance;
    private $enabled_address;
    private $popup_enabled;
    private $guest_check_out_only;
    private $payment_methods;
    private $selective_payment;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::WC_NEW_CHECKOUT;
        $this->type_phone_tag = "\x6d\x6f\x5f\x77\x63\137\x70\150\x6f\x6e\x65\137\x65\x6e\x61\x62\154\x65";
        $this->type_email_tag = "\155\x6f\x5f\167\x63\137\145\155\141\151\x6c\x5f\145\x6e\141\142\x6c\145";
        $this->form_key = "\x57\103\x5f\103\x48\105\x43\113\117\x55\x54\137\x46\117\122\115";
        $this->form_name = mo_("\x57\157\157\143\157\155\155\x65\162\x63\x65\40\103\150\145\143\x6b\x6f\x75\x74\x20\x46\x6f\162\155");
        $this->is_form_enabled = $this->mo_get_migrated_option("\167\x63\x5f\156\145\167\137\x63\150\x65\143\x6b\x6f\165\x74\137\x65\156\x61\x62\154\x65", "\x77\143\x5f\x63\150\145\143\153\157\x75\164\137\x65\156\141\142\154\145");
        $this->form_documents = MoFormDocs::WC_NEW_CHECKOUT_LINK;
        $this->generate_otp_action = "\x6d\157\137\x6e\x65\x77\137\x77\x63\137\163\x65\x6e\x64\x5f\157\164\160";
        $this->validate_otp_action = "\x6d\157\x5f\x6e\x65\167\x5f\167\x63\137\x76\145\x72\151\146\x79\x5f\157\164\160";
        $this->button_text = get_mo_option("\x77\143\137\x63\150\145\x63\x6b\157\x75\x74\137\x62\165\x74\164\x6f\156\137\154\x69\x6e\153\x5f\x74\x65\170\x74");
        $this->button_text = !MoUtility::is_blank($this->button_text) ? $this->button_text : (!$this->popup_enabled ? mo_("\126\x65\x72\151\146\171\40\x59\157\165\162\40\120\165\162\x63\150\x61\x73\145") : mo_("\x50\x6c\x61\143\x65\40\x4f\162\144\x65\x72"));
        parent::__construct();
    }
    public function handle_form()
    {
        if (!function_exists("\x69\x73\137\160\154\x75\x67\151\156\x5f\x61\x63\x74\x69\x76\x65")) {
            include_once ABSPATH . "\167\x70\55\141\144\155\151\x6e\x2f\x69\x6e\x63\154\165\144\145\163\x2f\x70\x6c\165\x67\151\156\x2e\160\150\160";
        }
        if (is_plugin_active("\x77\x6f\157\143\x6f\x6d\x6d\x65\162\143\x65\x2f\x77\157\157\x63\x6f\x6d\x6d\145\162\x63\145\x2e\x70\150\160")) {
            goto Aa;
        }
        return;
        Aa:
        if (mo_is_block_based_checkout()) {
            goto zd;
        }
        return;
        zd:
        if (!class_exists("\127\x43\137\x53\x68\x69\x70\x70\x69\x6e\147\x5f\x5a\x6f\x6e\145\x73")) {
            goto vb;
        }
        $this->enabled_address = $this->get_woocommerce_shipping_address_setting();
        goto IQ;
        vb:
        $this->enabled_address = "\x62\151\x6c\x6c\151\156\x67";
        IQ:
        $this->phone_form_id = "\x73\150\151\160\160\151\156\x67" === $this->enabled_address ? "\43\x73\x68\x69\160\x70\151\x6e\x67\55\160\150\x6f\156\145" : "\x23\x62\x69\x6c\x6c\151\156\x67\55\160\150\x6f\156\x65";
        $this->otp_type = $this->mo_get_migrated_option("\167\x63\x5f\x6e\145\x77\x5f\143\150\x65\x63\153\157\165\164\137\164\x79\x70\x65", "\167\143\137\x63\x68\x65\143\153\x6f\165\164\x5f\164\171\160\x65");
        $this->payment_methods = maybe_unserialize(get_mo_option("\x77\143\x5f\143\150\145\143\153\x6f\165\x74\x5f\x70\x61\171\x6d\145\x6e\x74\137\164\171\x70\145"));
        $this->payment_methods = $this->payment_methods ? $this->payment_methods : WC()->payment_gateways->payment_gateways();
        $this->selective_payment = get_mo_option("\x77\143\x5f\143\150\x65\x63\x6b\x6f\165\164\137\x73\145\x6c\x65\x63\164\x69\x76\x65\137\160\x61\x79\155\x65\156\164");
        $this->popup_enabled = $this->mo_get_migrated_option("\167\x63\137\156\145\x77\137\x63\150\x65\x63\x6b\x6f\x75\x74\137\x70\157\160\x75\x70", "\167\143\x5f\143\x68\x65\x63\153\x6f\x75\164\x5f\160\157\x70\165\160");
        $this->guest_check_out_only = $this->mo_get_migrated_option("\167\x63\x5f\x6e\x65\x77\137\143\x68\145\143\x6b\x6f\165\164\x5f\x67\165\145\x73\164", "\167\143\137\143\150\x65\143\153\157\x75\x74\137\147\165\145\x73\164");
        $this->restrict_duplicates = get_mo_option("\x77\x63\x5f\143\x68\145\143\x6b\x6f\165\x74\x5f\x72\145\x73\164\162\151\x63\164\137\x64\x75\160\x6c\x69\143\141\164\x65\163");
        if (!($this->guest_check_out_only && is_user_logged_in())) {
            goto fq;
        }
        return;
        fq:
        add_action("\x77\160\137\141\x6a\x61\170\137{$this->generate_otp_action}", array($this, "\x73\145\x6e\144\137\x6f\164\x70"));
        add_action("\x77\160\137\x61\x6a\141\170\137\156\157\x70\162\x69\166\137{$this->generate_otp_action}", array($this, "\163\145\x6e\144\x5f\x6f\164\160"));
        add_action("\167\160\x5f\141\152\141\170\137{$this->validate_otp_action}", array($this, "\x70\162\157\x63\145\x73\x73\x46\157\x72\x6d\101\x6e\x64\x56\141\154\151\144\141\164\x65\x4f\x54\120"));
        add_action("\167\160\x5f\141\152\x61\x78\x5f\156\x6f\x70\162\x69\166\137{$this->validate_otp_action}", array($this, "\x70\162\x6f\x63\x65\163\x73\106\157\162\x6d\x41\x6e\x64\x56\x61\x6c\x69\144\x61\x74\x65\x4f\x54\x50"));
        if (!$this->popup_enabled) {
            goto LY;
        }
        add_action("\x77\x6f\157\x63\x6f\x6d\x6d\x65\162\143\x65\x5f\142\x6c\x6f\143\x6b\163\x5f\143\x68\145\x63\x6b\x6f\165\x74\x5f\145\156\161\165\145\x75\145\137\x64\x61\x74\x61", array($this, "\141\x64\144\x5f\143\x75\163\x74\157\x6d\x5f\160\157\160\165\160"), 99);
        LY:
        add_action("\x77\160\x5f\145\x6e\x71\165\x65\165\x65\137\163\143\x72\151\x70\x74\x73", array($this, "\145\x6e\161\165\145\x75\x65\x5f\163\x63\x72\151\x70\164\137\157\156\x5f\x70\x61\147\x65"));
        add_action("\x77\157\x6f\143\157\155\x6d\x65\x72\x63\145\x5f\x73\164\157\x72\x65\137\x61\x70\x69\137\143\x68\145\x63\153\157\165\164\x5f\157\162\x64\x65\162\x5f\x70\162\157\x63\145\x73\x73\145\144", array($this, "\155\171\137\x63\165\163\x74\157\155\x5f\143\x68\x65\143\153\x6f\165\164\137\x66\151\145\154\x64\x5f\160\x72\x6f\x63\145\163\163"), 99, 1);
    }
    private function mo_get_migrated_option($Ag, $Tw)
    {
        $yA = get_mo_option($Ag);
        if (!$yA) {
            goto Y_;
        }
        update_mo_option($Tw, $yA);
        delete_mo_option($Ag);
        Y_:
        return get_mo_option($Tw);
    }
    private function get_woocommerce_shipping_address_setting()
    {
        if (!empty(\WC_Shipping_Zones::get_zones())) {
            goto q6;
        }
        return "\142\x69\154\x6c\x69\x6e\x67";
        q6:
        $WG = get_option("\167\157\157\x63\157\155\x6d\145\162\143\145\x5f\x73\x68\x69\160\137\164\x6f\137\x64\x65\163\164\x69\x6e\141\164\151\157\x6e");
        if ("\x62\x69\154\154\151\x6e\147\137\x6f\156\x6c\x79" === $WG) {
            goto mx;
        }
        return $this->has_shipping_methods() ? "\163\150\151\x70\160\x69\156\147" : "\142\x69\154\x6c\151\x6e\x67";
        goto wg;
        mx:
        return "\142\x69\x6c\154\151\156\147";
        wg:
    }
    public function add_custom_popup()
    {
        $Di = DefaultPopup::instance();
        $DN = "\x3c\144\x69\x76\x20\151\x64\75\x22\155\x6f\x5f\x6d\145\163\163\x61\x67\x65\137\167\143\x5f\160\157\x70\137\165\x70\42\x3e\x3c\x2f\x64\x69\166\x3e";
        $CY = "\x6d\157\137\x77\x63\x5f\x70\x68\157\x6e\x65\x5f\145\x6e\x61\142\x6c\145" === $this->otp_type ? "\160\x68\157\x6e\x65" : "\145\x6d\x61\151\x6c";
        $pC = "\x66\162\157\155\x5f\142\157\164\150";
        $ZS = "\x3c\x64\x69\166\40\151\144\x3d\42\160\157\x70\x75\x70\x5f\x77\x63\x5f\x6d\x6f\42\40\x73\164\171\x6c\x65\75\42\x64\151\163\160\x6c\x61\171\72\x6e\157\156\145\42\x3e" . apply_filters("\155\157\x5f\x74\x65\x6d\160\154\141\164\145\x5f\142\165\x69\x6c\144", '', $Di->get_template_key(), $DN, $CY, $pC) . "\74\57\144\151\166\x3e";
        echo "\74\163\143\x72\x69\160\164\x20\164\171\x70\x65\75\x22\x74\145\170\x74\x2f\x6a\141\x76\141\x73\x63\162\151\160\164\42\x3e\xd\xa\x9\x9\x9\11\11\x64\x6f\143\165\155\x65\x6e\x74\56\141\144\x64\x45\166\145\x6e\164\114\x69\163\x74\x65\156\x65\x72\x28\x27\104\117\x4d\x43\x6f\156\x74\145\156\x74\114\157\141\x64\x65\x64\x27\54\40\146\165\156\143\x74\x69\157\x6e\50\51\40\x7b\xd\xa\x9\x9\11\11\x9\x9\146\x75\156\143\164\x69\157\156\40\155\x6f\137\143\150\145\143\x6b\x5f\146\157\162\155\137\154\157\x61\144\x65\x64\50\x29\40\x7b\15\12\11\x9\x9\x9\11\x9\11\151\x66\40\x28\152\121\x75\145\x72\x79\x28\42\x2e\x77\143\x2d\x62\154\x6f\x63\x6b\55\x63\157\x6d\x70\157\156\x65\156\164\163\55\x61\x64\x64\x72\145\x73\163\55\146\x6f\162\155\x5f\137\x70\150\157\156\x65\x20\151\x6e\160\165\x74\133\164\x79\160\x65\x3d\164\x65\x6c\x5d\42\51\56\x6c\x65\x6e\147\x74\x68\x20\174\174\40\x6a\x51\165\x65\162\x79\50\x22\x2e\167\143\55\142\x6c\157\143\153\x2d\143\x6f\155\160\x6f\156\145\x6e\164\x73\55\x74\x65\170\164\x2d\151\x6e\160\x75\164\40\151\x6e\160\165\164\133\164\171\160\x65\x3d\x74\x65\x6c\135\x22\51\x2e\154\145\156\147\x74\x68\40\51\x20\x7b\15\xa\x9\x9\x9\11\11\x9\x9\11\x6d\157\x5f\x61\144\x64\137\143\x75\163\164\x6f\155\x5f\160\157\160\165\160\50\x29\x3b\xd\xa\11\x9\x9\x9\11\x9\x9\x7d\40\x65\154\163\145\x20\x7b\15\12\11\x9\11\x9\11\x9\x9\x9\x73\x65\164\124\151\155\145\157\165\164\50\x6d\157\x5f\143\150\145\143\x6b\x5f\146\x6f\x72\x6d\137\154\157\141\144\145\144\54\40\x31\60\x30\x29\x3b\15\12\x9\11\x9\x9\11\11\11\175\xd\xa\x9\11\x9\x9\x9\11\175\xd\xa\xd\12\x9\11\x9\x9\x9\11\x6d\157\137\x63\x68\x65\143\x6b\137\x66\x6f\162\x6d\x5f\154\157\141\144\x65\x64\50\51\73\xd\xa\x9\11\11\x9\x9\11\x66\x75\156\143\x74\x69\157\x6e\x20\155\x6f\x5f\x61\x64\x64\137\143\165\163\164\x6f\155\137\x70\157\x70\x75\x70\x28\x29\40\173\xd\xa\11\11\11\x9\x9\x9\x9\166\141\x72\40\x68\x74\x6d\154\x43\157\x6e\164\x65\x6e\164\x20\x3d\40" . wp_json_encode(htmlspecialchars_decode($ZS)) . "\x3b\xd\12\x9\x9\11\x9\11\11\11\166\141\162\x20\x66\x6f\x72\155\x20\x3d\40\x6a\x51\165\145\162\171\50\42\x2e\167\143\x2d\x62\x6c\x6f\143\x6b\x2d\x63\x68\145\x63\x6b\x6f\165\x74\x5f\137\x66\x6f\x72\155\42\x29\73\15\xa\11\x9\11\11\11\11\x9\x66\x6f\x72\x6d\x2e\x61\x70\x70\145\156\x64\50\x68\x74\155\154\x43\157\156\x74\x65\156\x74\x29\x3b\15\xa\x9\x9\x9\x9\x9\11\x9\x66\157\162\155\56\x66\x69\x6e\x64\x28\42\x69\156\x70\165\164\x5b\164\171\160\145\75\47\x68\x69\x64\x64\145\156\x27\x5d\x5b\156\141\155\145\75\47\x6f\160\164\151\x6f\x6e\47\135\133\x76\141\154\x75\145\x3d\47\x6d\151\x6e\151\157\162\141\156\147\145\x2d\x76\x61\154\151\x64\141\164\x65\55\x6f\x74\160\x2d\x66\x6f\x72\155\x27\135\x22\x29\x2e\x72\145\155\157\x76\145\50\x29\73\15\xa\x9\x9\x9\x9\11\11\11\x76\x61\162\x20\x70\x6f\160\x75\160\146\157\162\x6d\40\75\40\x6a\x51\165\x65\x72\171\50\42\43\155\157\x5f\x76\141\154\151\x64\x61\164\x65\137\146\x6f\162\x6d\42\51\x3b\xd\xa\x9\11\x9\11\11\11\x9\160\x6f\x70\165\x70\146\x6f\162\x6d\56\143\x68\x69\154\144\x72\x65\156\50\51\56\141\160\x70\x65\x6e\x64\x54\x6f\x28\x70\x6f\160\x75\160\x66\157\x72\155\x2e\160\x61\162\x65\156\x74\x28\x29\51\73\xd\12\11\x9\x9\x9\x9\11\11\x70\157\x70\x75\160\x66\x6f\162\155\56\162\x65\x6d\157\166\x65\x28\51\73\15\xa\x9\11\11\x9\11\x9\11\152\121\165\x65\162\x79\x28\47\133\x6e\x61\155\x65\x3d\42\155\x6f\137\157\x74\160\x5f\x74\x6f\x6b\145\156\42\x5d\47\x29\x2e\x61\164\x74\162\50\x7b\x20\x69\x64\x3a\x20\x27\x6d\x6f\137\x6f\164\160\x5f\164\157\153\x65\156\47\54\x20\x6e\141\x6d\145\x3a\40\47\157\x72\144\x65\162\x5f\166\x65\x72\x69\146\x79\47\x20\x7d\51\73\xd\xa\11\x9\x9\11\11\x9\x9\152\x51\165\x65\162\x79\x28\47\x5b\x6e\141\x6d\x65\x3d\x22\x6d\x69\x6e\x69\157\x72\x61\156\x67\145\137\157\164\160\x5f\164\x6f\153\145\156\x5f\x73\x75\142\155\151\164\42\135\x27\x29\x2e\162\145\160\x6c\x61\143\145\127\151\164\150\50\x6a\121\165\x65\162\x79\x28\x27\x3c\151\x6e\160\x75\164\76\47\x2c\x20\x7b\15\xa\x9\x9\x9\11\11\11\11\x9\164\x79\160\x65\x3a\x20\47\142\165\x74\x74\157\156\47\x2c\15\12\x9\x9\11\11\x9\x9\x9\x9\151\x64\72\x20\47\155\151\156\x69\x6f\162\141\x6e\147\145\137\x6f\x74\160\x5f\x76\141\154\151\144\x61\x74\x65\137\x73\x75\x62\155\151\164\x27\x2c\15\xa\x9\11\x9\x9\x9\11\11\x9\143\x6c\141\163\163\72\x20\152\x51\165\x65\x72\x79\x28\x27\x5b\x6e\141\155\x65\x3d\x22\x6d\x69\156\x69\x6f\162\141\156\147\145\x5f\x6f\x74\x70\137\x74\157\x6b\145\x6e\137\163\x75\142\x6d\151\x74\42\x5d\47\x29\x2e\x61\164\164\162\x28\x27\143\154\x61\x73\163\x27\x29\x2c\15\xa\11\11\x9\11\11\11\11\x9\x76\x61\x6c\165\x65\x3a\40\152\121\x75\x65\162\x79\x28\x27\x5b\x6e\141\155\145\75\x22\155\x69\x6e\151\157\162\141\x6e\147\145\x5f\x6f\164\160\x5f\164\x6f\153\x65\156\137\163\165\x62\x6d\151\164\42\x5d\47\x29\56\141\164\x74\162\x28\x27\x76\x61\154\165\145\47\x29\15\xa\x9\11\x9\11\11\11\11\x7d\x29\51\x3b\15\xa\11\11\11\11\x9\11\x9\x6a\x51\165\145\162\x79\50\x27\56\143\154\x6f\163\x65\x27\x29\x2e\162\x65\155\157\x76\145\101\164\x74\162\x28\47\157\x6e\x63\x6c\x69\x63\153\x27\51\73\xd\xa\x9\x9\11\11\11\11\x9\152\x51\165\145\162\x79\50\x22\x23\x76\x61\154\x69\144\141\164\x69\x6f\x6e\x5f\x67\157\x42\141\143\x6b\137\146\157\162\155\54\x20\x23\x76\x65\162\x69\x66\151\143\141\164\151\157\x6e\x5f\x72\x65\x73\x65\x6e\x64\x5f\157\x74\x70\x5f\146\157\162\x6d\x2c\40\x23\147\x6f\102\x61\x63\153\x5f\143\x68\x6f\151\143\x65\137\157\x74\x70\x5f\146\157\162\155\42\51\x2e\x72\x65\x6d\x6f\x76\145\x28\x29\x3b\xd\12\x9\11\11\x9\11\x9\x9\152\x51\x75\145\162\x79\50\x27\x61\x5b\157\156\x63\x6c\151\x63\x6b\x3d\x22\x6d\x6f\x5f\x6f\164\160\137\166\x65\162\151\x66\151\x63\141\164\151\157\x6e\x5f\x72\x65\x73\x65\x6e\144\50\51\42\x5d\47\51\56\141\164\x74\x72\x28\x27\151\x64\47\x2c\40\x27\x6d\157\137\157\164\x70\137\166\x65\162\151\x66\x69\143\x61\x74\151\x6f\156\x5f\x72\x65\163\145\156\x64\x27\51\56\x72\145\x6d\x6f\166\145\x41\164\164\162\50\47\157\x6e\x63\x6c\151\x63\153\47\x29\x3b\15\12\x9\x9\11\11\11\11\x9\x6a\x51\x75\145\x72\x79\x28\x27\56\x6d\x6f\137\x63\x75\x73\x74\157\155\x65\162\137\166\x61\x6c\x69\x64\x61\x74\x69\157\x6e\x2d\x6c\x6f\x67\151\x6e\x2d\143\157\156\x74\141\151\156\145\x72\47\51\x2e\x66\151\156\x64\50\47\151\156\x70\x75\x74\133\x74\x79\x70\x65\x3d\x22\150\x69\144\144\145\156\x22\x5d\x27\x29\x2e\162\145\x6d\157\x76\x65\x28\51\x3b\15\xa\11\11\x9\11\11\x9\x9\152\x51\x75\145\x72\x79\50\x22\43\155\157\137\x6d\x65\x73\x73\x61\147\x65\x22\x29\x2e\x72\145\x6d\157\x76\x65\50\x29\x3b\15\12\11\11\x9\x9\11\x9\175\15\xa\11\11\x9\11\11\x7d\51\73\xd\xa\11\x9\11\x9\74\57\x73\143\x72\151\x70\164\76";
    }
    private function has_shipping_methods()
    {
        $Ky = \WC_Shipping_Zones::get_zones();
        $DE = false;
        foreach ($Ky as $wD) {
            $f3 = new \WC_Shipping_Zone($wD["\151\144"]);
            $WW = $f3->get_shipping_methods();
            if (empty($WW)) {
                goto hV;
            }
            $DE = true;
            goto Df;
            hV:
            zB:
        }
        Df:
        $ld = new \WC_Shipping_Zone(0);
        $Ms = $ld->get_shipping_methods();
        if (empty($Ms)) {
            goto WP;
        }
        $DE = true;
        WP:
        return $DE;
    }
    public function send_otp()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Ou;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        Ou:
        $od = MoUtility::mo_sanitize_array($_POST);
        MoPHPSessions::check_session();
        MoUtility::initialize_transaction($this->form_session_var);
        if (!(MoUtility::sanitize_check("\x6f\x74\160\x54\x79\x70\145", $od) === VerificationType::PHONE)) {
            goto XC;
        }
        $this->checkPhoneValidity($od);
        $this->process_phone_and_send_otp($od);
        XC:
        if (!(MoUtility::sanitize_check("\157\164\160\x54\x79\160\145", $od) === VerificationType::EMAIL)) {
            goto P8;
        }
        $this->process_email_and_send_otp($od);
        P8:
    }
    private function checkPhoneValidity($B2)
    {
        if (!($this->isPhoneNumberAlreadyInUse(sanitize_text_field($B2["\165\x73\x65\x72\x5f\x70\150\x6f\x6e\145"])) && $this->restrict_duplicates)) {
            goto cN;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_EXISTS), MoConstants::ERROR_JSON_TYPE));
        exit;
        cN:
    }
    private function isPhoneNumberAlreadyInUse($ye)
    {
        global $wpdb;
        $ye = MoUtility::process_phone_number($ye);
        $j1 = $this->enabled_address . "\137\x70\x68\x6f\156\145";
        $Wf = strval(wp_get_current_user()->ID);
        $dB = $wpdb->get_row($wpdb->prepare("\123\x45\114\x45\103\124\40\x60\165\x73\x65\x72\x5f\x69\144\x60\x20\106\x52\117\x4d\x20\140{$wpdb->prefix}\165\x73\145\162\155\x65\164\141\x60\x20\x57\110\x45\122\x45\40\140\155\145\164\141\x5f\153\x65\171\140\x20\75\x20\x25\163\40\x41\116\x44\x20\x60\x6d\145\164\141\x5f\x76\x61\x6c\165\x65\140\40\x3d\x20\40\x25\x73", array($j1, $ye)));
        return MoUtility::is_blank($dB) ? false : $dB->user_id !== $Wf;
    }
    private function process_phone_and_send_otp($od)
    {
        if (!MoUtility::sanitize_check("\165\163\145\162\x5f\160\x68\157\x6e\145", $od)) {
            goto e0;
        }
        $uv = sanitize_text_field($od["\165\163\x65\x72\x5f\160\150\157\x6e\x65"]);
        SessionUtils::add_phone_verified($this->form_session_var, $uv);
        $this->send_challenge('', null, null, $uv, VerificationType::PHONE);
        goto HW;
        e0:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        HW:
    }
    private function process_email_and_send_otp($od)
    {
        MoPHPSessions::check_session();
        if (!MoUtility::sanitize_check("\165\163\x65\162\x5f\x65\x6d\x61\151\x6c", $od)) {
            goto Cg;
        }
        $G6 = sanitize_email($od["\165\x73\145\x72\137\145\x6d\x61\x69\154"]);
        SessionUtils::add_email_verified($this->form_session_var, $G6);
        $this->send_challenge('', $G6, null, null, VerificationType::EMAIL);
        goto mO;
        Cg:
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        mO:
    }
    public function processFormAndValidateOTP()
    {
        if (check_ajax_referer($this->nonce, $this->nonce_key)) {
            goto Mr;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OP), MoConstants::ERROR_JSON_TYPE));
        exit;
        Mr:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->checkIntegrityAndValidateOTP($od);
    }
    private function checkIntegrityAndValidateOTP($od)
    {
        $this->checkIntegrity($od);
        $this->validate_challenge(sanitize_text_field($od["\157\164\x70\x54\x79\x70\145"]), null, sanitize_text_field($od["\157\164\160\x5f\164\x6f\153\x65\156"]));
        if (SessionUtils::is_status_match($this->form_session_var, self::VALIDATED, $od["\x6f\x74\160\124\171\160\145"])) {
            goto yu;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::INVALID_OTP), MoConstants::ERROR_JSON_TYPE));
        goto VF;
        yu:
        MoPHPSessions::add_session_var("\151\x73\x5f\157\x74\x70\x5f\x76\x65\162\151\x66\151\x65\x64\137" . $od["\157\x74\160\x54\171\x70\x65"], true);
        wp_send_json(MoUtility::create_json(MoConstants::SUCCESS_JSON_TYPE, MoConstants::SUCCESS_JSON_TYPE));
        VF:
    }
    private function checkIntegrity($od)
    {
        if (!(VerificationType::PHONE === $od["\x6f\164\160\x54\x79\x70\x65"])) {
            goto Jn;
        }
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\x75\163\145\x72\137\x70\x68\157\x6e\x65"]))) {
            goto Cq;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        Cq:
        Jn:
        if (!(VerificationType::EMAIL === $od["\157\164\x70\x54\171\x70\145"])) {
            goto Kq;
        }
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\165\x73\145\x72\137\x65\155\x61\x69\154"]))) {
            goto NH;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), MoConstants::ERROR_JSON_TYPE));
        NH:
        Kq:
    }
    public function my_custom_checkout_field_process($Y4)
    {
        $Rk = $Y4->get_data();
        $jR = $Rk["\x62\x69\154\x6c\151\156\x67"];
        $Mp = $Rk["\x73\150\x69\x70\x70\151\156\147"];
        $zh = $Rk["\x70\141\171\155\145\x6e\164\x5f\x6d\x65\x74\x68\x6f\144"];
        if ($this->isPaymentVerificationNeeded($zh)) {
            goto bm;
        }
        return;
        bm:
        $DN = $this->handle_otp_token_submitted($jR, $Mp) ? $this->handle_otp_token_submitted($jR, $Mp) : null;
        if (!empty($DN)) {
            goto cm;
        }
        $this->unset_otp_session_variables();
        goto UI;
        cm:
        $jm = WC()->session->get("\167\143\x5f\x6e\157\x74\x69\143\x65\163", array());
        $DN = apply_filters("\167\x6f\x6f\143\157\155\155\145\x72\143\145\137\141\144\144\137\x65\x72\162\x6f\162", $DN);
        if (empty($DN)) {
            goto fv;
        }
        $jm["\145\162\x72\x6f\162"][] = array("\x6e\x6f\164\x69\143\x65" => $DN, "\144\141\164\141" => $Y4);
        fv:
        return WC()->session->set("\167\x63\x5f\156\x6f\164\151\x63\x65\x73", $jm);
        UI:
    }
    private function isPaymentVerificationNeeded($zh)
    {
        return $this->selective_payment ? array_key_exists($zh, $this->payment_methods) : true;
    }
    public function handle_otp_token_submitted($W2, $bB)
    {
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto Hv;
        }
        return $this->processEmail($W2);
        goto vi;
        Hv:
        return $this->process_phone_number($bB);
        vi:
    }
    public function process_phone_number($od)
    {
        if (!(!SessionUtils::is_otp_initialized($this->form_session_var) || !MoPHPSessions::get_session_var("\151\x73\137\x6f\164\x70\x5f\166\x65\x72\x69\146\151\145\144\x5f\160\150\157\x6e\x65"))) {
            goto PK;
        }
        $DN = MoMessages::showMessage(MoMessages::ENTER_PHONE_VERIFY_CODE);
        return $DN;
        PK:
        if (SessionUtils::is_phone_verified_match($this->form_session_var, sanitize_text_field($od["\x70\x68\157\156\145"]))) {
            goto pb;
        }
        $DN = MoMessages::showMessage(MoMessages::PHONE_MISMATCH);
        return $DN;
        pb:
    }
    public function processEmail($od)
    {
        if (!(!SessionUtils::is_otp_initialized($this->form_session_var) || !MoPHPSessions::get_session_var("\x69\x73\x5f\x6f\x74\160\x5f\x76\x65\162\151\146\x69\x65\x64\x5f\x65\x6d\x61\x69\154"))) {
            goto Rd;
        }
        $DN = MoMessages::showMessage(MoMessages::ENTER_EMAIL_VERIFY_CODE);
        return $DN;
        Rd:
        if (SessionUtils::is_email_verified_match($this->form_session_var, sanitize_email($od["\145\155\141\151\x6c"]))) {
            goto N0;
        }
        $DN = MoMessages::showMessage(MoMessages::EMAIL_MISMATCH);
        return $DN;
        N0:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VERIFICATION_FAILED, $CY);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        SessionUtils::add_status($this->form_session_var, self::VALIDATED, $CY);
    }
    public function enqueue_script_on_page()
    {
        $e2 = MOV_URL . "\x69\x6e\143\x6c\x75\x64\x65\163\x2f\x6a\x73\57\x6d\157\167\143\x63\150\145\x63\153\x6f\165\x74\x6e\x65\x77\56\155\151\156\56\152\163\x3f\x76\x65\x72\163\x69\x6f\156\x3d" . MOV_VERSION;
        wp_register_script("\167\x63\x63\x68\x65\143\x6b\157\165\x74", $e2, array("\152\161\165\145\162\x79"), MOV_VERSION, true);
        wp_localize_script("\167\143\143\150\145\x63\153\157\x75\164", "\155\x6f\167\143\x6e\x65\167\143\150\x65\143\153\x6f\165\164", array("\x73\x69\164\145\125\x52\114" => wp_ajax_url(), "\x6f\x74\x70\124\x79\160\145" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\160\x68\157\x6e\x65" : "\145\x6d\x61\151\154", "\146\x69\x65\154\144" => strcasecmp($this->otp_type, $this->type_phone_tag) === 0 ? "\x73\150\x69\160\x70\151\x6e\147" === $this->enabled_address ? "\x73\150\x69\160\x70\x69\x6e\x67\55\160\x68\x6f\x6e\x65" : "\142\151\154\x6c\151\156\x67\x2d\160\x68\157\156\x65" : "\x65\x6d\x61\151\x6c", "\x67\x61\143\x74\x69\x6f\x6e" => $this->generate_otp_action, "\x76\x61\x63\x74\x69\157\x6e" => $this->validate_otp_action, "\157\x74\x70\137\154\145\x6e\147\x74\x68\137\x6d\x6f" => get_mo_option("\x6f\164\160\137\154\145\156\x67\164\150") ? get_mo_option("\157\x74\160\137\154\145\156\x67\x74\150") : 5, "\160\157\160\x75\x70\105\x6e\141\142\154\x65\144" => $this->popup_enabled, "\156\x6f\x6e\143\145" => wp_create_nonce($this->nonce), "\x6f\x74\160\137\x74\151\x6d\145\162\137\145\x6e\x61\142\x6c\145" => get_mo_option("\x6f\x74\160\137\164\x69\155\x65\162\137\145\156\141\142\154\145", "\x6d\x6f\x5f\x72\143\137\x73\x6d\x73\137"), "\157\164\160\137\x74\151\155\x65\162" => get_mo_option("\157\164\160\x5f\164\151\155\145\162", "\155\x6f\x5f\x72\x63\137\163\155\x73\137"), "\x70\x61\171\155\145\x6e\x74\x4d\145\164\x68\x6f\144\163" => $this->payment_methods, "\x73\x65\154\145\x63\164\x69\166\145\x50\141\171\155\x65\x6e\164\105\156\141\x62\x6c\145\144" => $this->selective_payment, "\142\165\x74\164\157\156\x54\145\170\x74" => $this->button_text));
        wp_enqueue_script("\167\143\x63\x68\145\143\x6b\157\x75\x74");
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
        MoPHPSessions::unset_session("\x69\163\x5f\157\x74\160\137\x76\x65\162\x69\x66\x69\x65\144\x5f\x70\150\x6f\x6e\x65");
        MoPHPSessions::unset_session("\x69\163\x5f\157\x74\x70\137\166\x65\x72\x69\x66\151\145\x64\x5f\x65\x6d\x61\151\154");
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto Fj;
        }
        array_push($hG, $this->phone_form_id);
        Fj:
        return $hG;
    }
    public function handle_form_options()
    {
        if (!(!MoUtility::are_form_options_being_saved($this->get_form_option()) || !current_user_can("\155\x61\156\x61\x67\x65\137\157\160\x74\x69\157\x6e\x73") || !check_admin_referer($this->admin_nonce))) {
            goto Jx;
        }
        return;
        Jx:
        if (!function_exists("\x69\163\x5f\x70\154\165\x67\x69\156\137\x61\143\x74\x69\x76\x65")) {
            include_once ABSPATH . "\x77\x70\55\141\144\x6d\151\x6e\57\151\156\143\154\165\144\x65\x73\57\x70\154\x75\147\151\x6e\56\160\150\x70";
        }
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!(isset($od["\x6d\157\x5f\143\165\x73\x74\x6f\155\145\x72\137\x76\x61\154\x69\144\x61\x74\x69\157\x6e\x5f\x77\143\137\x63\x68\x65\143\153\157\x75\x74\137\x65\x6e\141\142\x6c\145"]) && !is_plugin_active("\167\157\x6f\143\157\155\x6d\145\x72\x63\145\57\x77\x6f\x6f\x63\x6f\x6d\155\145\x72\x63\x65\x2e\x70\150\160"))) {
            goto AE;
        }
        $DN = MoMessages::showMessage(MoMessages::PLUGIN_INSTALL, array("\146\157\x72\x6d\156\141\155\x65" => $this->form_name));
        do_action("\x6d\x6f\x5f\x72\145\x67\151\x73\164\162\x61\164\x69\x6f\x6e\137\163\x68\157\167\x5f\155\x65\163\x73\x61\147\145", $DN, MoConstants::ERROR);
        return;
        AE:
        $Ux = array();
        if (!array_key_exists("\x77\143\137\x70\x61\171\x6d\x65\156\164", $od)) {
            goto Hm;
        }
        foreach ($od["\167\x63\x5f\x70\x61\x79\155\145\x6e\x74"] as $ei) {
            $Ux[$ei] = $ei;
            YC:
        }
        c6:
        Hm:
        $this->is_form_enabled = $this->sanitize_form_post("\167\x63\x5f\143\x68\x65\143\153\x6f\165\164\x5f\x65\156\x61\x62\154\145");
        $this->otp_type = $this->sanitize_form_post("\x77\x63\x5f\x63\150\145\143\x6b\157\x75\x74\137\x74\x79\160\145");
        $this->guest_check_out_only = $this->sanitize_form_post("\167\x63\137\143\150\x65\x63\x6b\x6f\165\x74\x5f\x67\x75\145\163\x74");
        $this->popup_enabled = $this->sanitize_form_post("\167\143\x5f\x63\x68\x65\x63\153\157\165\164\137\x70\x6f\160\165\160");
        $this->selective_payment = $this->sanitize_form_post("\167\x63\137\143\x68\x65\x63\153\157\x75\164\137\163\145\154\145\143\x74\151\x76\x65\137\x70\x61\x79\x6d\x65\156\x74");
        $this->button_text = $this->sanitize_form_post("\167\x63\137\x63\150\145\143\x6b\157\x75\164\137\142\165\164\164\157\x6e\x5f\154\x69\156\x6b\137\x74\x65\170\x74");
        $this->payment_methods = $Ux;
        $this->restrict_duplicates = $this->sanitize_form_post("\167\143\x5f\143\150\145\143\153\157\165\x74\x5f\x72\x65\x73\164\162\x69\x63\x74\137\144\165\x70\154\x69\143\141\x74\x65\x73");
        if (!$this->basic_validation_check(BaseMessages::WC_CHECKOUT_CHOOSE)) {
            goto Lt;
        }
        update_mo_option("\167\x63\137\143\150\145\x63\153\x6f\165\164\x5f\x72\145\x73\164\x72\x69\x63\x74\x5f\144\165\160\154\x69\x63\141\164\x65\x73", $this->restrict_duplicates);
        update_mo_option("\x77\x63\137\x63\x68\145\143\x6b\157\x75\x74\137\x65\x6e\141\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\167\143\x5f\143\150\145\143\153\157\x75\x74\137\164\x79\160\145", $this->otp_type);
        update_mo_option("\x77\x63\x5f\x63\150\x65\x63\153\157\x75\164\x5f\x67\165\x65\163\164", $this->guest_check_out_only);
        update_mo_option("\167\x63\137\x63\x68\145\143\x6b\157\x75\x74\x5f\160\x6f\160\x75\x70", $this->popup_enabled);
        update_mo_option("\x77\143\137\x63\x68\x65\143\x6b\157\165\164\137\163\x65\154\145\143\164\x69\x76\x65\137\x70\x61\x79\155\x65\156\x74", $this->selective_payment);
        update_mo_option("\x77\x63\137\143\150\145\143\x6b\157\x75\164\137\142\x75\164\164\157\x6e\137\154\x69\x6e\153\137\x74\x65\170\164", $this->button_text);
        update_mo_option("\x77\143\137\143\x68\145\143\153\157\165\x74\x5f\160\141\171\x6d\145\156\x74\x5f\x74\171\x70\x65", maybe_serialize($Ux));
        Lt:
    }
    public function isGuestCheckoutOnlyEnabled()
    {
        return $this->guest_check_out_only;
    }
    public function getPaymentMethods()
    {
        return $this->payment_methods;
    }
    public function isPopUpEnabled()
    {
        return $this->popup_enabled;
    }
    public function isSelectivePaymentEnabled()
    {
        return $this->selective_payment;
    }
}
o1:
