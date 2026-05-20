<?php


namespace OTP\Addons\CountryCode\Handler;

use OTP\Addons\CountryCode\Helper\SelectedCountry;
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Helper\CountryList;
use OTP\Helper\SessionUtils;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use WP_User;
use OTP\MoInit;
class SelectedCountryCode
{
    use Instance;
    private $selected_country_type;
    private $is_country_allowed;
    private $is_country_blocked;
    private $sc_allow_tag;
    private $sc_block_tag;
    protected function __construct()
    {
        $this->selected_country_type = get_sc_option("\163\145\x6c\x65\143\164\x5f\x63\157\x75\x6e\x74\x72\171\137\164\171\160\145") ? get_sc_option("\163\145\x6c\145\x63\164\137\143\157\165\156\x74\x72\171\137\164\171\x70\x65") : '';
        $this->is_country_allowed = get_sc_option("\163\145\154\145\x63\164\145\x64\137\x63\157\x75\x6e\x74\x72\171\x5f\x6c\x69\163\x74") ? get_sc_option("\x73\145\x6c\145\x63\164\x65\144\137\143\157\x75\156\164\x72\x79\137\x6c\151\x73\x74") : '';
        $this->is_country_blocked = get_sc_option("\x62\x6c\x6f\143\153\x5f\x73\145\x6c\145\x63\x74\x65\144\137\x63\157\165\156\x74\x72\171\x5f\x6c\151\x73\164") ? get_sc_option("\x62\154\x6f\143\153\x5f\x73\145\154\x65\143\164\x65\x64\137\x63\x6f\165\x6e\x74\x72\x79\x5f\154\x69\163\164") : '';
        $this->sc_allow_tag = "\x73\x65\154\x65\x63\x74\137\143\157\x75\156\164\162\x69\x65\x73\137\x74\x6f\137\163\x68\x6f\167";
        $this->sc_block_tag = "\163\x65\154\x65\x63\x74\x5f\143\x6f\x75\x6e\x74\162\x69\x65\163\x5f\x74\157\137\142\154\157\143\153";
        add_action("\x61\x64\155\151\156\137\145\156\161\165\145\x75\145\137\x73\143\x72\151\160\164\x73", array($this, "\155\151\156\x69\x6f\162\x61\x6e\x67\145\137\162\145\147\x69\163\164\x65\x72\x5f\x73\145\x6c\145\x63\x74\x65\144\137\143\x6f\165\x6e\164\x72\x79\137\x73\x63\x72\x69\160\x74"));
        add_action("\141\144\x6d\151\156\137\x69\x6e\x69\164", array($this, "\143\x68\145\143\x6b\137\x61\144\144\x6f\x6e\137\x6f\x70\164\151\157\156\163"), 2);
        add_filter("\x73\145\154\x65\x63\x74\x65\144\137\143\157\165\x6e\164\162\151\x65\163", array($this, "\155\x6f\137\163\145\154\x65\x63\164\145\144\x5f\143\x6f\x75\x6e\x74\162\x69\x65\x73"), 2, 1);
        add_filter("\155\x6f\137\x62\x6c\157\x63\153\x65\x64\137\160\150\157\x6e\145\x73", array($this, "\x62\x6c\157\x63\x6b\x65\144\x5f\156\x75\155\142\145\162\x73"), 1, 2);
    }
    public function check_addon_options()
    {
        if (!(isset($_POST["\x6f\x70\x74\151\157\x6e"]) && MoUtility::sanitize_check("\157\160\x74\x69\157\x6e", $_POST) == "\x6d\157\137\x73\145\154\x65\143\164\145\x64\x5f\143\157\x75\x6e\164\x72\171\143\157\x64\x65\137\166\141\x6c\x75\145")) {
            goto W5;
        }
        $this->handle_addon_options();
        W5:
    }
    public function mo_selected_countries($Ik)
    {
        unset($Ik[0]);
        update_sc_option("\x61\154\154\143\x6f\165\156\x74\162\171\167\x69\164\150\143\157\165\156\164\x72\x79\x63\157\144\x65", $Ik);
        if ($this->selected_country_type === $this->sc_allow_tag) {
            goto Zo;
        }
        if ($this->selected_country_type === $this->sc_block_tag) {
            goto px;
        }
        goto Y2;
        Zo:
        $aA = array_filter(array_map("\x74\x72\151\155", preg_split("\x2f\134\163\x2a\73\x5c\163\52\57", (string) $this->is_country_allowed)));
        $Vt = array();
        if (empty($aA)) {
            goto q4;
        }
        $RP = array();
        foreach ($Ik as $no) {
            if (!isset($no["\x6e\141\x6d\145"])) {
                goto pI;
            }
            $RP[strtolower(trim($no["\x6e\141\155\x65"]))] = $no;
            pI:
            Qb:
        }
        i6:
        foreach ($aA as $t2) {
            $Ch = strtolower($t2);
            if (!isset($RP[$Ch])) {
                goto mW;
            }
            $Vt[] = $RP[$Ch];
            mW:
            f3:
        }
        zy:
        q4:
        $Vt = $Vt ? $Vt : $Ik;
        return $Vt;
        goto Y2;
        px:
        $jD = array_filter(array_map("\164\162\151\x6d", preg_split("\57\x5c\163\52\73\134\163\x2a\57", (string) $this->is_country_blocked)));
        $Kd = $Ik;
        if (empty($jD)) {
            goto ce;
        }
        foreach ($Ik as $j1 => $no) {
            $l4 = isset($no["\156\x61\155\x65"]) ? trim($no["\156\141\x6d\x65"]) : '';
            foreach ($jD as $t2) {
                if (!(strtolower($t2) === strtolower($l4))) {
                    goto ne;
                }
                unset($Kd[$j1]);
                goto kk;
                ne:
                Ee:
            }
            kk:
            JL:
        }
        R7:
        ce:
        $Kd = $Kd ? $Kd : $Ik;
        return $Kd;
        Y2:
        return $Ik;
    }
    public function starts_with($xf, $Cs)
    {
        $B6 = strlen($Cs);
        return substr($xf, 0, $B6) === $Cs;
    }
    public function blocked_numbers($pN, $VG)
    {
        $Ha = explode("\53", $VG);
        $pm = explode("\73", $this->is_country_allowed);
        foreach ($pm as $j1 => $no) {
            if ($this->starts_with($Ha[1], $no)) {
                goto a2;
            }
            goto OE;
            goto Nh;
            a2:
            return $pN;
            Nh:
            OE:
        }
        Es:
        array_push($pN, $VG);
        return $pN;
    }
    public function miniorange_register_selected_country_script()
    {
        wp_register_script("\155\157\163\143\x6f\165\x6e\x74\162\171", MOV_URL . "\141\x64\144\x6f\156\x73\x2f\x63\x6f\165\x6e\x74\x72\x79\143\157\144\x65\57\x69\x6e\143\x6c\x75\x64\x65\163\57\x6a\163\x2f\155\157\x73\x63\x6f\165\x6e\x74\x72\171\56\x6d\151\x6e\56\x6a\163", array("\152\161\165\145\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\x6d\x6f\x73\143\157\x75\x6e\x74\x72\x79", "\155\x6f\163\143\157\165\x6e\164\x72\171\x76\x61\x72", array("\163\151\x74\145\x55\x52\x4c" => wp_ajax_url()));
        wp_enqueue_script("\x6d\157\163\x63\157\x75\156\164\162\x79");
    }
    public function handle_addon_options()
    {
        if (check_admin_referer("\x6d\157\137\141\144\155\151\x6e\137\141\143\x74\x69\157\156\x73")) {
            goto iM;
        }
        return;
        iM:
        $od = MoUtility::mo_sanitize_array($_POST);
        $this->selected_country_type = MoUtility::sanitize_check("\x6d\157\x5f\x63\x75\163\164\157\155\x65\162\137\x76\141\154\x69\x64\141\x74\151\x6f\x6e\x5f\x73\x63\137\164\x79\160\x65", $od);
        $this->is_country_allowed = MoUtility::sanitize_check("\x6d\x6f\x5f\x73\145\154\x65\143\x74\145\x64\137\143\157\x75\x6e\x74\162\x79\x5f\x6e\x75\155\142\145\x72\x73", $od);
        $this->is_country_blocked = MoUtility::sanitize_check("\155\157\x5f\142\x6c\157\x63\153\137\163\145\x6c\145\143\164\x65\x64\137\143\x6f\x75\x6e\x74\162\x79\x5f\x6e\165\155\x62\x65\162\x73", $od);
        if ($this->validate_default_country_settings()) {
            goto u1;
        }
        return;
        u1:
        update_sc_option("\x73\145\154\x65\143\x74\x5f\143\157\165\x6e\x74\x72\171\x5f\164\171\x70\x65", $this->selected_country_type);
        update_sc_option("\x73\145\154\x65\x63\x74\x65\144\137\143\x6f\x75\156\164\x72\x79\137\154\x69\163\164", $this->is_country_allowed);
        update_sc_option("\142\154\157\x63\x6b\137\x73\x65\154\145\143\x74\x65\144\x5f\x63\x6f\x75\156\x74\x72\x79\137\154\151\x73\164", $this->is_country_blocked);
    }
    private function validate_default_country_settings()
    {
        $Wv = '';
        $tX = CountryList::get_default_country_data();
        if (!MoUtility::is_blank($tX) && isset($tX["\156\141\x6d\x65"])) {
            goto uj;
        }
        $zO = CountryList::get_default_countrycode();
        if (MoUtility::is_blank($zO)) {
            goto Jm;
        }
        foreach (CountryList::get_countrycode_list() as $Oh) {
            if (!(isset($Oh["\143\157\165\156\164\162\171\x43\157\x64\x65"]) && $Oh["\x63\x6f\165\x6e\x74\162\x79\103\157\144\145"] === $zO)) {
                goto XV;
            }
            $Wv = isset($Oh["\x6e\141\155\x65"]) ? $Oh["\156\141\x6d\x65"] : '';
            goto in;
            XV:
            Sc:
        }
        in:
        Jm:
        goto XJ;
        uj:
        $Wv = $tX["\x6e\x61\x6d\x65"];
        XJ:
        if (!MoUtility::is_blank($Wv)) {
            goto xv;
        }
        return true;
        xv:
        $ku = MoUtility::is_blank($this->is_country_allowed) ? array() : array_filter(array_map("\164\x72\151\155", explode("\x3b", $this->is_country_allowed)));
        $Xk = MoUtility::is_blank($this->is_country_blocked) ? array() : array_filter(array_map("\164\x72\151\155", explode("\73", $this->is_country_blocked)));
        $Sq = add_query_arg(array("\x70\x61\x67\145" => "\x6f\164\160\x73\x65\164\x74\151\x6e\x67\x73"), admin_url("\141\x64\x6d\151\x6e\x2e\x70\150\x70"));
        if (!($this->selected_country_type === $this->sc_allow_tag && !in_array($Wv, $ku, true))) {
            goto ra;
        }
        $DN = "\74\142\x3e\x44\145\146\x61\x75\154\x74\40\x43\157\165\x6e\x74\162\x79\x3c\57\142\x3e\x3a\x20" . esc_html($Wv) . "\40\x6d\x75\x73\x74\x20\142\x65\40\x69\x6e\143\x6c\x75\x64\145\144\40\x69\x6e\x20\x74\150\145\x20\x3c\x62\76\x53\x65\154\145\143\164\145\x64\40\x43\157\x75\156\164\162\151\x65\163\x3c\x2f\x62\x3e\x20\154\151\x73\164\56\40\x55\160\144\x61\164\145\x20\x69\x74\x20\x69\156\x20\x74\150\x65\x20\74\141\40\150\x72\145\x66\75\42" . esc_url($Sq) . "\x22\x20\x74\x61\x72\x67\145\x74\x3d\x22\x5f\142\x6c\x61\156\x6b\x22\40\143\x6c\x61\x73\x73\x3d\42\146\157\156\164\x2d\x73\145\155\x69\x62\157\154\144\42\x3e\x4f\124\x50\x20\x53\x65\x74\164\151\x6e\x67\163\x3c\x2f\x61\76\40\157\162\40\x63\150\x61\x6e\x67\x65\x20\x79\157\x75\162\40\163\x65\154\x65\x63\x74\x69\157\x6e\56";
        do_action("\x6d\157\137\162\145\x67\x69\x73\x74\x72\x61\164\151\157\156\x5f\x73\150\157\167\x5f\x6d\145\x73\163\x61\147\145", $DN, "\105\x52\122\x4f\x52");
        return false;
        ra:
        if (!($this->selected_country_type === $this->sc_block_tag && in_array($Wv, $Xk, true))) {
            goto lT;
        }
        $DN = "\74\x62\x3e\104\x65\x66\x61\165\154\x74\x20\x43\x6f\x75\156\164\162\171\74\57\142\76\72\40" . esc_html($Wv) . "\x20\x63\x61\x6e\x6e\157\x74\x20\142\x65\40\x61\x64\x64\145\x64\40\164\157\40\164\150\145\x20\x3c\142\x3e\x42\x6c\x6f\143\153\x65\144\40\x43\x6f\165\156\164\x72\x69\145\163\x3c\57\x62\x3e\40\154\x69\x73\164\56\40\x52\x65\x6d\157\166\145\x20\151\x74\40\157\x72\40\143\x68\141\x6e\147\145\x20\164\x68\x65\40\144\145\146\141\165\x6c\164\40\x73\x65\x6c\145\x63\x74\x69\x6f\156\x20\151\x6e\x20\x3c\141\x20\x68\x72\145\x66\75\42" . esc_url($Sq) . "\42\40\164\141\162\147\145\x74\x3d\42\137\142\154\141\156\153\x22\x20\143\154\141\163\x73\75\x22\x66\157\156\164\x2d\163\x65\x6d\151\x62\157\x6c\x64\x22\76\x4f\124\120\40\x53\145\164\164\x69\x6e\147\163\74\x2f\141\76\56";
        do_action("\x6d\x6f\x5f\162\145\147\x69\163\164\162\141\x74\x69\x6f\156\x5f\163\150\x6f\x77\137\x6d\x65\x73\163\x61\x67\145", $DN, "\105\x52\122\117\x52");
        return false;
        lT:
        return true;
    }
    public function get_is_enabled()
    {
        return $this->sc_allow_tag;
    }
    public function get_is_block_country_enabled()
    {
        return $this->sc_block_tag;
    }
    public function get_is_country_allowed()
    {
        return $this->is_country_allowed;
    }
    public function get_is_country_blocked()
    {
        return $this->is_country_blocked;
    }
    public function get_sc_type()
    {
        return $this->selected_country_type;
    }
}
