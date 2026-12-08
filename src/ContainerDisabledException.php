<?php
declare( strict_types = 1 );

/**
 * Exception thrown when trying to access a service on a disabled container or factory.
 *
 * @license GPL-2.0-or-later
 * @file
 */

namespace Wikimedia\Services;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;
use Throwable;

/**
 * Exception thrown when trying to access a service on a disabled container or factory.
 */
class ContainerDisabledException extends RuntimeException
	implements ContainerExceptionInterface {

	/**
	 * @param Throwable|null $previous
	 */
	public function __construct( ?Throwable $previous = null ) {
		parent::__construct( 'Container disabled!', 0, $previous );
	}

}
