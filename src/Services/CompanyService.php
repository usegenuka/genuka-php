<?php

declare(strict_types=1);

namespace Genuka\Services;

class CompanyService extends BaseService
{
    protected string $endpoint = '/company';

    public function retrieve(array $params = []): array
    {
        return $this->http->get($this->endpoint);
    }
}
