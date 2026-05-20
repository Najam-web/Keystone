<?php


namespace OTP\Helper;

use OTP\Objects\NotificationSettings;
use OTP\Objects\TabDetails;
use OTP\Objects\Tabs;
use OTP\Objects\VerificationType;
use ReflectionClass;
use ReflectionException;
use stdClass;
use OTP\LicenseLibrary\Mo_License_Service;
use OTP\Helper\MoConstants;
use OTP\Helper\CountryList;
if (defined("\x41\102\123\120\101\124\x48")) {
    goto SpM;
}
exit;
SpM:
if (class_exists("\x4d\x6f\x55\164\151\x6c\151\x74\171")) {
    goto zmU;
}
class MoUtility
{
    public static function check_for_script_tags($FX)
    {
        return preg_match("\74\163\x63\162\151\160\164\76", $FX, $wj);
    }
    public static function mo_sanitize_array($od)
    {
        $GO = array();
        foreach ($od as $j1 => $no) {
            if (is_array($no)) {
                goto kiR;
            }
            $GO[$j1] = sanitize_text_field($no);
            goto bjk;
            kiR:
            $GO[$j1] = self::mo_sanitize_array($no);
            bjk:
            cze:
        }
        pao:
        return $GO;
    }
    public static function mo_allow_html_array()
    {
        $Tv = array("\141" => array("\163\164\171\x6c\x65" => array(), "\157\156\143\x6c\151\143\x6b" => array(), "\143\154\x61\x73\163" => array(), "\150\162\145\x66" => array(), "\x72\145\x6c" => array(), "\x74\151\x74\154\x65" => array(), "\150\151\x64\144\145\x6e" => array(), "\x74\x61\x72\x67\x65\x74" => array()), "\142" => array("\163\x74\171\154\x65" => array(), "\x63\x6c\x61\x73\x73" => array(), "\x69\x64" => array()), "\142\x6c\x6f\143\153\x71\x75\x6f\x74\145" => array("\x63\151\x74\145" => array()), "\x63\x6f\x64\145" => array(), "\x64\145\x6c" => array("\x64\x61\x74\x65\x74\151\155\x65" => array(), "\x74\x69\x74\154\x65" => array()), "\144\x69\x76" => array("\x6e\141\x6d\x65" => array(), "\144\x69\x72" => array(), "\151\x64" => array(), "\143\x6c\141\x73\x73" => array(), "\164\151\x74\154\145" => array(), "\x73\164\x79\x6c\x65" => array(), "\150\x69\144\x64\145\156" => array()), "\163\x63\x72\151\160\x74" => array(), "\x73\x74\171\x6c\x65" => array(), "\x64\154" => array(), "\x64\164" => array(), "\145\x6d" => array(), "\x68\61" => array(), "\150\x32" => array(), "\x68\x33" => array(), "\x68\x34" => array(), "\x68\65" => array(), "\150\x36" => array(), "\x68\162" => array(), "\x69" => array(), "\x74\145\170\x74\141\x72\x65\x61" => array("\151\144" => array(), "\143\154\141\163\x73" => array(), "\x6e\x61\x6d\145" => array(), "\x72\157\x77" => array(), "\163\164\x79\154\145" => array(), "\x70\154\x61\x63\145\x68\157\x6c\x64\145\x72" => array(), "\162\x65\141\x64\x6f\x6e\x6c\x79" => array()), "\151\x6d\147" => array("\x61\x6c\x74" => array(), "\x63\x6c\141\x73\163" => array(), "\150\145\151\147\x68\x74" => array(), "\x73\x74\x79\154\x65" => array(), "\163\162\143" => array(), "\x77\x69\144\x74\x68" => array(), "\x68\x72\x65\x66" => array(), "\150\x69\144\144\x65\x6e" => array()), "\154\x69\x6e\153" => array("\x72\x65\154" => array(), "\164\x79\x70\x65" => array(), "\150\x72\x65\x66" => array(), "\x68\151\x64\x64\145\x6e" => array()), "\154\151" => array("\143\x6c\x61\x73\x73" => array(), "\150\x69\x64\x64\145\156" => array()), "\157\x6c" => array("\x63\154\141\163\x73" => array()), "\x70" => array("\143\x6c\x61\x73\163" => array(), "\x68\x69\144\x64\145\x6e" => array(), "\163\164\x79\x6c\x65" => array()), "\x71" => array("\x63\151\x74\145" => array(), "\164\151\x74\154\x65" => array()), "\163\x70\x61\x6e" => array("\x69\144" => array(), "\x76\x61\154\165\x65" => array(), "\143\154\x61\x73\x73" => array(), "\x74\151\x74\154\x65" => array(), "\163\164\x79\154\145" => array(), "\x68\151\x64\x64\145\156" => array(), "\x63\x6c\141\163\163" => array()), "\x73\164\x72\x69\153\145" => array(), "\163\164\x72\x6f\x6e\147" => array(), "\165" => array(), "\165\x6c" => array("\143\154\141\163\163" => array(), "\163\164\171\154\x65" => array()), "\x66\x6f\x72\155" => array("\x6e\141\x6d\145" => array(), "\155\x65\164\150\x6f\x64" => array(), "\151\x64" => array(), "\163\164\x79\154\145" => array(), "\150\x69\144\x64\145\x6e" => array()), "\164\x61\x62\154\x65" => array("\143\154\141\163\163" => array(), "\x73\x74\x79\x6c\145" => array(), "\143\145\x6c\x6c\x70\141\x64\144\x69\156\147" => array(), "\143\x65\x6c\x6c\163\160\x61\x63\151\156\x67" => array(), "\x62\157\x72\x64\145\162" => array(), "\167\x69\144\x74\x68" => array()), "\164\x62\157\144\171" => array(), "\x62\x75\x74\x74\x6f\156" => array(), "\164\x72" => array(), "\x74\x64" => array("\x63\x6c\141\163\163" => array(), "\x73\x74\171\154\145" => array()), "\x69\156\160\x75\164" => array("\x74\171\x70\x65" => array(), "\151\x64" => array(), "\156\x61\x6d\x65" => array(), "\x76\x61\x6c\165\145" => array(), "\x63\x6c\141\163\163" => array(), "\x73\x69\172\x65\40" => array(), "\x74\141\142\x69\156\144\145\170" => array(), "\x68\x69\x64\144\x65\156" => array(), "\163\164\x79\x6c\145" => array(), "\x70\154\x61\143\x65\150\157\x6c\x64\x65\162" => array(), "\x64\151\x73\141\142\x6c\145\144" => array(), "\144\141\x74\141\55\156\145\170\x74" => array(), "\144\x61\164\x61\x2d\x70\162\x65\x76\x69\157\165\163" => array(), "\155\141\x78\x6c\145\156\x67\164\150" => array()), "\x62\162" => array(), "\x74\151\164\x6c\x65" => array("\x74\151\x74\154\x65" => true));
        return $Tv;
    }
    public static function mo_allow_svg_array()
    {
        $Tv = array("\163\166\147" => array("\143\154\141\x73\x73" => true, "\167\151\144\164\150" => true, "\150\x65\x69\x67\x68\164" => true, "\x76\151\x65\x77\142\x6f\x78" => true, "\146\x69\154\154" => true), "\x63\x69\x72\x63\154\145" => array("\151\144" => true, "\143\x78" => true, "\x63\171" => true, "\143\x7a" => true, "\x72" => true, "\x73\x74\162\x6f\153\145" => true, "\x73\164\x72\x6f\x6b\x65\x2d\x77\x69\x64\164\150" => true), "\147" => array("\x66\x69\x6c\154" => true, "\x69\144" => true), "\x70\x61\x74\150" => array("\x64" => true, "\x66\151\x6c\x6c" => true, "\151\x64" => true, "\x66\x69\x6c\154\x2d\162\165\x6c\145" => true, "\x63\x6c\x69\160\55\x72\x75\154\x65" => true, "\163\164\x72\157\153\x65" => true, "\163\x74\x72\157\153\145\x2d\x77\x69\x64\x74\150" => true, "\163\x74\x72\157\x6b\x65\x2d\154\151\x6e\x65\143\x61\x70" => true), "\162\x65\143\164" => array("\167\151\144\x74\x68" => true, "\150\x65\x69\x67\150\164" => true, "\162\170" => true, "\146\151\154\154" => true), "\x64\x65\x66\x73" => array(), "\x6c\151\156\145\x61\x72\x67\162\x61\144\x69\x65\x6e\x74" => array("\151\144" => true, "\x78\x31" => true, "\170\x32" => true, "\171\x31" => true, "\x79\x32" => true, "\147\162\141\144\151\x65\x6e\164\x75\x6e\151\x74\163" => true), "\x73\x74\x6f\x70" => array("\x73\x74\157\160\55\143\x6f\x6c\x6f\x72" => true, "\157\146\x66\x73\145\x74" => true));
        return $Tv;
    }
    public static function mo_mask_phone_number($ye)
    {
        $FO = strlen($ye);
        $Pc = str_repeat("\x2a", max(0, $FO - 3));
        $vj = substr($ye, -3);
        return $Pc . $vj;
    }
    public static function mo_mask_email($XZ)
    {
        $tb = explode("\x40", $XZ);
        if (!(count($tb) !== 2)) {
            goto sT_;
        }
        return $XZ;
        sT_:
        $mo = $tb[0];
        $P7 = $tb[1];
        $wG = substr($mo, 0, 2);
        $Pc = str_repeat("\52", max(0, strlen($mo) - 2));
        return $wG . $Pc . "\x40" . $P7;
    }
    public static function get_hidden_phone($ye)
    {
        return "\x78\x78\x78\170\x78\170\170" . substr($ye, strlen($ye) - 3);
    }
    public static function is_blank($no)
    {
        return !isset($no) || empty($no);
    }
    public static function is_plugin_installed($cN)
    {
        if (!function_exists("\x69\x73\x5f\x70\154\165\147\151\x6e\x5f\x61\x63\164\x69\x76\145")) {
            include_once ABSPATH . "\x77\x70\55\141\144\155\x69\156\x2f\x69\x6e\143\x6c\165\x64\x65\x73\57\x70\x6c\165\147\x69\156\x2e\x70\x68\x70";
        }
        return is_plugin_active($cN);
    }
    public static function create_json($DN, $Tm)
    {
        return array("\155\x65\x73\163\x61\x67\x65" => $DN, "\162\145\x73\x75\x6c\x74" => $Tm);
    }
    public static function check_for_selected_country_addon($ye)
    {
        $Ik = CountryList::get_countrycode_list();
        $Ik = apply_filters("\x73\145\x6c\x65\143\164\145\x64\x5f\143\x6f\x75\x6e\164\x72\x69\145\x73", $Ik);
        foreach ($Ik as $j1 => $no) {
            if (!("\x41\154\x6c\x20\x43\157\165\x6e\164\162\x69\x65\163" !== $no["\156\x61\155\x65"])) {
                goto YWm;
            }
            if (!(strpos($ye, $no["\143\157\x75\x6e\164\x72\x79\x43\157\144\x65"]) !== false)) {
                goto l01;
            }
            return false;
            l01:
            YWm:
            L1w:
        }
        Aor:
        return true;
    }
    public static function mo_is_curl_installed()
    {
        return in_array("\143\x75\162\x6c", get_loaded_extensions(), true);
    }
    public static function current_page_url()
    {
        $db = "\150\x74\164\x70";
        if (!(isset($_SERVER["\x48\124\124\x50\x53"]) && sanitize_text_field(wp_unslash($_SERVER["\x48\124\x54\120\x53"])) === "\x6f\x6e")) {
            goto h6q;
        }
        $db .= "\x73";
        h6q:
        $db .= "\x3a\x2f\x2f";
        $cJ = isset($_SERVER["\123\x45\x52\x56\x45\x52\x5f\x50\117\x52\x54"]) ? sanitize_text_field(wp_unslash($_SERVER["\123\105\122\x56\105\122\137\x50\x4f\122\124"])) : '';
        $Tb = isset($_SERVER["\x52\105\x51\x55\x45\123\124\137\x55\x52\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\x45\121\125\105\x53\124\x5f\125\x52\111"])) : '';
        $e0 = isset($_SERVER["\123\x45\122\126\x45\x52\137\x4e\101\115\105"]) ? sanitize_text_field(wp_unslash($_SERVER["\x53\x45\122\x56\105\122\137\116\x41\x4d\105"])) : '';
        if ("\x38\x30" !== $cJ) {
            goto dmk;
        }
        $db .= $e0 . $Tb;
        goto VpP;
        dmk:
        $db .= $e0 . "\72" . $cJ . $Tb;
        VpP:
        if (!function_exists("\x61\x70\160\154\x79\137\146\151\154\164\145\x72\x73")) {
            goto NCx;
        }
        apply_filters("\x6d\157\x5f\x63\x75\162\x6c\x5f\160\x61\147\x65\137\x75\162\x6c", $db);
        NCx:
        return $db;
    }
    public static function get_domain($XZ)
    {
        $D5 = substr(strrchr($XZ, "\x40"), 1);
        return $D5;
    }
    public static function validate_phone_number($ye)
    {
        $ye = self::process_phone_number($ye);
        if (preg_match(MoConstants::PATTERN_PHONE, $ye)) {
            goto lhW;
        }
        return false;
        lhW:
        $oC = self::get_country_code($ye);
        if ($oC) {
            goto i6E;
        }
        return false;
        i6E:
        $lh = substr($ye, strlen($oC));
        $Ul = strlen($lh);
        if (!(0 === $Ul)) {
            goto lEN;
        }
        return false;
        lEN:
        $YZ = substr($lh, 0, 1);
        $oN = CountryList::get_countrycode_list();
        $Th = null;
        $Y6 = null;
        foreach ($oN as $IL) {
            if (!(!isset($IL["\143\157\x75\x6e\164\162\x79\x43\x6f\x64\145"]) || $IL["\143\x6f\165\x6e\164\x72\x79\103\x6f\x64\145"] !== $oC)) {
                goto bL6;
            }
            goto M8y;
            bL6:
            if (!(null === $Y6)) {
                goto Vn6;
            }
            $Y6 = $IL;
            Vn6:
            if (!(isset($IL["\x70\x72\145\x66\151\x78\145\163"]) && is_array($IL["\x70\162\145\x66\151\x78\145\163"]) && in_array($YZ, $IL["\160\162\x65\146\x69\170\x65\x73"], true))) {
                goto b3H;
            }
            $Th = $IL;
            goto EAj;
            b3H:
            M8y:
        }
        EAj:
        if (!(!$Th && $Y6)) {
            goto qOK;
        }
        $Th = $Y6;
        qOK:
        if ($Th) {
            goto uVy;
        }
        return false;
        uVy:
        $QD = isset($Th["\155\151\156\x4c\x65\156\x67\164\150"]) && is_numeric($Th["\x6d\151\x6e\114\x65\x6e\x67\x74\x68"]) ? (int) $Th["\x6d\151\x6e\114\145\x6e\x67\164\x68"] : 7;
        $HI = isset($Th["\x6d\141\x78\114\145\x6e\147\x74\150"]) && is_numeric($Th["\x6d\141\x78\x4c\x65\156\147\164\x68"]) ? (int) $Th["\155\x61\170\x4c\145\x6e\147\x74\x68"] : 15;
        if (!($Ul < $QD || $Ul > $HI)) {
            goto I6x;
        }
        return false;
        I6x:
        if (!(isset($Th["\160\162\x65\146\151\170\x65\163"]) && is_array($Th["\x70\x72\145\146\151\170\145\x73"]) && !empty($Th["\160\162\x65\x66\x69\170\x65\x73"]))) {
            goto ilS;
        }
        if (in_array($YZ, $Th["\160\162\x65\x66\151\x78\x65\163"], true)) {
            goto mDe;
        }
        return false;
        mDe:
        ilS:
        return true;
    }
    public static function is_country_code_appended($ye)
    {
        return preg_match(MoConstants::PATTERN_COUNTRY_CODE, $ye, $sD) ? true : false;
    }
    public static function get_country_code($ye)
    {
        if ($ye) {
            goto f0M;
        }
        return;
        f0M:
        $ye = preg_replace(MoConstants::PATTERN_SPACES_HYPEN, '', ltrim(trim($ye), "\60"));
        $zO = CountryList::get_default_countrycode();
        $oN = CountryList::get_countrycode_list();
        if (self::is_country_code_appended($ye)) {
            goto deR;
        }
        return $zO;
        deR:
        usort($oN, function ($yv, $VB) {
            return strlen($VB["\143\x6f\x75\156\x74\x72\x79\x43\157\x64\145"]) - strlen($yv["\143\157\165\x6e\164\162\171\103\x6f\144\x65"]);
        });
        foreach ($oN as $Th) {
            if (!(strpos($ye, $Th["\143\x6f\x75\x6e\x74\162\171\x43\x6f\x64\145"]) === 0)) {
                goto ZIs;
            }
            return $Th["\x63\157\x75\x6e\x74\162\171\103\x6f\144\x65"];
            ZIs:
            dJY:
        }
        Oqn:
    }
    public static function process_phone_number($ye)
    {
        if ($ye) {
            goto aqS;
        }
        return;
        aqS:
        $ye = preg_replace(MoConstants::PATTERN_SPACES_HYPEN, '', ltrim(trim($ye), "\60"));
        $zO = CountryList::get_default_countrycode();
        $ye = !isset($zO) || self::is_country_code_appended($ye) ? $ye : $zO . $ye;
        return apply_filters("\155\x6f\137\x70\162\x6f\x63\145\x73\163\137\x70\150\157\x6e\145", $ye);
    }
    public static function micr()
    {
        $XZ = get_mo_option("\x61\x64\x6d\x69\x6e\x5f\x65\155\x61\x69\x6c");
        $n4 = get_mo_option("\x61\144\155\151\x6e\x5f\143\165\163\164\157\x6d\x65\162\137\x6b\145\171");
        if (!$XZ || !$n4 || !is_numeric(trim($n4))) {
            goto hCN;
        }
        return 1;
        goto cb0;
        hCN:
        return 0;
        cb0:
    }
    public static function mllc()
    {
        $o5 = strcmp(MOV_TYPE, "\115\x69\x6e\151\x4f\162\141\156\x67\x65\107\141\x74\x65\x77\x61\x79") === 0;
        return class_exists(MoConstants::LICENCE_LIBRARY, false) || !$o5 ? Mo_License_Service::is_license_expired() : array("\123\x54\101\124\x55\x53" => false);
    }
    public static function rand()
    {
        $FO = wp_rand(0, 15);
        $fQ = "\60\61\62\63\64\x35\x36\x37\x38\71\x61\142\143\144\145\x66\x67\150\151\152\153\154\x6d\x6e\157\x70\x71\x72\163\164\165\x76\167\x78\171\x7a\x41\102\x43\x44\x45\106\107\110\111\x4a\x4b\114\115\116\117\x50\x51\122\x53\124\x55\x56\127\130\x59\x5a";
        $oA = '';
        $Dv = 0;
        hiv:
        if (!($Dv < $FO)) {
            goto c6v;
        }
        $oA .= $fQ[wp_rand(0, strlen($fQ) - 1)];
        xB3:
        $Dv++;
        goto hiv;
        c6v:
        return $oA;
    }
    public static function micv()
    {
        $XZ = get_mo_option("\141\x64\155\151\x6e\137\145\155\141\x69\x6c");
        $n4 = get_mo_option("\x61\x64\155\151\x6e\x5f\143\x75\x73\164\x6f\x6d\145\x72\x5f\153\145\171");
        $y6 = get_mo_option("\x63\150\145\143\153\137\154\x6e");
        if (!$XZ || !$n4 || !is_numeric(trim($n4))) {
            goto Szm;
        }
        return $y6 ? $y6 : 0;
        goto pVN;
        Szm:
        return 0;
        pVN:
    }
    public static function handle_mo_check_ln($Gb, $n4, $S_)
    {
        $NS = MoMessages::FREE_PLAN_MSG;
        $h0 = array();
        $p2 = GatewayFunctions::instance();
        $in = json_decode(MocURLCall::check_customer_ln($n4, $S_, $p2->get_application_name(), "\120\122\105\115\111\x55\115"), true);
        if (isset($in["\163\164\141\164\x75\x73"]) && strcasecmp($in["\163\x74\x61\164\165\x73"], "\123\x55\x43\103\x45\x53\123") === 0) {
            goto nyI;
        }
        $in = json_decode(MocURLCall::check_customer_ln($n4, $S_, "\x77\160\137\x65\155\x61\151\x6c\x5f\x76\145\162\151\146\151\143\x61\x74\151\x6f\x6e\137\151\156\x74\162\x61\x6e\x65\164", "\x50\122\x45\x4d\x49\x55\115"), true);
        $xm = isset($in["\x65\155\141\x69\154\x52\x65\x6d\141\151\156\151\156\147"]) ? $in["\x65\155\141\x69\x6c\x52\x65\x6d\x61\151\156\x69\x6e\147"] : 0;
        $hw = isset($in["\163\155\x73\x52\x65\x6d\141\x69\x6e\x69\156\x67"]) ? $in["\163\155\163\122\145\x6d\x61\151\156\151\156\147"] : 0;
        $oo = isset($in["\154\151\143\145\x6e\163\x65\120\154\141\x6e"]) ? $in["\x6c\x69\x63\145\156\163\x65\120\154\x61\x6e"] : '';
        update_mo_option("\143\x75\163\164\x6f\x6d\145\x72\137\154\151\x63\x65\156\x73\x65\137\x70\x6c\x61\x6e", $oo);
        update_mo_option("\145\x6d\x61\x69\154\x5f\x74\162\141\x6e\163\x61\143\x74\151\157\x6e\163\137\x72\145\155\141\151\156\151\156\x67", $xm);
        update_mo_option("\x70\150\157\156\x65\137\164\162\141\156\163\141\143\164\x69\157\x6e\x73\137\162\145\155\x61\151\x6e\151\156\x67", $hw);
        if (!self::sanitize_check("\154\x69\143\x65\156\163\x65\x50\154\x61\156", $in)) {
            goto UOS;
        }
        $NS = MoMessages::INSTALL_PREMIUM_PLUGIN;
        UOS:
        goto Q0W;
        nyI:
        $xm = isset($in["\145\x6d\x61\x69\154\122\x65\x6d\141\151\156\x69\156\147"]) ? $in["\145\155\x61\x69\154\x52\x65\155\x61\x69\156\151\156\147"] : 0;
        $hw = isset($in["\x73\x6d\163\122\x65\x6d\141\x69\x6e\x69\156\147"]) ? $in["\163\155\x73\x52\145\x6d\141\x69\156\x69\x6e\147"] : 0;
        $oo = isset($in["\x6c\x69\x63\x65\156\163\145\x50\x6c\141\156"]) ? $in["\154\151\x63\145\x6e\163\145\x50\154\x61\x6e"] : '';
        if (!self::sanitize_check("\154\151\x63\x65\156\163\145\120\x6c\141\156", $in)) {
            goto Nl9;
        }
        if (strcmp(MOV_TYPE, "\115\x69\156\151\x4f\x72\x61\156\147\145\107\x61\x74\145\167\x61\x79") === 0 || strcmp(MOV_TYPE, "\105\x6e\164\145\x72\160\x72\x69\163\145\107\x61\x74\145\167\x61\x79\127\151\164\x68\101\x64\144\x6f\x6e\x73") === 0) {
            goto jVR;
        }
        $NS = MoMessages::UPGRADE_MSG;
        $h0 = array("\x70\154\x61\x6e" => $oo);
        goto C2g;
        jVR:
        $NS = MoMessages::REMAINING_TRANSACTION_MSG;
        $h0 = array("\160\154\141\x6e" => $oo, "\163\x6d\163" => $hw, "\145\155\x61\x69\154" => $xm);
        C2g:
        update_mo_option("\x63\150\x65\143\153\137\x6c\156", base64_encode($oo));
        Nl9:
        update_mo_option("\x63\165\x73\164\x6f\155\145\162\137\154\151\143\145\x6e\x73\145\x5f\160\154\141\156", $oo);
        update_mo_option("\x65\x6d\x61\x69\x6c\x5f\x74\162\141\156\x73\x61\143\x74\151\157\156\163\x5f\x72\145\x6d\141\151\156\151\x6e\147", $xm);
        update_mo_option("\x70\150\157\156\145\x5f\164\x72\141\x6e\163\141\x63\164\151\157\x6e\x73\137\162\x65\x6d\141\x69\156\151\x6e\x67", $hw);
        Q0W:
        if (!(isset($in["\163\x74\141\164\165\163"]) && strcasecmp($in["\163\x74\x61\164\x75\x73"], "\106\101\x49\x4c\x45\104") === 0)) {
            goto K30;
        }
        $in = json_decode(MocURLCall::check_customer_ln($n4, $S_, ''), true);
        $xm = isset($in["\145\155\x61\x69\154\x52\145\155\x61\x69\x6e\x69\156\147"]) ? $in["\x65\155\x61\x69\x6c\x52\145\x6d\x61\151\x6e\x69\x6e\147"] : 0;
        $hw = isset($in["\x73\155\163\122\145\x6d\x61\x69\156\x69\x6e\147"]) ? $in["\x73\x6d\163\122\x65\155\141\151\156\151\x6e\x67"] : 0;
        $oo = isset($in["\154\151\x63\x65\156\163\145\124\171\x70\x65"]) ? $in["\154\x69\143\x65\156\x73\x65\124\171\160\145"] : '';
        update_mo_option("\x63\x75\163\164\x6f\x6d\145\162\x5f\x6c\x69\x63\145\156\163\145\137\160\154\141\156", $oo);
        update_mo_option("\145\155\x61\x69\154\137\164\x72\141\156\x73\141\x63\164\x69\x6f\x6e\163\x5f\162\x65\x6d\141\151\156\151\x6e\147", $xm);
        update_mo_option("\160\150\x6f\x6e\x65\137\x74\x72\141\x6e\163\x61\x63\x74\151\157\156\x73\x5f\162\x65\155\141\x69\x6e\x69\x6e\x67", $hw);
        K30:
        if (!(isset($in["\154\x69\143\x65\156\163\x65\x45\x78\x70\151\162\171"]) && strcasecmp($in["\163\x74\141\x74\x75\x73"], "\123\125\103\103\x45\x53\123") === 0)) {
            goto pTs;
        }
        if (!class_exists(MoConstants::LICENCE_LIBRARY, false)) {
            goto D6v;
        }
        Mo_License_Service::update_license_expiry($in["\154\x69\x63\x65\156\163\145\x45\x78\x70\x69\x72\171"]);
        D6v:
        pTs:
        if (!$Gb) {
            goto ZJx;
        }
        do_action("\x6d\157\x5f\162\145\147\x69\163\164\162\x61\164\151\157\x6e\x5f\x73\150\157\167\137\155\145\163\x73\x61\x67\145", MoMessages::showMessage($NS, $h0), "\123\125\x43\x43\105\x53\123");
        ZJx:
    }
    public static function initialize_transaction($form)
    {
        $cI = new ReflectionClass(FormSessionVars::class);
        foreach ($cI->getConstants() as $j1 => $no) {
            MoPHPSessions::unset_session($no);
            EXM:
        }
        jAY:
        SessionUtils::initialize_form($form);
    }
    public static function get_invalid_otp_method()
    {
        return get_mo_option("\x69\x6e\166\141\x6c\151\144\x5f\155\x65\x73\x73\x61\147\x65", "\x6d\x6f\x5f\x6f\x74\160\137") ? mo_(get_mo_option("\151\156\x76\x61\x6c\x69\144\137\x6d\x65\163\163\x61\x67\145", "\155\157\x5f\157\x74\x70\x5f")) : MoMessages::showMessage(MoMessages::INVALID_OTP);
    }
    public static function is_polylang_installed()
    {
        return function_exists("\160\x6c\x6c\x5f\137") && function_exists("\160\x6c\154\137\162\x65\147\x69\x73\x74\x65\162\137\x73\164\x72\151\156\x67");
    }
    public static function replace_string(array $Tf, $xf)
    {
        foreach ($Tf as $j1 => $no) {
            $xf = str_replace("\x7b" . $j1 . "\x7d", $no, $xf);
            TsM:
        }
        abW:
        return $xf;
    }
    private static function test_result()
    {
        $Q7 = new stdClass();
        $Q7->status = MO_FAIL_MODE ? "\105\122\x52\x4f\122" : "\123\x55\x43\103\105\x53\x53";
        return $Q7;
    }
    public static function mo_is_whatsapp_notif_enabled()
    {
        return get_mo_option("\155\x6f\x5f\167\x68\x61\164\x73\x61\160\x70\x5f\x65\x6e\x61\x62\154\145") && get_mo_option("\x6d\x6f\x5f\167\x68\141\164\x73\141\160\x70\x5f\x6e\157\164\x69\146\151\143\x61\164\x69\157\156\137\145\x6e\x61\142\154\x65") && get_mo_option("\x6d\x6f\137\167\x68\x61\164\163\x61\x70\x70\137\164\x79\160\x65") === "\x62\165\163\163\151\x6e\x65\163\163\x5f\x77\x68\x61\164\x73\141\x70\x70";
    }
    public static function send_phone_notif($zo, $NS, $lX = "\116\117\x54\x49\x46\x49\x43\101\124\x49\x4f\x4e")
    {
        $eS = function ($zo, $NS) {
            return json_decode(MocURLCall::send_notif(new NotificationSettings($zo, $NS)));
        };
        $dc = self::mllc();
        if (!$dc["\123\x54\x41\124\x55\123"]) {
            goto kzD;
        }
        return false;
        kzD:
        $zo = self::process_phone_number($zo);
        $NS = self::replace_string(array("\160\150\x6f\156\x65" => str_replace("\53", '', "\x25\x32\x42" . $zo)), $NS);
        $in = MO_TEST_MODE ? self::test_result() : $eS($zo, $NS);
        $i6 = strcasecmp($in->status, "\123\x55\x43\103\105\123\123") === 0 ? "\123\x4d\123\x5f\116\117\124\x49\106\x5f\x53\x45\x4e\x54" : "\x53\x4d\123\137\x4e\x4f\124\111\x46\x5f\106\x41\111\114\105\104";
        $Qw = isset($in->txId) ? $in->txId : '';
        apply_filters("\155\157\137\x73\164\x61\162\x74\137\x72\145\x70\x6f\162\x74\x69\156\x67", $Qw, $zo, $zo, $lX . "\137\120\110\117\116\105\x5f\x4e\x4f\x54\x49\106", $NS, $i6);
        return strcasecmp($in->status, "\x53\x55\103\103\x45\123\123") === 0 ? true : false;
    }
    public static function mo_send_whatsapp_notif($zo, $LZ, $Gh, $lX = "\x57\110\101\124\x53\x41\120\x50\x5f\116\117\x54\111\x46\111\103\x41\124\x49\117\116")
    {
        $eS = function ($zo, $od) {
            return apply_filters("\155\157\x5f\167\x61\x5f\163\145\x6e\x64\137\157\164\160\x5f\164\157\153\145\156", "\x57\x48\x41\124\x53\101\120\x50\137\116\117\x54\111\106\111\103\x41\x54\x49\117\x4e", null, null, $zo, $od);
        };
        $od = array("\164\145\155\x70\154\141\164\145\x5f\x6e\141\155\145" => $LZ, "\163\155\163\x5f\x74\141\x67\163" => $Gh);
        $zo = self::process_phone_number($zo);
        $in = MO_TEST_MODE ? self::test_result() : $eS($zo, $od);
        $i6 = strcasecmp($in->status, "\123\125\103\x43\x45\123\123") === 0 ? "\123\115\123\137\x4e\117\x54\x49\x46\x5f\123\x45\116\x54" : "\123\115\123\137\116\x4f\x54\111\106\137\x46\x41\111\x4c\x45\x44";
        $Qw = isset($in->txId) ? $in->txId : '';
        apply_filters("\155\x6f\x5f\x73\164\x61\x72\164\x5f\x72\145\x70\x6f\162\x74\x69\156\147", $Qw, $zo, $zo, $lX . "\137\x57\x48\101\124\x53\x41\x50\x50\137\116\117\x54\x49\x46", $LZ, $i6);
        return strcasecmp($in->status, "\x53\x55\103\x43\x45\x53\123") === 0 ? true : false;
    }
    public static function send_email_notif($dP, $tK, $Ej, $uY, $DN, $lX = "\105\115\101\111\x4c\137\116\117\124\111\x46\x49\103\101\x54\111\117\x4e")
    {
        $eS = function ($dP, $tK, $Ej, $uY, $DN) {
            $TF = new NotificationSettings($dP, $tK, $Ej, $uY, $DN);
            return json_decode(MocURLCall::send_notif($TF));
        };
        $in = MO_TEST_MODE ? self::test_result() : $eS($dP, $tK, $Ej, $uY, $DN);
        $i6 = strcasecmp($in->status, "\x53\125\x43\103\105\123\x53") === 0 ? "\105\x4d\101\111\114\x5f\x4e\x4f\x54\x49\x46\137\x53\x45\x4e\x54" : "\105\115\x41\x49\x4c\137\x4e\x4f\124\x49\106\x5f\106\101\111\114\x45\x44";
        $Qw = isset($in->txId) ? $in->txId : '';
        return strcasecmp($in->status, "\x53\x55\x43\x43\105\x53\123") === 0 ? true : false;
    }
    public static function sanitize_check($j1, $WN)
    {
        if (is_array($WN)) {
            goto On6;
        }
        return $WN;
        On6:
        $no = !array_key_exists($j1, $WN) || self::is_blank($WN[$j1]) ? false : $WN[$j1];
        return is_array($no) ? $no : sanitize_text_field($no);
    }
    public static function mclv()
    {
        $p2 = GatewayFunctions::instance();
        return $p2->mclv();
    }
    public static function is_gateway_config()
    {
        $p2 = GatewayFunctions::instance();
        return $p2->is_gateway_config();
    }
    public static function is_mg()
    {
        $p2 = GatewayFunctions::instance();
        return $p2->is_mg();
    }
    public static function are_form_options_being_saved($H3)
    {
        if (!(!isset($_POST["\x5f\x77\160\156\x6f\x6e\x63\145"]) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST["\137\x77\x70\156\x6f\156\143\x65"])), "\155\x6f\x5f\x61\x64\x6d\x69\x6e\137\141\143\164\151\x6f\x6e\x73"))) {
            goto vaY;
        }
        return;
        vaY:
        return current_user_can("\x6d\141\156\x61\147\x65\x5f\157\x70\x74\x69\x6f\156\163") && self::mclv() && isset($_POST["\157\160\164\x69\x6f\x6e"]) && sanitize_text_field(wp_unslash($_POST["\x6f\x70\x74\151\157\x6e"])) === $H3;
    }
    public static function mo_update_sms_email_transations($Qg, $Tm)
    {
        $in = json_decode($Qg);
        if (!(strcasecmp($in->status, "\123\125\x43\103\105\x53\123") === 0)) {
            goto Xzm;
        }
        $FZ = VerificationType::PHONE === $Tm ? "\160\150\x6f\156\145\x5f\164\162\x61\x6e\163\141\x63\x74\151\x6f\x6e\163\137\162\x65\155\x61\x69\156\x69\x6e\x67" : "\145\x6d\141\151\x6c\x5f\x74\x72\x61\156\163\141\x63\x74\x69\157\156\x73\137\x72\145\155\x61\151\156\x69\x6e\147";
        $RJ = get_mo_option($FZ);
        if (!($RJ > 0)) {
            goto W9e;
        }
        update_mo_option($FZ, $RJ - 1);
        W9e:
        Xzm:
    }
    public static function mo_update_whatsapp_transations($Qg)
    {
        $in = json_decode($Qg);
        if (!(isset($in->status) && strcasecmp($in->status, "\123\125\103\x43\x45\123\x53") === 0)) {
            goto Diz;
        }
        $RJ = get_mo_option("\x77\x68\141\164\163\x61\x70\x70\x5f\164\162\x61\156\163\141\143\164\151\x6f\156\163\x5f\x72\145\x6d\141\x69\156\151\x6e\x67", "\155\157\167\160\137\x63\x75\x73\x74\157\155\145\x72\137\x76\141\154\x69\144\x61\x74\151\x6f\x6e\x5f");
        if (!($RJ > 0)) {
            goto ccs;
        }
        update_mo_option("\x77\x68\141\x74\x73\x61\x70\160\x5f\x74\162\141\x6e\x73\x61\x63\164\x69\x6f\156\x73\137\162\145\155\141\x69\x6e\x69\156\x67", $RJ - 1, "\155\x6f\x77\160\x5f\x63\165\x73\164\157\x6d\145\162\x5f\166\x61\154\x69\144\141\164\151\157\x6e\137");
        ccs:
        Diz:
    }
    public static function is_addon_activated()
    {
        if (!(self::micr() && self::mclv())) {
            goto pWi;
        }
        return;
        pWi:
        $jC = TabDetails::instance();
        $Tb = isset($_SERVER["\x52\105\121\x55\105\x53\124\137\x55\122\111"]) ? esc_url_raw(wp_unslash($_SERVER["\122\105\121\x55\x45\x53\x54\137\125\x52\x49"])) : '';
        $Lg = add_query_arg(array("\x70\141\x67\145" => $jC->tab_details[Tabs::ACCOUNT]->menu_slug), remove_query_arg("\141\x64\x64\x6f\x6e", $Tb));
        echo "\74\144\151\x76\x20\x73\x74\x79\154\x65\x3d\x22\x64\151\163\160\154\x61\171\72\x62\x6c\x6f\x63\x6b\73\x6d\x61\162\147\151\156\x2d\164\157\160\72\61\x30\160\x78\73\x63\157\154\157\162\72\162\145\144\x3b\142\141\143\x6b\x67\x72\x6f\165\156\144\55\x63\x6f\154\157\x72\72\x72\147\142\x61\50\x32\65\61\x2c\x20\62\x33\x32\54\40\60\54\x20\60\x2e\61\x35\x29\x3b\15\xa\x9\11\11\11\11\11\x9\x9\160\x61\x64\144\151\156\147\x3a\65\x70\x78\73\x62\157\x72\144\x65\162\x3a\163\x6f\x6c\151\x64\40\x31\x70\170\x20\x72\147\x62\x61\50\62\x35\65\x2c\x20\x30\x2c\40\x39\54\x20\60\56\x33\x36\51\x3b\x22\x3e\xd\12\x9\11\11\40\11\x9\74\141\40\150\x72\x65\x66\x3d\42" . esc_url($Lg) . "\42\x3e" . esc_html(mo_("\126\141\154\x69\x64\x61\x74\145\x20\171\x6f\165\162\x20\160\x75\x72\x63\150\x61\163\x65")) . "\x3c\57\x61\x3e\15\12\x9\11\11\40\x9\11\11\x9" . esc_html(mo_("\x20\x74\x6f\40\145\x6e\x61\x62\x6c\145\x20\164\150\x65\x20\101\144\x64\40\x4f\156")) . "\x3c\x2f\144\x69\166\x3e";
    }
    public static function check_if_phone_exist($VG)
    {
        if (!empty($VG)) {
            goto S3A;
        }
        wp_send_json(self::create_json(MoMessages::showMessage(MoMessages::PHONE_NOT_FOUND), MoConstants::ERROR_JSON_TYPE));
        S3A:
    }
    public static function get_active_plugin_version($og, $GR = 0)
    {
        if (!function_exists("\x67\145\164\x5f\160\154\165\x67\x69\156\163")) {
            require_once ABSPATH . "\167\160\55\x61\144\x6d\151\x6e\57\151\x6e\x63\x6c\165\144\145\163\x2f\x70\154\165\x67\x69\156\x2e\x70\150\x70";
        }
        $dE = get_plugins();
        $EX = get_mo_option("\x61\143\164\151\166\x65\x5f\160\154\165\x67\151\x6e\x73", '');
        if (is_array($EX)) {
            goto Fwx;
        }
        $EX = array();
        Fwx:
        foreach ($dE as $j1 => $no) {
            if (!(strcasecmp($no["\x4e\x61\x6d\145"], $og) === 0)) {
                goto D1G;
            }
            if (!in_array($j1, $EX, true)) {
                goto Iyx;
            }
            return (int) $no["\126\x65\x72\163\151\x6f\x6e"][$GR];
            Iyx:
            D1G:
            Mm6:
        }
        NhQ:
        return null;
    }
    public static function encrypt_password($HU)
    {
        if (!empty($HU)) {
            goto G4d;
        }
        return '';
        G4d:
        $ag = "\143\x33\x42\153\143\x47\x39\x33\132\130\112\x79\131\127\65\156\132\x58\112\162\x5a\107\164\x6f\143\155\132\x72\x5a\110\x4e\x6f";
        $xV = substr(hash("\163\x68\141\62\65\x36", "\157\164\x70\x2d\x70\154\x75\x67\x69\156\x2d\160\141\x73\163\167\x6f\162\144\55\x69\166"), 0, 16);
        return base64_encode(openssl_encrypt($HU, "\101\x45\123\55\62\x35\x36\x2d\103\102\x43", base64_decode($ag), 0, $xV));
    }
    public static function decrypt_password($ja)
    {
        if (!empty($ja)) {
            goto Zlg;
        }
        return '';
        Zlg:
        $ag = "\x63\x33\102\153\x63\x47\x39\x33\132\130\x4a\171\131\127\x35\156\132\130\x4a\x72\x5a\107\164\x6f\x63\155\x5a\162\132\x48\x4e\x6f";
        $xV = substr(hash("\163\150\141\x32\65\66", "\x6f\x74\x70\x2d\160\154\x75\147\x69\x6e\x2d\160\x61\163\163\x77\x6f\x72\x64\x2d\x69\x76"), 0, 16);
        $rL = openssl_decrypt(base64_decode($ja), "\101\105\x53\x2d\x32\65\66\x2d\103\102\103", base64_decode($ag), 0, $xV);
        return $rL === false ? '' : $rL;
    }
    public static function get_current_ip_address()
    {
        $zt = array("\122\x45\x4d\117\124\105\137\101\x44\104\x52" => array("\164\x72\165\163\x74" => true, "\162\x69\x73\x6b" => "\x6c\157\167"), "\110\x54\x54\x50\137\x58\137\x46\117\122\127\101\122\x44\x45\104\137\106\x4f\x52" => array("\x74\162\165\x73\164" => false, "\162\151\x73\153" => "\x6d\145\144\151\165\155"), "\x48\x54\124\120\137\x58\x5f\x52\x45\101\x4c\x5f\x49\x50" => array("\164\162\165\x73\x74" => false, "\162\x69\163\153" => "\x6c\157\x77"), "\x48\x54\124\x50\x5f\103\x46\137\103\117\116\x4e\105\x43\x54\111\x4e\107\x5f\x49\120" => array("\164\x72\165\x73\x74" => false, "\162\x69\x73\x6b" => "\154\157\x77"), "\110\x54\124\120\x5f\103\x4c\111\105\x4e\124\137\x49\120" => array("\x74\162\165\x73\x74" => false, "\x72\x69\x73\x6b" => "\150\151\147\x68"));
        $Bc = array();
        $qQ = array();
        foreach ($zt as $qJ => $ap) {
            if (!empty($_SERVER[$qJ])) {
                goto DGO;
            }
            goto B0X;
            DGO:
            $iw = sanitize_text_field(wp_unslash($_SERVER[$qJ]));
            $HK = self::extract_first_valid_ip($iw);
            if ($HK && self::is_valid_ip($HK)) {
                goto QJs;
            }
            $qQ[] = array("\151\x70" => $HK ? $HK : "\151\x6e\x76\x61\x6c\x69\144\x5f\146\x6f\162\155\x61\164", "\x73\157\x75\x72\143\x65" => $qJ, "\162\141\167\137\x76\x61\x6c\165\145" => $iw, "\x72\x65\141\x73\x6f\x6e" => $HK ? "\143\x6f\156\x74\141\x69\x6e\x73\137\141\164\x74\x61\x63\x6b\137\x70\141\164\x74\x65\162\156\x73" : "\x69\156\x76\141\x6c\151\144\137\151\x70\137\146\157\162\x6d\x61\164");
            goto WPd;
            QJs:
            $Bc[] = array("\151\160" => $HK, "\164\x72\165\x73\164" => $ap["\x74\162\x75\x73\x74"], "\x72\x69\163\x6b" => $ap["\162\x69\x73\153"]);
            WPd:
            B0X:
        }
        Z0g:
        if (empty($Bc)) {
            goto ih5;
        }
        usort($Bc, function ($nd, $xu) {
            if (!($nd["\164\x72\165\163\164"] === $xu["\164\x72\165\163\x74"])) {
                goto A1s;
            }
            $Mq = array("\154\x6f\x77" => 0, "\x6d\x65\x64\151\x75\x6d" => 1, "\150\x69\x67\x68" => 2);
            return $Mq[$nd["\x72\x69\163\x6b"]] - $Mq[$xu["\x72\x69\x73\153"]];
            A1s:
            return $xu["\164\x72\165\x73\x74"] - $nd["\x74\x72\165\163\x74"];
        });
        $uQ = $Bc[0];
        $de = array("\150\151\x67\150" => "\x20\50\x68\x69\x67\150\137\162\x69\x73\x6b\x5f\160\x72\157\170\x79\51", "\155\145\x64\x69\x75\x6d" => "\40\x28\155\x65\144\x69\x75\x6d\137\162\x69\x73\153\x5f\160\162\157\170\x79\51");
        return $uQ["\x69\160"] . ($de[$uQ["\x72\x69\x73\x6b"]] ?? '');
        ih5:
        if (!isset($_SERVER["\122\105\x4d\x4f\124\x45\137\101\x44\104\122"])) {
            goto f2h;
        }
        $gk = sanitize_text_field(wp_unslash($_SERVER["\x52\x45\115\x4f\124\105\137\x41\104\104\122"]));
        return self::is_valid_ip($gk) ? $gk : $gk . "\40\50\163\165\163\160\151\x63\x69\157\x75\x73\x5f\x66\x6f\162\x6d\x61\164\51";
        f2h:
        if (empty($qQ)) {
            goto lAp;
        }
        self::log_suspicious_ip_activity($qQ);
        $cM = $qQ[0];
        return $cM["\x69\x70"] !== "\x69\156\x76\141\154\x69\x64\x5f\x66\x6f\x72\155\x61\x74" ? $cM["\151\x70"] : "\x55\156\x6b\x6e\x6f\x77\156";
        lAp:
        return "\125\156\x6b\156\157\167\156";
    }
    private static function extract_first_valid_ip($vc)
    {
        $At = explode("\x2c", $vc);
        foreach ($At as $HK) {
            $HK = trim($HK);
            if (!(empty($HK) || !is_string($HK))) {
                goto MIx;
            }
            goto lmY;
            MIx:
            if (!filter_var($HK, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6)) {
                goto H97;
            }
            return $HK;
            H97:
            lmY:
        }
        hiF:
        return false;
    }
    private static function is_valid_ip($HK)
    {
        if (filter_var($HK, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6)) {
            goto p27;
        }
        return false;
        p27:
        if (!self::contains_attack_patterns($HK)) {
            goto TTg;
        }
        return false;
        TTg:
        return true;
    }
    private static function contains_attack_patterns($HK)
    {
        $gR = array("\x3c", "\x3e", "\x22", "\47", "\134", "\57", "\x26", "\73", "\x28", "\51");
        foreach ($gR as $Bt) {
            if (!(strpos($HK, $Bt) !== false)) {
                goto DL4;
            }
            return true;
            DL4:
            Ddd:
        }
        emN:
        return false;
    }
    private static function log_suspicious_ip_activity($qQ)
    {
        $p1 = array("\164\151\155\145\x73\x74\x61\x6d\x70" => current_time("\x6d\171\x73\161\x6c"), "\x75\163\x65\162\x5f\x61\x67\145\x6e\x74" => sanitize_text_field(wp_unslash($_SERVER["\110\124\x54\120\x5f\x55\x53\105\122\137\x41\x47\x45\116\x54"] ?? "\x55\x6e\x6b\156\x6f\167\x6e")), "\162\145\x71\x75\145\163\164\137\165\162\151" => sanitize_text_field(wp_unslash($_SERVER["\x52\x45\121\125\x45\x53\124\137\x55\122\111"] ?? "\x55\156\153\156\157\x77\x6e")), "\x73\165\163\x70\x69\143\x69\157\x75\163\137\x69\160\x73" => $qQ, "\x61\x6c\154\137\x73\145\162\166\x65\162\137\166\x61\x72\x73" => self::get_relevant_server_vars());
        $jE = get_mo_option("\x6d\157\137\x6f\x74\x70\x5f\163\145\x63\x75\x72\151\164\x79\x5f\x6c\x6f\x67\x73", array());
        $jE[] = $p1;
        if (!(count($jE) > 100)) {
            goto aoy;
        }
        $jE = array_slice($jE, -100);
        aoy:
        update_mo_option("\155\x6f\137\157\164\x70\137\x73\145\x63\x75\x72\x69\164\x79\137\x6c\157\x67\163", $jE);
    }
    private static function get_relevant_server_vars()
    {
        $vu = array("\x52\105\115\x4f\x54\x45\x5f\101\104\104\122", "\110\124\124\x50\137\130\x5f\106\117\x52\127\101\x52\104\x45\104\x5f\x46\x4f\122", "\110\124\124\x50\137\130\x5f\122\x45\x41\114\x5f\111\x50", "\110\124\x54\x50\137\x43\x46\137\103\117\116\116\x45\x43\x54\x49\x4e\x47\137\x49\x50", "\x48\124\124\120\137\x43\x4c\111\x45\x4e\x54\137\111\x50", "\110\124\x54\120\137\x55\x53\105\122\137\101\107\x45\x4e\x54", "\x52\105\121\125\105\x53\124\x5f\x55\x52\x49", "\x52\x45\x51\x55\x45\123\x54\137\x4d\105\x54\110\x4f\104", "\x48\124\x54\120\137\x52\105\106\105\122\105\x52");
        $T6 = array();
        foreach ($vu as $X4) {
            if (!isset($_SERVER[$X4])) {
                goto Sdd;
            }
            $T6[$X4] = sanitize_text_field(wp_unslash($_SERVER[$X4]));
            Sdd:
            DAs:
        }
        OGC:
        return $T6;
    }
}
zmU:
