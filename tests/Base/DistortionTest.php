<?php
// tests/Base/DistortionTest.php
namespace Phgors\GoCaptcha\Tests\Base;

use Phgors\GoCaptcha\Base\Canvas;
use Phgors\GoCaptcha\Base\Color;
use Phgors\GoCaptcha\Base\Distortion;
use Phgors\GoCaptcha\Base\Rng;

class DistortionTest extends \PHPUnit_Framework_TestCase
{
    public function test_draw_circles_runs_without_error()
    {
        $c = new Canvas(150, 40);
        $d = new Distortion(new Rng(1));
        $d->drawCircles($c, 30, Color::fromHex('#cccccc'));
        self::assertInternalType('array',$c->getRgbAt(10, 10));
        $c->destroy();
    }

    public function test_draw_lines_runs_without_error()
    {
        $c = new Canvas(150, 40);
        $d = new Distortion(new Rng(2));
        $d->drawSlimLines($c, 5, Color::fromHex('#999999'));
        self::assertInternalType('array',$c->getRgbAt(20, 20));
        $c->destroy();
    }

    public function test_draw_dots_runs_without_error()
    {
        $c = new Canvas(150, 40);
        $d = new Distortion(new Rng(3));
        $d->drawDots($c, 100, Color::fromHex('#666666'));
        self::assertInternalType('array',$c->getRgbAt(30, 30));
        $c->destroy();
    }
}
