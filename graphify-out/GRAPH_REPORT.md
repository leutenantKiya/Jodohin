# Graph Report - Jodohin  (2026-12-05)

## Corpus Check
- Corpus is ~23,059 words - fits in a single context window. You may not need a graph.

## Summary
- 680 nodes · 1120 edges · 83 communities (21 shown, 62 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 10 edges (avg confidence: 0.83)
- Token cost: 127,464 input · 0 output

## Community Hubs (Navigation)
- Breeze Auth Controllers
- Domain Models & Enums
- User Model Relations
- Auth Feature Tests
- Match Pair Logic
- Profile Factory & Seeders
- Frontend NPM Deps
- Master Data Factories
- ERD Data Model Doc
- UserMatch Factory & Integrity Tests
- Form Request Validation
- Jobs & PrefGender Migrations
- Landing Tour Script
- Composer Metadata
- Composer Dev Deps
- Composer Scripts
- App Bootstrap
- Composer Config
- App Service Provider
- Composer Runtime Deps
- Users Table Migration
- PSR-4 Autoload
- Cache Table Migration
- Relationship Goals Migration
- Messages Migration
- Access Tokens Migration
- Campuses Migration
- Interests Migration
- Places Migration
- Profiles Migration
- Interest-Profile Pivot Migration
- Swipes Migration
- Matches Migration
- Meetups Migration
- Reports Migration
- Blocks Migration
- Unit Example Test
- Profile Edit View
- Test Autoload
- Laravel Package Discovery
- Landing Page Views
- App Layout
- Favicon Brand Mark
- robots.txt allow all crawlers

## God Nodes (most connected - your core abstractions)
1. `User` - 46 edges
2. `UserMatch` - 22 edges
3. `Controller` - 20 edges
4. `TestCase` - 20 edges
5. `ProfileFactory` - 14 edges
6. `Profile` - 13 edges
7. `FactoryIntegrityTest` - 13 edges
8. `Campus` - 11 edges
9. `Meetup` - 11 edges
10. `Message` - 11 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --references--> `Block`  [EXTRACTED]
  database/factories/BlockFactory.php → app/Models/Block.php
- `{closure#3}()` --references--> `Meetup`  [EXTRACTED]
  database/factories/MeetupFactory.php → app/Models/Meetup.php
- `{closure#2}()` --references--> `Message`  [EXTRACTED]
  database/factories/MessageFactory.php → app/Models/Message.php
- `{closure#3}()` --references--> `Message`  [EXTRACTED]
  database/factories/MessageFactory.php → app/Models/Message.php
- `{closure#1}()` --references--> `Report`  [EXTRACTED]
  database/factories/ReportFactory.php → app/Models/Report.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Alur swipe ke match, chat, dan meetup** — docs_erd_swipes, docs_erd_matches, docs_erd_messages, docs_erd_meetups, docs_erd_places [INFERRED 0.85]
- **Domain profil pengguna (kampus, tujuan, minat)** — docs_erd_profiles, docs_erd_campuses, docs_erd_relationship_goals, docs_erd_interests, docs_erd_interest_profile [EXTRACTED 1.00]
- **Keamanan dan moderasi (report, block, ban)** — docs_erd_reports, docs_erd_blocks, docs_erd_users [INFERRED 0.75]

## Communities (83 total, 62 thin omitted)

### Community 0 - "Breeze Auth Controllers"
Cohesion: 0.07
Nodes (14): AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, NewPasswordController, PasswordController, PasswordResetLinkController, RegisteredUserController (+6 more)

### Community 1 - "Domain Models & Enums"
Cohesion: 0.06
Nodes (16): PrefGender, All, Female, Male, Block, Campus, Interest, Meetup (+8 more)

### Community 2 - "User Model Relations"
Cohesion: 0.06
Nodes (9): {closure#1}(), User, BlockFactory, {closure#1}(), GuardsUserPairs, {closure#1}(), ReportFactory, {closure#1}() (+1 more)

### Community 3 - "Auth Feature Tests"
Cohesion: 0.06
Nodes (9): AuthenticationTest, EmailVerificationTest, PasswordConfirmationTest, PasswordResetTest, PasswordUpdateTest, RegistrationTest, ExampleTest, ProfileTest (+1 more)

### Community 4 - "Match Pair Logic"
Cohesion: 0.06
Nodes (9): UserMatch, ResolvesMatchParticipants, {closure#3}(), MeetupFactory, {closure#2}(), {closure#3}(), MessageFactory, {closure#1}() (+1 more)

### Community 5 - "Profile Factory & Seeders"
Cohesion: 0.09
Nodes (10): ProfileFactory, CampusSeeder, {closure#1}(), {closure#2}(), DatabaseSeeder, InterestSeeder, MasterDataSeeder, PlaceSeeder (+2 more)

### Community 6 - "Frontend NPM Deps"
Cohesion: 0.09
Nodes (30): devDependencies, axios@^1.11.0, bootstrap@^5.3.9, concurrently@^9.0.1, laravel-echo@^2.6.3, laravel-vite-plugin@^2.0.0, @popperjs/core@^2.11.8, pusher-js@^8.6.0 (+22 more)

### Community 7 - "Master Data Factories"
Cohesion: 0.08
Nodes (5): CampusFactory, InterestFactory, PlaceFactory, RelationshipGoalFactory, UserFactory

### Community 8 - "ERD Data Model Doc"
Cohesion: 0.11
Nodes (22): ERD Jodohin, AGENTS.md §7b, blocks table, campuses table, interest_profile pivot table, interests table, matches table, meetups table (+14 more)

### Community 11 - "Jobs & PrefGender Migrations"
Cohesion: 0.22
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 12 - "Landing Tour Script"
Cohesion: 0.24
Nodes (8): fling(), goTo(), measure(), refresh(), render(), setStamp(), showToast(), xToScroll()

### Community 13 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 14 - "Composer Dev Deps"
Cohesion: 0.22
Nodes (9): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision (+1 more)

### Community 15 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 17 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 19 - "Composer Runtime Deps"
Cohesion: 0.33
Nodes (6): require, laravel/framework, laravel/reverb, laravel/sanctum, laravel/tinker, php

### Community 20 - "Users Table Migration"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 21 - "PSR-4 Autoload"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 40 - "Profile Edit View"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 42 - "Test Autoload"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 43 - "Laravel Package Discovery"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

## Knowledge Gaps
- **19 isolated node(s):** `Male`, `Female`, `All`, `landing.avatar`, `landing.kucing` (+14 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 276 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **62 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User Model Relations` to `Breeze Auth Controllers`, `Domain Models & Enums`, `Auth Feature Tests`, `Match Pair Logic`, `Profile Factory & Seeders`, `Master Data Factories`, `UserMatch Factory & Integrity Tests`, `Form Request Validation`?**
  _High betweenness centrality (0.226) - this node is a cross-community bridge._
- **What connects `Male`, `Female`, `All` to the rest of the system?**
  _19 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Breeze Auth Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.06649616368286446 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `Auth Feature Tests` to `Domain Models & Enums`, `UserMatch Factory & Integrity Tests`?**
  _High betweenness centrality (0.030) - this node is a cross-community bridge._
- **Should `Domain Models & Enums` be split into smaller, more focused modules?**
  _Cohesion score 0.06196291270918137 - nodes in this community are weakly interconnected._
- **Should `User Model Relations` be split into smaller, more focused modules?**
  _Cohesion score 0.05589225589225589 - nodes in this community are weakly interconnected._
- **Should `Auth Feature Tests` be split into smaller, more focused modules?**
  _Cohesion score 0.05647058823529412 - nodes in this community are weakly interconnected._