<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PollController extends Controller
{
    public function index()
    {
        return view('polls');    }

    public function viewPoll($id)
    {
        return "Viewing poll ID: " . $id;
    }

    public function vote(Request $request)
    {
        return "Vote submitted";
    }

    public function results($id)
    {
        return "Results for poll ID: " . $id;
    }
}