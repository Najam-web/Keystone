<?php


namespace OTP\Notifications\UmSMSNotification\Helper;

if (defined("\101\102\123\120\101\124\110")) {
    goto Zdh;
}
exit;
Zdh:
use OTP\Helper\MoUtility;
use OTP\Objects\BaseMessages;
use OTP\Traits\Instance;
if (class_exists("\125\x6c\164\151\155\141\164\x65\115\x65\155\x62\145\162\x53\x4d\123\116\157\164\x69\x66\151\x63\x61\164\x69\157\x6e\115\145\163\163\141\147\145\x73")) {
    goto Dgq;
}
final class UltimateMemberSMSNotificationMessages extends BaseMessages
{
    use Instance;
    public function __construct()
    {
        define("\x4d\117\137\x55\115\137\x41\x44\104\117\116\x5f\115\x45\123\123\101\107\x45\x53", maybe_serialize(array(self::NEW_UM_CUSTOMER_NOTIF_HEADER => mo_("\116\105\x57\40\x41\103\x43\117\125\116\x54\40\x4e\117\124\x49\106\x49\103\x41\124\x49\x4f\x4e"), self::NEW_UM_CUSTOMER_NOTIF_BODY => mo_("\103\x75\x73\164\157\x6d\x65\162\163\40\141\162\x65\40\163\145\x6e\x74\x20\x61\40\x6e\x65\167\x20\x61\143\143\157\165\156\x74\40\123\115\123\x20\x6e\157\164\x69\x66\151\x63\x61\x74\x69\157\156" . "\40\x77\150\x65\x6e\x20\164\x68\145\x79\x20\x73\x69\x67\156\40\x75\160\40\157\156\x20\164\150\x65\40\163\x69\164\145\56"), self::NEW_UM_CUSTOMER_SMS => mo_("\124\x68\141\156\x6b\163\40\x66\157\x72\x20\x63\162\x65\x61\x74\151\x6e\x67\x20\141\x6e\40\x61\143\143\x6f\x75\x6e\x74\40\x6f\x6e\x20\173\x73\x69\x74\145\55\156\141\x6d\145\175\x2e\x20\x59\157\165\x72\40\165\163\x65\162\x6e\141\x6d\145\40\x69\163\x20\x7b\x75\x73\x65\162\156\141\x6d\145\x7d\40\55\155\x69\156\151\157\x72\141\x6e\x67\145"), self::NEW_UM_CUSTOMER_ADMIN_NOTIF_BODY => mo_("\101\x64\155\x69\x6e\x73\x20\x61\162\x65\40\163\x65\156\164\40\x61\40\x6e\145\x77\40\141\143\143\157\165\156\x74\40\x53\x4d\123\40\x6e\x6f\164\x69\146\x69\x63\141\x74\x69\157\x6e\40\x77\150\x65\156" . "\x20\x61\x20\165\x73\x65\162\40\x73\151\x67\156\x73\x20\165\160\40\x6f\156\40\x74\x68\145\40\x73\151\x74\x65\x2e"), self::NEW_UM_CUSTOMER_ADMIN_SMS => mo_("\116\145\x77\x20\x55\x73\x65\162\x20\x43\162\145\141\164\145\x64\40\157\x6e\40\173\163\x69\x74\145\55\156\x61\155\145\175\x2e\40\x55\x73\145\x72\x6e\141\155\x65\72\x20\173\165\x73\x65\x72\156\x61\x6d\x65\x7d\x20\x2d\x6d\151\156\x69\157\x72\141\156\147\145"))));
    }
    public static function showMessage($bo, $od = array())
    {
        $Pm = '';
        $bo = explode("\40", $bo);
        $JV = maybe_unserialize(MO_UM_ADDON_MESSAGES);
        $js = maybe_unserialize(MO_MESSAGES);
        $JV = array_merge($JV, $js);
        foreach ($bo as $uW) {
            if (!MoUtility::is_blank($uW)) {
                goto aHg;
            }
            return $Pm;
            aHg:
            $SO = $JV[$uW];
            foreach ($od as $j1 => $no) {
                $SO = str_replace("\173\x7b" . $j1 . "\x7d\x7d", $no, $SO);
                MJb:
            }
            Xh7:
            $Pm .= $SO;
            URV:
        }
        gmZ:
        return $Pm;
    }
}
Dgq:
