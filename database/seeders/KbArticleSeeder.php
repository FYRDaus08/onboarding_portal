<?php

namespace Database\Seeders;

use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class KbArticleSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('email', 'admin@example.com')->firstOrFail();

        $articles = [
            ['Device Care', 'Daily care for your laptop', <<<'MD'
## Keep it clean and safe

- Carry the laptop in the padded bag we issue, never loose in a backpack with liquids.
- Keep food and drinks away from it. One spill can destroy the device.
- Do not put heavy items on the lid or on a closed laptop.
- Shut down fully at least once a week so updates can finish.

## Cleaning

1. Shut the laptop down and unplug the charger.
2. Wipe the screen and keyboard with a dry or very slightly damp microfibre cloth.
3. Never spray liquid directly onto the device and never use household cleaners on the screen.

## Heat

Use the laptop on a hard, flat surface. Blocking the air vents on a bed or sofa makes it overheat and slow down.
MD],

            ['Device Care', 'Battery and charging', <<<'MD'
- Use only the charger supplied with your laptop.
- Do not leave the laptop in a hot car or in direct sunlight.
- Unplug the charger when you will not use the laptop for a long time.
- Do not run the battery down to 0% on purpose.

## Warning signs

If the battery swells, the case bulges or the laptop gets unusually hot, **stop using it, unplug it and contact IT immediately.** Do not charge it again.
MD],

            ['Troubleshooting', 'Laptop is slow or will not start', <<<'MD'
## Will not turn on

1. Check the charger is firmly connected at both ends and the wall socket works.
2. Leave it charging for 15 minutes, then try again.
3. Disconnect all USB devices and external screens and try again.
4. Still dead? Report it as a **Hardware** issue in this portal.

## Running slowly

1. Save your work and restart the laptop. A restart fixes many problems.
2. Close programs and browser tabs you are not using.
3. Check that updates are not running in the background.
4. If it is still slow after a restart, report a **Software** issue and say what you were doing.
MD],

            ['Troubleshooting', 'Cannot connect to Wi-Fi or VPN', <<<'MD'
1. Check that airplane mode is off and Wi-Fi is switched on.
2. Forget the network, then join it again.
3. Try another network, for example a phone hotspot, to find out whether the problem is the laptop or the network.
4. Restart the laptop.
5. If you reach the internet but not company systems, the VPN may be the problem. Disconnect it and connect again.
6. Still failing? Report a **Network** issue and include the exact error message or a screenshot.
MD],

            ['Troubleshooting', 'Lost or stolen laptop', <<<'MD'
Act immediately. A lost laptop is a security incident, not only a hardware problem.

1. Tell IT right away by phone or email so they can lock your accounts and, where possible, wipe the device. Do not wait until the next day.
2. Give the time, the place and the last time you used the laptop.
3. If it was stolen, also file a police report and give IT the report number.
4. Change your account passwords from another device when IT tells you to.

Do not try to find or recover a stolen laptop yourself.
MD],

            ['Physical & System Hygiene', 'Physical security of your laptop', <<<'MD'
- Lock the screen whenever you step away: Windows key + L on Windows, Control + Command + Q on a Mac.
- Never leave the laptop unattended in a car, cafe, meeting room or airport.
- At the office, lock it away or use a cable lock overnight.
- When working in public, sit with your back to a wall so nobody can read your screen.
- Do not let family or friends use the laptop.
- Do not plug in unknown USB drives, including ones you find or are handed.
MD],

            ['Physical & System Hygiene', 'System hygiene: updates, accounts and software', <<<'MD'
## Updates

Install system and application updates when prompted. Restart when asked, not weeks later.

## Accounts

- Use a long, unique password for your work account and never reuse it elsewhere.
- Turn on multi-factor authentication (MFA) and never approve a sign-in request you did not start.
- Never share your password with anyone. IT will never ask for it.

## Software and files

- Install only software approved by IT.
- Keep antivirus and the firewall switched on. Do not disable them to make something work.
- Save work files in the approved company storage, not only on the laptop, so they are backed up.

## Email and links

Be suspicious of unexpected messages that create urgency or ask you to sign in. Report suspected phishing to IT instead of clicking.
MD],

            ['Using Your Laptop', 'First-day setup checklist', <<<'MD'
1. Check the handover form in this portal and confirm the laptop and accessories match what you received.
2. Press **I confirm I received this laptop** on your handover page.
3. Sign in with your work account and set up multi-factor authentication.
4. Run all pending updates and restart.
5. Connect to Wi-Fi and the VPN.
6. Set up your email and open the company storage.
7. Lock your screen once so you know how.
8. Find the support contact in this portal and save it in your phone.
MD],
        ];

        foreach ($articles as [$category, $title, $body]) {
            KbArticle::firstOrCreate(
                ['title' => $title],
                [
                    'category_id' => KbCategory::where('name', $category)->value('id'),
                    'author_id'   => $author->id,
                    'body'        => $body,
                    'status'      => 'published',
                ]
            );
        }
    }
}