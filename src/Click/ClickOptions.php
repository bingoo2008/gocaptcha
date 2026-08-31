<?php
// src/Click/ClickOptions.php
namespace Phgors\GoCaptcha\Click;

use Phgors\GoCaptcha\Base\Size;
use Phgors\GoCaptcha\Base\RangeVal;

final class ClickOptions
{
    private $imageSize;
    private $thumbSize;
    private $rangeLen;
    private $rangeVerifyLen;
    private $rangeSize;
    /** @var string[] */
    private $rangeColors;
    private $displayShadow;
    private $shadowColor;
    private $shadowOffsetX;
    private $shadowOffsetY;

    public function __construct()
    {
        $this->imageSize = new Size(300, 220);
        $this->thumbSize = new Size(150, 40);
        $this->rangeLen = new RangeVal(4, 5);
        $this->rangeVerifyLen = new RangeVal(2, 4);
        $this->rangeSize = new RangeVal(26, 34);
        $this->rangeColors = ['#ffffff', '#ffeebb', '#aabbcc'];
        $this->displayShadow = false;
        $this->shadowColor = '#000000';
        $this->shadowOffsetX = 1;
        $this->shadowOffsetY = 1;
    }

    public function getImageSize() { return $this->imageSize; }
    public function getThumbSize() { return $this->thumbSize; }
    public function getRangeLen() { return $this->rangeLen; }
    public function getRangeVerifyLen() { return $this->rangeVerifyLen; }
    public function getRangeSize() { return $this->rangeSize; }
    /** @return string[] */
    public function getRangeColors() { return $this->rangeColors; }
    public function isDisplayShadow() { return $this->displayShadow; }
    public function getShadowColor() { return $this->shadowColor; }
    public function getShadowOffsetX() { return $this->shadowOffsetX; }
    public function getShadowOffsetY() { return $this->shadowOffsetY; }

    public function withImageSize($s) { $c = clone $this; $c->imageSize = $s; return $c; }
    public function withThumbSize($s) { $c = clone $this; $c->thumbSize = $s; return $c; }
    public function withRangeLen($r) { $c = clone $this; $c->rangeLen = $r; return $c; }
    public function withRangeVerifyLen($r) { $c = clone $this; $c->rangeVerifyLen = $r; return $c; }
    public function withRangeSize($r) { $c = clone $this; $c->rangeSize = $r; return $c; }
    /** @param string[] $colors */
    public function withRangeColors($colors) { $c = clone $this; $c->rangeColors = $colors; return $c; }
    public function withDisplayShadow($v) { $c = clone $this; $c->displayShadow = $v; return $c; }
    public function withShadowColor($hex) { $c = clone $this; $c->shadowColor = $hex; return $c; }
    public function withShadowOffset($x, $y) { $c = clone $this; $c->shadowOffsetX = $x; $c->shadowOffsetY = $y; return $c; }
}
