<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class OwnerRoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('owner.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();

        return view('owner.rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id'    => ['required', 'exists:room_types,id'],
            'name'            => ['required', 'string', 'max:255'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'description'     => ['nullable', 'string'],
            'image'           => ['nullable', 'url', 'max:500'],
            'capacity'        => ['required', 'integer', 'min:1'],
            'status'          => ['required', 'in:available,unavailable'],
        ]);

        $validated['user_id'] = auth()->id();

        Room::create($validated);

        return redirect()->route('owner.rooms.index')
            ->with('success', 'Room created successfully.');
    }

    public function edit(Room $room)
    {
        $this->authorizeRoom($room);

        $roomTypes = RoomType::all();

        return view('owner.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $this->authorizeRoom($room);

        $validated = $request->validate([
            'room_type_id'    => ['required', 'exists:room_types,id'],
            'name'            => ['required', 'string', 'max:255'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'description'     => ['nullable', 'string'],
            'image'           => ['nullable', 'url', 'max:500'],
            'capacity'        => ['required', 'integer', 'min:1'],
            'status'          => ['required', 'in:available,unavailable'],
        ]);

        $room->update($validated);

        return redirect()->route('owner.rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $this->authorizeRoom($room);

        $room->delete();

        return redirect()->route('owner.rooms.index')
            ->with('success', 'Room deleted successfully.');
    }

    private function authorizeRoom(Room $room): void
    {
        if (auth()->user()->isAdmin()) {
            return;
        }

        abort_if($room->user_id !== auth()->id(), 403, 'You do not own this room.');
    }
}
