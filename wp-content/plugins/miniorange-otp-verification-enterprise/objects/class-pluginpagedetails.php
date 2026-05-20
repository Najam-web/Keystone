<?php


namespace OTP\Objects;

if (defined("\101\102\x53\x50\101\124\110")) {
    goto Ro3;
}
exit;
Ro3:
if (class_exists("\x50\154\x75\147\151\x6e\120\141\147\x65\104\145\x74\x61\x69\154\x73")) {
    goto Tkt;
}
class PluginPageDetails
{
    public function __construct($DpI, $S7w, $f8I, $Kh2, $Zhk, $Bx, $wv, $Cx, $B_W = '', $XgD = true)
    {
        $this->page_title = $DpI;
        $this->menu_slug = $S7w;
        $this->menu_title = $f8I;
        $this->tab_name = $Kh2;
        $this->icon = $Zhk;
        $this->url = add_query_arg(array("\160\141\x67\145" => $this->menu_slug), $Bx);
        $this->url = remove_query_arg(array("\141\x64\x64\x6f\x6e", "\146\157\x72\155", "\163\x6d\x73", "\163\x75\142\x70\141\x67\x65"), $this->url);
        $this->view = $wv;
        $this->id = $Cx;
        $this->show_in_nav = $XgD;
        $this->css = $B_W;
    }
    public $page_title;
    public $menu_slug;
    public $menu_title;
    public $tab_name;
    public $url;
    public $view;
    public $icon;
    public $id;
    public $show_in_nav;
    public $css;
}
Tkt:
