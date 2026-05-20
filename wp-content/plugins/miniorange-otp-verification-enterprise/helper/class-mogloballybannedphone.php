<?php


namespace OTP\Helper;

use OTP\Traits\Instance;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
if (defined("\101\x42\x53\120\101\x54\x48")) {
    goto FNf;
}
exit;
FNf:
if (class_exists("\115\157\107\154\157\x62\x61\x6c\154\171\102\x61\x6e\156\x65\144\x50\150\157\x6e\145")) {
    goto ayV;
}
class MoGloballyBannedPhone
{
    use Instance;
    public function __construct()
    {
        add_filter("\x6d\x6f\x5f\147\154\x6f\142\141\154\154\171\x5f\x62\x61\156\x6e\x65\x64\x5f\x70\x68\x6f\156\145\137\166\151\145\x77", array($this, "\155\x6f\x5f\147\154\x6f\x62\141\x6c\x6c\171\137\142\141\x6e\156\x65\144\x5f\160\150\x6f\156\x65\x5f\166\151\x65\167"), 1, 1);
        add_action("\155\x6f\137\147\154\x6f\142\x61\154\x6c\x79\137\x62\141\x6e\x6e\x65\144\137\x70\x68\x6f\156\145\137\143\x68\145\x63\153", array($this, "\151\x73\137\x67\154\157\x62\x61\x6c\x6c\x79\x5f\x62\141\156\156\x65\x64\137\x70\150\157\156\145"), 1, 4);
        add_filter("\163\x65\x74\137\143\x6c\141\163\163\137\x65\170\151\x73\164\163\x5f\x67\x6c\157\x62\141\154\154\171\x62\x61\x6e\x6e\x65\x64", array($this, "\x73\x65\x74\137\x63\154\x61\163\x73\x5f\x65\x78\x69\163\164\163\x5f\x67\154\157\x62\x61\154\154\171\142\141\156\156\145\x64"), 1, 1);
    }
    public function mo_globally_banned_phone_view($h9)
    {
        $Na = get_mo_option("\x67\154\x6f\x62\141\154\x6c\x79\x5f\x62\x61\156\156\x65\x64\x5f\x70\x68\x6f\156\x65") ? "\143\150\145\143\153\145\x64" : '';
        $h9 = "\xd\xa\11\x9\11\x9\x9\11\11\11\x3c\x64\151\x76\x20\143\x6c\141\163\x73\x3d\x22\x6d\171\55\155\x6f\55\x34\42\x3e\15\12\11\11\x9\11\11\x9\x9\11\x9\x3c\x69\156\x70\165\164\40\x20\x74\x79\x70\145\75\x22\143\150\145\x63\153\142\157\170\x22\xd\xa\x9\x9\x9\11\x9\x9\x9\11\11\x9\11\156\x61\155\145\x3d\x22\155\x6f\x5f\147\x6c\x6f\x62\141\x6c\x6c\171\137\142\x61\156\156\145\144\x5f\x70\150\x6f\x6e\x65\x22\15\12\x9\x9\11\11\11\11\11\11\11\x9\x9\x69\x64\75\x22\x67\154\x6f\142\141\154\154\171\x42\141\x6e\156\145\144\x50\x68\157\156\x65\x22\x20\xd\12\x9\x9\x9\11\11\x9\11\x9\11\11\x9\x76\x61\x6c\165\x65\x3d\42\x31\42\40" . $Na . "\40\57\x3e\xd\12\11\11\x9\11\x9\11\x9\11\x9" . mo_("\102\154\x6f\143\153\x20\107\154\x6f\x62\141\154\x6c\x79\40\x42\141\x6e\x6e\145\144\x20\120\x68\157\156\x65\40\116\x75\x6d\x62\145\162\163") . "\x20\15\12\11\11\11\11\x9\x9\11\11\74\57\x64\151\166\x3e";
        return $h9;
    }
    public function is_globally_banned_phone($ye, $Uf, $CY, $pC)
    {
        if (!empty(get_mo_option("\147\154\x6f\142\x61\154\154\171\x5f\x62\x61\x6e\156\145\x64\x5f\x70\x68\x6f\x6e\x65"))) {
            goto eqQ;
        }
        return;
        eqQ:
        if (!self::block_number_or_not($ye)) {
            goto jpl;
        }
        $DN = str_replace("\43\43\160\150\x6f\x6e\x65\x23\x23", $ye, $this->get_is_globally_blocked_message());
        if ($Uf) {
            goto ByA;
        }
        miniorange_site_otp_validation_form(null, null, null, $DN, $CY, $pC);
        goto Np0;
        ByA:
        wp_send_json(MoUtility::create_json($DN, MoConstants::ERROR_JSON_TYPE));
        Np0:
        jpl:
    }
    private function block_number_or_not($TE)
    {
        $p7 = 1;
        if (!(strlen($TE) > 15)) {
            goto eYZ;
        }
        return true;
        eYZ:
        $qB = substr($TE, 4);
        $kD = str_split($qB);
        if (!(count(array_unique($kD)) <= 2)) {
            goto UaK;
        }
        return true;
        UaK:
        sort($kD, SORT_NUMERIC);
        $e1 = implode($kD);
        if (!($TE === $e1)) {
            goto ABz;
        }
        return true;
        ABz:
        $u5 = strlen($qB);
        $Dv = 0;
        Acs:
        if (!($Dv < $u5)) {
            goto W9r;
        }
        if (!(isset($kD[$Dv]) && isset($kD[$Dv + 1]))) {
            goto Bl8;
        }
        if (!($kD[$Dv] + 1 === $kD[$Dv + 1])) {
            goto d_f;
        }
        $p7++;
        d_f:
        Bl8:
        SRp:
        $Dv++;
        goto Acs;
        W9r:
        if (!($p7 >= $u5 - 1)) {
            goto nl4;
        }
        return true;
        nl4:
        return false;
    }
    private function get_is_globally_blocked_message()
    {
        $Kk = get_mo_option("\147\154\x6f\x62\141\154\154\x79\137\142\141\156\x6e\x65\x64\137\x70\x68\x6f\x6e\145\137\x6d\x65\163\x73\141\x67\x65", "\x6d\157\137\157\164\160\137");
        return $Kk ? $Kk : MoMessages::showMessage(MoMessages::GLOBALLY_INVALID_PHONE_FORMAT);
    }
    public function set_class_exists_globallybanned($zg)
    {
        return true;
    }
}
ayV:
