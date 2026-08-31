<?php
// src/Slide/SlideBuilder.php
namespace Phgors\GoCaptcha\Slide;

use Phgors\GoCaptcha\Base\Rng;
use Phgors\GoCaptcha\Exception\ResourceException;

final class SlideBuilder
{
    private $options;
    /** @var GraphImage[] */
    private $graphs = [];
    /** @var string[] */
    private $backgrounds = [];
    private $rng = null;
    private $regionMode = false;

    public function __construct()
    {
        $this->options = new SlideOptions();
    }

    public static function make() { return new self(); }

    public function setOptions($o) { $this->options = $o; return $this; }

    /** @param string[] $backgrounds */
    public function setBackgrounds($backgrounds) { $this->backgrounds = $backgrounds; return $this; }

    /** @param GraphImage[] $graphs */
    public function setGraphs($graphs) { $this->graphs = $graphs; return $this; }

    public function setRng($rng) { $this->rng = $rng; return $this; }

    public function build()
    {
        $this->validate();
        $opts = $this->regionMode ? $this->options->withRegionMode(true) : $this->options;
        return new SlideCaptcha($opts, $this->graphs, $this->backgrounds, isset($this->rng) ? $this->rng : new Rng());
    }

    public function buildRegion()
    {
        $this->regionMode = true;
        return $this->build();
    }

    private function validate()
    {
        if ($this->backgrounds === []) {
            throw new ResourceException('滑动验证码必须提供背景图');
        }
        if ($this->graphs === []) {
            throw new ResourceException('滑动验证码必须提供拼图素材');
        }
    }
}
