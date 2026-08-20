<?php

namespace App\Controllers;

class Destinasi extends BaseController
{
    public function index()
    {
        return view('destinasi');
    }

    public function labuanbajo()
    {
        return view('labuanbajo');
    }

    public function rajaampat()
    {
        return view('rajaampat');
    }

    public function kuta()
    {
        return view('kuta');
    }
}