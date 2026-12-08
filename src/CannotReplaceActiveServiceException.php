<?php
declare( strict_types = 1 );

/**
 * Exception thrown when trying to replace an already active service.
 *
 * @license GPL-2.0-or-later
 * @file
 */

namespace Wikimedia\Services;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;
use Throwable;

/**
 * Exception thrown when trying to replace an already active service.
 */
class CannotReplaceActiveServiceException extends RuntimeException
	implements ContainerExceptionInterface {

	/**
	 * @param string $serviceName
	 * @param Throwable|null $previous
	 */
	public function __construct( string $serviceName, ?Throwable $previous = null ) {
		parent::__construct( "Cannot replace an active service: $serviceName", 0, $previous );
	}

}
