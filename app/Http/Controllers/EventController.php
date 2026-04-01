<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    public function siege()
    {
        return view('events.siege');
    }

    public function ashura()
    {
        return view('events.ashura');
    }
}
