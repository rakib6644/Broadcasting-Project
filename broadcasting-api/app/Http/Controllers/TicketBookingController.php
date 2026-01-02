<?php

namespace App\Http\Controllers;

use App\Events\TicketNotification;
use Illuminate\Http\Request;

class TicketBookingController extends Controller
{
    public function send()
    {
        $massage = 'A ticket was booked for You!';
        event(new TicketNotification($massage));

        return response()->json([
            'status' => 'success',
            'message' => 'Notification send successfull!'
        ]);
    }
}
