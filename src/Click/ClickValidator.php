<?php
// src/Click/ClickValidator.php
namespace Phgors\GoCaptcha\Click;

final class ClickValidator
{
    public static function checkPoint($srcX, $srcY, $dot, $padding)
    {
        return $srcX >= $dot->getX() - $padding
            && $srcX <= $dot->getX() + $padding
            && $srcY >= $dot->getY() - $padding
            && $srcY <= $dot->getY() + $padding;
    }

    /**
     * @param Dot[]|array[] $dots 答案（Dot 对象或含 x/y 键的数组）
     * @param array<int, array{x:int,y:int}|array{int,int}> $userPoints 用户点击坐标
     */
    public static function validate($dots, $userPoints, $padding)
    {
        if (count($dots) !== count($userPoints)) {
            return false;
        }
        $matched = array_fill(0, count($dots), false);
        foreach ($userPoints as $pt) {
            list($sx, $sy) = self::pointCoords($pt);
            $hit = false;
            foreach ($dots as $i => $dot) {
                if ($matched[$i]) {
                    continue;
                }
                list($dx, $dy) = self::dotCoords($dot);
                if (self::within($sx, $sy, $dx, $dy, $padding)) {
                    $matched[$i] = true;
                    $hit = true;
                    break;
                }
            }
            if (!$hit) {
                return false;
            }
        }
        return true;
    }

    private static function dotCoords($dot)
    {
        if (is_array($dot)) {
            return [(int)(isset($dot['x']) ? $dot['x'] : 0), (int)(isset($dot['y']) ? $dot['y'] : 0)];
        }
        return [$dot->getX(), $dot->getY()];
    }

    private static function pointCoords($pt)
    {
        if (isset($pt['x'])) {
            return [(int)$pt['x'], (int)(isset($pt['y']) ? $pt['y'] : 0)];
        }
        return [(int)(isset($pt[0]) ? $pt[0] : 0), (int)(isset($pt[1]) ? $pt[1] : 0)];
    }

    private static function within($sx, $sy, $dx, $dy, $padding)
    {
        return $sx >= $dx - $padding && $sx <= $dx + $padding
            && $sy >= $dy - $padding && $sy <= $dy + $padding;
    }
}
