<?php
namespace Phgors\GoCaptcha\Assets;

use Phgors\GoCaptcha\Exception\ResourceException;

final class AssetLoader
{
    private $resourcesDir;

    public function __construct($resourcesDir = null)
    {
        $this->resourcesDir = isset($resourcesDir) ? $resourcesDir : dirname(dirname(__DIR__)) . '/resources';
    }

    public function getResourcesDir()
    {
        return $this->resourcesDir;
    }

    /**
     * @param string ...$extensions 可变数量扩展名，向后兼容单扩展名调用
     * @return string[]
     */
    public function listFiles($subDir, ...$extensions)
    {
        $dir = $this->resourcesDir . '/' . trim($subDir, '/');
        if (!is_dir($dir)) {
            return [];
        }
        $result = [];
        foreach ($extensions as $extension) {
            foreach ((glob($dir . '/*.' . $extension) ?: []) as $file) {
                $result[] = $file;
            }
        }
        return $result;
    }

    public function requireFile($subPath)
    {
        $full = $this->resourcesDir . '/' . ltrim($subPath, '/');
        if (!file_exists($full)) {
            throw new ResourceException('资源文件不存在：' . $subPath);
        }
        return $full;
    }
}
