<?php

/**
 * ATest.php
 *
 * @category    Library
 * @package     Barcode
 * @author      Nicola Asuni <info@tecnick.com>
 * @copyright   2015-2026 Nicola Asuni - Tecnick.com LTD
 * @license     https://www.gnu.org/copyleft/lesser.html GNU-LGPL v3 (see LICENSE)
 * @link        https://github.com/tecnickcom/tc-lib-barcode
 *
 * This file is part of tc-lib-barcode software library.
 */

namespace Test\Linear\CodeOneTwoEight;

use PHPUnit\Framework\Attributes\DataProvider;
use Test\TestUtil;

/**
 * Barcode class test
 *
 * @category    Library
 * @package     Barcode
 * @author      Nicola Asuni <info@tecnick.com>
 * @copyright   2015-2026 Nicola Asuni - Tecnick.com LTD
 * @license     https://www.gnu.org/copyleft/lesser.html GNU-LGPL v3 (see LICENSE)
 * @link        https://github.com/tecnickcom/tc-lib-barcode
 */
class CodeOneTwoEightATest extends TestUtil
{
    protected function getTestObject(): \Com\Tecnick\Barcode\Barcode
    {
        return new \Com\Tecnick\Barcode\Barcode();
    }

    /**
     * @throws \Com\Tecnick\Barcode\Exception
     * @throws \Com\Tecnick\Color\Exception
     */
    public function testGetGrid(): void
    {
        $barcode = $this->getTestObject();
        $bobj = $barcode->getBarcodeObj('C128A', 'ABCDEFG');
        $grid = $bobj->getGrid();
        $expected =
            '110100001001010001100010001011000100010001101011000100010001101000100011000101101'
            . "0001000100110010001100011101011\n";
        $this->assertEquals($expected, $grid);

        $bobj = $barcode->getBarcodeObj('C128A', '0123456789');
        $grid = $bobj->getGrid();
        $expected =
            '110100001001001110110010011100110110011100101100101110011001001110110111001001100'
            . "1110100111011011101110100110011100101100111101110101100011101011\n";
        $this->assertEquals($expected, $grid);

        $bobj = $barcode->getBarcodeObj('C128A', \chr(241) . '01234567891');
        $grid = $bobj->getGrid();
        $expected =
            '110100001001111010111010011101100100111001101100111001011001011100110010011101101'
            . "11001001100111010011101101110111010011001110010110010011100110100001101001100011101011\n";
        $this->assertEquals($expected, $grid);
    }

    /**
     * @throws \Com\Tecnick\Barcode\Exception
     * @throws \Com\Tecnick\Color\Exception
     */
    public function testInvalidInput(): void
    {
        $this->bcExpectException(\Com\Tecnick\Barcode\Exception::class);
        $barcode = $this->getTestObject();
        $barcode->getBarcodeObj('C128A', \chr(246) . '01234567891');
    }

    /**
     * The four function characters of Code Set A, which the input carries as
     * the bytes 241 to 244.
     *
     * @return array<int, array{int}>
     */
    public static function functionCharacterProvider(): array
    {
        return [[241], [242], [243], [244]];
    }

    /**
     * A function character takes one symbol character of eleven modules.
     *
     * @throws \Com\Tecnick\Barcode\Exception
     * @throws \Com\Tecnick\Color\Exception
     */
    #[DataProvider('functionCharacterProvider')]
    public function testFunctionCharacterWidth(int $char): void
    {
        $barcode = $this->getTestObject();
        $plain = $barcode->getBarcodeObj('C128A', 'ABC')->getArray();
        $withFunction = $barcode->getBarcodeObj('C128A', \chr($char) . 'ABC')->getArray();

        $this->assertSame($plain['ncols'] + 11, $withFunction['ncols']);
    }

    /**
     * The four function characters are four different symbol characters.
     *
     * @throws \Com\Tecnick\Barcode\Exception
     * @throws \Com\Tecnick\Color\Exception
     */
    public function testFunctionCharactersDiffer(): void
    {
        $barcode = $this->getTestObject();
        $grids = [];
        foreach (self::functionCharacterProvider() as $row) {
            $grids[] = $barcode->getBarcodeObj('C128A', \chr($row[0]) . 'ABC')->getGrid();
        }

        $this->assertCount(4, \array_unique($grids));
    }
}
