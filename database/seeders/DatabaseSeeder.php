<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GuideProfile;
use App\Models\Calendar;
use App\Models\CommissionAgreement;
use App\Models\Booking;
use App\Models\Review;
use App\Models\AiFaq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Travelers
        $traveler1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@traveler.tgms',
            'password' => Hash::make('password'),
            'role' => 'traveler',
        ]);

        $traveler2 = User::create([
            'name' => 'Alice Cooper',
            'email' => 'alice@traveler.tgms',
            'password' => Hash::make('password'),
            'role' => 'traveler',
        ]);

        // 2. Travel Agents
        $agent1 = User::create([
            'name' => 'Borneo Travel Agency',
            'email' => 'borneo@agent.tgms',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        $agent2 = User::create([
            'name' => 'Horizon Tours',
            'email' => 'horizon@agent.tgms',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        // 3. Tour Guides & Profiles
        // Guide 1: Ahmad Zaki (Verified KL Guide)
        $guideUser1 = User::create([
            'name' => 'Ahmad Zaki',
            'email' => 'zaki@guide.tgms',
            'password' => Hash::make('password'),
            'role' => 'guide',
        ]);
        GuideProfile::create([
            'user_id' => $guideUser1->id,
            'bio' => 'Experienced tour guide specializing in historical walks, local architecture, and heritage trails around Kuala Lumpur and Selangor.',
            'license_number' => 'MOTAC-TG-2024-8899',
            'motac_verified' => true,
            'verified_badge' => true,
            'languages' => ['Malay', 'English', 'Mandarin'],
            'niches' => ['History', 'City Tours', 'Culture'],
            'base_daily_rate' => 300.00,
            'hourly_overtime_rate' => 50.00,
            'location' => 'Kuala Lumpur',
            'profile_photo' => null,
        ]);

        // Guide 2: Sarah Tan (Verified Food Guide in Penang)
        $guideUser2 = User::create([
            'name' => 'Sarah Tan',
            'email' => 'sarah@guide.tgms',
            'password' => Hash::make('password'),
            'role' => 'guide',
        ]);
        GuideProfile::create([
            'user_id' => $guideUser2->id,
            'bio' => 'Food blogger and licensed guide. Let me show you the hidden culinary gems of Georgetown, Penang! Street food tours are my specialty.',
            'license_number' => 'MOTAC-TG-2025-4122',
            'motac_verified' => true,
            'verified_badge' => true,
            'languages' => ['English', 'Mandarin', 'Hokkien', 'Malay'],
            'niches' => ['Food', 'Culture', 'City Tours'],
            'base_daily_rate' => 350.00,
            'hourly_overtime_rate' => 60.00,
            'location' => 'Penang',
            'profile_photo' => null,
        ]);

        // Guide 3: Ravi Mohan (Pending Verification Guide in Melaka)
        $guideUser3 = User::create([
            'name' => 'Ravi Mohan',
            'email' => 'ravi@guide.tgms',
            'password' => Hash::make('password'),
            'role' => 'guide',
        ]);
        GuideProfile::create([
            'user_id' => $guideUser3->id,
            'bio' => 'Passionate history enthusiast ready to take you back in time through the historical ruins of Melaka. Special interest in Dutch and Portuguese heritage.',
            'license_number' => 'MOTAC-TG-2026-1102',
            'motac_verified' => false,
            'verified_badge' => false,
            'languages' => ['English', 'Malay', 'Tamil'],
            'niches' => ['History', 'Culture'],
            'base_daily_rate' => 200.00,
            'hourly_overtime_rate' => 35.00,
            'location' => 'Melaka',
            'profile_photo' => null,
        ]);

        // Guide 4: Siti Aminah (Langkawi Nature Guide)
        $guideUser4 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@guide.tgms',
            'password' => Hash::make('password'),
            'role' => 'guide',
        ]);
        GuideProfile::create([
            'user_id' => $guideUser4->id,
            'bio' => 'Nature lover and wildlife tracker based in Langkawi. Mangrove boat tours and jungle trekking excursions are my core expertise.',
            'license_number' => 'MOTAC-TG-2023-7493',
            'motac_verified' => true,
            'verified_badge' => true,
            'languages' => ['Malay', 'English'],
            'niches' => ['Nature', 'Adventure'],
            'base_daily_rate' => 280.00,
            'hourly_overtime_rate' => 45.00,
            'location' => 'Langkawi',
            'profile_photo' => null,
        ]);

        // 4. Calendar Schedules
        // Let's seed calendar dates for guide 1 (Zaki) and guide 2 (Sarah)
        $dates = [
            '2026-06-01', '2026-06-02', '2026-06-03', '2026-06-04', '2026-06-05',
            '2026-06-06', '2026-06-07', '2026-06-08', '2026-06-09', '2026-06-10',
            '2026-06-11', '2026-06-12', '2026-06-13', '2026-06-14', '2026-06-15',
            '2026-06-16', '2026-06-17', '2026-06-18', '2026-06-19', '2026-06-20',
        ];

        foreach ($dates as $date) {
            // Zaki is available on most days, blocked on 2026-06-10, booked on others
            Calendar::create([
                'guide_id' => $guideUser1->id,
                'date' => $date,
                'status' => ($date == '2026-06-10') ? 'blocked' : 'available',
            ]);

            // Sarah is available on all these days
            Calendar::create([
                'guide_id' => $guideUser2->id,
                'date' => $date,
                'status' => 'available',
            ]);
        }

        // 5. Commission Agreements
        // Agreement between Agent 1 (Borneo) and Guide 1 (Zaki)
        $agreement1 = CommissionAgreement::create([
            'agent_id' => $agent1->id,
            'guide_id' => $guideUser1->id,
            'package_split_percentage' => 12.00, // Agent gets 12% cut of the daily rate
            'retail_commission_percentage' => 15.00, // Agent gets 15% cut of shopping commissions
            'status' => 'active',
            'notes' => 'Covers all city tours and shopping runs in Bukit Bintang for the summer season.',
        ]);

        // Agreement between Agent 2 (Horizon) and Guide 2 (Sarah)
        $agreement2 = CommissionAgreement::create([
            'agent_id' => $agent2->id,
            'guide_id' => $guideUser2->id,
            'package_split_percentage' => 10.00,
            'retail_commission_percentage' => 20.00,
            'status' => 'active',
            'notes' => 'Special food tours in Georgetown and souvenir shopping split.',
        ]);

        // 6. Bookings
        // Booking 1: Completed Tour (Zaki) - June 1st. 8 hrs local tour. Base RM300.
        $booking1 = Booking::create([
            'traveler_id' => $traveler1->id,
            'guide_id' => $guideUser1->id,
            'agreement_id' => null,
            'tour_date' => '2026-06-01',
            'hours' => 8,
            'party_size' => 4,
            'destination' => 'Local',
            'status' => 'completed',
            'base_price' => 300.00,
            'overtime_price' => 0.00,
            'cross_border_surcharge' => 0.00,
            'total_price' => 300.00,
            'deposit_paid' => 150.00,
            'cancellation_payout' => 0.00,
            'payment_status' => 'fully_paid',
        ]);
        // Update calendar status
        Calendar::where('guide_id', $guideUser1->id)->where('date', '2026-06-01')->update(['status' => 'booked']);

        // Booking 2: Completed Tour with Overtime (Zaki) - June 3rd. 10 hrs local. Base RM300 + 2 hrs overtime (RM100).
        $booking2 = Booking::create([
            'traveler_id' => $traveler1->id,
            'guide_id' => $guideUser1->id,
            'agreement_id' => null,
            'tour_date' => '2026-06-03',
            'hours' => 10,
            'party_size' => 3,
            'destination' => 'Local',
            'status' => 'completed',
            'base_price' => 300.00,
            'overtime_price' => 100.00,
            'cross_border_surcharge' => 0.00,
            'total_price' => 400.00,
            'deposit_paid' => 200.00,
            'cancellation_payout' => 0.00,
            'payment_status' => 'fully_paid',
        ]);
        Calendar::where('guide_id', $guideUser1->id)->where('date', '2026-06-03')->update(['status' => 'booked']);

        // Booking 3: Cancelled Tour with Deposit Payout (Zaki) - June 5th. Cancelled last minute. RM300 total, RM150 deposit payout to guide.
        $booking3 = Booking::create([
            'traveler_id' => $traveler2->id,
            'guide_id' => $guideUser1->id,
            'agreement_id' => null,
            'tour_date' => '2026-06-05',
            'hours' => 8,
            'party_size' => 2,
            'destination' => 'Local',
            'status' => 'cancelled',
            'base_price' => 300.00,
            'overtime_price' => 0.00,
            'cross_border_surcharge' => 0.00,
            'total_price' => 300.00,
            'deposit_paid' => 150.00,
            'cancellation_payout' => 150.00,
            'payment_status' => 'paid_to_guide',
            'cancellation_reason' => 'Flight got cancelled due to bad weather.',
        ]);
        // Release date on cancel
        Calendar::where('guide_id', $guideUser1->id)->where('date', '2026-06-05')->update(['status' => 'available']);

        // Booking 4: Confirmed upcoming (Zaki) - June 15th. Cross-border Singapore (RM300 + RM150 surcharge = RM450).
        $booking4 = Booking::create([
            'traveler_id' => $traveler1->id,
            'guide_id' => $guideUser1->id,
            'agreement_id' => $agreement1->id, // via travel agent agreement
            'tour_date' => '2026-06-15',
            'hours' => 8,
            'party_size' => 5,
            'destination' => 'Singapore',
            'status' => 'confirmed',
            'base_price' => 300.00,
            'overtime_price' => 0.00,
            'cross_border_surcharge' => 150.00,
            'total_price' => 450.00,
            'deposit_paid' => 225.00,
            'cancellation_payout' => 0.00,
            'payment_status' => 'deposit_paid',
        ]);
        Calendar::where('guide_id', $guideUser1->id)->where('date', '2026-06-15')->update(['status' => 'booked']);

        // Booking 5: Pending Tour Request (Sarah) - June 12th.
        $booking5 = Booking::create([
            'traveler_id' => $traveler2->id,
            'guide_id' => $guideUser2->id,
            'agreement_id' => null,
            'tour_date' => '2026-06-12',
            'hours' => 9, // 1 hour overtime (base 350 + overtime 60 = 410)
            'party_size' => 2,
            'destination' => 'Local',
            'status' => 'pending',
            'base_price' => 350.00,
            'overtime_price' => 60.00,
            'cross_border_surcharge' => 0.00,
            'total_price' => 410.00,
            'deposit_paid' => 0.00,
            'cancellation_payout' => 0.00,
            'payment_status' => 'unpaid',
        ]);

        // 7. Reviews
        Review::create([
            'booking_id' => $booking1->id,
            'traveler_id' => $traveler1->id,
            'guide_id' => $guideUser1->id,
            'rating_service' => 5,
            'rating_friendliness' => 5,
            'rating_depth' => 5,
            'comment' => 'Ahmad Zaki was an amazing guide! His knowledge of Kuala Lumpur history is unparalleled. Very friendly and helpful. Highly recommended!',
        ]);

        Review::create([
            'booking_id' => $booking2->id,
            'traveler_id' => $traveler1->id,
            'guide_id' => $guideUser1->id,
            'rating_service' => 4,
            'rating_friendliness' => 5,
            'rating_depth' => 4,
            'comment' => 'Great experience exploring the local food spots. Ahmad adjusted the pace for us and worked 2 hours overtime to show us the night market.',
        ]);

        // 8. AI Chatbox Knowledge Base
        AiFaq::create([
            'question' => 'How do I verify a tour guide\'s license?',
            'answer' => 'You can search the guide\'s profile on our platform and look for the \'MOTAC Verified\' green badge. This indicates active, validated credentials from the Ministry of Tourism, Arts and Culture Malaysia.',
        ]);

        AiFaq::create([
            'question' => 'What is the cancellation policy?',
            'answer' => 'If a booking is cancelled, a 50% baseline deposit rule applies. If a traveler or travel agent cancels a confirmed booking last minute, the guide is automatically paid the 50% deposit as cancellation compensation.',
        ]);

        AiFaq::create([
            'question' => 'How are overtime fees calculated?',
            'answer' => 'The standard shift is 8 hours. Any additional hours worked are automatically calculated at the guide\'s custom hourly overtime rate, which is clearly displayed in the price breakdown on the checkout page.',
        ]);

        AiFaq::create([
            'question' => 'Can guides do cross-border tours?',
            'answer' => 'Yes, some guides offer cross-border tours to Singapore or Thailand. Selecting these destinations dynamically adds a cross-border travel surcharge (RM 150) to the invoice to cover tolls, transport, and permit costs.',
        ]);

        AiFaq::create([
            'question' => 'How do I register as a guide?',
            'answer' => 'Click register, choose the \'Tour Guide\' role, and fill in your MOTAC license number. Our system integrates with MOTAC\'s database to verify and activate your guide profile.',
        ]);

        AiFaq::create([
            'question' => 'What payment methods are supported?',
            'answer' => 'We securely connect with external Malaysian e-wallet transaction servers (like Touch \'n Go eWallet, Boost) and electronic bank transfers (FPX) to handle secure checkout pathways.',
        ]);
    }
}
