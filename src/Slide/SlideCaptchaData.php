<?php
// src/Slide/SlideCaptchaData.php
namespace Phgors\GoCaptcha\Slide;

use Phgors\GoCaptcha\ImageData\JpegImage;
use Phgors\GoCaptcha\ImageData\PngImage;

final class SlideCaptchaData
{
    private $block;
    private $masterImage;
    private $tileImage;

    public function __construct($block, $masterImage, $tileImage)
    {
        $this->block = $block;
        $this->masterImage = $masterImage;
        $this->tileImage = $tileImage;
    }

    public function getBlock() { return $this->block; }
    public function getMasterImage() { return $this->masterImage; }
    public function getTileImage() { return $this->tileImage; }

    public function toArray()
    {
        return [
            'masterImage' => $this->masterImage->toBase64(),
            'tileImage'   => $this->tileImage->toBase64(),
        ];
    }
}
