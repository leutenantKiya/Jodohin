<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\Campus;
use App\Models\Meetup;
use App\Models\Message;
use App\Models\Place;
use App\Models\RelationshipGoal;
use App\Models\Report;
use App\Models\Swipe;
use App\Models\User;
use App\Models\UserMatch;
use Database\Factories\ProfileFactory;
use Database\Factories\UserMatchFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Master data (relationship goals & interests)
        $this->call(MasterDataSeeder::class);
        $goals = RelationshipGoal::all();

        // 2. 4 campus, masing-masing dengan 8 place
        $campuses = Campus::factory()
            ->count(4)
            ->has(Place::factory()->count(8), 'places')
            ->create();

        // 3. 1 admin tanpa profile
        User::factory()->admin()->create([
            'name' => 'Admin Jodohin',
            'email' => 'admin@jodohin.test',
        ]);

        // 4. 60 member dengan profile (recycle campus + goal, 4 interest)
        $members = User::factory()
            ->count(60)
            ->withProfile(fn (ProfileFactory $profile) => $profile->withInterests(4))
            ->recycle($campuses)
            ->recycle($goals)
            ->create();

        // 5. 3 user banned
        $bannedUsers = User::factory()
            ->count(3)
            ->banned()
            ->withProfile(fn (ProfileFactory $profile) => $profile->withInterests(4))
            ->recycle($campuses)
            ->recycle($goals)
            ->create();

        // 6. Setiap member swipe 12 target berbeda (70% like)
        foreach ($members as $member) {
            $targets = $members->where('id', '!=', $member->id)->random(12);

            foreach ($targets as $target) {
                $swipeFactory = Swipe::factory()->between($member, $target);
                $swipeFactory = fake()->boolean(70)
                    ? $swipeFactory->like()
                    : $swipeFactory->pass();

                $swipeFactory->create();
            }
        }

        // 7. Match HANYA dari mutual like (query join swipes, a.swiper_id < a.target_id)
        $mutualPairs = DB::table('swipes as a')
            ->join('swipes as b', function ($join): void {
                $join->on('a.swiper_id', '=', 'b.target_id')
                    ->on('a.target_id', '=', 'b.swiper_id');
            })
            ->where('a.type', 'like')
            ->where('b.type', 'like')
            ->whereColumn('a.swiper_id', '<', 'a.target_id')
            ->select('a.swiper_id as user_one_id', 'a.target_id as user_two_id')
            ->get();

        $matches = collect();
        foreach ($mutualPairs as $pair) {
            $matches->push(
                UserMatch::factory()
                    ->between((int) $pair->user_one_id, (int) $pair->user_two_id)
                    ->create()
            );
        }

        // 8. 0–15 pesan per match via forMatch()
        foreach ($matches as $match) {
            $messageCount = fake()->numberBetween(0, 15);

            if ($messageCount > 0) {
                Message::factory()
                    ->count($messageCount)
                    ->forMatch($match)
                    ->create();
            }
        }

        // 10a. Blocks dari pasangan berarah yang unik; pasangan yang terblokir otomatis di-unmatch
        $blockedPairs = [];
        $addBlock = function (int $blockerId, int $blockedId) use (&$blockedPairs): void {
            $key = "{$blockerId}:{$blockedId}";

            if ($blockerId === $blockedId || isset($blockedPairs[$key])) {
                return;
            }

            $blockedPairs[$key] = true;
            Block::factory()->between($blockerId, $blockedId)->create();
        };

        foreach ($matches->take(2) as $blockedMatch) {
            $addBlock((int) $blockedMatch->user_one_id, (int) $blockedMatch->user_two_id);
        }

        $memberIds = $members->pluck('id')->all();
        $attempts = 0;

        while (count($blockedPairs) < 10 && $attempts < 50) {
            $attempts++;
            [$a, $b] = fake()->randomElements($memberIds, 2);
            $addBlock((int) $a, (int) $b);
        }

        foreach (array_keys($blockedPairs) as $key) {
            [$blockerId, $blockedId] = array_map('intval', explode(':', $key));
            [$one, $two] = UserMatchFactory::orderedPair($blockerId, $blockedId);

            UserMatch::query()
                ->where('user_one_id', $one)
                ->where('user_two_id', $two)
                ->whereNull('unmatched_at')
                ->update(['unmatched_at' => now()]);
        }

        // 9. Meetup hanya untuk match yang aktif
        $activeMatches = UserMatch::query()
            ->whereNull('unmatched_at')
            ->get();

        foreach ($activeMatches->take(15) as $activeMatch) {
            $meetupFactory = Meetup::factory()->forMatch($activeMatch);

            $meetupFactory = match (fake()->randomElement(['pending', 'accepted', 'declined', 'cancelled', 'past'])) {
                'accepted' => $meetupFactory->accepted(),
                'declined' => $meetupFactory->declined(),
                'cancelled' => $meetupFactory->cancelled(),
                'past' => $meetupFactory->past()->accepted(),
                default => $meetupFactory,
            };

            $meetupFactory->create();
        }

        // 10b. Reports
        $reportTargets = $members->merge($bannedUsers);

        for ($i = 0; $i < 8; $i++) {
            $reporter = $members->random();
            $reported = $reportTargets->where('id', '!=', $reporter->id)->random();

            $reportFactory = Report::factory()->by($reporter)->against($reported);
            $reportFactory = match (fake()->randomElement(['baru', 'resolved', 'ignored'])) {
                'resolved' => $reportFactory->resolved(),
                'ignored' => $reportFactory->ignored(),
                default => $reportFactory,
            };

            $reportFactory->create();
        }
    }
}
