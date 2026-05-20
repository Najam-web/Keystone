<?php


namespace OTP\Helper;

if (defined("\x41\102\x53\120\x41\x54\x48")) {
    goto OK0;
}
exit;
OK0:
use OTP\Addons\PasswordResetwc\WooCommercePasswordReset;
use OTP\Addons\WpSMSNotification\WordPressSmsNotification;
use OTP\Addons\regwithphone\RegisterWithPhoneOnly;
use OTP\Notifications\UmSMSNotification\UltimateMemberSmsNotification;
use OTP\Notifications\WcSMSNotification\WooCommerceSmsNotification;
use OTP\Notifications\DokanNotif;
use OTP\Notifications\WcfmSmsNotification\WCFMSmsNotification;
use OTP\Addons\ipbasedropdown\EnableIpBaseCountryCode;
use OTP\Addons\passwordresetwp\WordPressPasswordReset;
use OTP\Addons\CountryCode\SelectedCountryCode;
use OTP\Addons\APIVerification\APIAddon;
use OTP\Addons\ResendControl\MiniOrangeResendControl;
use OTP\Addons\PasscodeOverCalltwilio\VerifyOverCallAddon;
use OTP\Addons\MoBulkSMS\MoBulkSMSInit;
use OTP\Addons\bothemailandphone\EmailAndPhone;
use OTP\Addons\CountryCodeDropdown\CountryCodeDropdownInit;
use OTP\Objects\BaseAddOnHandler;
use OTP\Objects\IGatewayFunctions;
use OTP\Traits\Instance;
if (class_exists("\105\x6e\x74\145\162\x70\162\151\x73\145\107\141\x74\145\167\141\x79\x57\151\164\x68\101\144\x64\x6f\156\x73")) {
    goto Tq4;
}
class EnterpriseGatewayWithAddons extends CustomGateway implements IGatewayFunctions
{
    use Instance;
    protected $application_name = "\167\x70\137\x65\x6d\141\x69\x6c\x5f\x76\x65\x72\151\x66\x69\x63\141\164\x69\x6f\156\x5f\151\x6e\164\162\141\156\x65\164\137\145\x6e\x74\x65\162\x70\162\151\163\x65";
    public function register_addons()
    {
        if (!file_exists(MOV_DIR . "\x61\144\x64\x6f\x6e\x73\57\162\145\163\145\x6e\x64\x63\x6f\156\x74\x72\x6f\154")) {
            goto lnX;
        }
        require MOV_DIR . "\141\144\x64\157\156\163\57\x72\145\163\x65\x6e\144\x63\157\156\x74\x72\x6f\154\x2f\x6d\151\156\151\157\162\x61\156\147\x65\55\162\143\55\166\141\154\151\144\x61\x74\151\x6f\156\x2e\x70\150\160";
        lnX:
        $lm = MOV_DIR . "\x6e\x6f\164\151\146\151\143\x61\x74\151\x6f\156\x73\57\x77\x63\163\155\x73\156\x6f\164\151\146\x69\143\141\164\x69\157\x6e";
        if (!file_exists($lm)) {
            goto dms;
        }
        WooCommerceSmsNotification::instance();
        dms:
        $pM = MOV_DIR . "\156\x6f\164\151\146\x69\143\141\x74\151\157\156\x73\x2f\x75\x6d\x73\155\x73\x6e\x6f\164\151\x66\x69\x63\141\164\151\157\x6e";
        if (!file_exists($pM)) {
            goto P83;
        }
        UltimateMemberSmsNotification::instance();
        P83:
        $dN = MOV_DIR . "\141\x64\144\x6f\156\163\57\160\x61\163\x73\x77\x6f\162\144\162\145\x73\x65\164\167\x63";
        if (!file_exists($dN)) {
            goto KEU;
        }
        WooCommercePasswordReset::instance();
        KEU:
        $NH = MOV_DIR . "\x61\x64\x64\157\156\x73\x2f\x70\141\x73\163\x77\x6f\x72\x64\x72\145\x73\x65\164\167\160";
        if (!file_exists($NH)) {
            goto u2c;
        }
        WordPressPasswordReset::instance();
        u2c:
        $mC = MOV_DIR . "\141\x64\144\157\x6e\x73\x2f\x72\x65\x67\167\151\164\150\160\x68\157\156\x65";
        if (!file_exists($mC)) {
            goto COL;
        }
        require MOV_DIR . "\x61\144\x64\157\x6e\163\x2f\x72\x65\147\x77\x69\164\x68\x70\x68\x6f\x6e\x65\57\x6d\x69\x6e\151\157\162\x61\x6e\x67\145\55\162\x77\x70\55\166\x61\154\x69\144\141\164\x69\x6f\156\56\x70\x68\160";
        COL:
        $Lx = MOV_DIR . "\141\144\x64\157\x6e\x73\57\167\160\163\155\163\x6e\157\x74\x69\146\x69\143\x61\x74\x69\157\x6e";
        if (!file_exists($Lx)) {
            goto Jh5;
        }
        WordPressSmsNotification::instance();
        Jh5:
        $PW = MOV_DIR . "\156\157\164\151\x66\151\x63\x61\x74\x69\x6f\x6e\x73\x2f\144\x6f\153\x61\156\x6e\x6f\x74\151\x66";
        if (!file_exists($PW)) {
            goto ebK;
        }
        require MOV_DIR . "\156\157\x74\151\x66\x69\x63\x61\x74\151\157\x6e\x73\57\x64\x6f\x6b\x61\156\x6e\x6f\164\x69\146\57\155\151\x6e\x69\157\x72\141\x6e\147\x65\x2d\x63\x75\163\164\x6f\155\55\166\141\x6c\151\144\141\164\151\x6f\156\56\x70\x68\x70";
        ebK:
        if (!file_exists(MOV_DIR . "\x61\144\144\x6f\x6e\163\x2f\141\x70\151\x76\x65\x72\151\x66\x69\143\141\164\x69\x6f\x6e")) {
            goto F5D;
        }
        APIAddon::instance();
        F5D:
        if (!file_exists(MOV_DIR . "\141\144\x64\157\156\x73\x2f\x62\157\164\x68\x65\155\x61\151\x6c\x61\x6e\x64\x70\150\x6f\156\145")) {
            goto MZT;
        }
        EmailAndPhone::instance();
        MZT:
        if (!file_exists(MOV_DIR . "\x61\144\144\x6f\156\x73\x2f\143\157\x75\156\x74\x72\171\143\157\x64\145")) {
            goto vOE;
        }
        SelectedCountryCode::instance();
        vOE:
        if (!file_exists(MOV_DIR . "\141\144\x64\157\x6e\x73\x2f\x70\141\163\163\143\157\144\x65\157\x76\145\162\x63\141\x6c\154\164\x77\x69\154\151\157")) {
            goto DrJ;
        }
        VerifyOverCallAddon::instance();
        DrJ:
        if (!file_exists(MOV_DIR . "\x61\x64\x64\157\156\163\57\155\157\142\165\x6c\153\163\155\163")) {
            goto o4X;
        }
        MoBulkSMSInit::instance();
        o4X:
        if (!file_exists(MOV_DIR . "\141\144\144\157\156\163\x2f\143\157\165\x6e\164\x72\x79\143\x6f\144\x65\144\x72\157\x70\144\x6f\x77\156")) {
            goto jKz;
        }
        CountryCodeDropdownInit::instance();
        jKz:
        if (!file_exists(MOV_DIR . "\x61\144\x64\x6f\156\163\x2f\151\160\x62\x61\x73\x65\144\x72\157\160\144\x6f\x77\156")) {
            goto Wm9;
        }
        EnableIpBaseCountryCode::instance();
        Wm9:
        $PD = MOV_DIR . "\x6e\x6f\164\151\x66\151\x63\x61\x74\151\157\x6e\163\x2f\x77\x63\146\x6d\163\155\163\x6e\157\164\x69\x66\151\x63\141\x74\151\x6f\156";
        if (!file_exists($PD)) {
            goto NB6;
        }
        WCFMSmsNotification::instance();
        NB6:
    }
    public function show_addon_list()
    {
        $Iy = AddOnList::instance();
        $Iy = $Iy->get_list();
        $G8 = "\15\xa\11\11\11\11\x9\x9\11\74\x73\x76\x67\x20\x63\154\141\163\163\75\x22\155\151\156\x2d\x77\x2d\x5b\70\x70\170\135\x20\155\151\156\55\150\x2d\133\70\160\x78\135\42\40\167\x69\144\x74\x68\x3d\x22\70\42\x20\150\x65\151\x67\150\x74\x3d\42\70\42\x20\166\151\x65\167\102\157\170\75\x22\60\40\60\40\x31\70\40\x31\x38\x22\40\146\x69\x6c\x6c\75\x22\156\157\156\145\x22\x3e\15\xa\11\11\x9\11\11\x9\11\11\x3c\143\151\162\x63\x6c\x65\40\151\144\75\x22\x61\70\71\x66\x63\71\71\143\x36\x63\145\x36\65\71\x66\60\66\x39\70\x33\x65\x32\x32\x38\x33\x63\x31\70\66\65\x66\61\x22\40\x63\x78\x3d\x22\71\x22\x20\x63\x79\75\x22\x39\x22\40\x72\x3d\x22\67\x22\x20\x73\x74\162\x6f\x6b\x65\75\x22\162\x67\x62\x28\x39\71\40\x31\60\62\40\62\64\61\51\x22\40\x73\x74\x72\x6f\153\x65\55\167\151\144\164\x68\x3d\42\64\42\76\74\x2f\143\151\x72\x63\x6c\x65\76\15\xa\x9\11\x9\x9\11\x9\11\x3c\x2f\163\166\x67\76\15\12\11\x9\x9\x9\11\x9";
        $Bz = PremiumFeatureList::instance();
        $NQ = $Bz->get_premium_add_on_list();
        $Bx = remove_query_arg(array("\x61\144\144\x6f\x6e", "\146\x6f\162\x6d", "\x73\x75\142\x70\141\147\145"), isset($_SERVER["\122\x45\x51\125\105\123\x54\137\125\122\x49"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\121\x55\105\123\124\x5f\125\122\111"])) : '');
        $Pw = add_query_arg(array("\160\141\147\145" => "\x6d\x6f\157\164\160\x70\162\x69\x63\x69\156\147"), $Bx);
        foreach ($Iy as $ZL) {
            $nI = $NQ[$ZL->getAddOnKey()];
            echo "\x9\x9\x9\74\144\151\x76\40\143\x6c\x61\x73\163\75\x22\x6d\x6f\55\141\144\x64\x6f\156\55\x63\x61\x72\144\42\x3e\15\xa\x9\x9\x9\11\x9\x9\11\x9\x9\74\x64\151\166\x20\143\154\x61\163\163\75\x22\x67\162\x6f\167\42\x3e" . wp_kses($nI["\163\166\147"], MoUtility::mo_allow_svg_array()) . "\xd\xa\x9\x9\11\11\x9\x9\11\40\40\x20\x20\x20\40\x20\x20\x20\x20\40\x20\74\163\x70\x61\156\40\x63\x6c\x61\x73\x73\75\42\x67\x72\x6f\x77\42\76\x3c\57\x73\160\x61\x6e\76\40\x20\15\xa\x9\x9\x9\11\x9\x9\11\x9\11\11\74\x70\x20\143\x6c\x61\x73\x73\75\x22\155\x79\55\x6d\157\55\x36\40\146\157\x6e\164\x2d\x73\x65\x6d\151\142\157\x6c\x64\x20\x74\x65\x78\x74\55\155\144\42\x3e" . esc_html($nI["\156\x61\x6d\x65"]) . "\74\57\x70\76\xd\12\x9\x9\11\x9\11";
            foreach ($nI["\x64\145\x73\143\x72\x69\x70\164\x69\x6f\156"] as $j1) {
                echo "\x9\x9\x9\11\74\154\151\40\143\154\141\163\163\75\42\146\x65\x61\x74\x75\162\145\55\x73\x6e\151\160\160\x65\x74\42\76\xd\12\x9\x9\11\x9\x9\11\x9\x9\11\x9\11\x3c\163\160\141\156\x20\143\x6c\x61\x73\163\75\42\155\x74\x2d\x6d\157\55\61\42\76" . wp_kses($G8, MoUtility::mo_allow_svg_array()) . "\74\57\x73\160\141\156\x3e\15\xa\x9\11\x9\x9\11\11\11\x9\x9\x9\11\x3c\x70\x20\143\x6c\x61\163\x73\75\x22\155\x2d\x6d\157\x2d\60\x22\x3e" . esc_html($j1) . "\74\x2f\x70\76\xd\12\11\x9\11\11\x9\11\11\x9\11\x9\x3c\57\x6c\x69\x3e";
                Hk4:
            }
            FGa:
            echo "\11\11\x9\11\x3c\57\x64\x69\166\76\15\xa\x9\x9\11\11\x9\x9\x9\x9\x9\x3c\x64\151\166\40\143\154\x61\x73\163\75\x22\x66\x6c\x65\170\40\167\x2d\146\x75\x6c\154\40\155\164\x2d\x6d\157\55\x34\40\x6a\165\x73\164\151\x66\171\55\x63\145\x6e\x74\145\x72\x20\x69\x74\145\x6d\55\x63\145\x6e\x74\x65\162\42\x3e";
            if (empty($nI["\x67\165\151\144\145\x5f\154\x69\x6e\153"])) {
                goto Vtt;
            }
            echo "\x20\x20\x9\11\11\x3c\141\40\x68\x72\145\146\x3d\x22" . esc_url($nI["\147\165\151\144\145\137\x6c\x69\156\153"]) . "\x22\x20\164\141\x72\147\x65\x74\75\42\137\x62\x6c\x61\156\x6b\x22\x20\x63\154\x61\163\163\x3d\x22\x66\x6c\x65\x78\x2d\x31\x20\x6d\162\x2d\155\x6f\55\x31\x20\40\x6d\157\x2d\x62\165\x74\164\157\x6e\x20\x73\145\x63\x6f\156\144\x61\x72\171\x20\x22\x20\x20\x3e\40\123\x65\164\x75\x70\x20\107\x75\151\x64\145\40\74\x2f\141\x3e";
            Vtt:
            echo "\11\11\x9\11\x9\74\141\40\x68\162\x65\146\x3d\x22" . esc_url($ZL->getSettingsUrl()) . "\42\x20\143\x6c\x61\163\x73\x3d\42\x66\x6c\x65\170\x2d\x31\40\x6d\162\x2d\155\x6f\x2d\x31\x20\x20\x6d\157\55\x62\165\164\164\157\x6e\40\x69\x6e\166\145\162\164\145\x64\x20\x22\x20\x20\76\x20\x20\x53\x65\164\x74\151\x6e\147\163\x20\74\x2f\x61\x3e\xd\12\11\11\11\x9\11\11\x9\x9\x9\x3c\x2f\x64\x69\x76\76\15\12\11\11\x9\x9\x9\x9\x9\x9\74\x2f\144\x69\x76\x3e";
            Dkv:
        }
        km6:
        foreach ($NQ as $j1 => $no) {
            if (array_key_exists($j1, $Iy)) {
                goto qBb;
            }
            echo "\x9\11\11\x3c\x64\x69\166\x20\143\154\x61\163\x73\75\42\x6d\157\55\141\x64\x64\157\x6e\x2d\x63\141\162\x64\42\76\xd\xa\x9\11\11\11\11\x9\x9\x9\x9\11\74\x64\x69\166\x20\x63\154\x61\x73\163\x3d\x22\147\x72\x6f\x77\42\76\xd\12\x9\11\x9\11\11\11\x9\11\x9\x9\11\74\144\151\x76\x20\143\154\x61\x73\163\x3d\42\x66\154\145\170\x22\x3e";
            echo "\40\x20\40\40\x20\x20\40\x20\x20\x20\x20\x20\40\x20\40\40\40\x9" . wp_kses($no["\163\166\147"], MoUtility::mo_allow_svg_array()) . "\xd\xa\x9\x9\x9\11\11\x9\x9\x9\11\x9\x9\11\74\x64\151\x76\x20\x63\154\141\163\163\75\42\x66\x6c\x65\170\x2d\x31\42\76\74\x73\160\141\156\x20\x73\164\x79\154\145\x3d\42\146\154\x6f\141\164\72\162\x69\x67\150\x74\73\155\x61\162\147\151\156\55\x74\x6f\x70\72\x31\x35\160\170\73\40\x66\157\x6e\164\x2d\x73\151\172\145\72\61\66\60\x25\x3b\40\146\x6f\x6e\164\x2d\167\x65\x69\x67\x68\x74\72\142\157\154\x64\73\42\76" . esc_html($no["\160\x72\151\143\145"]) . "\x3c\57\163\160\141\x6e\x3e\74\57\144\151\166\76\15\xa\11\11\x9\x9\11\x9\11\11\x9\x9\11\74\x2f\144\151\166\76\15\xa\x9\x9\x9\11\11\x9\x9\x9\x9\11\11\x3c\144\x69\x76\x20\x63\154\x61\163\163\x3d\x22\x6d\171\x2d\x6d\x6f\55\x36\x22\76\xd\xa\11\11\x9\x9\11\11\x9\x9\x9\11\x9\x9\74\x70\x20\143\x6c\x61\x73\163\x3d\42\146\157\x6e\x74\x2d\x73\145\155\x69\142\157\x6c\144\x20\x74\x65\170\x74\55\155\x64\42\x3e" . esc_html($no["\156\x61\155\x65"]) . "\74\x2f\160\x3e\xd\xa\11\x9\11\11\x9\11";
            if (!isset($no["\x70\154\x61\156\137\156\x61\x6d\145"])) {
                goto PRY;
            }
            echo "\11\11\11\11\x9\74\x64\x69\166\x20\163\x74\171\154\x65\x3d\42\146\x6f\156\164\x2d\163\x69\172\145\72\x31\x30\x70\170\40\x21\x69\x6d\160\157\162\164\141\156\164\42\76\x2a\x54\150\151\163\40\146\x65\141\x74\x75\162\145\x20\x69\x73\40\x69\156\x63\154\x75\144\x65\144\40\151\x6e\40\164\x68\145\x20\74\142\x3e\74\x61\x20\x68\162\x65\x66\x3d\42" . esc_attr($Pw) . "\42\x20\x74\x61\x72\147\145\x74\x3d\42\x5f\x62\x6c\x61\156\153\x22\x3e\x3c\151\x3e\74\165\76" . esc_html($no["\160\154\141\156\137\156\x61\155\x65"]) . "\x3c\x2f\165\76\x3c\x2f\151\76\x3c\57\141\76\x3c\x2f\142\76\x20\x3c\x2f\144\x69\166\76";
            PRY:
            echo "\x9\x9\11\x9\x3c\x2f\144\x69\x76\x3e";
            foreach ($no["\144\145\163\143\162\151\160\164\x69\x6f\156"] as $MA) {
                echo "\11\11\11\74\x6c\151\40\143\x6c\x61\163\163\x3d\x22\146\x65\141\x74\x75\x72\145\55\163\x6e\151\160\x70\x65\x74\x22\x3e\15\xa\11\x9\x9\x9\x9\11\x9\x9\x9\x9\11\74\163\x70\x61\x6e\x20\x63\x6c\141\x73\163\x3d\x22\155\x74\x2d\x6d\x6f\55\61\42\x3e" . wp_kses($G8, MoUtility::mo_allow_svg_array()) . "\x3c\57\163\x70\141\156\x3e\xd\xa\11\x9\x9\11\x9\x9\x9\x9\x9\x9\x9\74\160\40\143\154\141\x73\163\75\x22\155\x2d\155\x6f\55\60\42\76" . esc_html($MA) . "\x3c\57\160\76\xd\xa\11\x9\11\x9\11\x9\11\x9\x9\11\74\x2f\154\151\x3e";
                aWI:
            }
            S17:
            echo "\11\11\11\74\x2f\x64\151\166\76\15\xa\11\x9\x9\x9\11\x9\x9\x9\11\x3c\x64\151\x76\40\143\x6c\141\163\163\x3d\x22\x66\154\x65\x78\40\167\x2d\x66\165\154\x6c\40\155\164\x2d\x6d\157\x2d\64\x20\x6a\165\163\164\x69\x66\171\55\x63\x65\x6e\x74\x65\x72\x20\151\164\x65\x6d\x2d\143\145\x6e\x74\145\162\42\76";
            if ('' !== $no["\x67\165\x69\x64\x65\x5f\x6c\151\156\153"]) {
                goto Ygz;
            }
            echo "\x9\11\x9\74\x61\x20\x63\x6c\141\x73\163\x3d\42\146\x6c\x65\170\x2d\61\x20\x6d\157\x2d\142\165\164\164\157\156\x20\x73\145\143\x6f\156\x64\x61\162\x79\x20\x6d\162\x2d\x6d\x6f\55\62\42\40\x73\164\171\x6c\145\x3d\x22\143\165\x72\163\157\x72\72\160\x6f\151\156\x74\145\162\73\42\40\157\x6e\x43\154\x69\x63\153\x3d\42\x6f\164\160\123\165\160\160\157\x72\x74\117\x6e\x43\154\x69\143\x6b\50\x27" . esc_html($no["\147\165\151\x64\145\137\162\x65\161\x75\145\163\164\137\155\163\147"]) . "\x27\51\73\42\x20\x3e\40\113\x6e\157\167\40\x4d\x6f\162\145\x3c\x2f\x61\x3e";
            goto FHL;
            Ygz:
            echo "\40\x20\40\x20\40\40\40\11\x3c\x61\40\x68\x72\145\x66\75\42" . esc_url($no["\x67\x75\x69\144\145\137\154\151\156\153"]) . "\x22\x20\x74\x61\x72\147\145\x74\x3d\x22\x5f\142\154\x61\x6e\x6b\x22\40\143\x6c\141\163\x73\75\x22\146\154\x65\170\55\x31\x20\x6d\162\x2d\155\x6f\55\x31\40\40\x6d\x6f\x2d\142\x75\164\164\x6f\x6e\40\x73\145\143\157\x6e\144\x61\x72\171\40\x22\40\x20\76\40\x20\x4b\156\x6f\x77\40\x4d\x6f\162\x65\x20\74\x2f\x61\76";
            FHL:
            if (isset($no["\165\160\147\x72\141\144\145\137\x73\x6c\x75\147"])) {
                goto X0j;
            }
            echo "\11\11\11\x3c\x61\x20\x63\x6c\x61\x73\x73\x3d\42\146\154\145\x78\55\61\x20\x6d\x6f\55\x62\165\164\x74\x6f\156\x20\151\x6e\x76\145\x72\164\x65\144\x20\155\154\55\155\157\x2d\x32\40\42\40\163\164\171\154\x65\75\x22\143\165\162\163\157\162\x3a\160\157\x69\156\164\x65\162\x3b\x22\x20\x20\157\156\x63\154\x69\x63\x6b\75\42\157\x74\160\x53\165\160\x70\x6f\x72\x74\x4f\156\x43\154\x69\x63\153\50\x27" . esc_html($no["\x73\x75\x70\160\157\162\x74\x5f\155\x73\x67"]) . "\47\x29\x22\x3e\40\x47\x65\x74\40\101\144\144\157\156\74\x2f\141\76";
            goto vIW;
            X0j:
            $zS = MOV_PORTAL . "\x2f\x69\x6e\x69\164\151\141\154\x69\x7a\145\x50\x61\171\155\x65\156\x74\77\162\x65\161\165\145\x73\164\117\162\151\147\151\x6e\75" . $no["\x75\160\x67\162\x61\x64\145\x5f\x73\154\165\x67"];
            echo "\x9\x9\x9\x3c\x61\40\x63\x6c\x61\163\x73\75\x22\146\154\x65\170\55\x31\40\x6d\157\55\x62\165\x74\x74\157\x6e\x20\x69\x6e\x76\x65\x72\164\x65\144\x20\x6d\154\x2d\155\x6f\55\62\x20\42\40\164\141\162\147\145\164\x3d\42\137\142\154\141\156\x6b\42\40\x68\x72\145\x66\x3d\x22" . esc_url($zS) . "\x22\x20\x20\x73\x74\171\154\145\x3d\x22\x63\x75\x72\x73\157\162\x3a\160\157\151\156\164\145\162\x3b\x22\x3e\40\107\x65\164\40\x41\144\x64\157\156\x3c\57\x61\x3e";
            vIW:
            echo "\11\11\11\74\x2f\144\x69\166\76\15\xa\x9\x9\11\11\11\x9\x9\x9\x3c\57\x64\151\x76\76";
            qBb:
            qA_:
        }
        LEl:
    }
    public function get_config_page_pointers()
    {
        return array();
    }
}
Tq4:
