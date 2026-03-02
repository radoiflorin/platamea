<?php

namespace Database\Seeders;

use App\Models\ReminderCategory;
use App\Models\ReminderCategoryTranslation;
use App\Models\ReminderTemplate;
use App\Models\ReminderTemplateTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReminderSeeder extends Seeder
{
    public function run(): void
    {
        $locales = config('app.supported_locales', ['ro', 'en']);

        $categories = [
            [
                'slug' => 'administrative-taxes',
                'icon' => 'building-office',
                'name' => [
                    'ro' => 'Administrativ & taxe',
                    'en' => 'Administrative & taxes',
                ],
                'templates' => [
                    'Impozit auto',
                    'Impozit locuinta',
                    'Declaratie unica',
                    'Rovinieta',
                    'RCA / CASCO / ITP',
                    'Pasaport',
                ],
            ],
            [
                'slug' => 'banking-finance',
                'icon' => 'banknotes',
                'name' => [
                    'ro' => 'Bancar & finante',
                    'en' => 'Banking & finance',
                ],
                'templates' => [
                    'Reinnoire card',
                    'Expirare promotii dobanzi',
                    'Refinantare credit',
                ],
            ],
            [
                'slug' => 'household-personal',
                'icon' => 'home-modern',
                'name' => [
                    'ro' => 'Casa & personal',
                    'en' => 'Household & personal',
                ],
                'templates' => [
                    'Citire index utilitati',
                    'Verificare centrala termica',
                    'Verificare aer conditionat',
                    'Revizie auto/electrocasnice',
                ],
            ],
            [
                'slug' => 'health-life',
                'icon' => 'heart',
                'name' => [
                    'ro' => 'Sanatate & familie',
                    'en' => 'Health & life',
                ],
                'templates' => [
                    'Programari medic',
                    'Analize anuale',
                    'Vaccin copil',
                    'Retete recurente',
                    'Zile de nastere / evenimente',
                ],
            ],
            [
                'slug' => 'freelancers-entrepreneurs',
                'icon' => 'briefcase',
                'name' => [
                    'ro' => 'Freelanceri & antreprenori',
                    'en' => 'Freelancers & entrepreneurs',
                ],
                'templates' => [
                    'Emitere factura lunara',
                    'Reinnoire domeniu/hosting',
                    'Deadlines proiecte',
                    'Documente catre contabilitate',
                ],
            ],
            [
                'slug' => 'expirable-documents',
                'icon' => 'identification',
                'name' => [
                    'ro' => 'Documente cu expirare',
                    'en' => 'Expirable documents',
                ],
                'templates' => [
                    'Buletin',
                    'Permis auto',
                    'Asigurari',
                    'Certificate / licente',
                ],
            ],
            [
                'slug' => 'subscriptions',
                'icon' => 'bookmark',
                'name' => [
                    'ro' => 'Abonamente',
                    'en' => 'Subscriptions',
                ],
                'templates' => [
                    'Sala',
                    'Streaming',
                    'Telefonie / internet',
                    'Software SaaS',
                ],
            ],
            [
                'slug' => 'custom-reminders',
                'icon' => 'sparkles',
                'name' => [
                    'ro' => 'Personalizat',
                    'en' => 'Custom reminders',
                ],
                'templates' => [],
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = ReminderCategory::firstOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'icon' => $categoryData['icon'],
                    'is_system' => true,
                ]
            );

            foreach ($locales as $locale) {
                $name = $categoryData['name'][$locale] ?? $categoryData['name']['en'];

                ReminderCategoryTranslation::updateOrCreate(
                    ['category_id' => $category->id, 'locale' => $locale],
                    ['name' => $name]
                );
            }

            foreach ($categoryData['templates'] as $templateTitle) {
                $template = ReminderTemplateTranslation::query()
                    ->where('locale', 'ro')
                    ->where('title', $templateTitle)
                    ->whereHas('template', fn ($query) => $query->where('category_id', $category->id))
                    ->first()
                    ?->template;

                if (! $template) {
                    $template = ReminderTemplate::create([
                        'category_id' => $category->id,
                        'default_recurrence_type' => null,
                        'default_recurrence_interval' => null,
                        'default_notify_before_days' => 7,
                        'default_due_month' => null,
                        'default_due_day' => null,
                        'is_active' => true,
                    ]);
                }

                foreach ($locales as $locale) {
                    $translation = $locale === 'en'
                        ? $this->translateTitle($templateTitle)
                        : $templateTitle;

                    ReminderTemplateTranslation::updateOrCreate(
                        ['template_id' => $template->id, 'locale' => $locale],
                        ['title' => $translation]
                    );
                }
            }
        }
    }

    protected function translateTitle(string $title): string
    {
        $dictionary = [
            'Impozit auto' => 'Car tax',
            'Impozit locuinta' => 'Home tax',
            'Declaratie unica' => 'Annual declaration',
            'Rovinieta' => 'Road vignette',
            'RCA / CASCO / ITP' => 'Insurance / inspection',
            'Pasaport' => 'Passport',
            'Reinnoire card' => 'Card renewal',
            'Expirare promotii dobanzi' => 'Rate promo expiry',
            'Refinantare credit' => 'Loan refinance',
            'Citire index utilitati' => 'Utilities readings',
            'Verificare centrala termica' => 'Boiler check',
            'Verificare aer conditionat' => 'AC check',
            'Revizie auto/electrocasnice' => 'Car/appliance service',
            'Programari medic' => 'Doctor appointments',
            'Analize anuale' => 'Annual check-up',
            'Vaccin copil' => 'Child vaccine',
            'Retete recurente' => 'Recurring prescriptions',
            'Zile de nastere / evenimente' => 'Birthdays / events',
            'Emitere factura lunara' => 'Monthly invoicing',
            'Reinnoire domeniu/hosting' => 'Domain/hosting renewal',
            'Deadlines proiecte' => 'Project deadlines',
            'Documente catre contabilitate' => 'Documents for accounting',
            'Buletin' => 'ID card',
            'Permis auto' => 'Driving license',
            'Asigurari' => 'Insurances',
            'Certificate / licente' => 'Certificates / licenses',
            'Sala' => 'Gym membership',
            'Streaming' => 'Streaming subscription',
            'Telefonie / internet' => 'Phone / internet',
            'Software SaaS' => 'SaaS software',
        ];

        return $dictionary[$title] ?? Str::headline($title);
    }
}
