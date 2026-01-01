<?php

namespace App\Http\Controllers;

use App\Models\invoice_attachments;
use App\Models\invoices;
use App\Models\invoices_details;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Storage;

class InvoicesDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(invoices_details $invoices_details)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, Request $request)
    {
        $notificationId = $request->notificationId;
        $user = $user = User::where('name', $notificationId)->first();

        // dd($request);
        // $userUnreadNotification= auth()->user()->unreadNotifications;

        // if($userUnreadNotification) {
        //     $userUnreadNotification->markAsRead();
        //     return back();
        // }
        $notification = auth()->user()
            ->unreadNotifications()
            ->where('id', $user->id)
            ->where('id', $user->id)
            ->first();

        if ($notification) {
            $notification->markAsRead();
        }

        $invoices = invoices::where('id', $id)->first();
        $details = invoices_Details::where('id_Invoice', $id)->get();
        $attachments = invoice_attachments::where('invoice_id', $id)->get();

        return view('invoices.details_invoices', compact('invoices', 'details', 'attachments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoices_details $invoices_details)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $invoices = invoice_attachments::findOrFail($request->id_file);
        $invoices->delete();
        Storage::disk('files_uploads')->delete($request->invoice_number.'/'.$request->file_name);
        // Storage::disk('files_uploads')->deleteDirectory($request->invoice_number);

        session()->flash('delete', 'تم حذف المرفق بنجاح');

        return back();
    }

    public function open_file($invoice_number, $file_name)
    {
        $path = Storage::disk('files_uploads')->path($invoice_number.'/'.$file_name);

        return response()->file($path);
    }

    public function get_file($invoice_number, $file_name)
    {
        $path = Storage::disk('files_uploads')->path($invoice_number.'/'.$file_name);

        return response()->download($path);
    }

    public function show_notify($id)
    {
        $notification = DatabaseNotification::find($id);

        if (!$notification) {
        abort(404, 'Notification not found');
        }
        $notification->markAsRead();

        // $notification= ->notificationId;
        // $user = $user = User::where('name',$notification )->first();

        //  $notification = auth()->user()
        //     ->unreadNotifications()
        //     ->where('id', $user->id)
        //     ->where('id', $user->id)
        //     ->first();

        // if ($notification) {
        //     $notification->markAsRead();
        // }

        $invoices = invoices::where('id', $notification->data['id'])->first();
        $details  = invoices_Details::where('id_Invoice', $notification->data['id'])->get();
        $attachments  = invoice_attachments::where('invoice_id', $notification->data['id'])->get();

        return view('invoices.details_invoices', compact('invoices', 'details', 'attachments'));
    }
}
