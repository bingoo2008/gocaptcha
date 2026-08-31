<?php
// src/Rotate/RotateOptions.php
namespace Phgors\GoCaptcha\Rotate;

use Phgors\GoCaptcha\Base\RangeVal;

final class RotateOptions
{
    private $imageSquareSize;
    private $thumbSquareSize;
    private $rangeAngle;
    private $thumbAlpha;

    public function __construct()
    {
        $this->imageSquareSize = 220;
        $this->thumbSquareSize = 150;
        $this->rangeAngle = new RangeVal(0, 360);
        $this->thumbAlpha = 1.0;
    }

    public function getImageSquareSize() { return $this->imageSquareSize; }
    public function getThumbSquareSize() { return $this->thumbSquareSize; }
    public function getRangeAngle() { return $this->rangeAngle; }
    public function getThumbAlpha() { return $this->thumbAlpha; }

    public function withImageSquareSize($v) { $c = clone $this; $c->imageSquareSize = $v; return $c; }
    public function withThumbSquareSize($v) { $c = clone $this; $c->thumbSquareSize = $v; return $c; }
    public function withRangeAngle($r) { $c = clone $this; $c->rangeAngle = $r; return $c; }
    public function withThumbAlpha($v) { $c = clone $this; $c->thumbAlpha = $v; return $c; }
}
