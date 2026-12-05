<?php

/**
 * FallbackMathImb.php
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
 * IMB barcode type using the pure-PHP arithmetic fallback.
 */
class FallbackMathImb extends \Com\Tecnick\Barcode\Type\Linear\Imb
{
    use FallbackMath;
}
