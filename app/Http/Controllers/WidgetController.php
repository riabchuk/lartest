<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class WidgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('widget.index',[
        ]);
    }

}
