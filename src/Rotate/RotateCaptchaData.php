<?php
// src/Rotate/RotateCaptchaData.php
namespace Phgors\GoCaptcha\Rotate;

use Phgors\GoCaptcha\ImageData\PngImage;

final class RotateCaptchaData
{
    private $block;
    private $masterImage;
    private $thumbImage;

    public function __construct($block, $masterImage, $thumbImage)
    {
        $this->block = $block;
        $this->masterImage = $masterImage;
        $this->thumbImage = $thumbImage;
    }

    public function getBlock() { return $this->block; }
    public function getMasterImage() { return $this->masterImage; }
    public function getThumbImage() { return $this->thumbImage; }

    public function toArray()
    {
        return [
            'masterImage' => $this->masterImage->toBase64(),
            'thumbImage'  => $this->thumbImage->toBase64(),
        ];
    }
}
