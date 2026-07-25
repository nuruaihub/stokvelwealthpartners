<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Stokvel;
use App\Models\StokvelsMember;
use App\Models\StokvelJoinRequest;
use App\Models\JoinRequestVote;
use App\Models\JoinRequestComment;
use Illuminate\Support\Facades\Hash;

class MarketplaceSeeder extends Seeder
{
    /**
     * Run database seeders for stokvel marketplace
     */
    public function run(): void
    {
        // 1. Create Sample Users / Founders
        $founder1 = User::firstOrCreate(
            ['email' => 'founder.thabo@stokvelwealth.co.za'],
            [
                'name' => 'Thabo Mokoena',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $founder2 = User::firstOrCreate(
            ['email' => 'founder.nomsa@stokvelwealth.co.za'],
            [
                'name' => 'Nomsa Dlamini',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $applicant1 = User::firstOrCreate(
            ['email' => 'applicant.sipho@stokvelwealth.co.za'],
            [
                'name' => 'Sipho Ndlovu',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $applicant2 = User::firstOrCreate(
            ['email' => 'applicant.zanele@stokvelwealth.co.za'],
            [
                'name' => 'Zanele Khumalo',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Create Sample Public Stokvels
        $stokvel1 = Stokvel::updateOrCreate(
            ['name' => 'Ekurhuleni Property Synergy'],
            [
                'description' => 'A forward-thinking property investment stokvel pooling capital to acquire residential real estate in Gauteng East.',
                'type' => 'investment',
                'invitation_code' => 'STOK-PRO-001-888',
                'location' => 'Brakpan, Gauteng',
                'contribution_amount' => 2500.00,
                'contribution_frequency' => 'monthly',
                'meeting_day' => 'saturday',
                'meeting_time' => '14:00',
                'expected_members' => 30,
                'creator_id' => $founder1->id,
                'is_active' => true,
                'is_public' => true,
                'category' => 'Property',
                'prerequisites' => ['id_number', 'proof_of_employment', 'bank_statement', 'motivation'],
                'public_rules' => "1. Members must contribute R2,500 by the 1st of each month.\n2. Minimum commitment of 24 months.\n3. Mandatory quarterly general meetings.",
            ]
        );

        // Add founder as leader
        if (!$stokvel1->members()->where('user_id', $founder1->id)->exists()) {
            $stokvel1->addMember($founder1, 'leader');
        }

        $stokvel2 = Stokvel::updateOrCreate(
            ['name' => 'Cape Tech & Wealth Stokvel'],
            [
                'description' => 'Rotational savings and high-yield dividend investment alliance formed by tech professionals and entrepreneurs.',
                'type' => 'savings',
                'invitation_code' => 'STOK-CAP-002-777',
                'location' => 'Cape Town, Western Cape',
                'contribution_amount' => 5000.00,
                'contribution_frequency' => 'monthly',
                'meeting_day' => 'sunday',
                'meeting_time' => '10:00',
                'expected_members' => 20,
                'creator_id' => $founder2->id,
                'is_active' => true,
                'is_public' => true,
                'category' => 'Investment',
                'prerequisites' => ['id_number', 'proof_of_residence', 'bank_statement'],
                'public_rules' => "1. Proof of active income required.\n2. Transparent monthly financial reporting on the 5th.\n3. Payout rotation decided by annual vote.",
            ]
        );

        if (!$stokvel2->members()->where('user_id', $founder2->id)->exists()) {
            $stokvel2->addMember($founder2, 'leader');
        }

        $stokvel3 = Stokvel::updateOrCreate(
            ['name' => 'Mzansi Fresh Grocery Co-op'],
            [
                'description' => 'Bulk grocery buying & festive season payout stokvel aiming to cut food costs by 35% through direct wholesaler contracts.',
                'type' => 'savings',
                'invitation_code' => 'STOK-GRO-003-555',
                'location' => 'Soweto, Gauteng',
                'contribution_amount' => 800.00,
                'contribution_frequency' => 'monthly',
                'meeting_day' => 'sunday',
                'meeting_time' => '15:00',
                'expected_members' => 50,
                'creator_id' => $founder1->id,
                'is_active' => true,
                'is_public' => true,
                'category' => 'Grocery',
                'prerequisites' => ['id_number', 'proof_of_residence'],
                'public_rules' => 'Open to all community members willing to assist in logistics during December bulk disbursement.',
            ]
        );

        // 3. Create Sample Public Join Requests with Voting & Comments
        $req1 = StokvelJoinRequest::updateOrCreate(
            [
                'stokvel_id' => $stokvel1->id,
                'user_id' => $applicant1->id,
            ],
            [
                'status' => 'pending',
                'phone' => '+27 82 111 2233',
                'id_number' => '9201015099081',
                'address' => '124 Sandton Drive, Johannesburg',
                'message' => 'I am an eager real estate analyst with 5 years experience and would love to contribute to Ekurhuleni Property Synergy!',
                'motivation' => 'I am seeking long term capital growth in Gauteng residential properties.',
                'submitted_documents' => [
                    'id_document' => ['name' => 'Sipho_ID_Card.pdf', 'path' => '#'],
                    'proof_of_employment' => ['name' => 'Employment_Letter_2026.pdf', 'path' => '#'],
                    'bank_statement' => ['name' => '3_Months_Bank_Statement.pdf', 'path' => '#'],
                ]
            ]
        );

        // Add sample vote and comment
        JoinRequestVote::updateOrCreate(
            [
                'stokvel_join_request_id' => $req1->id,
                'user_id' => $founder1->id,
            ],
            ['vote' => 'approve']
        );

        JoinRequestComment::create([
            'stokvel_join_request_id' => $req1->id,
            'user_id' => $founder1->id,
            'comment' => 'Sipho has great real estate credentials. I strongly support bringing him on board!',
        ]);

        $req2 = StokvelJoinRequest::updateOrCreate(
            [
                'stokvel_id' => $stokvel2->id,
                'user_id' => $applicant2->id,
            ],
            [
                'status' => 'pending',
                'phone' => '+27 73 999 8877',
                'id_number' => '9405120199084',
                'address' => '45 Sea Point Promenade, Cape Town',
                'message' => 'Hi team, looking to join Cape Tech & Wealth Stokvel to save consistently toward our collective portfolio.',
                'motivation' => 'Passionate about financial independence and software technology investments.',
                'submitted_documents' => [
                    'id_document' => ['name' => 'Zanele_ID.pdf', 'path' => '#'],
                    'bank_statement' => ['name' => 'Bank_Statement_Jan2026.pdf', 'path' => '#'],
                ]
            ]
        );

        JoinRequestVote::updateOrCreate(
            [
                'stokvel_join_request_id' => $req2->id,
                'user_id' => $founder2->id,
            ],
            ['vote' => 'approve']
        );
    }
}
