<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QueueEntry;

class QueueController extends Controller
{
    public function index()
    {
        $queue = QueueEntry::with('user')->orderBy('position')->get();
        return response()->json($queue);
    }
}
