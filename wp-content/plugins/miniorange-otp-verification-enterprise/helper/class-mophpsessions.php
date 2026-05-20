<?php


namespace OTP\Helper;

use OTP\Objects\IMoSessions;
if (defined("\x41\102\x53\120\x41\x54\x48")) {
    goto SmU;
}
exit;
SmU:
if (class_exists("\115\x6f\120\x48\x50\x53\x65\x73\163\x69\x6f\x6e\163")) {
    goto jlo;
}
class MoPHPSessions implements IMoSessions
{
    public static function add_session_var($j1, $eP)
    {
        if (!empty($j1)) {
            goto aSd;
        }
        return;
        aSd:
        switch (MOV_SESSION_TYPE) {
            case "\103\117\117\113\x49\x45":
                setcookie($j1, maybe_serialize($eP));
                goto kxh;
            case "\x53\105\x53\x53\x49\x4f\x4e":
                self::check_session();
                $_SESSION[$j1] = maybe_serialize($eP);
                goto kxh;
            case "\103\x41\103\x48\105":
                if (wp_cache_add($j1, maybe_serialize($eP))) {
                    goto lIV;
                }
                wp_cache_replace($j1, maybe_serialize($eP));
                lIV:
                goto kxh;
            case "\x54\x52\101\116\123\x49\x45\116\124":
                if (!isset($_COOKIE["\x74\162\141\156\x73\x69\x65\x6e\x74\137\x6b\x65\x79"])) {
                    goto A7Z;
                }
                $Af = sanitize_text_field(wp_unslash($_COOKIE["\164\x72\x61\156\163\151\x65\156\164\137\x6b\145\x79"]));
                goto lgk;
                A7Z:
                if (!wp_cache_get("\x74\x72\141\x6e\x73\151\145\156\164\x5f\153\145\x79")) {
                    goto fnY;
                }
                $Af = wp_cache_get("\164\162\141\x6e\x73\151\x65\156\164\137\x6b\x65\x79");
                goto Aki;
                fnY:
                $Af = MoUtility::rand();
                if (!ob_get_contents()) {
                    goto xkJ;
                }
                ob_clean();
                xkJ:
                setcookie("\x74\x72\141\156\x73\x69\x65\156\x74\x5f\153\145\x79", $Af, time() + 12 * HOUR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN);
                wp_cache_add("\x74\162\141\x6e\x73\x69\145\156\x74\137\x6b\x65\x79", $Af);
                Aki:
                lgk:
                set_site_transient($Af . $j1, $eP, 12 * HOUR_IN_SECONDS);
                goto kxh;
        }
        Xoy:
        kxh:
    }
    public static function get_session_var($j1)
    {
        if (!empty($j1)) {
            goto f2s;
        }
        return;
        f2s:
        switch (MOV_SESSION_TYPE) {
            case "\103\x4f\x4f\113\111\105":
                return maybe_unserialize(isset($_COOKIE[$j1]) ? sanitize_text_field(wp_unslash($_COOKIE[$j1])) : null);
            case "\x53\x45\x53\123\111\117\x4e":
                self::check_session();
                return maybe_unserialize(MoUtility::sanitize_check($j1, $_SESSION));
            case "\103\101\103\110\x45":
                return maybe_unserialize(wp_cache_get($j1));
            case "\124\122\x41\x4e\x53\111\105\x4e\x54":
                $Af = isset($_COOKIE["\x74\x72\141\156\x73\151\x65\x6e\x74\137\153\145\x79"]) ? sanitize_text_field(wp_unslash($_COOKIE["\164\x72\141\156\163\x69\145\156\x74\137\x6b\145\x79"])) : wp_cache_get("\164\162\141\x6e\163\151\145\156\x74\137\153\x65\171");
                return get_site_transient($Af . $j1);
        }
        qC9:
        kbW:
    }
    public static function unset_session($j1)
    {
        switch (MOV_SESSION_TYPE) {
            case "\x43\117\117\x4b\111\x45":
                unset($_COOKIE[$j1]);
                setcookie($j1, '', time() - 15 * 60);
                goto dmr;
            case "\123\x45\123\x53\111\x4f\116":
                self::check_session();
                unset($_SESSION[$j1]);
                goto dmr;
            case "\103\101\103\x48\105":
                wp_cache_delete($j1);
                goto dmr;
            case "\124\x52\101\116\x53\x49\105\116\x54":
                $Af = isset($_COOKIE["\x74\x72\x61\156\163\151\x65\156\164\x5f\153\x65\x79"]) ? sanitize_text_field(wp_unslash($_COOKIE["\x74\x72\141\156\x73\151\x65\x6e\x74\137\153\x65\171"])) : wp_cache_get("\164\x72\141\156\163\x69\x65\156\x74\x5f\153\x65\x79");
                if (MoUtility::is_blank($Af)) {
                    goto DA1;
                }
                delete_site_transient($Af . $j1);
                DA1:
                goto dmr;
        }
        THj:
        dmr:
    }
    public static function check_session()
    {
        if (!("\x53\105\123\123\x49\x4f\116" === MOV_SESSION_TYPE)) {
            goto cVf;
        }
        if (!(session_id() === '' || !isset($_SESSION))) {
            goto MbD;
        }
        session_start();
        MbD:
        cVf:
    }
}
jlo:
