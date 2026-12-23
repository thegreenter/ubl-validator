<?php
/**
 * Created by PhpStorm.
 * User: Soporte
 * Date: 25/10/2018
 * Time: 12:13
 */

namespace Greenter\Ubl\Resolver;

use DOMDocument;

/**
 * Class UblPathResolver
 * @package Greenter\Ubl\Resolver
 */
class UblPathResolver implements PathResolverInterface
{
    const FILE_FORMAT = 'UBL-%s-%s.xsd';

    /**
     * Fixed UBL version, if empty it is resolved from each document.
     *
     * @var string
     */
    public $version;

    /**
     * @var VersionResolverInterface
     */
    public $versionResolver;

    /**
     * Base XSD Directory
     *
     * @var string
     */
    public $baseDirectory;

    /**
     * UblPathResolver constructor.
     */
    public function __construct()
    {
        $this->baseDirectory = __DIR__.'/../../xsd';
    }

    /**
     * Get Path XSD.
     *
     * @param DOMDocument $document
     * @return string
     */
    public function getPath(DOMDocument $document): string
    {
        $name = $document->documentElement->localName;
        $version = empty($this->version) ? $this->resolveVersion($document) : $this->version;
        $path = $this->getFullPath($name, $version);

        return $path;
    }

    private function getFullPath(string $name, string $version): string
    {
        $filename = sprintf(self::FILE_FORMAT, $name, $version);
        $path = join(DIRECTORY_SEPARATOR, [$this->baseDirectory, $version, 'maindoc', $filename]);

        return $path;
    }

    private function resolveVersion(DOMDocument $document): string
    {
        if (!$this->versionResolver) $this->versionResolver = new UblVersionResolver();

        return $this->versionResolver->getVersion($document);
    }
}