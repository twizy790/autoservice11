<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Article;
use App\Models\Review;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'services' => Service::query()
                ->active()
                ->orderBy('category')
                ->orderBy('name')
                ->take(6)
                ->get(),
            'articles' => Article::query()
                ->published()
                ->latest('published_at')
                ->take(3)
                ->get(),
            'reviews' => Review::query()
                ->with('user')
                ->visible()
                ->latest()
                ->take(4)
                ->get(),
            'offers' => [
                [
                    'title' => 'Сезонная диагностика',
                    'description' => 'Комплексная проверка перед дорогой, зимой и межсезоньем.',
                ],
                [
                    'title' => 'Экспресс-сервис',
                    'description' => 'Быстрая замена масел, фильтров и расходников по записи.',
                ],
                [
                    'title' => 'Прозрачная смета',
                    'description' => 'Согласовываем перечень работ и стоимость до начала ремонта.',
                ],
            ],
            'stats' => [
                'services' => Service::query()->active()->count(),
                'appointments' => Appointment::query()->count(),
                'reviews' => Review::query()->visible()->count(),
            ],
        ]);
    }
}
