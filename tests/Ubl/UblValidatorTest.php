<?php
/**
 * Created by PhpStorm.
 * User: Administrador
 * Date: 25/01/2018
 * Time: 06:00 PM
 */

namespace Tests\Greenter\Ubl;

use Greenter\Ubl\UblValidator;
use Greenter\Ubl\UblValidatorInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class UblValidatorTest extends TestCase
{
    /**
     * @var UblValidatorInterface
     */
    private $validator;

    protected function setUp(): void
    {
        $this->validator = new UblValidator();
    }

    /**
     * @param string $filename
     */
    #[DataProvider('providerDocs')]
    public function testDocuments($filename): void
    {
        $content = file_get_contents($filename);
        $result = $this->validator->isValid($content);

        if ($result === false) {
            echo $this->validator->getError();
        }

        $this->assertTrue($result);
    }

    public function testReuseWithDifferentVersions(): void
    {
        $files = [
            '2.1/20200464529-01-F001-697.xml',
            '2.0/20000000001-01-F001-00000003.xml',
            '2.1/20200464529-01-F001-697.xml',
        ];

        foreach ($files as $file) {
            $content = file_get_contents(__DIR__.'/../Resources/'.$file);

            $this->assertTrue($this->validator->isValid($content), $file);
        }
    }

    public function testNotFoundSchema(): void
    {
        $result = $this->validator->isValid('<root></root>');

        $this->assertFalse($result);
        $this->assertNotEmpty($this->validator->getError());
    }

    /**
     * @param string|null $xml
     */
    #[DataProvider('providerInvalidXml')]
    public function testInvalidXml($xml): void
    {
        $result = $this->validator->isValid($xml);

        $this->assertFalse($result);
        $this->assertSame('Invalid XML Document', $this->validator->getError());
    }

    public function testInvalidSchema(): void
    {
        $doc = new \DOMDocument();
        $doc->load(__DIR__.'/../Resources/error.xml');
        $result = $this->validator->isValid($doc);

        $this->assertFalse($result);
        $this->assertNotEmpty($this->validator->getError());
    }

    public static function providerInvalidXml(): array
    {
        return [
            'empty' => [''],
            'null' => [null],
            'blank' => ['  '],
            'malformed' => ['<root>'],
        ];
    }

    public static function providerDocs(): array
    {
        $files20 = glob(__DIR__.'/../Resources/2.0/*.xml');
        $files21 = glob(__DIR__.'/../Resources/2.1/*.xml');

        $arr1 = array_map(function ($item) {
            return [$item];
        }, $files20);
        $arr2 = array_map(function ($item) {
            return [$item];
        }, $files21);

        return array_merge($arr1, $arr2);
    }
}