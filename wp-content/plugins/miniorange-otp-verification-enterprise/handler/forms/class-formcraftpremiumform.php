<?php


namespace OTP\Handler\Forms;

if (defined("\x41\102\x53\120\x41\124\110")) {
    goto bo;
}
exit;
bo:
use mysql_xdevapi\Session;
use OTP\Helper\FormSessionVars;
use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoFormDocs;
use OTP\Helper\MoUtility;
use OTP\Helper\SessionUtils;
use OTP\Objects\FormHandler;
use OTP\Objects\IFormHandler;
use OTP\Objects\VerificationType;
use OTP\Traits\Instance;
use ReflectionException;
if (class_exists("\106\x6f\x72\155\x43\162\x61\x66\x74\120\162\145\155\151\x75\155\x46\x6f\162\x6d")) {
    goto uw;
}
class FormCraftPremiumForm extends FormHandler implements IFormHandler
{
    use Instance;
    protected function __construct()
    {
        $this->is_login_or_social_form = false;
        $this->is_ajax_form = true;
        $this->form_session_var = FormSessionVars::FORMCRAFT;
        $this->type_phone_tag = "\155\x6f\x5f\146\157\x72\x6d\x63\162\141\146\164\137\x70\150\x6f\x6e\145\137\145\x6e\x61\x62\x6c\x65";
        $this->type_email_tag = "\x6d\x6f\137\x66\157\x72\155\143\162\141\x66\x74\x5f\x65\x6d\141\151\154\137\145\156\x61\142\x6c\x65";
        $this->form_key = "\x46\x4f\122\x4d\103\122\x41\106\124\x50\122\x45\115\x49\x55\x4d";
        $this->form_name = mo_("\106\157\162\155\x43\162\x61\146\x74\x20\50\x50\x72\145\155\151\165\x6d\x20\x56\x65\x72\163\x69\157\x6e\51");
        $this->is_form_enabled = get_mo_option("\146\143\x70\x72\x65\155\x69\x75\x6d\x5f\145\x6e\x61\142\154\145");
        $this->phone_form_id = array();
        $this->form_documents = MoFormDocs::FORMCRAFT_PREMIUM;
        parent::__construct();
    }
    public function handle_form()
    {
        if (MoUtility::get_active_plugin_version("\x46\157\x72\155\x43\x72\141\x66\164")) {
            goto RG;
        }
        return;
        RG:
        $this->otp_type = get_mo_option("\146\143\x70\162\x65\155\x69\165\155\x5f\x65\x6e\141\142\x6c\145\x5f\164\x79\160\145");
        $this->form_details = maybe_unserialize(get_mo_option("\146\x63\x70\x72\x65\x6d\x69\x75\x6d\x5f\x6f\x74\160\x5f\x65\156\141\142\154\145\x64"));
        if (!empty($this->form_details)) {
            goto lY;
        }
        return;
        lY:
        if ($this->isFormCraftVersion3Installed()) {
            goto GN;
        }
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\56\156\x66\x6f\162\155\x5f\154\151\x20\x69\x6e\x70\165\x74\x5b\156\x61\155\145\136\75" . $no["\160\150\x6f\x6e\x65\153\x65\x79"] . "\x5d");
            PI:
        }
        Ma:
        goto dc;
        GN:
        foreach ($this->form_details as $j1 => $no) {
            array_push($this->phone_form_id, "\151\156\x70\x75\x74\133\156\x61\x6d\x65\x5e\75" . $no["\x70\150\x6f\x6e\x65\x6b\145\x79"] . "\x5d");
            VQ:
        }
        ze:
        dc:
        add_action("\x77\160\137\x61\152\x61\x78\137\x66\x6f\x72\x6d\143\162\141\146\164\137\163\165\x62\155\x69\164", array($this, "\166\141\154\x69\144\x61\164\x65\x5f\146\x6f\x72\155\x63\x72\141\146\164\x5f\x66\157\x72\155\x5f\x73\165\x62\155\x69\164"), 1);
        add_action("\167\160\137\x61\x6a\x61\x78\137\156\157\x70\162\151\166\137\146\157\162\x6d\143\x72\x61\146\x74\x5f\163\x75\x62\155\151\x74", array($this, "\166\141\x6c\151\x64\141\164\x65\137\x66\x6f\162\155\143\x72\141\146\x74\x5f\x66\x6f\x72\x6d\137\163\165\142\x6d\151\164"), 1);
        add_action("\167\x70\x5f\141\152\x61\170\x5f\146\157\x72\155\x63\x72\x61\x66\164\63\x5f\x66\157\x72\x6d\x5f\163\165\142\x6d\x69\164", array($this, "\166\141\x6c\x69\144\141\164\145\x5f\146\x6f\162\x6d\143\x72\x61\146\x74\137\x66\x6f\162\x6d\x5f\163\x75\142\x6d\x69\x74"), 1);
        add_action("\167\160\x5f\141\x6a\141\170\x5f\x6e\157\160\162\151\166\137\x66\157\162\x6d\x63\x72\141\146\x74\x33\137\x66\157\162\155\137\x73\x75\x62\x6d\151\x74", array($this, "\166\141\154\151\x64\x61\164\145\137\x66\x6f\162\155\x63\162\141\146\164\x5f\x66\157\x72\x6d\x5f\x73\165\x62\155\x69\x74"), 1);
        add_action("\x77\x70\x5f\x65\156\x71\x75\x65\x75\x65\137\163\x63\x72\151\x70\x74\163", array($this, "\x65\156\161\x75\145\165\145\x5f\163\x63\162\151\160\x74\137\157\x6e\x5f\x70\x61\x67\145"));
        $this->routeData();
    }
    private function routeData()
    {
        if (array_key_exists("\146\x6f\x72\155\143\x72\141\x66\164\137\160\x72\145\x6d\137\157\x70\164\x69\157\156", $_GET)) {
            goto TU;
        }
        return;
        TU:
        if (check_ajax_referer($this->nonce, "\x73\145\x63\165\x72\x69\x74\171", false)) {
            goto Gl;
        }
        wp_send_json(MoUtility::create_json("\x4e\157\x74\40\x61\x20\166\141\x6c\x69\x64\40\162\x65\161\x75\x65\163\x74\x20\41", MoConstants::ERROR_JSON_TYPE));
        Gl:
        $od = MoUtility::mo_sanitize_array($_POST);
        switch (trim(isset($_GET["\x66\x6f\x72\x6d\x63\x72\x61\146\x74\137\x70\x72\145\155\137\157\160\164\151\x6f\156"]) ? sanitize_text_field(wp_unslash($_GET["\x66\157\x72\155\x63\x72\141\x66\164\x5f\x70\162\145\x6d\137\157\x70\x74\151\x6f\x6e"])) : '')) {
            case "\155\151\x6e\x69\x6f\x72\141\156\x67\145\55\x66\x6f\x72\155\143\162\141\146\164\x70\x72\145\x6d\x69\x75\155\x2d\x76\x65\x72\x69\146\x79":
                $this->handle_formcraft_form($od);
                goto Fl;
            case "\155\151\156\151\x6f\162\141\x6e\147\x65\55\x66\x6f\x72\x6d\143\x72\x61\146\164\160\162\x65\x6d\151\x75\155\55\x66\157\x72\x6d\x2d\157\x74\x70\55\145\x6e\141\142\154\145\x64":
                wp_send_json($this->isVerificationEnabledForThisForm(isset($od["\x66\157\x72\155\137\x69\144"]) ? sanitize_text_field(wp_unslash($od["\146\157\162\x6d\137\151\144"])) : ''));
                goto Fl;
        }
        IV:
        Fl:
    }
    private function handle_formcraft_form($od)
    {
        if ($this->isVerificationEnabledForThisForm(isset($od["\x66\x6f\162\x6d\137\151\144"]) ? sanitize_text_field(wp_unslash($od["\146\x6f\x72\155\x5f\151\144"])) : '')) {
            goto wR;
        }
        return;
        wR:
        MoUtility::initialize_transaction($this->form_session_var);
        if (strcasecmp($this->otp_type, $this->type_phone_tag) === 0) {
            goto qb;
        }
        $this->send_otp_to_email($od);
        goto Fp;
        qb:
        $this->send_otp_to_phone($od);
        Fp:
    }
    private function send_otp_to_phone($od)
    {
        if (array_key_exists("\165\x73\x65\x72\x5f\x70\x68\x6f\156\145", $od) && !MoUtility::is_blank(sanitize_text_field($od["\165\x73\145\162\137\x70\x68\x6f\x6e\x65"]))) {
            goto D5;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_PHONE), MoConstants::ERROR_JSON_TYPE));
        goto WK;
        D5:
        SessionUtils::add_phone_verified($this->form_session_var, sanitize_text_field($od["\165\x73\145\x72\x5f\160\150\x6f\x6e\x65"]));
        $this->send_challenge("\x74\x65\163\164", '', null, trim($od["\x75\x73\x65\162\x5f\x70\150\157\156\x65"]), VerificationType::PHONE);
        WK:
    }
    private function send_otp_to_email($od)
    {
        if (array_key_exists("\x75\163\x65\162\x5f\145\x6d\x61\x69\x6c", $od) && !MoUtility::is_blank(sanitize_email($od["\165\163\145\162\137\145\x6d\141\x69\x6c"]))) {
            goto tM;
        }
        wp_send_json(MoUtility::create_json(MoMessages::showMessage(MoMessages::ENTER_EMAIL), MoConstants::ERROR_JSON_TYPE));
        goto hB;
        tM:
        SessionUtils::add_email_verified($this->form_session_var, sanitize_email($od["\x75\x73\145\x72\137\145\x6d\x61\x69\154"]));
        $this->send_challenge("\164\145\x73\164", $od["\165\x73\145\162\x5f\x65\x6d\141\x69\x6c"], null, $od["\165\163\x65\162\137\x65\155\x61\x69\154"], VerificationType::EMAIL);
        hB:
    }
    public function validate_formcraft_form_submit()
    {
        $od = Moutility::mo_sanitize_array($_POST);
        $Cx = sanitize_text_field(isset($od["\x69\144"]) ? sanitize_text_field(wp_unslash($od["\x69\x64"])) : '');
        if ($this->isVerificationEnabledForThisForm($Cx)) {
            goto sL;
        }
        return;
        sL:
        $lK = $this->parseSubmittedData($od, $Cx);
        $CY = $this->get_verification_type();
        foreach ($lK as $j1 => $no) {
            if (VerificationType::PHONE === $CY && null !== $lK[$j1]["\x70\x68\x6f\156\145"]) {
                goto kn;
            }
            if (VerificationType::EMAIL === $CY && null !== $lK[$j1]["\145\155\141\151\x6c"]) {
                goto Lk;
            }
            goto OK;
            kn:
            $ye = $lK[$j1]["\160\150\x6f\156\145"]["\166\141\154\165\145"][0];
            $this->checkIfVerificationNotStarted($lK[$j1]["\160\x68\x6f\156\145"]["\146\151\x65\x6c\144"]);
            if (SessionUtils::is_phone_verified_match($this->form_session_var, $ye)) {
                goto IW;
            }
            $this->sendJSONErrorMessage(MoMessages::showMessage(MoMessages::PHONE_MISMATCH), $lK[$j1]["\160\150\x6f\x6e\x65"]["\146\x69\x65\x6c\x64"]);
            IW:
            goto OK;
            Lk:
            $XZ = $lK[$j1]["\x65\x6d\x61\x69\x6c"]["\x76\141\154\x75\x65"];
            $this->checkIfVerificationNotStarted($lK[$j1]["\x65\155\141\151\154"]["\146\x69\x65\154\x64"]);
            if (SessionUtils::is_email_verified_match($this->form_session_var, $XZ)) {
                goto DR;
            }
            $this->sendJSONErrorMessage(MoMessages::showMessage(MoMessages::EMAIL_MISMATCH), $lK[$j1]["\145\x6d\141\151\154"]["\146\x69\145\154\144"]);
            DR:
            OK:
            if (!(null !== $lK[$j1]["\157\x74\x70"])) {
                goto ML;
            }
            $Zb = $lK[$j1]["\157\x74\x70"]["\166\x61\x6c\x75\145"];
            $cy = $lK[$j1]["\157\164\x70"]["\146\x69\x65\x6c\x64"];
            ML:
            Nc:
        }
        nY:
        if (!MoUtility::is_blank($Zb)) {
            goto b2;
        }
        $this->sendJSONErrorMessage(MoUtility::get_invalid_otp_method(), $cy);
        b2:
        SessionUtils::set_form_or_field_id($this->form_session_var, $cy);
        $this->validate_challenge($CY, null, $Zb);
    }
    public function enqueue_script_on_page()
    {
        wp_register_script("\x66\x63\160\162\x65\155\x69\165\155\163\x63\x72\x69\x70\x74", MOV_URL . "\151\156\143\x6c\x75\144\x65\x73\57\152\x73\57\x66\x6f\162\x6d\143\x72\x61\x66\164\160\x72\x65\x6d\x69\x75\x6d\x2e\x6d\151\156\x2e\x6a\163\x3f\x76\x65\162\x73\151\x6f\x6e\75" . MOV_VERSION, array("\x6a\x71\x75\x65\x72\x79"), MOV_VERSION, true);
        wp_localize_script("\146\143\160\x72\145\x6d\151\x75\155\163\143\x72\x69\160\164", "\x6d\x6f\x66\x63\x70\x76\x61\162\x73", array("\151\155\x67\x55\x52\x4c" => MOV_LOADER_URL, "\146\157\x72\x6d\103\x72\x61\x66\164\106\157\162\x6d\x73" => $this->form_details, "\x73\x69\x74\x65\x55\x52\x4c" => site_url(), "\x6f\x74\160\124\171\x70\x65" => $this->otp_type, "\156\157\x6e\143\x65" => wp_create_nonce($this->nonce), "\x62\165\x74\164\x6f\156\x54\x65\170\164" => mo_("\x43\x6c\151\x63\153\x20\150\x65\x72\145\x20\x74\x6f\x20\x73\145\156\x64\40\x4f\x54\120"), "\142\x75\x74\164\x6f\156\124\x69\164\154\145" => $this->otp_type === $this->type_phone_tag ? mo_("\x50\154\145\141\163\x65\x20\145\x6e\164\145\162\x20\141\40\120\150\x6f\x6e\145\40\116\165\x6d\x62\145\x72\x20\x74\x6f\40\x65\156\141\x62\154\x65\x20\x74\x68\151\163\x20\x66\151\x65\x6c\x64\x2e") : mo_("\120\154\145\x61\163\145\40\145\x6e\164\145\x72\x20\x61\156\x20\x65\155\x61\151\154\x20\141\x64\x64\x72\145\x73\x73\x20\164\x6f\x20\x65\x6e\x61\x62\154\x65\x20\164\x68\x69\x73\x20\x66\151\145\154\144\56"), "\141\x6a\141\x78\165\162\154" => wp_ajax_url(), "\164\x79\160\145\120\150\x6f\156\145" => $this->type_phone_tag, "\x63\x6f\x75\x6e\164\x72\x79\x44\162\157\160" => get_mo_option("\163\150\x6f\x77\x5f\x64\162\157\160\x64\157\167\156\x5f\157\156\137\146\x6f\x72\x6d"), "\166\x65\x72\163\151\x6f\156\x33" => $this->isFormCraftVersion3Installed()));
        wp_enqueue_script("\146\x63\160\162\x65\x6d\151\165\x6d\163\x63\162\x69\160\x74");
    }
    private function parseSubmittedData($post, $Cx)
    {
        $od = array();
        $form = $this->form_details[$Cx];
        foreach ($post as $j1 => $no) {
            if (!(strpos($j1, "\146\151\x65\154\144") === false)) {
                goto k_;
            }
            goto ET;
            k_:
            $yV = $this->getValueAndFieldFromPost($od, "\x65\x6d\141\151\154", $j1, str_replace("\x20", "\137", $form["\x65\x6d\141\151\x6c\x6b\x65\x79"]), $no);
            if (!(null !== $yV)) {
                goto cv;
            }
            array_push($od, $yV);
            cv:
            $jh = $this->getValueAndFieldFromPost($od, "\160\x68\157\156\145", $j1, str_replace("\x20", "\137", $form["\160\150\x6f\x6e\145\x6b\x65\x79"]), $no);
            if (!(null !== $jh)) {
                goto zm;
            }
            array_push($od, $jh);
            zm:
            $JW = $this->getValueAndFieldFromPost($od, "\x6f\164\160", $j1, str_replace("\40", "\x5f", $form["\x76\145\162\x69\146\171\x4b\145\x79"]), $no);
            if (!(null !== $JW)) {
                goto zZ;
            }
            array_push($od, $JW);
            zZ:
            ET:
        }
        iB:
        return $od;
    }
    private function getValueAndFieldFromPost($od, $ho, $LB, $Yu, $no)
    {
        if (is_null($od[$Yu]) && strpos($LB, $Yu, 0) !== false) {
            goto d0;
        }
        return;
        goto Hg;
        d0:
        $od[$ho]["\166\x61\154\165\145"] = $this->isFormCraftVersion3Installed() && "\x6f\x74\160" === $ho ? $no[0] : $no;
        $RB = strpos($LB, "\146\151\x65\x6c\144", 0);
        $od[$ho]["\x66\x69\x65\x6c\144"] = $this->isFormCraftVersion3Installed() ? $Yu : substr($LB, $RB, strpos($LB, "\x5f", $RB) - $RB);
        return $od;
        Hg:
    }
    private function isVerificationEnabledForThisForm($Cx)
    {
        return array_key_exists($Cx, $this->form_details);
    }
    private function sendJSONErrorMessage($errors, $SD)
    {
        if ($this->isFormCraftVersion3Installed()) {
            goto dG;
        }
        $Qg["\145\162\162\157\x72\163"] = mo_("\x50\x6c\145\141\163\x65\40\x63\157\x72\x72\x65\x63\164\x20\x74\150\145\40\145\x72\x72\x6f\162\163\x20\141\156\144\40\x74\x72\x79\x20\x61\x67\141\151\x6e");
        $Qg[$SD][0] = $errors;
        goto wz;
        dG:
        $Qg["\x66\x61\x69\x6c\145\x64"] = mo_("\x50\154\145\x61\x73\x65\x20\143\x6f\162\x72\x65\x63\164\x20\x74\150\x65\x20\145\x72\x72\x6f\162\x73\x20\141\x6e\144\x20\164\x72\x79\x20\141\147\141\x69\x6e");
        $Qg["\x65\x72\x72\157\x72\x73"][$SD] = $errors;
        wz:
        echo wp_json_encode($Qg);
        die;
    }
    private function checkIfVerificationNotStarted($r2)
    {
        if (!SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto jG;
        }
        return;
        jG:
        if ($this->otp_type === $this->type_phone_tag) {
            goto vg;
        }
        $this->sendJSONErrorMessage(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE), $r2);
        goto Po;
        vg:
        $this->sendJSONErrorMessage(MoMessages::showMessage(MoMessages::PLEASE_VALIDATE), $r2);
        Po:
    }
    public function handle_failed_verification($rC, $G6, $VG, $CY)
    {
        if (SessionUtils::is_otp_initialized($this->form_session_var)) {
            goto rQ;
        }
        return;
        rQ:
        $BV = SessionUtils::get_form_or_field_id($this->form_session_var);
        $this->sendJSONErrorMessage(MoUtility::get_invalid_otp_method(), $BV);
    }
    public function handle_post_verification($eN, $rC, $G6, $z9, $VG, $Q3, $CY)
    {
        $this->unset_otp_session_variables();
    }
    public function unset_otp_session_variables()
    {
        SessionUtils::unset_session(array($this->tx_session_id, $this->form_session_var));
    }
    public function get_phone_number_selector($hG)
    {
        if (!($this->is_form_enabled() && $this->otp_type === $this->type_phone_tag)) {
            goto cX;
        }
        $hG = array_merge($hG, $this->phone_form_id);
        cX:
        return $hG;
    }
    private function getFieldId($od, $lK)
    {
        foreach ($lK as $form) {
            if (!($form["\145\154\x65\x6d\x65\x6e\164\x44\x65\146\141\165\154\x74\x73"]["\x6d\x61\x69\156\137\x6c\141\142\145\x6c"] === $od)) {
                goto D7;
            }
            return $form["\x69\x64\x65\x6e\164\x69\x66\151\x65\162"];
            D7:
            fp:
        }
        kM:
        return null;
    }
    private function getFormCraftFormDataFromID($Cx)
    {
        global $wpdb;
        $Ed = $wpdb->get_var($wpdb->prepare("\x53\x45\114\105\x43\124\40\155\x65\164\x61\137\142\165\x69\154\144\x65\162\40\106\x52\117\x4d\40{$wpdb->prefix}\x66\157\x72\155\x63\x72\x61\146\x74\x5f\x33\x5f\x66\157\162\x6d\x73\40\127\110\x45\x52\105\x20\x69\144\75\40\45\x73", array($Cx)));
        $Ed = json_decode(stripcslashes($Ed), 1);
        return isset($Ed["\146\151\x65\x6c\x64\x73"]) ? $Ed["\146\151\145\154\x64\163"] : '';
    }
    private function isFormCraftVersion3Installed()
    {
        return MoUtility::get_active_plugin_version("\x46\x6f\162\155\103\162\141\146\164") === 3 ? true : false;
    }
    public function handle_form_options()
    {
        if (MoUtility::are_form_options_being_saved($this->get_form_option())) {
            goto f0;
        }
        return;
        f0:
        if (!(!current_user_can("\x6d\141\156\141\x67\145\x5f\x6f\160\x74\x69\157\x6e\x73") || !check_admin_referer($this->admin_nonce))) {
            goto oY;
        }
        return;
        oY:
        $od = MoUtility::mo_sanitize_array($_POST);
        if (!(isset($od["\155\157\x5f\x63\165\163\164\157\155\x65\x72\137\x76\x61\x6c\151\x64\141\164\x69\157\156\137\146\143\160\x72\x65\x6d\151\165\x6d\x5f\x65\156\x61\142\154\145"]) && !$this->isFormCraftVersion3Installed())) {
            goto Qc;
        }
        $DN = MoMessages::showMessage(MoMessages::PLUGIN_INSTALL, array("\x66\x6f\162\x6d\x6e\141\155\x65" => $this->form_name));
        do_action("\155\157\x5f\162\x65\x67\151\x73\164\162\x61\x74\x69\x6f\156\137\x73\150\x6f\167\x5f\155\x65\163\163\x61\x67\145", $DN, MoConstants::ERROR);
        return;
        Qc:
        $form = array();
        if (!isset($od["\x66\143\160\x72\x65\155\151\x75\x6d\x5f\x66\157\162\155"]["\x66\x6f\162\x6d"])) {
            goto Bl;
        }
        foreach (array_filter($od["\x66\143\160\162\x65\155\151\165\x6d\x5f\146\157\x72\155"]["\x66\157\162\x6d"]) as $j1 => $no) {
            $no = sanitize_text_field($no);
            !$this->isFormCraftVersion3Installed() ? $this->processAndGetFormData($od, $j1, $no, $form) : $this->processAndGetForm3Data($od, $j1, $no, $form);
            v2:
        }
        Sb:
        Bl:
        $this->is_form_enabled = $this->sanitize_form_post("\x66\x63\160\162\x65\155\151\165\x6d\137\x65\x6e\141\x62\x6c\145");
        $this->otp_type = $this->sanitize_form_post("\x66\x63\x70\162\145\155\151\165\x6d\137\145\156\x61\x62\154\145\x5f\164\171\160\x65");
        $this->form_details = !empty($form) ? $form : '';
        update_mo_option("\146\x63\160\162\145\155\151\x75\155\x5f\x65\156\x61\x62\154\x65", $this->is_form_enabled);
        update_mo_option("\146\x63\160\162\x65\x6d\151\x75\155\137\x65\x6e\x61\142\154\x65\137\x74\x79\x70\x65", $this->otp_type);
        update_mo_option("\146\143\x70\162\x65\x6d\151\x75\155\x5f\x6f\x74\x70\x5f\x65\x6e\141\142\154\145\144", maybe_serialize($this->form_details));
    }
    private function processAndGetFormData($post, $j1, $no, &$form)
    {
        $form[$no] = array("\145\x6d\x61\151\x6c\153\145\171" => str_replace("\40", "\40", sanitize_text_field($post["\x66\x63\160\x72\x65\x6d\151\x75\155\137\x66\x6f\x72\x6d"]["\x65\x6d\x61\151\154\153\145\171"][$j1])) . "\x5f\x65\x6d\141\x69\154\137\145\x6d\141\151\154\137", "\x70\x68\157\x6e\x65\x6b\x65\x79" => str_replace("\x20", "\x20", sanitize_text_field($post["\146\x63\x70\x72\145\x6d\x69\x75\155\x5f\x66\x6f\162\x6d"]["\160\150\x6f\x6e\145\153\x65\171"][$j1])) . "\x5f\164\x65\170\164\137", "\x76\145\x72\x69\x66\x79\x4b\145\x79" => str_replace("\40", "\40", sanitize_text_field($post["\146\143\160\x72\145\155\x69\x75\x6d\x5f\146\x6f\162\x6d"]["\166\x65\x72\151\x66\171\x4b\x65\171"][$j1])) . "\x5f\164\x65\x78\x74\137", "\x70\150\157\x6e\145\x5f\163\x68\157\x77" => sanitize_text_field($post["\146\143\x70\x72\145\155\x69\x75\155\x5f\x66\157\162\x6d"]["\x70\x68\157\156\145\x6b\x65\x79"][$j1]), "\x65\155\141\151\x6c\137\x73\x68\x6f\167" => sanitize_text_field($post["\146\x63\160\162\x65\155\151\165\x6d\x5f\x66\x6f\162\155"]["\x65\x6d\141\151\x6c\x6b\145\x79"][$j1]), "\x76\145\162\151\x66\x79\x5f\163\x68\157\x77" => sanitize_text_field($post["\146\x63\x70\x72\145\155\151\x75\155\137\146\x6f\x72\155"]["\x76\145\x72\151\146\171\113\145\x79"][$j1]));
    }
    private function processAndGetForm3Data($od, $j1, $no, &$form)
    {
        $lK = $this->getFormCraftFormDataFromID($no);
        if (!MoUtility::is_blank($lK)) {
            goto ZP;
        }
        return;
        ZP:
        $form[$no] = array("\145\x6d\x61\x69\x6c\153\x65\171" => $this->getFieldId(isset($od["\x66\143\160\162\x65\155\151\x75\155\x5f\x66\x6f\162\155"]["\x65\x6d\141\x69\154\x6b\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\143\x70\162\145\155\151\165\155\x5f\x66\x6f\162\155"]["\145\155\141\151\154\153\145\x79"][$j1])) : '', $lK), "\160\150\x6f\156\145\153\145\171" => $this->getFieldId(isset($od["\146\143\160\162\x65\155\x69\x75\155\137\x66\157\162\x6d"]["\160\150\x6f\156\x65\153\145\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\x63\x70\162\x65\155\x69\165\x6d\137\146\x6f\x72\x6d"]["\x70\x68\157\156\145\x6b\145\x79"][$j1])) : '', $lK), "\x76\x65\x72\x69\146\x79\x4b\145\171" => $this->getFieldId(isset($od["\146\x63\x70\162\145\x6d\x69\165\x6d\x5f\x66\157\162\x6d"]["\x76\x65\x72\x69\x66\x79\113\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\146\x63\160\162\145\x6d\151\165\155\137\x66\x6f\x72\x6d"]["\x76\x65\162\151\146\x79\113\x65\x79"][$j1])) : '', $lK), "\160\150\x6f\x6e\x65\137\x73\x68\157\x77" => isset($od["\x66\143\x70\x72\x65\155\151\x75\155\137\x66\x6f\x72\x6d"]["\x70\x68\157\x6e\x65\153\145\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\143\160\162\145\x6d\151\165\155\137\146\157\162\155"]["\160\x68\157\x6e\145\x6b\145\171"][$j1])) : '', "\145\155\141\x69\154\137\163\x68\x6f\x77" => isset($od["\146\x63\160\162\145\155\x69\x75\155\137\146\157\162\155"]["\145\155\x61\151\x6c\153\x65\x79"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\x63\x70\162\145\155\151\x75\x6d\x5f\x66\157\x72\155"]["\x65\x6d\141\151\154\x6b\145\171"][$j1])) : '', "\x76\x65\x72\151\x66\x79\x5f\x73\x68\x6f\x77" => isset($od["\x66\x63\160\162\145\x6d\151\165\x6d\x5f\x66\x6f\x72\x6d"]["\166\145\x72\x69\146\x79\x4b\145\171"][$j1]) ? sanitize_text_field(wp_unslash($od["\x66\x63\x70\162\x65\155\x69\165\x6d\x5f\146\157\162\155"]["\x76\145\162\x69\146\x79\x4b\145\171"][$j1])) : '');
    }
}
uw:
