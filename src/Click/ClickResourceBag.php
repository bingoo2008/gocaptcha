<?php
// src/Click/ClickResourceBag.php
namespace Phgors\GoCaptcha\Click;

use Phgors\GoCaptcha\Assets\Font;

final class ClickResourceBag
{
    /** @var string[] */
    private $chars = [];
    /** @var Font[] */
    private $fonts = [];
    /** @var string[] 背景图绝对路径 */
    private $backgrounds = [];
    /** @var array<string,string> shape 名 => 图片路径 */
    private $shapes = [];

    /** @return string[] */
    public function getChars() { return $this->chars; }
    /** @param string[] $chars */
    public function setChars($chars) { $this->chars = array_values($chars); }

    /** @return Font[] */
    public function getFonts() { return $this->fonts; }
    /** @param Font[] $fonts */
    public function setFonts($fonts) { $this->fonts = array_values($fonts); }

    /** @return string[] */
    public function getBackgrounds() { return $this->backgrounds; }
    /** @param string[] $backgrounds */
    public function setBackgrounds($backgrounds) { $this->backgrounds = array_values($backgrounds); }

    /** @return array<string,string> */
    public function getShapes() { return $this->shapes; }
    /** @param array<string,string> $shapes */
    public function setShapes($shapes) { $this->shapes = $shapes; }
}
