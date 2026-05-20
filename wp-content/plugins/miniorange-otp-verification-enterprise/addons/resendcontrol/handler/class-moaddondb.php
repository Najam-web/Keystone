<?php


namespace ROC\Handler;

if (defined("\x41\x42\x53\x50\x41\124\x48")) {
    goto Zr;
}
exit;
Zr:
use OTP\Helper\MoPHPSessions;
use ROC\Traits\Instance;
require_once ABSPATH . "\167\160\55\141\144\155\x69\156\57\x69\156\143\x6c\165\x64\145\163\x2f\x75\x70\147\x72\141\x64\x65\56\160\150\160";
if (class_exists("\x4d\x6f\101\x64\144\157\x6e\104\142")) {
    goto Hb;
}
class MoAddonDb
{
    use Instance;
    private $user_limit_table;
    public function __construct()
    {
        global $wpdb;
        if (get_mo_rc_option("\157\164\160\137\143\x6f\156\x74\x72\x6f\154\137\145\156\141\x62\x6c\x65")) {
            goto W2;
        }
        return;
        W2:
        $this->user_limit_table = $wpdb->prefix . "\155\157\137\157\164\x70\137\143\157\x6e\164\162\157\154\137\x64\145\164\141\151\x6c\x73";
        $this->generate_tables();
    }
    public function generate_tables()
    {
        global $wpdb;
        if (!($wpdb->get_var("\163\x68\157\x77\40\x74\141\142\x6c\x65\163\x20\x6c\x69\153\x65\x20\x27{$this->user_limit_table}\47") !== $this->user_limit_table)) {
            goto s2;
        }
        $EF = $this->user_limit_table;
        $kM = "\x43\x52\x45\x41\124\x45\40\x54\x41\102\x4c\105\x20" . $EF . "\x20\50\15\xa\11\x9\x9\x9\140\x69\144\x60\40\x62\x69\x67\151\x6e\164\x20\116\x4f\124\40\116\125\114\114\40\x61\x75\x74\157\137\151\x6e\143\162\145\155\x65\156\164\x2c\15\xa\11\x9\11\x9\140\165\163\x65\162\x5f\x6e\x61\155\x65\140\40\155\x65\144\151\x75\155\164\145\170\164\40\x4e\x4f\124\x20\116\125\114\114\54\x20\xd\12\11\x9\11\11\x60\x75\x73\145\x72\137\x69\160\140\x20\155\145\x64\151\x75\x6d\164\x65\x78\164\x20\116\117\x54\40\x4e\125\114\114\54\xd\xa\x9\11\11\x9\x60\x75\163\x65\x72\x5f\160\x68\x6f\x6e\x65\140\x20\155\145\144\x69\165\155\x74\145\x78\x74\40\116\117\x54\x20\116\x55\114\114\x2c\xd\12\x9\11\11\11\x60\165\163\x65\162\x5f\145\x6d\141\151\x6c\x60\x20\155\145\x64\151\x75\x6d\x74\x65\170\164\40\116\x4f\124\x20\116\x55\x4c\x4c\x2c\xd\xa\11\x9\x9\x9\x60\x72\145\x73\145\156\144\x5f\141\x74\164\145\155\160\164\163\x60\x20\164\151\x6e\x79\x69\x6e\x74\40\x44\x45\106\x41\x55\114\124\40\x30\54\15\12\11\11\11\11\x60\154\157\x67\151\156\x5f\x6f\x74\x70\137\x61\x74\x74\x65\155\160\164\x73\x60\40\x74\151\156\171\x69\156\164\40\x44\x45\x46\x41\125\x4c\x54\40\x30\x2c\15\12\x9\11\x9\x9\x60\x69\163\137\x62\x6c\157\x63\x6b\145\x64\x60\40\x74\151\156\x79\151\156\164\x20\x44\105\106\101\125\x4c\x54\40\x30\54\xd\xa\11\11\11\x9\140\x62\x6c\157\x63\153\x69\156\x67\x5f\164\x69\x6d\x65\163\x74\x61\x6d\x70\x60\40\155\145\x64\151\x75\155\164\x65\x78\164\x2c\x20\xd\12\11\11\x9\11\125\116\x49\121\125\x45\x20\113\105\131\40\151\x64\x20\50\151\x64\51\x20\51\73";
        dbDelta($kM);
        s2:
    }
    public function insert_user($rC, $yq, $G6 = null, $VG = null)
    {
        global $wpdb;
        $kM = "\x49\x4e\123\105\x52\124\40\x49\116\124\x4f\x20{$this->user_limit_table}\x20\50\165\163\x65\162\137\x6e\141\155\145\x2c\40\165\163\x65\x72\137\x69\160\x2c\165\x73\x65\x72\137\x70\x68\157\156\145\54\x75\x73\x65\162\137\145\155\141\x69\154\54\40\x72\145\x73\145\x6e\x64\137\141\164\164\x65\155\160\x74\x73\x2c\40\154\x6f\x67\151\x6e\x5f\x6f\164\x70\x5f\x61\x74\x74\145\155\160\x74\x73\x2c\x69\163\x5f\142\x6c\x6f\143\x6b\145\x64\51\40\126\x41\114\x55\105\x53\40\50\x27{$rC}\47\x2c\47{$yq}\47\54\47{$VG}\x27\x2c\x20\47{$G6}\47\x2c\40\x30\54\60\x2c\x30\51";
        $cO = $wpdb->query($kM);
        return $cO;
    }
    public function check_if_user_exists($Hf, $G6, $VG, $yq, $CY)
    {
        global $wpdb;
        $ya = "\x65\x6d\141\151\154" === $CY ? $G6 : $VG;
        $kM = "\123\x45\114\x45\x43\x54\40\151\x64\40\x46\122\x4f\x4d\40{$this->user_limit_table}\x20\x57\x48\x45\122\105\x20\165\x73\145\162\x5f\156\141\155\x65\40\x3d\40\47" . $Hf . "\x27\40\141\x6e\x64\x20\50\165\x73\145\x72\137\145\155\x61\151\154\40\75\x20\x27" . $ya . "\47\x20\157\162\40\165\x73\x65\x72\x5f\160\150\x6f\x6e\x65\75\47" . $ya . "\47\x29\40\141\x6e\x64\40\x75\x73\145\162\137\x69\x70\x20\x3d\x20\47" . $yq . "\x27";
        $Cx = $wpdb->get_var($kM);
        return $Cx;
    }
    public function check_otp_resend_attempts($aG)
    {
        global $wpdb;
        $kM = "\x53\105\114\x45\103\124\x20\x72\x65\x73\145\x6e\x64\x5f\141\x74\x74\145\155\160\164\163\40\x46\122\117\x4d\x20\40{$this->user_limit_table}\40\x57\x48\105\x52\x45\40\x69\x64\40\x3d\40\47" . $aG . "\x27";
        $U8 = $wpdb->get_var($kM);
        return $U8;
    }
    public function update_attempt($aG, $U8)
    {
        global $wpdb;
        $kM = "\x55\120\104\101\x54\105\x20" . $this->user_limit_table . "\x20\x53\105\124\x20\162\x65\x73\x65\156\144\x5f\x61\x74\164\145\x6d\x70\x74\x73\40\75\x20\x27" . $U8 . "\47\40\167\150\145\162\145\x20\151\144\x3d\40\x27" . $aG . "\x27";
        $wpdb->query($kM);
    }
    public function mo_block_unblock_user($aG, $Gk, $Mm)
    {
        global $wpdb;
        $kM = "\x55\120\104\101\124\x45\x20" . $this->user_limit_table . "\40\123\x45\x54\x20\151\x73\137\142\154\157\x63\153\145\x64\x20\75\40" . $Gk . "\40\54\x20\x62\x6c\x6f\x63\x6b\x69\x6e\147\x5f\x74\x69\155\145\x73\164\x61\x6d\160\x20\75\40\x27" . $Mm . "\x27\40\x57\110\105\x52\x45\x20\151\144\x20\x3d\40\47" . $aG . "\x27";
        $wpdb->query($kM);
    }
    public function mo_unblock_user($aG, $Gk, $Mm)
    {
        global $wpdb;
        $kM = "\104\x45\x4c\105\x54\105\40\106\122\x4f\115\x20" . $this->user_limit_table . "\40\127\x48\x45\122\x45\40\x69\x64\40\x3d\x20\x27" . $aG . "\x27";
        $wpdb->query($kM);
    }
    public function is_blocked($aG)
    {
        global $wpdb;
        $kM = "\x53\105\114\105\x43\x54\40\x69\163\x5f\142\154\x6f\143\x6b\145\144\x20\106\122\x4f\x4d\40\40{$this->user_limit_table}\x20\x57\110\x45\122\x45\x20\151\x64\x20\x3d\40\47" . $aG . "\47";
        $Gk = $wpdb->get_var($kM);
        return $Gk;
    }
    public function mo_check_time_and_update_user($aG)
    {
        global $wpdb;
        $kM = "\x53\x45\114\x45\103\124\x20\x62\154\x6f\x63\x6b\x69\156\147\x5f\x74\x69\x6d\145\x73\164\141\x6d\160\40\x46\x52\117\115\x20{$this->user_limit_table}\40\x57\110\105\x52\105\x20\151\x64\40\x3d\40\x27" . $aG . "\x27";
        $ia = $wpdb->get_var($kM);
        return $ia;
    }
}
Hb:
