<?php


namespace OTP\Addons\passwordresetwc\Helper;

use OTP\Helper\MoUtility;
use OTP\Objects\BaseMessages;
use OTP\Traits\Instance;
final class WCPasswordResetMessages extends BaseMessages
{
    use Instance;
    private function __construct()
    {
        define("\x4d\117\137\127\103\120\x52\137\101\104\x44\117\x4e\x5f\x4d\105\123\x53\x41\107\x45\x53", maybe_serialize(array(self::WCUSERNAME_MISMATCH => mo_("\x55\163\x65\162\156\141\155\x65\x20\x74\150\x61\164\x20\164\150\145\x20\x4f\x54\x50\40\x77\141\163\x20\163\145\x6e\x74\x20\x74\x6f\40\x61\x6e\144\x20\x74\x68\x65\40\165\x73\145\x72\156\141\155\x65\40\x73\165\142\x6d\151\x74\164\x65\144\x20\144\x6f\40\x6e\x6f\164\x20\155\141\x74\143\150"), self::WCUSERNAME_NOT_EXIST => mo_("\127\145\x20\143\x61\x6e\47\x74\x20\146\x69\x6e\x64\x20\141\156\x20\141\143\143\157\x75\x6e\x74\x20\162\145\147\x69\x73\164\145\162\x65\144\x20\x77\x69\164\x68\40\164\150\141\164\40\141\144\x64\x72\x65\x73\163\40\x6f\162\40" . "\x75\x73\x65\162\156\141\x6d\x65\40\157\162\x20\x70\x68\157\156\145\40\x6e\x75\x6d\142\x65\162"), self::WCRESET_LABEL => mo_("\124\157\40\162\145\163\145\x74\x20\171\x6f\x75\162\x20\x70\141\163\163\167\x6f\162\x64\54\40\x70\x6c\145\x61\163\x65\x20\x65\156\164\145\162\x20\171\157\x75\162\x20\x65\155\141\x69\x6c\40\141\x64\144\162\x65\x73\163\x2c\x20\x75\x73\x65\162\x6e\141\x6d\145\40\x6f\x72\40\x70\150\157\156\145\x20\x6e\x75\x6d\x62\x65\x72\40\x62\145\154\157\167"), self::WCRESET_LABEL_OP => mo_("\124\157\x20\162\145\163\145\x74\40\171\157\165\x72\40\x70\x61\x73\163\167\x6f\162\144\54\40\x70\154\145\141\163\145\40\145\x6e\x74\145\x72\x20\x79\157\x75\162\40\x72\x65\147\151\x73\164\145\x72\x65\144\x20\x70\x68\157\x6e\145\x20\156\x75\155\x62\145\162"), self::WCRESET_LABEL_EMAIL_ONLY => mo_("\124\x6f\40\162\145\x73\145\x74\40\x79\x6f\165\x72\x20\x70\x61\x73\x73\167\157\162\x64\54\x20\160\x6c\145\141\x73\145\40\x65\156\x74\145\x72\x20\171\157\x75\x72\40\145\155\141\151\x6c\x20\141\144\144\x72\145\163\163\x20\x6f\x72\x20\165\163\145\x72\156\x61\x6d\x65\x2e"), self::WOO_RESET_ERROR_OTP => mo_("\120\154\145\x61\x73\145\x20\x65\156\x74\145\x72\40\x61\x20\166\x61\x6c\151\x64\40\x50\x68\157\156\145\40\116\x75\x6d\x62\x65\x72\40\x6f\156\154\x79\x2e"), self::WC_RESET_NO_PHONE => mo_("\127\x65\x20\x63\141\x6e\x27\x74\40\x66\151\156\144\40\164\150\x65\x20\160\150\157\156\x65\40\x6e\x75\155\x62\145\x72\40\x61\163\x73\157\x63\151\x61\164\145\x64\40\x77\x69\x74\150\x20\164\x68\x69\163\40\x61\143\x63\x6f\x75\156\164"))));
    }
    public static function showMessage($bo, $od = array())
    {
        $Pm = '';
        $bo = explode("\x20", $bo);
        $JV = maybe_unserialize(MO_WCPR_ADDON_MESSAGES);
        $js = maybe_unserialize(MO_MESSAGES);
        $JV = array_merge($JV, $js);
        foreach ($bo as $uW) {
            if (!MoUtility::is_blank($uW)) {
                goto J_;
            }
            return $Pm;
            J_:
            $SO = $JV[$uW];
            foreach ($od as $j1 => $no) {
                $SO = str_replace("\173\173" . $j1 . "\x7d\175", $no, $SO);
                V4:
            }
            qa:
            $Pm .= $SO;
            ey:
        }
        e6:
        return $Pm;
    }
}
