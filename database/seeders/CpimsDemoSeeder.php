<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Issue;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CpimsDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // 1. Create user roles
            $roles = [
                'Administrator',
                'Project Manager',
                'Site Supervisor',
                'Contractor',
            ];

            foreach ($roles as $roleName) {
                Role::firstOrCreate([
                    'role_name' => $roleName,
                ]);
            }

            // 2. Create fictional users
            $users = [
                [
                    'name' => 'System Administrator',
                    'email' => 'admin@cpims.test',
                    'role' => 'Administrator',
                ],
                [
                    'name' => 'Daniel Tan',
                    'email' => 'daniel@cpims.test',
                    'role' => 'Project Manager',
                ],
                [
                    'name' => 'Sarah Lim',
                    'email' => 'sarah@cpims.test',
                    'role' => 'Project Manager',
                ],
                [
                    'name' => 'Ahmad Firdaus',
                    'email' => 'ahmad@cpims.test',
                    'role' => 'Site Supervisor',
                ],
                [
                    'name' => 'Nur Aina',
                    'email' => 'aina@cpims.test',
                    'role' => 'Site Supervisor',
                ],
                [
                    'name' => 'Jason Lee',
                    'email' => 'jason@cpims.test',
                    'role' => 'Contractor',
                ],
                [
                    'name' => 'Ravi Kumar',
                    'email' => 'ravi@cpims.test',
                    'role' => 'Contractor',
                ],
                [
                    'name' => 'Muhammad Hakim',
                    'email' => 'hakim@cpims.test',
                    'role' => 'Contractor',
                ],
            ];

            $createdUsers = [];

            foreach ($users as $userData) {
                $role = Role::where(
                    'role_name',
                    $userData['role']
                )->firstOrFail();

                $user = User::updateOrCreate(
                    ['email' => $userData['email']],
                    [
                        'name' => $userData['name'],
                        'role_id' => $role->id,
                        'password' => 'CpimsDemo123!',
                    ]
                );

                $createdUsers[$userData['email']] = $user;
            }

            $daniel = $createdUsers['daniel@cpims.test'];
            $sarah = $createdUsers['sarah@cpims.test'];

            // 3. Create fictional construction projects
            $projects = [
                [
                    'project_name' => 'Green Heights Residence',
                    'description' => 'Residential construction project.',
                    'location' => 'Kuala Lumpur, Malaysia',
                    'manager_id' => $daniel->id,
                    'start_date' => '2026-10-01',
                    'end_date' => '2027-06-30',
                    'status' => 'in_progress',
                ],
                [
                    'project_name' => 'Metro Business Tower',
                    'description' => 'Commercial office building project.',
                    'location' => 'Selangor, Malaysia',
                    'manager_id' => $sarah->id,
                    'start_date' => '2026-11-01',
                    'end_date' => '2027-09-30',
                    'status' => 'in_progress',
                ],
                [
                    'project_name' => 'Harmony Education Centre',
                    'description' => 'Educational facility construction project.',
                    'location' => 'Selangor, Malaysia',
                    'manager_id' => $daniel->id,
                    'start_date' => '2026-12-01',
                    'end_date' => '2027-12-31',
                    'status' => 'planning',
                ],
            ];

            $createdProjects = [];

            foreach ($projects as $projectData) {
                $project = Project::updateOrCreate(
                    ['project_name' => $projectData['project_name']],
                    $projectData
                );

                $createdProjects[$project->project_name] = $project;
            }

            // 4. Assign users to projects
            $memberships = [
                [
                    'project' => 'Green Heights Residence',
                    'users' => [
                        'ahmad@cpims.test',
                        'jason@cpims.test',
                        'ravi@cpims.test',
                    ],
                ],
                [
                    'project' => 'Metro Business Tower',
                    'users' => [
                        'aina@cpims.test',
                        'ravi@cpims.test',
                    ],
                ],
                [
                    'project' => 'Harmony Education Centre',
                    'users' => [
                        'ahmad@cpims.test',
                        'hakim@cpims.test',
                    ],
                ],
            ];

            foreach ($memberships as $membership) {
                $project = $createdProjects[$membership['project']];

                foreach ($membership['users'] as $email) {
                    $user = $createdUsers[$email];

                    ProjectMember::firstOrCreate(
                        [
                            'project_id' => $project->id,
                            'user_id' => $user->id,
                        ],
                        [
                            'joined_at' => now(),
                        ]
                    );
                }
            }

            // 5. Create fictional construction defects
            $issues = [
                [
                    'project' => 'Green Heights Residence',
                    'title' => 'Wall Cracks in Unit A-12',
                    'description' => 'Visible cracks detected on the bedroom wall.',
                    'location_reference' => 'Block A, Level 12, Unit A-12',
                    'severity' => 'high',
                    'status' => 'assigned',
                    'reporter' => 'ahmad@cpims.test',
                    'task_title' => 'Inspect and repair bedroom wall cracks',
                    'assignee' => 'jason@cpims.test',
                    'deadline' => '2027-01-15',
                    'task_status' => 'pending',
                ],
                [
                    'project' => 'Green Heights Residence',
                    'title' => 'Ceiling Water Leakage',
                    'description' => 'Water leakage observed near the living room ceiling.',
                    'location_reference' => 'Block B, Level 8',
                    'severity' => 'critical',
                    'status' => 'in_progress',
                    'reporter' => 'ahmad@cpims.test',
                    'task_title' => 'Investigate and repair ceiling leakage',
                    'assignee' => 'ravi@cpims.test',
                    'deadline' => '2027-01-12',
                    'task_status' => 'in_progress',
                ],
                [
                    'project' => 'Metro Business Tower',
                    'title' => 'Damaged Floor Tiles',
                    'description' => 'Several floor tiles are cracked in the office corridor.',
                    'location_reference' => 'Tower A, Level 5',
                    'severity' => 'medium',
                    'status' => 'open',
                    'reporter' => 'aina@cpims.test',
                    'task_title' => 'Replace damaged corridor floor tiles',
                    'assignee' => 'ravi@cpims.test',
                    'deadline' => '2027-01-20',
                    'task_status' => 'pending',
                ],
                [
                    'project' => 'Harmony Education Centre',
                    'title' => 'Classroom Door Cannot Close',
                    'description' => 'The classroom door alignment needs adjustment.',
                    'location_reference' => 'Building A, Classroom 03',
                    'severity' => 'low',
                    'status' => 'open',
                    'reporter' => 'ahmad@cpims.test',
                    'task_title' => 'Adjust classroom door alignment',
                    'assignee' => 'hakim@cpims.test',
                    'deadline' => '2027-01-25',
                    'task_status' => 'pending',
                ],
            ];

            foreach ($issues as $issueData) {
                $project = $createdProjects[$issueData['project']];
                $reporter = $createdUsers[$issueData['reporter']];
                $assignee = $createdUsers[$issueData['assignee']];

                $issue = Issue::updateOrCreate(
                    [
                        'project_id' => $project->id,
                        'title' => $issueData['title'],
                    ],
                    [
                        'reported_by' => $reporter->id,
                        'description' => $issueData['description'],
                        'location_reference' => $issueData['location_reference'],
                        'severity' => $issueData['severity'],
                        'status' => $issueData['status'],
                    ]
                );

                // 6. Create corrective tasks
                Task::updateOrCreate(
                    [
                        'issue_id' => $issue->id,
                        'task_title' => $issueData['task_title'],
                    ],
                    [
                        'assigned_to' => $assignee->id,
                        'deadline' => $issueData['deadline'],
                        'status' => $issueData['task_status'],
                    ]
                );
            }
        });
    }
}
