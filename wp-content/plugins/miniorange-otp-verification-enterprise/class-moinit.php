<?php


namespace OTP;

use OTP\Handler\EmailVerificationLogic;
use OTP\Handler\FormActionHandler;
use OTP\Handler\MoActionHandlerHandler;
use OTP\Handler\MoRegistrationHandler;
use OTP\Handler\PhoneVerificationLogic;
use OTP\Helper\CountryList;
use OTP\Helper\GatewayFunctions;
use OTP\Helper\MenuItems;
use OTP\Helper\MoConstants;
use OTP\Helper\MoDisplayMessages;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
use OTP\Helper\MOVisualTour;
use OTP\Helper\PolyLangStrings;
use OTP\Helper\Templates\DefaultPopup;
use OTP\Helper\Templates\ErrorPopup;
use OTP\Helper\Templates\ExternalPopup;
use OTP\Helper\Templates\UserChoicePopup;
use OTP\Objects\PluginPageDetails;
use OTP\Objects\TabDetails;
use OTP\Objects\Tabs;
use OTP\Traits\Instance;
use OTP\Helper\MoAddonListContent;
use OTP\Helper\MocURLCall;
use OTP\Objects\BaseMessages;
use OTP\Helper\MoVersionUpdate;
use OTP\Helper\MoAlphaNumeric;
use OTP\Helper\MoSMSBackupGateway;
use OTP\Helper\MoGloballyBannedPhone;
use OTP\Helper\MoWhatsApp;
use OTP\Helper\MoMasterCode;
use OTP\Helper\PopupTemplateChange;
use OTP\Helper\MoReporting;
use OTP\Helper\TransactionCost;
use OTP\Helper\MoAutofill;
if (defined("\101\102\123\x50\101\124\x48")) {
    goto UK;
}
exit;
UK:
if (class_exists("\115\x6f\111\156\151\164")) {
    goto Uh;
}
final class MoInit
{
    use Instance;
    private function __construct()
    {
        $this->initialize_hooks();
        $this->initialize_globals();
        $this->initialize_helpers();
        $this->initialize_handlers();
        $this->register_polylang_strings();
        $this->register_addons();
    }
    private function initialize_hooks()
    {
        add_action("\x70\154\x75\147\x69\x6e\x73\137\x6c\x6f\x61\x64\x65\x64", array($this, "\x6f\164\x70\137\154\x6f\141\144\137\164\x65\170\x74\x64\157\155\x61\x69\x6e"), 1);
        add_action("\x61\144\x6d\x69\156\137\155\x65\x6e\165", array($this, "\155\x69\156\x69\x6f\x72\x61\156\x67\x65\x5f\143\x75\x73\164\157\155\x65\x72\x5f\166\x61\154\151\x64\141\164\151\x6f\x6e\137\155\145\x6e\x75"));
        add_action("\141\x64\x6d\x69\x6e\x5f\145\x6e\161\165\145\165\145\137\x73\143\x72\x69\x70\164\163", array($this, "\155\x6f\x5f\x72\145\147\x69\163\164\162\141\164\151\157\x6e\x5f\160\154\x75\x67\151\x6e\137\x73\145\x74\x74\151\156\147\x73\x5f\x73\164\171\x6c\145"));
        add_action("\141\144\x6d\151\156\x5f\x65\x6e\161\x75\x65\x75\145\x5f\163\143\x72\x69\160\x74\163", array($this, "\x6d\157\137\x72\x65\147\151\163\x74\162\x61\164\151\157\156\137\x70\x6c\165\x67\151\156\137\163\x65\164\x74\x69\x6e\x67\x73\137\x73\x63\x72\x69\160\164"));
        add_action("\x77\x70\x5f\145\x6e\x71\x75\x65\x75\x65\137\x73\x63\162\x69\160\x74\x73", array($this, "\155\157\137\162\x65\x67\151\163\164\x72\141\164\151\157\156\x5f\160\x6c\165\147\x69\x6e\137\146\162\x6f\156\x74\x65\x6e\144\x5f\x73\143\162\151\160\x74\x73"), 99);
        add_action("\x6c\x6f\x67\151\156\137\x65\x6e\x71\x75\x65\x75\145\137\x73\x63\x72\151\160\x74\x73", array($this, "\155\157\137\x72\x65\147\151\x73\x74\162\x61\x74\x69\157\x6e\x5f\x70\x6c\x75\x67\x69\156\x5f\146\x72\157\x6e\x74\x65\156\x64\137\163\143\x72\151\160\x74\163"), 99);
        add_action("\155\157\137\162\145\x67\x69\163\164\162\x61\x74\x69\x6f\x6e\x5f\x73\x68\x6f\167\137\155\145\x73\163\141\147\x65", array($this, "\x6d\157\x5f\163\x68\x6f\167\x5f\157\x74\160\x5f\x6d\x65\x73\163\x61\x67\145"), 1, 2);
        add_action("\x68\x6f\165\162\x6c\171\x5f\163\x79\156\x63", array($this, "\x68\x6f\165\x72\154\x79\137\x73\x79\156\x63"));
        add_action("\141\144\155\x69\156\x5f\x66\x6f\x6f\164\x65\162", array($this, "\146\x65\x65\144\142\141\143\153\x5f\x72\x65\161\x75\x65\x73\164"));
        add_filter("\167\160\x5f\x6d\x61\x69\154\137\146\162\x6f\155\137\x6e\x61\x6d\145", array($this, "\143\165\163\x74\x6f\155\137\167\x70\x5f\155\141\151\154\137\146\162\x6f\155\137\x6e\x61\x6d\x65"));
        add_filter("\x70\154\165\147\151\x6e\x5f\162\x6f\x77\x5f\155\x65\164\x61", array($this, "\155\157\x5f\155\x65\x74\x61\137\154\151\x6e\x6b\x73"), 10, 2);
        add_action("\x77\160\137\x65\156\161\165\x65\x75\x65\137\163\x63\x72\x69\x70\164\x73", array($this, "\x6c\157\141\144\x5f\152\x71\165\145\x72\171\x5f\x6f\x6e\x5f\x66\x6f\x72\x6d\x73"));
        add_action("\160\154\165\147\x69\x6e\x5f\141\143\164\x69\157\x6e\x5f\154\151\x6e\153\x73\x5f" . MOV_PLUGIN_NAME, array($this, "\x70\154\x75\x67\151\156\137\x61\x63\164\151\x6f\156\x5f\x6c\x69\156\x6b\x73"), 10, 1);
    }
    public function load_jquery_on_forms()
    {
        if (wp_script_is("\x6a\x71\165\145\x72\171", "\x65\156\x71\165\x65\165\x65\x64")) {
            goto ZK;
        }
        wp_enqueue_script("\x6a\161\165\x65\x72\171");
        ZK:
    }
    private function initialize_helpers()
    {
        MoMessages::instance();
        MoAddonListContent::instance();
        PolyLangStrings::instance();
        MOVisualTour::instance();
        TransactionCost::instance();
        if (!file_exists(MOV_DIR . "\x68\x65\x6c\x70\x65\x72\x2f\x63\154\141\x73\x73\x2d\x6d\157\166\x65\162\163\x69\x6f\156\x75\x70\x64\x61\164\x65\56\160\150\160")) {
            goto td;
        }
        MoVersionUpdate::instance();
        td:
        if (!file_exists(MOV_DIR . "\x68\x65\x6c\160\145\162\57\x63\x6c\141\x73\163\55\155\157\x61\154\160\x68\141\156\x75\155\145\162\x69\143\56\160\150\x70")) {
            goto o3;
        }
        MoAlphaNumeric::instance();
        o3:
        if (!file_exists(MOV_DIR . "\x68\x65\x6c\x70\x65\x72\x2f\143\x6c\141\x73\x73\55\155\x6f\163\155\x73\x62\x61\143\153\165\160\x67\x61\x74\145\x77\x61\171\x2e\x70\x68\x70")) {
            goto jP;
        }
        MoSMSBackupGateway::instance();
        jP:
        if (!file_exists(MOV_DIR . "\150\x65\x6c\160\x65\x72\x2f\143\x6c\x61\x73\163\55\x6d\157\x67\154\157\x62\x61\154\x6c\171\142\141\x6e\156\145\144\160\x68\157\156\x65\56\x70\x68\160")) {
            goto Vt;
        }
        MoGloballyBannedPhone::instance();
        Vt:
        if (!file_exists(MOV_DIR . "\x68\145\x6c\x70\145\162\57\x63\154\141\163\x73\x2d\x6d\157\167\x68\141\164\163\141\x70\160\x2e\160\150\160")) {
            goto oh;
        }
        MoWhatsApp::instance();
        oh:
        if (!file_exists(MOV_DIR . "\150\145\x6c\160\x65\x72\57\x63\154\141\163\x73\x2d\155\157\155\x61\x73\x74\x65\x72\143\x6f\x64\145\x2e\x70\150\160")) {
            goto ni;
        }
        MoMasterCode::instance();
        ni:
        if (!file_exists(MOV_DIR . "\150\145\x6c\x70\145\x72\57\143\154\141\x73\163\x2d\x6d\157\162\x65\160\x6f\x72\x74\151\x6e\147\56\x70\x68\160")) {
            goto a5;
        }
        MoReporting::instance();
        a5:
        if (!file_exists(MOV_DIR . "\x68\145\x6c\160\145\162\57\143\154\141\x73\163\x2d\x70\157\x70\x75\160\x74\145\155\x70\154\x61\x74\x65\143\x68\x61\156\x67\x65\56\x70\x68\160")) {
            goto H7;
        }
        PopupTemplateChange::instance();
        H7:
        if (!file_exists(MOV_DIR . "\150\x65\154\x70\x65\162\57\x63\x6c\141\163\x73\55\155\157\x61\165\x74\x6f\x66\151\154\154\x2e\x70\x68\160")) {
            goto Gd;
        }
        MoAutofill::instance();
        Gd:
    }
    private function initialize_handlers()
    {
        FormActionHandler::instance();
        MoActionHandlerHandler::instance();
        DefaultPopup::instance();
        ErrorPopup::instance();
        ExternalPopup::instance();
        UserChoicePopup::instance();
        MoRegistrationHandler::instance();
    }
    private function initialize_globals()
    {
        global $Oi, $j8;
        $Oi = PhoneVerificationLogic::instance();
        $j8 = EmailVerificationLogic::instance();
    }
    public function miniorange_customer_validation_menu()
    {
        MenuItems::instance();
    }
    public function mo_customer_validation_options()
    {
        include MOV_DIR . "\x63\157\156\164\162\x6f\x6c\154\145\162\163\x2f\x6d\141\x69\x6e\55\143\x6f\x6e\x74\x72\157\x6c\154\145\x72\56\x70\150\160";
    }
    public function checkCurrentPage()
    {
        $dH = get_current_screen();
        if ($dH) {
            goto DN;
        }
        return false;
        DN:
        $XU = array("\164\x6f\x70\x6c\145\x76\x65\154\x5f\160\141\x67\x65\137\155\157\x73\x65\164\164\151\156\x67\163", "\157\x74\x70\55\166\145\x72\x69\146\x69\x63\141\x74\x69\157\x6e\x5f\x70\x61\x67\x65\137\x6d\157\x6e\157\x74\151\x66\151\143\141\x74\x69\157\x6e\163", "\x6f\164\160\x2d\166\x65\162\x69\x66\151\143\141\164\x69\157\156\x5f\x70\x61\x67\145\x5f\x6f\x74\160\x73\145\164\x74\x69\156\147\x73", "\x6f\x74\160\55\166\145\x72\151\x66\x69\143\141\x74\151\157\156\x5f\160\141\147\x65\x5f\155\157\x67\141\x74\145\x77\x61\x79", "\x6f\x74\160\x2d\166\x65\x72\x69\x66\x69\143\141\x74\x69\157\156\137\x70\141\x67\x65\137\x6d\x6f\162\145\160\157\x72\x74\x69\156\147", "\157\164\x70\55\x76\145\x72\x69\x66\x69\x63\x61\164\x69\157\156\137\160\141\147\x65\x5f\x6d\157\x77\150\141\x74\x73\x61\160\x70", "\x6f\x74\x70\x2d\x76\x65\x72\x69\x66\x69\x63\x61\164\x69\x6f\156\137\160\x61\147\x65\137\141\144\144\x6f\156", "\157\x74\x70\x2d\x76\145\162\x69\x66\151\143\x61\x74\x69\x6f\156\137\160\x61\147\145\137\x6f\164\160\141\143\x63\157\165\x6e\x74", "\x6f\164\160\55\166\x65\x72\x69\146\x69\143\141\x74\x69\157\156\137\160\x61\147\145\137\x6d\157\x6f\164\x70\160\162\151\x63\x69\156\x67");
        $l3 = isset($_GET["\160\x61\147\x65"]) ? sanitize_text_field(wp_unslash($_GET["\160\141\147\x65"])) : '';
        $m4 = array("\155\157\163\145\x74\x74\x69\156\x67\x73", "\155\x6f\156\x6f\164\151\146\151\x63\x61\x74\151\x6f\x6e\163", "\157\164\x70\163\x65\164\x74\151\156\x67\x73", "\155\157\147\141\x74\145\167\x61\x79", "\155\x6f\162\145\x70\157\x72\x74\151\156\x67", "\x6d\x6f\x77\150\141\x74\163\x61\160\160", "\141\144\144\157\156", "\x6f\164\x70\141\x63\x63\x6f\x75\x6e\164", "\x6d\x6f\x6f\x74\160\160\162\151\x63\x69\156\147");
        if (!(!in_array($dH->id, $XU, true) && !in_array($l3, $m4, true))) {
            goto xd;
        }
        return true;
        xd:
    }
    public function mo_registration_plugin_settings_style()
    {
        wp_enqueue_style("\155\x6f\137\x63\x75\x73\x74\157\x6d\145\162\x5f\166\141\154\151\144\141\164\x69\x6f\156\x5f\x66\145\145\144\x62\x61\143\x6b\137\163\x74\x79\x6c\145", MOV_CSS, array(), MOV_VERSION);
        if (!$this->checkCurrentPage()) {
            goto RB;
        }
        return;
        RB:
        wp_enqueue_style("\x6d\157\x5f\x63\x75\163\164\x6f\155\x65\162\137\x76\x61\x6c\151\144\x61\164\x69\157\x6e\137\x61\144\155\151\156\x5f\x73\145\164\x74\151\156\147\163\137\x73\x74\171\154\x65", MOV_CSS_URL, array(), MOV_VERSION);
        wp_enqueue_style("\x6d\x6f\x5f\x63\x75\163\164\157\155\145\x72\137\x76\x61\x6c\151\x64\x61\164\151\157\x6e\x5f\x66\x6f\x72\155\x5f\155\x61\151\x6e\137\143\163\x73", MOV_FORM_CSS, array(), MOV_VERSION);
        wp_enqueue_style("\155\x6f\137\143\x75\x73\164\157\x6d\145\162\x5f\x76\x61\154\151\144\x61\x74\x69\157\x6e\x5f\x69\x6e\164\x74\145\x6c\x69\x6e\160\165\164\137\x73\164\171\154\145", MO_INTTELINPUT_CSS, array(), MOV_VERSION);
        wp_enqueue_style("\x6d\157\137\155\x61\x69\x6e\137\x73\x74\171\154\x65", MOV_MAIN_CSS, array(), MOV_VERSION);
    }
    public function mo_registration_plugin_settings_script()
    {
        wp_enqueue_script("\x6d\157\137\143\x75\x73\164\157\x6d\x65\162\137\x76\141\x6c\151\x64\x61\164\x69\157\156\137\x66\145\145\x64\142\x61\143\153\x5f\x73\143\x72\x69\x70\x74", MOV_FEEDBACK_JS, array("\152\161\165\x65\162\x79"), MOV_VERSION, false);
        if (!$this->checkCurrentPage()) {
            goto QR;
        }
        return;
        QR:
        $zD = array();
        $QL = get_mo_option("\x6d\x6f\137\x77\x68\x61\164\x73\141\160\160\137\x65\x6e\x61\x62\154\x65");
        $Bx = remove_query_arg(array("\x6d\x6f\x73\x65\164\x74\151\x6e\x67\163", "\146\157\x72\155", "\163\165\142\160\x61\x67\145"), isset($_SERVER["\122\x45\121\x55\x45\123\124\137\x55\x52\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\x51\125\105\x53\124\x5f\125\x52\x49"])) : '');
        $BK = add_query_arg(array("\x70\x61\x67\x65" => "\x6d\x6f\167\150\141\164\x73\141\x70\160"), $Bx);
        $tR = file_exists(MOV_DIR . "\x68\145\x6c\x70\x65\x72" . DIRECTORY_SEPARATOR . "\x63\x6c\141\163\x73\55\155\x6f\x77\150\x61\x74\163\141\160\160\x2e\x70\x68\160");
        wp_enqueue_script("\x6d\157\137\143\x75\x73\x74\x6f\155\x65\162\x5f\166\141\x6c\x69\144\141\x74\151\x6f\x6e\137\x61\x64\155\151\x6e\x5f\x73\145\x74\x74\x69\156\147\163\137\x73\x63\162\151\160\164", MOV_JS_URL, array("\152\x71\165\145\162\171"), MOV_VERSION, false);
        wp_localize_script("\155\157\x5f\x63\x75\163\x74\157\x6d\145\x72\x5f\166\x61\x6c\151\x64\141\x74\151\157\x6e\137\141\x64\155\151\156\x5f\163\x65\164\x74\x69\156\147\163\x5f\163\143\x72\x69\160\x74", "\x6d\x6f\x61\x64\155\x69\156\x73\x65\x74\x74\151\x6e\147\x73", array("\x69\163\167\x68\x61\164\x73\x61\x70\x70\x65\156\x61\x62\x6c\x65" => $QL, "\167\x68\141\164\163\x61\x70\x70\137\x74\x61\x62" => $BK, "\x77\x68\x61\x74\x73\x61\x70\160\137\x66\x69\154\145" => $tR, "\167\150\141\x74\x73\141\x70\x70\137\145\156\141\142\154\x65\144\x5f\x74\x65\x78\x74" => mo_("\117\124\x50\40\117\x76\x65\x72\40\x57\x68\x61\164\x73\101\160\160\x20\105\156\141\142\154\145\x64"), "\x77\x68\x61\164\x73\x61\x70\160\x5f\x64\151\163\x61\142\x6c\145\x64\137\164\145\x78\164" => mo_("\105\x6e\141\x62\154\x65\x20\117\124\120\x20\117\x76\x65\162\40\x57\150\x61\164\163\101\160\160\x3f"), "\x66\x6f\x72\155\x5f\151\x73\137\x6e\x6f\x74\x5f\146\x6f\x75\156\144" => MoMessages::showMessage(MoMessages::FORM_IS_NOT_FOUND), "\x61\x6a\x61\170\x55\162\154" => admin_url("\x61\x64\x6d\x69\156\x2d\141\x6a\x61\170\x2e\160\x68\160"), "\x73\145\x63\x75\162\151\x74\171" => wp_create_nonce("\x6d\157\x5f\x61\x64\x6d\151\x6e\137\141\143\164\151\157\x6e\x73"), "\146\x6f\162\155\x5f\151\x73\x5f\x6e\157\x74\137\x66\157\165\156\x64" => MoMessages::showMessage(MoMessages::FORM_IS_NOT_FOUND), "\155\157\x5f\164\167\x69\x6c\151\157\x5f\163\145\164\165\160\147\x75\151\x64\145" => MoConstants::MO_TWILIO_SETUP_GUIDE, "\155\x6f\x5f\147\x61\164\145\x77\x61\171\137\163\145\x74\x75\x70\147\x75\151\144\145" => MoConstants::MO_GATEWAY_SETUP_GUIDE));
        wp_enqueue_script("\x6d\x6f\137\x63\165\163\x74\x6f\155\145\162\137\x76\141\x6c\x69\144\141\164\x69\157\156\137\x66\157\162\155\137\166\141\154\x69\144\x61\x74\151\157\156\x5f\x73\143\162\151\160\164", VALIDATION_JS_URL, array("\x6a\161\x75\x65\162\171"), MOV_VERSION, false);
        wp_register_script("\155\x6f\x5f\x63\165\x73\x74\157\x6d\145\162\137\x76\x61\154\151\144\x61\x74\x69\157\x6e\137\x69\x6e\x74\164\145\x6c\x69\x6e\160\x75\x74\x5f\x73\143\162\151\x70\164", MO_INTTELINPUT_JS, array("\x6a\x71\165\145\x72\171"), MOV_VERSION, false);
        $Ik = CountryList::get_countrycode_list();
        $Ik = apply_filters("\x73\145\x6c\x65\143\164\x65\x64\137\x63\x6f\165\x6e\x74\162\151\145\x73", $Ik);
        foreach ($Ik as $j1 => $no) {
            array_push($zD, $no);
            Fy:
        }
        F0:
        wp_localize_script("\155\x6f\x5f\143\165\163\x74\x6f\x6d\145\162\x5f\166\141\154\151\x64\x61\x74\151\157\x6e\x5f\151\156\x74\164\145\154\x69\x6e\160\x75\x74\137\163\143\x72\x69\x70\x74", "\x6d\x6f\163\x65\x6c\145\143\164\145\x64\144\x72\157\x70\144\157\167\156", array("\x73\145\154\145\x63\x74\x65\x64\144\162\157\160\x64\157\x77\156" => $zD));
        wp_enqueue_script("\155\157\137\143\165\163\164\157\155\145\x72\137\x76\x61\154\151\144\141\x74\x69\157\156\x5f\151\156\x74\x74\145\154\151\156\x70\x75\164\137\163\x63\162\151\160\164");
    }
    public function mo_registration_plugin_frontend_scripts()
    {
        wp_enqueue_style("\155\157\x5f\143\x75\163\x74\x6f\155\145\162\137\166\141\x6c\x69\x64\x61\x74\x69\x6f\x6e\x5f\146\157\162\x6d\137\155\141\151\156\137\143\x73\x73", MOV_FORM_CSS, array(), MOV_VERSION);
        $zD = array();
        if (get_mo_option("\163\x68\157\167\x5f\x64\x72\x6f\160\144\x6f\167\156\x5f\x6f\x6e\x5f\146\157\x72\155")) {
            goto Ry;
        }
        return;
        Ry:
        $hG = apply_filters("\155\157\x5f\160\x68\x6f\x6e\145\x5f\x64\162\157\160\x64\157\x77\156\x5f\163\145\154\145\143\x74\157\x72", array());
        if (!MoUtility::is_blank($hG)) {
            goto yN;
        }
        return;
        yN:
        $hG = array_unique($hG);
        $Ik = CountryList::get_countrycode_list();
        $Ik = apply_filters("\163\x65\154\145\x63\x74\145\x64\x5f\x63\x6f\x75\x6e\164\162\x69\145\163", $Ik);
        foreach ($Ik as $j1 => $no) {
            array_push($zD, $no);
            UQ:
        }
        vs:
        $sr = CountryList::get_default_country_iso_code();
        $wU = apply_filters("\155\157\x5f\147\x65\164\137\144\x65\146\141\x75\x6c\164\137\143\x6f\x75\x6e\164\x72\171", $sr);
        wp_register_script("\155\x6f\137\143\165\x73\x74\x6f\x6d\x65\x72\x5f\166\x61\x6c\x69\x64\141\164\151\157\156\137\x69\x6e\164\x74\x65\x6c\151\156\160\165\164\x5f\x73\143\162\x69\x70\164", MO_INTTELINPUT_JS, array("\x6a\161\165\x65\162\x79"), MOV_VERSION, false);
        wp_localize_script("\x6d\x6f\137\x63\x75\x73\x74\x6f\x6d\x65\x72\x5f\166\141\x6c\151\x64\141\x74\x69\x6f\x6e\137\151\x6e\x74\164\x65\x6c\151\x6e\160\x75\x74\x5f\163\x63\162\x69\160\x74", "\155\157\163\x65\154\145\x63\164\145\144\x64\162\x6f\x70\144\x6f\167\x6e", array("\x73\x65\x6c\145\143\x74\145\144\144\x72\x6f\x70\144\157\167\x6e" => $zD));
        wp_enqueue_script("\155\x6f\137\x63\x75\163\x74\157\155\x65\x72\137\166\x61\154\x69\144\141\164\151\157\x6e\x5f\151\156\x74\x74\145\154\x69\x6e\160\165\x74\137\163\x63\162\x69\160\x74");
        wp_enqueue_style("\x6d\x6f\137\x63\x75\x73\x74\157\x6d\x65\162\137\x76\141\154\151\x64\x61\164\x69\x6f\156\137\x69\156\164\x74\145\154\151\x6e\160\165\x74\137\x73\164\x79\x6c\145", MO_INTTELINPUT_CSS, array(), MOV_VERSION);
        wp_register_script("\x6d\157\137\143\165\x73\164\157\x6d\x65\162\137\x76\141\x6c\x69\x64\141\x74\151\157\156\137\144\162\x6f\x70\x64\157\167\156\137\163\143\162\x69\x70\x74", MO_DROPDOWN_JS, array("\152\x71\165\x65\162\171"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\137\143\165\163\164\x6f\155\145\162\137\166\x61\154\x69\x64\x61\164\x69\157\156\x5f\x64\162\x6f\160\x64\157\x77\x6e\137\x73\x63\162\x69\x70\164", "\155\157\x64\x72\157\160\x64\x6f\x77\x6e\166\141\162\163", array("\163\145\154\x65\143\164\x6f\162" => wp_json_encode($hG), "\144\x65\146\x61\x75\x6c\x74\103\x6f\x75\156\x74\x72\171" => $wU, "\x6f\x6e\x6c\171\103\157\165\x6e\164\x72\x69\x65\x73" => CountryList::get_only_country_list()));
        wp_enqueue_script("\x6d\x6f\x5f\143\165\163\x74\157\x6d\145\162\137\166\x61\154\x69\x64\x61\x74\x69\157\x6e\137\x64\x72\157\x70\x64\157\167\x6e\x5f\163\143\x72\x69\x70\164");
    }
    public function mo_show_otp_message($in, $Tm)
    {
        new MoDisplayMessages($in, $Tm);
    }
    public function otp_load_textdomain()
    {
        initialize_forms();
        load_plugin_textdomain("\x6d\x69\156\x69\157\x72\x61\156\x67\x65\55\157\164\x70\55\166\x65\x72\x69\x66\x69\143\x61\x74\151\157\x6e", false, dirname(plugin_basename(__FILE__)) . "\57\x6c\x61\x6e\147\57");
        do_action("\x6d\x6f\137\x6f\164\x70\137\x76\x65\162\151\x66\151\x63\141\164\151\x6f\156\137\x61\x64\x64\137\157\x6e\137\154\141\156\147\137\146\x69\154\145\163");
    }
    private function register_polylang_strings()
    {
        if (MoUtility::is_polylang_installed()) {
            goto C0;
        }
        return;
        C0:
        foreach (maybe_unserialize(MO_POLY_STRINGS) as $j1 => $no) {
            pll_register_string($j1, $no, "\x6d\x69\x6e\151\157\x72\141\156\147\x65\x2d\x6f\x74\160\x2d\166\145\x72\x69\146\151\143\141\164\151\x6f\x6e");
            J1:
        }
        T8:
    }
    private function register_addons()
    {
        $p2 = GatewayFunctions::instance();
        $p2->register_addons();
    }
    public function feedback_request()
    {
        include MOV_DIR . "\x63\x6f\x6e\x74\162\157\154\x6c\x65\162\x73\x2f\146\145\x65\144\142\x61\143\x6b\x2e\160\150\160";
    }
    public function mo_meta_links($RH, $mA)
    {
        if (!(MOV_PLUGIN_NAME === $mA)) {
            goto Me;
        }
        $RH[] = "\x3c\x73\160\141\156\x20\x63\x6c\x61\x73\x73\x3d\47\x64\x61\x73\x68\x69\x63\x6f\156\x73\x20\x64\x61\163\x68\151\x63\x6f\x6e\163\55\x73\164\x69\143\x6b\x79\47\x3e\x3c\57\163\x70\x61\156\76\xd\xa\40\x20\x20\x20\40\x20\x20\40\40\x20\x20\x20\74\141\x20\x68\x72\145\x66\x3d\x27" . MoConstants::FAQ_URL . "\x27\40\x74\x61\x72\x67\x65\164\75\47\x5f\142\154\x61\156\x6b\47\76" . mo_("\106\x41\x51\x73") . "\x3c\x2f\141\76";
        Me:
        return $RH;
    }
    public function plugin_action_links($AX)
    {
        $jC = TabDetails::instance();
        $wH = $jC->tab_details[Tabs::FORMS];
        if (!function_exists("\x69\163\x5f\x70\154\165\147\151\156\x5f\141\143\x74\x69\166\x65")) {
            include_once ABSPATH . "\167\160\x2d\x61\144\155\151\156\57\x69\156\x63\x6c\x75\x64\145\163\57\x70\154\165\x67\x69\x6e\x2e\x70\x68\160";
        }
        if (!is_plugin_active(MOV_PLUGIN_NAME)) {
            goto UU;
        }
        $AX = array_merge(array("\x3c\x61\x20\150\162\x65\x66\75\x22" . esc_url(admin_url("\x61\x64\155\151\x6e\56\160\150\160\77\x70\141\x67\x65\75" . $wH->menu_slug)) . "\42\76" . mo_("\x53\145\x74\x74\x69\x6e\147\163") . "\74\57\141\x3e"), $AX);
        UU:
        return $AX;
    }
    public function hourly_sync()
    {
        $p2 = GatewayFunctions::instance();
        $p2->hourly_sync();
    }
    public function custom_wp_mail_from_name($Hy)
    {
        $p2 = GatewayFunctions::instance();
        return $p2->custom_wp_mail_from_name($Hy);
    }
}
Uh:
