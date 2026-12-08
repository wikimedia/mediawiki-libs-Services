<?php
declare( strict_types = 1 );

/**
 * Exception thrown when the requested service is not known.
 *
 * @license GPL-2.0-or-later
 * @file
 */

namespace Wikimedia\Services;

use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;
use Throwable;

/**
 * Exception thrown when the requested service is not known.
 */
class NoSuchServiceException extends RuntimeException
	implements NotFoundExceptionInterface {

	/**
	 * @param string $serviceName
	 * @param Throwable|null $previous
	 */
	public function __construct( string $serviceName, ?Throwable $previous = null ) {
		parent::__construct( "No such service: $serviceName", 0, $previous );
	}

}
