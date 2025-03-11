<?php

namespace App\Services;

use App\Repositories\NotificationRepository;

class NotificationService extends BaseService
{
    /**
     * Constructor
     *
     * @param NotificationRepository $baseRepository
     */
    public function __construct(NotificationRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
