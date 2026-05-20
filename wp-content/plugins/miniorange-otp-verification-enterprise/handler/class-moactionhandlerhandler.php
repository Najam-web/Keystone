<?php


namespace OTP\Handler;

if (defined("\101\102\x53\x50\x41\x54\x48")) {
    goto Da;
}
exit;
Da:
use OTP\Helper\CountryList;
use OTP\Helper\GatewayFunctions;
use OTP\Helper\MoConstants;
use OTP\Helper\MocURLCall;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
use OTP\Objects\BaseActionHandler;
use OTP\Objects\TabDetails;
use OTP\Objects\Tabs;
use OTP\Traits\Instance;
if (class_exists("\115\157\x41\x63\164\x69\x6f\x6e\110\x61\x6e\144\x6c\145\162\110\141\156\x64\154\145\162")) {
    goto nv;
}
class MoActionHandlerHandler extends BaseActionHandler
{
    use Instance;
    protected function __construct()
    {
        parent::__construct();
        $this->nonce = "\155\157\x5f\x61\144\155\x69\x6e\x5f\x61\x63\x74\x69\x6f\156\x73";
        add_action("\x61\x64\155\151\156\x5f\151\x6e\151\x74", array($this, "\155\x6f\x5f\150\141\156\144\154\145\x5f\141\144\155\x69\156\137\141\143\x74\151\x6f\156\163"), 1);
        add_action("\141\144\155\x69\156\x5f\151\156\151\164", array($this, "\155\157\123\143\150\x65\144\165\x6c\145\124\162\141\156\163\x61\143\x74\151\157\156\x53\171\x6e\x63"), 1);
        add_action("\x61\x64\155\x69\156\x5f\151\x6e\x69\x74", array($this, "\x63\x68\x65\143\153\111\x66\x50\157\160\x75\160\124\145\x6d\x70\154\141\164\x65\101\x72\x65\x53\145\x74"), 1);
        add_filter("\x64\x61\163\150\x62\x6f\x61\162\x64\x5f\147\154\x61\156\x63\145\137\151\164\145\x6d\163", array($this, "\157\x74\160\x5f\x74\162\x61\x6e\x73\x61\x63\x74\x69\x6f\156\163\x5f\147\154\x61\156\143\x65\x5f\143\157\x75\x6e\x74\x65\x72"), 10, 1);
        add_action("\x61\x64\x6d\151\x6e\137\x70\x6f\x73\x74\137\x6d\x69\156\151\x6f\162\x61\x6e\x67\145\x5f\x67\145\x74\x5f\x66\157\x72\x6d\137\x64\x65\x74\x61\x69\x6c\163", array($this, "\x73\150\x6f\x77\x46\x6f\x72\155\x48\124\x4d\x4c\104\x61\164\141"));
        add_action("\x61\144\155\x69\156\137\160\x6f\x73\x74\137\x6d\151\156\x69\157\x72\141\156\147\145\x5f\x67\145\x74\x5f\147\x61\164\x65\167\141\x79\x5f\x63\x6f\156\x66\x69\147", array($this, "\163\150\x6f\167\107\141\164\145\167\x61\x79\x43\157\x6e\146\151\x67"));
        add_action("\x61\x64\155\x69\x6e\137\x6e\157\164\151\x63\145\x73", array($this, "\x73\x68\x6f\167\x4e\x6f\164\151\x63\x65"));
        add_action("\x77\160\x5f\141\152\x61\170\137\x6d\x6f\137\x64\151\x73\x6d\x69\163\x73\137\156\x6f\164\x69\x63\x65", array($this, "\x64\x69\163\155\x69\163\163\x5f\156\157\164\151\x63\145"));
        add_action("\167\x70\137\x61\x6a\141\170\137\155\x6f\137\x64\151\x73\155\x69\x73\x73\137\163\x6d\x73\137\156\x6f\x74\151\x63\x65", array($this, "\x64\x69\x73\155\151\x73\163\137\163\155\x73\x5f\156\x6f\x74\x69\143\145"));
        add_action("\x77\x70\137\141\x6a\141\x78\137\x6d\157\137\x6d\x6f\x64\141\154\x5f\141\143\x74\151\157\x6e", array($this, "\155\157\137\x74\x72\141\x6e\163\x61\x63\164\151\x6f\x6e\x5f\155\x6f\x64\x61\x6c\x5f\x61\143\x74\151\157\x6e"));
        add_action("\167\160\137\x61\152\x61\x78\x5f\x6d\x6f\137\x73\x65\x6c\145\143\x74\x65\x64\137\x63\x6f\x75\156\x74\162\x79\137\x6d\157\x64\141\154\x5f\144\x69\163\x6d\x69\x73\x73", array($this, "\x6d\x6f\x5f\x73\x65\154\145\143\x74\145\x64\137\143\157\x75\x6e\x74\x72\x79\x5f\155\157\144\x61\154\x5f\144\x69\x73\155\x69\x73\163"));
        add_action("\167\x70\x5f\141\x6a\x61\x78\137\x6d\157\137\x74\162\141\x6e\163\141\143\164\x69\x6f\x6e\x5f\154\x6f\x67\163\137\155\x6f\144\141\154\x5f\x64\151\x73\155\151\163\x73", array($this, "\155\x6f\x5f\x74\x72\x61\156\x73\141\143\x74\151\x6f\156\x5f\x6c\x6f\x67\x73\x5f\155\x6f\144\x61\x6c\x5f\x64\x69\163\x6d\x69\x73\x73"));
        add_action("\167\160\137\x61\x6a\141\170\137\x6d\151\x6e\x69\157\162\x61\x6e\x67\145\137\x67\145\x74\137\x6d\145\163\x73\x61\147\145\x5f\166\x61\154\165\145", array($this, "\147\x65\x74\x5f\x6d\145\163\163\x61\147\145\x5f\x76\141\x6c\x75\145"));
    }
    public function showNotice()
    {
        $Tz = admin_url() . "\141\x64\155\151\156\x2e\160\x68\160\77\160\x61\x67\x65\75\155\x6f\x6f\164\160\x70\x72\151\x63\x69\x6e\x67";
        $uU = admin_url() . "\141\144\155\x69\x6e\56\160\x68\160\77\x70\x61\147\145\x3d\141\x64\144\157\x6e";
        $gP = isset($_SERVER["\x51\x55\105\122\x59\137\x53\x54\x52\111\116\107"]) ? sanitize_text_field(wp_unslash($_SERVER["\121\125\105\122\131\137\x53\x54\x52\x49\116\x47"])) : '';
        $UD = admin_url() . "\141\144\x6d\151\x6e\x2e\160\150\160\77" . $gP;
        $zv = get_mo_option("\155\x6f\x5f\x68\x69\x64\x65\x5f\x6e\157\x74\151\143\145");
        if (!("\155\x6f\x5f\x68\151\x64\x65\137\x6e\x6f\x74\151\x63\145" !== $zv)) {
            goto li;
        }
        if (!(!strcmp(MOV_TYPE, "\x45\156\164\x65\x72\x70\x72\151\x73\145\x47\141\x74\145\167\x61\171\127\151\164\x68\101\144\144\157\x6e\163") !== 0 && $UD !== $Tz)) {
            goto A1;
        }
        echo '	<div class="mo_notice updated notice is-dismissible" >
								<p class="text-sm"><img src="' . esc_url( MOV_FEATURES_GRAPHIC ) . '" class="show_mo_icon_form" >' . wp_kses( mo_( '&ensp;<b>We support OTP Verification on 60+ forms, PasswordLess Login, WooCommerce SMS Notifications for Admins, Vendors & Customers, Password Reset via OTP and many more.<br><br>AWS SNS, Twilio Gateway & more gateways supported! Want to know more? Check it out here : <a href=' . esc_url( $Tz ) . ' target="_blank">Plan Details</a>.</b>' ), MoUtility::mo_allow_html_array() ) . '</p>
							</div>';
        A1:
        li:
    }
    public function dismiss_notice()
    {
        if (!current_user_can("\155\x61\156\141\x67\145\137\x6f\160\x74\x69\157\x6e\x73")) {
            goto wo;
        }
        update_mo_option("\x6d\157\x5f\150\x69\x64\145\137\156\157\x74\151\x63\145", "\x6d\x6f\x5f\150\x69\x64\145\x5f\x6e\x6f\164\x69\x63\x65");
        wo:
    }
    public function dismiss_sms_notice()
    {
        if (!current_user_can("\155\x61\156\141\147\x65\x5f\x6f\160\164\x69\x6f\x6e\163")) {
            goto qn;
        }
        update_mo_option("\x6d\157\137\x68\x69\x64\x65\137\163\x6d\x73\137\156\157\x74\151\x63\145", "\x6d\x6f\x5f\150\x69\144\x65\x5f\163\x6d\x73\x5f\156\157\164\151\143\145");
        qn:
    }
    public function mo_handle_admin_actions()
    {
        if (isset($_POST["\157\x70\x74\151\x6f\156"])) {
            goto dK;
        }
        return;
        dK:
        switch ($_POST["\157\x70\164\151\157\x6e"]) {
            case "\155\157\137\x63\165\x73\x74\157\x6d\145\162\x5f\x76\x61\154\x69\x64\141\164\151\157\156\x5f\163\x65\x74\164\151\x6e\x67\x73":
                if (!(!current_user_can("\155\x61\x6e\141\x67\145\x5f\157\160\164\151\157\156\163") || !check_admin_referer($this->nonce))) {
                    goto se;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                se:
                $this->mo_save_settings(MoUtility::mo_sanitize_array($_POST), MoUtility::mo_sanitize_array($_GET));
                goto YL;
            case "\x6d\157\x5f\x63\165\x73\164\157\x6d\145\162\137\166\x61\x6c\151\144\x61\164\151\x6f\x6e\137\155\145\x73\x73\141\147\145\x73":
                if (!(!current_user_can("\x6d\141\x6e\x61\x67\x65\137\157\160\x74\x69\157\156\163") || !check_admin_referer($this->nonce))) {
                    goto Mt;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                Mt:
                $this->mo_handle_custom_messages_form_submit(MoUtility::mo_sanitize_array($_POST));
                goto YL;
            case "\155\157\137\143\165\x73\164\157\155\145\x72\137\x76\x61\154\151\x64\141\x74\x69\157\x6e\137\160\157\x70\165\160\137\143\x68\141\x6e\147\x65":
                if (!(!current_user_can("\155\141\x6e\141\x67\x65\137\x6f\x70\x74\151\x6f\x6e\163") || !check_admin_referer($this->nonce))) {
                    goto fG;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                fG:
                $this->mo_popup_change(MoUtility::mo_sanitize_array($_POST));
                goto YL;
            case "\x6d\157\x5f\166\x61\154\151\144\141\164\x69\x6f\156\x5f\143\x6f\x6e\x74\x61\x63\164\x5f\x75\163\137\x71\165\145\162\171\137\x6f\x70\164\x69\x6f\156":
                if (!(!current_user_can("\x6d\x61\x6e\141\x67\145\137\157\x70\164\x69\157\156\x73") || !check_admin_referer($this->nonce))) {
                    goto Ei;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                Ei:
                $this->mo_validation_support_query(MoUtility::mo_sanitize_array($_POST));
                goto YL;
            case "\x6d\157\x5f\157\164\160\x5f\x65\x78\164\x72\141\137\x73\x65\x74\x74\x69\156\147\x73":
                if (!(!current_user_can("\155\x61\x6e\x61\x67\x65\x5f\x6f\x70\x74\151\157\x6e\163") || !check_admin_referer($this->nonce))) {
                    goto S6;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                S6:
                $this->mo_save_extra_settings($_POST);
                goto YL;
            case "\x6d\157\x5f\157\x74\160\x5f\167\150\x61\x74\163\141\160\x70\137\x73\145\x74\x74\x69\x6e\147\x73":
                if (!(!current_user_can("\155\141\x6e\141\147\145\x5f\157\160\164\151\157\x6e\163") || !check_admin_referer($this->nonce))) {
                    goto FP;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                FP:
                $this->mo_save_whatsapp_settings($_POST);
                goto YL;
            case "\155\157\x5f\147\x65\156\145\x72\x61\x6c\137\163\x65\164\164\x69\x6e\147\x73":
                if (!(!current_user_can("\155\141\156\x61\x67\145\x5f\157\160\x74\151\x6f\156\163") || !check_admin_referer($this->nonce))) {
                    goto tN;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                tN:
                $this->mo_save_general_settings(MoUtility::mo_sanitize_array($_POST));
                goto YL;
            case "\x6d\x6f\137\157\164\160\137\x66\x65\x65\x64\142\141\143\153\x5f\157\160\x74\151\157\x6e":
                if (!(!current_user_can("\x6d\141\x6e\141\147\x65\x5f\x6f\x70\164\151\157\x6e\163") || !check_admin_referer($this->nonce))) {
                    goto wE;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                wE:
                $this->mo_validation_feedback_query(MoUtility::mo_sanitize_array($_POST));
                goto YL;
            case "\x63\x68\145\x63\x6b\137\155\x6f\137\154\x6e":
                if (!(!current_user_can("\155\x61\x6e\141\147\x65\x5f\157\x70\x74\x69\x6f\156\163") || !check_admin_referer($this->nonce))) {
                    goto ip;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                ip:
                $this->mo_check_l();
                goto YL;
            case "\x6d\x6f\x5f\x63\150\145\x63\x6b\x5f\x74\162\x61\x6e\x73\x61\x63\x74\151\x6f\x6e\163":
                if (!(!current_user_can("\155\141\x6e\141\147\x65\x5f\157\x70\x74\151\x6f\x6e\x73") || !check_admin_referer("\155\157\x5f\143\150\145\x63\x6b\137\164\x72\x61\156\x73\x61\x63\164\x69\157\x6e\163\137\x66\x6f\162\155", "\137\x6e\157\156\x63\145"))) {
                    goto ad;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                ad:
                $this->mo_check_transactions();
                goto YL;
            case "\x6d\x6f\137\x63\x75\x73\x74\157\155\x65\x72\137\x76\x61\x6c\151\x64\x61\x74\151\x6f\x6e\137\147\141\x74\145\167\x61\x79\137\143\157\x6e\146\x69\x67\x75\x72\x61\164\151\157\x6e":
                if (!(!current_user_can("\x6d\x61\156\141\x67\x65\137\157\160\x74\x69\x6f\156\163") || !check_admin_referer($this->nonce))) {
                    goto ZR;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                ZR:
                $this->mo_configure_gateway(MoUtility::mo_sanitize_array($_POST));
                goto YL;
            case "\x6d\157\137\143\x75\163\164\157\155\x65\162\137\143\165\x73\164\157\x6d\151\x7a\141\x74\x69\x6f\x6e\x5f\146\157\162\x6d":
                if (!(!current_user_can("\x6d\141\156\x61\147\x65\137\157\x70\x74\x69\157\156\163") || !check_admin_referer($this->nonce))) {
                    goto id;
                }
                wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
                id:
                $this->mo_configure_custom_form(MoUtility::mo_sanitize_array($_POST));
                goto YL;
        }
        bd:
        YL:
    }
    private function mo_configure_custom_form($post)
    {
        $this->is_valid_request();
        update_mo_option("\143\x66\137\x73\165\x62\x6d\x69\x74\137\x69\144", MoUtility::sanitize_check("\143\146\137\x73\165\142\x6d\151\x74\x5f\x69\x64", $post), "\155\157\x5f\157\164\x70\x5f");
        update_mo_option("\x63\146\x5f\x66\x69\145\154\144\x5f\151\144", MoUtility::sanitize_check("\143\146\137\146\151\145\x6c\x64\137\151\x64", $post), "\155\x6f\137\157\x74\160\137");
        update_mo_option("\x63\x66\137\145\156\141\x62\x6c\145\x5f\x74\x79\x70\x65", MoUtility::sanitize_check("\143\146\x5f\145\156\x61\142\x6c\145\x5f\x74\171\x70\x65", $post), "\x6d\157\137\157\164\160\x5f");
        update_mo_option("\x63\146\x5f\142\165\164\164\157\156\137\164\145\170\x74", MoUtility::sanitize_check("\143\146\137\142\x75\x74\164\x6f\x6e\x5f\x74\145\170\164", $post), "\155\x6f\x5f\x6f\164\x70\x5f");
    }
    public function get_message_value()
    {
        if (check_ajax_referer("\141\x64\144\155\x73\147\x6e\157\x6e\143\145", "\163\145\x63\x75\162\151\x74\171", false)) {
            goto s8;
        }
        return;
        s8:
        $o7 = isset($_POST["\x6d\163\147\x5f\153\145\x79"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\163\x67\x5f\x6b\x65\x79"])) : '';
        $J1 = MoMessages::get_original_message_list();
        foreach ($J1 as $j1 => $no) {
            if (!($j1 === $o7)) {
                goto ta;
            }
            wp_send_json(MoUtility::create_json($no, MoConstants::SUCCESS_JSON_TYPE));
            ta:
            vH:
        }
        KC:
    }
    public function mo_popup_change($post)
    {
        if (!isset($post["\163\145\x6c\x65\143\164\137\x70\157\160\x75\160\x5f\x6f\x70\164\x69\157\x6e"])) {
            goto GH;
        }
        $XE = isset($post["\x73\145\x6c\x65\x63\x74\137\160\x6f\160\x75\160\x5f\x6f\160\164\x69\x6f\156"]) ? sanitize_text_field(wp_unslash($post["\163\145\x6c\x65\143\x74\x5f\160\x6f\x70\x75\160\x5f\157\160\164\151\157\156"])) : null;
        update_mo_option("\x73\145\x6c\145\143\164\x65\144\137\160\x6f\x70\165\160", $XE);
        GH:
    }
    public function mo_handle_custom_messages_form_submit($post)
    {
        $Mg = array("\117\124\120\x5f\x53\105\116\x54\137\105\x4d\x41\111\114", "\x4f\x54\x50\137\123\x45\116\x54\x5f\120\x48\x4f\x4e\105", "\x45\122\122\x4f\122\137\117\124\x50\x5f\x45\x4d\101\x49\x4c", "\105\122\122\x4f\x52\137\117\x54\x50\x5f\x50\x48\x4f\116\105", "\x45\x52\122\117\122\x5f\x50\x48\117\x4e\105\137\x46\x4f\122\x4d\x41\x54", "\x45\122\122\117\122\x5f\105\115\x41\x49\114\137\x46\117\x52\115\x41\x54", "\105\122\122\117\x52\x5f\x45\115\101\x49\x4c\137\102\114\x4f\x43\x4b\105\x44", "\105\x52\122\117\x52\137\x50\x48\x4f\116\x45\x5f\102\114\x4f\103\x4b\105\x44", "\x49\116\x56\x41\x4c\x49\x44\x5f\x4f\x54\x50");
        update_mo_option("\x73\x75\143\x63\x65\163\163\x5f\x65\x6d\x61\151\x6c\137\x6d\x65\163\x73\x61\147\145", stripslashes(MoUtility::sanitize_check("\x6e\x65\167\137\155\x73\147\x5f\154\x69\163\164\x5f\x4f\124\120\137\123\x45\x4e\124\x5f\105\115\101\111\114", $post)), "\155\x6f\137\x6f\164\160\137");
        update_mo_option("\x73\x75\x63\143\145\163\x73\137\160\150\x6f\156\145\x5f\155\145\x73\x73\x61\x67\x65", stripslashes(MoUtility::sanitize_check("\x6e\x65\167\x5f\x6d\163\147\x5f\154\x69\163\x74\137\x4f\x54\x50\x5f\x53\105\116\x54\137\120\110\x4f\116\105", $post)), "\155\x6f\x5f\157\164\x70\x5f");
        update_mo_option("\x65\162\x72\157\x72\x5f\160\x68\157\x6e\x65\137\155\145\163\163\141\147\x65", stripslashes(MoUtility::sanitize_check("\x6e\145\167\137\155\163\147\x5f\154\x69\x73\164\x5f\105\x52\x52\x4f\x52\x5f\x4f\x54\120\x5f\120\110\x4f\x4e\x45", $post)), "\x6d\157\x5f\x6f\x74\160\137");
        update_mo_option("\145\162\x72\157\x72\x5f\145\155\x61\151\x6c\137\155\x65\x73\163\x61\147\x65", stripslashes(MoUtility::sanitize_check("\156\145\x77\x5f\x6d\163\147\137\x6c\x69\x73\164\137\x45\x52\x52\117\x52\x5f\x4f\124\120\137\x45\x4d\x41\x49\114", $post)), "\x6d\157\x5f\x6f\164\x70\x5f");
        update_mo_option("\151\x6e\x76\x61\x6c\151\144\137\160\x68\x6f\156\x65\x5f\x6d\145\x73\163\x61\147\145", stripslashes(MoUtility::sanitize_check("\156\x65\167\x5f\x6d\163\147\x5f\x6c\151\163\x74\137\105\122\x52\x4f\122\x5f\120\x48\117\x4e\x45\137\x46\117\122\115\101\124", $post)), "\x6d\157\137\157\164\160\137");
        update_mo_option("\151\x6e\x76\x61\154\151\x64\x5f\x65\155\x61\151\154\x5f\x6d\145\163\163\x61\147\145", stripslashes(MoUtility::sanitize_check("\x6e\x65\x77\x5f\155\163\x67\137\154\x69\163\164\137\x45\122\x52\117\x52\137\105\x4d\x41\x49\114\137\106\117\x52\x4d\x41\x54", $post)), "\x6d\157\x5f\x6f\x74\x70\x5f");
        update_mo_option("\x69\x6e\x76\141\154\151\144\x5f\x6d\145\163\x73\x61\147\x65", stripslashes(MoUtility::sanitize_check("\x6e\145\x77\x5f\x6d\x73\x67\x5f\154\151\x73\164\x5f\111\116\x56\x41\x4c\x49\x44\x5f\117\x54\120", $post)), "\155\x6f\137\x6f\x74\x70\x5f");
        update_mo_option("\142\154\157\143\153\x65\144\x5f\x65\155\141\151\x6c\x5f\x6d\145\x73\163\141\x67\145", stripslashes(MoUtility::sanitize_check("\156\x65\x77\137\x6d\163\147\x5f\x6c\x69\x73\x74\137\105\x52\x52\117\x52\137\x45\115\101\111\x4c\x5f\x42\x4c\x4f\x43\113\105\x44", $post)), "\x6d\157\x5f\x6f\x74\x70\x5f");
        update_mo_option("\x62\154\157\143\153\145\144\137\x70\150\x6f\x6e\x65\137\155\x65\x73\x73\141\147\x65", stripslashes(MoUtility::sanitize_check("\x6e\145\167\137\155\163\147\137\x6c\x69\x73\164\x5f\x45\122\122\x4f\122\137\120\x48\117\x4e\105\137\x42\x4c\117\x43\113\105\x44", $post)), "\155\x6f\x5f\157\x74\160\x5f");
        $J1 = MoMessages::get_original_message_list();
        foreach ($J1 as $j1 => $no) {
            if (isset($Mg[$j1])) {
                goto du;
            }
            update_mo_option($j1, stripslashes(MoUtility::sanitize_check("\156\145\167\x5f\x6d\x73\x67\137\x6c\x69\163\x74\x5f" . $j1, $post)), "\155\x6f\x5f\x6f\164\160\137");
            du:
            Os:
        }
        AJ:
        do_action("\155\x6f\x5f\162\145\x67\151\163\164\162\x61\164\x69\157\x6e\137\163\150\157\167\137\x6d\145\163\x73\x61\x67\x65", MoMessages::showMessage(MoMessages::MSG_TEMPLATE_SAVED), "\x53\x55\103\x43\105\x53\x53");
    }
    private function mo_save_settings($aF, $B2)
    {
        $jC = TabDetails::instance();
        $wH = $jC->tab_details[Tabs::FORMS];
        if (!(MoUtility::sanitize_check("\x70\x61\x67\x65", $B2) !== $wH->menu_slug && sanitize_text_field($aF["\x65\x72\162\x6f\162\137\x6d\145\x73\x73\141\147\145"]))) {
            goto Iy;
        }
        do_action("\155\157\x5f\x72\x65\x67\151\163\164\162\141\164\151\x6f\x6e\137\163\150\157\x77\137\x6d\145\163\x73\141\147\145", MoMessages::showMessage(sanitize_text_field($aF["\145\162\162\x6f\x72\137\x6d\145\163\163\141\147\x65"])), "\105\x52\122\117\122");
        Iy:
    }
    private function mo_save_extra_settings($wb)
    {
        update_mo_option("\163\150\157\167\x5f\162\145\155\141\x69\x6e\151\x6e\x67\137\x74\x72\141\x6e\x73", MoUtility::sanitize_check("\155\x6f\137\163\150\x6f\167\x5f\x72\x65\x6d\141\151\156\x69\x6e\147\x5f\164\162\141\156\x73", $wb));
        update_mo_option("\157\x74\x70\x5f\154\145\156\x67\164\150", MoUtility::sanitize_check("\x6d\x6f\137\157\x74\160\x5f\x6c\x65\x6e\147\164\150", $wb));
        update_mo_option("\157\x74\160\137\x76\x61\x6c\x69\x64\x69\x74\x79", MoUtility::sanitize_check("\x6d\x6f\x5f\x6f\x74\160\x5f\x76\141\154\151\x64\151\x74\x79", $wb));
        update_mo_option("\147\145\x6e\x65\x72\141\164\x65\137\141\154\160\x68\141\156\165\x6d\145\x72\151\x63\x5f\157\164\x70", MoUtility::sanitize_check("\155\157\137\147\145\156\x65\x72\141\164\x65\x5f\x61\154\x70\x68\x61\x6e\x75\155\145\162\151\143\137\x6f\164\x70", $wb));
        update_mo_option("\x6d\x61\163\164\145\x72\x6f\x74\x70\x5f\x76\141\154\x69\x64\151\x74\171", MoUtility::sanitize_check("\155\157\x5f\x6d\x61\163\x74\145\162\157\x74\x70\x5f\166\x61\x6c\x69\x64\151\x74\x79", $wb));
        update_mo_option("\141\x75\x74\157\x66\151\154\x6c\137\157\164\160\137\x65\x6e\141\x62\x6c\x65\x64", MoUtility::sanitize_check("\x61\x75\164\157\146\x69\154\154\x5f\x6f\x74\160\x5f\x65\x6e\141\142\154\x65\144", $wb));
        update_mo_option("\155\141\x73\x74\145\162\157\164\x70\137\x61\x64\x6d\151\x6e", MoUtility::sanitize_check("\155\x6f\x5f\x6d\141\x73\x74\145\x72\157\x74\x70\137\x61\144\155\151\x6e", $wb));
        update_mo_option("\155\x61\163\164\x65\162\x6f\164\160\x5f\165\163\x65\x72", MoUtility::sanitize_check("\155\157\x5f\155\141\163\164\x65\162\157\x74\x70\137\165\x73\145\162", $wb));
        update_mo_option("\155\141\163\x74\145\162\157\x74\x70\137\141\144\x6d\x69\x6e\163", MoUtility::sanitize_check("\155\x6f\137\155\141\163\x74\145\x72\157\x74\160\137\141\144\x6d\x69\x6e\x73", $wb));
        update_mo_option("\x6d\141\x73\x74\145\x72\157\164\x70\x5f\x73\x70\x65\143\x69\x66\151\x63\x5f\165\163\x65\162", MoUtility::sanitize_check("\155\157\137\x6d\x61\x73\x74\x65\x72\157\x74\x70\137\163\160\x65\x63\151\x66\151\x63\137\x75\x73\145\x72", $wb));
        update_mo_option("\155\141\163\x74\x65\162\x6f\164\x70\137\163\160\x65\x63\x69\x66\151\143\x5f\x75\163\x65\x72\137\144\145\164\141\151\x6c\163", MoUtility::sanitize_check("\155\x61\x73\x74\145\x72\157\164\x70\x5f\163\160\x65\x63\x69\146\151\x63\137\x75\x73\x65\x72\x5f\144\145\164\x61\x69\x6c\163", $wb));
        $this->mo_configure_sms_template($wb);
    }
    private function mo_save_whatsapp_settings($wb)
    {
        if (MoUtility::sanitize_check("\x6d\157\x5f\x77\x68\x61\x74\x73\141\160\x70\x5f\x65\x6e\141\x62\x6c\145", $wb)) {
            goto g6;
        }
        update_mo_option("\x6d\157\137\x77\150\x61\164\x73\141\x70\160\x5f\145\x6e\x61\x62\x6c\145", MoUtility::sanitize_check("\155\157\x5f\x77\x68\x61\164\163\141\160\x70\137\x65\156\x61\142\x6c\x65", $wb));
        do_action("\155\x6f\x5f\162\145\x67\151\x73\x74\162\141\164\x69\157\x6e\x5f\x73\150\x6f\167\x5f\155\145\163\x73\141\x67\x65", MoMessages::showMessage(MoMessages::EXTRA_SETTINGS_SAVED), "\x53\x55\103\x43\105\x53\123");
        return;
        g6:
        if (MoUtility::sanitize_check("\x6d\157\x5f\x77\x68\141\x74\x73\141\x70\160\137\164\171\160\x65", $wb) === "\155\x6f\137\x77\x68\141\x74\x73\x61\x70\160") {
            goto rO;
        }
        update_mo_option("\155\157\137\x77\150\x61\x74\x73\x61\x70\x70\x5f\141\143\x63\x65\x73\163\137\164\x6f\153\145\x6e", MoUtility::sanitize_check("\x6d\x6f\137\x77\150\141\164\x73\141\160\160\x5f\141\x63\143\x65\163\163\137\164\157\x6b\x65\x6e", $wb));
        update_mo_option("\155\x6f\x5f\x77\150\141\x74\163\141\x70\x70\137\160\150\x6f\x6e\x65\137\156\165\155\x62\x65\x72\137\151\x64", MoUtility::sanitize_check("\x6d\x6f\137\167\150\141\x74\x73\141\160\x70\x5f\160\x68\157\x6e\145\137\156\165\x6d\x62\145\x72\137\151\x64", $wb));
        update_mo_option("\155\x6f\137\x77\150\141\x74\x73\141\160\160\137\164\x65\155\x70\x6c\141\x74\x65\137\x6e\x61\x6d\x65", MoUtility::sanitize_check("\x6d\157\x5f\x77\x68\141\164\x73\x61\160\160\x5f\x74\145\x6d\160\x6c\141\x74\145\137\x6e\141\x6d\x65", $wb));
        update_mo_option("\x6d\157\137\x77\x68\141\164\163\x61\160\x70\x5f\x74\145\155\x70\154\x61\x74\x65\137\154\x61\156\x67\x75\x61\x67\x65", MoUtility::sanitize_check("\155\157\x5f\167\x68\141\164\x73\x61\160\160\137\164\145\155\x70\154\141\x74\145\x5f\x6c\x61\156\147\x75\x61\147\145", $wb));
        update_mo_option("\x6d\157\x5f\167\150\141\x74\163\141\160\x70\137\157\164\160\x5f\145\156\141\x62\x6c\x65", MoUtility::sanitize_check("\x6d\157\x5f\x77\x68\x61\x74\x73\141\x70\x70\x5f\x6f\x74\x70\137\x65\x6e\x61\x62\x6c\x65", $wb));
        update_mo_option("\155\157\x5f\x77\150\x61\x74\163\141\x70\x70\x5f\156\x6f\164\151\x66\x69\143\x61\x74\x69\x6f\156\137\x65\156\141\142\x6c\145", MoUtility::sanitize_check("\155\157\x5f\167\x68\141\164\x73\141\160\x70\137\x6e\157\x74\151\146\151\x63\x61\x74\x69\157\156\x5f\x65\x6e\141\142\154\145", $wb));
        goto bz;
        rO:
        $uo = MoUtility::sanitize_check("\155\x6f\x5f\x77\x68\x61\164\163\141\160\x70\x5f\145\155\x61\151\x6c\x5f\x69\x64", $wb);
        $L9 = MoUtility::sanitize_check("\x6d\x6f\137\x77\150\x61\x74\163\x61\160\160\x5f\x70\x61\x73\x73\x77\x6f\162\x64", $wb);
        $in = MocURLCall::get_customer_key($uo, $L9);
        if (MoMessages::showMessage(MoMessages::INVALID_USER) === $in || MoMessages::showMessage(MoMessages::INVALID_PASSWORD) === $in) {
            goto B3;
        }
        $n4 = is_array(json_decode($in, true)) ? json_decode($in, true) : array("\151\144" => 0);
        $I5 = json_decode(MocURLCall::call_api(MoConstants::HOSTNAME . "\57\x6d\157\141\163\x2f\141\x70\x69\57\160\154\165\147\x69\x6e\57\167\x68\141\164\x73\x61\x70\x70\57\x76\151\x65\x77\164\x72\x61\156\163\x61\143\164\x69\x6f\x6e\x73\x3f\x63\165\x73\x74\157\x6d\x65\162\x49\x64\75" . $n4["\151\x64"] . '', null, array("\x43\157\156\164\x65\156\164\x2d\x54\171\160\145" => "\141\x70\x70\154\x69\x63\141\x74\151\x6f\156\57\x6a\x73\x6f\x6e"), "\107\105\124"));
        $Qe = isset($I5->message) && !empty($I5->message) ? $I5->message : 0;
        update_mo_option("\x77\x68\141\x74\163\x61\160\160\137\164\162\x61\x6e\x73\x61\x63\164\151\x6f\x6e\x73\x5f\162\145\x6d\x61\x69\156\151\x6e\x67", $Qe, "\155\x6f\x77\x70\137\143\x75\163\x74\x6f\x6d\x65\162\x5f\166\x61\154\151\144\141\164\151\157\156\137");
        update_mo_option("\155\x6f\x5f\167\x68\x61\164\x73\x61\160\160\x5f\x65\155\x61\x69\x6c\x5f\x69\144", $uo);
        update_mo_option("\x6d\x6f\x5f\x77\150\x61\164\163\x61\x70\x70\137\160\141\163\163\x77\x6f\162\144", $L9);
        goto Uj;
        B3:
        do_action("\155\x6f\x5f\162\145\x67\151\x73\x74\x72\x61\164\151\x6f\156\137\163\150\157\x77\137\155\145\163\x73\x61\147\x65", $in, "\105\x52\122\x4f\x52");
        return;
        Uj:
        bz:
        update_mo_option("\x6d\157\x5f\167\150\141\164\x73\x61\160\x70\137\x74\171\x70\145", MoUtility::sanitize_check("\x6d\x6f\x5f\167\150\141\164\x73\x61\160\160\x5f\x74\171\160\x65", $wb));
        update_mo_option("\155\157\137\x77\x68\141\164\163\141\x70\x70\x5f\x65\156\x61\x62\154\x65", MoUtility::sanitize_check("\155\x6f\x5f\167\150\141\164\x73\141\x70\160\137\x65\156\x61\x62\x6c\x65", $wb));
        update_mo_option("\155\157\137\163\x6d\x73\x5f\x61\x73\137\x62\x61\143\153\165\160", MoUtility::sanitize_check("\x6d\x6f\x5f\163\155\163\137\x61\x73\x5f\142\x61\143\153\x75\160", $wb));
        do_action("\x6d\x6f\x5f\x72\145\x67\151\163\x74\162\141\x74\151\157\x6e\137\x73\x68\x6f\x77\137\155\145\163\x73\x61\x67\145", MoMessages::showMessage(MoMessages::EXTRA_SETTINGS_SAVED), "\123\125\x43\x43\105\123\123");
    }
    private function mo_save_general_settings($wb)
    {
        delete_site_option("\x64\145\x66\141\165\x6c\164\x5f\x63\x6f\165\x6e\x74\x72\x79\x5f\x63\x6f\144\x65");
        $sr = isset($wb["\144\145\146\141\x75\x6c\x74\137\x63\x6f\165\156\x74\162\171\x5f\x63\x6f\144\145"]) ? sanitize_text_field($wb["\x64\x65\146\141\165\x6c\164\137\143\157\x75\156\164\x72\171\137\143\157\144\x65"]) : '';
        if (!(function_exists("\x67\145\164\137\x73\143\x5f\157\160\x74\151\x6f\156") && !empty($sr) && isset(CountryList::$countries[$sr]))) {
            goto m8;
        }
        $Pg = CountryList::$countries[$sr];
        $Pq = isset($Pg["\x6e\x61\155\145"]) ? $Pg["\156\141\x6d\x65"] : '';
        if (!(!empty($Pq) && strtolower($Pq) !== "\141\154\x6c\40\x63\157\165\156\164\x72\151\145\x73")) {
            goto bM;
        }
        $f2 = get_sc_option("\163\145\154\145\143\x74\x5f\x63\x6f\165\x6e\164\x72\171\137\x74\171\160\145");
        $UZ = get_sc_option("\163\145\x6c\145\x63\x74\x65\144\x5f\x63\x6f\165\x6e\x74\162\171\x5f\x6c\151\163\164");
        $Ic = get_sc_option("\x62\x6c\157\143\x6b\x5f\163\145\x6c\145\x63\x74\x65\144\x5f\143\x6f\x75\156\164\x72\x79\137\154\x69\x73\164");
        if ("\163\145\x6c\x65\143\x74\137\x63\157\165\x6e\x74\x72\x69\145\163\x5f\164\157\x5f\163\x68\x6f\x77" === $f2) {
            goto dQ;
        }
        if ("\163\x65\154\x65\x63\164\x5f\x63\x6f\x75\x6e\x74\162\151\145\x73\137\x74\x6f\137\x62\154\157\143\x6b" === $f2) {
            goto kv;
        }
        goto XN;
        dQ:
        $ku = array_filter(array_map("\x74\162\x69\x6d", explode("\x3b", (string) $UZ)));
        if (in_array($Pq, $ku, true)) {
            goto b_;
        }
        do_action("\x6d\157\x5f\162\x65\147\x69\x73\164\x72\x61\x74\x69\x6f\x6e\x5f\163\150\157\167\137\155\x65\163\163\141\x67\x65", sprintf("\x3c\x62\76\104\x65\x66\141\x75\x6c\x74\x20\x43\x6f\165\156\x74\162\171\74\57\x62\x3e\x3a\40\45\163\40\x69\x73\40\x6e\x6f\164\x20\145\156\141\142\154\x65\144\40\x69\156\x20\164\150\x65\x20\103\157\x75\x6e\x74\x72\171\40\x52\145\163\164\x72\151\x63\164\x69\157\x6e\x20\x41\x64\x64\157\156\x20\x73\x65\164\x74\x69\x6e\x67\x73\x2e\40\x50\x6c\145\141\163\145\x20\x73\x65\x6c\x65\x63\x74\40\x61\x6e\40\141\154\154\157\x77\x65\x64\x20\143\x6f\x75\156\164\x72\171\x2e", esc_html($Pq)), "\x45\x52\122\x4f\x52");
        return;
        b_:
        goto XN;
        kv:
        $Xk = array_filter(array_map("\x74\x72\151\155", explode("\x3b", (string) $Ic)));
        if (!in_array($Pq, $Xk, true)) {
            goto JG;
        }
        do_action("\x6d\x6f\x5f\x72\x65\147\151\x73\164\x72\x61\164\x69\x6f\156\x5f\163\x68\x6f\167\x5f\x6d\x65\163\x73\x61\147\145", sprintf("\74\142\76\x44\145\146\141\165\x6c\164\x20\x43\x6f\165\156\164\162\171\x3c\x2f\142\76\72\40\45\x73\40\151\x73\40\142\x6c\x6f\143\x6b\x65\x64\40\151\x6e\40\164\x68\145\40\x43\157\165\156\164\x72\171\40\x52\145\163\164\x72\151\x63\164\x69\x6f\x6e\40\x41\144\144\x6f\156\40\163\145\x74\164\x69\156\147\163\56\40\120\x6c\145\x61\x73\145\x20\x63\150\x6f\x6f\163\145\x20\x61\x20\x64\151\146\146\x65\x72\145\156\x74\x20\x63\x6f\x75\156\x74\162\171\x2e", esc_html($Pq)), "\x45\x52\122\117\x52");
        return;
        JG:
        XN:
        bM:
        m8:
        update_mo_option("\144\145\146\141\165\154\x74\137\x63\x6f\x75\156\x74\162\171", !empty($sr) ? maybe_serialize(CountryList::$countries[$sr]) : '');
        update_mo_option("\142\154\x6f\143\153\145\x64\137\144\157\x6d\141\151\156\x73", MoUtility::sanitize_check("\155\x6f\137\157\164\160\137\x62\154\157\143\x6b\x65\144\x5f\145\x6d\x61\151\154\x5f\144\x6f\155\141\x69\x6e\x73", $wb));
        update_mo_option("\x62\154\157\143\153\x65\144\x5f\x70\150\157\x6e\x65\137\x6e\x75\x6d\x62\x65\x72\163", MoUtility::sanitize_check("\x6d\157\x5f\157\x74\160\x5f\x62\x6c\157\143\153\x65\x64\x5f\160\150\x6f\156\x65\x5f\156\x75\x6d\142\145\x72\x73", $wb));
        update_mo_option("\163\x68\157\x77\x5f\x72\145\155\x61\151\x6e\151\x6e\147\x5f\164\162\141\x6e\x73", MoUtility::sanitize_check("\155\x6f\137\x73\x68\x6f\x77\x5f\162\x65\155\x61\x69\156\151\156\147\x5f\x74\x72\141\x6e\163", $wb));
        update_mo_option("\163\x68\157\x77\x5f\144\x72\x6f\160\144\157\167\156\x5f\x6f\x6e\137\x66\157\162\x6d", MoUtility::sanitize_check("\163\x68\157\167\x5f\144\x72\x6f\160\x64\x6f\x77\156\x5f\157\156\x5f\x66\x6f\162\x6d", $wb));
        update_mo_option("\x67\x6c\157\x62\141\154\154\x79\x5f\142\x61\x6e\156\145\x64\137\160\x68\x6f\156\145", MoUtility::sanitize_check("\x6d\x6f\137\147\154\x6f\142\x61\x6c\154\x79\x5f\142\x61\156\x6e\145\x64\137\160\150\157\156\145", $wb));
        do_action("\x6d\x6f\x5f\x72\x65\x67\x69\163\x74\x72\141\x74\x69\x6f\156\x5f\163\150\x6f\x77\137\155\145\163\163\141\x67\x65", MoMessages::showMessage(MoMessages::EXTRA_SETTINGS_SAVED), "\x53\x55\x43\103\x45\x53\x53");
    }
    private function mo_validation_support_query($aF)
    {
        $XZ = MoUtility::sanitize_check("\x6d\157\137\161\x75\145\162\x79\x5f\145\x6d\141\151\154", $aF);
        $k7 = MoUtility::sanitize_check("\155\157\137\x71\x75\145\x72\171\x5f\146\x6f\x72\155\137\154\x69\156\153", $aF);
        $el = MoUtility::sanitize_check("\x71\165\x65\x72\171", $aF);
        $dO = MoUtility::sanitize_check("\x71\165\145\162\x79\x5f\x74\x79\x70\x65", $aF);
        $ye = MoUtility::sanitize_check("\x6d\157\x5f\161\165\145\x72\x79\x5f\x70\x68\x6f\156\x65", $aF);
        if (!(!$XZ || !$el || !$k7)) {
            goto K7;
        }
        do_action("\155\157\x5f\162\145\x67\x69\x73\x74\x72\141\x74\151\x6f\156\x5f\x73\150\157\167\137\155\145\163\x73\141\147\x65", MoMessages::showMessage(MoMessages::SUPPORT_FORM_VALUES), "\105\122\x52\x4f\122");
        return;
        K7:
        $mZ = MocURLCall::submit_contact_us($XZ, $ye, $el, $k7, $dO);
        if (!(json_last_error() === JSON_ERROR_NONE && $mZ)) {
            goto p1;
        }
        do_action("\155\x6f\137\162\x65\x67\151\163\x74\162\x61\x74\x69\x6f\156\137\x73\150\x6f\x77\137\155\145\x73\163\141\x67\145", MoMessages::showMessage(MoMessages::SUPPORT_FORM_SENT), "\123\x55\x43\103\x45\123\123");
        return;
        p1:
        do_action("\155\x6f\x5f\x72\x65\x67\151\x73\x74\162\141\x74\x69\x6f\156\137\163\150\157\167\137\x6d\x65\163\x73\141\147\x65", MoMessages::showMessage(MoMessages::SUPPORT_FORM_ERROR), "\105\x52\x52\x4f\122");
    }
    public function otp_transactions_glance_counter()
    {
        if (!(!MoUtility::micr() || !MoUtility::is_mg())) {
            goto U3;
        }
        return;
        U3:
        $XZ = get_mo_option("\x65\x6d\141\151\x6c\137\164\162\x61\x6e\163\x61\x63\x74\x69\x6f\x6e\163\x5f\162\x65\x6d\141\151\x6e\x69\156\x67");
        $ye = get_mo_option("\160\150\x6f\x6e\x65\137\x74\162\141\156\163\x61\x63\164\x69\157\x6e\163\137\162\145\x6d\x61\151\x6e\x69\156\147");
        echo "\x3c\x6c\151\40\143\154\x61\x73\163\75\47\x6d\157\x2d\164\x72\x61\x6e\x73\x2d\143\157\x75\156\164\47\x3e\x3c\141\40\150\162\145\146\x3d\47" . esc_url(admin_url()) . "\141\x64\x6d\151\156\56\x70\150\x70\77\160\x61\x67\145\75\155\157\163\x65\x74\164\151\x6e\x67\x73\x27\76" . wp_kses(MoMessages::showMessage(MoMessages::TRANS_LEFT_MSG, array("\x65\155\x61\151\154" => $XZ, "\x70\x68\157\156\x65" => $ye)), array("\142" => array(), "\151" => array())) . "\x3c\57\141\76\x3c\x2f\154\x69\76";
    }
    public function mo_transaction_modal_action()
    {
        if (!(!current_user_can("\155\141\x6e\x61\147\x65\137\x6f\160\164\151\x6f\x6e\163") || !check_ajax_referer($this->nonce, "\163\145\143\165\162\x69\164\171"))) {
            goto KW;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        KW:
        $od = MoUtility::mo_sanitize_array($_POST);
        $ed = get_mo_option("\x6d\x6f\137\x74\162\141\156\x73\141\x63\164\x69\x6f\156\x5f\x6e\x6f\x74\151\x63\x65");
        $kB = $od["\x73\150\157\x77\156\137\162\x65\x6d\x61\151\156\x69\156\147"];
        if (!(false !== $kB)) {
            goto B1;
        }
        unset($ed[$kB]);
        B1:
        update_mo_option("\155\x6f\137\x74\162\141\x6e\x73\x61\x63\164\x69\x6f\x6e\x5f\x6e\157\x74\x69\143\145", $ed);
        wp_send_json(MoUtility::create_json($kB, MoConstants::SUCCESS_JSON_TYPE));
    }
    public function mo_selected_country_modal_dismiss()
    {
        if (!(!current_user_can("\155\141\156\x61\x67\145\x5f\x6f\x70\x74\x69\x6f\156\x73") || !check_ajax_referer($this->nonce, "\x73\x65\143\x75\162\x69\x74\171"))) {
            goto Dz;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        Dz:
        update_mo_option("\155\x6f\x5f\x73\x65\154\145\x63\x74\x65\x64\137\143\157\165\156\x74\x72\171\137\155\x6f\x64\141\154\x5f\x64\151\x73\155\151\x73\163\145\x64\137\164\x73", time());
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::SETTINGS_SAVED), MoConstants::SUCCESS_JSON_TYPE));
    }
    public function mo_transaction_logs_modal_dismiss()
    {
        if (!(!current_user_can("\155\141\156\141\x67\145\137\x6f\160\x74\151\157\156\163") || !check_ajax_referer($this->nonce, "\x73\x65\x63\x75\162\151\x74\171"))) {
            goto OT;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        OT:
        update_mo_option("\155\x6f\x5f\164\162\x61\x6e\163\141\143\x74\151\157\156\x5f\154\157\x67\x73\137\155\x6f\144\x61\x6c\137\x64\151\x73\x6d\x69\163\163\145\144\137\x74\163", time());
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::SETTINGS_SAVED), MoConstants::SUCCESS_JSON_TYPE));
    }
    public function checkIfPopupTemplateAreSet()
    {
        $vM = maybe_unserialize(get_mo_option("\x63\x75\163\164\x6f\155\137\x70\x6f\x70\x75\x70\x73"));
        if (!empty($vM)) {
            goto Oi;
        }
        $GG = apply_filters("\x6d\157\137\164\145\155\x70\x6c\x61\164\145\137\144\x65\146\x61\165\154\164\x73", array());
        update_mo_option("\143\165\163\x74\157\x6d\137\160\157\160\x75\x70\163", maybe_serialize($GG));
        update_mo_option("\163\145\154\x65\143\164\x65\x64\137\x70\x6f\x70\x75\160", "\x44\x65\x66\141\x75\154\164");
        Oi:
    }
    public function showFormHTMLData()
    {
        if (!(!current_user_can("\155\x61\156\x61\x67\145\137\x6f\160\164\x69\x6f\x6e\163") || !check_admin_referer($this->nonce))) {
            goto KE;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        KE:
        $od = MoUtility::mo_sanitize_array($_POST);
        $TU = sanitize_text_field($od["\146\157\x72\x6d\x5f\x6e\x61\x6d\x65"]);
        $YV = MOV_DIR . "\x63\x6f\x6e\x74\162\x6f\x6c\x6c\145\162\163\57";
        $tc = !MoUtility::micr() ? "\x64\x69\x73\141\142\154\145\144" : '';
        $K8 = admin_url() . "\x65\x64\151\x74\56\160\x68\x70\x3f\160\157\x73\x74\137\x74\171\x70\x65\75\160\141\x67\x65";
        ob_start();
        include $YV . "\x66\x6f\162\x6d\163\57" . $TU . "\56\x70\x68\160";
        $xf = ob_get_clean();
        wp_send_json(MoUtility::create_json($xf, MoConstants::SUCCESS_JSON_TYPE));
    }
    public function showGatewayConfig()
    {
        if (!(!current_user_can("\x6d\141\x6e\141\147\x65\x5f\x6f\160\x74\151\x6f\x6e\x73") || !check_admin_referer($this->nonce))) {
            goto HC;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        HC:
        $od = MoUtility::mo_sanitize_array($_POST);
        $xE = sanitize_text_field(wp_unslash($od["\x67\141\164\145\167\141\171\x5f\164\171\160\x65"]));
        $LA = "\117\x54\120\134\x48\x65\x6c\160\145\x72\134\107\x61\x74\x65\167\141\171\x5c" . $xE;
        $tc = !MoUtility::micr() ? "\x64\151\163\x61\x62\154\145\x64" : '';
        $VH = get_mo_option("\x63\165\x73\164\x6f\155\137\x73\155\163\x5f\147\141\164\145\x77\x61\x79") ? get_mo_option("\143\165\x73\164\157\x6d\x5f\x73\155\x73\137\x67\x61\x74\145\167\141\171") : '';
        $ee = $LA::instance()->get_gateway_config_view($tc, $VH);
        wp_send_json(MoUtility::create_json($ee, MoConstants::SUCCESS_JSON_TYPE));
    }
    public function moScheduleTransactionSync()
    {
        if (!(!wp_next_scheduled("\x68\157\x75\162\154\x79\137\163\x79\x6e\143") && MoUtility::micr())) {
            goto sT;
        }
        wp_schedule_event(time(), "\144\x61\x69\x6c\171", "\x68\x6f\165\162\x6c\x79\x5f\x73\x79\x6e\x63");
        sT:
    }
    public function mo_feedback_reasons()
    {
        $V0 = array("\x6e\157\164\137\164\x68\145\137\146\145\164\x75\162\145\137\151\137\167\x61\156\x74\x65\x64" => "\106\145\141\x74\165\162\x65\163\x20\111\x20\x77\x61\x6e\x74\x65\x64\x20\141\x72\145\x20\155\x69\x73\x73\151\x6e\147", "\x6f\x74\160\137\x6e\157\x74\x5f\162\145\x63\145\151\x76\145\144" => "\x4f\x54\x50\57\123\115\x53\x20\40\x69\163\40\156\157\164\40\x72\x65\143\x65\151\x76\151\156\x67", "\165\156\141\142\x6c\x65\137\x74\x6f\x5f\x73\145\164\x75\160\137\x70\154\x75\147\x69\x6e" => "\x55\x6e\141\x62\154\x65\40\x74\157\x20\163\x65\164\x75\160\40\160\x6c\165\147\151\x6e\54\40\114\141\x63\153\40\157\x66\40\x64\x6f\x63\x75\x6d\x65\156\x74\141\x74\x69\x6f\x6e", "\x74\145\x6d\160\x6f\162\141\162\171\137\144\145\x61\x63\164\x69\166\141\x74\x69\157\x6e" => "\x54\x65\155\x70\x6f\x72\141\x72\x69\154\x79\x20\x64\x65\141\143\x74\151\x76\141\164\x69\157\156\40\x74\157\x20\144\145\142\x75\x67\40\x61\x6e\40\x69\x73\163\x75\145", "\x63\157\x73\x74\x5f\151\x73\137\x74\157\157\x5f\150\151\147\150" => "\103\x6f\x73\x74\40\151\163\x20\164\157\157\40\150\151\147\x68", "\165\160\x67\x72\x61\144\x65\144\137\164\x6f\137\x70\162\x65\155\137\x70\154\x61\156" => "\x55\x70\147\x72\141\144\x65\144\x20\164\x6f\x20\x74\x68\x65\40\x70\162\145\155\151\165\x6d\x20\160\x6c\x75\x67\x69\156");
        return $V0;
    }
    public function enabled_form_list()
    {
        global $wpdb;
        $lF = $wpdb->get_results($wpdb->prepare("\123\x45\x4c\x45\103\x54\40\x6f\160\x74\x69\157\x6e\x5f\x6e\141\155\x65\40\106\x52\117\115\x20\x60{$wpdb->prefix}\157\160\x74\151\x6f\x6e\163\x60\x20\127\x48\105\122\105\40\157\160\164\x69\x6f\x6e\137\x76\141\154\x75\145\40\75\40\x31\x20\101\x4e\104\x20\x6f\160\164\151\157\x6e\137\x6e\141\x6d\x65\40\x4c\111\113\x45\40\45\x73", array("\155\157\x5f\x25\x65\156\141\142\x6c\145")));
        $RX = '';
        foreach ($lF as $TU) {
            $ha = str_replace("\137\x65\x6e\141\x62\x6c\x65", '', $TU->option_name);
            $VD = str_replace("\155\157\137\x63\165\x73\164\x6f\155\145\x72\137\x76\141\154\x69\x64\141\164\151\x6f\x6e\137", '', $ha);
            $RX .= $VD . "\x20\x2c\40";
            nt:
        }
        C7:
        return $RX;
    }
    private function get_feedback_html()
    {
        $FX = "\x3c\x68\164\155\154\76\x3c\x68\145\141\x64\76\74\164\x69\x74\x6c\x65\x3e\x3c\x2f\164\151\x74\154\145\x3e\x3c\x2f\x68\x65\x61\x64\76\x3c\142\157\144\x79\76\40\x3c\x64\151\x76\76\x20\106\151\x72\163\x74\x20\x4e\x61\x6d\145\x20\72\x7b\x7b\106\x49\122\x53\124\x5f\x4e\101\x4d\x45\175\175\x3c\142\x72\x2f\76\74\x62\x72\57\x3e\40\x4c\x61\x73\x74\x20\x4e\141\x6d\x65\x20\72\x7b\173\x4c\x41\x53\124\137\116\x41\115\105\175\x7d\x3c\x62\162\57\x3e\74\142\162\57\x3e\40\x53\x65\162\x76\145\x72\40\116\x61\155\x65\40\72\173\173\123\x45\x52\x56\105\x52\175\175\74\x62\x72\57\76\74\x62\x72\x2f\76\40\105\x6d\141\151\154\40\72\x7b\173\105\x4d\101\111\114\x7d\x7d\74\x62\162\x2f\x3e\74\142\x72\57\76\x50\x6c\x75\147\151\156\40\124\171\x70\145\40\x3a\x20\173\173\x50\x4c\x55\x47\x49\x4e\x5f\124\131\x50\x45\175\x7d\x3c\142\162\57\76\x3c\142\162\57\76\40\173\173\x54\x59\x50\x45\175\175\72\40\x5b\x7b\173\x50\114\x55\x47\x49\x4e\x7d\x7d\x20\55\x20\173\x7b\126\105\x52\123\111\117\x4e\175\175\135\x20\x3a\40\x3c\142\x72\57\x3e\74\x62\162\57\x3e\74\163\x74\162\157\156\x67\76\x3c\x65\155\76\x46\145\x65\x64\x62\141\143\x6b\40\x3a\x20\74\57\145\x6d\76\x3c\57\163\164\x72\x6f\x6e\147\x3e\173\x7b\x46\x45\105\x44\102\x41\x43\x4b\x7d\x7d\74\x62\162\57\x3e\74\x62\162\x2f\76\x45\x6e\x61\x62\154\x65\144\40\106\x6f\x72\155\x73\40\x3a\40\x7b\x7b\105\x4e\101\102\114\x45\104\x5f\106\117\x52\x4d\x53\175\175\x3c\x62\162\57\x3e\x3c\x62\x72\x2f\x3e\74\163\164\162\x6f\x6e\x67\76\74\145\x6d\x3e\x43\x6f\x6e\x74\x61\x63\164\40\x6d\x65\72\x20\74\x2f\145\x6d\x3e\x3c\57\163\x74\x72\x6f\x6e\x67\76\173\173\x55\163\145\x72\x5f\143\157\x6e\x73\145\156\164\x7d\x7d\74\x2f\x64\x69\166\x3e\x3c\57\142\157\144\171\76\74\x2f\x68\x74\155\x6c\76";
        return $FX;
    }
    private function mo_validation_feedback_query($wb)
    {
        $fi = sanitize_text_field($wb["\155\151\x6e\x69\157\x72\141\x6e\x67\x65\137\x66\x65\x65\x64\x62\141\x63\x6b\x5f\163\165\x62\155\151\164"]);
        if (!("\x53\x6b\151\160\40\x26\40\104\x65\x61\143\164\151\166\x61\164\145" === $fi)) {
            goto ec;
        }
        deactivate_plugins(array(MOV_PLUGIN_NAME));
        delete_mo_option("\x6d\157\x5f\150\151\144\x65\137\156\x6f\x74\151\x63\x65");
        return;
        ec:
        $pI = strcasecmp(sanitize_text_field($wb["\160\x6c\165\x67\151\x6e\137\x64\145\141\x63\164\x69\x76\x61\x74\145\x64"]), "\164\162\x75\145") === 0;
        $Tm = !$pI ? mo_("\133\40\x50\x6c\x75\x67\151\x6e\40\x46\x65\x65\144\x62\x61\x63\x6b\40\135\40\72\x20") : mo_("\x5b\40\120\154\165\147\151\x6e\40\x44\145\141\x63\x74\151\x76\x61\164\x65\144\x20\x5d");
        $Je = array();
        $V0 = $this->mo_feedback_reasons();
        if (!isset($wb["\x6d\x69\156\151\157\162\141\156\x67\145\137\146\145\x65\144\x62\x61\x63\153\137\x73\x75\142\x6d\x69\x74"])) {
            goto eW;
        }
        if (empty($wb["\162\x65\141\163\157\156"])) {
            goto M8;
        }
        foreach (MoUtility::mo_sanitize_array($wb["\x72\x65\x61\163\157\x6e"]) as $no) {
            $Je[] = $V0[$no];
            ax:
        }
        pW:
        M8:
        eW:
        $mj = implode("\x20\x2c\x20", $Je) . "\40\54\x20" . sanitize_text_field($wb["\161\165\145\162\171\x5f\x66\145\145\x64\142\x61\x63\153"]);
        $En = isset($wb["\x6d\x6f\137\157\x74\x70\x5f\143\157\156\164\141\x63\164\x5f\x62\x61\143\153"]) ? "\131\145\x73" : "\116\157";
        $Jj = $this->get_feedback_html();
        $current_user = wp_get_current_user();
        $Au = MoUtility::micv() ? "\120\x72\145\155\x69\x75\x6d" : "\106\x72\x65\145";
        $XZ = get_mo_option("\x61\x64\155\151\x6e\x5f\x65\x6d\x61\151\x6c");
        $f4 = get_mo_option("\x70\154\x75\147\x69\156\x5f\x61\x63\x74\x69\166\141\x74\151\157\x6e\137\144\x61\164\x65");
        $Nq = round((strtotime(gmdate("\x59\x2d\x6d\55\144\40\150\72\x69\x3a\163\141")) - strtotime($f4)) / (60 * 60 * 24));
        $K3 = "\x3c\x62\x72\x3e\74\142\x72\x3e\104\141\171\163\40\x73\151\x6e\x63\145\x20\101\x63\x74\x69\x76\141\164\x65\144\72\x20" . $Nq;
        $e0 = isset($_SERVER["\123\105\x52\126\x45\x52\x5f\116\x41\115\x45"]) ? sanitize_text_field(wp_unslash($_SERVER["\x53\105\122\126\x45\x52\137\x4e\101\x4d\x45"])) : '';
        $Jj = str_replace("\173\x7b\106\x49\x52\123\124\x5f\x4e\x41\x4d\x45\x7d\x7d", $current_user->first_name, $Jj);
        $Jj = str_replace("\173\173\x4c\101\x53\124\137\116\x41\x4d\x45\x7d\x7d", $current_user->last_name, $Jj);
        $Jj = str_replace("\x7b\x7b\120\x4c\x55\x47\111\116\x5f\124\131\120\x45\175\x7d", MOV_TYPE . "\72" . $Au . $K3, $Jj);
        $Jj = str_replace("\x7b\173\123\x45\x52\x56\105\x52\x7d\175", $e0, $Jj);
        $Jj = str_replace("\x7b\x7b\105\x4d\x41\111\x4c\175\175", $XZ, $Jj);
        $Jj = str_replace("\x7b\x7b\x50\114\x55\x47\x49\x4e\x7d\175", MoConstants::AREA_OF_INTEREST, $Jj);
        $Jj = str_replace("\x7b\173\x56\x45\122\x53\x49\x4f\116\x7d\x7d", MOV_VERSION, $Jj);
        $Jj = str_replace("\x7b\x7b\x54\131\120\105\x7d\175", $Tm, $Jj);
        $Jj = str_replace("\173\173\x46\x45\x45\x44\102\101\103\x4b\175\175", $mj, $Jj);
        $Jj = str_replace("\x7b\x7b\105\116\101\x42\114\x45\x44\137\106\x4f\122\115\123\175\175", $this->enabled_form_list(), $Jj);
        $Jj = str_replace("\x7b\173\125\163\x65\162\137\x63\157\156\163\145\156\x74\x7d\175", $En, $Jj);
        $Fi = MoUtility::send_email_notif($XZ, "\x58\145\143\165\x72\151\x66\x79", MoConstants::FEEDBACK_EMAIL, "\x57\157\162\144\x50\162\x65\x73\x73\40\117\x54\x50\40\126\x65\x72\151\146\151\x63\141\x74\x69\157\156\x20\x50\154\x75\147\x69\156\x20\106\145\x65\144\x62\141\143\153", $Jj, "\x46\x45\105\104\102\101\x43\113");
        if ($Fi) {
            goto gs;
        }
        do_action("\x6d\157\137\162\145\x67\151\163\x74\162\x61\164\x69\x6f\156\137\x73\150\157\167\137\x6d\x65\x73\163\141\147\x65", MoMessages::showMessage(MoMessages::FEEDBACK_ERROR), "\x45\122\x52\x4f\122");
        goto YA;
        gs:
        do_action("\155\157\137\162\145\x67\151\x73\164\162\141\x74\x69\x6f\x6e\x5f\163\150\x6f\167\x5f\x6d\x65\163\163\x61\147\145", MoMessages::showMessage(MoMessages::FEEDBACK_SENT), "\123\125\x43\103\x45\x53\123");
        YA:
        if (!$pI) {
            goto c2;
        }
        deactivate_plugins(array(MOV_PLUGIN_NAME));
        c2:
        delete_mo_option("\x6d\157\137\150\151\x64\145\x5f\x6e\157\164\x69\143\x65");
    }
    public static function mo_check_transactions()
    {
        MoUtility::handle_mo_check_ln(false, get_mo_option("\x61\144\x6d\x69\x6e\137\143\x75\163\164\x6f\x6d\145\x72\x5f\x6b\x65\171"), get_mo_option("\x61\x64\x6d\x69\x6e\x5f\141\x70\151\x5f\153\145\171"));
    }
    private function mo_check_l()
    {
        MoUtility::handle_mo_check_ln(true, get_mo_option("\141\144\x6d\151\156\x5f\143\165\163\164\157\x6d\x65\162\x5f\153\145\171"), get_mo_option("\x61\144\155\x69\x6e\137\x61\160\x69\137\x6b\x65\171"));
    }
    private function mo_configure_sms_template($wb)
    {
        $p2 = GatewayFunctions::instance();
        $Wq = $p2->mo_configure_sms_template($wb);
        $p2->mo_configure_email_template($wb);
        if (!$Wq) {
            goto Pi;
        }
        do_action("\155\x6f\x5f\x72\x65\x67\x69\163\x74\162\141\x74\x69\157\156\x5f\163\150\157\167\x5f\x6d\145\163\x73\x61\x67\145", MoMessages::showMessage(MoMessages::TEMPLATE_GUIDELINE_ALERT), "\123\125\x43\x43\x45\123\x53");
        goto t7;
        Pi:
        do_action("\155\157\137\x72\x65\147\x69\x73\x74\162\141\x74\x69\x6f\x6e\137\x73\x68\157\167\137\155\145\163\x73\141\x67\145", MoMessages::showMessage(MoMessages::MSG_TEMPLATE_SAVED), "\123\x55\x43\x43\105\x53\x53");
        t7:
    }
    private function mo_configure_gateway($wb)
    {
        if (isset($wb["\155\x6f\x5f\143\x75\x73\164\x6f\155\x65\x72\137\166\x61\x6c\151\x64\x61\164\151\x6f\x6e\137\143\x75\163\164\x6f\155\x5f\163\x6d\163\x5f\147\141\164\x65\167\141\x79"]) && empty(sanitize_text_field($wb["\x6d\x6f\137\x63\165\x73\164\x6f\x6d\145\x72\x5f\166\141\x6c\151\144\141\x74\x69\157\156\x5f\x63\x75\x73\x74\157\155\x5f\x73\x6d\x73\x5f\147\141\164\145\x77\x61\171"]))) {
            goto cA;
        }
        do_action("\155\157\137\x72\x65\147\x69\163\164\x72\141\x74\x69\x6f\156\x5f\163\150\x6f\x77\137\155\x65\163\163\x61\x67\x65", MoMessages::showMessage(MoMessages::SMS_TEMPLATE_SAVED), "\123\x55\103\x43\105\x53\x53");
        goto UR;
        cA:
        do_action("\155\x6f\137\162\145\x67\151\163\x74\x72\x61\164\x69\x6f\x6e\x5f\163\x68\x6f\167\x5f\x6d\145\x73\163\141\x67\x65", MoMessages::showMessage(MoMessages::SMS_TEMPLATE_ERROR), "\x45\122\122\117\x52");
        UR:
        $p2 = GatewayFunctions::instance();
        $p2->mo_configure_gateway($wb);
    }
}
nv:
