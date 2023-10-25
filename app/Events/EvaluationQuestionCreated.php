<?php

namespace App\Events;

use App\Models\EvaluationQuestion;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EvaluationQuestionCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $evaluation_question;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(EvaluationQuestion $evaluation_question)
    {
        $this->evaluation_question = $evaluation_question;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        if (env('APP_ENV') == "local") {
            logger("desde EvaluationQuestionCreated: {$this->evaluation_question}" . "EvaluationQuestionCreated: evaluation_questions.{$this->evaluation_question->evaluation->receiver_user_id}");
        }
        return new PrivateChannel("evaluation_questions.{$this->evaluation_question->evaluation->receiver_user_id}");
    }
}
