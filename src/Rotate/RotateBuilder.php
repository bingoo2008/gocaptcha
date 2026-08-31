<?php
// src/Rotate/RotateBuilder.php
namespace Phgors\GoCaptcha\Rotate;

use Phgors\GoCaptcha\Base\Rng;
use Phgors\GoCaptcha\Exception\ResourceException;

final class RotateBuilder
{
    private $options;
    /** @var string[] */
    private $backgrounds = [];
    private $rng = null;

    public function __construct() { $this->options = new RotateOptions(); }

    public static function make() { return new self(); }

    public function setOptions($o) { $this->options = $o; return $this; }

    /** @param string[] $backgrounds */
    public function setBackgrounds($backgrounds) { $this->backgrounds = $backgrounds; return $this; }

    public function setRng($rng) { $this->rng = $rng; return $this; }

    public function build()
    {
        if ($this->backgrounds === []) {
            throw new ResourceException('旋转验证码必须提供背景图');
        }
        return new RotateCaptcha($this->options, $this->backgrounds, isset($this->rng) ? $this->rng : new Rng());
    }
}
