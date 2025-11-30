<?php

namespace App\Domain\Ticket\Entities;

use App\Models\Ticket as TicketModel;
use Illuminate\Support\Carbon;

class Ticket
{
    public function __construct(
        public readonly int $id,
        public readonly string $queueNumber,
        public readonly string $session,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly ?string $updatedAt,
    ) {
    }

    public static function fromModel(TicketModel $ticket): self
    {
        return new self(
            $ticket->id,
            $ticket->queue_number,
            $ticket->session,
            $ticket->status,
            $ticket->created_at?->toDateTimeString() ?? Carbon::now()->toDateTimeString(),
            $ticket->updated_at?->toDateTimeString()
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'queue_number' => $this->queueNumber,
            'session' => $this->session,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
