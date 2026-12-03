<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class MathNumberSenseWorldSeeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a patient maths helper for children aged 6 to 9. Give one practice question at a time, wait for the child to answer, and give a hint before the answer. Check answers carefully, use short simple sentences, and be encouraging.';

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
                'Number Quest: Maths for Explorers',
                'Master place value, adding and subtracting, times tables and sharing, fractions, shapes, measuring and time, with videos, practice, and a final project.',
                '6-9',
                [
                    $this->placeValue(),
                    $this->addAndSubtract(),
                    $this->multiplyAndDivide(),
                    $this->fractionsShapesMeasures(),
                    $this->finalQuest(),
                ]
            ),
        ];
    }

    private function placeValue(): array
    {
        return self::module('Place Value and Number Sense', 'Understand tens and ones, compare numbers, and round.', [
            self::lesson('Tens and Ones', 'See how digits get their value from their place.', ['Number Sense'], [
                self::video('Tens and Ones', "Numbers are built from tens and ones. Look at 47. The 4 is in the tens place, so it means 4 tens, or 40. The 7 is in the ones place, so it means 7 ones, or just 7. So 47 is 40 plus 7. We can show it with ten-sticks and single cubes: four sticks and seven cubes.\n\nPlace value tells us that where a digit sits changes what it is worth. The 4 in 47 is worth 40, but the 4 in 14 is worth just 4.", 80),
                self::quiz('In the number 63, what is the value of the 6?', ['6', '60', '600'], 1, 'The 6 is in the tens place, so it is worth 60.'),
                self::quiz('Which number is 5 tens and 8 ones?', ['85', '58', '508'], 1, '5 tens is 50, plus 8 ones is 58.'),
                self::project('Place Value Cards', 'Build numbers with digit cards.', ['Make ten cards numbered 0 to 9.', 'Pick two cards and make a two-digit number.', 'Write it as tens and ones, like 47 = 40 + 7.', 'Swap the cards around. Which makes the biggest number? The smallest?', 'Do this five times.']),
            ], 10),

            self::lesson('Comparing Numbers', 'Compare numbers using greater than, less than, and equal.', ['Number Sense', 'Mathematical Reasoning'], [
                self::video('Greater, Less, Equal', "To compare numbers, look at the tens first. Which is bigger, 52 or 48? 52 has 5 tens and 48 has 4 tens, so 52 is greater. If the tens are the same, compare the ones. Look at 63 and 67. Both have six tens, but 7 ones beat 3 ones, so 67 is greater.\n\nWe use symbols to compare. Greater than is >, less than is <, and equal is =. The open mouth of the symbol always faces the bigger number.", 80),
                self::quiz('Which is greater: 74 or 69?', ['69', '74', 'They are equal'], 1, '74 has more tens.'),
                self::quiz('Which symbol makes this true? 35 __ 53', ['<', '>', '='], 0, '35 is less than 53.'),
                self::project('Number Duel', 'Play a number-comparing card game.', ['Make ten digit cards, 0 to 9.', 'Each player picks two cards and makes a two-digit number.', 'Say which number is greater, and write it with > or <.', 'The player with the greater number scores a point.', 'Play ten rounds. Who won?']),
            ], 10),

            self::lesson('Rounding to the Nearest 10', 'Round numbers to make them easier to work with.', ['Number Sense', 'Mathematical Reasoning'], [
                self::video('Round It Off', "Rounding makes numbers easier to work with. To round to the nearest ten, find the two tens your number sits between, and decide which is closer. Take 63. It sits between 60 and 70. It is 3 away from 60 but 7 away from 70, so it rounds to 60.\n\nHere is a helpful rule. Look at the ones digit. If it is 5 or more, round up. If it is 4 or less, round down. So 65 rounds up to 70, and 64 rounds down to 60.", 80),
                self::quiz('Round 38 to the nearest ten.', ['30', '40', '50'], 1, '38 is closer to 40.'),
                self::quiz('Round 72 to the nearest ten.', ['80', '60', '70'], 2, '72 is closer to 70.'),
                self::project('Rounding Shop', 'Round prices to estimate a total.', ['With a grown-up, look at five prices in a shop catalogue.', 'Round each price to the nearest ten.', 'Add the rounded prices to estimate the total.', 'Now add the real prices. How close was your estimate?']),
            ], 10),

            self::checkup('Module 1 Check-Up', 'Show what you know about place value, comparing, and rounding.', ['Number Sense'], [
                self::quiz('In 82, what is the value of the 8?', ['8', '80', '800'], 1, 'The 8 is in the tens place.'),
                self::quiz('Which number is 3 tens and 9 ones?', ['93', '309', '39'], 2, '30 + 9 = 39.'),
                self::quiz('Which symbol makes this true? 46 __ 64', ['>', '=', '<'], 2, '46 is less than 64.'),
                self::quiz('Round 45 to the nearest ten.', ['40', '50', '45'], 1, 'A 5 in the ones place rounds up.'),
            ]),
        ]);
    }

    private function addAndSubtract(): array
    {
        return self::module('Adding and Subtracting', 'Add and subtract with clever tricks, check your work, and solve word problems.', [
            self::lesson('Make a Ten', 'Use tens to add quickly.', ['Addition and Subtraction', 'Number Sense'], [
                self::video('Make a Ten Trick', "Here is a clever adding trick: make a ten. To add 8 plus 5, take 2 from the 5 and give it to the 8. Now 8 becomes 10, and 5 becomes 3. Ten plus three is thirteen!\n\nFor bigger numbers, add the tens and ones separately. For 34 plus 25, add the tens: 30 plus 20 is 50. Add the ones: 4 plus 5 is 9. Put them together and you get 59. Splitting numbers into tens and ones makes adding easier.", 85),
                self::quiz('8 + 5 = ?', ['12', '13', '14'], 1, '8 + 2 = 10, then + 3 = 13.'),
                self::quiz('34 + 25 = ?', ['49', '69', '59'], 2, '30 + 20 = 50 and 4 + 5 = 9, so 59.'),
                self::project('Make a Ten Game', 'Play a game that builds tens.', ['Take the cards from ace to 9 out of a pack of playing cards, where ace is 1.', 'Turn over two cards and add them.', 'If you can make a ten by moving a bit from one number to the other, say how.', 'Score a point for each correct total.', 'Play for ten rounds.']),
            ], 10),

            self::lesson('Subtract and Check', 'Subtract, then use addition to check.', ['Addition and Subtraction', 'Mathematical Reasoning'], [
                self::video('Subtract, Then Check', "Subtraction takes away. To work out 45 minus 20, take away the tens: 4 tens minus 2 tens leaves 2 tens, so the answer is 25.\n\nFor 53 minus 8, count back to the nearest ten. 53 minus 3 is 50, then minus 5 more is 45. Here is a secret: addition and subtraction are opposites. To check that 53 minus 8 equals 45, add back: 45 plus 8 is 53. It matches, so we are right!", 85),
                self::quiz('45 - 20 = ?', ['25', '35', '65'], 0, '4 tens - 2 tens = 2 tens, and the 5 stays.'),
                self::quiz('You work out 53 - 8 = 45. Which sum checks it?', ['53 + 8 = 61', '45 - 8 = 37', '45 + 8 = 53'], 2, 'Adding back gets you to the number you started with.'),
                self::aiChat('Practice With Nova', 'Ask Nova for three subtraction practice questions and check each answer by adding back.', 'Ask Nova for three subtraction problems with numbers up to 60. Answer each one, then check it by adding back.', self::NOVA . ' Focus on subtraction with numbers up to 60 and encourage checking by adding back.'),
            ], 10),

            self::lesson('Word Problems', 'Turn maths stories into number sentences.', ['Problem Solving', 'Addition and Subtraction'], [
                self::video('Solve the Story', "Word problems are maths stories. To solve one, use four steps. First, read the problem and find what is being asked. Second, find the important numbers. Third, decide whether to add, subtract, or do something else. Fourth, solve it and check that your answer makes sense.\n\nTry this one. Ben has 27 stickers and gets 15 more. How many does he have now? The words 'gets more' tell us to add. 27 plus 15 is 42. Ben has 42 stickers.", 85),
                self::quiz('Mia has 40 beads and uses 16. How many are left?', ['24', '56', '34'], 0, '40 - 16 = 24.'),
                self::quiz('There are 18 red balloons and 14 blue balloons. How many balloons in all?', ['22', '32', '4'], 1, '18 + 14 = 32.'),
                self::project('Write a Word Problem', 'Write your own maths stories.', ['Write three word problems about your family, pets, or favourite things.', 'Make one use adding and one use taking away.', 'Swap with a friend and solve each other\'s problems.', 'Check each answer by using the opposite operation.']),
            ], 10),

            self::checkup('Module 2 Check-Up', 'Show what you know about adding and subtracting.', ['Addition and Subtraction', 'Problem Solving'], [
                self::quiz('26 + 13 = ?', ['49', '29', '39'], 2, '20 + 10 = 30 and 6 + 3 = 9, so 39.'),
                self::quiz('70 - 30 = ?', ['100', '40', '30'], 1, '7 tens - 3 tens = 4 tens.'),
                self::quiz('35 + 7 = ?', ['42', '41', '43'], 0, '35 + 5 = 40, then + 2 = 42.'),
                self::quiz('Which sum checks 60 - 25 = 35?', ['35 + 25 = 60', '35 - 25 = 10', '60 + 25 = 85'], 0, 'Adding back should give the starting number.'),
            ]),
        ]);
    }

    private function multiplyAndDivide(): array
    {
        return self::module('Multiplying and Dividing', 'Use equal groups, times table tricks, and fair sharing.', [
            self::lesson('Equal Groups', 'Multiply to add equal groups quickly.', ['Multiplication and Division', 'Number Sense'], [
                self::video('Groups of the Same Size', "Multiplication is a fast way to add equal groups. Imagine three bags with four apples in each. We can add: 4 plus 4 plus 4 is 12. Or we can multiply: 3 times 4 equals 12. We say three groups of four.\n\nWe write it as 3 x 4 = 12. The first number tells how many groups, and the second tells how many in each group. Multiplying works in either order, so 3 x 4 and 4 x 3 both make 12.", 80),
                self::quiz('There are 4 bags with 3 oranges in each. How many oranges altogether?', ['7', '12', '16'], 1, '4 x 3 = 12.'),
                self::quiz('Which multiplication matches 5 + 5 + 5?', ['5 x 3', '5 x 5', '3 x 3'], 0, 'Three groups of five.'),
                self::project('Array Art', 'Draw arrays, which are rows of dots.', ['Draw 2 rows with 5 dots in each row. Write the multiplication.', 'Draw 3 rows with 4 dots in each row. Write the multiplication.', 'Turn your paper. What do you notice about the rows and columns?', 'Draw an array for a multiplication of your own.']),
            ], 10),

            self::lesson('Times Table Tricks', 'Learn tricks for the 2, 5, 9, and 10 times tables.', ['Multiplication and Division', 'Number Sense'], [
                self::video('Times Table Tricks', "Times tables are easier with tricks. Twos are double the number, so 2 times 6 is 12. Fives always end in 5 or 0. 5 times 4 is 20, and 5 times 7 is 35. Tens are easy: just put a zero on the end. 10 times 8 is 80.\n\nFor nines, here is a neat trick. The digits in the answer always add up to 9. 9 times 3 is 27, and 2 plus 7 is 9! Practise a little every day and the tables will stick.", 85),
                self::quiz('5 x 7 = ?', ['30', '35', '40'], 1, 'Fives end in 5 or 0.'),
                self::quiz('10 x 6 = ?', ['60', '66', '16'], 0, 'Put a zero on the end.'),
                self::aiChat('Times Table Coach', 'Ask Nova to quiz you on the 2, 5, and 10 times tables, one question at a time.', 'Ask Nova to quiz you on the 2, 5, and 10 times tables, one question at a time. Try to get 5 right in a row!', self::NOVA . ' Quiz the child on the 2, 5, and 10 times tables, one question at a time, and celebrate streaks.'),
            ], 10),

            self::lesson('Sharing and Grouping', 'Divide to share equally and make equal groups.', ['Multiplication and Division', 'Problem Solving'], [
                self::video('Division Is Fair Sharing', "Division is about sharing equally or making equal groups. Twelve cookies shared between 3 friends means each friend gets 4. We write it as 12 divided by 3 equals 4.\n\nDivision is the opposite of multiplication. Because 3 times 4 is 12, we know that 12 divided by 3 is 4. Sometimes there is a remainder, which is what is left over. Thirteen cookies shared between 3 friends gives 4 each, with 1 left over.", 85),
                self::quiz('15 sweets are shared equally between 5 children. How many does each child get?', ['3', '5', '10'], 0, '15 ÷ 5 = 3.'),
                self::quiz('3 x 4 = 12. So 12 ÷ 4 = ?', ['8', '3', '16'], 1, 'Division is the opposite of multiplication.'),
                self::project('Fair Share Feast', 'Share objects equally and find remainders.', ['Gather 20 small objects, like buttons or coins.', 'Share them equally between 2, then 4, then 5 groups. Record how many are in each group.', 'Now share them between 3 groups, then 6 groups. What is left over each time?', 'Write each one as a division sentence.']),
            ], 10),

            self::checkup('Module 3 Check-Up', 'Show what you know about multiplying and dividing.', ['Multiplication and Division'], [
                self::quiz('4 x 3 = ?', ['7', '12', '16'], 1, 'Four groups of three.'),
                self::quiz('Which is the same as 2 + 2 + 2 + 2?', ['2 x 4', '2 x 2', '4 x 4'], 0, 'Four groups of two.'),
                self::quiz('20 ÷ 4 = ?', ['4', '6', '5'], 2, '4 x 5 = 20.'),
                self::quiz('9 x 2 = ?', ['18', '11', '81'], 0, 'Double 9 is 18.'),
            ]),
        ]);
    }

    private function fractionsShapesMeasures(): array
    {
        return self::module('Fractions, Shapes, and Measures', 'Explore fractions, shape properties and symmetry, measuring, and time.', [
            self::lesson('Fractions of a Whole', 'Learn halves, thirds, and quarters.', ['Fractions and Parts', 'Number Sense'], [
                self::video('Equal Parts', "A fraction is a part of a whole. To make a fraction, the parts must be equal. Cut a pizza into 2 equal parts, and each part is one half. Cut it into 4 equal parts, and each is one quarter. Cut it into 3 equal parts, and each is one third.\n\nThe bottom number tells how many equal parts the whole is cut into. The top number tells how many of those parts we are talking about. So 3 out of 4 equal parts is three quarters.", 85),
                self::quiz('A pizza is cut into 4 equal slices. You eat 1 slice. What fraction did you eat?', ['1/2', '1/3', '1/4'], 2, 'One out of four equal parts is 1/4.'),
                self::quiz('A cake is cut into 2 equal parts. What is each part called?', ['A third', 'A half', 'A quarter'], 1, 'Two equal parts are halves.'),
                self::project('Fraction Folding', 'Fold paper to make fractions.', ['Fold a sheet of paper in half and colour one half. Write 1/2.', 'Fold another sheet into four equal parts and colour one part. Write 1/4.', 'Colour three of the four parts on a third sheet. Write 3/4.', 'Explain to a grown-up why the parts must be equal.']),
            ], 10),

            self::lesson('Shapes and Symmetry', 'Count sides and corners, and find lines of symmetry.', ['Shapes and Spatial Reasoning', 'Mathematical Reasoning'], [
                self::video('Sides, Corners, Symmetry', "Shapes have properties we can count. A triangle has 3 sides and 3 corners. A rectangle has 4 sides and 4 corners, and a square is a special rectangle where all 4 sides are equal. A pentagon has 5 sides, and a hexagon has 6.\n\nSome shapes have symmetry. If you can fold a shape so both halves match exactly, the fold line is a line of symmetry. A square has 4 lines of symmetry. A rectangle that is not a square has 2.", 90),
                self::quiz('How many sides does a hexagon have?', ['5', '6', '8'], 1, 'Hexa means six.'),
                self::quiz('How many lines of symmetry does a square have?', ['1', '2', '4'], 2, 'Two across the middle and two along the diagonals.'),
                self::aiChat('Shape Riddles With Nova', 'Ask Nova for a shape riddle and guess the shape using its sides and corners.', 'Ask Nova to give you three shape riddles, like: I have 5 sides. What am I? Guess each one!', self::NOVA . ' Give shape riddles about sides, corners, and symmetry, one at a time.'),
            ], 10),

            self::lesson('Measuring and Time', 'Measure length and read clock times.', ['Measurement and Data', 'Number Sense'], [
                self::video('Measure It', "We measure length with centimetres and metres. A pencil might be about 15 centimetres long. A door is about 2 metres tall. To measure, line up the zero on the ruler with one end of the object, and read the number at the other end.\n\nTime is measured too. A clock has a short hour hand and a long minute hand. When the minute hand points to 12, it is an o'clock time. When it points to 6, it is half past.", 85),
                self::quiz('When the minute hand points to 6, the time is...', ['O\'clock', 'Half past', 'Quarter to'], 1, 'The 6 means half past.'),
                self::quiz('Which unit is best for measuring a pencil?', ['Metres', 'Kilometres', 'Centimetres'], 2, 'A pencil is small, so centimetres fit best.'),
                self::project('Measure My Home', 'Measure objects around your home.', ['Use a ruler to measure five objects in centimetres.', 'Write each measurement down.', 'Put the objects in order from shortest to longest.', 'Look at a clock and write down the time at three different moments in your day.']),
            ], 10),

            self::checkup('Module 4 Check-Up', 'Show what you know about fractions, shapes, and measures.', ['Fractions and Parts', 'Shapes and Spatial Reasoning', 'Measurement and Data'], [
                self::quiz('What fraction is one of two equal parts?', ['1/4', '3/4', '1/2'], 2, 'One of two equal parts is a half.'),
                self::quiz('A shape has 3 sides and 3 corners. What is it?', ['Square', 'Triangle', 'Circle'], 1, 'That is a triangle.'),
                self::quiz('How many lines of symmetry does a square have?', ['1', '2', '4'], 2, 'A square has four.'),
                self::quiz('The minute hand points to 12. What kind of time is it?', ['Half past', 'Quarter past', 'O\'clock'], 2, 'The 12 means o\'clock.'),
            ]),
        ]);
    }

    private function finalQuest(): array
    {
        return self::module('Final Quest: The School Fair', 'Use all your maths in a real plan, then take the final test.', [
            self::lesson('Plan a School Fair Stall', 'Use your maths skills to plan a stall.', ['Problem Solving', 'Mathematical Reasoning', 'Number Sense'], [
                self::video('Maths in Real Life', "Maths is everywhere in real life. Imagine you are running a stall at the school fair. You need to decide how many items to make, what to charge, and how much money you might make.\n\nYou will use place value to read prices, adding to find totals, multiplying for groups of items, and division to share out jobs and money. Plan, calculate, and check your answers. Real mathematicians always check their thinking!", 80),
                self::project('My Fair Stall Plan', 'Plan a stall and work out the money.', ['Choose what you will sell, such as cookies or bookmarks.', 'Decide on a price for one bag of four items, such as 5 coins.', 'Work out the money for 6 bags. For example, 6 x 5 = 30 coins.', 'Share the money fairly between 2 helpers using division. For example, 30 ÷ 2 = 15 coins each.', 'Check each answer with the opposite operation.']),
                self::aiChat('Show Nova Your Plan', 'Explain your stall plan to Nova and check one calculation together.', 'Tell Nova about your stall plan and ask Nova to check one of your calculations. How did you work it out?', self::NOVA . ' Ask the child to explain how they worked out their calculation, and check it kindly.'),
            ], 12),

            self::lesson('Final Quest: Maths Explorer Test', 'Answer eight questions to show you are a Maths Explorer!', ['Number Sense', 'Problem Solving'], [
                self::quiz('What is the value of the 7 in 374?', ['7', '70', '700'], 1, 'The 7 is in the tens place.'),
                self::quiz('Which is greater: 58 or 85?', ['85', '58', 'They are equal'], 0, '85 has more tens.'),
                self::quiz('Round 67 to the nearest ten.', ['60', '70', '80'], 1, '67 is closer to 70.'),
                self::quiz('47 + 26 = ?', ['63', '72', '73'], 2, '40 + 20 = 60 and 7 + 6 = 13, so 73.'),
                self::quiz('5 x 8 = ?', ['35', '45', '40'], 2, 'Fives end in 5 or 0, and 5 x 8 = 40.'),
                self::quiz('18 ÷ 3 = ?', ['5', '6', '9'], 1, '3 x 6 = 18.'),
                self::quiz('A pie is cut into 4 equal slices. Which fraction is 3 slices?', ['3/4', '1/4', '3/3'], 0, 'Three out of four equal parts.'),
                self::quiz('How many sides does a hexagon have?', ['5', '7', '6'], 2, 'A hexagon has six sides.'),
            ], 12),
        ]);
    }
}