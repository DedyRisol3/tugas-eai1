<?php

namespace App\Http\Controllers;

use App\Events\QueueUpdated;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private TicketService $ticketService) {}

    public function takeQueue(Request $request)
    {
        $request->validate(['session' => 'required|in:A,B']);
        $session = $request->session;

        $ticket = $this->ticketService->takeQueue($session);

        // QueueUpdated::dispatch($ticket);
        broadcast(new QueueUpdated($ticket));

        return response()->json([
            'status' => 'success',
            'data' => $ticket,
        ]);
    }

    public function callNext(Request $request)
    {
        $request->validate(['session' => 'required|in:A,B']);

        try {
            $ticket = $this->ticketService->callNext($request->session);
        } catch (\RuntimeException $exception) {
            return response()->json(['message' => 'Antrian kosong'], 404);
        }

        // QueueUpdated::dispatch($ticket);
        broadcast(new QueueUpdated($ticket));

        return response()->json([
            'status' => 'success',
            'data' => $ticket,
        ]);
    }

    public function dashboardStats()
    {
        return response()->json($this->ticketService->getDashboardStats());
    }

    public function history()
    {
        return response()->json($this->ticketService->getHistory());
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'queue_number' => 'required|string',
            'status' => 'required|in:waiting,called,finished,skipped',
        ]);

        try {
            $ticket = $this->ticketService->updateStatus(
                $request->queue_number,
                $request->status
            );
        } catch (\RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 404);
        }

        QueueUpdated::dispatch($ticket);

        return response()->json([
            'status' => 'success',
            'data' => $ticket,
        ]);
    }

    public function current()
    {
        return response()->json($this->ticketService->getCurrentTicket());
    }
}
