<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['name' => 'Dr. JunSeok Ioseph Hwang'],
            [
                'title' => 'Tenured Full Professor, Technology Management, Economics, and Policy',
                'department' => 'Technology Management, Economics, and Policy Program (TEMEP), College of Engineering',
                'institution' => 'Seoul National University',
                'location' => 'Seoul, Republic of Korea',
                'email' => 'junhwang@snu.ac.kr',
                'office_phone' => '+82-2-880-8679',
                'mobile_phone' => '+82-10-9771-1222',
                'fax' => '+82-2-880-8389',
                'office_address' => 'Rm 320, Bldg 37, Technology Management, Economics, and Policy Program, College of Engineering, Seoul National University, Gwanak-ro 1, Gwanak-gu, Seoul 08826, Korea',
                'office_address_secondary' => 'Rm 132, Bldg 39, Seoul National University Global Research, Development & Business Center (GRC), Gwanak-ro 1, Gwanak-gu, Seoul 08826, Korea',
                'research_summary' => 'Technological innovation, emerging technology, and the economics and policy of information and communications networks.',
                'bio_short' => 'Dr. JunSeok Ioseph Hwang is a tenured full professor in the Technology Management, Economics, and Policy Program at Seoul National University, where he also heads the Integrated Major in Smart City Global Convergence. His work examines technological innovation, emerging technology, and the economics and policy of information and communications networks.',
                'bio_extended' => 'Dr. JunSeok Ioseph Hwang is a tenured full professor in the Technology Management, Economics, and Policy Program at Seoul National University\'s College of Engineering, and head of the Integrated Major in Smart City Global Convergence. He also teaches in the Graduate School of Engineering Practice and directs the university\'s Global R&DB Center. His research spans technological innovation, emerging technology, science and technology policy, and the economics of information and communications networks, with work published in Research Policy, Technovation, Telecommunications Policy, and Technological Forecasting and Social Change. He holds a PhD in Information Science and Telecommunications from the University of Pittsburgh.',
                'bio_full' => 'Dr. JunSeok Ioseph Hwang is a tenured full professor in the Technology Management, Economics, and Policy Program (TEMEP) at Seoul National University\'s College of Engineering, a position he has held since 2010. He is also a tenured full professor in the Graduate School of Engineering Practice and head of the Integrated Major in Smart City Global Convergence. Before joining Seoul National University he was an assistant professor at Syracuse University from 2000 to 2003, and he has served as a visiting academic research fellow at Hewlett Packard Laboratories in Bristol.

His research examines how technology, institutions, and markets interact. It covers technological innovation and emerging technology, science and technology policy, information and communications technology policy, network economics, network performance and efficiency, and spectrum allocation policy. This work has appeared in journals including Research Policy, Technovation, Telecommunications Policy, Technological Forecasting and Social Change, the Journal of Product Innovation Management, and Scientometrics.

At Seoul National University he directs the Global R&DB Center, the International Technology Professional Program, the Appropriate Technology Center at the Institute for Sustainable Development, and the ASEAN Smart City Professional Program. Through these programmes he has led collaborations with the World Bank Group, the Export-Import Bank of Korea, UN DESA, the Green Climate Fund, and universities and governments across ASEAN, Africa, and Latin America.

He teaches in the fields of technology management and technology policy, and supervises graduate research on innovation, smart cities, and the economics of digital infrastructure. He holds a PhD in Information Science and Telecommunications from the University of Pittsburgh, a master\'s degree in Telecommunications from the University of Colorado Boulder, and a bachelor\'s degree in Mathematics from Yonsei University.',
                'photo_path' => 'media/portrait-junseok-hwang.jpg',
                'cv_path' => 'documents/cv-junseok-hwang-2025-03-30.pdf',
                'cv_version' => 'English edition, March 2025',
                'cv_updated_at' => '2025-03-30',
                'status' => ContentStatus::Published,
                'source' => 'Curriculum Vitae, English edition, 30 March 2025',
                'verified_at' => now(),
                'published_at' => now(),
            ],
        );
    }
}
