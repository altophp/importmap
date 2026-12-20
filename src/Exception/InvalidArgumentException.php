<?php

declare(strict_types=1);

/*
 * This file is part of the ALTO library.
 *
 * © 2025-present Simon André
 *
 * For full copyright and license information, please see
 * the LICENSE file distributed with this source code.
 */

namespace Alto\ImportMap\Exception;

/**
 * Thrown when an argument is not a valid import map.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
final class InvalidArgumentException extends \InvalidArgumentException implements ExceptionInterface
{
}
