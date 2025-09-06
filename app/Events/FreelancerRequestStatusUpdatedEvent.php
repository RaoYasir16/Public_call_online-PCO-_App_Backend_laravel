<?php

namespace App\Events;

use App\Models\FreelancerRequest;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FreelancerRequestStatusUpdatedEvent implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public FreelancerRequest $freelancerRequest;

    public function __construct(FreelancerRequest $freelancerRequest)
    {
        $this->freelancerRequest = $freelancerRequest;
    }

    public function broadcastOn()
    {
        return ['user.' . $this->freelancerRequest->user_id];
    }

    public function broadcastAs(): string
    {
        return 'freelancer-request-updated';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->freelancerRequest->id,
            'status' => $this->freelancerRequest->status->value,
            'message' => 'approved' === $this->freelancerRequest->status->value
                ? 'Your freelancer request has been approved!'
                : 'Your freelancer request has been rejected.',
        ];
    }
}
