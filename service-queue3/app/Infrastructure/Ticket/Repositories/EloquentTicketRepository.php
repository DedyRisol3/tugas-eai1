<?php

namespace App\Infrastructure\Ticket\Repositories;

use App\Domain\Ticket\Repositories\TicketRepositoryInterface;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;

class EloquentTicketRepository implements TicketRepositoryInterface
{
    public function create(array $attributes): Ticket
    {
        return Ticket::create($attributes);
    }

    public function findLastBySession(string $session, bool $lockForUpdate = false): ?Ticket
    {
        $query = Ticket::where('session', $session)
            ->whereDate('created_at', today())
            ->latest();

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    public function findNextWaiting(string $session, bool $lockForUpdate = false): ?Ticket
    {
        $query = Ticket::where('session', $session)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('id', 'asc');

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    public function countWaiting(string $session): int
    {
        return Ticket::where('session', $session)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->count();
    }

    public function listWaiting(string $session, int $limit = 5): Collection
    {
        return Ticket::where('session', $session)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    public function latestCalled(): ?Ticket
    {
        return Ticket::where('status', 'called')
            ->latest('updated_at')
            ->first();
    }

    public function findByQueueNumber(string $queueNumber): ?Ticket
    {
        return Ticket::where('queue_number', $queueNumber)->first();
    }

    public function save(Ticket $ticket): Ticket
    {
        $ticket->save();

        return $ticket;
    }

    public function history(int $limit = 20): Collection
    {
        return Ticket::orderBy('updated_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
