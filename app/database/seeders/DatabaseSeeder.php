<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ۱. ساخت سوپر ادمین سامانه
        $superAdmin = User::factory()->superAdmin()->create([
            'name' => 'مدیر کل سیستم',
            'phone' => '09120000000',
        ]);

        $this->command->info('Super Admin created: ' . $superAdmin->phone);

        // ۲. ساخت وکیل اصلی سامانه همراه با پروفایل اختصاصی
        $lawyer = User::factory()->lawyer()->create([
            'name' => 'دکتر وکیل‌زاده',
            'phone' => '09121111111',
        ]);

        Profile::factory()
            ->for($lawyer)
            ->create([
                'name' => 'موسسه حقوقی یار - دکتر وکیل‌زاده',
                'phone' => $lawyer->phone,
                'profile_picture' => 'profiles/lawyer-main.jpg'
            ]);

        $this->command->info('Main Lawyer and Profile created.');

        // ۳. ساخت مقالات و پست‌های وبلاگ توسط وکیل
        Post::factory()
            ->count(15)
            ->for($lawyer)
            ->published()
            ->create();

        Post::factory()
            ->count(3)
            ->for($lawyer)
            ->readyToPublish()
            ->create();

        $this->command->info('Posts created for the lawyer.');

        // ۴. ساخت چند کاربر عادی (متقاضی مشاوره)
        $users = User::factory()
            ->count(5)
            ->user()
            ->create();

        $this->command->info('Regular users created.');

        // ۵. شبیه‌سازی سؤالات و گفتگوها (چت/مکاتبات بین کاربران و وکیل)
        foreach ($users as $user) {
            // هر کاربر بین ۱ تا ۳ سؤال می‌پرسد
            $questionsCount = fake()->numberBetween(1, 3);

            for ($i = 0; $i < $questionsCount; $i++) {
                // وضعیت‌های مختلف برای سؤالات (منتظر پاسخ، پاسخ داده شده، رد شده)
                $status = fake()->randomElement(['waiting', 'answered', 'rejected']);

                $question = Question::factory()
                    ->for($user)
                    ->{$status}()
                    ->create();

                // پیام اول (پرسش اولیه کاربر)
                $userMessage = Message::factory()
                    ->for($question)
                    ->for($user, 'writer')
                    ->user()
                    ->create([
                        'body' => fake()->paragraph(2),
                    ]);

                // اگر سؤال پاسخ داده شده باشد، وکیل به آن پاسخ می‌دهد
                if ($status === 'answered') {
                    $lawyerReply = Message::factory()
                        ->for($question)
                        ->for($lawyer, 'writer')
                        ->lawyer()
                        ->replyTo($userMessage)
                        ->create([
                            'body' => fake()->paragraph(3),
                        ]);

                    // گاهی کاربر یک پیام پیگیری می‌فرستد و وکیل دوباره جواب می‌دهد
                    if (fake()->boolean(50)) {
                        $userFollowUp = Message::factory()
                            ->for($question)
                            ->for($user, 'writer')
                            ->user()
                            ->replyTo($lawyerReply)
                            ->create([
                                'body' => fake()->sentence(),
                            ]);

                        Message::factory()
                            ->for($question)
                            ->for($lawyer, 'writer')
                            ->lawyer()
                            ->replyTo($userFollowUp)
                            ->create([
                                'body' => fake()->sentence(),
                            ]);
                    }
                }
            }
        }

        $this->command->info('Questions and messages seeded successfully!');
    }
}
