<?php
namespace Phgors\GoCaptcha\Base;

final class Size
{
    private $width;
    private $height;

    public function __construct($width, $height)
    {
        if ($width <= 0 || $height <= 0) {
            throw new \InvalidArgumentException('尺寸必须为正数');
        }
        $this->width = $width;
        $this->height = $height;
    }

    public function getWidth()
    {
        return $this->width;
    }

    public function getHeight()
    {
        return $this->height;
    }
}
