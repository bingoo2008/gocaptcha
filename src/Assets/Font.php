<?php
namespace Phgors\GoCaptcha\Assets;

final class Font
{
    private $path;
    private $size;

    public function __construct($path, $size = 24)
    {
        $this->path = $path;
        $this->size = $size;
    }

    public function getPath() { return $this->path; }
    public function getSize() { return $this->size; }
}
