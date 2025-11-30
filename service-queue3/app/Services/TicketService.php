<?php

namespace App\Services;

use App\Domain\Ticket\Entities\Ticket as TicketEntity;
use App\Domain\Ticket\Repositories\TicketRepositoryInterface;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TicketService
{
    private const VALID_STATUSES = ['waiting', 'called', 'finished', 'skipped'];

    public function __construct(private TicketRepositoryInterface $repository) {}

    public function takeQueue($session): Ticket
    {
        return DB::transaction(function () use ($session) {
            $lastTicket = $this->repository->findLastBySession($session, true);
            $lastNumber = $lastTicket ? intval(substr($lastTicket->queue_number, 1)) : 0;
            $nextNumber = $lastNumber + 1;
            $queueCode = $session . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            return $this->repository->create([
                'queue_number' => $queueCode,
                'session' => $session,
                'status' => 'waiting',
            ]);
        });
    }

    public function callNext($session): Ticket
    {
        return DB::transaction(function () use ($session) {
            $ticket = $this->repository->findNextWaiting($session, true);

            if (!$ticket) {
                throw new \RuntimeException('Antrian kosong');
            }

            $ticket->status = 'called';

            return $this->repository->save($ticket);
        });
    }

    public function getDashboardStats(): array
    {
        return [
            'waitingA' => $this->repository->countWaiting('A'),
            'waitingB' => $this->repository->countWaiting('B'),
            'listA' => $this->mapCollection($this->repository->listWaiting('A', 6)),
            'listB' => $this->mapCollection($this->repository->listWaiting('B', 6)),
            'current' => $this->mapTicket($this->repository->latestCalled()),
        ];
    }

    public function getHistory(int $limit = 20): array
    {
        return $this->mapCollection($this->repository->history($limit));
    }

    public function updateStatus(string $queueNumber, string $status): Ticket
    {
        if (!in_array($status, self::VALID_STATUSES, true)) {
            throw new \InvalidArgumentException('Status tidak valid');
        }

        $ticket = $this->repository->findByQueueNumber($queueNumber);

        if (!$ticket) {
            throw new \RuntimeException('Nomor tidak ditemukan');
        }

        $ticket->status = $status;

        return $this->repository->save($ticket);
    }

    public function getCurrentTicket(): ?array
    {
        return $this->mapTicket($this->repository->latestCalled());
    }

    private function mapCollection(Collection $tickets): array
    {
        return $tickets->map(fn(Ticket $ticket) => TicketEntity::fromModel($ticket)->toArray())->all();
    }

    private function mapTicket(?Ticket $ticket): ?array
    {
        if (!$ticket) {
            return null;
        }

        return TicketEntity::fromModel($ticket)->toArray();
    }
}
