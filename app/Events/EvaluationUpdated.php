<?php

namespace App\Events;

use App\Models\Evaluation;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EvaluationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $evaluation;
    public $user_id;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Evaluation $evaluation, int $user_id)
    {
        $this->evaluation = $evaluation;
        $this->user_id = $user_id;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        if (env('APP_ENV') == "local") {
            logger("desde EvaluationUpdated: {$this->evaluation}" . "channel: evaluations.{$this->user_id}");
        }
        return new PrivateChannel("evaluations.{$this->user_id}");
    }
}
