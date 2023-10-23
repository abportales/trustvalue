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

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Survey $survey)
    {
        $this->survey = $survey;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        if (env('APP_ENV') == "local") {
            logger("desde SurveyEvent: {$this->survey}" . "SurveyDeleted: Surveys.{$this->survey->receiver_user_id}");
        }
        return new PrivateChannel("surveys.{$this->survey->receiver_user_id}");
    }
}
