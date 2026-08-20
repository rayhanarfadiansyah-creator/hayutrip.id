<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('beranda');
    }

    public function destinasi()
    {
        return view('destinasi');
    }

    public function paket()
    {
        return view('paket');
    }

    public function tentang()
    {
        return view('tentang');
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
