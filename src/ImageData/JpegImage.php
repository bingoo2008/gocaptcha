<?php
// src/ImageData/JpegImage.php
namespace Phgors\GoCaptcha\ImageData;

final class JpegImage
{
    /** @var resource|\GdImage|null */
    private $resource;
    private $owned;

    /**
     * @param resource|\GdImage $resource
     * @param bool $owned 是否由本对象负责销毁（默认 true）
     */
    public function __construct($resource, $owned = true)
    {
        $this->resource = $resource;
        $this->owned = $owned;
    }

    public function toBytes($quality = 80)
    {
        ob_start();
        imagejpeg($this->resource, null, $quality);
        return (string)ob_get_clean();
    }

    public function toBase64Data($quality = 80)
    {
        return base64_encode($this->toBytes($quality));
    }

    public function toBase64($quality = 80)
    {
        return 'data:image/jpeg;base64,' . $this->toBase64Data($quality);
    }

    public function saveToFile($path, $quality = 80)
    {
        if (imagejpeg($this->resource, $path, $quality) === false) {
            throw new \RuntimeException('JPEG 保存失败：' . $path);
        }
    }

    public function destroy()
    {
        if ($this->owned && $this->resource !== null) {
            imagedestroy($this->resource);
            $this->resource = null;
        }
    }

    public function __destruct()
    {
        $this->destroy();
    }
}
