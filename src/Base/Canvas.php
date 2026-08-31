<?php
// src/Base/Canvas.php
namespace Phgors\GoCaptcha\Base;

use Phgors\GoCaptcha\Exception\ResourceException;

final class Canvas
{
    /** @var resource|\GdImage */
    private $resource;
    private $width;
    private $height;

    public function __construct($width, $height)
    {
        if ($width <= 0 || $height <= 0) {
            throw new \InvalidArgumentException('画布尺寸必须为正数');
        }
        $res = @imagecreatetruecolor($width, $height);
        if ($res === false) {
            throw new ResourceException('画布创建失败');
        }
        $this->resource = $res;
        $this->width = $width;
        $this->height = $height;
        imagealphablending($res, true);
        imagesavealpha($res, true);
        $transparent = imagecolorallocatealpha($res, 0, 0, 0, 127);
        imagefill($res, 0, 0, $transparent);
    }

    public static function fromPath($path)
    {
        if (!file_exists($path)) {
            throw new ResourceException('图片不存在：' . $path);
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'jpg' || $ext === 'jpeg') {
            $res = @imagecreatefromjpeg($path);
        } elseif ($ext === 'png') {
            $res = @imagecreatefrompng($path);
        } elseif ($ext === 'gif') {
            $res = @imagecreatefromgif($path);
        } else {
            throw new ResourceException('不支持的图片格式：' . $ext);
        }
        if ($res === false) {
            throw new ResourceException('图片解码失败：' . $path);
        }
        imagealphablending($res, true);
        imagesavealpha($res, true);
        $c = new self(imagesx($res), imagesy($res));
        imagecopy($c->resource, $res, 0, 0, 0, 0, imagesx($res), imagesy($res));
        imagedestroy($res);
        return $c;
    }

    /** @return resource|\GdImage */
    public function getResource()
    {
        return $this->resource;
    }

    /**
     * 取出底层 GD 资源并放弃所有权（析构时不再销毁）。
     * 用于把资源移交给 JpegImage/PngImage 等值对象，避免双重释放。
     * @return resource|\GdImage|null
     */
    public function releaseResource()
    {
        $res = $this->resource;
        $this->resource = null;
        return $res;
    }

    public function getWidth() { return $this->width; }
    public function getHeight() { return $this->height; }

    public function allocateColor($color)
    {
        return imagecolorallocatealpha($this->resource, $color->getR(), $color->getG(), $color->getB(), $color->getAlpha());
    }

    public function fill($color)
    {
        imagefill($this->resource, 0, 0, $this->allocateColor($color));
    }

    public function setPixel($x, $y, $color)
    {
        imagesetpixel($this->resource, $x, $y, $color);
    }

    /**
     * @return array{0:int,1:int,2:int}|null [r,g,b]
     */
    public function getRgbAt($x, $y)
    {
        $rgb = imagecolorat($this->resource, $x, $y);
        if ($rgb === false) {
            return null;
        }
        return [(int)(($rgb >> 16) & 0xFF), (int)(($rgb >> 8) & 0xFF), (int)($rgb & 0xFF)];
    }

    public function getAlphaAt($x, $y)
    {
        $rgb = imagecolorat($this->resource, $x, $y);
        if ($rgb === false) {
            return 127;
        }
        return (int)(($rgb >> 24) & 0x7F);
    }

    public function copy($src, $dstX, $dstY, $srcX, $srcY, $w, $h)
    {
        imagecopy($this->resource, $src->getResource(), $dstX, $dstY, $srcX, $srcY, $w, $h);
    }

    public function copyResampled($src, $dstX, $dstY, $srcX, $srcY, $dstW, $dstH, $srcW, $srcH)
    {
        imagecopyresampled($this->resource, $src->getResource(), $dstX, $dstY, $srcX, $srcY, $dstW, $dstH, $srcW, $srcH);
    }

    public function mergeAlpha($src, $dstX, $dstY, $w, $h)
    {
        imagecopy($this->resource, $src->getResource(), $dstX, $dstY, 0, 0, $w, $h);
    }

    public function ttfText($size, $angle, $x, $y, $color, $fontPath, $text)
    {
        imagettftext($this->resource, $size, $angle, $x, $y, $color, $fontPath, $text);
    }

    public function rotate($angle, $backgroundColor)
    {
        $rotated = imagerotate($this->resource, $angle, $backgroundColor);
        if ($rotated === false) {
            throw new ResourceException('图像旋转失败');
        }
        $c = new self(imagesx($rotated), imagesy($rotated));
        imagecopy($c->resource, $rotated, 0, 0, 0, 0, imagesx($rotated), imagesy($rotated));
        imagedestroy($rotated);
        return $c;
    }

    public function crop($x, $y, $w, $h)
    {
        $cropped = imagecrop($this->resource, ['x' => $x, 'y' => $y, 'width' => $w, 'height' => $h]);
        if ($cropped === false) {
            throw new ResourceException('图像裁剪失败');
        }
        $c = new self($w, $h);
        imagecopy($c->resource, $cropped, 0, 0, 0, 0, $w, $h);
        imagedestroy($cropped);
        return $c;
    }

    public function destroy()
    {
        if ($this->resource !== null) {
            imagedestroy($this->resource);
            $this->resource = null;
        }
    }

    public function __destruct()
    {
        $this->destroy();
    }
}
