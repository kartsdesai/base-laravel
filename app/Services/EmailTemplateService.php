<?php

namespace App\Services;

use App\Contracts\EmailTemplateRepositoryInterface;

class EmailTemplateService
{
    public function __construct(
        private EmailTemplateRepositoryInterface $emailTemplateRepository
    ) {}

    /**
     * Create email template
     *
     * @param array $data
     * @return \App\Models\EmailTemplate
     */
    public function create(array $data)
    {
        return $this->emailTemplateRepository->create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Update email template
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_by'] = auth()->id();
        return $this->emailTemplateRepository->update($id, $data);
    }

    /**
     * Get paginated templates
     *
     * @param int $perPage
     * @param string|null $search
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null)
    {
        return $this->emailTemplateRepository->getPaginated($perPage, $search);
    }

    /**
     * Get template by slug
     *
     * @param string $slug
     * @return \App\Models\EmailTemplate|null
     */
    public function getBySlug(string $slug)
    {
        return $this->emailTemplateRepository->findBySlug($slug);
    }

    /**
     * Get all active templates
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActive()
    {
        return $this->emailTemplateRepository->getActive();
    }

    /**
     * Delete template
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->emailTemplateRepository->delete($id);
    }
}
