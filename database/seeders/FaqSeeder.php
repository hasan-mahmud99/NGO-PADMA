<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        $faqs = [
            [
                'question' => 'How can I donate to your organization?',
                'answer' => 'You can donate directly through our website using mobile banking (Bkash, Nagad, Rocket), bank transfer, or by visiting our office. Navigate to the "Donate" page for more details.',
                'category' => 'Donation',
                'order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Is my donation tax-deductible?',
                'answer' => 'Yes, we are a registered non-profit organization. We can provide a donation receipt upon request which you may use for tax deduction purposes according to government regulations.',
                'category' => 'Donation',
                'order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'How can I become a volunteer?',
                'answer' => 'We welcome volunteers! You can register by filling out the form on our "Become a Volunteer" page. Our team will review your application and contact you based on current opportunities.',
                'category' => 'Volunteering',
                'order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Where does my money go?',
                'answer' => 'Your donations are directly used to fund our projects in education, healthcare, disaster relief, and women empowerment. We maintain full transparency and publish annual reports detailing our financial utilization.',
                'category' => 'Transparency',
                'order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Can I sponsor a specific child or project?',
                'answer' => 'Yes, we have sponsorship programs where you can support a specific childs education or a community project. Please contact us directly to discuss sponsorship options.',
                'category' => 'Sponsorship',
                'order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'What areas do you work in?',
                'answer' => 'We primarily work in the northern regions of Bangladesh, focusing on remote and underserved communities, including char areas, to improve livelihood and social justice.',
                'category' => 'Operations',
                'order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'How can I partner with your NGO?',
                'answer' => 'We are always open to partnerships with other organizations, corporations, and government bodies. Please reach out to us via our Contact page or email us directly to discuss potential collaborations.',
                'category' => 'Partnership',
                'order' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('faq')->insert($faqs);
    }
}
