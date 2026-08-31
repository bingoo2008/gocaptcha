<?php
// src/Rotate/RotateCaptcha.php
namespace Phgors\GoCaptcha\Rotate;

use Phgors\GoCaptcha\Base\Rng;

final class RotateCaptcha
{
    private $options;
    /** @var string[] */
    private $backgrounds;
    private $rng;

    /** @param string[] $backgrounds */
    public function __construct($options, $backgrounds, $rng)
    {
        $this->options = $options;
        $this->backgrounds = $backgrounds;
        $this->rng = $rng;
    }

    public function generate()
    {
        return (new RotateGenerator($this->options, $this->backgrounds, $this->rng))->generate();
    }
}
