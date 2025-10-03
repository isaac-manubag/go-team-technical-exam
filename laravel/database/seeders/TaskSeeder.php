<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $taskStatements = [
            'Call candidate about software engineer position',
            'Schedule interview with hiring manager',
            'Review resumes for marketing role',
            'Follow up with candidate from yesterday',
            'Post job opening on LinkedIn',
            'Conduct phone screening for designer position',
            'Send offer letter to selected candidate',
            'Update job descriptions on careers page',
            'Coordinate panel interview for senior role',
            'Check references for finalist candidate',
            'Attend weekly team standup meeting',
            'Prepare interview questions for new role',
            'Send rejection emails to applicants',
            'Update candidate tracking spreadsheet',
            'Schedule lunch meeting with department head',
            'Review salary benchmarks for open positions',
            'Coordinate with HR on onboarding process',
            'Follow up with candidates who ghosted',
            'Post job ad on Indeed and Glassdoor',
            'Screen applications received this week',
            'Schedule second round interviews',
            'Prepare offer package for candidate',
            'Update hiring pipeline report',
            'Call recruiter agency about contract role',
            'Review and approve job posting budget',
            'Conduct exit interview follow-up',
            'Organize recruitment event for next month',
            'Update employee referral program details',
            'Review diversity hiring metrics',
            'Schedule coffee chat with new hire',
            'Prepare presentation for leadership team',
            'Update ATS with latest candidate notes',
            'Coordinate background check process',
            'Send thank you email to interview panel',
            'Review candidate feedback from interviews',
            'Update job requirements with team lead',
            'Schedule campus recruitment visit',
            'Prepare quarterly hiring forecast',
            'Follow up on pending offer acceptance',
            'Review and update interview scorecards',
            'Contact candidates for scheduling conflicts',
            'Update internal recruitment handbook',
            'Attend HR policy training session',
            'Review contractor conversion requests',
            'Prepare sourcing strategy for hard-to-fill role',
            'Schedule team building activity',
            'Review recruitment marketing materials',
            'Update employee testimonials on website',
            'Coordinate with IT for new hire setup',
            'Prepare monthly recruitment metrics report',
        ];

        $users = User::all();

        // Distribute tasks among users with no overlap (25 tasks per user)
        $tasksPerUser = 25;
        $taskIndex = 0;

        foreach ($users as $user) {
            // Generate dates with 3-4 tasks per day
            $dates = [];
            $tasksPerDay = rand(3, 4);
            $currentDaysBack = rand(1, 30);

            for ($i = 0; $i < $tasksPerUser; $i++) {
                $dates[] = now()->subDays($currentDaysBack);

                // Move to next day after every 3-4 tasks
                if (($i + 1) % $tasksPerDay === 0) {
                    $currentDaysBack += rand(1, 3);
                    $tasksPerDay = rand(3, 4);
                }
            }

            for ($i = 0; $i < $tasksPerUser; $i++) {
                if ($taskIndex >= count($taskStatements)) {
                    break;
                }

                Task::create([
                    'user_id' => $user->id,
                    'statement' => $taskStatements[$taskIndex],
                    'is_completed' => fake()->boolean(30),
                    'task_date' => $dates[$i],
                    'sort_order' => $i,
                ]);

                $taskIndex++;
            }
        }
    }
}
