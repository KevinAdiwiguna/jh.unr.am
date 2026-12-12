<?php

namespace Database\Seeders;

use App\Enums\AppointmentType;
use App\Enums\ContentStatus;
use App\Models\Appointment;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $appointments = [
            // Academic appointments
            ['Professor', 'Technology Management, Economics, and Policy Program, College of Engineering, Seoul National University', 'Seoul, Korea', '2010 – Present', '2005-10-01', null, true, AppointmentType::Academic],
            ['Tenured Full Professor', 'Graduate School of Engineering Practice, Seoul National University', 'Seoul, Korea', 'Present', null, null, true, AppointmentType::Academic],
            ['Associate Professor', 'Technology Management, Economics, and Policy Program, College of Engineering, Seoul National University', 'Seoul, Korea', 'Oct. 2005 – 2010', '2005-10-01', '2010-09-30', false, AppointmentType::Academic],
            ['Assistant Professor', 'Technology Management, Economics, and Policy Program, College of Engineering, Seoul National University', 'Seoul, Korea', 'Aug. 2003 – Sep. 2005', '2003-08-01', '2005-09-30', false, AppointmentType::Academic],
            ['Assistant Professor', 'Syracuse University', 'Syracuse, NY, USA', '2000 – Aug. 2003', '2000-01-01', '2003-08-31', false, AppointmentType::Academic],
            ['Teaching Fellow', 'University of Pittsburgh', 'Pittsburgh, PA, USA', 'Mar. 1999 – 2000', '1999-03-01', '2000-12-31', false, AppointmentType::Academic],

            // Leadership positions
            ['Head of Department', 'Integrated Major in Smart City Global Convergence, College of Engineering, Seoul National University', 'Seoul, Korea', 'Present', null, null, true, AppointmentType::Leadership],
            ['Director', 'ASEAN Smart City Professional Program', 'Seoul, Korea', 'Jan. 2023 – Present', '2023-01-01', null, true, AppointmentType::Leadership],
            ['Project Manager', 'EDCF Consulting Consortium for the Establishment of the Centers of Excellence for Adama Science and Technology University', 'Seoul, Korea', 'Feb. 2022 – Present', '2022-02-01', null, true, AppointmentType::Leadership],
            ['Director', 'Seoul National University Innovative Human Resource Development Education and Research Group for Smart City Global Convergence', 'Seoul, Korea', 'Sep. 2020 – Present', '2020-09-01', null, true, AppointmentType::Leadership],
            ['Director', 'Global R&DB Center, Seoul National University', 'Seoul, Korea', 'Apr. 2019 – Present', '2019-04-01', null, true, AppointmentType::Leadership],
            ['Director', 'Appropriate Technology Center, Institute for Sustainable Development', 'Seoul, Korea', 'Apr. 2019 – Present', '2019-04-01', null, true, AppointmentType::Leadership],
            ['Director', 'International Technology Professional Program, Seoul National University', 'Seoul, Korea', 'Jan. 2003 – Present', '2003-01-01', null, true, AppointmentType::Leadership],

            // Visiting positions
            ['Visiting Academic Research Fellow', 'Hewlett Packard Laboratories', 'Bristol, United Kingdom', 'May 2001 – Aug. 2001', '2001-05-01', '2001-08-31', false, AppointmentType::Visiting],

            // Professional experience
            ['Technical Research Staff', 'Hyosung Computer, Center for Research and Development', 'Seoul, Korea', '1992 – 1994', '1992-01-01', '1994-12-31', false, AppointmentType::Professional],
            ['Hardware and System Software Engineer', 'Hyosung Computer, Center for Research and Development', 'Seoul, Korea', '1989 – 1992', '1989-01-01', '1992-12-31', false, AppointmentType::Professional],
        ];

        foreach ($appointments as $index => [$position, $organization, $location, $period, $start, $end, $current, $type]) {
            Appointment::query()->updateOrCreate(
                ['position' => $position, 'organization' => $organization, 'period_label' => $period],
                [
                    'location' => $location,
                    'period_label' => $period,
                    'start_date' => $start,
                    'end_date' => $end,
                    'is_current' => $current,
                    'type' => $type,
                    'sort_order' => $index,
                    'status' => ContentStatus::Published,
                    'source' => 'Curriculum Vitae, English edition, 30 March 2025',
                    'verified_at' => now(),
                    'published_at' => now(),
                ],
            );
        }
    }
}
