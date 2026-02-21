<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function myTickets(Request $request)
    {
        $tickets = $request->user()
            ->tickets()
            ->with('event')
            ->orderByDesc('purchase_date')
            ->paginate(20);

        return response()->json($tickets);
    }

    public function show(Request $request, $id)
    {
        $ticket = Ticket::where('user_id', $request->user()->id)
            ->with('event')
            ->findOrFail($id);

        return response()->json($ticket);
    }

    public function validateTicket(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $ticket = Ticket::where('qr_code', $request->qr_code)->first();

        if (!$ticket) {
            return response()->json(['valid' => false, 'message' => 'Ticket not found'], 404);
        }

        if ($ticket->status === 'used') {
            return response()->json(['valid' => false, 'message' => 'Ticket already used']);
        }

        if ($ticket->status === 'cancelled') {
            return response()->json(['valid' => false, 'message' => 'Ticket cancelled']);
        }

        return response()->json([
            'valid' => true,
            'ticket' => $ticket->load('event'),
        ]);
    }

    public function useTicket(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->status !== 'active') {
            return response()->json(['message' => 'Ticket cannot be used'], 400);
        }

        $ticket->update(['status' => 'used']);

        return response()->json([
            'ticket' => $ticket->load('event'),
            'message' => 'Ticket validated successfully',
        ]);
    }
}
