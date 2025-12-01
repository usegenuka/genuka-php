<?php

declare(strict_types=1);

namespace Genuka\Services;

use Genuka\Http\Client;

abstract class BaseService
{
    protected string $endpoint;

    public function __construct(
        protected Client $http
    ) {}

    /**
     * List resources with optional filters, pagination, and sorting
     */
    public function list(array $params = []): array
    {
        $query = $this->buildListQuery($params);

        return $this->http->get($this->endpoint, $query);
    }

    /**
     * Get a single resource by ID or handle
     */
    public function retrieve(array $params): array
    {
        $identifier = $params['id'] ?? $params['handle'] ?? null;

        if (!$identifier) {
            throw new \InvalidArgumentException('Either "id" or "handle" must be provided');
        }

        $query = [];
        if (isset($params['handle'])) {
            $query['handle'] = $params['handle'];
            return $this->http->get($this->endpoint, $query);
        }

        return $this->http->get("{$this->endpoint}/{$identifier}");
    }

    /**
     * Count total resources
     */
    public function count(array $filter = []): int
    {
        $response = $this->http->get("{$this->endpoint}/count", $filter);

        return $response['count'] ?? 0;
    }

    /**
     * Create a new resource
     */
    public function create(array $data): array
    {
        return $this->http->post($this->endpoint, $data);
    }

    /**
     * Update an existing resource
     */
    public function update(string $id, array $data): array
    {
        return $this->http->put("{$this->endpoint}/{$id}", $data);
    }

    /**
     * Delete a resource
     */
    public function delete(string $id): array
    {
        return $this->http->delete("{$this->endpoint}/{$id}");
    }

    /**
     * Build query parameters for list requests
     */
    protected function buildListQuery(array $params): array
    {
        $query = [];

        if (isset($params['page'])) {
            $query['page'] = $params['page'];
        }

        if (isset($params['limit'])) {
            $query['limit'] = $params['limit'];
        }

        if (isset($params['filter']) && is_array($params['filter'])) {
            foreach ($params['filter'] as $key => $value) {
                $query["filter[{$key}]"] = $value;
            }
        }

        if (isset($params['sort']) && is_array($params['sort'])) {
            $query['sort'] = implode(',', $params['sort']);
        }

        if (isset($params['include']) && is_array($params['include'])) {
            $query['include'] = implode(',', $params['include']);
        }

        if (isset($params['queries']) && is_array($params['queries'])) {
            $query = array_merge($query, $params['queries']);
        }

        return $query;
    }
}
