<?php
// src/Slide/Block.php
namespace Phgors\GoCaptcha\Slide;

final class Block
{
    private $x;
    private $y;
    private $width;
    private $height;
    private $angle;

    public function __construct($x, $y, $width, $height, $angle)
    {
        $this->x = $x;
        $this->y = $y;
        $this->width = $width;
        $this->height = $height;
        $this->angle = $angle;
    }

    public function getX() { return $this->x; }
    public function getY() { return $this->y; }
    public function getWidth() { return $this->width; }
    public function getHeight() { return $this->height; }
    public function getAngle() { return $this->angle; }

    public function toArray()
    {
        return ['x' => $this->x, 'y' => $this->y, 'width' => $this->width, 'height' => $this->height, 'angle' => $this->angle];
    }
}
