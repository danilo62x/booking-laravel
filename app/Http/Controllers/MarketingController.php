<?php

namespace App\Http\Controllers;

use App\Support\BkData;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'pageTitle' => null,
            'services' => BkData::featuredServices(6),
            'professionals' => BkData::activeProfessionals(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'pageTitle' => __('Serviços'),
        ]);
    }

    public function booking(): View
    {
        return view('pages.booking', [
            'pageTitle' => __('Agendar'),
        ]);
    }

    public function myBookings(): View
    {
        return view('pages.my-bookings', [
            'pageTitle' => __('Meus agendamentos'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'pageTitle' => __('Sobre'),
            'professionals' => BkData::activeProfessionals(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => __('Contato')]);
    }
}
