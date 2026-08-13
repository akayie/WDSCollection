<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Dress, Package, Booking};
use Illuminate\Support\Facades\{DB, Auth, Mail};
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\BookingConfirmed;

class BookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. FRONTEND METHODS (Customer Facing)
    |--------------------------------------------------------------------------
    */

    /**
     * Show the booking form for a specific item.
     * URL: /booking?id=1&type=dress
     */
    public function create(Request $request)
    {
        $id = $request->query('id');
        $type = $request->query('type');

        if ($type === 'package') {
            $item = Package::findOrFail($id);
        } else {
            $item = Dress::findOrFail($id);
            if ($item->quantity <= 0) {
                return redirect()->back()->with('error', 'This item is currently out of stock.');
            }
        }

        // Fetch other options for the sidebar/suggestions
        $packages = Package::where('qty', '>', 0)->get();
        $dresses = Dress::where('quantity', '>', 0)->get();

        return view('front.booking', compact('item', 'type', 'packages', 'dresses'));
    }

    /**
     * Store the initial booking request.
     * Status is set to 'pending'. Stock is NOT moved yet.
     */
    public function store(Request $request)
{
    $request->validate([
        'customer_name'   => 'required|string|max:255',
        'customer_email'  => 'required|email',
        'customer_phone'  => 'required',
        'booking_date'    => 'required|date|after_or_equal:today',
        'return_date'     => 'required|date|after:booking_date',
        'total_amount'    => 'required|numeric',
        'item_id'         => 'required',
        'item_type'       => 'required',
        'payment_receipt' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Add validation
    ]);

    try {
        // --- HANDLE FILE UPLOAD START ---
        $receiptName = null;
        if ($request->hasFile('payment_receipt')) {
            $file = $request->file('payment_receipt');
            $receiptName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/receipts'), $receiptName);
        }
        // --- HANDLE FILE UPLOAD END ---

        DB::transaction(function () use ($request, $receiptName) {
            $ids = explode(',', $request->item_id);
            $types = explode(',', $request->item_type);

            foreach ($ids as $index => $id) {
                Booking::create([
                    'user_id'         => Auth::id(),
                    'customer_name'   => $request->customer_name,
                    'customer_email'  => $request->customer_email,
                    'customer_phone'  => $request->customer_phone,
                    'booking_date'    => $request->booking_date,
                    'return_date'     => $request->return_date,
                    'total_amount'    => $request->total_amount,
                    'status'          => 'pending',
                    'payment_receipt' => $receiptName, // <--- Add this line here
                    'dress_id'        => ($types[$index] === 'dress') ? $id : null,
                    'package_id'      => ($types[$index] === 'package') ? $id : null,
                    'note'            => $request->note,
                ]);
            }
        });

        return redirect()->route('front.thanks')->with('success', 'Booking submitted successfully!');
    } catch (\Exception $e) {
        return back()->with('error', 'Submission failed: ' . $e->getMessage());
    }
}

    /*
    |--------------------------------------------------------------------------
    | 2. BACKEND LISTING METHODS (Admin Filters)
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $bookings = Booking::with(['dress', 'package', 'user'])->latest()->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function pending()
    {
        $bookings = Booking::with(['dress', 'package', 'user'])->where('status', 'pending')->latest()->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function accepted()
    {
        $bookings = Booking::with(['dress', 'package', 'user'])->where('status', 'confirmed')->latest()->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function completed()
    {
        $bookings = Booking::with(['dress', 'package', 'user'])->where('status', 'completed')->latest()->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    /*
    |--------------------------------------------------------------------------
    | 3. BACKEND ACTION METHODS (Status & Inventory Logic)
    |--------------------------------------------------------------------------
    */

   // To this:
public function detail($id)
{
    $booking = Booking::with(['dress', 'package', 'user'])->findOrFail($id);
    return view('admin.bookings.detail', compact('booking'));
}

    /**
     * The core logic for the Wedding Studio.
     * Decreases stock on 'Confirm', Increases stock on 'Cancel' or 'Complete'.
     */
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::with(['dress', 'package'])->findOrFail($id);
        $oldStatus = $booking->status;
        $newStatus = $request->status;

        // A. Handle Confirmation (Payment Verified -> Stock Out)
        if ($newStatus === 'confirmed' && $oldStatus === 'pending') {
            if ($booking->dress_id) {
                if ($booking->dress->quantity < 1) return back()->with('error', 'Error: Dress out of stock!');
                $booking->dress()->decrement('quantity', 1);
            }
            if ($booking->package_id) {
                if ($booking->package->qty < 1) return back()->with('error', 'Error: Package items out of stock!');
                $booking->package()->decrement('qty', 1);
            }

            // Send Confirmation Email
            if (!empty($booking->customer_email)) {
                Mail::to($booking->customer_email)->send(new BookingConfirmed($booking));
            }
        }

        // B. Handle Completion or Cancellation (Stock In)
        // If the dress is returned (completed) or the order is cancelled AFTER it was confirmed
        if (($newStatus === 'completed' || $newStatus === 'cancelled') && $oldStatus === 'confirmed') {
            if ($booking->dress_id) $booking->dress()->increment('quantity', 1);
            if ($booking->package_id) $booking->package()->increment('qty', 1);
        }
// In updateStatus method
if ($newStatus === 'confirmed' && $oldStatus === 'pending') {
    // ... stock logic ...

    // Refresh the booking with relationships to ensure data is there for the email
    $booking->load(['dress', 'package']);

    if (!empty($booking->customer_email)) {
        Mail::to($booking->customer_email)->send(new BookingConfirmed($booking));
    }
}
        $booking->update(['status' => $newStatus]);

        return back()->with('success', 'Status successfully updated to ' . ucfirst($newStatus));
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Safety: If deleting a confirmed booking, return the stock first
        if ($booking->status === 'confirmed') {
            if ($booking->dress_id) $booking->dress()->increment('quantity', 1);
            if ($booking->package_id) $booking->package()->increment('qty', 1);
        }

        $booking->delete();
        return redirect()->route('backend.bookings.index')->with('success', 'Booking deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | 4. DOCUMENTATION METHODS (PDF Generation)
    |--------------------------------------------------------------------------
    */

    public function downloadReceipt($id)
{
    $booking = Booking::with(['dress', 'package'])->findOrFail($id);

    // Reuse your beautiful blade view for the PDF
    $pdf = Pdf::loadView('emails.receipt', compact('booking'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('Receipt-BK-' . $booking->id . '.pdf');
}

}
