<?php

namespace Tests\Feature\Database;

use App\Enums\PrefGender;
use App\Models\Block;
use App\Models\Campus;
use App\Models\Interest;
use App\Models\Meetup;
use App\Models\Message;
use App\Models\Place;
use App\Models\Profile;
use App\Models\RelationshipGoal;
use App\Models\Report;
use App\Models\Swipe;
use App\Models\User;
use App\Models\UserMatch;
use Database\Factories\InterestFactory;
use Database\Factories\PlaceFactory;
use Database\Factories\RelationshipGoalFactory;
use Database\Factories\UserMatchFactory;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use LogicException;
use Tests\TestCase;

class FactoryIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_match_orders_user_ids_and_prevents_duplicates(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        [$smallerId, $largerId] = $userA->id < $userB->id
            ? [$userA->id, $userB->id]
            : [$userB->id, $userA->id];

        $matchFromReversed = UserMatch::factory()
            ->between($largerId, $smallerId)
            ->withMutualLikes()
            ->create();

        $this->assertSame($smallerId, $matchFromReversed->user_one_id);
        $this->assertSame($largerId, $matchFromReversed->user_two_id);
        $this->assertDatabaseHas('swipes', [
            'swiper_id' => $smallerId,
            'target_id' => $largerId,
            'type' => 'like',
        ]);
        $this->assertDatabaseHas('swipes', [
            'swiper_id' => $largerId,
            'target_id' => $smallerId,
            'type' => 'like',
        ]);

        // Domain rule pada UserMatch::saving() juga menormalisasi urutan langsung tanpa factory
        $userC = User::factory()->create();
        $userD = User::factory()->create();
        $directMatch = UserMatch::create([
            'user_one_id' => max($userC->id, $userD->id),
            'user_two_id' => min($userC->id, $userD->id),
        ]);

        $this->assertSame(min($userC->id, $userD->id), $directMatch->user_one_id);
        $this->assertSame(max($userC->id, $userD->id), $directMatch->user_two_id);
    }

    public function test_same_user_is_rejected_across_pair_factories_and_match_model(): void
    {
        $user = User::factory()->create();

        try {
            UserMatch::factory()->between($user, $user)->create();
            $this->fail('UserMatchFactory seharusnya menolak user yang sama.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sama', $e->getMessage());
        }

        try {
            UserMatch::factory()->recycle($user)->make();
            $this->fail('UserMatchFactory::recycle() dengan 1 user seharusnya menolak user yang sama.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sama', $e->getMessage());
        }

        try {
            UserMatch::create(['user_one_id' => $user->id, 'user_two_id' => $user->id]);
            $this->fail('UserMatch::create() seharusnya menolak user yang sama.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sama', $e->getMessage());
        }

        try {
            Swipe::factory()->between($user, $user)->create();
            $this->fail('SwipeFactory seharusnya menolak user yang sama.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sama', $e->getMessage());
        }

        try {
            Swipe::factory()->recycle($user)->make();
            $this->fail('SwipeFactory::recycle() dengan 1 user seharusnya menolak user yang sama.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sama', $e->getMessage());
        }

        try {
            Report::factory()->by($user)->against($user)->create();
            $this->fail('ReportFactory seharusnya menolak user yang sama.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sama', $e->getMessage());
        }

        try {
            Block::factory()->between($user, $user)->create();
            $this->fail('BlockFactory seharusnya menolak user yang sama.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sama', $e->getMessage());
        }
    }

    public function test_message_sender_and_meetup_inviter_are_always_match_participants(): void
    {
        $match = UserMatch::factory()->create();
        $participants = [$match->user_one_id, $match->user_two_id];

        // 1. create() default
        $createdMessage = Message::factory()->create();
        $this->assertContains($createdMessage->sender_id, [
            $createdMessage->match->user_one_id,
            $createdMessage->match->user_two_id,
        ]);

        $createdMeetup = Meetup::factory()->create();
        $this->assertContains($createdMeetup->inviter_id, [
            $createdMeetup->match->user_one_id,
            $createdMeetup->match->user_two_id,
        ]);

        // 2. make()
        $madeMessage = Message::factory()->make();
        $this->assertContains($madeMessage->sender_id, [
            $madeMessage->match->user_one_id,
            $madeMessage->match->user_two_id,
        ]);

        $madeMeetup = Meetup::factory()->make();
        $this->assertContains($madeMeetup->inviter_id, [
            $madeMeetup->match->user_one_id,
            $madeMeetup->match->user_two_id,
        ]);

        // 3. for($match, 'match')
        $forMessage = Message::factory()->for($match, 'match')->create();
        $this->assertContains($forMessage->sender_id, $participants);

        $forMeetup = Meetup::factory()->for($match, 'match')->create();
        $this->assertContains($forMeetup->inviter_id, $participants);

        // 4. forMatch()
        $forMatchMessage = Message::factory()->forMatch($match, $match->user_two_id)->create();
        $this->assertSame($match->user_two_id, $forMatchMessage->sender_id);

        $forMatchMeetup = Meetup::factory()->forMatch($match, $match->user_one_id)->accepted()->create();
        $this->assertSame($match->user_one_id, $forMatchMeetup->inviter_id);
        $this->assertSame('accepted', $forMatchMeetup->status);
    }

    public function test_foreign_sender_or_inviter_is_rejected(): void
    {
        $match = UserMatch::factory()->create();
        $outsider = User::factory()->create();

        try {
            Message::factory()->for($match, 'match')->create(['sender_id' => $outsider->id]);
            $this->fail('MessageFactory seharusnya menolak sender di luar peserta match.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('sender_id', $e->getMessage());
        }

        try {
            Message::factory()->forMatch($match, $outsider)->make();
            $this->fail('MessageFactory::forMatch() seharusnya menolak sender asing.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('bukan peserta', $e->getMessage());
        }

        try {
            Meetup::factory()->for($match, 'match')->create(['inviter_id' => $outsider->id]);
            $this->fail('MeetupFactory seharusnya menolak inviter di luar peserta match.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('inviter_id', $e->getMessage());
        }

        try {
            Meetup::factory()->forMatch($match, $outsider)->make();
            $this->fail('MeetupFactory::forMatch() seharusnya menolak inviter asing.');
        } catch (LogicException $e) {
            $this->assertStringContainsString('bukan peserta', $e->getMessage());
        }
    }

    public function test_message_count_stays_in_sync_with_created_messages(): void
    {
        $match = UserMatch::factory()->create();
        $this->assertSame(0, $match->message_count);

        Message::factory()->count(5)->forMatch($match)->create();

        $match->refresh();
        $this->assertSame(5, $match->message_count);
        $this->assertSame(5, $match->messages()->count());
    }

    public function test_sixty_profiles_can_be_created_without_overflow_using_recycle(): void
    {
        $this->seed(MasterDataSeeder::class);
        $campuses = Campus::factory()->count(4)->create();
        $goals = RelationshipGoal::all();

        $profiles = Profile::factory()
            ->count(60)
            ->lookingFor(PrefGender::All)
            ->withInterests(3)
            ->recycle($campuses)
            ->recycle($goals)
            ->create();

        $this->assertCount(60, $profiles);
        $this->assertSame(4, Campus::count());
        $this->assertSame(count(RelationshipGoalFactory::GOALS), RelationshipGoal::count());
        $this->assertSame(60, Profile::where('pref_gender', 'all')->count());

        foreach ($profiles as $profile) {
            $this->assertInstanceOf(PrefGender::class, $profile->pref_gender);
            $this->assertLessThanOrEqual($profile->pref_age_max, $profile->pref_age_min);
            $this->assertSame(3, $profile->interests()->count());
        }
    }

    public function test_hundred_interests_can_be_created_without_colliding_with_master_data(): void
    {
        $this->seed(MasterDataSeeder::class);
        $masterCount = count(InterestFactory::NAMES);
        $this->assertSame($masterCount, Interest::count());

        Interest::factory()->count(100)->create();

        $this->assertSame($masterCount + 100, Interest::count());
        $this->assertSame($masterCount + 100, Interest::distinct('name')->count('name'));
    }

    public function test_place_name_follows_overridden_category(): void
    {
        $lab = Place::factory()->create(['category' => 'Lab']);
        $this->assertSame('Lab', $lab->category);
        $this->assertStringContainsString('Lab', $lab->name);
    }

    public function test_master_data_seeder_is_idempotent_and_profile_states_respect_constraints(): void
    {
        $this->seed(MasterDataSeeder::class);
        $this->seed(MasterDataSeeder::class);

        $this->assertSame(count(RelationshipGoalFactory::GOALS), RelationshipGoal::count());
        $this->assertSame(count(InterestFactory::NAMES), Interest::count());

        $user = User::factory()->unverified()->banned()->create();
        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->banned_at);
        $this->assertNotNull($user->ban_reason);
        $this->assertLessThanOrEqual(50, strlen($user->ban_reason));

        $profile = Profile::factory()
            ->male()
            ->aged(22)
            ->withoutCampus()
            ->withoutRelationshipGoal()
            ->withoutLocation()
            ->create();

        $this->assertSame('male', $profile->gender);
        $this->assertSame(22, $profile->birth_date->age);
        $this->assertNull($profile->campus_id);
        $this->assertNull($profile->relationship_goal_id);
        $this->assertNull($profile->lat);
        $this->assertNull($profile->lng);

        // Cek default DB pref_gender = 'all' jika tidak diisi eksplisit
        $rawUser = User::factory()->create();
        DB::table('profiles')->insert([
            'user_id' => $rawUser->id,
            'birth_date' => '2002-01-01',
            'gender' => 'female',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->assertSame(PrefGender::All, $rawUser->profile()->firstOrFail()->pref_gender);

        $place = Place::factory()->create();
        $pastMeetup = Meetup::factory()->past()->at($place)->cancelled()->create();
        $this->assertTrue($pastMeetup->scheduled_at->isPast());
        $this->assertSame($place->id, $pastMeetup->place_id);
        $this->assertSame('cancelled', $pastMeetup->status);

        $this->expectException(LogicException::class);
        Profile::factory()->aged(17)->make();
    }

    public function test_database_seeder_produces_consistent_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Campus::count());
        $this->assertSame(32, Place::count());
        $this->assertSame(count(RelationshipGoalFactory::GOALS), RelationshipGoal::count());
        $this->assertSame(count(InterestFactory::NAMES), Interest::count());

        // 1 admin tanpa profile + 60 member aktif + 3 banned
        $this->assertSame(1, User::where('role', 'admin')->count());
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->assertNull($admin->profile);

        $this->assertSame(63, User::where('role', 'member')->count());
        $this->assertSame(3, User::whereNotNull('banned_at')->count());
        $this->assertSame(3, User::whereNotNull('banned_at')->whereNotNull('ban_reason')->count());
        $this->assertSame(63, Profile::count());

        // Setiap member aktif (60 user) swipe 12 target
        $this->assertSame(60 * 12, Swipe::count());
        $this->assertSame(0, Swipe::whereColumn('swiper_id', 'target_id')->count());

        // Match hanya dari mutual like dengan user_one_id < user_two_id
        $this->assertSame(0, UserMatch::whereColumn('user_one_id', '>=', 'user_two_id')->count());
        $expectedMutualCount = DB::table('swipes as a')
            ->join('swipes as b', function ($join): void {
                $join->on('a.swiper_id', '=', 'b.target_id')
                    ->on('a.target_id', '=', 'b.swiper_id');
            })
            ->where('a.type', 'like')
            ->where('b.type', 'like')
            ->whereColumn('a.swiper_id', '<', 'a.target_id')
            ->count();

        $this->assertSame($expectedMutualCount, UserMatch::count());
        $this->assertGreaterThan(0, UserMatch::count());

        // message_count di matches sinkron dengan jumlah messages dan semua sender adalah peserta
        foreach (UserMatch::with('messages')->get() as $match) {
            $this->assertSame($match->messages->count(), $match->message_count);

            foreach ($match->messages as $message) {
                $this->assertContains($message->sender_id, [$match->user_one_id, $match->user_two_id]);
            }
        }

        // Meetup hanya ada di match yang aktif dan inviter adalah peserta match
        foreach (Meetup::with('match')->get() as $meetup) {
            $this->assertNull($meetup->match->unmatched_at);
            $this->assertContains($meetup->inviter_id, [$meetup->match->user_one_id, $meetup->match->user_two_id]);
        }

        // Tidak ada block/report ke diri sendiri, dan semua match yang terblokir sudah unmatched
        $this->assertSame(0, Block::whereColumn('blocker_id', 'blocked_id')->count());
        $this->assertSame(0, Report::whereColumn('reporter_id', 'reported_id')->count());

        foreach (Block::all() as $block) {
            [$one, $two] = UserMatchFactory::orderedPair($block->blocker_id, $block->blocked_id);
            $blockedMatch = UserMatch::where('user_one_id', $one)->where('user_two_id', $two)->first();

            if ($blockedMatch !== null) {
                $this->assertNotNull($blockedMatch->unmatched_at);
            }
        }
    }
}
