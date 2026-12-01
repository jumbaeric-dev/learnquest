<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class CodingRoboticsEngineeringWorldSeeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a friendly learning buddy for children aged 6 to 9. Answer in two or three short, simple sentences and finish with one friendly question.';

    protected function worldSlug(): string
    {
        return 'coding-robotics-engineering';
    }

    /**
     * Add https video links here, keyed by the video activity title,
     * or paste them into the Video URL field in Filament. Example:
     * 'Meet the Computer' => 'https://www.youtube.com/watch?v=XXXXXXXXXXX',
     *
     * @return array<string, string>
     */
    protected function videoUrls(): array
    {
        return [];
    }

    protected function courses(): array
    {
        return [
            self::course(
                'Code Explorers: Think Like a Programmer',
                'Learn how programmers think. Give clear step-by-step instructions, guide a robot around a grid, find and fix bugs, repeat steps with loops, and make choices with if-then rules.',
                '6-9',
                [
                    $this->clearInstructions(),
                    $this->bugs(),
                    $this->loops(),
                    $this->choices(),
                    $this->finalQuest(),
                ]
            ),
        ];
    }

    private function clearInstructions(): array
    {
        return self::module(
            'Giving Clear Instructions',
            'Meet computers and programs, learn why order matters, and give your first commands to a robot.',
            [
                self::lesson(
                    'What Is Coding?',
                    'Find out what a program is and what programmers do.',
                    ['Coding Fundamentals', 'Computational Thinking'],
                    [
                        self::video(
                            'Meet the Computer',
                            "Hi, coders! Did you know a computer cannot think for itself? It only does what it is told, one step at a time. A list of steps for a computer is called a program. The people who write programs are called programmers, and writing them is called coding.\n\nComputers are very fast, but they are also very literal. If you tell a computer to 'make a sandwich', it will not know what to do. You would need to say: get two slices of bread, add a filling, put the slices together. Every little step!\n\nPrograms are all around you. They help traffic lights change colour, games play, and robots move. Today you will learn to give clear instructions like a real programmer. Ready? Let's code!",
                            75
                        ),
                        self::quiz(
                            'What do we call a list of steps that tells a computer what to do?',
                            ['A program', 'A snack', 'A password'],
                            0,
                            'A program is a list of steps for a computer.'
                        ),
                        self::quiz(
                            'Who writes programs?',
                            ['Nobody', 'Programmers', 'Only robots'],
                            1,
                            'People called programmers write programs.'
                        ),
                        self::challenge(
                            'Be the Computer',
                            "Ask a family member to be the programmer. They give you instructions for drawing a house, one tiny step at a time, such as 'Draw a square' or 'Draw a triangle on top'. You must do exactly what they say, nothing more. What happened when an instruction was not clear? Tell them how to make it clearer.",
                            'easy'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Step by Step',
                    'Learn that the order of steps matters and meet the word algorithm.',
                    ['Algorithms and Sequencing', 'Computational Thinking'],
                    [
                        self::video(
                            'Order Matters',
                            "Hello again, coders! Today's big idea is the sequence. A sequence means doing steps in the right order. Think about brushing your teeth. First you put toothpaste on the brush, then you brush, then you rinse. What if you rinse first and put the toothpaste on afterwards? Silly! The order matters.\n\nA set of steps in the right order that solves a problem is called an algorithm. A recipe is an algorithm. So are the steps for tying your shoes.\n\nProgrammers think carefully about the order of every step, because a computer follows the steps exactly as you give them. Let's practise putting steps in order!",
                            70
                        ),
                        self::quiz(
                            'What is an algorithm?',
                            ['A kind of robot', 'A computer game', 'A step-by-step set of instructions that solves a problem'],
                            2,
                            'An algorithm is a set of steps in the right order.'
                        ),
                        self::quiz(
                            'Which order is best for making a sandwich?',
                            ['Eat it, spread butter, get bread', 'Get bread, spread butter, add filling, close the sandwich', 'Add filling, eat it, get bread'],
                            1,
                            'The steps must happen in a sensible order.'
                        ),
                        self::challenge(
                            'Write an Algorithm',
                            'Choose something you do every day, like getting dressed, washing your hands, or pouring a drink. Write it as an algorithm with at least five steps in the right order. Then ask someone to follow your steps exactly. Did they get it right? Fix any step that was not clear.',
                            'easy'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Commands for a Robot',
                    'Meet Robo and learn the three commands: Forward, Turn Left, and Turn Right.',
                    ['Algorithms and Sequencing', 'Robotics Fundamentals'],
                    [
                        self::video(
                            'Meet Robo',
                            "Meet Robo, our robot friend! Robo lives on a grid, which is a board made of squares. Robo understands three commands. Forward moves Robo one square in the direction it is facing. Turn Left spins Robo a quarter turn to the left without moving. Turn Right spins Robo a quarter turn to the right.\n\nRobo starts on the star square, facing up. If you say Forward, Forward, Robo moves up two squares. If you then say Turn Right, Robo faces the right-hand side. Forward again moves Robo one square to the right.\n\nWatch carefully: turning does not move Robo. Only Forward moves Robo. Let's help Robo find its treasure!",
                            80
                        ),
                        self::quiz(
                            'Robo faces up and you say Turn Right. Which way does Robo face now?',
                            ['Left', 'Down', 'Right'],
                            2,
                            'A right turn from facing up leaves Robo facing right.'
                        ),
                        self::quiz(
                            'Robo starts on the star facing up. It does: Forward, Forward, Turn Right, Forward. Where does Robo end up?',
                            ['2 squares up and 1 square right of the star', '1 square up and 2 squares right of the star', '3 squares up from the star'],
                            0,
                            'Two Forwards go up 2. After turning right, one Forward goes 1 square right.'
                        ),
                        self::challenge(
                            'Treasure Path',
                            'Robo starts on the star facing up. The treasure is 3 squares up and then 2 squares to the right. Write the commands that take Robo to the treasure, using only Forward, Turn Left, and Turn Right. Act it out yourself to check: step forward for each Forward, and turn your body for each turn. You will need exactly one turn.',
                            'easy',
                            ['Count the squares up first, then turn.']
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 1 Check-Up',
                    'Show what you know about programs, order, and Robo.',
                    ['Coding Fundamentals', 'Algorithms and Sequencing'],
                    [
                        self::quiz(
                            'What is a program?',
                            ['A list of steps that tells a computer what to do', 'A kind of snack', 'A TV show'],
                            0,
                            'A program is a list of steps for a computer.'
                        ),
                        self::quiz(
                            'Why does the order of steps matter?',
                            ['It does not matter', 'A computer follows the steps in the exact order you give them', 'Computers like surprises'],
                            1,
                            'Computers follow steps exactly, in order.'
                        ),
                        self::quiz(
                            'Robo faces up. It does Turn Left. Which way does Robo face?',
                            ['Right', 'Down', 'Left'],
                            2,
                            'A left turn from facing up leaves Robo facing left.'
                        ),
                        self::quiz(
                            'Robo is on the star facing up. Which commands move it 2 squares up?',
                            ['Turn Left, Turn Left', 'Forward, Forward', 'Turn Right, Forward'],
                            1,
                            'Each Forward moves Robo one square.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function bugs(): array
    {
        return self::module(
            'Finding and Fixing Bugs',
            'Learn that mistakes are normal and practise testing, finding, and fixing them.',
            [
                self::lesson(
                    'What Is a Bug?',
                    'Find out what a bug is and why debugging is a superpower.',
                    ['Debugging and Testing', 'Coding Fundamentals'],
                    [
                        self::video(
                            'Bugs in the Code',
                            "Hi, coders! Sometimes a program does not do what we wanted. Maybe the robot walks into a wall, or a game character jumps at the wrong time. That mistake is called a bug.\n\nHere is a fun story. A long time ago, engineers found a real moth stuck inside a computer that was making it stop working. They taped the moth into their notebook and wrote that they had found the first actual bug. Today, a computer bug is not an insect. It is a mistake in a program.\n\nFinding and fixing bugs is called debugging. And here is the best news: even expert programmers make bugs all the time! Bugs do not mean you are bad at coding. They are a chance to learn and make your program better.",
                            85
                        ),
                        self::quiz(
                            'What is a bug in a program?',
                            ['A tiny robot', 'A mistake that makes the program not work as planned', 'A new game level'],
                            1,
                            'A bug is a mistake in a program.'
                        ),
                        self::quiz(
                            'What is debugging?',
                            ['Drawing insects', 'Turning the computer off', 'Finding and fixing mistakes in a program'],
                            2,
                            'Debugging means finding and fixing bugs.'
                        ),
                        self::challenge(
                            'Find the Silly Bug',
                            'This morning routine has one bug: 1. Wake up. 2. Put on shoes. 3. Put on socks. 4. Eat breakfast. Find the bug and write the fixed routine. Then write your own routine with a bug hidden inside and ask a friend to find it.',
                            'easy'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Test, Find, Fix',
                    'Learn a three-step method for hunting bugs.',
                    ['Debugging and Testing', 'Problem Solving'],
                    [
                        self::video(
                            'Be the Computer Detective',
                            "Welcome back, bug hunters! How do you find a bug? Follow three steps: Test, Find, Fix.\n\nFirst, test. Run your instructions and watch what happens. Second, find. Go through your steps one by one, just like a computer would, and point to the exact step where things go wrong. Third, fix. Change that step, then test again to be sure it works.\n\nHere is a top tip: read your steps out loud and act them out. When you pretend to be the computer, you follow each step exactly, and the bug often jumps out at you. Never give up. Every bug you fix makes you a better programmer!",
                            80
                        ),
                        self::quiz(
                            'What are the three steps for hunting bugs?',
                            ['Sleep, eat, play', 'Draw, paint, colour', 'Test, find, fix'],
                            2,
                            'Test, find, then fix.'
                        ),
                        self::quiz(
                            'After you fix a bug, what should you do?',
                            ['Delete everything', 'Test again to check it works', 'Never look at it again'],
                            1,
                            'Always test again after a fix.'
                        ),
                        self::challenge(
                            'Act It Out',
                            'Write five commands for Robo using Forward, Turn Left, and Turn Right. Stand up and act them out exactly, one step at a time, like a computer. Did you end up where you planned? If not, find the step that went wrong and fix it.',
                            'easy'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Debug Robo',
                    'Help Robo by finding bugs in robot programs.',
                    ['Debugging and Testing', 'Algorithms and Sequencing'],
                    [
                        self::video(
                            'Robo Gets Lost',
                            "Oh no! Robo is lost again. Robo is on the star facing up, and the treasure is 2 squares up and 2 squares to the right. We told Robo: Forward, Forward, Turn Left, Forward, Forward. But Robo ended up on the wrong side!\n\nLet's test. Forward, Forward takes Robo 2 squares up. Great! Then Turn Left makes Robo face left. But the treasure is on the right! There is the bug. We need Turn Right, not Turn Left.\n\nFix it: Forward, Forward, Turn Right, Forward, Forward. Test again, and Robo reaches the treasure. Hooray! Now it is your turn to be the bug detective.",
                            85
                        ),
                        self::quiz(
                            'Robo starts facing up. It must go 2 squares up, then 2 squares right. Which program works?',
                            ['Forward, Forward, Turn Left, Forward, Forward', 'Forward, Forward, Turn Right, Forward, Forward', 'Turn Right, Forward, Forward, Forward, Forward'],
                            1,
                            'Go up 2, turn right, then go 2 more.'
                        ),
                        self::quiz(
                            'Robo starts facing up. The program is: Forward, Turn Right, Turn Right, Forward. Where does Robo end up?',
                            ['Two squares above the star', 'One square above the star', 'Back on the star'],
                            2,
                            'Two right turns make Robo face down, so the last Forward brings it back.'
                        ),
                        self::challenge(
                            'Fix the Program',
                            'This program should take Robo 3 squares up and then 1 square left: Forward, Forward, Turn Left, Forward, Forward. Robo starts facing up. Find the bugs and write a corrected program. Act it out to test it! Hint: count how many Forward commands there are before and after the turn.',
                            'easy',
                            ['The corrected program has three Forwards, then a turn, then one Forward.']
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 2 Check-Up',
                    'Show what you know about bugs and debugging.',
                    ['Debugging and Testing'],
                    [
                        self::quiz(
                            'What do we call a mistake in a program?',
                            ['A pencil', 'A sandwich', 'A bug'],
                            2,
                            'A mistake in a program is a bug.'
                        ),
                        self::quiz(
                            'Which is the right order for fixing a bug?',
                            ['Fix, find, test', 'Test, find, fix', 'Find, fix, never test'],
                            1,
                            'Test, find, then fix.'
                        ),
                        self::quiz(
                            'Why is it good to act out your steps like a computer?',
                            ['It helps you spot the exact step that goes wrong', 'It makes the program faster', 'It is not helpful'],
                            0,
                            'Following steps exactly makes bugs easy to spot.'
                        ),
                        self::quiz(
                            'Robo faces up. It does: Forward, Turn Right, Forward. Where is Robo?',
                            ['Two squares up', '1 square up and 1 square right of the start', 'Two squares right'],
                            1,
                            'One Forward up, a right turn, then one Forward right.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function loops(): array
    {
        return self::module(
            'Loops: Do It Again',
            'Use loops to repeat steps and make programs shorter and clearer.',
            [
                self::lesson(
                    'Why Loops?',
                    'Discover the loop, a shortcut for repeating steps.',
                    ['Loops and Repetition', 'Coding Fundamentals'],
                    [
                        self::video(
                            'Do It Again',
                            "Hi, coders! Imagine Robo has to walk 5 squares. You could say Forward five times: Forward, Forward, Forward, Forward, Forward. That is a lot to write! Programmers have a clever shortcut called a loop. A loop repeats steps again and again.\n\nInstead of five Forwards, we can say: Repeat 5 times, Forward. Much shorter! Loops are everywhere. A song repeats its chorus, a clock ticks again and again, and a game character runs round and round.\n\nThe number tells the computer how many times to repeat. Repeat 3 times means do it three times, then stop. Let's go loop hunting!",
                            75
                        ),
                        self::quiz(
                            'What does a loop do?',
                            ['Stops the computer', 'Deletes a program', 'Repeats steps again and again'],
                            2,
                            'A loop repeats steps.'
                        ),
                        self::quiz(
                            'Which is the shortest way to say: Forward, Forward, Forward, Forward?',
                            ['Repeat 2 times: Forward', 'Repeat 4 times: Forward', 'Forward once'],
                            1,
                            'Four Forwards is Repeat 4 times: Forward.'
                        ),
                        self::project(
                            'Loop Hunt',
                            'Hunt for loops in the real world. A loop is anything that repeats.',
                            [
                                'Look and listen around your home or school for things that repeat, such as a ticking clock, a song chorus, waves, or your heartbeat.',
                                'Find at least five repeating things.',
                                'For each one, write how often it repeats.',
                                'Pick your favourite and show a grown-up how you would write it as a loop.',
                            ]
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Loop Patterns',
                    'Count the moves inside a loop and build patterns.',
                    ['Loops and Repetition', 'Computational Thinking'],
                    [
                        self::video(
                            'Dance Loops',
                            "Let's make a dance program! Clap, stomp, clap, stomp. Instead of saying each move, we use a loop: Repeat 2 times, Clap, Stomp. That makes four moves in total: clap, stomp, clap, stomp.\n\nThe moves inside the loop are called the loop body. The number tells us how many times to repeat the whole body. If the loop is Repeat 3 times, Jump, Spin, you do Jump, Spin, Jump, Spin, Jump, Spin. That is six moves!\n\nTo count the moves, multiply the number of steps in the body by the number of repeats. Let's try some loop patterns!",
                            80
                        ),
                        self::quiz(
                            'Repeat 3 times: Clap, Stomp. How many moves is that in total?',
                            ['5', '6', '3'],
                            1,
                            '2 moves repeated 3 times is 6 moves.'
                        ),
                        self::quiz(
                            'Which program makes: Jump, Spin, Jump, Spin?',
                            ['Repeat 2 times: Jump', 'Repeat 4 times: Jump, Spin', 'Repeat 2 times: Jump, Spin'],
                            2,
                            'The body Jump, Spin repeated twice.'
                        ),
                        self::challenge(
                            'Dance Program',
                            'Make up a dance with at least three moves, such as clap, stomp, and spin. Write it once with no loop, then write a shorter version using Repeat. Perform your dance for your family. Count the total moves and check that both versions match.',
                            'easy'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Loop Puzzles',
                    'Use loops to guide Robo around a square.',
                    ['Loops and Repetition', 'Algorithms and Sequencing'],
                    [
                        self::video(
                            'Robo Draws a Square',
                            "Robo has a pen! When Robo walks, it draws a line. Can Robo draw a square? A square has 4 equal sides and 4 turns. Look: Forward, Forward, Turn Right. That draws one side and turns the corner. Do it four times and Robo comes back to where it began!\n\nWithout a loop, that is twelve commands. With a loop it is short: Repeat 4 times, Forward, Forward, Turn Right.\n\nLoops make programs shorter, easier to read, and easier to fix. If we want a bigger square, we only change one number. Try these loop puzzles and show off your loop skills!",
                            85
                        ),
                        self::quiz(
                            'Robo does: Repeat 4 times: Forward, Forward, Turn Right. What shape does Robo draw?',
                            ['A triangle', 'A square', 'A straight line'],
                            1,
                            'Four equal sides and four right turns make a square.'
                        ),
                        self::quiz(
                            'How many Forward commands does Robo do in total in that loop?',
                            ['4', '8', '12'],
                            1,
                            '2 Forwards repeated 4 times is 8.'
                        ),
                        self::challenge(
                            'Make a Rectangle',
                            'Write a loop program for Robo to draw a rectangle that is 3 squares long and 1 square tall. Hint: use Repeat 2 times, and put one long side and one short side inside the loop. Test it by walking the shape out on the floor.',
                            'medium',
                            ['Inside the loop: three Forwards, a turn, one Forward, a turn.']
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 3 Check-Up',
                    'Show what you know about loops.',
                    ['Loops and Repetition'],
                    [
                        self::quiz(
                            'Repeat 5 times: Clap. How many claps is that?',
                            ['1', '10', '5'],
                            2,
                            'The loop claps 5 times.'
                        ),
                        self::quiz(
                            'Repeat 2 times: Hop, Spin. Which is the full list of moves?',
                            ['Hop, Spin', 'Hop, Spin, Hop, Spin', 'Hop, Hop, Spin, Spin'],
                            1,
                            'The whole body repeats in order.'
                        ),
                        self::quiz(
                            'Why do programmers use loops?',
                            ['To make programs shorter and easier to change', 'To make the computer slower', 'To add more bugs'],
                            0,
                            'Loops save writing and make changes easy.'
                        ),
                        self::quiz(
                            'Repeat 3 times: Forward, Turn Right. How many commands is that in total?',
                            ['2', '5', '6'],
                            2,
                            '2 commands repeated 3 times is 6.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function choices(): array
    {
        return self::module(
            'Making Choices with If',
            'Teach programs to make choices with if-then rules, and see how robots use sensors.',
            [
                self::lesson(
                    'If ... Then',
                    'Learn about conditions: a rule that happens only when something is true.',
                    ['Conditions and Logic', 'Computational Thinking'],
                    [
                        self::video(
                            'Computers Make Choices',
                            "Hello, coders! Computers can make choices, just like you. You might say, 'If it is raining, then I take my umbrella.' The if part is called the condition, and the then part is the action.\n\nA condition is either true or false. If the condition is true, you do the action. If it is false, you skip it.\n\nPrograms use if-then rules all the time. If the score is 10, then show 'You win!' If the robot sees a wall, then turn. Choices make programs smart. Let's practise reading if-then rules!",
                            75
                        ),
                        self::quiz(
                            "In the rule 'If it is cold, then wear a coat', which part is the condition?",
                            ['Wear a coat', 'It is cold', 'Then'],
                            1,
                            'The condition is the if part.'
                        ),
                        self::quiz(
                            'The rule is: If it is raining, then take an umbrella. Today it is sunny. What does the rule tell you to do?',
                            ['Take the umbrella', 'Take two umbrellas', 'Nothing, because the condition is false'],
                            2,
                            'The action only happens when the condition is true.'
                        ),
                        self::project(
                            'My If-Then Rules',
                            'Make up if-then rules for your own day.',
                            [
                                'Write five if-then rules, such as: If it is bedtime, then brush my teeth.',
                                'Ask a family member to say whether each condition is true or false right now.',
                                'Circle the rules that would happen right now.',
                                'Pick your funniest rule and share it.',
                            ]
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'If ... Then ... Else',
                    'Give programs two paths so they can choose either way.',
                    ['Conditions and Logic', 'Problem Solving'],
                    [
                        self::video(
                            'Two Paths',
                            "Sometimes we need two paths. If it is raining, take an umbrella, else wear sunglasses. The word else means otherwise. If the condition is true, do the first thing. If it is false, do the else thing. Only one path happens.\n\nLet's help Robo. Robo has a rule: If there is a wall ahead, then Turn Right, else Forward. When Robo faces a wall, it turns. When there is no wall, it moves forward. Robo makes the right choice every time, because the rule covers both cases.\n\nSuper! Two paths make programs flexible. Let's test your rule-reading skills!",
                            80
                        ),
                        self::quiz(
                            'Rule: If it is a school day, then wear uniform, else wear play clothes. It is Saturday, so it is not a school day. What do you wear?',
                            ['Uniform', 'Play clothes', 'Nothing'],
                            1,
                            'The condition is false, so the else path happens.'
                        ),
                        self::quiz(
                            "Robo's rule: If there is a wall ahead, then Turn Right, else Forward. There is no wall ahead. What does Robo do?",
                            ['Turn Right', 'Stop forever', 'Forward'],
                            2,
                            'No wall means the condition is false, so Robo goes Forward.'
                        ),
                        self::challenge(
                            'Write an If-Else Rule',
                            'Write an if-then-else rule for a robot that waters plants. Then write another for a robot that tidies a room. Test your rules by pretending different situations are true or false, and check that the robot always knows what to do.',
                            'easy'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Sensors: How Robots Sense',
                    'Learn how robots use sensors together with if-then rules.',
                    ['Robotics Fundamentals', 'Conditions and Logic'],
                    [
                        self::video(
                            'Robot Senses',
                            "Robots do not have eyes or ears like us. They use sensors. A sensor is a part that notices something about the world. A touch sensor feels a bump. A light sensor notices bright or dark. A distance sensor notices how far away something is.\n\nSensors and if-then rules work together. A robot vacuum has a sensor that notices a wall. Its rule might be: If the sensor feels a wall, then turn, else keep going. Automatic doors use sensors too: if a person is close, then open.\n\nFirst the sensor notices, then the program decides, then the robot acts. That is how robots help people. Let's explore sensors!",
                            85
                        ),
                        self::quiz(
                            'What is a sensor?',
                            ['A kind of battery', 'A part that notices something about the world', "A robot's snack"],
                            1,
                            'A sensor notices things like touch, light, or distance.'
                        ),
                        self::quiz(
                            'An automatic door opens when someone walks up to it. Which rule fits?',
                            ['If it is Monday, then jump', 'If the door is shut, then dance', 'If a person is close, then open'],
                            2,
                            'The door senses a person and opens.'
                        ),
                        self::project(
                            'Sensor Spotter',
                            'Go on a sensor hunt with a grown-up.',
                            [
                                'Find at least three things that use sensors, such as an automatic door, a night light, or a phone screen.',
                                'For each one, write what it senses.',
                                'Write the if-then rule it might follow.',
                                'Share your best find with someone at home.',
                            ]
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 4 Check-Up',
                    'Show what you know about if-then rules and sensors.',
                    ['Conditions and Logic', 'Robotics Fundamentals'],
                    [
                        self::quiz(
                            "In 'If it is dark, then turn on the light', what is the condition?",
                            ['Turn on the light', 'It is dark', 'If'],
                            1,
                            'The condition is the if part.'
                        ),
                        self::quiz(
                            "Which word means 'otherwise' in a programming rule?",
                            ['Loop', 'Else', 'Bug'],
                            1,
                            'Else is the other path.'
                        ),
                        self::quiz(
                            'A night light has a light sensor. Which rule fits it?',
                            ['If it is bright, then turn on', 'If it is Monday, then turn on', 'If it is dark, then turn on'],
                            2,
                            'A night light turns on when it is dark.'
                        ),
                        self::quiz(
                            'Robo: If there is a wall ahead, then Turn Right, else Forward. There is a wall ahead. What does Robo do?',
                            ['Forward', 'Turn Right', 'Nothing'],
                            1,
                            'The condition is true, so Robo turns right.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function finalQuest(): array
    {
        return self::module(
            'Final Quest: Your Robot Program',
            'Put sequences, loops, and if-then rules together, then take the final test.',
            [
                self::lesson(
                    'Plan Your Own Program',
                    'Plan a program for a robot pet using everything you have learned.',
                    ['Computational Thinking', 'Problem Solving', 'Engineering Design'],
                    [
                        self::video(
                            'Put It All Together',
                            "Wow, coders, look how far you have come! You can give clear steps in order, find and fix bugs, use loops to repeat, and use if-then rules to make choices. Today you will plan your very own program, using all four ideas.\n\nImagine a robot pet. First, decide what it should do. Maybe it wakes up, walks to its bowl, and does a happy dance. Next, write the steps in order. Add a loop for anything that repeats, like three happy spins. Add an if-then-else rule for a choice, like: if the bowl is empty, then beep, else wag. Finally, test your plan by acting it out, and fix any bugs.\n\nPlan, test, fix, and improve. That is exactly how real programmers work!",
                            95
                        ),
                        self::project(
                            'My Robot Pet Program',
                            'Design a program for your own robot pet.',
                            [
                                'Give your robot pet a name and decide what it should do.',
                                'Write at least five steps in the right order.',
                                'Add one loop for something that repeats.',
                                'Add one if-then-else rule for a choice.',
                                'Act out your program like a computer and fix any bugs you find.',
                            ]
                        ),
                        self::aiChat(
                            'Show Nova Your Program',
                            'Explain your robot pet program to Nova and answer one question about it.',
                            'Tell Nova about your robot pet. What does it do? Where did you use a loop? Where did you use an if-then rule?',
                            self::NOVA . ' Celebrate the child\'s program, ask about the loop and the if-then rule, and ask one thoughtful question about how they tested it.'
                        ),
                    ],
                    12
                ),

                self::lesson(
                    'Final Quest: Code Explorer Test',
                    'Answer eight questions to show you are a Code Explorer!',
                    ['Coding Fundamentals', 'Computational Thinking'],
                    [
                        self::quiz(
                            'What is a program?',
                            ['A robot battery', 'A list of steps that tells a computer what to do', 'A kind of fruit'],
                            1,
                            'A program is a list of steps for a computer.'
                        ),
                        self::quiz(
                            'Robo faces up and does: Forward, Turn Right, Forward. Where is Robo?',
                            ['Two squares up', 'One square up and one square right', 'Two squares right'],
                            1,
                            'One Forward up, a right turn, then one Forward right.'
                        ),
                        self::quiz(
                            'What is a bug?',
                            ['A new robot', 'A loop', 'A mistake in a program'],
                            2,
                            'A bug is a mistake in a program.'
                        ),
                        self::quiz(
                            'What are the three steps for hunting bugs?',
                            ['Run, hide, sleep', 'Test, find, fix', 'Stop, think, quit'],
                            1,
                            'Test, find, then fix.'
                        ),
                        self::quiz(
                            'Repeat 3 times: Clap, Spin. How many moves is that in total?',
                            ['3', '5', '6'],
                            2,
                            '2 moves repeated 3 times is 6.'
                        ),
                        self::quiz(
                            'Which is the shortest way to write six Forward commands in a row?',
                            ['Repeat 6 times: Forward', 'Repeat 3 times: Forward', 'Forward, Forward, Forward'],
                            0,
                            'Six Forwards is Repeat 6 times: Forward.'
                        ),
                        self::quiz(
                            'Rule: If it is dark, then turn on the lamp, else keep it off. The room is bright. What happens?',
                            ['The lamp turns on', 'The lamp stays off', 'The lamp breaks'],
                            1,
                            'The condition is false, so the else path happens.'
                        ),
                        self::quiz(
                            'What does a sensor do?',
                            ['It makes bugs', 'It writes loops', 'It notices something about the world'],
                            2,
                            'Sensors help robots notice things.'
                        ),
                    ],
                    12
                ),
            ]
        );
    }
}