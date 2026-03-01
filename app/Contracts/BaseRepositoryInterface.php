<?php

namespace App\Contracts;

interface BaseRepositoryInterface
{
    /**
     * Get all records
     *
     * @param array $columns
     * @param int $perPage
     * @return mixed
     */
    public function paginate(array $columns = ['*'], int $perPage = 15);

    /**
     * Get all records without pagination
     *
     * @param array $columns
     * @return mixed
     */
    public function getAll(array $columns = ['*']);

    /**
     * Find a record by ID
     *
     * @param int|string $id
     * @return mixed
     */
    public function find($id);

    /**
     * Find a record or throw exception
     *
     * @param int|string $id
     * @return mixed
     */
    public function findOrFail($id);

    /**
     * Create a new record
     *
     * @param array $data
     * @return mixed
     */
    public function create(array $data);

    /**
     * Update a record
     *
     * @param int|string $id
     * @param array $data
     * @return bool
     */
    public function update($id, array $data): bool;

    /**
     * Delete a record
     *
     * @param int|string $id
     * @return bool
     */
    public function delete($id): bool;

    /**
     * Permanently delete a record
     *
     * @param int|string $id
     * @return bool
     */
    public function forceDelete($id): bool;

    /**
     * Restore a soft-deleted record
     *
     * @param int|string $id
     * @return bool
     */
    public function restore($id): bool;
}
