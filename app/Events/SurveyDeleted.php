<?php

namespace App\Events;

use App\Models\Survey;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class SurveyDeleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    public $survey;
    public $user_id;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Survey $survey, int $user_id)
    {
        $this->survey = $survey;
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
            logger("desde SurveyDeleted; data: {$this->survey}" . "channel: surveys.{$this->user_id}");
        }
        return new PrivateChannel("surveys.{$this->user_id}");
    }
}
