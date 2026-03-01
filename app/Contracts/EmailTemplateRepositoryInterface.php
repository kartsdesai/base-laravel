<?php

namespace App\Contracts;

interface EmailTemplateRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Find template by slug
     *
     * @param string $slug
     * @return mixed
     */
    public function findBySlug(string $slug);

    /**
     * Get paginated templates
     *
     * @param int $perPage
     * @param string|null $search
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null);

    /**
     * Get active templates
     *
     * @return mixed
     */
    public function getActive();
}
