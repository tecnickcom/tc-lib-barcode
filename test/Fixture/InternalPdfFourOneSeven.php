<?php

/**
 * InternalPdfFourOneSeven.php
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

namespace Test\Fixture;

/**
 * Exposes the PDF417 symbol capacity and codeword sequence.
 */
class InternalPdfFourOneSeven extends \Com\Tecnick\Barcode\Type\Square\PdfFourOneSeven
{
    /**
     * Report the symbol capacity against the number of generated codewords.
     *
     * @return array{'capacity': int, 'codewords': int, 'cols': int, 'rows': int}
     *
     * @throws \Com\Tecnick\Barcode\Exception
     */
    public function exposeCapacity(): array
    {
        $rows = 0;
        $cols = 0;
        $ecl = 0;
        $codewords = $this->getCodewords($rows, $cols, $ecl);

        return [
            'capacity' => $cols * $rows,
            'codewords' => \count($codewords),
            'cols' => $cols,
            'rows' => $rows,
        ];
    }

    /**
     * Expose the guard that keeps the arbitrary precision arithmetic on
     * non-negative decimal integer strings.
     */
    public function exposeNormalizeNumericString(string $value): string
    {
        return $this->normalizeNumericString($value);
    }

    /**
     * Expose the compaction mode of the last sequence.
     *
     * @param array<int, array{int, string}> $sequence_array
     */
    public function exposeLastSequenceMode(array $sequence_array): int
    {
        return $this->getLastSequenceMode($sequence_array);
    }

    /**
     * Expose the generated codeword sequence.
     *
     * @return array<int, int>
     *
     * @throws \Com\Tecnick\Barcode\Exception
     */
    public function exposeCodewords(): array
    {
        $rows = 0;
        $cols = 0;
        $ecl = 0;
        return $this->getCodewords($rows, $cols, $ecl);
    }
}
