<?php


namespace OTP\Helper;

if (defined("\x41\102\123\x50\101\x54\110")) {
    goto tGs;
}
exit;
tGs:
use OTP\Handler\MoActionHandlerHandler;
use OTP\Objects\NotificationSettings;
use OTP\Helper\GatewayType;
use OTP\Helper\MoSMSBackupGateway;
use OTP\Objects\Tabs;
use OTP\Objects\VerificationType;
if (class_exists("\103\x75\x73\164\157\x6d\107\x61\x74\x65\167\141\171")) {
    goto l4X;
}
class CustomGateway
{
    public function __construct()
    {
        $this->nonce = "\155\x6f\x5f\141\144\x6d\x69\x6e\137\x61\x63\x74\151\157\x6e\x73";
        $this->load_hooks();
    }
    protected $application_name;
    private $nonce;
    public function load_hooks()
    {
        add_action("\167\x70\x5f\141\152\141\x78\x5f\x77\141\137\155\151\156\151\x6f\162\141\x6e\x67\145\137\x67\x65\164\137\x74\x65\163\164\x5f\162\x65\x73\x70\x6f\156\x73\145", array($this, "\147\x65\164\137\x67\141\x74\145\167\141\171\137\162\145\x73\x70\x6f\x6e\163\145"));
        add_action("\x77\160\x5f\141\152\x61\170\x5f\x6d\x69\x6e\151\x6f\162\141\x6e\x67\145\x5f\147\x65\164\137\164\x65\163\164\x5f\162\x65\163\160\x6f\156\163\145", array($this, "\x67\x65\x74\x5f\147\x61\164\145\167\141\171\x5f\162\x65\163\x70\157\x6e\x73\145"));
    }
    public function hourly_sync()
    {
        if ($this->ch_xdigit()) {
            goto yVy;
        }
        $this->daoptions();
        yVy:
    }
    public function flush_cache()
    {
        if (MO_TEST_MODE) {
            goto Qjb;
        }
        if ($this->mclv()) {
            goto wwj;
        }
        goto CVJ;
        Qjb:
        delete_mo_option("\163\151\164\145\137\145\x6d\x61\151\154\x5f\x63\x6b\154");
        delete_mo_option("\x65\155\x61\x69\154\x5f\166\145\x72\151\146\x69\x63\141\x74\151\157\156\x5f\154\153");
        goto CVJ;
        wwj:
        $this->mius();
        CVJ:
    }
    public function vlk($post)
    {
        if (!(!isset($_POST["\137\167\160\156\157\156\x63\x65"]) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST["\x5f\167\160\156\x6f\156\x63\145"])), "\155\x6f\x5f\x72\145\147\137\141\143\x74\151\157\156\x73"))) {
            goto Hsw;
        }
        return;
        Hsw:
        if (!MoUtility::is_blank($post["\145\155\x61\x69\x6c\x5f\154\x6b"])) {
            goto rwT;
        }
        do_action("\x6d\x6f\x5f\162\145\x67\x69\163\x74\162\141\x74\x69\157\156\x5f\163\150\x6f\x77\137\x6d\145\163\x73\141\x67\145", MoMessages::showMessage(MoMessages::REQUIRED_FIELDS), MoConstants::ERROR);
        return;
        rwT:
        $XZ = isset($_POST["\145\155\x61\151\x6c\137\x6c\153"]) ? sanitize_text_field(wp_unslash($_POST["\145\155\x61\151\154\137\x6c\x6b"])) : '';
        $vm = trim($XZ);
        $ia = json_decode($this->ccl(), true);
        switch ($ia["\x73\164\141\x74\165\163"]) {
            case "\123\x55\103\x43\105\x53\123":
                $this->vlk_success($vm);
                goto KPf;
            default:
                $this->vlk_fail();
                goto KPf;
        }
        t3W:
        KPf:
    }
    public function mclv()
    {
        $j1 = get_mo_option("\x63\x75\163\164\x6f\x6d\x65\162\137\164\157\x6b\145\x6e");
        $Kc = isset($j1) && !empty($j1) ? AEncryption::decrypt_data(get_mo_option("\163\151\x74\145\137\x65\x6d\x61\151\154\x5f\143\153\154"), $j1) : "\x66\141\154\163\x65";
        $MS = get_mo_option("\x65\x6d\x61\x69\x6c\137\166\145\x72\151\146\151\143\141\164\x69\x6f\156\137\154\x6b");
        $XZ = get_mo_option("\141\x64\155\151\156\137\145\x6d\141\x69\154");
        $n4 = get_mo_option("\141\x64\x6d\151\156\x5f\x63\165\x73\164\157\155\145\162\137\x6b\x65\171");
        $Kc = $Kc && $MS && is_numeric(trim($n4)) && $XZ ? true : false;
        return $Kc;
    }
    public function is_gateway_config()
    {
        if (!get_mo_option("\143\x75\x73\164\157\x6d\x65\x5f\x67\141\164\x65\167\141\171\x5f\164\171\160\x65")) {
            goto l68;
        }
        return true;
        l68:
        return false;
    }
    public function is_mg()
    {
        return false;
    }
    public function get_application_name()
    {
        return $this->application_name;
    }
    private function ch_xdigit()
    {
        if (get_mo_option("\163\151\x74\x65\x5f\x65\155\x61\151\x6c\137\143\153\154")) {
            goto WHo;
        }
        return false;
        WHo:
        $j1 = get_mo_option("\143\x75\x73\164\x6f\155\145\x72\x5f\x74\157\153\x65\x6e");
        return AEncryption::decrypt_data(get_mo_option("\x73\x69\x74\145\x5f\x65\x6d\x61\151\x6c\137\x63\153\x6c"), $j1) === "\x74\x72\x75\145";
    }
    private function daoptions()
    {
        delete_mo_option("\x77\160\137\x64\145\x66\x61\165\154\x74\137\145\x6e\141\142\154\x65");
        delete_mo_option("\167\x63\x5f\x64\145\x66\x61\x75\x6c\x74\137\145\156\141\142\x6c\x65");
        delete_mo_option("\160\x62\137\144\x65\x66\x61\165\154\164\137\145\156\141\x62\154\x65");
        delete_mo_option("\x75\155\x5f\x64\x65\x66\x61\165\154\164\137\x65\156\141\142\154\x65");
        delete_mo_option("\163\151\155\x70\x6c\x72\137\x64\x65\x66\141\x75\x6c\164\137\145\x6e\x61\142\154\x65");
        delete_mo_option("\x65\166\145\x6e\164\x5f\x64\145\146\141\165\154\x74\137\x65\x6e\141\x62\x6c\x65");
        delete_mo_option("\142\x62\x70\137\x64\145\x66\141\x75\x6c\164\137\145\x6e\x61\x62\154\145");
        delete_mo_option("\x63\162\146\137\x64\145\x66\141\165\x6c\x74\x5f\x65\156\141\142\x6c\145");
        delete_mo_option("\x75\165\154\164\162\141\137\x64\145\146\141\x75\x6c\164\137\x65\156\141\142\x6c\145");
        delete_mo_option("\167\143\137\x63\x68\145\x63\x6b\157\x75\164\x5f\145\156\141\x62\154\145");
        delete_mo_option("\x75\160\155\145\x5f\144\x65\146\141\165\154\x74\x5f\x65\x6e\x61\142\154\x65");
        delete_mo_option("\160\151\145\137\144\x65\x66\x61\165\154\164\137\x65\156\x61\142\154\145");
        delete_mo_option("\143\x66\x37\x5f\143\x6f\156\164\x61\143\164\137\x65\x6e\141\142\154\x65");
        delete_mo_option("\x63\x6c\x61\x73\163\x69\146\171\137\145\x6e\x61\x62\154\145");
        delete_mo_option("\x67\146\137\143\x6f\156\164\141\143\164\137\x65\156\141\142\154\145");
        delete_mo_option("\x6e\152\x61\x5f\x65\x6e\x61\x62\154\145");
        delete_mo_option("\156\x69\156\152\x61\137\x66\157\x72\155\137\145\x6e\141\142\154\x65");
        delete_mo_option("\x74\155\x6c\x5f\x65\x6e\141\x62\154\145");
        delete_mo_option("\x75\x6c\x74\151\x70\162\157\x5f\145\x6e\x61\x62\154\145");
        delete_mo_option("\x75\x73\145\162\x70\162\x6f\x5f\144\145\x66\141\x75\x6c\164\x5f\145\x6e\141\x62\154\x65");
        delete_mo_option("\167\x70\137\x6c\157\147\x69\x6e\x5f\x65\x6e\141\x62\x6c\145");
        delete_mo_option("\146\157\162\155\x63\x72\x61\146\164\137\x70\x72\145\x6d\x69\165\x6d\137\145\x6e\x61\142\x6c\x65");
        delete_mo_option("\167\x70\x5f\x6d\145\x6d\142\x65\162\x5f\x72\x65\x67\x5f\x65\x6e\x61\x62\x6c\145");
        delete_mo_option("\147\146\137\157\164\x70\x5f\x65\x6e\141\x62\154\145\x64");
        delete_mo_option("\x77\143\137\x73\157\x63\151\x61\x6c\137\154\x6f\147\151\x6e\137\145\156\x61\x62\x6c\x65");
        delete_mo_option("\146\157\x72\x6d\x63\162\x61\x66\164\137\145\156\x61\x62\x6c\145");
        delete_mo_option("\x6d\x6f\137\x63\165\x73\x74\157\155\x65\162\x5f\x76\x61\x6c\x69\144\141\x74\151\x6f\156\137\141\144\x6d\151\x6e\137\x65\x6d\141\x69\x6c");
        delete_mo_option("\x77\x70\143\x6f\155\x6d\145\156\164\x5f\x65\x6e\x61\142\x6c\145");
        delete_mo_option("\144\157\143\x64\151\162\145\x63\164\x5f\145\156\x61\x62\x6c\145");
        delete_mo_option("\x77\x70\x66\157\x72\155\x5f\145\156\x61\x62\154\145");
        delete_mo_option("\143\162\x66\x5f\x6f\164\x70\x5f\x65\x6e\141\x62\x6c\145\144");
        delete_mo_option("\143\141\x6c\144\x65\162\141\137\145\156\141\142\154\145");
        delete_mo_option("\x66\x6f\x72\155\155\141\153\145\x72\x5f\x65\156\x61\142\x6c\145");
        delete_mo_option("\x75\x6d\x5f\x70\x72\157\146\151\154\x65\x5f\x65\156\141\x62\154\145");
        delete_mo_option("\166\x69\x73\165\x61\x6c\137\x66\x6f\x72\x6d\137\x65\156\141\x62\x6c\145");
        delete_mo_option("\146\x72\155\x5f\146\157\162\155\137\x65\x6e\x61\142\x6c\x65");
        delete_mo_option("\x77\x63\x5f\x62\151\154\154\151\x6e\x67\x5f\145\156\x61\x62\x6c\x65");
        delete_mo_option("\160\154\x75\147\151\156\137\141\143\164\x69\x76\x61\164\151\157\x6e\137\x64\141\x74\145");
    }
    private function vlk_success($vm)
    {
        $in = json_decode($this->vml($vm), true);
        if (isset($in["\x73\164\141\x74\165\163"]) && strcasecmp($in["\163\x74\x61\x74\x75\x73"], "\x53\x55\x43\x43\105\x53\123") === 0) {
            goto iio;
        }
        if (isset($in["\x73\164\x61\164\165\163"]) && strcasecmp($in["\163\x74\141\x74\165\163"], "\106\101\x49\x4c\105\104") === 0) {
            goto RCt;
        }
        do_action("\155\157\x5f\x72\x65\147\151\163\164\162\141\164\x69\x6f\x6e\137\x73\150\157\167\137\x6d\145\163\x73\141\147\145", MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), "\x45\122\122\x4f\122");
        goto rPM;
        iio:
        $j1 = get_mo_option("\143\165\x73\x74\x6f\x6d\x65\162\137\x74\x6f\153\145\x6e");
        update_mo_option("\x65\x6d\x61\151\x6c\x5f\x76\145\x72\151\x66\x69\x63\x61\164\x69\x6f\x6e\137\154\153", AEncryption::encrypt_data($vm, $j1));
        update_mo_option("\x73\x69\x74\145\137\145\155\x61\151\x6c\x5f\143\153\x6c", AEncryption::encrypt_data("\x74\162\165\x65", $j1));
        do_action("\155\x6f\x5f\162\x65\x67\151\163\x74\x72\x61\164\x69\157\x6e\137\x73\x68\x6f\167\137\x6d\145\163\163\x61\147\145", MoMessages::showMessage(MoMessages::VERIFIED_LK), "\x53\125\x43\103\x45\x53\x53");
        goto rPM;
        RCt:
        if (strcasecmp($in["\155\x65\x73\163\x61\x67\x65"], "\x43\x6f\x64\145\x20\150\141\x73\x20\105\170\x70\151\x72\145\x64") === 0) {
            goto dpU;
        }
        do_action("\x6d\x6f\137\162\x65\x67\x69\x73\x74\x72\x61\164\x69\x6f\x6e\x5f\x73\x68\157\167\x5f\x6d\x65\163\163\141\147\x65", MoMessages::showMessage(MoMessages::INVALID_LK), "\x45\x52\x52\x4f\x52");
        goto r5O;
        dpU:
        do_action("\x6d\x6f\137\162\x65\147\151\x73\x74\x72\141\x74\151\157\156\137\x73\150\x6f\167\137\x6d\x65\163\163\141\147\x65", MoMessages::showMessage(MoMessages::LK_IN_USE), "\105\x52\x52\117\x52");
        r5O:
        rPM:
    }
    private function vlk_fail()
    {
        $j1 = get_mo_option("\143\x75\x73\x74\x6f\x6d\x65\162\x5f\x74\x6f\x6b\x65\156");
        update_mo_option("\163\151\164\x65\x5f\145\x6d\141\151\154\137\x63\x6b\x6c", AEncryption::encrypt_data("\x66\x61\x6c\163\x65", $j1));
        do_action("\155\157\137\x72\145\147\x69\x73\164\162\141\164\151\x6f\x6e\x5f\x73\150\157\x77\x5f\155\x65\163\x73\141\147\145", MoMessages::showMessage(MoMessages::NEED_UPGRADE_MSG), "\105\x52\x52\117\x52");
    }
    private function vml($vm)
    {
        $Ij = MoConstants::HOSTNAME . "\57\x6d\157\x61\163\x2f\x61\160\151\x2f\142\141\x63\x6b\x75\x70\x63\157\144\x65\x2f\x76\x65\162\151\x66\171";
        $n4 = get_mo_option("\x61\x64\155\151\x6e\x5f\143\x75\x73\x74\x6f\x6d\145\162\137\153\x65\x79");
        $S_ = get_mo_option("\141\144\x6d\151\156\137\x61\x70\x69\137\153\x65\171");
        $GK = array("\x63\x6f\x64\x65" => $vm, "\143\x75\x73\164\x6f\155\x65\x72\113\145\x79" => $n4, "\141\x64\x64\x69\x74\151\157\x6e\141\x6c\106\151\x65\154\x64\163" => array("\x66\151\x65\x6c\x64\x31" => site_url()));
        $Cu = wp_json_encode($GK);
        $rT = MocURLCall::create_auth_header($n4, $S_);
        $Qg = MocURLCall::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    private function ccl()
    {
        $Ij = MoConstants::HOSTNAME . "\x2f\155\x6f\141\163\x2f\x72\145\163\x74\x2f\x63\x75\163\164\157\x6d\x65\162\x2f\x6c\151\143\145\156\x73\145";
        $n4 = get_mo_option("\141\x64\x6d\151\156\x5f\143\165\x73\164\x6f\x6d\x65\x72\137\x6b\145\171");
        $S_ = get_mo_option("\141\144\155\x69\x6e\x5f\141\160\151\137\153\145\171");
        $GK = array("\x63\x75\x73\x74\x6f\x6d\145\162\111\x64" => $n4, "\x61\160\160\x6c\x69\x63\x61\x74\x69\157\156\x4e\x61\x6d\145" => $this->application_name);
        $Cu = wp_json_encode($GK);
        $rT = MocURLCall::create_auth_header($n4, $S_);
        $Qg = MocURLCall::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    private function mius()
    {
        $Ij = MoConstants::HOSTNAME . "\x2f\x6d\157\x61\163\57\x61\160\x69\x2f\142\x61\x63\x6b\x75\x70\x63\157\x64\x65\57\x75\x70\144\141\164\x65\x73\164\x61\x74\165\163";
        $n4 = get_mo_option("\x61\144\x6d\151\156\137\143\x75\163\x74\157\155\145\x72\x5f\153\x65\171");
        $S_ = get_mo_option("\x61\144\x6d\x69\x6e\137\141\x70\151\x5f\x6b\x65\x79");
        $j1 = get_mo_option("\x63\165\163\164\x6f\x6d\x65\162\x5f\x74\157\153\145\156");
        $vm = AEncryption::decrypt_data(get_mo_option("\145\155\141\151\154\x5f\x76\145\x72\x69\x66\151\x63\x61\x74\x69\157\x6e\x5f\154\153"), $j1);
        $GK = array("\x63\x6f\144\145" => $vm, "\x63\x75\x73\164\157\155\145\162\x4b\145\x79" => $n4);
        $Cu = wp_json_encode($GK);
        $rT = MocURLCall::create_auth_header($n4, $S_);
        $Qg = MocURLCall::call_api($Ij, $Cu, $rT);
        return $Qg;
    }
    public function custom_wp_mail_from_name($Hy)
    {
        return get_mo_option("\143\165\163\164\157\x6d\137\x65\x6d\141\x69\x6c\x5f\146\x72\x6f\x6d\137\156\x61\155\x65") ? get_mo_option("\143\165\x73\x74\157\x6d\137\x65\155\141\x69\x6c\137\146\x72\157\155\137\x6e\x61\x6d\x65") : $Hy;
    }
    public function mo_configure_sms_template($wb)
    {
        $ea = isset($wb["\155\x6f\137\x63\x75\163\164\x6f\x6d\x65\x72\137\166\141\154\151\144\141\x74\x69\157\x6e\x5f\143\165\163\x74\157\155\x5f\x73\x6d\x73\137\x6d\163\147"]) ? sanitize_textarea_field($wb["\x6d\x6f\x5f\143\x75\163\164\157\155\145\x72\x5f\166\x61\154\151\144\141\164\x69\157\x6e\137\143\165\x73\x74\x6f\155\x5f\x73\155\163\137\155\163\147"]) : '';
        if (!("\115\x6f\x47\141\x74\145\167\x61\171" !== get_mo_option("\143\x75\x73\164\157\x6d\x65\x5f\x67\141\x74\145\167\141\171\x5f\x74\171\160\x65"))) {
            goto yrM;
        }
        update_mo_option("\x63\165\163\164\x6f\155\137\163\x6d\163\137\155\163\147", $ea);
        return false;
        yrM:
        $bg = preg_replace("\57\134\163\53\x2f", "\x20", trim($ea));
        $bg = str_replace("\x23\x23\157\164\160\43\43", "\x5f\x5f\117\124\120\x5f\137\120\114\x41\x43\x45\x48\117\114\x44\x45\x52\x5f\x5f", $bg);
        $aQ = !empty($ea) && preg_match("\57\x28\x5b\x21\x40\x23\x24\45\x5e\x26\52\50\51\x2c\56\77\x22\72\173\x7d\174\x3c\76\x5c\57\134\x2d\x5d\x29\50\x3f\x21\x5c\163\51\57", $bg);
        if (!$aQ) {
            goto jB1;
        }
        $bg = preg_replace("\57\x28\x5b\41\100\43\x24\x25\x5e\x26\52\x28\x29\x2c\x2e\x3f\x22\x3a\173\175\174\74\x3e\x5c\57\55\135\x29\x28\77\x21\x5c\163\x7c\44\x29\x2f", "\x24\x31\x20", $bg);
        jB1:
        $bg = str_replace("\x5f\137\117\124\x50\137\x5f\x50\x4c\x41\103\105\x48\117\114\104\105\x52\137\x5f", "\43\43\x6f\164\x70\43\x23", $bg);
        update_mo_option("\143\165\163\164\x6f\155\137\163\155\163\137\155\x73\x67", $bg);
        return $aQ;
    }
    public function mo_configure_gateway($wb)
    {
        if (!isset($wb["\x6d\157\x5f\x63\x75\163\164\x6f\155\145\x72\x5f\x76\141\154\151\144\141\164\151\x6f\x6e\137\x63\x75\x73\x74\157\155\137\x67\141\164\145\167\x61\171\137\164\171\x70\x65"])) {
            goto Tt5;
        }
        update_mo_option("\143\165\163\164\x6f\x6d\x65\137\147\141\x74\145\167\141\x79\x5f\164\x79\x70\145", $wb["\155\157\137\143\165\x73\x74\157\155\x65\162\137\x76\x61\x6c\x69\144\141\164\x69\x6f\x6e\137\x63\165\163\164\157\155\137\x67\141\164\x65\167\141\x79\x5f\164\x79\160\x65"]);
        $lp = GatewayType::instance();
        $lp->save_gateway_details($wb);
        $xE = get_mo_option("\143\165\163\164\157\155\145\x5f\x67\x61\x74\145\x77\x61\x79\x5f\164\171\x70\x65");
        if (!("\x4d\x6f\x47\141\x74\x65\x77\141\x79" === $xE)) {
            goto jXR;
        }
        $ea = get_mo_option("\143\165\x73\164\157\x6d\137\163\x6d\x73\137\155\163\147");
        $bg = trim($ea);
        $bg = str_replace("\43\43\x6f\164\160\x23\x23", "\137\137\117\124\x50\137\x5f\x50\114\101\103\x45\110\x4f\x4c\104\105\122\x5f\137", $bg);
        if (!(!empty($ea) && preg_match("\57\x28\x5b\41\100\x23\x24\x25\x5e\46\x2a\50\51\54\x2e\x3f\42\72\x7b\x7d\174\74\76\x5c\x2f\x5c\55\x5d\51\x28\77\x21\134\163\x29\x2f", $bg))) {
            goto viw;
        }
        $bg = str_replace(PHP_EOL, "\45\60\141", $bg);
        $bg = preg_replace("\x2f\50\133\x21\x40\43\44\x25\x5e\x26\x2a\x28\x29\x2c\56\x3f\x22\x3a\x7b\175\x7c\74\x3e\x5c\57\x2d\x5d\51\x28\x3f\41\x5c\x73\174\44\51\57", "\44\61\x20", $bg);
        $bg = str_replace("\x5f\137\117\124\x50\137\137\x50\x4c\101\103\105\x48\117\x4c\x44\x45\122\137\x5f", "\x23\x23\157\164\x70\43\x23", $bg);
        update_mo_option("\x63\165\163\x74\x6f\155\x5f\x73\155\x73\x5f\155\163\147", $bg);
        do_action("\x6d\157\137\162\145\x67\151\163\x74\162\x61\164\x69\157\x6e\137\x73\x68\x6f\167\x5f\155\145\x73\163\141\x67\145", MoMessages::showMessage(MoMessages::TEMPLATE_GUIDELINE_ALERT), "\123\125\103\x43\105\123\123");
        return;
        viw:
        $bg = str_replace("\137\137\117\x54\120\x5f\137\x50\114\x41\x43\105\x48\117\114\x44\105\122\137\x5f", "\43\x23\157\x74\x70\43\43", $bg);
        update_mo_option("\143\165\163\164\x6f\x6d\x5f\x73\x6d\163\137\155\163\x67", $bg);
        jXR:
        Tt5:
        if (!isset($wb["\155\157\x5f\x63\x75\163\164\157\155\145\x72\137\166\141\154\151\x64\141\164\x69\157\x6e\137\x73\x6d\x74\x70\137\x65\156\x61\x62\x6c\x65\137\164\x79\x70\145"])) {
            goto FIw;
        }
        update_mo_option("\x73\x6d\164\160\x5f\x65\x6e\x61\x62\154\x65\x5f\164\171\160\145", $wb["\x6d\x6f\x5f\x63\x75\x73\164\157\x6d\145\162\137\166\x61\154\151\144\141\x74\x69\157\x6e\137\x73\155\164\x70\137\x65\156\x61\x62\x6c\145\137\164\x79\160\145"]);
        FIw:
    }
    public function mo_configure_email_template($wb)
    {
        $bg = wp_kses(wpautop($wb["\x6d\157\137\143\x75\163\x74\x6f\155\145\x72\x5f\166\141\154\151\144\x61\164\151\157\156\137\x63\165\163\x74\x6f\155\137\145\x6d\141\x69\x6c\x5f\x6d\163\147"]), MoUtility::mo_allow_html_array());
        if ("\155\157\x5f\163\155\164\x70\137\145\x6e\x61\x62\x6c\x65" === get_mo_option("\163\x6d\x74\160\x5f\145\156\141\142\154\x65\x5f\x74\x79\x70\x65")) {
            goto jua;
        }
        update_mo_option("\x63\x75\x73\x74\x6f\x6d\137\x65\155\141\151\154\137\x6d\163\147", $bg);
        goto OYP;
        jua:
        update_mo_option("\x6d\157\137\x73\155\x74\x70\x5f\x63\165\163\164\x6f\x6d\137\145\155\x61\x69\154\x5f\155\x73\x67", $bg);
        OYP:
        update_mo_option("\143\165\163\164\x6f\x6d\137\145\x6d\141\151\154\137\163\x75\x62\152\145\143\x74", sanitize_text_field($wb["\155\x6f\137\143\x75\x73\164\157\x6d\145\162\137\166\141\154\x69\144\x61\164\151\x6f\x6e\137\143\x75\x73\x74\157\x6d\x5f\x65\155\141\x69\154\137\x73\165\142\152\145\x63\x74"]));
        update_mo_option("\x63\x75\x73\164\x6f\x6d\137\x65\x6d\x61\x69\x6c\137\x66\x72\157\155\137\151\144", sanitize_text_field($wb["\155\157\137\143\x75\163\164\x6f\x6d\145\162\137\166\x61\x6c\x69\x64\141\164\x69\157\156\x5f\x63\165\163\x74\157\155\137\x65\x6d\141\x69\154\x5f\x66\x72\157\155\137\151\x64"]));
        update_mo_option("\143\x75\x73\164\x6f\x6d\137\145\x6d\x61\151\154\x5f\146\x72\x6f\155\137\156\x61\155\145", sanitize_text_field($wb["\x6d\x6f\x5f\x63\165\163\x74\x6f\155\x65\x72\x5f\166\141\154\x69\144\141\x74\x69\x6f\x6e\x5f\x63\x75\x73\x74\157\x6d\x5f\x65\155\x61\151\154\137\146\162\157\x6d\x5f\156\141\x6d\145"]));
    }
    public function show_configuration_page($tc)
    {
        $dT = MoActionHandlerHandler::instance();
        $n0 = $dT->get_nonce_value();
        $aj = wp_nonce_field($n0);
        $B3 = mo_("\124\145\163\164\40\x53\115\x53\x20\x47\141\x74\x65\x77\x61\x79\40\x43\x6f\x6e\x66\x69\147\x75\x72\x61\x74\151\x6f\x6e\163");
        $O7 = mo_("\x54\145\x73\164\x20\x43\157\x6e\x66\151\x67\x75\162\141\164\x69\x6f\x6e");
        $Xh = mo_("\x47\141\x74\x65\x77\x61\171\x20\x52\x65\163\160\157\x6e\x73\x65");
        $hR = "\x45\170\x61\155\160\154\x65\x3a\x2d\40\x68\164\164\160\x3a\57\57\x61\x6c\x65\162\x74\163\56\x73\151\156\x66\x69\x6e\151\56\143\x6f\155\57\x61\x70\151\57\167\145\142\62\x73\155\x73\x2e\160\x68\160\165\163\145\x72\x6e\141\x6d\145\x3d\130\x59\132\x26\x70\141\x73\163\x77\x6f\x72\x64\75\x70\x61\x73\x73\167\x6f\x72\144\x26\164\157\75\x23\43\160\150\157\156\145\43\43\46\163\x65\156\144\145\x72\x3d\x73\x65\156\x64\145\x72\151\x64\x26\x6d\145\x73\x73\141\147\x65\75\43\x23\155\x65\163\x73\141\147\x65\43\x23";
        $dx = mo_("\x53\115\123\40\x47\141\164\x65\167\141\x79\x20\x43\x6f\x6e\x66\x69\x67\165\162\141\x74\x69\157\x6e");
        $mG = mo_("\103\101\x4e\x4e\117\124\40\x46\x49\x4e\x44\40\x54\110\105\40\x47\101\x54\105\x57\x41\131\x20\x55\122\x4c\x3f");
        $p3 = mo_("\123\141\x76\145\40\x53\115\123\x20\103\157\156\146\151\147\x75\x72\141\x74\151\x6f\156\x73");
        $Jc = mo_("\123\141\166\145\x20\107\141\164\x65\x77\141\x79\x20\x43\157\156\146\x69\147\x75\x72\141\164\151\x6f\x6e\x73");
        $xE = GatewayType::instance();
        $VH = get_mo_option("\x63\x75\163\x74\x6f\x6d\x5f\x73\155\163\137\147\x61\x74\145\x77\141\171") ? get_mo_option("\143\165\163\164\157\x6d\x5f\163\155\x73\x5f\x67\x61\x74\x65\x77\141\x79") : '';
        $ee = $xE->get_gateway_config_view($tc, $VH);
        $ns = $this->get_gateway_list();
        $jr = get_mo_option("\x63\x75\163\x74\x6f\155\x65\x5f\x67\x61\164\145\167\141\171\x5f\164\x79\160\145") ? get_mo_option("\x63\x75\x73\164\157\155\x65\137\147\141\x74\145\x77\x61\x79\x5f\x74\171\160\145") : "\x4d\x6f\107\x61\x74\145\167\141\x79\x55\x52\x4c";
        $ty = get_mo_option("\x73\x6d\x74\160\137\145\156\141\142\x6c\x65\x5f\164\x79\160\145") === "\155\157\x5f\163\155\x74\x70\x5f\145\x6e\x61\142\154\145" ? "\155\x6f\x5f\x73\x6d\164\160\x5f\x65\156\x61\x62\x6c\145" : "\155\x6f\x5f\x79\157\x75\x72\x5f\x6f\167\156\x5f\163\155\164\160\x5f\145\x6e\141\x62\x6c\x65";
        $Io = $jr === "\115\157\124\167\x69\x6c\151\x6f" ? MoConstants::MO_TWILIO_SETUP_GUIDE : MoConstants::MO_GATEWAY_SETUP_GUIDE;
        require MOV_DIR . "\57\x76\151\145\x77\x73\57\x63\x67\141\x74\x65\167\141\171\163\145\x74\x74\151\x6e\147\x73\56\160\x68\160";
    }
    public function template_configuration_page($tc)
    {
        $dT = MoActionHandlerHandler::instance();
        $n0 = $dT->get_nonce_value();
        $aj = wp_nonce_field($n0);
        $ZP = mo_("\105\155\141\151\x6c\40\x54\x65\155\160\154\141\164\145\x20\x43\x6f\156\146\x69\x67\x75\162\141\164\x69\157\156\x73");
        $aP = mo_("\120\x65\162\163\x6f\x6e\x61\x6c\x69\172\145\40\171\157\165\x72\x20\105\155\141\x69\154\40\x74\145\x6d\x70\154\141\164\145\x20\x61\143\x63\x6f\x72\144\x69\156\x67\x20\x74\x6f\40\171\157\165\162\40\160\x72\x65\146\x65\162\145\x6e\x63\145\163\x20\x61\x6e\144\x20\163\160\x65\x63\151\146\x69\143\40\x6e\x65\x65\144\x73\x2e");
        $kQ = mo_("\x45\156\x74\x65\162\40\171\x6f\x75\162\x20\117\124\120\x20\x45\155\x61\151\154\x20\x53\x75\142\152\x65\143\164");
        $Qu = mo_("\x45\156\164\x65\162\x20\x4e\x61\x6d\145");
        $Fn = mo_("\x45\x6e\x74\x65\162\x20\x65\x6d\x61\x69\x6c\40\x61\x64\144\162\145\x73\163");
        $af = mo_("\106\162\157\155\40\111\x44");
        $tK = mo_("\106\x72\x6f\x6d\x20\116\141\155\145");
        $uY = mo_("\123\165\x62\x6a\x65\143\x74");
        $uC = mo_("\102\157\144\171");
        $Mx = mo_("\123\115\x53\x20\124\x65\x6d\x70\154\x61\x74\145\40\103\x6f\x6e\x66\x69\x67\x75\x72\x61\164\151\x6f\x6e\x73");
        $Rc = mo_("\123\115\x53\40\124\145\155\x70\154\141\164\145");
        $w5 = mo_("\105\156\x74\145\x72\40\117\124\x50\x20\123\x4d\x53\x20\x4d\145\163\163\x61\x67\x65");
        $rI = mo_("\131\x6f\x75\x20\156\145\x65\x64\x20\164\x6f\x20\167\162\x69\164\x65\x20\x23\43\x6f\x74\x70\43\43\x20\x77\x68\x65\162\145\40\x79\157\165\40\x77\x69\163\x68\40\164\157\40\x70\x6c\141\x63\x65\x20\x67\x65\156\145\x72\x61\x74\x65\x64\x20\157\x74\x70\40\151\x6e\x20\x74\150\151\163\40\164\145\155\160\154\x61\164\145\56");
        $ru = mo_("\131\x6f\x75\40\167\151\x6c\154\x20\156\x65\145\144\40\164\x6f\40\160\154\141\143\x65\x20\x79\157\x75\x72\x20\x53\115\x53\x20\x67\141\164\x65\x77\x61\171\x20\125\x52\x4c\x20\x69\x6e\x20\164\150\145\x20\146\x69\145\154\x64\x20\141\142\x6f\166\x65\40\151\156\x20\x6f\x72\x64\145\x72\x20\x74\x6f\40\x62\x65\40\141\142\154\x65\x20\164\x6f\40\x73\x65\156\144\x20\x4f\124\120\163\40\x74\x6f\40\x74\150\145\x20\x75\x73\x65\162\x27\x73\x20\x70\x68\x6f\156\145\x20\74\142\162\57\76" . mo_("\x59\x6f\165\40\x77\x69\154\154\x20\142\x65\x20\141\142\x6c\145\40\164\x6f\40\x67\x65\164\40\x74\x68\151\x73\40\x55\x52\114\40\x66\162\x6f\x6d\x20\x79\x6f\x75\162\x20\123\115\123\x20\147\141\x74\145\167\141\x79\x20\x70\x72\x6f\166\x69\x64\x65\x72\x2e") . '');
        $WJ = mo_("\x49\x66\x20\171\x6f\x75\x20\141\x72\145\x20\150\141\x76\x69\156\x67\40\x74\x72\157\165\x62\x6c\x65\x20\x69\x6e\x20\x66\151\x6e\x64\151\156\147\x20\171\157\165\162\40\147\141\x74\145\167\x61\x79\x20\125\122\114\40\x74\150\145\x6e\x20\171\157\165\40\x64\162\157\x70\x20\x75\163\40\x61\156\xd\12\x9\11\x9\x9\11\x9\11\11\x9\x9\11\x65\155\x61\151\x6c\40\141\x74\40\x3c\141\x20\163\x74\171\x6c\x65\x3d\x27\143\165\162\x73\x6f\x72\72\160\157\151\x6e\164\145\162\x3b\x27\47\x20\157\156\x43\154\x69\x63\153\75\47\157\x74\160\123\165\160\x70\157\162\164\x4f\156\x43\x6c\x69\143\153\x28\x29\73\x27\76\157\164\160\x73\165\160\160\157\x72\164\100\x78\145\143\165\162\x69\146\171\56\x63\x6f\155\x3c\x2f\x61\76\x2e\40\127\145\40\167\151\154\x6c\40\150\145\x6c\160\40\x79\x6f\165\40\x77\151\164\150\40\x74\x68\145\40\163\x65\x74\165\x70\56");
        $ty = get_mo_option("\x73\x6d\164\x70\x5f\145\x6e\141\x62\154\145\137\x74\171\x70\145") === "\155\x6f\x5f\x73\x6d\x74\160\137\145\x6e\141\x62\154\145";
        $ea = get_mo_option("\x63\x75\163\164\x6f\155\x5f\x73\x6d\163\137\155\163\147");
        $ea = $ea ? $ea : MoMessages::showMessage(MoMessages::DEFAULT_SMS_TEMPLATE);
        $ea = mo_($ea);
        $pp = get_mo_option("\x63\x75\163\164\x6f\155\x5f\x65\x6d\141\x69\x6c\137\163\x75\142\152\145\143\x74");
        $pp = $pp ? $pp : MoMessages::showMessage(MoMessages::EMAIL_SUBJECT);
        $K5 = get_mo_option("\x63\165\163\164\x6f\x6d\137\x65\x6d\141\x69\x6c\x5f\146\162\x6f\x6d\137\156\141\x6d\145");
        $K5 = $K5 ? $K5 : get_bloginfo("\156\x61\x6d\145");
        $DC = $ty ? "\162\145\141\144\157\x6e\x6c\171" : '';
        if ($ty) {
            goto xHu;
        }
        $Ss = get_mo_option("\x63\165\163\x74\157\x6d\x5f\145\155\x61\151\x6c\x5f\x66\x72\157\155\x5f\151\144");
        $Ss = $Ss ? $Ss : get_mo_option("\141\x64\x6d\x69\156\137\145\x6d\x61\151\154");
        $x4 = get_mo_option("\x63\x75\x73\x74\157\x6d\137\145\x6d\x61\151\x6c\x5f\155\163\147");
        $in = $x4 ? stripslashes($x4) : MoMessages::showMessage(MoMessages::DEFAULT_EMAIL_TEMPLATE);
        $yE = "\x31\x32\x30\160\x78";
        goto L3s;
        xHu:
        $Ss = "\x6e\157\x2d\x72\145\x70\x6c\171\x40\x78\x65\143\x75\x72\151\x66\171\x2e\143\x6f\155";
        $Yy = get_mo_option("\155\157\137\163\x6d\x74\160\x5f\x63\165\163\x74\157\x6d\137\x65\x6d\141\151\154\x5f\155\x73\x67");
        $in = $Yy ? stripslashes($Yy) : $this->get_mo_email_template_html();
        $yE = '';
        L3s:
        $lT = "\x63\165\163\164\157\155\145\x6d\x61\151\154\x65\x64\x69\x74\157\x72";
        $Og = array("\155\x65\144\x69\x61\x5f\x62\x75\164\164\157\156\163" => false, "\164\x65\170\164\x61\162\145\x61\x5f\x6e\x61\x6d\x65" => "\x6d\x6f\137\143\x75\x73\164\x6f\155\x65\162\137\166\141\x6c\x69\144\141\x74\151\x6f\x6e\x5f\143\x75\x73\164\157\x6d\137\145\155\141\x69\x6c\x5f\155\163\147", "\167\160\x61\165\x74\157\x70" => false, "\x65\x64\x69\x74\x6f\162\137\150\145\151\x67\150\x74" => $yE);
        require MOV_DIR . "\x2f\166\151\x65\167\x73\x2f\x63\164\x65\155\x70\x6c\x61\x74\145\x73\x65\x74\x74\151\x6e\x67\163\56\160\150\160";
    }
    public function get_gateway_list()
    {
        $W0 = '';
        $SJ = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(MOV_DIR . "\x68\x65\154\x70\145\x72\x2f\x67\x61\164\145\x77\141\x79", \RecursiveDirectoryIterator::SKIP_DOTS), \RecursiveIteratorIterator::LEAVES_ONLY);
        foreach ($SJ as $nT) {
            $e9 = $nT->getFilename();
            $zG = "\117\x54\120\x5c\110\x65\x6c\160\145\162\134\x47\x61\x74\145\x77\x61\171\134" . ltrim(str_replace("\56\160\150\x70", '', $e9), "\143\x6c\141\163\163\x2d");
            $p2 = $zG::instance();
            $W0 .= $this->add_option($p2->gateway_name, $p2->gateway_type);
            Svv:
        }
        okI:
        return $W0;
    }
    public function get_gateway_response()
    {
        if (check_ajax_referer($this->nonce, "\163\145\143\x75\162\151\164\x79", false)) {
            goto CWZ;
        }
        return;
        CWZ:
        $od = MoUtility::mo_sanitize_array($_POST);
        $Dj = isset($od["\164\145\163\164\x5f\x63\x6f\x6e\146\151\x67\x5f\156\x75\x6d\142\x65\162"]) ? $od["\x74\145\163\x74\137\143\x6f\156\146\x69\147\x5f\x6e\x75\x6d\x62\145\x72"] : '';
        $QB = isset($od["\141\x63\x74\x69\x6f\156"]) ? $od["\x61\x63\164\151\x6f\156"] : '';
        if (isset($od["\141\143\164\x69\157\156"]) && "\167\141\137\x6d\151\156\151\157\x72\141\156\147\x65\137\147\145\x74\137\x74\145\x73\164\137\162\145\163\x70\157\156\x73\x65" === $QB) {
            goto o2b;
        }
        $AZ = $this->mo_send_otp_token("\x53\x4d\x53", '', $Dj, $od);
        print_r($AZ);
        goto jjf;
        o2b:
        $AZ = $this->mo_send_otp_token(VerificationType::WHATSAPP, '', $Dj, $od);
        print_r($AZ);
        jjf:
        die;
    }
    private function add_option($l4, $CF)
    {
        return "\x3c\157\x70\x74\151\157\156\x20\166\141\x6c\165\145\x3d\42" . $CF . "\x22\x3e" . $l4 . "\74\57\x6f\x70\x74\x69\x6f\156\x3e";
    }
    public function mo_send_otp_token($PR, $XZ, $ye, $od = array())
    {
        if (MO_TEST_MODE) {
            goto Lai;
        }
        $in = $this->send_otp_token($PR, $XZ, $ye, $od);
        return json_decode($in, true);
        goto DsE;
        Lai:
        return array("\x73\x74\141\164\x75\163" => "\x53\x55\x43\x43\105\x53\x53", "\164\x78\x49\144" => MoUtility::rand());
        DsE:
    }
    public function mo_send_notif(NotificationSettings $BS)
    {
        $Qg = $BS->send_sms ? self::send_sms_token($BS->message, $BS->phone_number) : self::send_email_token($BS->message, $BS->to_email, $BS->from_email, $BS->subject);
        return !is_null($Qg) ? wp_json_encode(array("\163\x74\141\164\165\163" => "\123\125\x43\103\105\x53\123")) : wp_json_encode(array("\163\164\141\x74\165\x73" => "\x45\x52\122\117\122"));
    }
    private function send_otp_token($PR, $XZ = null, $ye = null, $od = null)
    {
        $pc = get_mo_option("\157\x74\x70\137\154\145\156\x67\164\150") ? get_mo_option("\x6f\x74\x70\x5f\x6c\x65\156\147\164\x68") : 5;
        $Zb = wp_rand(pow(10, $pc - 1), pow(10, $pc) - 1);
        $Zb = apply_filters("\155\x6f\x5f\141\x6c\160\150\x61\x6e\165\x6d\x65\x72\151\143\x5f\x6f\x74\160\137\146\x69\x6c\x74\145\x72", $Zb);
        $n4 = get_mo_option("\141\x64\155\151\x6e\137\x63\165\163\164\x6f\155\x65\162\137\153\145\171");
        $LX = $n4 . $Zb;
        $Sa = hash("\163\x68\141\x35\61\x32", $LX);
        $QL = get_mo_option("\155\157\137\167\150\x61\164\163\x61\x70\x70\x5f\x65\156\141\x62\154\x65");
        $Nn = get_mo_option("\x6d\x6f\137\x77\150\x61\x74\x73\141\x70\x70\x5f\x74\x79\x70\145");
        $w9 = "\142\165\163\163\x69\156\x65\163\163\137\x77\150\141\164\163\141\160\x70" === $Nn ? get_mo_option("\x6d\157\137\167\x68\141\x74\x73\141\x70\160\x5f\x6f\x74\160\x5f\x65\156\x61\x62\x6c\x65") : true;
        $hs = $QL && $w9;
        if (!(file_exists(MOV_DIR . "\150\145\x6c\160\145\x72" . DIRECTORY_SEPARATOR . "\x63\x6c\x61\163\x73\x2d\x6d\x6f\167\150\x61\164\x73\x61\x70\x70\x2e\x70\150\x70") && $hs && "\x45\115\101\x49\114" !== $PR)) {
            goto Zly;
        }
        $PR = VerificationType::WHATSAPP;
        Zly:
        $Qg = self::http_request($PR, $Zb, $XZ, $ye);
        if ($Qg) {
            goto uBZ;
        }
        if (VerificationType::WHATSAPP === $PR && get_mo_option("\155\157\x5f\x73\155\x73\x5f\x61\163\x5f\x62\x61\143\153\165\160")) {
            goto jiR;
        }
        $in = array("\x73\x74\x61\164\x75\163" => "\x46\x41\111\114\125\x52\x45");
        goto pnC;
        uBZ:
        MoPHPSessions::add_session_var("\155\157\x5f\157\x74\x70\x74\157\x6b\x65\x6e", true);
        MoPHPSessions::add_session_var("\x73\145\156\164\x5f\x6f\156", time());
        $in = array("\163\164\x61\x74\x75\x73" => "\x53\125\x43\x43\105\123\123", "\x74\x78\x49\x64" => $Sa, "\155\x6f\x41\x75\164\150\x54\x79\x70\x65" => $PR);
        goto pnC;
        jiR:
        $Qg = self::http_request("\123\x4d\123", $Zb, $XZ, $ye);
        MoPHPSessions::add_session_var("\x6d\x6f\x5f\x6f\x74\x70\x74\x6f\153\145\156", true);
        MoPHPSessions::add_session_var("\163\145\x6e\164\137\x6f\156", time());
        $in = array("\x73\164\141\x74\x75\163" => "\123\x55\103\x43\x45\x53\123", "\164\x78\x49\x64" => $Sa, "\155\x6f\101\x75\164\x68\x54\x79\x70\145" => $PR);
        pnC:
        $JA = isset($od["\141\x63\164\151\x6f\x6e"]) ? $od["\141\143\164\151\157\156"] : '';
        if (!("\x6d\x69\156\x69\157\162\141\x6e\x67\x65\x5f\147\145\x74\x5f\164\145\x73\164\137\162\x65\163\160\157\x6e\163\x65" === $JA)) {
            goto gQL;
        }
        return wp_json_encode($Qg);
        gQL:
        return wp_json_encode($in);
    }
    private function http_request($PR, $Zb, $XZ = null, $ye = null)
    {
        $Qg = null;
        switch ($PR) {
            case "\x53\115\x53":
                $DN = get_mo_option("\143\x75\163\x74\157\155\x5f\163\x6d\163\x5f\155\163\147") ? mo_(get_mo_option("\x63\165\163\x74\x6f\x6d\137\x73\155\x73\x5f\x6d\163\x67")) : mo_(MoMessages::showMessage(MoMessages::DEFAULT_SMS_TEMPLATE));
                $DN = mo_($DN);
                $DN = str_replace("\43\x23\157\x74\160\x23\x23", $Zb, $DN);
                $Qg = $this->send_sms_token($DN, $ye);
                goto VuX;
            case "\x45\115\x41\111\114":
                if (get_mo_option("\x73\x6d\x74\160\x5f\145\x6e\x61\142\154\145\x5f\164\171\x70\145") === "\x6d\157\x5f\163\x6d\164\160\137\x65\x6e\x61\142\x6c\145") {
                    goto jVg;
                }
                $x4 = get_mo_option("\x63\165\x73\164\x6f\155\x5f\x65\155\x61\151\x6c\x5f\155\x73\x67");
                $DN = $x4 ? stripslashes($x4) : MoMessages::showMessage(MoMessages::DEFAULT_EMAIL_TEMPLATE);
                goto sai;
                jVg:
                $Yy = get_mo_option("\x6d\157\137\x73\x6d\x74\160\x5f\x63\165\163\x74\x6f\x6d\137\x65\x6d\x61\x69\154\x5f\155\163\147");
                $DN = $Yy ? stripslashes($Yy) : $this->get_mo_email_template_html();
                sai:
                $DN = mo_($DN);
                $DN = stripslashes($DN);
                $DN = str_replace("\43\43\157\164\160\43\x23", $Zb, $DN);
                $dP = get_mo_option("\x63\x75\x73\x74\x6f\x6d\x5f\x65\155\x61\x69\154\x5f\x66\x72\x6f\x6d\137\151\144");
                $uY = get_mo_option("\143\165\163\164\x6f\155\137\x65\155\141\x69\154\137\x73\x75\x62\x6a\x65\x63\x74");
                $tK = get_mo_option("\x63\x75\x73\164\x6f\155\x5f\x65\155\x61\x69\x6c\x5f\146\162\157\155\x5f\156\x61\155\x65");
                $Qg = $this->send_email_token($DN, $XZ, $dP, $uY, $tK);
                goto VuX;
            case VerificationType::WHATSAPP:
                $Qg = apply_filters("\x6d\x6f\x5f\x77\x61\x5f\x73\x65\156\x64\137\157\164\x70\137\x74\157\153\x65\156", $PR, $Zb, $XZ, $ye, null);
                goto VuX;
        }
        Ixy:
        VuX:
        return $Qg;
    }
    private function send_sms_token($DN, $ye)
    {
        $p2 = GatewayType::instance();
        $Qg = $p2->send_otp_request($DN, $ye);
        return $p2->handle_gateway_response($Qg, $DN, $ye);
    }
    private function send_email_token($DN, $XZ, $dP = null, $uY = null, $tK = null)
    {
        $dP = !MoUtility::is_blank($dP) ? $dP : MoConstants::FROM_EMAIL;
        $uY = !MoUtility::is_blank($uY) ? $uY : MoMessages::showMessage(MoMessages::EMAIL_SUBJECT);
        $tK = !MoUtility::is_blank($tK) ? $tK : $dP;
        if (get_mo_option("\163\x6d\x74\x70\x5f\x65\x6e\x61\x62\154\x65\x5f\x74\x79\160\145") === "\155\157\137\x73\x6d\x74\x70\x5f\x65\x6e\x61\x62\x6c\145") {
            goto XTe;
        }
        $Wt = "\x46\162\x6f\x6d\x3a" . $tK . "\40\74" . $dP . "\76\40\xa";
        $Wt .= MoConstants::HEADER_CONTENT_TYPE;
        $in = $DN;
        return ini_get("\123\115\124\x50") !== false || ini_get("\163\x6d\164\x70\137\x70\x6f\162\x74") !== false ? wp_mail($XZ, $uY, $in, $Wt) : false;
        goto GOV;
        XTe:
        $in = $this->send_mo_smtp_email_request($DN, $XZ, $dP, $uY, $tK);
        $in = json_decode($in, true);
        if (!(isset($in["\163\164\x61\x74\165\x73"]) && "\123\125\103\103\105\123\x53" === $in["\x73\164\x61\x74\x75\163"])) {
            goto jRP;
        }
        return $in;
        jRP:
        return false;
        GOV:
    }
    private function get_mo_email_template_html()
    {
        $FX = "\x3c\164\141\142\x6c\145\40\x69\x64\x3d\x22\x6d\157\x5f\163\155\x74\x70\x5f\x65\155\141\x69\x6c\x5f\x74\x65\155\x70\154\x61\x74\x65\x22\40\143\x65\154\154\160\x61\x64\144\151\x6e\x67\x3d\x22\62\65\x22\x20\x63\145\154\154\x73\160\141\143\x69\156\x67\75\x22\60\x22\x20\142\157\x72\144\145\162\x3d\42\60\42\40\x73\x74\x79\x6c\145\75\x22\x6d\141\162\x67\x69\156\x3a\60\x70\x78\40\x61\165\x74\x6f\x22\76\74\x74\142\x6f\x64\x79\x3e\x3c\x74\162\x3e\x3c\x74\144\x3e\74\164\141\x62\154\x65\40\143\x65\x6c\x6c\160\x61\x64\144\151\156\x67\x3d\42\x32\64\x22\40\x63\x65\154\x6c\163\160\141\x63\x69\156\x67\75\42\60\42\x20\142\x6f\x72\x64\145\162\75\42\60\42\x20\167\x69\x64\164\x68\75\42\x35\70\x34\x22\x20\x73\x74\171\x6c\145\x3d\42\x6d\141\x72\147\x69\x6e\x3a\60\40\141\x75\x74\x6f\73\x20\155\x61\x78\55\x77\151\x64\164\x68\x3a\65\x38\x34\160\x78\73\40\x62\x61\143\153\147\162\x6f\x75\156\144\x2d\143\157\154\x6f\x72\72\x23\x66\x36\146\64\146\64\x3b\40\x62\x6f\x72\144\x65\x72\72\x31\x70\170\40\163\x6f\154\x69\144\40\43\141\x38\x61\144\x61\144\x22\76\x3c\x74\142\x6f\144\171\x3e\x3c\164\162\x3e\74\x74\x64\x3e\x3c\x69\155\147\x20\x73\162\143\x3d\42\150\x74\164\x70\163\72\57\x2f\x6c\x6f\x67\x69\x6e\x2e\170\x65\x63\x75\162\151\146\x79\x2e\143\157\155\57\x6d\x6f\x61\x73\57\x69\155\x61\x67\x65\x73\57\x78\x65\x63\165\x72\x69\146\x79\55\154\157\147\157\56\160\156\x67\x22\40\141\x6c\164\x3d\42\130\145\143\165\162\151\x66\x79\x20\x4c\157\x67\x6f\42\40\163\x74\x79\154\145\75\x22\x63\157\x6c\x6f\x72\x3a\x23\x35\146\142\63\63\x36\73\40\164\145\x78\x74\55\144\145\x63\x6f\162\x61\x74\151\157\x6e\x3a\156\157\156\145\x3b\x20\x64\151\163\x70\154\141\171\x3a\x62\154\157\143\153\x3b\x20\167\x69\x64\164\150\x3a\141\165\164\157\73\40\x68\145\x69\x67\x68\x74\x3a\x61\x75\164\x6f\73\40\x6d\141\x78\55\x68\x65\x69\x67\x68\164\72\x33\65\160\x78\73\x22\76\x3c\x2f\x74\144\x3e\74\x2f\x74\x72\x3e\74\57\164\142\157\x64\171\76\74\x2f\x74\x61\x62\154\145\x3e\74\164\141\142\154\x65\40\x63\145\x6c\154\x70\x61\x64\x64\x69\156\x67\x3d\42\62\x34\42\x20\143\x65\154\154\x73\160\x61\143\151\x6e\147\x3d\42\60\x22\x20\x62\157\162\x64\x65\x72\x3d\42\60\42\x20\167\151\x64\x74\150\x3d\x22\65\70\x34\42\x20\x73\164\x79\x6c\145\75\x22\142\141\x63\153\147\x72\x6f\165\x6e\x64\72\43\146\146\x66\73\40\142\157\162\144\x65\x72\x3a\x31\x70\x78\x20\163\x6f\154\151\x64\40\x23\x61\x38\141\144\x61\144\x3b\x20\x63\x6f\x6c\157\162\72\43\x34\144\64\x62\x34\x38\x3b\x20\146\x6f\156\164\x2d\x66\141\x6d\151\x6c\171\72\x41\x72\151\141\154\x2c\110\145\154\166\145\164\151\x63\x61\x2c\163\x61\x6e\163\x2d\x73\x65\x72\x69\x66\73\40\146\157\x6e\x74\x2d\163\151\x7a\x65\72\61\63\x70\x78\73\40\154\151\156\145\x2d\150\145\x69\x67\x68\164\x3a\61\x38\160\170\x22\x3e\74\x74\x62\x6f\x64\x79\x3e\x3c\x74\x72\x3e\x3c\164\x64\76\x3c\160\x20\163\x74\171\x6c\145\x3d\42\x6d\141\x72\147\x69\156\55\x74\157\x70\x3a\x30\73\40\x6d\x61\x72\147\151\x6e\55\142\x6f\164\164\157\155\x3a\62\x30\160\170\x3b\x22\x3e\x44\145\x61\x72\x20\x43\x75\x73\x74\157\155\145\x72\54\74\x2f\160\x3e\x3c\160\x20\163\164\x79\154\x65\75\42\x6d\x61\x72\147\151\156\x2d\164\x6f\x70\72\x30\x3b\x20\155\141\x72\147\x69\x6e\55\x62\x6f\x74\x74\157\155\x3a\x31\x30\160\170\x3b\42\76\131\x6f\x75\162\x20\117\156\145\x20\x54\151\155\145\40\120\141\x73\163\143\157\144\145\40\146\x6f\x72\40\143\x6f\x6d\160\154\145\164\x69\x6e\x67\40\x79\157\x75\162\x20\x74\x72\x61\156\163\141\143\x74\151\x6f\x6e\40\74\x62\76\x57\x50\40\117\x54\x50\x20\x56\145\x72\151\x66\x69\143\141\164\x69\x6f\156\40\120\x6c\x75\x67\x69\156\x3c\x2f\x62\76\x20\151\x73\x3a\40\74\142\76\x20\x23\43\x6f\164\x70\x23\43\40\x3c\x2f\x62\x3e\x3c\57\x70\76\x3c\x70\x20\163\164\171\154\145\x3d\42\155\141\x72\x67\151\x6e\x2d\164\x6f\x70\x3a\60\x3b\40\x6d\141\162\147\151\156\x2d\142\157\x74\164\x6f\155\72\61\60\x70\x78\x3b\x22\76\120\x6c\145\x61\x73\145\40\x75\163\145\40\x74\150\151\163\x20\x50\x61\163\163\143\x6f\144\x65\40\164\x6f\40\x63\x6f\x6d\160\154\145\164\145\40\x79\157\165\162\40\164\162\x61\x6e\163\141\143\x74\151\157\156\56\40\104\157\40\156\157\x74\x20\163\x68\x61\162\x65\x20\x74\150\x69\x73\40\120\x61\x73\x73\x63\157\x64\x65\40\x77\151\x74\x68\40\x61\156\x79\157\156\x65\56\74\57\x70\76\x3c\160\40\163\x74\171\154\x65\75\42\155\x61\162\x67\x69\156\55\164\x6f\160\x3a\60\x3b\x20\155\141\162\x67\151\156\x2d\x62\x6f\x74\164\x6f\x6d\72\x31\x35\x70\x78\x3b\42\x3e\124\x68\x61\156\153\40\x79\x6f\x75\x2c\74\x62\x72\76\x6d\x69\156\151\117\x72\x61\x6e\147\x65\x20\124\x65\141\155\x3c\x2f\160\76\x3c\160\40\x73\x74\x79\154\x65\x3d\x22\155\x61\x72\147\x69\x6e\x2d\x74\x6f\x70\72\x30\73\x20\x6d\141\x72\147\151\156\x2d\x62\157\x74\164\x6f\155\72\x30\160\x78\x3b\40\x66\157\156\x74\x2d\x73\x69\172\x65\x3a\61\61\160\x78\73\42\76\x44\x69\x73\x63\154\141\151\155\145\x72\72\40\x54\x68\151\x73\x20\x65\x6d\x61\x69\154\40\141\156\x64\40\x61\156\171\x20\x66\151\154\145\163\x20\164\162\141\x6e\x73\155\x69\x74\x74\x65\x64\x20\167\151\164\150\x20\151\164\40\x61\x72\x65\x20\143\x6f\156\146\x69\144\145\x6e\164\151\141\x6c\x20\x61\x6e\144\40\151\x6e\x74\x65\156\x64\145\x64\40\163\x6f\154\145\154\171\x20\x66\157\162\40\x74\x68\145\40\x75\x73\145\40\157\x66\x20\x74\150\x65\x20\x69\156\x64\151\166\151\x64\x75\141\x6c\x20\x6f\x72\x20\x65\x6e\164\151\164\171\x20\164\157\40\x77\x68\x6f\x6d\40\164\x68\x65\x79\x20\x61\162\145\x20\x61\144\144\x72\x65\163\163\x65\x64\56\74\57\x70\76\x3c\x2f\x74\x64\76\x3c\x2f\164\x72\76\x3c\57\x74\142\157\144\171\76\74\x2f\164\x61\x62\x6c\145\x3e\x3c\57\164\x64\76\x3c\x2f\164\162\76\74\57\x74\142\x6f\144\x79\x3e\74\57\164\x61\142\x6c\145\76";
        return $FX;
    }
    public function send_mo_smtp_email_request($DN, $XZ, $dP, $uY, $tK)
    {
        $Ij = MoConstants::HOSTNAME . "\57\x6d\x6f\x61\x73\x2f\x61\160\151\57\x70\x6c\x75\x67\151\156\57\156\157\x74\151\x66\x79\57\163\x65\x6e\x64";
        $n4 = get_mo_option("\141\x64\x6d\x69\156\x5f\143\165\163\164\x6f\155\x65\x72\137\153\145\x79");
        $S_ = get_mo_option("\x61\x64\x6d\x69\156\137\141\x70\x69\137\x6b\145\171");
        $GK = array("\143\x75\x73\164\x6f\x6d\145\162\x4b\x65\171" => $n4, "\163\145\x6e\x64\x45\x6d\141\x69\x6c" => true, "\163\x65\x6e\x64\x53\115\123" => false, "\x65\155\141\151\154" => array("\143\165\x73\164\157\155\x65\x72\x4b\145\x79" => $n4, "\x66\x72\x6f\155\105\x6d\x61\x69\154" => $dP, "\146\162\157\x6d\x4e\141\x6d\x65" => $tK, "\164\157\105\x6d\141\x69\x6c" => $XZ, "\164\157\116\x61\155\145" => $XZ, "\163\x75\142\152\x65\143\164" => $uY, "\143\x6f\156\x74\145\156\x74" => $DN));
        $Cu = wp_json_encode($GK);
        $rT = MocURLCall::create_auth_header($n4, $S_);
        $Qg = MocURLCall::call_api($Ij, $Cu, $rT);
        MoUtility::mo_update_sms_email_transations($Qg, VerificationType::EMAIL);
        return $Qg;
    }
    public function mo_validate_otp_token($Qw, $AQ, $CY)
    {
        return MO_TEST_MODE ? MO_FAIL_MODE ? array("\163\x74\x61\x74\x75\x73" => '') : array("\163\164\141\164\x75\163" => "\123\x55\103\103\105\123\x53") : $this->validate_otp_token($Qw, $AQ, $CY);
    }
    private function validate_otp_token($Sa, $AQ, $CY)
    {
        $n4 = get_mo_option("\141\144\x6d\x69\x6e\x5f\x63\x75\163\164\x6f\x6d\145\x72\137\x6b\145\171");
        if (MoPHPSessions::get_session_var("\155\157\137\x6f\164\x70\x74\x6f\153\x65\156")) {
            goto wlu;
        }
        $in = array("\163\164\x61\x74\165\163" => MoConstants::FAILURE);
        goto Ry1;
        wlu:
        $cE = $this->check_time_stamp(MoPHPSessions::get_session_var("\x73\x65\x6e\x74\x5f\x6f\156"), time());
        $cE = $this->check_transaction_id($n4, $AQ, $Sa, $cE);
        if ($cE) {
            goto M8c;
        }
        $in = array("\x73\x74\141\164\x75\163" => MoConstants::FAILURE);
        goto T2l;
        M8c:
        $in = array("\163\164\x61\164\x75\163" => MoConstants::SUCCESS);
        MoPHPSessions::unset_session("\x6d\x6f\137\x6f\x74\160\x74\x6f\x6b\145\156");
        T2l:
        Ry1:
        return apply_filters("\155\157\137\155\x61\x73\x74\145\162\x5f\x6f\164\160\137\x66\x69\x6c\x74\x65\x72", $in, $AQ);
    }
    private function check_time_stamp($HO, $pX)
    {
        $mn = get_mo_option("\x6f\164\x70\137\x76\141\x6c\x69\x64\151\x74\x79") ? get_mo_option("\157\x74\x70\137\x76\141\x6c\x69\x64\x69\x74\171") : 5;
        $XQ = round(abs($pX - $HO) / 60, 2);
        return $XQ > $mn ? false : true;
    }
    private function check_transaction_id($n4, $AQ, $Sa, $cE)
    {
        if ($cE) {
            goto yyu;
        }
        return false;
        yyu:
        $LX = $n4 . $AQ;
        $sB = hash("\163\x68\141\x35\x31\x32", $LX);
        return $sB === $Sa;
    }
}
l4X:
