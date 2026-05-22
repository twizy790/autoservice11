<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Article;
use App\Models\Review;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->create([
            'name' => 'Администратор',
            'email' => 'admin@autoservice.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $clients = collect([
            [
                'name' => 'Алексей Смирнов',
                'email' => 'alexey@autoservice.local',
                'password' => Hash::make('password'),
                'role' => 'client',
            ],
            [
                'name' => 'Ирина Котова',
                'email' => 'irina@autoservice.local',
                'password' => Hash::make('password'),
                'role' => 'client',
            ],
            [
                'name' => 'Дмитрий Орлов',
                'email' => 'dmitry@autoservice.local',
                'password' => Hash::make('password'),
                'role' => 'client',
            ],
            [
                'name' => 'Екатерина Волкова',
                'email' => 'ekaterina@autoservice.local',
                'password' => Hash::make('password'),
                'role' => 'client',
            ],
            [
                'name' => 'Павел Захаров',
                'email' => 'pavel@autoservice.local',
                'password' => Hash::make('password'),
                'role' => 'client',
            ],
            [
                'name' => 'Тестовый клиент',
                'email' => 'client@autoservice.local',
                'password' => Hash::make('password'),
                'role' => 'client',
            ],
        ])->map(fn (array $userData) => User::query()->create($userData));

        SiteSetting::query()->create([
            'phone' => '+7 (927) 000-45-67',
            'email' => 'info@autoservice.local',
            'address' => 'Самара, ул. Ново-Садовая, 100',
            'working_hours' => 'Пн-Вс: 09:00-20:00',
            'map_iframe' => '<iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Aexample&amp;source=constructor" width="100%" height="320" frameborder="0"></iframe>',
        ]);

        $services = collect([
            [
                'name' => 'Компьютерная диагностика',
                'slug' => 'kompyuternaya-diagnostika',
                'description' => 'Комплексная проверка электронных систем автомобиля, чтение ошибок и рекомендации по ремонту.',
                'price' => 1800,
                'category' => 'Диагностика',
                'image' => 'images/services/diagnostics.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Замена масла и фильтров',
                'slug' => 'zamena-masla-i-filtrov',
                'description' => 'Быстрое плановое обслуживание с заменой моторного масла, масляного и салонного фильтра.',
                'price' => 2200,
                'category' => 'Техническое обслуживание',
                'image' => 'images/services/maintenance.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Плановое ТО',
                'slug' => 'planovoe-to',
                'description' => 'Плановый регламентный сервис с проверкой основных узлов, жидкостей и расходников.',
                'price' => 4500,
                'category' => 'Техническое обслуживание',
                'image' => 'images/services/maintenance.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Замена тормозных колодок',
                'slug' => 'zamena-tormoznyh-kolodok',
                'description' => 'Снятие, диагностика и замена передних или задних колодок с проверкой суппортов.',
                'price' => 3200,
                'category' => 'Тормозная система',
                'image' => 'images/services/brakes.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Ремонт тормозной системы',
                'slug' => 'remont-tormoznoy-sistemy',
                'description' => 'Проверка тормозов, замена дисков, обслуживание суппортов и прокачка системы.',
                'price' => 5200,
                'category' => 'Тормозная система',
                'image' => 'images/services/brakes.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Диагностика и ремонт подвески',
                'slug' => 'diagnostika-i-remont-podveski',
                'description' => 'Проверка амортизаторов, рычагов, сайлентблоков и замена изношенных деталей.',
                'price' => 3800,
                'category' => 'Ходовая часть',
                'image' => 'images/services/diagnostics.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Развал-схождение 3D',
                'slug' => 'razval-shozhdenie-3d',
                'description' => 'Точная регулировка углов установки колес для устойчивости и равномерного износа шин.',
                'price' => 2600,
                'category' => 'Ходовая часть',
                'image' => 'images/services/tires.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Шиномонтаж и балансировка',
                'slug' => 'shinomontazh-i-balansirovka',
                'description' => 'Сезонная переобувка, монтаж шин, балансировка колес и контроль давления.',
                'price' => 2800,
                'category' => 'Шиномонтаж',
                'image' => 'images/services/tires.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Заправка и обслуживание кондиционера',
                'slug' => 'zapravka-i-obsluzhivanie-kondicionera',
                'description' => 'Проверка герметичности, заправка фреоном и чистка системы кондиционирования.',
                'price' => 3400,
                'category' => 'Климатическая система',
                'image' => 'images/services/maintenance.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Автоэлектрика и поиск неисправностей',
                'slug' => 'avtoelektrika-i-poisk-neispravnostey',
                'description' => 'Диагностика проводки, блоков управления, освещения и датчиков автомобиля.',
                'price' => 3900,
                'category' => 'Автоэлектрика',
                'image' => 'images/services/diagnostics.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Замена аккумулятора',
                'slug' => 'zamena-akkumulyatora',
                'description' => 'Подбор и установка аккумулятора с проверкой генератора и стартера.',
                'price' => 900,
                'category' => 'Автоэлектрика',
                'image' => 'images/services/diagnostics.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Полировка кузова',
                'slug' => 'polirovka-kuzova',
                'description' => 'Восстановительная полировка ЛКП и удаление мелких царапин перед сезоном или продажей.',
                'price' => 7000,
                'category' => 'Детейлинг',
                'image' => 'images/services/brakes.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Предпродажная подготовка',
                'slug' => 'predprodazhnaya-podgotovka',
                'description' => 'Комплексная диагностика, базовый сервис и косметическая подготовка автомобиля к продаже.',
                'price' => 6500,
                'category' => 'Комплексные услуги',
                'image' => 'images/services/diagnostics.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Замена свечей зажигания',
                'slug' => 'zamena-svechey-zazhiganiya',
                'description' => 'Сервис двигателя с заменой свечей и проверкой системы зажигания.',
                'price' => 1900,
                'category' => 'Двигатель',
                'image' => 'images/services/maintenance.svg',
                'is_active' => true,
            ],
        ])->map(fn (array $serviceData) => Service::query()->create($serviceData));

        $serviceMap = $services->keyBy('slug');

        $articles = [
            [
                'title' => 'Когда проходить сезонную диагностику автомобиля',
                'slug' => 'kogda-prohodit-sezonnuyu-diagnostiku-avtomobilya',
                'excerpt' => 'Короткий чек-лист перед летом, зимой и дальней поездкой.',
                'content' => "Сезонная диагностика помогает заранее выявить слабые места автомобиля.\n\nПеред сменой сезона стоит проверить тормоза, аккумулятор, подвеску, состояние шин и уровни технических жидкостей.",
                'image' => 'images/services/diagnostics.svg',
                'is_published' => true,
                'user_id' => $admin->id,
                'published_at' => now()->subDays(14),
                'seo_title' => 'Сезонная диагностика автомобиля',
                'seo_description' => 'Что проверять в автомобиле перед сменой сезона и дальней поездкой.',
            ],
            [
                'title' => 'Почему важно вовремя менять тормозную жидкость',
                'slug' => 'pochemu-vazhno-menyat-tormoznuyu-zhidkost-vovremya',
                'excerpt' => 'Изношенная тормозная жидкость напрямую влияет на безопасность.',
                'content' => "Тормозная жидкость постепенно набирает влагу и теряет свойства.\n\nЕсли затянуть с заменой, растет риск ухудшения торможения и перегрева системы.",
                'image' => 'images/services/brakes.svg',
                'is_published' => true,
                'user_id' => $admin->id,
                'published_at' => now()->subDays(9),
                'seo_title' => 'Когда менять тормозную жидкость',
                'seo_description' => 'Поясняем, зачем следить за состоянием тормозной жидкости и когда ее менять.',
            ],
            [
                'title' => 'Как подготовить автомобиль к дальней поездке',
                'slug' => 'kak-podgotovit-avtomobil-k-dalney-poezdke',
                'excerpt' => 'Простой алгоритм проверки машины перед трассой или отпуском.',
                'content' => "Перед дальней поездкой проверьте шины, тормоза, жидкости, свет и запасное колесо.\n\nЕсли автомобиль давно не был на сервисе, лучше пройти экспресс-диагностику заранее.",
                'image' => 'images/services/tires.svg',
                'is_published' => true,
                'user_id' => $admin->id,
                'published_at' => now()->subDays(4),
                'seo_title' => 'Подготовка автомобиля к дальней поездке',
                'seo_description' => 'Практические рекомендации по подготовке автомобиля к длительной дороге.',
            ],
        ];

        foreach ($articles as $articleData) {
            Article::query()->create($articleData);
        }

        $reviews = [
            [
                'user_id' => $clients[0]->id,
                'rating' => 5,
                'text' => 'Записывался на компьютерную диагностику. Приняли вовремя, показали ошибки и сразу объяснили, что критично, а что можно отложить.',
                'is_visible' => true,
            ],
            [
                'user_id' => $clients[1]->id,
                'rating' => 5,
                'text' => 'Делала плановое ТО и замену масла. Все быстро, чисто и без навязывания лишних работ.',
                'is_visible' => true,
            ],
            [
                'user_id' => $clients[2]->id,
                'rating' => 4,
                'text' => 'После ремонта тормозов машина стала вести себя заметно увереннее. Понравилось, что заранее согласовали стоимость.',
                'is_visible' => true,
            ],
            [
                'user_id' => $clients[3]->id,
                'rating' => 5,
                'text' => 'Обращалась на заправку кондиционера перед летом. Все сделали за один визит, в салоне снова прохладно.',
                'is_visible' => true,
            ],
            [
                'user_id' => $clients[4]->id,
                'rating' => 5,
                'text' => 'Удобный сайт и понятная запись. После шиномонтажа дополнительно подсказали по износу резины и развалу.',
                'is_visible' => true,
            ],
            [
                'user_id' => $clients[5]->id,
                'rating' => 4,
                'text' => 'Приезжал на замену аккумулятора и проверку зарядки. Все сделали оперативно, проблем после запуска нет.',
                'is_visible' => true,
            ],
            [
                'user_id' => $clients[1]->id,
                'rating' => 5,
                'text' => 'Отдавала машину на полировку кузова перед продажей. Внешний вид стал намного лучше, результатом довольна.',
                'is_visible' => true,
            ],
            [
                'user_id' => $clients[2]->id,
                'rating' => 5,
                'text' => 'Хороший сервис по подвеске: нашли стук, быстро заказали детали и на следующий день все установили.',
                'is_visible' => true,
            ],
        ];

        foreach ($reviews as $reviewData) {
            Review::query()->create($reviewData);
        }

        foreach ([
            'news@autoservice.local',
            'offers@autoservice.local',
            'promo@autoservice.local',
            'club@autoservice.local',
        ] as $email) {
            Subscriber::query()->create([
                'email' => $email,
                'subscribed_at' => now(),
                'is_active' => true,
            ]);
        }

        $appointments = [
            [
                'user_id' => $clients[0]->id,
                'service_id' => $serviceMap['kompyuternaya-diagnostika']->id,
                'appointment_date' => now()->addDay()->toDateString(),
                'appointment_time' => '10:00',
                'status' => Appointment::STATUS_CONFIRMED,
                'customer_name' => $clients[0]->name,
                'customer_phone' => '+7 (927) 111-22-33',
                'customer_email' => $clients[0]->email,
                'car_model' => 'Skoda Octavia A7',
                'notes' => 'Проверить автомобиль перед поездкой в другой город.',
            ],
            [
                'user_id' => $clients[1]->id,
                'service_id' => $serviceMap['planovoe-to']->id,
                'appointment_date' => now()->addDays(2)->toDateString(),
                'appointment_time' => '12:30',
                'status' => Appointment::STATUS_NEW,
                'customer_name' => $clients[1]->name,
                'customer_phone' => '+7 (927) 222-33-44',
                'customer_email' => $clients[1]->email,
                'car_model' => 'Hyundai Solaris',
                'notes' => 'Плановая замена масла, фильтров и осмотр ходовой части.',
            ],
            [
                'user_id' => $clients[2]->id,
                'service_id' => $serviceMap['remont-tormoznoy-sistemy']->id,
                'appointment_date' => now()->addDays(3)->toDateString(),
                'appointment_time' => '15:00',
                'status' => Appointment::STATUS_COMPLETED,
                'customer_name' => $clients[2]->name,
                'customer_phone' => '+7 (927) 333-44-55',
                'customer_email' => $clients[2]->email,
                'car_model' => 'Volkswagen Polo',
                'notes' => 'Скрип и вибрация при торможении.',
            ],
            [
                'user_id' => $clients[3]->id,
                'service_id' => $serviceMap['zapravka-i-obsluzhivanie-kondicionera']->id,
                'appointment_date' => now()->addDays(4)->toDateString(),
                'appointment_time' => '11:15',
                'status' => Appointment::STATUS_CONFIRMED,
                'customer_name' => $clients[3]->name,
                'customer_phone' => '+7 (927) 444-55-66',
                'customer_email' => $clients[3]->email,
                'car_model' => 'Kia Rio',
                'notes' => 'Кондиционер плохо охлаждает салон.',
            ],
            [
                'user_id' => $clients[4]->id,
                'service_id' => $serviceMap['shinomontazh-i-balansirovka']->id,
                'appointment_date' => now()->addDays(5)->toDateString(),
                'appointment_time' => '09:30',
                'status' => Appointment::STATUS_NEW,
                'customer_name' => $clients[4]->name,
                'customer_phone' => '+7 (927) 555-66-77',
                'customer_email' => $clients[4]->email,
                'car_model' => 'Toyota Camry',
                'notes' => 'Сезонная смена шин и балансировка комплекта.',
            ],
            [
                'user_id' => $clients[5]->id,
                'service_id' => $serviceMap['avtoelektrika-i-poisk-neispravnostey']->id,
                'appointment_date' => now()->addDays(6)->toDateString(),
                'appointment_time' => '16:20',
                'status' => Appointment::STATUS_CANCELLED,
                'customer_name' => $clients[5]->name,
                'customer_phone' => '+7 (927) 666-77-88',
                'customer_email' => $clients[5]->email,
                'car_model' => 'Ford Focus 3',
                'notes' => 'Периодически загорается ошибка по электронике.',
            ],
            [
                'user_id' => $clients[0]->id,
                'service_id' => $serviceMap['diagnostika-i-remont-podveski']->id,
                'appointment_date' => now()->addDays(7)->toDateString(),
                'appointment_time' => '13:40',
                'status' => Appointment::STATUS_CONFIRMED,
                'customer_name' => $clients[0]->name,
                'customer_phone' => '+7 (927) 111-22-33',
                'customer_email' => $clients[0]->email,
                'car_model' => 'Skoda Octavia A7',
                'notes' => 'Стук в передней подвеске на неровностях.',
            ],
            [
                'user_id' => $clients[2]->id,
                'service_id' => $serviceMap['polirovka-kuzova']->id,
                'appointment_date' => now()->addDays(8)->toDateString(),
                'appointment_time' => '14:10',
                'status' => Appointment::STATUS_NEW,
                'customer_name' => $clients[2]->name,
                'customer_phone' => '+7 (927) 333-44-55',
                'customer_email' => $clients[2]->email,
                'car_model' => 'Mazda 6',
                'notes' => 'Освежить лакокрасочное покрытие перед продажей автомобиля.',
            ],
        ];

        foreach ($appointments as $appointmentData) {
            Appointment::query()->create($appointmentData);
        }
    }
}
