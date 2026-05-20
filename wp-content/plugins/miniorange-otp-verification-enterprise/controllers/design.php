<?php


if (defined("\x41\102\x53\x50\101\124\110")) {
    goto b9;
}
exit;
b9:
use OTP\Helper\Templates\DefaultPopup;
use OTP\Helper\Templates\ErrorPopup;
use OTP\Helper\Templates\ExternalPopup;
use OTP\Helper\Templates\UserChoicePopup;
use OTP\Objects\Template;
$jt = DefaultPopup::instance();
$pi = UserChoicePopup::instance();
$Ls = ExternalPopup::instance();
$lc = ErrorPopup::instance();
$n0 = $jt->get_nonce_value();
$Uc = "\x70\x6f\x70\104\x65\163\151\x67\x6e\x53\165\142\x54\141\142" !== $ov ? "\150\x69\144\144\x65\x6e" : '';
$Zv = $jt->get_template_key();
$B0 = $pi->get_template_key();
$S5 = $Ls->get_template_key();
$HS = $lc->get_template_key();
$vM = maybe_unserialize(get_mo_option("\143\165\x73\164\x6f\155\137\x70\157\x70\165\x70\x73"));
$TV = $vM[$jt->get_template_key()];
$KO = $vM[$Ls->get_template_key()];
$h2 = $vM[$pi->get_template_key()];
$tH = $vM[$lc->get_template_key()];
$sT = Template::$template_editor;
$UE = $dT->get_nonce_value();
$lT = $jt->get_template_editor_id();
$Og = array_merge($sT, array("\x74\x65\170\164\x61\162\145\141\137\x6e\x61\155\x65" => $lT, "\x65\x64\151\164\157\x72\137\x68\145\151\147\x68\x74" => 400));
$ME = $pi->get_template_editor_id();
$ew = array_merge($sT, array("\164\145\170\164\141\162\145\141\x5f\x6e\x61\x6d\145" => $ME, "\145\144\x69\164\157\162\137\150\x65\151\147\x68\164" => 400));
$en = $Ls->get_template_editor_id();
$Fe = array_merge($sT, array("\164\x65\x78\164\141\162\145\x61\x5f\156\x61\x6d\145" => $en, "\x65\x64\x69\x74\x6f\x72\137\x68\x65\x69\x67\150\x74" => 400));
$Cw = $lc->get_template_editor_id();
$OZ = array_merge($sT, array("\164\x65\170\164\141\x72\145\x61\137\x6e\x61\155\145" => $Cw, "\145\144\x69\164\x6f\162\x5f\150\145\151\147\150\164" => 400));
$MQ = str_replace("\173\x7b\103\x4f\x4e\124\x45\116\124\175\175", "\x3c\151\x6d\x67\40\x73\x72\143\x3d\47" . MOV_LOADER_URL . "\47\x3e", $jt->pane_content);
$aI = "\74\163\x70\141\x6e\x20\x73\x74\x79\154\145\75\47\146\157\x6e\x74\x2d\163\151\172\145\x3a\40\x31\56\x33\x65\x6d\73\x27\76" . "\120\122\105\126\111\105\127\40\x50\x41\116\x45\74\x62\x72\x2f\x3e\74\142\x72\57\76" . "\74\x2f\x73\160\x61\x6e\76" . "\x3c\x73\160\141\156\x3e" . "\x43\x6c\x69\143\x6b\x20\157\x6e\40\x74\x68\145\x20\x50\x72\x65\x76\151\145\167\40\142\x75\164\x74\157\x6e\40\141\x62\x6f\166\145\40\x74\x6f\40\x63\150\x65\x63\x6b\40\150\x6f\167\40\x79\x6f\x75\162\40\x70\x6f\x70\165\x70\40\x77\x6f\x75\x6c\x64\x20\x6c\x6f\x6f\153\x20\154\x69\x6b\145\56" . "\x3c\57\163\x70\141\x6e\76";
$aI = str_replace("\x7b\173\115\x45\x53\123\x41\107\x45\175\x7d", $aI, $jt->message_div);
$DN = str_replace("\x7b\173\103\117\116\x54\x45\116\x54\x7d\175", $aI, $jt->pane_content);
$p8 = get_mo_option("\163\145\x6c\145\143\x74\145\144\137\160\x6f\x70\165\x70") ? get_mo_option("\163\x65\x6c\x65\143\x74\145\144\137\x70\x6f\x70\x75\160") : "\x44\145\146\141\165\154\x74";
$UH = array("\104\x65\x66\141\x75\154\x74" => array("\150\x69\144\x64\145\x6e" => "\144\x69\163\x70\154\141\x79\72\x6e\157\156\x65", "\163\x65\x6c\x65\143\164\x65\x64" => '', "\x69\x64" => "\x6d\x6f\137\164\145\x6d\x70\154\141\x74\145\137\157\160\x74\x69\x6f\156\x5f\x64\145\x66\x61\x75\154\164"), "\x53\164\x72\145\x61\153\x79" => array("\150\151\x64\x64\x65\156" => "\144\x69\x73\160\154\x61\171\72\x6e\157\x6e\x65", "\x73\145\x6c\x65\143\x74\x65\144" => '', "\x69\x64" => "\155\x6f\137\164\x65\155\160\x6c\x61\x74\x65\x5f\x6f\160\164\x69\x6f\156\x5f\x73\164\162\145\x61\x6b\x79"), "\x43\x61\164\x63\x68\x79" => array("\x68\151\x64\x64\145\156" => "\144\x69\163\160\x6c\141\171\x3a\156\x6f\156\x65", "\163\145\154\x65\x63\164\145\x64" => '', "\x69\x64" => "\155\157\x5f\164\145\x6d\x70\x6c\x61\x74\x65\x5f\x6f\x70\x74\x69\157\156\x5f\143\x61\x74\x63\150\171"));
$UH[$p8]["\150\x69\144\x64\x65\156"] = '';
$UH[$p8]["\x73\145\154\x65\143\164\x65\144"] = "\163\145\154\x65\143\164\x65\x64";
require_once MOV_DIR . "\166\x69\145\167\x73\x2f\144\x65\x73\151\147\x6e\x2e\160\x68\160";
