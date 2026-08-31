<?php
// src/Slide/SlideOptions.php
namespace Phgors\GoCaptcha\Slide;

use Phgors\GoCaptcha\Base\Size;
use Phgors\GoCaptcha\Base\RangeVal;

final class SlideOptions
{
    private $imageSize;
    private $rangeGraphSize;
    private $graphNumber;
    private $enableGraphVerticalRandom;
    private $regionMode;

    public function __construct()
    {
        $this->imageSize = new Size(300, 220);
        $this->rangeGraphSize = new RangeVal(50, 70);
        $this->graphNumber = 1;
        $this->enableGraphVerticalRandom = false;
        $this->regionMode = false;
    }

    public function getImageSize() { return $this->imageSize; }
    public function getRangeGraphSize() { return $this->rangeGraphSize; }
    public function getGraphNumber() { return $this->graphNumber; }
    public function isEnableGraphVerticalRandom() { return $this->enableGraphVerticalRandom; }
    public function isRegionMode() { return $this->regionMode; }

    public function withImageSize($s) { $c = clone $this; $c->imageSize = $s; return $c; }
    public function withRangeGraphSize($r) { $c = clone $this; $c->rangeGraphSize = $r; return $c; }
    public function withGraphNumber($n) { $c = clone $this; $c->graphNumber = $n; return $c; }
    public function withEnableGraphVerticalRandom($v) { $c = clone $this; $c->enableGraphVerticalRandom = $v; return $c; }
    public function withRegionMode($v) { $c = clone $this; $c->regionMode = $v; return $c; }
}
