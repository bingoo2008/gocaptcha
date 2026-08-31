<?php
namespace Phgors\GoCaptcha\Base;

final class RangeVal
{
    private $min;
    private $max;

    public function __construct($min, $max)
    {
        if ($min > $max) {
            throw new \InvalidArgumentException('min 不能大于 max');
        }
        $this->min = $min;
        $this->max = $max;
    }

    public function getMin()
    {
        return $this->min;
    }

    public function getMax()
    {
        return $this->max;
    }

    public function random()
    {
        return mt_rand($this->min, $this->max);
    }
}
