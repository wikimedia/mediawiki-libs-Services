<?php
declare( strict_types = 1 );

/**
 * Exception thrown when trying to access a disabled service.
 *
 * @license GPL-2.0-or-later
 * @file
 */

namespace Wikimedia\Services;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;
use Throwable;

/**
 * Exception thrown when trying to access a disabled service.
 */
class ServiceDisabledException extends RuntimeException
	implements ContainerExceptionInterface {

	/**
	 * @param string $serviceName
	 * @param Throwable|null $previous
	 */
	public function __construct( string $serviceName, ?Throwable $previous = null ) {
		parent::__construct( "Service disabled: $serviceName", 0, $previous );
	}

}
