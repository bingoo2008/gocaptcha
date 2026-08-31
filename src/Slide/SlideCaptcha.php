<?php
// src/Slide/SlideCaptcha.php
namespace Phgors\GoCaptcha\Slide;

use Phgors\GoCaptcha\Base\Rng;

final class SlideCaptcha
{
    private $options;
    /** @var GraphImage[] */
    private $graphs;
    /** @var string[] */
    private $backgrounds;
    private $rng;

    /**
     * @param GraphImage[] $graphs
     * @param string[] $backgrounds
     */
    public function __construct($options, $graphs, $backgrounds, $rng)
    {
        $this->options = $options;
        $this->graphs = $graphs;
        $this->backgrounds = $backgrounds;
        $this->rng = $rng;
    }

    public function generate()
    {
        return (new SlideGenerator($this->options, $this->graphs, $this->backgrounds, $this->rng))->generate();
    }
}
