<?php
// src/Slide/GraphImage.php
namespace Phgors\GoCaptcha\Slide;

final class GraphImage
{
    private $overlayPath;
    private $maskPath;
    private $shadowPath;

    public function __construct($overlayPath, $maskPath, $shadowPath)
    {
        $this->overlayPath = $overlayPath;
        $this->maskPath = $maskPath;
        $this->shadowPath = $shadowPath;
    }

    public function getOverlayPath() { return $this->overlayPath; }
    public function getMaskPath() { return $this->maskPath; }
    public function getShadowPath() { return $this->shadowPath; }
}
