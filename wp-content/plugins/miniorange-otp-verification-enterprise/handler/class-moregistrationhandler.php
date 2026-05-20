<?php


namespace OTP\Handler;

if (defined("\x41\102\x53\x50\101\124\110")) {
    goto ji;
}
exit;
ji:
use OTP\Helper\GatewayFunctions;
use OTP\Helper\MoConstants;
use OTP\Helper\MocURLCall;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
use OTP\Objects\BaseActionHandler;
use OTP\Traits\Instance;
use OTP\LicenseLibrary\Mo_License_Service;
if (class_exists("\x4d\x6f\122\x65\x67\151\163\x74\162\x61\x74\151\157\x6e\110\141\156\144\x6c\x65\162")) {
    goto fi;
}
class MoRegistrationHandler extends BaseActionHandler
{
    use Instance;
    protected function __construct()
    {
        parent::__construct();
        $this->nonce = "\x6d\157\137\x72\x65\x67\x5f\x61\143\x74\x69\x6f\156\163";
        add_action("\x61\144\155\x69\x6e\x5f\151\x6e\x69\x74", array($this, "\150\141\x6e\144\x6c\145\x5f\x63\x75\x73\164\x6f\x6d\145\162\137\162\x65\147\x69\163\164\x72\141\164\x69\157\x6e"));
    }
    public function handle_customer_registration()
    {
        if (current_user_can("\155\x61\156\x61\147\x65\x5f\x6f\160\164\151\157\156\x73")) {
            goto pv;
        }
        return;
        pv:
        if (!(!isset($_POST["\137\167\x70\x6e\157\156\143\x65"]) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST["\x5f\x77\160\156\x6f\x6e\x63\x65"])), "\x6d\157\x5f\x72\x65\147\137\141\143\x74\x69\x6f\x6e\x73"))) {
            goto b5;
        }
        return;
        b5:
        if (isset($_POST["\x6f\x70\164\151\157\156"])) {
            goto Jv;
        }
        return;
        Jv:
        $od = MoUtility::mo_sanitize_array($_POST);
        $XJ = $od["\157\160\164\151\157\x6e"];
        switch ($XJ) {
            case "\155\157\x5f\x72\145\x67\151\163\164\x72\141\164\x69\157\156\x5f\x72\x65\147\x69\163\x74\145\162\137\x63\x75\x73\164\x6f\x6d\145\x72":
                $this->mo_register_customer($od);
                goto jD;
            case "\155\x6f\x5f\162\x65\x67\151\x73\164\162\x61\x74\151\157\x6e\x5f\143\x6f\156\x6e\x65\143\164\x5f\166\x65\162\x69\146\x79\137\x63\x75\163\x74\157\155\x65\x72":
                $this->mo_verify_customer($od);
                goto jD;
            case "\x6d\157\x5f\x72\145\147\151\x73\164\162\x61\x74\x69\x6f\156\137\147\x6f\137\x62\x61\143\153":
                $this->mo_revert_back_registration();
                goto jD;
            case "\155\157\x5f\147\157\x5f\x74\157\x5f\x6c\157\x67\x69\156\137\x70\x61\147\x65":
            case "\x72\145\x6d\157\166\145\x5f\x61\143\x63\x6f\165\x6e\164":
                $this->removeAccount();
                goto jD;
            case "\155\157\x5f\x72\x65\147\x69\x73\x74\x72\141\164\x69\157\x6e\x5f\x76\x65\x72\151\146\x79\x5f\x6c\x69\x63\x65\156\163\145":
                $this->vlk($od);
                goto jD;
            case "\163\171\156\143\137\154\x69\x63\x65\x6e\163\x65":
                $this->mo_sync_license();
                goto jD;
        }
        Md:
        jD:
    }
    private function mo_register_customer($post)
    {
        $this->is_valid_request();
        $XZ = sanitize_email($post["\145\155\x61\151\154"]);
        $ye = sanitize_text_field($post["\x70\x68\x6f\x6e\145"]);
        $EU = sanitize_text_field($post["\x63\157\x6d\160\141\x6e\x79"]);
        $b6 = sanitize_text_field($post["\x66\156\141\x6d\145"]);
        $LL = sanitize_text_field($post["\x6c\156\x61\x6d\x65"]);
        $z9 = sanitize_text_field($post["\160\141\x73\x73\x77\157\x72\x64"]);
        $IR = sanitize_text_field($post["\x63\x6f\156\x66\151\162\x6d\120\x61\163\x73\x77\x6f\162\x64"]);
        if (!(strlen($z9) < 6 || strlen($IR) < 6)) {
            goto S_;
        }
        do_action("\x6d\x6f\x5f\x72\145\x67\x69\163\x74\162\x61\x74\x69\x6f\x6e\137\x73\x68\x6f\167\x5f\x6d\145\x73\163\141\x67\145", MoMessages::showMessage(MoMessages::PASS_LENGTH), "\x45\122\x52\117\122");
        return;
        S_:
        if (!($z9 !== $IR)) {
            goto Cl;
        }
        delete_mo_option("\166\145\162\151\x66\x79\x5f\143\165\x73\164\x6f\155\x65\162");
        do_action("\155\x6f\137\162\145\x67\151\163\x74\x72\x61\x74\151\157\156\137\x73\x68\157\x77\137\x6d\x65\163\163\141\147\x65", MoMessages::showMessage(MoMessages::PASS_MISMATCH), "\x45\x52\x52\117\122");
        return;
        Cl:
        if (!(MoUtility::is_blank($XZ) || MoUtility::is_blank($z9) || MoUtility::is_blank($IR))) {
            goto Zs;
        }
        do_action("\155\x6f\x5f\x72\145\x67\x69\x73\164\x72\x61\x74\151\x6f\156\x5f\163\150\157\167\137\x6d\145\163\163\141\147\x65", MoMessages::showMessage(MoMessages::REQUIRED_FIELDS), "\105\122\x52\117\x52");
        return;
        Zs:
        update_mo_option("\143\157\155\160\x61\x6e\x79\137\x6e\141\155\145", $EU);
        update_mo_option("\x61\144\x6d\x69\156\x5f\x70\x68\157\x6e\145", $ye);
        update_mo_option("\146\x69\162\163\x74\137\156\141\155\145", $b6);
        update_mo_option("\154\x61\163\x74\x5f\156\x61\155\x65", $LL);
        update_mo_option("\x61\144\155\x69\x6e\x5f\x65\155\x61\x69\x6c", $XZ);
        update_mo_option("\x61\x64\x6d\151\156\137\x70\141\x73\163\167\x6f\162\x64", $z9);
        $in = json_decode(MocURLCall::check_customer($XZ), true);
        switch ($in["\x73\164\141\164\x75\163"]) {
            case "\x43\125\x53\124\x4f\x4d\105\122\137\116\117\x54\x5f\x46\117\125\116\x44":
                $this->handle_without_ckey_cid_regisgtration($XZ, $EU, $z9, '', $b6, $LL);
                goto Am;
            default:
                $this->mo_get_current_customer($XZ, $z9);
                goto Am;
        }
        H1:
        Am:
    }
    private function handle_without_ckey_cid_regisgtration($XZ, $EU, $z9, $ye, $b6, $LL)
    {
        $n4 = json_decode(MocURLCall::create_customer($XZ, $EU, $z9, $ye, $b6, $LL), true);
        if (strcasecmp($n4["\163\164\x61\x74\165\x73"], "\103\x55\123\124\117\115\105\122\137\x55\x53\x45\x52\x4e\x41\x4d\105\x5f\x41\x4c\x52\x45\101\104\131\x5f\x45\130\111\x53\124\123") === 0 || strcasecmp($n4["\x73\164\141\164\x75\x73"], "\x45\116\x44\x55\123\x45\x52\137\105\115\x41\x49\x4c\137\105\130\x49\123\x54\x53") === 0) {
            goto dI;
        }
        if (strcasecmp($n4["\x73\164\141\x74\165\163"], "\105\115\101\x49\114\x5f\102\x4c\x4f\x43\113\105\104") === 0 && "\145\x72\162\x6f\x72\x2e\145\x6e\164\x65\x72\160\162\x69\163\145\56\145\x6d\x61\151\154" === $n4["\155\x65\x73\163\x61\x67\x65"]) {
            goto Ua;
        }
        if (strcasecmp($n4["\x73\x74\141\164\165\163"], "\x46\101\111\x4c\x45\x44") === 0) {
            goto YF;
        }
        if (strcasecmp($n4["\x73\164\x61\164\165\163"], "\111\x4e\126\x41\x4c\x49\104\x5f\x45\115\x41\111\114") === 0 || strcasecmp($n4["\163\x74\x61\x74\165\163"], "\111\116\126\101\x4c\111\104\137\x45\x4d\101\x49\114\x5f\121\x55\111\103\113\x5f\105\x4d\101\x49\114") === 0) {
            goto E7;
        }
        if (strcasecmp($n4["\163\164\x61\164\165\x73"], "\x54\122\x41\x4e\x53\101\x43\x54\111\117\116\137\114\x49\115\111\x54\137\105\130\103\x45\x45\x44\105\104") === 0) {
            goto pN;
        }
        if (strcasecmp($n4["\x73\164\x61\x74\165\163"], "\x53\x55\x43\103\x45\123\123") === 0) {
            goto y3;
        }
        goto pf;
        dI:
        do_action("\155\157\x5f\x72\145\147\151\163\164\162\x61\x74\x69\157\x6e\x5f\163\x68\157\x77\x5f\x6d\x65\x73\163\x61\x67\145", MoMessages::showMessage(MoMessages::ACCOUNT_EXISTS), "\x45\122\x52\117\x52");
        goto pf;
        Ua:
        do_action("\x6d\x6f\137\162\145\x67\x69\163\x74\x72\141\164\151\x6f\x6e\x5f\x73\150\x6f\x77\137\155\x65\x73\163\141\147\x65", MoMessages::showMessage(MoMessages::ENTERPRIZE_EMAIL), "\x45\x52\x52\x4f\x52");
        goto pf;
        YF:
        do_action("\x6d\157\x5f\x72\145\x67\x69\x73\x74\162\141\164\151\157\x6e\x5f\x73\x68\x6f\x77\x5f\155\x65\x73\x73\141\147\x65", MoMessages::showMessage(MoMessages::REGISTRATION_ERROR), "\x45\122\x52\117\x52");
        goto pf;
        E7:
        do_action("\x6d\157\x5f\x72\x65\147\x69\x73\x74\162\141\164\x69\157\x6e\137\x73\x68\x6f\x77\137\155\145\x73\x73\141\147\145", MoMessages::showMessage(MoMessages::INVALID_EMAIL), "\105\x52\122\x4f\122");
        goto pf;
        pN:
        do_action("\x6d\157\x5f\162\145\x67\x69\163\164\162\x61\x74\151\157\156\x5f\163\x68\157\167\137\x6d\x65\163\163\141\x67\x65", MoMessages::showMessage(MoMessages::UNKNOWN_ERROR), "\105\122\x52\x4f\122");
        goto pf;
        y3:
        $this->save_success_customer_config($n4["\151\144"], $n4["\x61\x70\151\113\x65\171"], $n4["\164\x6f\153\x65\156"], $n4["\x61\x70\160\123\x65\143\162\145\164"]);
        update_mo_option("\162\145\x67\151\163\x74\162\141\164\x69\x6f\156\x5f\x73\164\141\164\165\x73", "\x4d\x4f\x5f\103\x55\123\x54\117\x4d\105\x52\137\126\101\114\111\x44\x41\124\x49\x4f\116\x5f\x52\105\x47\111\x53\x54\122\101\x54\111\x4f\x4e\x5f\x43\x4f\x4d\120\114\x45\124\105");
        do_action("\x6d\x6f\x5f\x72\x65\x67\x69\x73\164\x72\141\x74\151\x6f\156\x5f\163\150\157\167\x5f\155\x65\x73\x73\x61\147\x65", MoMessages::showMessage(MoMessages::REG_COMPLETE), "\123\x55\x43\x43\105\123\x53");
        header("\x4c\157\x63\141\x74\151\x6f\x6e\x3a\x20\x61\x64\x6d\x69\x6e\56\x70\x68\x70\77\160\141\147\x65\x3d\x6f\164\160\x61\x63\143\x6f\x75\156\164");
        pf:
    }
    private function mo_send_otp_token($XZ, $ye, $PR)
    {
        $this->is_valid_request();
        $in = json_decode(MocURLCall::mo_send_otp_token($PR, $XZ, $ye), true);
        if (strcasecmp($in["\163\x74\141\x74\165\x73"], "\123\125\x43\x43\x45\123\x53") === 0) {
            goto JU;
        }
        update_mo_option("\x72\145\x67\x69\x73\x74\x72\x61\164\151\157\156\137\163\164\x61\164\165\x73", "\115\117\137\117\124\120\137\x44\x45\114\111\x56\x45\122\105\104\137\106\x41\x49\x4c\x55\x52\105");
        do_action("\155\157\x5f\162\x65\147\151\163\x74\x72\x61\x74\151\157\156\x5f\x73\x68\157\x77\x5f\155\x65\163\x73\141\x67\145", MoMessages::showMessage(MoMessages::ERR_OTP), "\105\x52\122\x4f\122");
        goto mK;
        JU:
        update_mo_option("\x74\x72\x61\x6e\163\141\x63\x74\x69\157\156\111\x64", $in["\164\x78\111\x64"]);
        update_mo_option("\162\145\x67\x69\x73\x74\162\x61\x74\151\157\x6e\x5f\x73\164\141\164\165\163", "\115\117\x5f\117\x54\120\x5f\104\x45\114\x49\x56\x45\x52\x45\104\x5f\x53\125\103\x43\105\123\x53");
        if ("\105\x4d\101\x49\x4c" === $PR) {
            goto q0;
        }
        do_action("\155\157\x5f\x72\145\x67\x69\163\164\162\141\164\x69\157\x6e\137\x73\x68\x6f\x77\x5f\155\145\163\163\x61\147\145", MoMessages::showMessage(MoMessages::OTP_SENT, array("\155\145\x74\150\157\144" => $ye)), "\x53\x55\103\x43\x45\123\123");
        goto HU;
        q0:
        do_action("\x6d\157\137\162\x65\147\x69\163\x74\162\141\164\151\157\x6e\137\x73\150\157\167\x5f\155\x65\163\x73\x61\x67\145", MoMessages::showMessage(MoMessages::OTP_SENT, array("\155\x65\x74\x68\157\144" => $XZ)), "\123\125\103\103\105\x53\x53");
        HU:
        mK:
    }
    private function mo_get_current_customer($XZ, $z9)
    {
        $in = MocURLCall::get_customer_key($XZ, $z9);
        $n4 = json_decode($in, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            goto XX;
        }
        if (MoMessages::showMessage(MoMessages::INVALID_USER) === $in) {
            goto jw;
        }
        if (MoMessages::showMessage(MoMessages::INVALID_USER) === $in) {
            goto V1;
        }
        update_mo_option("\141\x64\x6d\151\x6e\x5f\145\155\x61\x69\154", $XZ);
        update_mo_option("\166\x65\x72\151\146\171\137\x63\165\x73\x74\x6f\155\145\x72", "\164\x72\165\x65");
        delete_mo_option("\x6e\145\167\137\162\145\147\x69\x73\164\x72\141\164\x69\157\156");
        do_action("\x6d\157\x5f\x72\145\x67\151\x73\164\x72\x61\x74\151\x6f\x6e\137\163\x68\x6f\167\137\x6d\x65\x73\163\x61\x67\145", MoMessages::showMessage(MoMessages::ACCOUNT_EXISTS), "\105\122\122\117\122");
        goto qj;
        XX:
        update_mo_option("\x61\144\x6d\151\156\x5f\x65\x6d\x61\151\x6c", $XZ);
        update_mo_option("\141\x64\x6d\x69\x6e\137\x70\x68\157\156\145", isset($n4["\x70\x68\x6f\x6e\145"]) ? $n4["\x70\x68\x6f\156\145"] : null);
        $this->save_success_customer_config($n4["\x69\x64"], $n4["\x61\160\x69\113\145\171"], $n4["\x74\x6f\153\x65\x6e"], $n4["\x61\160\x70\x53\145\x63\x72\145\164"]);
        MoUtility::handle_mo_check_ln(false, $n4["\151\x64"], $n4["\x61\160\x69\113\145\171"]);
        do_action("\155\x6f\x5f\x72\145\147\x69\163\164\162\x61\x74\x69\x6f\156\137\163\150\157\x77\x5f\155\x65\163\163\141\x67\x65", MoMessages::showMessage(MoMessages::REG_SUCCESS), "\x53\125\x43\x43\x45\123\x53");
        goto qj;
        jw:
        do_action("\155\157\137\162\145\147\x69\x73\x74\x72\141\164\151\x6f\156\x5f\x73\x68\x6f\167\137\x6d\x65\x73\163\141\147\145", $in, "\105\x52\122\x4f\122");
        goto qj;
        V1:
        do_action("\x6d\x6f\137\x72\145\147\151\163\164\162\x61\164\151\157\156\137\x73\150\x6f\167\137\x6d\145\163\163\141\x67\x65", $in, "\x45\122\x52\x4f\122");
        qj:
    }
    private function save_success_customer_config($Cx, $S_, $ZH, $rw)
    {
        update_mo_option("\x61\144\155\x69\156\137\x63\165\163\x74\x6f\155\145\x72\137\153\145\x79", $Cx);
        update_mo_option("\141\x64\155\x69\x6e\137\x61\x70\x69\x5f\x6b\145\x79", $S_);
        update_mo_option("\143\x75\x73\164\157\155\145\x72\x5f\164\157\x6b\x65\156", $ZH);
        update_mo_option("\160\x6c\165\x67\x69\x6e\137\x61\143\x74\x69\x76\141\x74\151\157\x6e\137\144\x61\164\x65", gmdate("\131\55\x6d\55\x64\x20\150\x3a\151\x3a\x73\x61"));
        delete_mo_option("\166\x65\162\x69\146\171\x5f\x63\165\163\x74\x6f\x6d\145\162");
        delete_mo_option("\x6e\x65\x77\x5f\162\145\x67\x69\163\x74\x72\x61\x74\151\x6f\x6e");
        delete_mo_option("\141\x64\x6d\151\x6e\x5f\x70\141\x73\x73\167\x6f\x72\144");
    }
    private function mo_verify_customer($post)
    {
        $this->is_valid_request();
        $XZ = sanitize_email($post["\x65\155\141\151\154"]);
        $z9 = stripslashes($post["\160\x61\x73\163\167\157\x72\144"]);
        if (!(MoUtility::is_blank($XZ) || MoUtility::is_blank($z9))) {
            goto YQ;
        }
        do_action("\x6d\157\x5f\162\x65\147\151\163\x74\162\141\164\x69\x6f\156\137\163\x68\x6f\x77\x5f\x6d\145\163\x73\141\x67\145", MoMessages::showMessage(MoMessages::REQUIRED_FIELDS), "\105\x52\x52\117\122");
        return;
        YQ:
        $this->mo_get_current_customer($XZ, $z9);
    }
    private function mo_revert_back_registration()
    {
        $this->is_valid_request();
        update_mo_option("\162\145\147\151\x73\x74\162\x61\x74\151\x6f\x6e\x5f\163\164\x61\x74\165\163", '');
        delete_mo_option("\156\145\167\x5f\162\145\147\x69\x73\x74\x72\x61\164\151\x6f\156");
        delete_mo_option("\166\x65\162\x69\146\171\137\x63\165\163\164\157\x6d\145\162");
        delete_mo_option("\x61\x64\155\x69\x6e\137\145\155\x61\x69\x6c");
        delete_mo_option("\163\x6d\x73\137\157\164\160\x5f\143\x6f\x75\x6e\164");
        delete_mo_option("\145\x6d\x61\151\x6c\137\x6f\x74\160\x5f\x63\x6f\165\x6e\x74");
        delete_mo_option("\x70\x6c\165\147\x69\x6e\x5f\x61\143\x74\x69\166\x61\164\151\x6f\156\137\x64\x61\x74\145");
    }
    private function removeAccount()
    {
        $this->is_valid_request();
        $this->flush_cache();
        wp_clear_scheduled_hook("\x68\157\x75\x72\154\171\137\x73\x79\156\143");
        delete_mo_option("\164\162\x61\156\163\x61\x63\164\x69\157\x6e\111\x64");
        delete_mo_option("\x61\144\x6d\x69\156\x5f\160\x61\x73\x73\x77\157\x72\144");
        delete_mo_option("\162\145\x67\x69\163\164\162\141\164\x69\x6f\156\x5f\163\x74\x61\x74\x75\x73");
        delete_mo_option("\x61\x64\x6d\151\x6e\x5f\160\x68\x6f\x6e\x65");
        delete_mo_option("\x6e\x65\x77\x5f\162\x65\147\151\x73\164\162\x61\x74\151\157\156");
        delete_mo_option("\x61\144\x6d\x69\156\x5f\143\165\163\164\157\x6d\x65\x72\x5f\153\x65\x79");
        delete_mo_option("\x61\144\155\151\156\x5f\x61\x70\151\x5f\153\x65\x79");
        delete_mo_option("\143\x75\163\164\157\155\145\x72\x5f\164\x6f\153\x65\x6e");
        delete_mo_option("\166\145\x72\x69\146\171\137\143\x75\x73\164\x6f\155\x65\162");
        delete_mo_option("\x6d\x65\x73\163\141\x67\x65");
        delete_mo_option("\x63\x68\x65\x63\153\x5f\154\156");
        delete_mo_option("\x73\x69\164\x65\x5f\145\155\141\x69\154\x5f\x63\x6b\154");
        delete_mo_option("\145\155\141\151\154\137\x76\x65\162\151\146\x69\143\141\164\151\157\156\x5f\154\x6b");
        update_mo_option("\x76\x65\x72\151\146\171\137\143\165\x73\164\x6f\155\145\x72", true);
        delete_mo_option("\160\154\165\x67\x69\156\x5f\x61\143\x74\151\x76\141\164\x69\x6f\156\137\144\x61\164\x65");
    }
    private function flush_cache()
    {
        $p2 = GatewayFunctions::instance();
        $p2->flush_cache();
    }
    private function mo_sync_license()
    {
        if (!class_exists(MoConstants::LICENCE_LIBRARY, false)) {
            goto vx;
        }
        Mo_License_Service::refresh_license_expiry();
        vx:
    }
    private function vlk($post)
    {
        $p2 = GatewayFunctions::instance();
        $p2->vlk($post);
    }
}
fi:
