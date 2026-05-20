<?php


namespace OTP\Helper;

use OTP\Objects\FormHandler;
use OTP\Traits\Instance;
if (defined("\101\102\123\x50\101\124\110")) {
    goto ji_;
}
exit;
ji_:
if (class_exists("\106\157\x72\155\114\151\x73\164")) {
    goto ahH;
}
final class FormList
{
    use Instance;
    private $forms;
    private $important_forms;
    private $enabled_forms;
    private function __construct()
    {
        $this->forms = array();
    }
    public function add($j1, $form)
    {
        $this->forms[$j1] = $form;
        if (!$form->is_form_enabled()) {
            goto lgg;
        }
        $this->enabled_forms[$j1] = $form;
        lgg:
    }
    public function get_list()
    {
        return $this->forms;
    }
    public function get_important_forms_list()
    {
        $this->important_forms = array("\127\x50\137\x44\105\x46\101\125\x4c\124\x5f\114\117\x47\111\116", "\x57\x43\137\122\x45\x47\137\106\117\122\115", "\127\x43\137\103\x48\105\103\113\117\x55\124\137\x46\x4f\x52\x4d", "\x57\103\137\x4e\105\127\x5f\103\110\x45\103\113\x4f\125\x54\x5f\106\117\x52\115", "\107\x52\101\x56\x49\124\x59\137\x46\117\x52\x4d", "\116\x49\116\112\101\x5f\106\x4f\x52\x4d\x5f\x41\112\x41\130", "\103\x46\x37\x5f\x46\x4f\122\115", "\106\x4f\x52\x4d\111\116\101\124\x4f\x52", "\127\120\106\117\122\x4d\123", "\x55\114\x54\x49\x4d\x41\124\x45\x5f\106\x4f\122\115", "\115\x4f\x5f\114\x4f\107\111\x4e\137\122\105\107\x5f\x55\x53\x49\x4e\107\137\x50\x48\117\116\105\x5f\106\x4f\122\115");
        return $this->important_forms;
    }
    public function get_enabled_forms()
    {
        return $this->enabled_forms;
    }
}
ahH:
