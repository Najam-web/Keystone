<?php


namespace ROC\Handler;

if (defined("\x41\x42\x53\x50\101\x54\x48")) {
    goto ZG;
}
exit;
ZG:
use ROC\Traits\Instance;
if (class_exists("\125\x74\x69\154\x69\x74\x69\x65\x73")) {
    goto rq;
}
class Utilities
{
    use Instance;
    public function check_attempts($aG)
    {
        $L5 = new MoAddonDb();
        $U8 = $L5->check_otp_resend_attempts($aG);
        return $U8;
    }
    public function mo_update_attempts($aG, $U8)
    {
        $L5 = new MoAddonDb();
        $L5->update_attempt($aG, $U8);
    }
    public function mo_insert_user($rC, $G6, $VG, $yq)
    {
        $L5 = new MoAddonDb();
        $cO = $L5->insert_user($rC, $yq, $G6, $VG);
        return $cO;
    }
    public function mo_block_unblock_user($aG, $Gk, $Mm)
    {
        $L5 = new MoAddonDb();
        $L5->mo_block_unblock_user($aG, $Gk, $Mm);
    }
    public function mo_unblock_user($aG, $Gk, $Mm)
    {
        $L5 = new MoAddonDb();
        $L5->mo_unblock_user($aG, $Gk, $Mm);
    }
    public function is_blocked($aG)
    {
        $L5 = new MoAddonDb();
        $cO = $L5->is_blocked($aG);
        return $cO;
    }
    public function get_client_ipaddress()
    {
        $HK = null;
        if (!empty($_SERVER["\x48\x54\124\120\137\103\x4c\111\x45\116\124\x5f\x49\120"])) {
            goto NZ;
        }
        if (!empty($_SERVER["\x48\124\124\x50\137\130\137\106\x4f\x52\x57\101\x52\x44\105\x44\137\x46\x4f\x52"])) {
            goto cY;
        }
        $HK = isset($_SERVER["\x52\105\115\x4f\124\105\137\x41\104\x44\122"]) ? sanitize_text_field(wp_unslash($_SERVER["\122\105\x4d\117\124\x45\x5f\x41\104\x44\122"])) : '';
        goto Kw;
        NZ:
        $HK = isset($_SERVER["\x48\124\x54\120\137\103\x4c\x49\x45\x4e\x54\x5f\x49\x50"]) ? sanitize_text_field(wp_unslash($_SERVER["\x48\124\124\x50\137\103\x4c\111\105\x4e\124\x5f\x49\120"])) : '';
        goto Kw;
        cY:
        $HK = isset($_SERVER["\x48\x54\124\x50\137\130\x5f\x46\117\x52\x57\x41\122\104\105\x44\x5f\x46\117\122"]) ? sanitize_text_field(wp_unslash($_SERVER["\x48\124\x54\120\137\130\137\106\117\122\127\x41\x52\x44\x45\104\137\x46\117\122"])) : '';
        Kw:
        return $HK;
    }
    public function mo_check_time_and_update_user($aG, $YU, $P6)
    {
        $L5 = new MoAddonDb();
        $xn = $L5->mo_check_time_and_update_user($aG);
        $VP = (int) $xn + (int) $P6 * 60;
        if ($VP < $YU) {
            goto xB;
        }
        return "\x62\154\157\x63\x6b\x65\144";
        goto Qm;
        xB:
        $Gk = 0;
        $this->mo_unblock_user($aG, $Gk, null);
        $this->mo_update_attempts($aG, 0);
        return "\x72\x65\x6e\145\x77";
        Qm:
    }
}
rq:
