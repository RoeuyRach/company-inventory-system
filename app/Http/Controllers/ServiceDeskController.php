<?php

namespace App\Http\Controllers;

use App\Models\ServiceDeskTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceDeskController extends Controller
{
    // 🖥️ For Users & Admins: Display the Service Desk Dashboard
    public function index()
    {
        // If user is Admin, they see ALL tickets. Regular users only see their own.
        if (Auth::user()->role === 'admin' || Auth::user()->is_admin) { // Adjust key based on your User model
            $tickets = ServiceDeskTicket::with('user')->latest()->get();
        } else {
            $tickets = ServiceDeskTicket::where('user_id', Auth::id())->latest()->get();
        }

        // Calculate actual live metrics
        $metrics = [
            'open' => ServiceDeskTicket::where('status', 'Open')->count(),
            'pending' => ServiceDeskTicket::where('status', 'In Progress')->count(),
            'solved' => ServiceDeskTicket::where('status', 'Closed')->count(),
        ];

        return view('service-desk', compact('tickets', 'metrics'));
    }

    // 📤 Handle Ticket Submission & Image Upload
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'priority' => 'required|string',
            'asset_tag' => 'nullable|string|max:100',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // max 10MB
        ]);

        $imagePath = null;
        // Check if an image was uploaded
        if ($request->hasFile('image')) {
            // Save the image inside storage/app/public/tickets
            $imagePath = $request->file('image')->store('tickets', 'public');
        }

        // Generate unique incremental ticket sequence number
        $lastTicket = ServiceDeskTicket::latest()->first();
        $nextNumber = $lastTicket ? ((int) str_replace('TK-', '', $lastTicket->ticket_number)) + 1 : 1000;
        $ticketNumber = 'TK-' . $nextNumber;

        ServiceDeskTicket::create([
            'user_id' => Auth::id(),
            'ticket_number' => $ticketNumber,
            'title' => $request->title,
            'category' => $request->category,
            'priority' => $request->priority,
            'asset_tag' => $request->asset_tag,
            'description' => $request->description,
            'image_path' => $imagePath,
            'status' => 'Open',
        ]);

        return redirect()->back()->with('success', "Ticket {$ticketNumber} has been successfully submitted!");
    }

    // 🔄 For Admins: Update Ticket Status (Change Open -> In Progress -> Closed)
    public function updateStatus(Request $request, $id)
    {
        $ticket = ServiceDeskTicket::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:Open,In Progress,Closed'
        ]);

        $ticket->update(['status' => $request->status]);

        return response()->json(['success' => true, 'message' => "Ticket {$ticket->ticket_number} updated to {$request->status}"]);
    }
}