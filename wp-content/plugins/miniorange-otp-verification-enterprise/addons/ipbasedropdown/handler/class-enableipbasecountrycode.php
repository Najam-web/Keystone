<?php


namespace OTP\Addons\ipbasedropdown\Handler;

if (defined("\x41\x42\x53\120\101\x54\x48")) {
    goto pC;
}
exit;
pC:
use OTP\Addons\ipbasedropdown\Helper\IpBaseCountry;
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoUtility;
use OTP\Helper\MoMessages;
use OTP\Helper\SessionUtils;
use OTP\Helper\CountryList;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use WP_User;
use OTP\MoOTP;
if (class_exists("\x45\156\141\142\x6c\145\x49\160\102\141\163\145\103\157\x75\x6e\x74\x72\171\103\157\x64\145")) {
    goto g0;
}
class EnableIpBaseCountryCode
{
    use Instance;
    private $get_is_ipbase_addon_enabled;
    protected function __construct()
    {
        $this->get_is_ipbase_addon_enabled = get_ipbase_option("\x69\x70\x62\141\163\145\143\157\165\x6e\x74\162\171\137\145\156\x61\x62\154\145");
        if (!$this->get_is_ipbase_addon_enabled) {
            goto lb;
        }
        add_filter("\155\157\x5f\147\x65\x74\x5f\144\145\x66\141\165\154\x74\137\143\x6f\x75\156\164\162\171", array($this, "\x67\145\x74\137\143\157\x75\156\x74\x72\171\137\x63\x6f\x64\x65"), 1, 1);
        lb:
        add_action("\x61\144\x6d\x69\x6e\137\x69\x6e\x69\164", array($this, "\143\x68\145\x63\x6b\137\141\144\144\157\x6e\137\x65\x6e\x61\x62\154\145\144"), 2);
        add_action("\x77\x70\137\145\156\x71\165\x65\165\x65\x5f\163\x63\162\151\x70\164\x73", array($this, "\155\x6f\137\x73\x68\157\167\x5f\144\x72\x6f\x70\x64\157\x77\156"));
    }
    public function mo_show_dropdown()
    {
        if (get_mo_option("\x73\150\157\167\x5f\144\162\x6f\x70\x64\x6f\167\x6e\137\x6f\156\137\146\157\162\x6d")) {
            goto CP;
        }
        return;
        CP:
        $hG = apply_filters("\155\x6f\x5f\160\150\157\156\x65\137\144\x72\x6f\x70\x64\x6f\167\x6e\137\x73\x65\154\x65\143\x74\157\x72", array());
        if (!MoUtility::is_blank($hG)) {
            goto by;
        }
        return;
        by:
        $hG = array_unique($hG);
        wp_register_script("\155\x6f\137\x63\165\x73\164\x6f\155\145\162\x5f\x76\x61\x6c\151\x64\141\x74\x69\x6f\x6e\x5f\144\x72\x6f\160\x64\157\167\156\x5f\x73\x63\162\x69\160\164", MO_DROPDOWN_JS, array("\152\161\165\x65\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\155\157\x5f\x63\x75\163\x74\x6f\x6d\145\162\137\x76\x61\x6c\x69\144\x61\164\151\157\156\x5f\x64\162\157\160\x64\x6f\167\x6e\x5f\163\143\x72\151\x70\164", "\x6d\157\x64\162\x6f\x70\144\x6f\x77\x6e\x76\x61\x72\163", array("\163\x65\154\x65\143\164\x6f\x72" => wp_json_encode($hG), "\144\145\146\141\x75\154\x74\x43\x6f\x75\x6e\x74\162\x79" => $this->get_country_code(), "\157\x6e\x6c\171\x43\x6f\165\156\164\x72\x69\145\163" => CountryList::get_only_country_list()));
        wp_enqueue_script("\155\157\x5f\x63\x75\163\x74\157\x6d\x65\162\x5f\x76\141\154\x69\x64\x61\164\151\x6f\156\x5f\x64\x72\x6f\x70\144\x6f\x77\156\x5f\x73\x63\162\151\160\x74");
    }
    public function get_country_code()
    {
        $yq = $this->get_the_user_ip();
        $v9 = "\150\x74\164\160\x3a\57\57\x69\160\55\141\160\151\x2e\143\157\x6d\x2f\x70\x68\160\x2f" . $yq;
        $Vk = curl_init($v9);
        curl_setopt($Vk, CURLOPT_RETURNTRANSFER, true);
        $v2 = unserialize(curl_exec($Vk));
        curl_close($Vk);
        $sr = isset($v2["\x63\x6f\x75\156\x74\162\171\103\x6f\144\145"]) ? $v2["\x63\x6f\x75\156\x74\162\171\103\157\144\145"] : null;
        return $sr;
    }
    public function get_the_user_ip()
    {
        if (!empty($_SERVER["\110\x54\124\x50\137\x43\x4c\x49\x45\x4e\124\x5f\111\x50"])) {
            goto GL;
        }
        if (!empty($_SERVER["\110\x54\124\120\x5f\x58\x5f\106\x4f\122\127\101\122\104\x45\104\137\106\x4f\x52"])) {
            goto rh;
        }
        $HK = $_SERVER["\x52\x45\115\x4f\124\x45\x5f\101\x44\x44\122"];
        goto cL;
        GL:
        $HK = $_SERVER["\x48\124\124\120\137\103\x4c\x49\105\116\124\137\x49\x50"];
        goto cL;
        rh:
        $HK = $_SERVER["\x48\x54\124\x50\x5f\x58\x5f\x46\117\x52\127\x41\122\x44\105\104\137\106\x4f\122"];
        cL:
        return $HK;
    }
    public function check_addon_enabled()
    {
        if (!(isset($_POST["\157\160\164\151\x6f\x6e"]) && $_POST["\157\x70\x74\x69\x6f\x6e"] == "\x6d\x6f\x5f\151\x70\142\x61\163\145\137\143\x6f\165\x6e\x74\x72\171\143\157\144\145\x5f\x76\141\x6c\x75\145")) {
            goto qE;
        }
        $this->handle_addon_options();
        qE:
    }
    public function handle_addon_options()
    {
        $Q1 = "\155\157\137\x63\x75\163\x74\157\155\145\x72\x5f\x76\x61\154\x69\144\141\164\151\x6f\156\137\151\x70\x62\x61\163\145\x5f\x65\156\141\142\154\x65";
        $this->get_is_ipbase_addon_enabled = MoUtility::sanitize_check($Q1, $_POST);
        update_ipbase_option("\x69\x70\x62\141\163\145\143\x6f\x75\156\164\x72\171\x5f\x65\x6e\141\142\154\145", $this->get_is_ipbase_addon_enabled);
    }
    public function get_is_ip_base_addon_enabled()
    {
        return $this->get_is_ipbase_addon_enabled;
    }
}
g0:
