<?php


namespace ROC;

if (defined("\x41\102\x53\x50\x41\x54\x48")) {
    goto N7;
}
exit;
N7:
if (class_exists("\122\143\123\160\x6c\x43\x6c\x61\163\163\114\x6f\141\x64\x65\x72")) {
    goto bv;
}
final class RcSplClassLoader
{
    private $file_extension = "\56\160\x68\160";
    private $namespace;
    private $include_path;
    private $namespace_separator = "\134";
    public function __construct($gv = null, $Iw = null)
    {
        $this->namespace = $gv;
        $this->include_path = $Iw;
    }
    public function register()
    {
        spl_autoload_register(array($this, "\x6c\157\x61\x64\137\x63\154\141\x73\x73"));
    }
    public function unregister()
    {
        spl_autoload_unregister(array($this, "\154\x6f\141\144\x5f\143\x6c\141\163\163"));
    }
    public function load_class($zG)
    {
        if (!(null === $this->namespace || $this->is_same_namespace($zG))) {
            goto XI;
        }
        $LO = '';
        $Mh = '';
        $MC = strripos($zG, $this->namespace_separator);
        if (!(false !== $MC)) {
            goto FX;
        }
        $Mh = strtolower(substr($zG, 0, $MC));
        $zG = substr($zG, $MC + 1);
        $LO = str_replace($this->namespace_separator, DIRECTORY_SEPARATOR, $Mh) . DIRECTORY_SEPARATOR;
        FX:
        $Ec = strtolower($zG);
        $LO .= str_replace("\137", DIRECTORY_SEPARATOR, "\x63\x6c\141\163\x73\x2d" . $Ec) . $this->file_extension;
        $qz = str_replace("\162\157\143", MO_ROC_NAME, $LO);
        if (null !== $this->include_path) {
            goto e5;
        }
        require $qz;
        goto Rn;
        e5:
        require $this->include_path . DIRECTORY_SEPARATOR . $qz;
        Rn:
        XI:
    }
    private function is_same_namespace($zG)
    {
        return substr($zG, 0, strlen($this->namespace . $this->namespace_separator)) === $this->namespace . $this->namespace_separator;
    }
}
bv:
