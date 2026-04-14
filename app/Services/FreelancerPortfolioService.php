<?php

namespace App\Services;

use App\Models\FreelancerPortfolio;
use App\Repositories\FreelancerPortfolioRepository;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FreelancerPortfolioService extends BaseService
{
    /**
     * Constructor
     *
     * @param FreelancerPortfolioRepository $baseRepository
     */
    public function __construct(FreelancerPortfolioRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }

    /**
     * Create new portfolio item
     *
     * @param int $freelancerId
     * @param $image
     * @return Model
     */
    public function createPortfolio(int $freelancerId, $image): Model
    {
        $directory = FreelancerPortfolio::STORAGE_DIRECTORY . '/' . $freelancerId;
        $payload['image'] = Storage::disk('public')->put($directory, $image);
        $payload['freelancer_id'] = $freelancerId;

        return $this->create($payload);
    }

    /**
     * Delete Portfolio Item
     *
     * @param int $freelancerId
     * @param $portfolioId
     * @throws Exception
     */
    public function deletePortfolio(int $freelancerId, $portfolioId): void
    {
        $portfolio = $this->findOrFail($portfolioId);

        if ((int)$portfolio->freelancer_id !== $freelancerId) {
            throw new Exception("You don't have permission to perform this action", 422);
        }

        if (Storage::disk('public')->exists($portfolio->image)) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();
    }

    /**
     * Clean up user portfolio data for account deletion
     *
     * @param int $userId
     * @return void
     */
    public function cleanupUserPortfolio(int $userId): void
    {
        foreach ($this->allWhere([['freelancer_id', '=', $userId]]) as $portfolio) {
            if ($portfolio->image && Storage::disk('public')->exists($portfolio->image)) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $portfolio->delete();
        }
    }

    /**
     * Clean up user portfolio files for account deletion
     *
     * @param int $userId
     * @return void
     */
    public function cleanupUserFiles(int $userId): void
    {
        $portfolioItems = $this->allWhere([['freelancer_id', '=', $userId]]);

        foreach ($portfolioItems as $item) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
        }
    }
}
