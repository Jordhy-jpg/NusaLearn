<?php

namespace Database\Seeders;

use App\Enums\CourseLevel;
use App\Enums\CourseSubject;
use App\Enums\StepType;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoUser = User::firstOrCreate(
            ['email' => 'learner@nusalearn.test'],
            [
                'name' => 'Demo Learner',
                'password' => 'password',
                'role' => UserRole::Learner,
            ]
        );

        $courses = [
            [
                'slug' => 'addition-basics',
                'title' => 'Addition Basics',
                'description' => 'Build confidence combining single-digit and two-digit numbers using everyday Indonesian examples.',
                'subject' => CourseSubject::Mathematics,
                'level' => CourseLevel::Elementary,
                'materials' => [
                    [
                        'slug' => 'single-digit-addition',
                        'title' => 'Single-Digit Addition',
                        'description' => 'Learn how to combine small numbers quickly and accurately.',
                        'learning_objectives' => [
                            'Understand addition as combining two groups together.',
                            'Add single-digit numbers accurately.',
                        ],
                        'order' => 1,
                        'steps' => [
                            [
                                'type' => StepType::Content,
                                'title' => 'Combining Numbers',
                                'order' => 1,
                                'body' => <<<'MD'
Addition means putting two or more groups together to find the total.

Imagine buying snacks at a school canteen:
- You buy **4** *klepon* cakes first.
- Then you add **3** more *onde-onde*.

Counting all of them together gives **7** snacks: `4 + 3 = 7`.
MD,
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Quick Check: 4 + 3',
                                'order' => 2,
                                'question_prompt' => 'You have 4 pencils and your friend gives you 3 more. How many pencils do you have in total?',
                                'options' => ['5', '6', '7', '8'],
                                'correct_option_index' => 2,
                                'explanation' => 'Starting from 4 and counting 3 steps forward gives 5, 6, 7. So 4 + 3 = 7.',
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Review: 6 + 5',
                                'order' => 3,
                                'question_prompt' => 'What is 6 + 5?',
                                'options' => ['10', '11', '12', '13'],
                                'correct_option_index' => 1,
                                'explanation' => '6 + 4 makes 10, and 1 more makes 11. So 6 + 5 = 11.',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'two-digit-addition',
                        'title' => 'Two-Digit Addition',
                        'description' => 'Add tens and ones cleanly, including carrying over when ones add up to 10 or more.',
                        'learning_objectives' => [
                            'Separate two-digit numbers into tens and ones.',
                            'Carry a ten when the ones column reaches 10 or more.',
                        ],
                        'order' => 2,
                        'steps' => [
                            [
                                'type' => StepType::Content,
                                'title' => 'Adding Tens and Ones',
                                'order' => 1,
                                'body' => <<<'MD'
To add two-digit numbers, add the **ones** first, then the **tens**.

For example, `27 + 15`:
1. Add the ones: `7 + 5 = 12` (write **2**, carry **1 ten**).
2. Add the tens: `2 + 1 + 1 = 4` tens.

Together, `27 + 15 = 42`.
MD,
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Quick Check: 14 + 12',
                                'order' => 2,
                                'question_prompt' => 'What is 14 + 12?',
                                'options' => ['24', '26', '28', '36'],
                                'correct_option_index' => 1,
                                'explanation' => 'Ones: 4 + 2 = 6. Tens: 1 + 1 = 2. Together that makes 26.',
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Review: 27 + 15',
                                'order' => 3,
                                'question_prompt' => 'What is 27 + 15?',
                                'options' => ['32', '41', '42', '43'],
                                'correct_option_index' => 2,
                                'explanation' => '7 + 5 = 12, so keep 2 in the ones place and carry 1 ten: 20 + 10 + 10 + 2 = 42.',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'subtraction-basics',
                'title' => 'Subtraction Basics',
                'description' => 'Practice taking away numbers and regrouping across tens step by step.',
                'subject' => CourseSubject::Mathematics,
                'level' => CourseLevel::Elementary,
                'materials' => [
                    [
                        'slug' => 'taking-away-numbers',
                        'title' => 'Taking Away Numbers',
                        'description' => 'See how subtraction finds what remains or the difference between two numbers.',
                        'learning_objectives' => [
                            'Understand subtraction as taking away from a group.',
                            'Solve basic subtraction facts mentally.',
                        ],
                        'order' => 1,
                        'steps' => [
                            [
                                'type' => StepType::Content,
                                'title' => 'What Subtraction Means',
                                'order' => 1,
                                'body' => <<<'MD'
Subtraction tells us how many are left when we take part of a group away.

If a basket holds **9** mangoes and you share **4** with neighbors, you count back 4 from 9 to find **5** mangoes left: `9 - 4 = 5`.
MD,
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Quick Check: 9 - 4',
                                'order' => 2,
                                'question_prompt' => 'There are 9 mangoes in a basket and 4 are eaten. How many remain?',
                                'options' => ['3', '4', '5', '6'],
                                'correct_option_index' => 2,
                                'explanation' => 'Since 5 + 4 = 9, taking 4 away from 9 leaves 5.',
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Review: 12 - 7',
                                'order' => 3,
                                'question_prompt' => 'What is 12 - 7?',
                                'options' => ['4', '5', '6', '7'],
                                'correct_option_index' => 1,
                                'explanation' => 'From 7 up to 10 is 3, and 2 more reaches 12. 3 + 2 = 5.',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'borrowing-across-tens',
                        'title' => 'Borrowing Across Tens',
                        'description' => 'Learn how to regroup 1 ten into 10 ones when subtracting larger numbers.',
                        'learning_objectives' => [
                            'Recognize when regrouping is needed in the ones column.',
                            'Subtract two-digit numbers using borrowing.',
                        ],
                        'order' => 2,
                        'steps' => [
                            [
                                'type' => StepType::Content,
                                'title' => 'Regrouping Tens into Ones',
                                'order' => 1,
                                'body' => <<<'MD'
When the top ones digit is smaller than the bottom ones digit, borrow **1 ten** (= 10 ones).

For `32 - 15`:
1. `2` is smaller than `5`, so borrow 1 ten from `3` tens -> `2` tens and `12` ones.
2. Subtract ones: `12 - 5 = 7`.
3. Subtract tens: `2 - 1 = 1`.

Result: `32 - 15 = 17`.
MD,
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Quick Check: 32 - 15',
                                'order' => 2,
                                'question_prompt' => 'What is 32 - 15?',
                                'options' => ['15', '17', '23', '27'],
                                'correct_option_index' => 1,
                                'explanation' => 'Regroup 32 as 2 tens and 12 ones. Then 12 - 5 = 7 and 2 - 1 = 1, giving 17.',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'multiplication-essentials',
                'title' => 'Multiplication Essentials',
                'description' => 'Discover multiplication as fast repeated addition and master multiplying by 10.',
                'subject' => CourseSubject::Mathematics,
                'level' => CourseLevel::Elementary,
                'materials' => [
                    [
                        'slug' => 'repeated-addition',
                        'title' => 'Repeated Addition',
                        'description' => 'Connect equal groups to multiplication notation.',
                        'learning_objectives' => [
                            'Represent equal groups as multiplication.',
                            'Compute simple products using repeated addition.',
                        ],
                        'order' => 1,
                        'steps' => [
                            [
                                'type' => StepType::Content,
                                'title' => 'Groups of Equal Size',
                                'order' => 1,
                                'body' => <<<'MD'
Multiplication is a shortcut for adding the same number over and over.

If there are **3** plates with **4** *lumpia* on each plate:
`4 + 4 + 4 = 12`

We write this as `3 x 4 = 12`.
MD,
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Quick Check: 3 x 4',
                                'order' => 2,
                                'question_prompt' => 'What is 3 x 4?',
                                'options' => ['7', '10', '12', '16'],
                                'correct_option_index' => 2,
                                'explanation' => '3 groups of 4 is 4 + 4 + 4 = 12.',
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Review: 5 x 6',
                                'order' => 3,
                                'question_prompt' => 'What is 5 x 6?',
                                'options' => ['25', '30', '35', '56'],
                                'correct_option_index' => 1,
                                'explanation' => 'Counting by 5 six times gives 5, 10, 15, 20, 25, 30.',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'times-tables-in-action',
                        'title' => 'Times Tables in Action',
                        'description' => 'Use the base-10 pattern to multiply any whole number by 10 instantly.',
                        'learning_objectives' => [
                            'Apply the place-value shift when multiplying by 10.',
                            'Solve real-world problems involving groups of 10.',
                        ],
                        'order' => 2,
                        'steps' => [
                            [
                                'type' => StepType::Content,
                                'title' => 'Multiplying by 10',
                                'order' => 1,
                                'body' => <<<'MD'
When you multiply a whole number by **10**, every digit shifts one place to the left, placing a `0` in the ones place.

For example:
- `4 x 10 = 40`
- `7 x 10 = 70`
MD,
                            ],
                            [
                                'type' => StepType::MultipleChoice,
                                'title' => 'Quick Check: 7 x 10',
                                'order' => 2,
                                'question_prompt' => 'A box holds 10 notebooks. How many notebooks are in 7 boxes?',
                                'options' => ['17', '70', '77', '700'],
                                'correct_option_index' => 1,
                                'explanation' => '7 groups of 10 equals 70.',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            $course = Course::updateOrCreate(
                ['slug' => $courseData['slug']],
                [
                    'title' => $courseData['title'],
                    'description' => $courseData['description'],
                    'subject' => $courseData['subject'],
                    'level' => $courseData['level'],
                    'is_published' => true,
                    'created_by' => $demoUser->id,
                ]
            );

            foreach ($courseData['materials'] as $materialData) {
                $material = LearningMaterial::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'slug' => $materialData['slug'],
                    ],
                    [
                        'title' => $materialData['title'],
                        'description' => $materialData['description'],
                        'learning_objectives' => $materialData['learning_objectives'],
                        'order' => $materialData['order'],
                    ]
                );

                foreach ($materialData['steps'] as $stepData) {
                    Step::updateOrCreate(
                        [
                            'learning_material_id' => $material->id,
                            'order' => $stepData['order'],
                        ],
                        [
                            'type' => $stepData['type'],
                            'title' => $stepData['title'],
                            'body' => $stepData['body'] ?? null,
                            'question_prompt' => $stepData['question_prompt'] ?? null,
                            'options' => $stepData['options'] ?? null,
                            'correct_option_index' => $stepData['correct_option_index'] ?? null,
                            'explanation' => $stepData['explanation'] ?? null,
                        ]
                    );
                }
            }
        }
    }
}
