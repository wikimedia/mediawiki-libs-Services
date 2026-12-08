<?php
declare( strict_types = 1 );

/**
 * Exception thrown when a service was already defined, but the
 * caller expected it to not exist.
 *
 * @license GPL-2.0-or-later
 * @file
 */

namespace Wikimedia\Services;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;
use Throwable;

/**
 * Exception thrown when a service was already defined, but the
 * caller expected it to not exist.
 */
class ServiceAlreadyDefinedException extends RuntimeException
	implements ContainerExceptionInterface {

	/**
	 * @param string $serviceName
	 * @param Throwable|null $previous
	 */
	public function __construct( string $serviceName, ?Throwable $previous = null ) {
		parent::__construct( "Service already defined: $serviceName", 0, $previous );
	}

}
