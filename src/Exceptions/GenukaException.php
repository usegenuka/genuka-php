<?php

declare(strict_types=1);

namespace Genuka\Exceptions;

use Exception;
use Psr\Http\Message\ResponseInterface;

class GenukaException extends Exception
{
    public function __construct(
        string $message,
        int $code = 0,
        public ?ResponseInterface $response = null,
        ?Exception $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function fromResponse(
        ResponseInterface $response,
        string $message = "",
    ): self {
        $statusCode = $response->getStatusCode();
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $errorMessage =
            $message ?: $data["message"] ?? "HTTP Error: {$statusCode}";

        return new self($errorMessage, $statusCode, $response);
    }
}
