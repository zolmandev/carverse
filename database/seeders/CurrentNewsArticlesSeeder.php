<?php

namespace Database\Seeders;

use App\Actions\Workflow;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrentNewsArticlesSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'sunset-corsa-final-boss-nairobi-speed-weekend',
                'title' => 'Sunset Corsa Final Boss: what Nairobi’s November speed weekend brought together',
                'excerpt' => 'A verified schedule, a two-day format and a close look at what the Sunset Corsa weekend means for Kenya’s growing performance-car scene.',
                'body' => <<<'TEXT'
Sunset Corsa Final Boss was billed as a two-day performance-car weekend in Nairobi: rolling racing on Saturday, 21 November, followed by the main drag-racing programme on Sunday, 22 November. The schedule was published by Rupal Racing ahead of the event.

That format matters. Rolling races and drag runs ask different questions of a build, driver and tuning setup, and putting both on one weekend gives enthusiasts more than a single headline moment. It makes room for the engineering conversations that sit behind a quick car: traction, heat management, transmission choices, tyre setup and repeatability.

The weekend also arrived at a busy moment for Nairobi’s enthusiast calendar. Kenya’s car culture is increasingly visible through builds, garages and community meets, while promoters are creating more spaces for fans to see specialist machines together. Sunset Corsa’s appeal was not only the promise of fast runs; it was the chance to see that ecosystem in one place.

Carverse could independently confirm the published date and event format. Specific results, timings and entrant claims have not been independently verified by Carverse and are not presented here as official results. Any performance driving belongs on properly managed, legal closed-course venues with event safety rules in place.
TEXT,
                'featured_image_path' => 'public/images/editorial/sunset-corsa-rolling-race-editorial.png',
                'featured_image_alt' => 'Original editorial illustration of a generic performance sedan on a closed-course at sunset.',
            ],
            [
                'slug' => 'sunset-corsa-grassroots-build-conversation',
                'title' => 'The build conversation after Sunset Corsa: why grassroots pace gets attention',
                'excerpt' => 'Community discussion after the event focused on a familiar Kenyan car-scene theme: carefully developed builds taking on much more expensive machinery.',
                'body' => <<<'TEXT'
The post-event conversation around Sunset Corsa Final Boss quickly turned to the cars themselves. On r/Kenya_got_rides, attendees and viewers discussed a reported Audi R8-versus-modified-Subaru match-up, with several commenters praising the preparation and driver familiarity behind the Subaru.

That is a revealing bit of car-scene shorthand. A fast machine is rarely just a shopping list of expensive parts. The builds that earn respect are usually the ones whose hardware, calibration, cooling, tyres and driver practice work as a package. For local garages and owners, that kind of result—when verified on a safe venue—can be as interesting as the badge on the bonnet.

The individual match-up, any winner and technical specifications remain community reports; Carverse has not received official timing sheets or event results. We therefore treat the discussion as a snapshot of audience reaction, not a certified record.

Still, the interest is clear. Nairobi enthusiasts are paying close attention to the craft behind performance cars: forged internals, turbo sizing, drivetrain durability, suspension balance and, crucially, consistent driving. That is the healthier story to carry forward from a drag weekend—not street racing, but the patient work that makes a prepared closed-course car perform.
TEXT,
                'featured_image_path' => 'public/images/editorial/sunset-corsa-paddock-editorial.png',
                'featured_image_alt' => 'Original editorial illustration of a generic modified performance sedan in a closed-course paddock.',
            ],
            [
                'slug' => 'sunset-corsa-visible-kenyan-car-community',
                'title' => 'Sunset Corsa and the value of a visible Kenyan car community',
                'excerpt' => 'Beyond the runs, the weekend highlighted why organised events matter: they turn online enthusiasm into a shared, safer and more visible culture.',
                'body' => <<<'TEXT'
Motorsport weekends create their own afterlife. Long after the final run, the photos, build discussions and “did you see that?” moments travel through garages, group chats and social platforms. The response to Sunset Corsa Final Boss is a good example of how Kenya’s car community finds momentum through shared events.

In the discussion around the weekend, fans pointed newcomers toward communities, motorsport accounts and regular meet locations. That kind of knowledge-sharing may sound small, but it is how a scene becomes easier to enter. It connects an owner with a specialist, a photographer with a build, and a first-time spectator with the next legitimate event.

The strongest version of that culture is organised and safety-led. Clear event information, marshals, responsible driving rules and a proper closed venue make it easier for builders and fans to enjoy the machines without carrying the risks onto public roads. It also gives organisers a foundation for better documentation—official results, accredited photography and clear credits.

For now, Sunset Corsa’s lasting image is less a single unverified result than a broader one: a crowd that cares about engineering, presentation and the people who keep Kenya’s performance-car culture moving forward.
TEXT,
                'featured_image_path' => 'public/images/editorial/sunset-corsa-community-editorial.png',
                'featured_image_alt' => 'Original editorial illustration of generic enthusiast cars gathered at a closed-course event at sunset.',
            ],
        ];

        $sources = "Reporting and event details: Rupal Racing event notice via Autos1000 (published 20 Nov 2026), https://www.autos1000.com/KE/Nairobi/105070351669015/Rupal-Racing\nCommunity-reaction context: r/Kenya_got_rides, ‘Sunset Corsa’ (23 Nov 2026), https://www.reddit.com/r/Kenya_got_rides/comments/1y3eqrd/sunset_corsa/\nImage credit: Original AI editorial illustration generated for Carverse with OpenAI; illustrative only, not event photography.";

        DB::transaction(function () use ($posts, $sources): void {
            foreach ($posts as $post) {
                $article = Article::firstOrCreate(['slug' => $post['slug']], $post + [
                    'author' => 'Carverse Editorial',
                    'category' => 'Kenya Car Scene',
                    'sources' => $sources,
                    'is_car_feature' => false,
                    'is_demo_feature' => false,
                    'status' => 'published',
                    'published_at' => today('Africa/Nairobi'),
                    'reviewed_at' => today('Africa/Nairobi'),
                ]);

                if ($article->wasRecentlyCreated) {
                    Workflow::audit('article.published', $article, ['source' => 'CurrentNewsArticlesSeeder']);
                }
            }
        });
    }
}
