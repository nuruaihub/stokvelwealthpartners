<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StokvelsMember;
use App\Models\Contribution;
use App\Models\Loan;
use App\Models\MeetingAttendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StokvelMembersSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        MeetingAttendance::truncate();
        Loan::truncate();
        Contribution::truncate();
        StokvelsMember::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


            'member_id' => StokvelsMember::generateUniqueMemberId(),
            'full_name' => 'Mamokete Lesia',
            'id_number' => '9012345678901',
            'phone' => '+27 82 123 4567',
            'email' => 'mamokete@email.com',
            'address' => '123 Main Street, Maseru, Lesotho',
            'member_role' => 'Chairperson',
            'monthly_contribution' => 500.00,
            'emergency_contact_name' => 'John Lesia',
            'emergency_contact_phone' => '+27 81 987 6543',
            'joined_at' => Carbon::parse('2024-01-15'),
            'is_active' => true,
        ]);

        $member2 = StokvelsMember::create([
            'stokvel_id' => 1,
            'user_id' => 2,
            'role' => 'member',
            'member_id' => StokvelsMember::generateUniqueMemberId(),
            'full_name' => 'Thabiso Mokoena',
            'id_number' => '8804156789012',
            'phone' => '+27 83 234 5678',
            'email' => 'thabiso@email.com',
            'address' => '456 Oak Avenue, Bloemfontein, South Africa',
            'member_role' => 'Treasurer',
            'monthly_contribution' => 450.00,
            'emergency_contact_name' => 'Sarah Mokoena',
            'emergency_contact_phone' => '+27 82 876 5432',
            'joined_at' => Carbon::parse('2024-02-01'),
            'is_active' => true,
        ]);

        $member3 = StokvelsMember::create([
            'stokvel_id' => 1,
            'user_id' => 3,
            'role' => 'member',
            'member_id' => StokvelsMember::generateUniqueMemberId(),
            'full_name' => 'Nthabiseng Khoza',
            'id_number' => '9206237890123',
            'phone' => '+27 84 345 6789',
            'email' => 'nthabiseng@email.com',
            'address' => '789 Pine Road, Durban, South Africa',
            'member_role' => 'Secretary',
            'monthly_contribution' => 500.00,
            'emergency_contact_name' => 'Mpho Khoza',
            'emergency_contact_phone' => '+27 83 765 4321',
            'joined_at' => Carbon::parse('2024-03-10'),
            'is_active' => true,
        ]);

        $member4 = StokvelsMember::create([
            'stokvel_id' => 1,
            'user_id' => 4,
            'role' => 'member',
            'member_id' => StokvelsMember::generateUniqueMemberId(),
            'full_name' => 'Palesa Tladi',
            'id_number' => '8509148901234',
            'phone' => '+27 85 456 7890',
            'email' => 'palesa@email.com',
            'address' => '321 Elm Street, Johannesburg, South Africa',
            'member_role' => 'Member',
            'monthly_contribution' => 400.00,
            'emergency_contact_name' => 'Thabo Tladi',
            'emergency_contact_phone' => '+27 84 654 3210',
            'joined_at' => Carbon::parse('2024-03-20'),
            'is_active' => true,
        ]);

        $member5 = StokvelsMember::create([
            'stokvel_id' => 1,
            'user_id' => 5,
            'role' => 'member',
            'member_id' => StokvelsMember::generateUniqueMemberId(),
            'full_name' => 'Lineo Seipati',
            'id_number' => '9403259012345',
            'phone' => '+27 86 567 8901',
            'email' => 'lineo@email.com',
            'address' => '654 Maple Lane, Pretoria, South Africa',
            'member_role' => 'Member',
            'monthly_contribution' => 350.00,
            'emergency_contact_name' => 'Khotso Seipati',
            'emergency_contact_phone' => '+27 85 543 2109',
            'joined_at' => Carbon::parse('2024-04-05'),
            'is_active' => true,
        ]);

        $members = [$member1, $member2, $member3, $member4, $member5];

        foreach ($members as $member) {
            for ($i = 9; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                Contribution::create([
                    'stokvel_member_id' => $member->id,
                    'amount' => $member->monthly_contribution,
                    'contribution_date' => $date->format('Y-m-d'),
                    'status' => $i === 0 && $member->id === $member4->id ? 'Pending' : 'Paid',
                    'month_year' => $date->format('M Y'),
                ]);
            }
        }

        Loan::create(['stokvel_member_id' => $member1->id, 'amount' => 2000.00, 'purpose' => 'Business Expansion', 'loan_date' => Carbon::parse('2024-05-15'), 'status' => 'Active', 'repayment_percentage' => 60, 'monthly_payment' => 250.00, 'duration_months' => 8]);
        Loan::create(['stokvel_member_id' => $member1->id, 'amount' => 1500.00, 'purpose' => 'Emergency Medical', 'loan_date' => Carbon::parse('2024-02-10'), 'status' => 'Repaid', 'repayment_percentage' => 100, 'monthly_payment' => 200.00, 'duration_months' => 8]);
        Loan::create(['stokvel_member_id' => $member2->id, 'amount' => 1000.00, 'purpose' => 'School Fees', 'loan_date' => Carbon::parse('2024-06-01'), 'status' => 'Active', 'repayment_percentage' => 40, 'monthly_payment' => 200.00, 'duration_months' => 5]);
        Loan::create(['stokvel_member_id' => $member4->id, 'amount' => 800.00, 'purpose' => 'Home Repairs', 'loan_date' => Carbon::parse(' 2024-07-20'), 'status' => 'Active', 'repayment_percentage' => 25, 'monthly_payment' => 160.00, 'duration_months' => 5]);

        $meetings = [
            ['name' => 'January Meeting', 'date' => '2024-01-20'],
            ['name' => 'February Meeting', 'date' => '2024-02-20'],
            ['name' => 'March Meeting', 'date' => '2024-03-20'],
            ['name' => 'April Meeting', 'date' => '2024-04-20'],
            ['name' => 'May Meeting', 'date' => '2024-05-20'],
            ['name' => 'June Meeting', 'date' => '2024-06-20'],
            ['name' => 'July Meeting', 'date' => '2024-07-20'],
            ['name' => 'August Meeting', 'date' => '2024-08-20'],
            ['name' => 'September Meeting', 'date' => '2024-09-20'],
            ['name' => 'October Meeting', 'date' => '2024-10-20'],
        ];

        foreach ($members as $member) {
            foreach ($meetings as $index => $meeting) {
                if (Carbon::parse($meeting['date'])->lt($member->joined_at)) continue;

                $attended = !($member->id === $member4->id && $index === 4);
                MeetingAttendance::create(['stokvel_member_id' => $member->id, 'meeting_name' => $meeting['name'], 'meeting_date' => $meeting['date'], 'attended' => $attended]);
            }
        }

        $this->command->info('✅ Successfully seeded 5 members!');
    }
}
