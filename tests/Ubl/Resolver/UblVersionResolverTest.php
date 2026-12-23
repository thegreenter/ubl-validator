<?php
/**
 * Created by PhpStorm.
 * User: Soporte
 * Date: 23/10/2018
 * Time: 15:07
 */

namespace Tests\Greenter\Ubl\Resolver;


use Greenter\Ubl\Resolver\UblVersionResolver;
use PHPUnit\Framework\TestCase;

class UblVersionResolverTest extends TestCase
{
    /**
     * @var UblVersionResolver
     */
    private $resolver;

    protected function setUp(): void
    {
        $this->resolver = new UblVersionResolver();
    }

    public function testSuccessValidate(): void
    {
        $path = __DIR__.'/../../Resources/2.1/20100454523-07-FC01-211.xml';
        $doc = new \DOMDocument();
        $doc->load($path);

        $version = $this->resolver->getVersion($doc);

        $this->assertEquals('2.1', $version);
    }

    public function testSuccessValidateFromDoc(): void
    {
        $path = __DIR__.'/../../Resources/2.1/20100454523-07-FC01-211.xml';
        $doc = new \DOMDocument();
        $doc->load($path);

        $version = $this->resolver->getVersion($doc);

        $this->assertEquals('2.1', $version);
    }

    public function testNotFoundVersion(): void
    {
        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <text>-</text>
</root>
XML;
        $version = $this->resolver->getVersion($this->getDocFromXml($xml));

        $this->assertEmpty($version);
    }

    public function testEmptyXML(): void
    {
        $version = $this->resolver->getVersion(new \DOMDocument());

        $this->assertEmpty($version);
    }

    private function getDocFromXml($xml)
    {
        $doc = new \DOMDocument();
        @$doc->loadXML($xml);

        return $doc;
    }
}