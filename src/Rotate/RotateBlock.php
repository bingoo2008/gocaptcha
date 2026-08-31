<?php
// src/Rotate/RotateBlock.php
namespace Phgors\GoCaptcha\Rotate;

final class RotateBlock
{
    private $angle;

    public function __construct($angle)
    {
        $this->angle = $angle;
    }

    public function getAngle() { return $this->angle; }

    public function toArray() { return ['angle' => $this->angle]; }
}
