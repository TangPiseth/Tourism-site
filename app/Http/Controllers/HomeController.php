?<php

public function index()
{
    return view('home', [
        'attractions' => Attraction::take(6)->get(),
        'accommodations' => Accommodation::take(3)->get()
    ]);
}