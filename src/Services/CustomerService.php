<?php

declare(strict_types=1);

namespace Genuka\Services;

class CustomerService extends BaseService
{
    protected string $endpoint = '/customers';

    public function login(array $credentials): array
    {
        return $this->http->post('/customers/login', $credentials);
    }

    public function register(array $data): array
    {
        return $this->http->post('/customers/register', $data);
    }

    public function me(): array
    {
        return $this->http->get('/customers/me');
    }

    public function updateProfile(array $data): array
    {
        return $this->http->put('/customers/me', $data);
    }

    public function forgotPassword(string $email): array
    {
        return $this->http->post('/customers/forgot-password', ['email' => $email]);
    }

    public function resetPassword(array $data): array
    {
        return $this->http->post('/customers/reset-password', $data);
    }
}
