<?php
// src/Click/Dot.php
namespace Phgors\GoCaptcha\Click;

final class Dot
{
    private $index;
    private $x;
    private $y;
    private $size;

    public function __construct($index, $x, $y, $size)
    {
        $this->index = $index;
        $this->x = $x;
        $this->y = $y;
        $this->size = $size;
    }

    public function getIndex() { return $this->index; }
    public function getX() { return $this->x; }
    public function getY() { return $this->y; }
    public function getSize() { return $this->size; }

    public function toArray()
    {
        return ['index' => $this->index, 'x' => $this->x, 'y' => $this->y, 'size' => $this->size];
    }
}
