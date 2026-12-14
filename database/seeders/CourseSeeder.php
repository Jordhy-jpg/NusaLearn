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
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $demoUser = User::firstOrCreate(
            ['email' => 'student@nusalearn.test'],
            [
                'name' => 'Demo Student',
                'password' => 'password',
                'role' => UserRole::Learner,
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@nusalearn.test'],
            ['name' => 'Demo Admin', 'password' => 'password', 'role' => UserRole::Admin]
        );

        $courses = [
            [
                'slug' => 'linear-equations-everyday-problems',
                'title' => 'Linear Equations & Everyday Problem Solving',
                'description' => 'Model everyday situations with linear equations, using Indonesian shopping and travel examples.',
                'subject' => CourseSubject::Mathematics,
                'level' => CourseLevel::JuniorHigh,
                'materials' => [
                    [
                        'slug' => 'variables-and-expressions', 'title' => 'Variables & Expressions',
                        'description' => 'Use variables to represent unknown quantities.',
                        'learning_objectives' => ['Represent unknown values with variables.', 'Evaluate simple algebraic expressions.'], 'order' => 1,
                        'steps' => [
                            ['type' => StepType::Content, 'title' => 'A Letter for the Unknown', 'order' => 1, 'body' => 'A variable such as x stands for a number we do not know yet. If one notebook costs x rupiah, three notebooks cost 3x rupiah.'],
                            ['type' => StepType::MultipleChoice, 'title' => 'Write an Expression', 'order' => 2, 'question_prompt' => 'If one snack costs x rupiah, what is the cost of four snacks?', 'options' => ['x + 4', '4x', 'x / 4', '4 - x'], 'correct_option_index' => 1, 'explanation' => 'Four equal costs of x add to 4x.'],
                            ['type' => StepType::Content, 'title' => 'Substitute a Value', 'order' => 3, 'body' => 'When x = 2, the expression 3x means 3 × 2, which equals 6. Replace the variable with its value before calculating.'],
                            ['type' => StepType::MultipleChoice, 'title' => 'Evaluate an Expression', 'order' => 4, 'question_prompt' => 'If x = 5, what is 2x + 1?', 'options' => ['7', '10', '11', '12'], 'correct_option_index' => 2, 'explanation' => 'Substitute 5 for x: 2 × 5 + 1 = 11.'],
                        ],
                    ],
                    [
                        'slug' => 'solving-linear-equations', 'title' => 'Solving Linear Equations',
                        'description' => 'Find unknown values by keeping both sides of an equation balanced.',
                        'learning_objectives' => ['Solve one-step linear equations.', 'Check solutions by substitution.'], 'order' => 2,
                        'steps' => [
                            ['type' => StepType::Content, 'title' => 'Keep Both Sides Balanced', 'order' => 1, 'body' => 'An equation is like a balanced scale. Whatever operation you apply to one side, apply to the other side too.', 'video_url' => 'https://www.youtube.com/watch?v=jWpiMu5LNdg'],
                            ['type' => StepType::MultipleChoice, 'title' => 'Solve for x', 'order' => 2, 'question_prompt' => 'Solve x + 7 = 15.', 'options' => ['6', '7', '8', '22'], 'correct_option_index' => 2, 'explanation' => 'Subtract 7 from both sides. x = 15 − 7 = 8.'],
                            ['type' => StepType::Content, 'title' => 'Undo Multiplication', 'order' => 3, 'body' => 'For 3x = 18, divide both sides by 3 to isolate x. This gives x = 6.'],
                            ['type' => StepType::MultipleChoice, 'title' => 'Check the Solution', 'order' => 4, 'question_prompt' => 'If 3x = 18, what value of x makes the equation true?', 'options' => ['5', '6', '15', '21'], 'correct_option_index' => 1, 'explanation' => '3 × 6 = 18, so x = 6.'],
                        ],
                    ],
                    [
                        'slug' => 'equations-in-daily-life', 'title' => 'Equations in Daily Life',
                        'description' => 'Translate simple shopping and transport situations into equations.',
                        'learning_objectives' => ['Model a real situation with an equation.', 'Interpret the solution in context.'], 'order' => 3,
                        'steps' => [
                            ['type' => StepType::Content, 'title' => 'Model a Purchase', 'order' => 1, 'body' => 'Two identical books and a 5,000-rupiah pen cost 25,000 rupiah. If b is the price of one book, write 2b + 5,000 = 25,000.'],
                            ['type' => StepType::MultipleChoice, 'title' => 'Find the Book Price', 'order' => 2, 'question_prompt' => 'Using 2b + 5,000 = 25,000, what is one book’s price?', 'options' => ['5,000 rupiah', '10,000 rupiah', '12,500 rupiah', '20,000 rupiah'], 'correct_option_index' => 1, 'explanation' => 'Subtract 5,000, then divide 20,000 by 2. Each book costs 10,000 rupiah.'],
                            ['type' => StepType::Content, 'title' => 'Represent a Fare', 'order' => 3, 'body' => 'A ride may have a fixed starting fee plus a cost per kilometre. An equation can represent the total fare and help estimate a trip cost.'],
                            ['type' => StepType::MultipleChoice, 'title' => 'Travel Cost Review', 'order' => 4, 'question_prompt' => 'A ride costs 4,000 rupiah plus 2,000 rupiah per kilometre. What is the cost for 3 km?', 'options' => ['6,000 rupiah', '8,000 rupiah', '10,000 rupiah', '12,000 rupiah'], 'correct_option_index' => 2, 'explanation' => 'The total is 4,000 + 2,000 × 3 = 10,000 rupiah.'],
                        ],
                    ],
                ],
            ],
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
            [
                'slug' => 'ecosystems-energy-flow', 'title' => 'Ecosystems & Energy Flow in Indonesia',
                'description' => 'Explore Indonesian ecosystems, food chains, and the flow of energy through living communities.',
                'subject' => CourseSubject::Science, 'level' => CourseLevel::JuniorHigh,
                'materials' => [
                    ['slug' => 'ecosystem-communities', 'title' => 'Ecosystem Communities', 'description' => 'Identify living and non-living parts of ecosystems.', 'learning_objectives' => ['Distinguish biotic and abiotic factors.', 'Describe interactions in an Indonesian ecosystem.'], 'order' => 1, 'steps' => [
                        ['type' => StepType::Content, 'title' => 'Living Together', 'order' => 1, 'body' => 'An ecosystem includes living things and their surroundings. In a mangrove forest, plants, crabs, birds, mud, water, and sunlight interact.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Biotic or Abiotic?', 'order' => 2, 'question_prompt' => 'Which is a biotic factor in a mangrove ecosystem?', 'options' => ['Sunlight', 'Mud', 'Crab', 'Salt water'], 'correct_option_index' => 2, 'explanation' => 'A crab is living, so it is biotic.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Review: Ecosystem', 'order' => 3, 'question_prompt' => 'What is an ecosystem?', 'options' => ['Only animals in a place', 'Living things interacting with their environment', 'A type of weather', 'A group of rocks'], 'correct_option_index' => 1, 'explanation' => 'An ecosystem includes organisms and the environment they interact with.'],
                        ['type' => StepType::Content, 'title' => 'Interactions in a Mangrove', 'order' => 4, 'body' => 'Mangrove roots shelter young fish and crabs. These animals can feed on smaller organisms, while birds may feed on crabs. Each population is connected to others.'],
                    ]],
                    ['slug' => 'food-chains-energy', 'title' => 'Food Chains & Energy', 'description' => 'Follow energy from producers through consumers.', 'learning_objectives' => ['Identify producers and consumers.', 'Trace energy through a food chain.'], 'order' => 2, 'steps' => [
                        ['type' => StepType::Content, 'title' => 'Where Energy Begins', 'order' => 1, 'body' => 'Plants capture sunlight and store energy as food. A food chain might be grass → grasshopper → frog → snake.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Find the Producer', 'order' => 2, 'question_prompt' => 'In grass → grasshopper → frog, which organism is the producer?', 'options' => ['Grass', 'Grasshopper', 'Frog', 'All three'], 'correct_option_index' => 0, 'explanation' => 'Grass makes its own food using sunlight.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Energy Flow Review', 'order' => 3, 'question_prompt' => 'What is the original energy source for most food chains?', 'options' => ['Soil', 'The Sun', 'Wind', 'Rain'], 'correct_option_index' => 1, 'explanation' => 'Most food-chain energy begins with sunlight.'],
                        ['type' => StepType::Content, 'title' => 'Energy Moves Along', 'order' => 4, 'body' => 'When a grasshopper eats a plant, some stored energy moves to the grasshopper. A frog may then get energy by eating the grasshopper.'],
                    ]],
                    ['slug' => 'ecosystem-balance', 'title' => 'Ecosystem Balance', 'description' => 'See how changes to one population can affect a food web.', 'learning_objectives' => ['Explain how populations depend on one another.', 'Predict an effect of change in a food web.'], 'order' => 3, 'steps' => [
                        ['type' => StepType::Content, 'title' => 'Connected Populations', 'order' => 1, 'body' => 'A food web connects many food chains. In a rice field, insects may eat plants, frogs may eat insects, and snakes may eat frogs.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Predict a Change', 'order' => 2, 'question_prompt' => 'If the number of frogs falls, what may happen to the insects they eat?', 'options' => ['Their number may rise', 'They all become plants', 'Their number must fall', 'Nothing can change'], 'correct_option_index' => 0, 'explanation' => 'With fewer frogs eating them, insect numbers may increase.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Review: Food Webs', 'order' => 3, 'question_prompt' => 'Why can a change in one population affect others?', 'options' => ['Populations interact in food webs', 'All organisms are identical', 'Energy disappears', 'Habitats never change'], 'correct_option_index' => 0, 'explanation' => 'Organisms depend on one another for food and other resources.'],
                        ['type' => StepType::Content, 'title' => 'Protecting Habitats', 'order' => 4, 'body' => 'Protecting habitats such as mangroves and forests helps preserve the many populations connected within their food webs.'],
                    ]],
                ],
            ],
            [
                'slug' => 'critical-reading-main-ideas', 'title' => 'Critical Reading & Finding Main Ideas',
                'description' => 'Build reading skills by identifying central ideas and supporting details in familiar contexts.',
                'subject' => CourseSubject::Reading, 'level' => CourseLevel::Elementary,
                'materials' => [
                    ['slug' => 'main-ideas-details', 'title' => 'Main Ideas & Details', 'description' => 'Find what a paragraph is mostly about and how details support it.', 'learning_objectives' => ['Identify a paragraph’s main idea.', 'Distinguish supporting details from the central idea.'], 'order' => 1, 'steps' => [
                        ['type' => StepType::Content, 'title' => 'What Is the Main Idea?', 'order' => 1, 'body' => 'The main idea tells what a text is mostly about. Supporting details explain or give examples of that idea.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Choose the Main Idea', 'order' => 2, 'question_prompt' => 'A paragraph says that mangroves protect coastlines, provide shelter for fish, and support crabs. What is its main idea?', 'options' => ['Crabs are small', 'Mangroves support coastal life', 'Fish live in water', 'Coastlines are sandy'], 'correct_option_index' => 1, 'explanation' => 'The details all support the broader idea that mangroves support coastal life.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Review: Supporting Detail', 'order' => 3, 'question_prompt' => 'Which sentence is most likely a supporting detail?', 'options' => ['A broad statement about the whole text', 'A fact that explains the main idea', 'The title only', 'An unrelated opinion'], 'correct_option_index' => 1, 'explanation' => 'Supporting details give facts or examples that explain the main idea.'],
                        ['type' => StepType::Content, 'title' => 'Put Details Together', 'order' => 4, 'body' => 'When several details describe the same topic, ask what they have in common. That shared point often expresses the main idea.'],
                    ]],
                    ['slug' => 'reading-with-evidence', 'title' => 'Reading with Evidence', 'description' => 'Use evidence in a passage to make careful conclusions.', 'learning_objectives' => ['Locate evidence in a text.', 'Use details to support an inference.'], 'order' => 2, 'steps' => [
                        ['type' => StepType::Content, 'title' => 'Evidence and Inference', 'order' => 1, 'body' => 'An inference is a reasonable conclusion based on clues in a text and what you already know. Point to evidence that supports it.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Use a Clue', 'order' => 2, 'question_prompt' => 'A passage says dark clouds gather and people open umbrellas. What can you infer?', 'options' => ['It may rain', 'It is lunchtime', 'The road is empty', 'The sun is setting'], 'correct_option_index' => 0, 'explanation' => 'Dark clouds and umbrellas are clues that rain may be coming.'],
                        ['type' => StepType::MultipleChoice, 'title' => 'Evidence Review', 'order' => 3, 'question_prompt' => 'What makes an inference strong?', 'options' => ['It is a guess without clues', 'It is supported by text evidence', 'It repeats the title', 'It ignores the passage'], 'correct_option_index' => 1, 'explanation' => 'A sound inference connects clues from the text to a reasonable conclusion.'],
                        ['type' => StepType::Content, 'title' => 'Cite the Clue', 'order' => 4, 'body' => 'When explaining an inference, point to the words or details that led you to it. Evidence lets another reader follow your reasoning.'],
                    ]],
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
                    'created_by' => $admin->id,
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
                            'video_url' => $stepData['video_url'] ?? null,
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
