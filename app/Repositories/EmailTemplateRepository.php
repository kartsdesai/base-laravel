<?php

namespace App\Repositories;

use App\Contracts\EmailTemplateRepositoryInterface;
use App\Models\EmailTemplate;

class EmailTemplateRepository extends BaseRepository implements EmailTemplateRepositoryInterface
{
    public function __construct(EmailTemplate $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function getPaginated(int $perPage = 15, ?string $search = null)
    {
        $query = $this->model->query();

        if ($search) {
            $query->search($search);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getActive()
    {
        return $this->model->active()->get();
    }
}
