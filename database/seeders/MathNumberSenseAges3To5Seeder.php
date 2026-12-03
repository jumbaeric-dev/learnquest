<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class MathNumberSenseAges3To5Seeder extends WorldContentSeeder
{
    protected function worldSlug(): string
    {
        return 'math-number-sense';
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
                'Little Mathematicians: Counting and Shapes',
                'Play-based first steps in maths for ages 3 to 5, best enjoyed with a grown-up. Children count, compare, spot shapes and patterns, add, take away, and share fairly.',
                '3-5',
                [$this->counting(), $this->shapesAndSizes(), $this->addingAndSharing(), $this->showWhatYouKnow()]
            ),
        ];
    }

    private function counting(): array
    {
        return self::module('Counting and Numbers', 'Count objects, compare groups, and spot numbers everywhere.', [
            self::lesson('Count With Me', 'Count objects one by one.', ['Number Sense'], [
                self::video('One, Two, Three!', "Let's count together! Point to each thing and say one number. One apple, two apples, three apples! When you count, touch each thing only once, and the last number you say tells how many there are. Let's count our fingers: one, two, three, four, five! Can you count five claps?", 45),
                self::quiz('How many apples? 🍎🍎🍎', ['2️⃣', '3️⃣', '4️⃣'], 1, 'There are three apples.'),
                self::quiz('How many stars? ⭐⭐⭐⭐⭐', ['5️⃣', '3️⃣', '4️⃣'], 0, 'There are five stars.'),
                self::project('Count and Touch', 'Count real things at home with a grown-up.', ['Gather ten small things, like blocks or spoons.', 'Line them up in a row.', 'Touch each one and count out loud.', 'The last number you say is how many there are.', 'Count a second group and say which group has more.']),
            ], 6),

            self::lesson('More or Fewer', 'Compare two groups.', ['Number Sense', 'Mathematical Reasoning'], [
                self::video('Which Has More?', "Look at two groups. Which group has more? Here is a trick: line the groups up side by side and match them one to one. The group with extras left over has more. The group that runs out first has fewer. Let's compare groups of toys!", 45),
                self::quiz('Which has MORE? Group A: 🍓🍓🍓🍓 Group B: 🍓🍓', ['Group A', 'Group B'], 0, 'Group A has four, and Group B has two.'),
                self::quiz('Which has FEWER? Group A: ⚽⚽ Group B: ⚽⚽⚽⚽⚽', ['Group B', 'Group A'], 1, 'Group A has only two.'),
                self::project('Toy Match-Up', 'Match toys to find more and fewer.', ['Make two rows of toys.', 'Match one toy from each row, one to one.', 'Which row has toys left over? That row has more.', 'Which row ran out first? That row has fewer.']),
            ], 6),

            self::lesson('Numbers Everywhere', 'Spot numbers in the world around you.', ['Number Sense', 'Curiosity and Questioning'], [
                self::video('Numbers Are Everywhere', "Numbers are all around us! They are on clocks, on doors, and on birthday candles. Let's look at the numbers one, two, three, four, five, six, seven, eight, nine, and ten. Can you find a number on a book or a box? How old are you? That is a number too!", 45),
                self::quiz('Which one shows the number 3?', ['3️⃣', '7️⃣', '1️⃣'], 0, 'This is the number three.'),
                self::quiz('Count the candles: 🕯️🕯️🕯️🕯️', ['2️⃣', '6️⃣', '4️⃣'], 2, 'There are four candles.'),
                self::project('Number Hunt', 'Hunt for numbers at home.', ['Walk around your home with a grown-up.', 'Find five places where there are numbers, such as a clock, a door, or a book.', 'Point to each number and say its name out loud.']),
            ], 6),
        ]);
    }

    private function shapesAndSizes(): array
    {
        return self::module('Shapes, Sizes, and Patterns', 'Find shapes, compare sizes, and continue patterns.', [
            self::lesson('Shape Friends', 'Meet circles, squares, and triangles.', ['Shapes and Spatial Reasoning'], [
                self::video('Meet the Shapes', "Meet the shape friends! A circle is round and has no corners. A square has four sides that are all the same, and four corners. A triangle has three sides and three corners. Let's trace each shape with our finger in the air!", 50),
                self::quiz('Which shape is round with no corners?', ['🔺 Triangle', '⚪ Circle', '🟦 Square'], 1, 'A circle is round.'),
                self::quiz('How many sides does a triangle have?', ['3️⃣', '4️⃣', '5️⃣'], 0, 'A triangle has three sides.'),
                self::project('Shape Hunt', 'Hunt for shapes at home.', ['Find something shaped like a circle, like a plate or a clock.', 'Find something shaped like a square or a rectangle, like a window.', 'Find something shaped like a triangle, like a slice of pizza.', 'Draw your three favourite finds.']),
            ], 6),

            self::lesson('Big, Small, Long, Short', 'Compare sizes with everyday words.', ['Measurement and Data'], [
                self::video('Compare It!', "We can compare things! A giraffe is tall and a mouse is short. An elephant is big and a bee is small. A snake can be long and a worm can be short. Words like big, small, tall, short, long, heavy, and light help us measure. Let's compare our shoes!", 50),
                self::quiz('Which is taller? 🦒 or 🐭', ['🐭 Mouse', '🦒 Giraffe'], 1, 'A giraffe is taller.'),
                self::quiz('Which is smaller? 🐘 or 🐝', ['🐝 Bee', '🐘 Elephant'], 0, 'A bee is smaller.'),
                self::project('Line Up by Size', 'Line things up from smallest to biggest.', ['Gather five things, like spoons, shoes, or toys.', 'Line them up from smallest to biggest.', 'Say which one is the longest and which is the shortest.']),
            ], 6),

            self::lesson('Pattern Parade', 'Continue patterns that repeat.', ['Mathematical Reasoning', 'Number Sense'], [
                self::video('What Comes Next?', "A pattern is something that repeats again and again. Red, blue, red, blue, what comes next? Red! Patterns are in clothes, in music, and in nature. Let's clap a pattern together: clap, stomp, clap, stomp, what comes next?", 45),
                self::quiz('🔴🔵🔴🔵🔴 What comes next?', ['🔵', '🔴'], 0, 'The pattern is red, blue.'),
                self::quiz('🟨🟦🟦🟨🟦🟦🟨 What comes next?', ['🟨', '🟦', '🟩'], 1, 'The pattern is yellow, blue, blue.'),
                self::project('Pattern Necklace', 'Make a pattern with beads or blocks.', ['Choose two or three colours of beads, blocks, or pasta.', 'Make a pattern, such as red, blue, red, blue.', 'Ask your grown-up what comes next.', 'Now make a different pattern.']),
            ], 6),
        ]);
    }

    private function addingAndSharing(): array
    {
        return self::module('Adding, Taking Away, and Sharing', 'Put groups together, take some away, and share fairly.', [
            self::lesson('Putting Together', 'Add small groups.', ['Addition and Subtraction'], [
                self::video('Adding Is Putting Together', "When we put groups together, we add! Two apples and one more apple. Count them all: one, two, three. Two plus one makes three! We write it like this: 2 + 1 = 3. Let's use our fingers to add.", 45),
                self::quiz('🍎🍎 and 🍎 together. How many?', ['2️⃣', '3️⃣', '4️⃣'], 1, '2 + 1 = 3.'),
                self::quiz('2 + 2 = ?', ['3️⃣', '5️⃣', '4️⃣'], 2, '2 + 2 = 4.'),
                self::project('Add With Toys', 'Add with real toys.', ['Put two toys in one pile and one toy in another.', 'Push the piles together.', 'Count them all.', 'Try again with different numbers of toys.']),
            ], 6),

            self::lesson('Taking Away', 'Subtract from small groups.', ['Addition and Subtraction'], [
                self::video('Taking Away', "When we take some away, we subtract. You have three cookies and you eat one. Two are left! We write it like this: 3 - 1 = 2. Taking away makes a group smaller. Let's practise with pretend snacks!", 45),
                self::quiz('You have 🍪🍪🍪 and eat one. How many are left?', ['2️⃣', '3️⃣', '1️⃣'], 0, '3 - 1 = 2.'),
                self::quiz('4 - 2 = ?', ['1️⃣', '2️⃣', '6️⃣'], 1, '4 - 2 = 2.'),
                self::project('Snack Subtraction', 'Take away with pretend snacks.', ['Line up four toy snacks or blocks.', 'Take away one and count what is left.', 'Take away two and count again.', 'Tell your grown-up what happened to the number.']),
            ], 6),

            self::lesson('Sharing Fairly', 'Share equally between two.', ['Multiplication and Division', 'Empathy'], [
                self::video('Fair Shares', "Sharing fairly means everyone gets the same amount. Four cookies for two friends. One for you, one for your friend, then one for you, one for your friend. Two each! That is a fair share. Let's share blocks between two teddy bears.", 50),
                self::quiz('4 cookies are shared fairly between 2 friends. How many does each get?', ['1️⃣', '2️⃣', '4️⃣'], 1, 'Two each is fair.'),
                self::quiz('You have 4 stickers to share with a friend. Which is a fair share?', ['One person gets 3 and one gets 1', 'Each person gets 2', 'One person gets all 4'], 1, 'A fair share gives each person the same.'),
                self::project('Teddy Picnic', 'Share a picnic fairly with two teddies.', ['Sit two teddies on a blanket.', 'Share six pretend snacks fairly between them.', 'Count how many each teddy has.', 'Check that both teddies have the same.']),
            ], 6),
        ]);
    }

    private function showWhatYouKnow(): array
    {
        return self::module('Show What You Know', 'A celebration of everything you learned.', [
            self::lesson('Show What You Know', 'Answer five questions and celebrate being a Little Mathematician!', ['Number Sense', 'Addition and Subtraction'], [
                self::quiz('How many fish? 🐟🐟🐟🐟', ['3️⃣', '4️⃣', '5️⃣'], 1, 'There are four fish.'),
                self::quiz('Which group has more? 🍎🍎🍎 or 🍎🍎', ['First group 🍎🍎🍎', 'Second group 🍎🍎'], 0, 'Three is more than two.'),
                self::quiz('Which shape has three sides?', ['🟦 Square', '🔺 Triangle', '⚪ Circle'], 1, 'A triangle has three sides.'),
                self::quiz('2 + 1 = ?', ['2️⃣', '4️⃣', '3️⃣'], 2, '2 + 1 = 3.'),
                self::quiz('3 - 1 = ?', ['2️⃣', '1️⃣', '3️⃣'], 0, '3 - 1 = 2.'),
                self::project('Math Party', 'Celebrate with a counting party.', ['Count to ten with your family.', 'Do a pattern dance, like clap, stomp, clap, stomp.', 'Give everyone a high five. You are a Little Mathematician!']),
            ], 8),
        ]);
    }
}