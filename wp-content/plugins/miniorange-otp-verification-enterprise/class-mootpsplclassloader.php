<?php


namespace OTP;

if (defined("\101\x42\123\120\101\x54\x48")) {
    goto WG;
}
exit;
WG:
if (class_exists("\115\x6f\117\x54\120\x53\x70\x6c\x43\x6c\141\163\163\x4c\x6f\x61\144\145\x72")) {
    goto pZ;
}
final class MoOTPSplClassLoader
{
    private $file_extension = "\x2e\x70\x68\160";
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
        spl_autoload_register(array($this, "\x6c\x6f\141\144\x5f\x63\154\141\163\163"));
    }
    public function unregister()
    {
        spl_autoload_unregister(array($this, "\x6c\x6f\x61\144\x5f\143\154\x61\x73\x73"));
    }
    public function load_class($zG)
    {
        if (!(null === $this->namespace || $this->is_same_namespace($zG))) {
            goto pY;
        }
        $LO = '';
        $Mh = '';
        $MC = strripos($zG, $this->namespace_separator);
        if (!(false !== $MC)) {
            goto P2;
        }
        $Mh = strtolower(substr($zG, 0, $MC));
        $zG = substr($zG, $MC + 1);
        $LO = str_replace($this->namespace_separator, DIRECTORY_SEPARATOR, $Mh) . DIRECTORY_SEPARATOR;
        P2:
        $Ec = strtolower($zG);
        $LO .= str_replace("\137", DIRECTORY_SEPARATOR, "\143\x6c\x61\x73\x73\55" . $Ec) . $this->file_extension;
        $qz = str_replace("\x6f\x74\160", MOV_NAME, $LO);
        if (null !== $this->include_path) {
            goto mJ;
        }
        require $qz;
        goto XZ;
        mJ:
        require $this->include_path . DIRECTORY_SEPARATOR . $qz;
        XZ:
        pY:
    }
    private function is_same_namespace($zG)
    {
        return substr($zG, 0, strlen($this->namespace . $this->namespace_separator)) === $this->namespace . $this->namespace_separator;
    }
}
pZ:
