<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class CodingRoboticsEngineeringAges3To5Seeder extends WorldContentSeeder
{
    protected function worldSlug(): string
    {
        return 'coding-robotics-engineering';
    }

    /**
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
                'Little Coders: Robot Friends',
                'Play-based first steps in coding for ages 3 to 5, best enjoyed with a grown-up. Children follow steps, move like robots, fix silly mistakes, and repeat actions in games and dances.',
                '3-5',
                [$this->followTheSteps(), $this->robotMoves(), $this->fixAndRepeat(), $this->showWhatYouKnow()]
            ),
        ];
    }

    private function followTheSteps(): array
    {
        return self::module('Follow the Steps', 'Meet robots, listen carefully, and put steps in order.', [
            self::lesson('Meet a Robot Friend', 'Learn that robots follow instructions.', ['Robotics Fundamentals', 'Coding Fundamentals'], [
                self::video('Hello, Robot!', "Hello, little coder! Robots are machines that follow instructions. A robot cannot guess what you want. It waits for you to tell it what to do, one step at a time. When we give clear steps, the robot can help. Let's pretend to be robots today. Can you say beep boop?", 45),
                self::quiz('Who tells a robot what to do?', ['🤖 The robot decides alone', '🧑 A person gives the steps', '🌙 The moon'], 1, 'People give robots their steps.'),
                self::quiz('Which one is a robot?', ['🍎', '🧸', '🤖'], 2, 'The robot is the machine that follows steps.'),
                self::project('Be a Robot', 'Play a robot game with a grown-up.', ['Ask your grown-up to be the programmer.', 'They say one command at a time: clap, jump, spin, or sit.', 'You do exactly what they say, like a robot.', 'Swap! Now you give the commands.']),
            ], 6),

            self::lesson('Robot Says', 'Listen carefully and follow one instruction at a time.', ['Algorithms and Sequencing'], [
                self::video('Listen and Do', "A robot listens carefully and does just what it hears. Let's play a game! If someone says jump, you jump. If someone says touch your toes, you touch your toes. Robots follow instructions one by one. Listening carefully is a coder's superpower!", 45),
                self::quiz('A robot hears: clap! What does it do?', ['👏 Claps', '😴 Sleeps', '🍕 Eats pizza'], 0, 'It does just what it hears.'),
                self::quiz('Do robots follow instructions one at a time?', ['❌ No', '✅ Yes'], 1, 'Robots do one step at a time.'),
                self::project('Robot Freeze Game', 'Play a listening game.', ['Move around the room like a robot.', 'When your grown-up says freeze, stop like a statue.', 'When they say go, move again.', 'Listen for each command and do it exactly.']),
            ], 6),

            self::lesson('First, Next, Last', 'Put everyday steps in the right order.', ['Algorithms and Sequencing', 'Computational Thinking'], [
                self::video('First, Next, Last', "Steps happen in order. First, we put on socks. Next, we put on shoes. Last, we go outside! If we put on shoes first, the socks will not fit. Order matters! Can you tell your grown-up your morning steps: first, next, last?", 50),
                self::quiz('What comes first: socks or shoes?', ['👟 Shoes first', '🧦 Socks first'], 1, 'Socks go on before shoes.'),
                self::quiz('Brush teeth, read a story, then... what comes last?', ['☀️ Eat breakfast', '🚗 Drive to school', '😴 Sleep'], 2, 'Sleep comes last at bedtime.'),
                self::project('My Day in Order', 'Draw your morning in order.', ['Fold a paper into three parts.', 'Draw what you do first, next, and last in the morning.', 'Tell your grown-up the order of your pictures.']),
            ], 6),
        ]);
    }

    private function robotMoves(): array
    {
        return self::module('Robot Moves', 'Move forward, turn left and right, and guide a robot to treasure.', [
            self::lesson('Forward and Back', 'Learn forward and back and count your steps.', ['Algorithms and Sequencing', 'Robotics Fundamentals'], [
                self::video('Step Forward', "Robots move by following direction words. Forward means walk ahead. Back means walk the other way. Let's try! Take one step forward. Now one step back. Great job, robot! Good coders move one step at a time and count their steps: one, two, three.", 45),
                self::quiz('Which way is forward?', ['⬇️ Behind you', '⬆️ Ahead of you'], 1, 'Forward means ahead of you.'),
                self::quiz('A robot moves forward 2 steps. How many steps is that?', ['2️⃣', '5️⃣', '9️⃣'], 0, 'Two steps forward.'),
                self::project('Walk the Path', 'Walk a path with robot commands.', ['Make a path with a rope or tape on the floor.', 'Your grown-up says forward or back.', 'Walk exactly that many steps and count out loud.', 'Take turns being the robot.']),
            ], 6),

            self::lesson('Left and Right', 'Learn left and right with your hands.', ['Algorithms and Sequencing', 'Robotics Fundamentals'], [
                self::video('Left Hand, Right Hand', "Robots need to know left and right. Hold up your hands. Your left hand makes an L shape with your thumb and finger, an L for left! The other is your right hand. When a robot turns left, it turns toward its left side. Let's wave our left hand, then our right hand!", 50),
                self::quiz('Which hand makes an L shape with thumb and finger?', ['Right hand', 'Left hand'], 1, 'Left hand makes an L.'),
                self::quiz('A robot turns right. Which way does it turn?', ['👈 Left side', '👉 Right side'], 1, 'Right means the right side.'),
                self::project('Left-Right Dance', 'Dance with left and right.', ['Stand up and wave your left hand.', 'Wave your right hand.', 'Turn to your left, then turn to your right.', 'Make up a tiny dance using left and right.']),
            ], 6),

            self::lesson('Treasure Hunt', 'Give a robot steps to find treasure.', ['Algorithms and Sequencing', 'Problem Solving'], [
                self::video('Find the Treasure', "A pirate robot is looking for treasure! We give it steps: forward, forward, turn right, forward. Can it find the treasure? Giving steps in the right order helps the robot get there. Let's hide a treasure and give our robot friend directions!", 50),
                self::quiz('Robot: forward, forward. How many steps forward?', ['4️⃣', '2️⃣'], 1, 'Two forwards means two steps.'),
                self::quiz('What do we give a robot to find treasure?', ['📋 Steps in order', '🎈 A balloon', '🍌 A banana'], 0, 'Steps in order guide the robot.'),
                self::project('Hide the Treasure', 'Make a treasure hunt for a robot.', ['Hide a small toy as treasure.', 'Give your robot friend steps, like forward, forward, turn.', 'Watch the robot follow your steps exactly.', 'Did it find the treasure? Fix any steps and try again.']),
            ], 6),
        ]);
    }

    private function fixAndRepeat(): array
    {
        return self::module('Fix It and Repeat', 'Try again after mistakes, repeat actions, and make a robot dance.', [
            self::lesson('Oops, Try Again', 'Learn that mistakes are okay and can be fixed.', ['Debugging and Testing'], [
                self::video('Oops!', "Uh-oh! The robot bumped into the wall. Oops! Mistakes happen to every coder. A mistake in a robot's steps is called a bug. We can fix a bug! First we look at the steps. Then we try again. Trying again is brave and smart. Say it with me: oops, try again!", 50),
                self::quiz('The robot made a mistake. What do coders do?', ['😡 Give up', '🔄 Try again'], 1, 'Coders try again.'),
                self::quiz('What do we call a mistake in a robot program?', ['🍰 A cake', '🎵 A song', '🐞 A bug'], 2, 'A mistake is called a bug.'),
                self::project('Fix the Silly Steps', 'Fix a silly morning routine.', ['Your grown-up says: shoes first, then socks.', 'Say what is silly about it.', 'Fix the order: socks, then shoes.', 'Make your own silly routine for your grown-up to fix.']),
            ], 6),

            self::lesson('Again and Again', 'Learn that repeating means doing it again.', ['Loops and Repetition'], [
                self::video('Repeat, Repeat', "Some things happen again and again. Clap, clap, clap! Instead of saying clap three times, a coder says: repeat three times, clap. A loop means do it again. Let's make a loop with our bodies. Repeat four times: jump!", 50),
                self::quiz('Repeat 3 times: clap. How many claps?', ['3️⃣', '1️⃣', '7️⃣'], 0, 'Three repeats means three claps.'),
                self::quiz('What does repeat mean?', ['🛑 Stop', '💤 Sleep', '🔁 Do it again'], 2, 'Repeat means do it again.'),
                self::project('Loop Dance', 'Make a loop with your body.', ['Pick one move, like stomp.', 'Your grown-up says: repeat five times!', 'Do your move five times and count.', 'Now try repeat three times with a different move.']),
            ], 6),

            self::lesson('Robot Dance Party', 'Put steps and repeats together in a dance.', ['Algorithms and Sequencing', 'Loops and Repetition', 'Creative Thinking'], [
                self::video('Dance Party Program', "It is time for a robot dance party! A dance is a program: first jump, next spin, last clap. We can repeat it two times. Make up your own robot dance with three moves and repeat it. Show your family your robot dance program!", 55),
                self::quiz('Dance program: jump, spin. Repeat 2 times. How many jumps?', ['1️⃣', '2️⃣', '5️⃣'], 1, 'Two repeats means two jumps.'),
                self::quiz('A dance can be a program because it has...', ['🍕 Pizza', '📋 Steps in order'], 1, 'A program is steps in order.'),
                self::project('My Robot Dance', 'Make a robot dance program.', ['Pick three moves, like jump, spin, and clap.', 'Do them in order: first, next, last.', 'Now repeat the whole dance two times.', 'Show your family and let them copy you.']),
            ], 6),
        ]);
    }

    private function showWhatYouKnow(): array
    {
        return self::module('Show What You Know', 'A celebration of everything you learned.', [
            self::lesson('Show What You Know', 'Answer five questions and celebrate being a Little Coder!', ['Coding Fundamentals', 'Computational Thinking'], [
                self::quiz('Robots follow...', ['🎂 Birthday cake', '📋 Instructions'], 1, 'Robots follow instructions.'),
                self::quiz('First socks, next shoes, last...?', ['🏃 Go outside', '🛌 Go to bed'], 0, 'Then we go outside.'),
                self::quiz('Which hand makes an L shape?', ['Right hand', 'Left hand'], 1, 'Left hand makes an L.'),
                self::quiz('Oops, a bug! What do coders do?', ['😴 Stop forever', '🔄 Try again'], 1, 'Coders try again.'),
                self::quiz('Repeat 2 times: clap. How many claps?', ['1️⃣', '2️⃣', '3️⃣'], 1, 'Two claps.'),
                self::project('Coder Celebration', 'Celebrate with a robot parade!', ['Wear your best robot face.', 'Do your robot dance for your family.', 'Give yourself a big high five. You are a Little Coder!']),
            ], 8),
        ]);
    }
}