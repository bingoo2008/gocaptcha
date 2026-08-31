<?php
namespace Phgors\GoCaptcha\Base;

final class Rng
{
    private $seed;
    private $state;

    public function __construct($seed = null)
    {
        $this->seed = $seed;
        if ($seed !== null) {
            $this->state = ($seed ^ 0x5DEECE66D) & 0xFFFFFFFF;
            if ($this->state === 0) {
                $this->state = 0x6D2B79F5;
            }
        }
    }

    private function randomInt($min, $max) { return function_exists('random_int') ? random_int($min, $max) : mt_rand($min, $max); }

    private function next32()
    {
        $x = $this->state;
        $x ^= ($x << 13) & 0xFFFFFFFF;
        $x ^= ($x >> 17);
        $x ^= ($x << 5) & 0xFFFFFFFF;
        $this->state = $x & 0xFFFFFFFF;
        return $this->state;
    }

    public function getInt($min, $max)
    {
        if ($min > $max) {
            throw new \InvalidArgumentException('min 不能大于 max');
        }
        if ($this->seed === null) {
            return $this->randomInt($min, $max);
        }
        $range = $max - $min;
        return $min + (int)($this->next32() % ($range + 1));
    }

    public function range($range)
    {
        return $this->getInt($range->getMin(), $range->getMax());
    }

    public function pick($items)
    {
        if ($items === []) {
            throw new \InvalidArgumentException('不能从空数组选取');
        }
        $index = $this->getInt(0, count($items) - 1);
        return array_values($items)[$index];
    }

    public function shuffle($items)
    {
        $arr = array_values($items);
        for ($i = count($arr) - 1; $i > 0; $i--) {
            $j = $this->getInt(0, $i);
            list($arr[$i], $arr[$j]) = array($arr[$j], $arr[$i]);
        }
        return $arr;
    }
}
