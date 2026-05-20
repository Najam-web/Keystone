<?php


namespace OTP\Helper;

if (defined("\x41\102\123\x50\101\124\x48")) {
    goto Adb;
}
exit;
Adb:
use OTP\MoInit;
use OTP\Objects\TabDetails;
use OTP\Traits\Instance;
if (class_exists("\x4d\145\x6e\165\111\x74\145\x6d\x73")) {
    goto mQV;
}
final class MenuItems
{
    use Instance;
    private $callback;
    private $menu_slug;
    private $menu_logo;
    private $tab_details;
    private function __construct()
    {
        $this->callback = array(MoInit::instance(), "\155\157\x5f\x63\165\x73\x74\x6f\x6d\145\162\137\x76\141\154\x69\x64\x61\x74\151\x6f\156\x5f\157\x70\x74\x69\x6f\x6e\163");
        $this->menu_logo = MOV_ICON;
        $jC = TabDetails::instance();
        $this->tab_details = $jC->tab_details;
        $this->menu_slug = $jC->parent_slug;
        $this->add_main_menu();
        $this->add_sub_menus();
    }
    private function add_main_menu()
    {
        add_menu_page("\117\x54\120\x20\x56\x65\162\x69\x66\151\x63\x61\x74\x69\x6f\x6e", "\117\x54\x50\40\126\x65\162\151\146\x69\x63\x61\164\151\157\156", "\155\141\x6e\x61\x67\x65\137\x6f\x70\x74\151\157\156\163", $this->menu_slug, $this->callback, $this->menu_logo);
    }
    private function add_sub_menus()
    {
        foreach ($this->tab_details as $Od) {
            add_submenu_page($this->menu_slug, $Od->page_title, $Od->menu_title, "\155\x61\156\x61\x67\x65\137\x6f\x70\164\151\x6f\x6e\163", $Od->menu_slug, $this->callback);
            IvO:
        }
        F_u:
    }
}
mQV:
