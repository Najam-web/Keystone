<?php


namespace OTP\Objects;

use OTP\Helper\MoConstants;
use OTP\Helper\MoMessages;
use OTP\Helper\MoUtility;
if (defined("\101\x42\123\120\101\x54\110")) {
    goto vru;
}
exit;
vru:
if (class_exists("\124\x65\155\x70\x6c\141\164\x65")) {
    goto CN4;
}
abstract class Template extends BaseActionHandler implements MoITemplate
{
    protected $key;
    protected $template_editor_id;
    protected $nonce;
    protected $preview = false;
    protected $jquery_url;
    protected $img;
    public $pane_content;
    public $message_div;
    protected $success_message_div;
    public static $template_editor = array("\167\x70\x61\165\164\157\160" => false, "\x6d\145\144\x69\141\137\142\x75\164\164\157\x6e\x73" => false, "\164\145\170\164\141\x72\145\141\137\x72\x6f\167\x73" => 20, "\x74\x61\x62\x69\156\x64\145\170" => '', "\164\141\142\146\x6f\x63\x75\x73\x5f\x65\154\145\155\145\x6e\164\163" => "\72\x70\162\145\x76\54\72\x6e\x65\x78\x74", "\x65\144\151\164\157\162\x5f\x63\x73\163" => '', "\x65\x64\151\164\157\162\x5f\x63\x6c\141\163\163" => '', "\164\x65\x65\156\171" => false, "\144\146\167" => false, "\x74\x69\156\x79\155\143\145" => false, "\161\165\x69\143\153\164\141\147\163" => true);
    protected $required_tags = array("\x7b\173\x4a\x51\125\x45\122\x59\175\x7d", "\x7b\x7b\x47\x4f\x5f\x42\x41\x43\x4b\x5f\x41\103\x54\x49\x4f\x4e\x5f\x43\101\x4c\x4c\x7d\x7d", "\173\173\106\x4f\x52\x4d\x5f\111\x44\x7d\x7d", "\173\173\x52\105\x51\125\111\x52\x45\104\x5f\x46\x49\105\x4c\x44\x53\x7d\175", "\173\173\x52\x45\x51\x55\x49\x52\105\104\x5f\x46\117\122\115\123\x5f\x53\103\x52\x49\120\124\123\x7d\175");
    protected function __construct()
    {
        parent::__construct();
        $this->jquery_url = '';
        $this->img = "\74\x64\151\166\x20\163\x74\171\x6c\x65\x3d\x27\144\x69\163\x70\154\x61\171\72\x74\x61\x62\154\x65\73\x74\x65\x78\164\55\x61\154\x69\147\x6e\x3a\x63\145\x6e\x74\145\162\x3b\47\76" . "\x3c\x69\x6d\x67\40\163\162\x63\75\x27\173\173\x4c\117\x41\x44\105\122\137\x43\123\126\x7d\175\47\76" . "\74\x2f\x64\151\166\x3e";
        $this->pane_content = "\x3c\x64\151\166\x20\163\x74\x79\154\x65\x3d\x27\164\145\x78\x74\x2d\141\154\x69\147\156\72\x63\x65\x6e\164\145\162\x3b\167\x69\144\x74\x68\x3a\x20\x31\60\x30\x25\73\x68\145\151\147\150\x74\x3a\x20\64\x35\x30\x70\170\73\x64\151\163\160\154\141\171\x3a\x20\142\x6c\x6f\143\x6b\x3b" . "\x6d\141\162\147\x69\x6e\x2d\164\157\160\72\40\x32\x30\x25\x3b\166\x65\162\164\151\143\x61\x6c\x2d\141\154\x69\x67\156\72\40\155\x69\144\x64\154\145\x3b\47\x3e" . "\173\173\x43\117\x4e\124\105\116\x54\175\x7d" . "\74\57\x64\x69\166\x3e";
        $this->message_div = "\74\x64\x69\x76\x20\163\x74\171\154\145\x3d\x27\146\x6f\156\164\x2d\x77\145\x69\147\x68\164\x3a\x20\66\x30\60\73" . "\146\157\156\164\55\x66\x61\x6d\151\154\171\x3a\x53\145\x67\157\x65\x20\125\x49\54\110\x65\154\166\145\164\151\x63\x61\x20\116\145\x75\x65\54\163\141\x6e\163\x2d\163\145\162\151\x66\x3b" . "\143\x6f\x6c\157\x72\x3a\142\x6c\141\x63\153\73\47\76" . "\173\x7b\x4d\105\x53\123\x41\x47\x45\175\x7d" . "\74\x2f\x64\x69\166\76";
        $this->success_message_div = "\x3c\x64\x69\166\40\163\x74\x79\x6c\x65\x3d\47\146\x6f\x6e\164\x2d\163\164\x79\154\x65\72\x20\151\164\x61\154\151\143\x3b\146\x6f\x6e\164\x2d\x77\x65\x69\x67\x68\164\x3a\x20\66\60\x30\x3b\143\x6f\x6c\157\162\x3a\x20\43\x32\63\62\70\x32\144\x3b" . "\146\157\156\164\55\x66\141\155\151\154\171\72\123\x65\147\x6f\145\x20\125\x49\x2c\110\145\x6c\x76\145\164\151\143\x61\40\116\145\165\x65\54\x73\141\156\163\55\163\x65\x72\151\146\73\143\x6f\x6c\x6f\162\72\43\x31\x33\x38\141\x33\144\73\47\x3e" . "\173\x7b\x4d\x45\x53\123\101\x47\105\x7d\175" . "\74\x2f\x64\151\166\76\15\xa\x9\x9\11\11\11\x9\11\x9";
        $this->img = str_replace("\x7b\173\114\117\101\x44\x45\x52\x5f\103\123\x56\175\175", MOV_LOADER_URL, $this->img);
        $this->nonce = "\155\x6f\x5f\160\157\x70\165\x70\x5f\157\160\164\x69\157\x6e\x73";
        add_filter("\x6d\157\137\x74\145\x6d\x70\154\141\x74\145\x5f\x64\x65\x66\x61\x75\154\x74\163", array($this, "\x67\x65\x74\137\x64\145\146\x61\165\x6c\164\163"), 1, 1);
        add_filter("\x6d\x6f\137\x74\145\x6d\160\x6c\141\x74\x65\x5f\x62\165\151\x6c\144", array($this, "\x62\165\x69\154\x64"), 1, 5);
        add_action("\x61\144\155\x69\156\x5f\x70\x6f\163\x74\137\155\157\137\x70\162\145\166\x69\145\167\x5f\160\x6f\x70\x75\x70", array($this, "\163\150\x6f\x77\x5f\160\x72\145\x76\151\x65\x77"));
        add_action("\141\144\155\151\156\137\160\157\x73\x74\x5f\x6d\x6f\x5f\x70\157\x70\x75\160\x5f\163\141\166\x65", array($this, "\163\141\166\145\137\160\x6f\x70\165\x70"));
        add_action("\141\144\x6d\x69\x6e\137\160\157\x73\164\137\x6d\157\x5f\x70\157\x70\x75\x70\137\x72\x65\163\x65\164", array($this, "\x72\145\x73\145\164\137\160\x6f\x70\165\x70"));
    }
    public function show_preview()
    {
        if (!(array_key_exists("\x70\x6f\x70\x75\160\164\x79\160\x65", $_POST) && sanitize_text_field(wp_unslash($_POST["\160\x6f\160\x75\x70\164\x79\160\x65"])) !== $this->get_template_key())) {
            goto Fh7;
        }
        return;
        Fh7:
        if (!(!current_user_can("\155\141\156\141\x67\145\137\157\160\x74\x69\x6f\156\163") || !check_admin_referer($this->nonce))) {
            goto rjT;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        rjT:
        $od = MoUtility::mo_sanitize_array($_POST);
        $DN = "\74\x69\76" . mo_("\x50\157\x70\x55\160\40\115\x65\x73\x73\141\147\145\40\163\x68\157\x77\163\40\x75\x70\40\150\x65\162\x65\x2e") . "\x3c\57\151\x3e";
        $CY = VerificationType::TEST;
        if (isset($_POST[$this->get_template_editor_id()])) {
            goto iu8;
        }
        return;
        iu8:
        $FX = wp_unslash($_POST[$this->get_template_editor_id()]);
        $this->validateRequiredFields($FX);
        $pC = false;
        $this->preview = true;
        $V5Z = $this->parse($FX, $DN, $CY, $pC);
        $V5Z = preg_replace("\43\74\x73\x63\x72\x69\x70\164\x28\x2e\52\x3f\51\76\50\x2e\52\x3f\x29\74\57\x73\x63\162\x69\160\164\x3e\x23\x69\x73", '', $V5Z);
        $V5Z = preg_replace("\x23\157\156\143\x6c\x69\x63\x6b\134\x73\x2a\75\134\x73\52\133\42\x27\x5d\56\52\x3f\x5b\x22\47\x5d\43\x69\163", '', $V5Z);
        wp_send_json(MoUtility::create_json($V5Z, MoConstants::SUCCESS_JSON_TYPE));
    }
    public function save_popup()
    {
        if (!(!current_user_can("\x6d\141\156\x61\147\145\137\157\x70\164\151\x6f\156\x73") || !check_admin_referer($this->nonce))) {
            goto UC4;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        return;
        UC4:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ($this->isTemplateType($od)) {
            goto ZHU;
        }
        return;
        ZHU:
        if (isset($_POST[$this->get_template_editor_id()])) {
            goto afP;
        }
        return;
        afP:
        $FX = htmlspecialchars(wp_unslash($_POST[$this->get_template_editor_id()]));
        $this->validateRequiredFields($FX);
        $vM = maybe_unserialize(get_mo_option("\x63\x75\x73\164\x6f\155\x5f\160\x6f\160\x75\x70\x73"));
        $vM[$this->get_template_key()] = $FX;
        update_mo_option("\x63\x75\x73\164\157\155\x5f\160\x6f\x70\165\160\163", $vM);
        wp_send_json(MoUtility::create_json($this->showSuccessMessage(MoMessages::showMessage(MoMessages::TEMPLATE_SAVED)), MoConstants::SUCCESS_JSON_TYPE));
    }
    public function reset_popup()
    {
        if (!(!current_user_can("\155\x61\156\x61\147\x65\137\157\160\164\x69\x6f\156\x73") || !check_admin_referer($this->nonce))) {
            goto Xl3;
        }
        wp_die(esc_attr(MoMessages::showMessage(MoMessages::INVALID_OP)));
        return;
        Xl3:
        $od = MoUtility::mo_sanitize_array($_POST);
        if ($this->isTemplateType($od)) {
            goto iiw;
        }
        return;
        iiw:
        if (isset($_POST[$this->get_template_editor_id()])) {
            goto bsP;
        }
        return;
        bsP:
        $GG = apply_filters("\x6d\x6f\x5f\x74\145\x6d\x70\x6c\141\164\x65\x5f\144\145\146\x61\x75\154\164\163", array());
        $nWw = maybe_unserialize(get_mo_option("\x63\x75\x73\x74\x6f\155\137\x70\157\160\x75\160\x73"));
        $nWw[$this->get_template_key()] = $GG[$this->get_template_key()];
        if (!($this->get_template_key() === "\104\x45\x46\101\x55\114\x54")) {
            goto yOA;
        }
        update_mo_option("\163\145\x6c\145\143\164\x65\x64\137\160\x6f\160\x75\x70", "\104\x65\x66\x61\165\x6c\164");
        yOA:
        update_mo_option("\143\165\163\164\x6f\x6d\x5f\160\x6f\x70\165\x70\163", $nWw);
        wp_send_json(MoUtility::create_json(array("\x6d\x65\x73\163\x61\147\x65" => $this->showSuccessMessage(MoMessages::showMessage(MoMessages::TEMPLATE_RESET)), "\x74\145\x6d\160\154\x61\164\x65" => $GG[$this->get_template_key()]), MoConstants::SUCCESS_JSON_TYPE));
    }
    public function build($FX, $GOt, $DN, $CY, $pC)
    {
        if (!(strcasecmp($GOt, $this->get_template_key()) !== 0)) {
            goto Ir0;
        }
        return $FX;
        Ir0:
        $vM = maybe_unserialize(get_mo_option("\143\x75\x73\x74\x6f\155\137\160\x6f\x70\165\160\163"));
        $FX = $vM[$this->get_template_key()];
        return $this->parse($FX, $DN, $CY, $pC);
    }
    protected function validateRequiredFields($FX)
    {
        foreach ($this->required_tags as $Vi) {
            if (!(strpos($FX, $Vi) === false)) {
                goto dec;
            }
            $DN = str_replace("\x7b\x7b\x4d\x45\123\123\101\x47\105\x7d\175", MoMessages::showMessage(MoMessages::REQUIRED_TAGS, array("\x54\101\107" => $Vi)), $this->message_div);
            wp_send_json(MoUtility::create_json(str_replace("\173\173\x43\117\x4e\124\x45\x4e\x54\175\x7d", $DN, $this->pane_content), MoConstants::ERROR_JSON_TYPE));
            dec:
            h0U:
        }
        X6X:
        if (!MoUtility::check_for_script_tags($FX)) {
            goto UEk;
        }
        $DN = str_replace("\x7b\173\x4d\105\123\x53\101\107\x45\175\x7d", MoMessages::showMessage(MoMessages::INVALID_SCRIPTS), $this->message_div);
        wp_send_json(MoUtility::create_json(str_replace("\173\x7b\103\x4f\116\124\105\x4e\x54\x7d\175", $DN, $this->pane_content), MoConstants::ERROR_JSON_TYPE));
        UEk:
    }
    protected function showSuccessMessage($DN)
    {
        $DN = str_replace("\173\173\x4d\x45\x53\x53\x41\x47\105\x7d\175", $DN, $this->success_message_div);
        return str_replace("\173\173\103\x4f\116\124\105\116\124\x7d\x7d", $DN, $this->pane_content);
    }
    protected function showMessage($DN)
    {
        $DN = str_replace("\x7b\173\115\105\123\123\x41\x47\x45\x7d\x7d", $DN, $this->message_div);
        return str_replace("\173\173\x43\117\x4e\x54\105\116\124\175\175", $DN, $this->pane_content);
    }
    protected function isTemplateType($od)
    {
        return array_key_exists("\160\157\x70\165\x70\x74\x79\x70\x65", $od) && strcasecmp($od["\x70\x6f\x70\x75\160\164\171\160\145"], $this->get_template_key()) === 0;
    }
    public function get_template_key()
    {
        return $this->key;
    }
    public function get_template_editor_id()
    {
        return $this->template_editor_id;
    }
}
CN4:
