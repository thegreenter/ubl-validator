<?php
/**
 * Created by PhpStorm.
 * User: Soporte
 * Date: 25/10/2018
 * Time: 15:21
 */

namespace Tests\Greenter\Ubl;

use Greenter\Ubl\SchemaValidator;
use PHPUnit\Framework\TestCase;

class SchemaValidatorTest extends TestCase
{
    /**
     * @var SchemaValidator
     */
    private $validator;

    protected function setUp(): void
    {
        $this->validator = new SchemaValidator();
    }

    public function testSuccessValidate(): void
    {
        $xsd = __DIR__.'/../../src/xsd/2.1/maindoc/UBL-Invoice-2.1.xsd';
        $xmlPath = __DIR__.'/../Resources/2.1/20200464529-01-F001-697.xml';
        $doc = new \DOMDocument();
        $doc->load($xmlPath);

        $valid = $this->validator->validate($doc, $xsd);

        $this->assertTrue($valid);
        $this->assertEmpty($this->validator->getErrors());
    }

    public function testRestoreLibxmlState(): void
    {
        $doc = new \DOMDocument();
        $doc->loadXML('<root></root>');
        $previous = libxml_use_internal_errors(false);

        try {
            $this->validator->validate($doc, __DIR__.'/../../src/xsd/2.1/maindoc/UBL-Invoice-2.1.xsd');

            $this->assertEmpty(libxml_get_errors());
            $this->assertFalse(libxml_use_internal_errors());
        } finally {
            libxml_use_internal_errors($previous);
        }
    }

    public function testClearLibxmlErrors(): void
    {
        $doc = new \DOMDocument();
        $doc->loadXML('<root></root>');
        $previous = libxml_use_internal_errors(true);

        try {
            $this->validator->validate($doc, __DIR__.'/../../src/xsd/2.1/maindoc/UBL-Invoice-2.1.xsd');

            $this->assertEmpty(libxml_get_errors());
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    public function testFailValidate(): void
    {
        $xsd = __DIR__.'/../../src/xsd/2.1/maindoc/UBL-Invoice-2.1.xsd';
        $doc = new \DOMDocument();
        $doc->loadXML('<root></root>');

        $valid = $this->validator->validate($doc, $xsd);

        $this->assertFalse($valid);
        $this->assertCount(1, $this->validator->getErrors());
    }
}