<?php

/**
 * InternalHibc.php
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
 * Exposes the data structure checks of the HIBC supplier labeling standard.
 *
 * @category    Library
 * @package     Barcode
 * @author      Nicola Asuni <info@tecnick.com>
 * @copyright   2015-2026 Nicola Asuni - Tecnick.com LTD
 * @license     https://www.gnu.org/copyleft/lesser.html GNU-LGPL v3 (see LICENSE)
 * @link        https://github.com/tecnickcom/tc-lib-barcode
 */
class InternalHibc extends \Com\Tecnick\Barcode\Type\Hibc
{
    /**
     * Check a primary data structure.
     *
     * @throws \Com\Tecnick\Barcode\Exception if the data structure is malformed
     */
    public function exposeValidatePrimaryData(string $data): void
    {
        $this->validatePrimaryData($data);
    }
}
