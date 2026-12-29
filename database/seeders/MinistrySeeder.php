<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Announcement;
use App\Models\Conversation;
use App\Models\Department;
use App\Models\FinancialCategory;
use App\Models\Leader;
use App\Models\Meeting;
use App\Models\Member;
use App\Models\Message;
use App\Models\MonthlyTheme;
use App\Models\PrayerRequest;
use App\Models\Program;
use App\Models\ProgramMedia;
use App\Models\Sermon;
use App\Models\SermonCategory;
use App\Models\User;
use App\Models\WeeklyHighlight;
use App\Services\Finance\LedgerService;
use App\Services\Meetings\MeetingProviderInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MinistrySeeder extends Seeder
{
    public function run(): void
    {
        $now = now('Africa/Accra');

        // 1. Core Users & Members
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@livingword.org'],
            [
                'name' => 'Pastor Emmanuel Mensah',
                'phone' => '+233240000001',
                'status' => 'active',
                'email_verified_at' => $now,
                'password' => Hash::make('Password123!'),
            ]
        );
        $adminUser->assignRole('Super Administrator');

        $adminMember = Member::firstOrCreate(
            ['member_number' => 'LWM-2026-0001'],
            [
                'user_id' => $adminUser->id,
                'first_name' => 'Emmanuel',
                'last_name' => 'Mensah',
                'gender' => 'Male',
                'date_of_birth' => '1982-05-14',
                'phone' => '+233240000001',
                'email' => 'admin@livingword.org',
                'address' => 'East Legon, Accra',
                'date_joined' => '2020-01-12',
                'status' => 'active',
            ]
        );

        $memberUser = User::firstOrCreate(
            ['email' => 'grace.owusu@livingword.org'],
            [
                'name' => 'Grace Owusu',
                'phone' => '+233240000002',
                'status' => 'active',
                'email_verified_at' => $now,
                'password' => Hash::make('Password123!'),
            ]
        );
        $memberUser->assignRole('Member');

        $graceMember = Member::firstOrCreate(
            ['member_number' => 'LWM-2026-0002'],
            [
                'user_id' => $memberUser->id,
                'first_name' => 'Grace',
                'last_name' => 'Owusu',
                'gender' => 'Female',
                'date_of_birth' => '1993-08-22',
                'phone' => '+233240000002',
                'email' => 'grace.owusu@livingword.org',
                'address' => 'Cantonments, Accra',
                'date_joined' => '2022-03-06',
                'status' => 'active',
            ]
        );

        $kofiMember = Member::firstOrCreate(
            ['member_number' => 'LWM-2026-0003'],
            [
                'user_id' => null,
                'first_name' => 'Kofi',
                'last_name' => 'Boateng',
                'gender' => 'Male',
                'date_of_birth' => '1989-11-03',
                'phone' => '+233240000003',
                'email' => 'kofi.boateng@livingword.org',
                'address' => 'Tema Community 11',
                'date_joined' => '2023-06-18',
                'status' => 'active',
            ]
        );

        // 2. Departments
        $worshipDept = Department::firstOrCreate(
            ['slug' => 'worship-and-music'],
            [
                'name' => 'Worship & Music Ministry',
                'description' => 'Leading the congregation into the presence of God through Spirit-filled worship and sound.',
                'meeting_schedule' => 'Saturdays at 4:00 PM',
                'status' => 'active',
                'created_by' => $adminUser->id,
            ]
        );

        $wordDept = Department::firstOrCreate(
            ['slug' => 'word-and-discipleship'],
            [
                'name' => 'Word & Discipleship',
                'description' => 'Equipping believers through systematic Bible study, mentorship, and foundational classes.',
                'meeting_schedule' => 'Wednesdays at 6:30 PM',
                'status' => 'active',
                'created_by' => $adminUser->id,
            ]
        );

        $prayerDept = Department::firstOrCreate(
            ['slug' => 'intercessory-prayer'],
            [
                'name' => 'Intercessory Prayer Watch',
                'description' => 'Standing in the gap for the ministry, families, and the nations.',
                'meeting_schedule' => 'Fridays at 6:00 PM',
                'status' => 'active',
                'created_by' => $adminUser->id,
            ]
        );

        $adminMember->departments()->syncWithoutDetaching([$wordDept->id => ['position' => 'head', 'joined_at' => '2020-01-12', 'status' => 'active']]);
        $graceMember->departments()->syncWithoutDetaching([$worshipDept->id => ['position' => 'member', 'joined_at' => '2022-03-06', 'status' => 'active']]);

        // 3. Public Leadership Directory
        Leader::firstOrCreate(
            ['member_id' => $adminMember->id],
            [
                'department_id' => $wordDept->id,
                'title' => 'Senior Pastor & Visionary',
                'biography' => 'Pastor Emmanuel Mensah carries a burning mandate to see men and women transformed by the Word of God until Christ is formed in them.',
                'public_contact' => 'pastor@livingword.org',
                'public_visibility' => true,
                'display_order' => 1,
                'start_date' => '2020-01-01',
                'status' => 'active',
            ]
        );

        Leader::firstOrCreate(
            ['member_id' => $graceMember->id],
            [
                'department_id' => $worshipDept->id,
                'title' => 'Minister of Worship & Arts',
                'biography' => 'Minister Grace Owusu oversees the Worship & Music Ministry, cultivating an atmosphere of reverence, excellence, and spiritual depth.',
                'public_contact' => 'worship@livingword.org',
                'public_visibility' => true,
                'display_order' => 2,
                'start_date' => '2023-01-15',
                'status' => 'active',
            ]
        );

        // 4. Current Monthly Theme & Weekly Highlights
        $currentTheme = MonthlyTheme::firstOrCreate(
            ['year' => (int) $now->year, 'month' => (int) $now->month],
            [
                'title' => 'THE POWER OF BECOMING',
                'slug' => 'the-power-of-becoming-' . $now->format('Y-m'),
                'description' => 'A month dedicated to spiritual transformation, renewal of the mind, and growth into God\'s intended purpose.',
                'primary_scripture' => 'Romans 12:2',
                'supporting_scriptures' => '2 Corinthians 3:18; Ephesians 4:13; Philippians 1:6',
                'declaration' => 'I am being transformed daily by the renewing of my mind. I walk in alignment, power, and purpose until Christ is fully formed in me!',
                'status' => 'published',
                'published_at' => $now->copy()->startOfMonth(),
                'activated_at' => $now->copy()->startOfMonth(),
                'created_by' => $adminUser->id,
            ]
        );

        $nextMonth = $now->copy()->addMonthNoOverflow();
        MonthlyTheme::firstOrCreate(
            ['year' => (int) $nextMonth->year, 'month' => (int) $nextMonth->month],
            [
                'title' => 'WALKING IN DOMINION & LIGHT',
                'slug' => 'walking-in-dominion-and-light-' . $nextMonth->format('Y-m'),
                'description' => 'Stepping boldly into spiritual authority and shining the light of Christ in the marketplace and community.',
                'primary_scripture' => 'Isaiah 60:1',
                'supporting_scriptures' => 'Matthew 5:14-16; Ephesians 5:8',
                'declaration' => 'I arise and shine, for my light has come and the glory of the Lord is risen upon me!',
                'status' => 'scheduled',
                'created_by' => $adminUser->id,
            ]
        );

        $weeks = [
            [1, 'Understanding the Process of Becoming', '2 Corinthians 3:18', 'Transformation is not an overnight event; it is a continual beholding of Christ in the mirror of His Word.'],
            [2, 'The Renewal of the Mind', 'Romans 12:2', 'True change begins when God\'s truth replaces old patterns of thought and fear.'],
            [3, 'Becoming Through the Word', 'James 1:22-25', 'Hearing alone does not transform; doing the Word builds spiritual stature and maturity.'],
            [4, 'Living Out Your Transformation', 'Ephesians 4:13', 'The goal of every believer is maturity — reflecting the fullness of Christ in character and service.'],
        ];

        foreach ($weeks as [$weekNum, $title, $scripture, $body]) {
            WeeklyHighlight::firstOrCreate(
                ['monthly_theme_id' => $currentTheme->id, 'week_number' => $weekNum],
                [
                    'title' => $title,
                    'scripture' => $scripture,
                    'body' => $body . "\n\nAs we meditate on {$scripture}, let us yield every area of our daily walk—our speech, decisions, and service—to the Holy Spirit.",
                    'key_lessons' => [
                        'Spiritual growth requires intentional daily fellowship with the Word.',
                        'Alignment with God\'s purpose produces lasting fruit in the marketplace.',
                    ],
                    'reflection_questions' => [
                        'What mindset is the Holy Spirit asking me to surrender this week?',
                        'How can I apply this scripture practically in my family or workplace?',
                    ],
                    'prayer_points' => [
                        'Lord, renew my mind daily by Your Word and Spirit.',
                        'Grant me grace to walk in obedience and spiritual maturity.',
                    ],
                    'declarations' => [
                        'I am growing from glory to glory in Christ Jesus.',
                    ],
                    'author_id' => $adminUser->id,
                    'status' => 'published',
                    'published_at' => $now->copy()->startOfMonth()->addWeeks($weekNum - 1),
                ]
            );
        }

        // 5. Programs & Past Program Gallery
        Program::firstOrCreate(
            ['slug' => 'word-and-power-summit'],
            [
                'title' => 'Word & Power Leadership Summit',
                'description' => 'Three days of intensive teaching, prophetic worship, and marketplace equipping for believers and leaders.',
                'category' => 'conference',
                'event_type' => 'hybrid',
                'venue' => 'Livingword Sanctuary, East Legon, Accra',
                'starts_at' => $now->copy()->addDays(10)->setTime(18, 0),
                'ends_at' => $now->copy()->addDays(12)->setTime(21, 0),
                'registration_required' => true,
                'registration_capacity' => 250,
                'registration_deadline' => $now->copy()->addDays(9),
                'responsible_department_id' => $wordDept->id,
                'contact_person' => 'Ministry Office',
                'is_featured' => true,
                'status' => 'registration_open',
                'published_at' => $now,
            ]
        );

        Program::firstOrCreate(
            ['slug' => 'night-of-transformation-vigil'],
            [
                'title' => 'Night of Transformation & Prayer',
                'description' => 'A corporate night of worship, intercession, and spiritual renewal as we wait on the Lord together.',
                'category' => 'worship',
                'event_type' => 'physical',
                'venue' => 'Livingword Sanctuary, Accra',
                'starts_at' => $now->copy()->addDays(18)->setTime(21, 0),
                'ends_at' => $now->copy()->addDays(19)->setTime(4, 0),
                'registration_required' => false,
                'responsible_department_id' => $prayerDept->id,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => $now,
            ]
        );

        $pastProgram = Program::firstOrCreate(
            ['slug' => 'gather-for-destiny-2026'],
            [
                'title' => 'Gather for Destiny Convocation',
                'description' => 'Our annual gathering of believers across Accra for empowerment, fellowship, and outreach.',
                'category' => 'conference',
                'event_type' => 'physical',
                'venue' => 'Livingword Main Auditorium',
                'starts_at' => $now->copy()->subDays(25)->setTime(9, 0),
                'ends_at' => $now->copy()->subDays(25)->setTime(17, 0),
                'responsible_department_id' => $worshipDept->id,
                'is_featured' => false,
                'status' => 'completed',
                'published_at' => $now->copy()->subDays(30),
            ]
        );

        ProgramMedia::firstOrCreate(
            ['program_id' => $pastProgram->id, 'caption' => 'Corporate Worship & Praise Session'],
            [
                'file_path' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1000&q=80',
                'media_type' => 'image',
                'is_featured' => true,
                'visibility' => 'public',
            ]
        );

        ProgramMedia::firstOrCreate(
            ['program_id' => $pastProgram->id, 'caption' => 'Word Ministration & Altar Call'],
            [
                'file_path' => 'https://images.unsplash.com/photo-1507692049790-de58290a4334?auto=format&fit=crop&w=1000&q=80',
                'media_type' => 'image',
                'is_featured' => false,
                'visibility' => 'public',
            ]
        );

        // 6. Sermons
        $sermonCat = SermonCategory::firstOrCreate(
            ['slug' => 'spiritual-growth'],
            ['name' => 'Spiritual Growth', 'description' => 'Teachings on maturity, transformation, and walking with God.']
        );

        Sermon::firstOrCreate(
            ['slug' => 'until-christ-is-formed'],
            [
                'title' => 'Until Christ Is Formed in You',
                'description' => 'An foundational message on the ministry mandate and what it means for men to become all God ordained.',
                'speaker' => 'Pastor Emmanuel Mensah',
                'sermon_date' => $now->copy()->subDays(7)->toDateString(),
                'scripture' => 'Galatians 4:19',
                'category_id' => $sermonCat->id,
                'duration' => '48:15',
                'visibility' => 'public',
                'status' => 'published',
                'published_at' => $now->copy()->subDays(7),
            ]
        );

        // 7. Jitsi Online Meeting
        $jitsi = app(MeetingProviderInterface::class);
        Meeting::firstOrCreate(
            ['title' => 'Midweek Interactive Bible Study'],
            [
                'description' => 'Join us online as we discuss this week\'s spiritual highlight and pray together.',
                'category' => 'bible_study',
                'department_id' => $wordDept->id,
                'host_user_id' => $adminUser->id,
                'meeting_provider' => 'jitsi',
                'provider_room_id' => $jitsi->createRoomIdentifier('Midweek Interactive Bible Study'),
                'starts_at' => $now->copy()->addDays(2)->setTime(19, 0),
                'ends_at' => $now->copy()->addDays(2)->setTime(20, 30),
                'access_type' => 'all_members',
                'status' => 'scheduled',
            ]
        );

        // 8. Community Chat Conversations
        $generalChat = Conversation::firstOrCreate(
            ['type' => 'general', 'title' => 'General Ministry Fellowship'],
            ['created_by' => $adminUser->id, 'status' => 'active']
        );

        $worshipChat = Conversation::firstOrCreate(
            ['type' => 'department', 'department_id' => $worshipDept->id],
            ['title' => 'Worship & Music Team', 'created_by' => $adminUser->id, 'status' => 'active']
        );

        if ($generalChat->messages()->count() === 0) {
            Message::create([
                'conversation_id' => $generalChat->id,
                'sender_user_id' => $adminUser->id,
                'body' => 'Welcome to LIVINGWORD CHRISTIAN FELLOWSHIP digital fellowship! Share your reflections on this month\'s theme: THE POWER OF BECOMING (Romans 12:2).',
                'message_type' => 'announcement',
            ]);
            Message::create([
                'conversation_id' => $generalChat->id,
                'sender_user_id' => $memberUser->id,
                'body' => 'Amen Pastor! Week 1\'s teaching on continual beholding really blessed me.',
                'message_type' => 'text',
            ]);
        }

        Announcement::firstOrCreate(
            ['title' => 'Welcome to the New Digital Ministry Platform'],
            [
                'body' => 'Members can now access weekly highlights, register for programs, join online Jitsi fellowships, and connect in department chats.',
                'created_by' => $adminUser->id,
                'published_at' => $now,
            ]
        );

        // 9. Confidential Prayer Request sample
        PrayerRequest::firstOrCreate(
            ['title' => 'Guidance for New Career Transition'],
            [
                'submitted_by_member_id' => $graceMember->id,
                'description' => 'Please pray with me for wisdom and divine direction as I step into a new leadership role.',
                'request_type' => 'personal',
                'confidentiality' => 'private',
                'publication_consent' => false,
                'status' => 'open',
                'submitted_at' => $now->copy()->subDay(),
            ]
        );

        // 10. Double-Entry Finance Accounts & Sample Giving
        $cashAcc = Account::firstOrCreate(['account_code' => '1000'], ['account_name' => 'Ministry Cash & Bank (GHS)', 'account_type' => 'asset']);
        $titheAcc = Account::firstOrCreate(['account_code' => '4000'], ['account_name' => 'Tithes & Offerings Income', 'account_type' => 'income']);
        $buildingAcc = Account::firstOrCreate(['account_code' => '4100'], ['account_name' => 'Building & Development Fund', 'account_type' => 'income']);

        $titheCat = FinancialCategory::firstOrCreate(
            ['slug' => 'tithes'],
            ['name' => 'Tithes', 'type' => 'income', 'default_account_id' => $titheAcc->id]
        );
        FinancialCategory::firstOrCreate(
            ['slug' => 'general-offering'],
            ['name' => 'General Offering', 'type' => 'income', 'default_account_id' => $titheAcc->id]
        );
        FinancialCategory::firstOrCreate(
            ['slug' => 'building-fund'],
            ['name' => 'Building & Development Fund', 'type' => 'income', 'default_account_id' => $buildingAcc->id]
        );

        if (\App\Models\Payment::count() === 0) {
            $ledger = app(LedgerService::class);
            $payment = $ledger->recordPayment([
                'member_id' => $graceMember->id,
                'amount_minor' => 25000, // GHS 250.00
                'currency' => 'GHS',
                'payment_method' => 'mobile_money',
                'category_id' => $titheCat->id,
                'received_at' => $now->copy()->subDays(2),
            ], $adminUser);
            $ledger->approveAndPost($payment, $adminUser);
        }
    }
}
