<?php
// src/Rotate/RotateValidator.php
namespace Phgors\GoCaptcha\Rotate;

final class RotateValidator
{
    public static function validate($angle, $userAngle, $padding)
    {
        $diff = abs($userAngle - $angle) % 360;
        if ($diff > 180) {
            $diff = 360 - $diff;
        }
        return $diff <= $padding;
    }
}
