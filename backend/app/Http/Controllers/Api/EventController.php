<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query();

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->upcoming) {
            $query->where('date', '>=', now()->toDateString());
        }

        if ($request->featured) {
            $query->where('is_featured', true);
        }

        $events = $query->where('available_tickets', '>', 0)
            ->orderBy('date', 'asc')
            ->paginate(20);

        return response()->json($events);
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return response()->json($event);
    }

    public function discounts()
    {
        $events = Event::whereNotNull('discount_price')
            ->where('discount_price', '<', \DB::raw('ticket_price'))
            ->where('available_tickets', '>', 0)
            ->where('date', '>=', now()->toDateString())
            ->orderByDesc(\DB::raw('(ticket_price - discount_price) / ticket_price'))
            ->paginate(20);

        return response()->json($events);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'ticket_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'discount_code' => 'nullable|string',
            'total_tickets' => 'required|integer|min:1',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'category' => 'nullable|string',
        ]);

        $event = Event::create([
            'organizer_id' => $request->user()->id,
            'name' => $request->name,
            'description' => $request->description,
            'venue' => $request->venue,
            'date' => $request->date,
            'time' => $request->time,
            'ticket_price' => $request->ticket_price,
            'discount_price' => $request->discount_price,
            'discount_code' => $request->discount_code,
            'total_tickets' => $request->total_tickets,
            'available_tickets' => $request->total_tickets,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'category' => $request->category ?? 'general',
        ]);

        return response()->json([
            'event' => $event,
            'message' => 'Event created successfully',
        ], 201);
    }

    public function purchase(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'discount_code' => 'nullable|string',
        ]);

        $event = Event::findOrFail($id);

        if ($event->available_tickets < $request->quantity) {
            return response()->json(['message' => 'Not enough tickets available'], 400);
        }

        // Calculate price
        $unitPrice = $event->ticket_price;
        
        // Apply discount if user is logged in or has valid discount code
        $user = $request->user();
        $isLoggedIn = $user !== null;
        
        if ($request->discount_code && $request->discount_code === $event->discount_code) {
            $unitPrice = $event->discount_price;
        } elseif ($isLoggedIn && $event->discount_price) {
            // Logged in users get discount
            $unitPrice = $event->discount_price;
        } elseif ($isLoggedIn) {
            // Default 10% discount for logged in users
            $unitPrice = $event->ticket_price * 0.9;
        }

        $totalPrice = $unitPrice * $request->quantity;

        // Create ticket
        $ticket = Ticket::create([
            'event_id' => $event->id,
            'user_id' => $user ? $user->id : null,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'active',
        ]);

        // Update available tickets
        $event->decrement('available_tickets', $request->quantity);

        return response()->json([
            'ticket' => $ticket,
            'event' => $event,
            'total_price' => $totalPrice,
            'message' => 'Ticket purchased successfully',
        ], 201);
    }
}
