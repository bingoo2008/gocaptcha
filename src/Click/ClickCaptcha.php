<?php
// src/Click/ClickCaptcha.php
namespace Phgors\GoCaptcha\Click;

use Phgors\GoCaptcha\Base\Rng;

final class ClickCaptcha
{
    private $options;
    private $resources;
    private $rng;
    private $shapeMode;

    public function __construct($options, $resources, $rng, $shapeMode)
    {
        $this->options = $options;
        $this->resources = $resources;
        $this->rng = $rng;
        $this->shapeMode = $shapeMode;
    }

    public function generate()
    {
        return (new ClickGenerator($this->options, $this->resources, $this->rng, $this->shapeMode))->generate();
    }
}
