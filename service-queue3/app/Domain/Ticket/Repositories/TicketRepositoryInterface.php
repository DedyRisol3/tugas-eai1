<?php

namespace App\Domain\Ticket\Repositories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;

interface TicketRepositoryInterface
{
    public function create(array $attributes): Ticket;

    public function findLastBySession(string $session, bool $lockForUpdate = false): ?Ticket;

    public function findNextWaiting(string $session, bool $lockForUpdate = false): ?Ticket;

    public function countWaiting(string $session): int;

    public function listWaiting(string $session, int $limit = 5): Collection;

    public function latestCalled(): ?Ticket;

    public function findByQueueNumber(string $queueNumber): ?Ticket;

    public function save(Ticket $ticket): Ticket;

    public function history(int $limit = 20): Collection;
}
