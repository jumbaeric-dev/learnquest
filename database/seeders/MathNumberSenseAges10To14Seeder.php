<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class MathNumberSenseAges10To14Seeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a patient maths coach for learners aged 10 to 14. Ask the learner to explain their thinking, give hints before answers, check working carefully, and say when you are not sure. Do not just hand over final answers to homework; guide the learner through the steps.';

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
                'Maths Masters: Numbers, Ratio, and Algebra',
                'Go deeper: negative numbers, primes and factors, order of operations, fractions, decimals and percentages, ratio, algebra, geometry, and statistics, ending with your own maths investigation.',
                '10-14',
                [
                    $this->numberPower(),
                    $this->fractionsDecimalsPercentages(),
                    $this->ratioAndAlgebra(),
                    $this->geometryAndData(),
                    $this->finalQuest(),
                ]
            ),
        ];
    }

    private function numberPower(): array
    {
        return self::module('Number Power', 'Work with negative numbers, factors, primes, and the order of operations.', [
            self::lesson('Negative Numbers', 'Add and subtract with numbers below zero.', ['Number Sense', 'Mathematical Reasoning'], [
                self::video('Below Zero', "Negative numbers are numbers less than zero. We meet them in temperatures, in heights below sea level, and in money that is owed. On a number line, zero is in the middle, positive numbers go to the right, and negative numbers go to the left. The further left, the smaller the number, so negative 8 is less than negative 3.\n\nTo add a negative, move left. 2 plus negative 5 equals negative 3. To subtract a negative, move right. 4 minus negative 3 equals 7, because subtracting a negative is the same as adding.", 95),
                self::quiz('Which is greater: -8 or -3?', ['-8', '-3', 'They are equal'], 1, '-3 is further right on the number line.'),
                self::quiz('What is 2 + (-5)?', ['-3', '3', '7'], 0, 'Move 5 to the left from 2.'),
                self::project('Temperature Detective', 'Track changing temperatures on a number line.', ['Draw a vertical number line from -10 to 10.', 'The temperature at 6am is -4. By noon it rises by 9 degrees. Mark where it is and write the temperature.', 'By evening it falls by 7 degrees. Mark and write the new temperature.', 'Make up three more temperature stories and solve them with the number line.']),
            ], 12),

            self::lesson('Factors, Multiples, and Primes', 'Understand the building blocks of numbers.', ['Number Sense', 'Mathematical Reasoning'], [
                self::video('Building Blocks of Numbers', "A factor is a number that divides another number exactly. The factors of 12 are 1, 2, 3, 4, 6, and 12. A multiple is what you get when you multiply a number by whole numbers, so the multiples of 4 are 4, 8, 12, 16, and so on.\n\nA prime number has exactly two factors, 1 and itself. The numbers 2, 3, 5, 7, 11, and 13 are primes. The number 1 is not prime, because it has only one factor. Every whole number greater than 1 can be built by multiplying primes. For example, 12 equals 2 times 2 times 3.", 100),
                self::quiz('Which of these is a prime number?', ['15', '17', '21'], 1, '17 has only the factors 1 and 17.'),
                self::quiz('What is the highest common factor (HCF) of 12 and 18?', ['3', '6', '9'], 1, 'The factors of 12 and 18 that match are 1, 2, 3, and 6, and the highest is 6.'),
                self::aiChat('Prime Time With Nova', 'Ask Nova for a prime-number challenge and explain how you know each number is prime or not.', 'Ask Nova to give you five numbers between 1 and 50. For each, say whether it is prime and explain how you know.', self::NOVA . ' Give five numbers between 1 and 50 one at a time and ask the learner to justify each answer.'),
            ], 12),

            self::lesson('Order of Operations', 'Calculate in the correct order with BIDMAS.', ['Mathematical Reasoning', 'Number Sense'], [
                self::video('BIDMAS in Action', "When a calculation has several operations, the order matters. Use BIDMAS: Brackets, Indices, which are powers, then Division and Multiplication, then Addition and Subtraction. Division and multiplication have equal rank, so work from left to right. The same goes for addition and subtraction.\n\nFor example, 3 plus 4 times 2 is 3 plus 8, which is 11, not 14. But with brackets, (3 plus 4) times 2 is 7 times 2, which is 14. Brackets change the order. Calculators follow these rules, and so should you.", 90),
                self::quiz('6 + 3 × 4 = ?', ['36', '18', '24'], 1, 'Multiply first: 3 × 4 = 12, then add 6.'),
                self::quiz('(10 − 4) ÷ 2 = ?', ['8', '3', '1'], 1, 'Brackets first: 6, then ÷ 2 = 3.'),
                self::project('Make 24', 'Use the order of operations to hit a target.', ['Use the numbers 1, 2, 3, and 4 once each, with any operations, to make 24.', 'Use four 5s, with any operations and brackets, to make 24.', 'Invent your own set of four numbers and a target for a friend.', 'Write each solution and check it with BIDMAS.']),
            ], 12),

            self::checkup('Module 1 Check-Up', 'Show what you know about number power.', ['Number Sense', 'Mathematical Reasoning'], [
                self::quiz('Which is the smallest number?', ['-9', '-2', '0'], 0, '-9 is furthest left on the number line.'),
                self::quiz('-4 + 10 = ?', ['6', '-6', '14'], 0, 'Move 10 right from -4.'),
                self::quiz('Which number is prime?', ['27', '29', '33'], 1, '29 has only two factors.'),
                self::quiz('8 + 2 × 5 = ?', ['50', '18', '20'], 1, 'Multiply first: 2 × 5 = 10, then add 8.'),
            ]),
        ]);
    }

    private function fractionsDecimalsPercentages(): array
    {
        return self::module('Fractions, Decimals, and Percentages', 'Move between three ways to write the same amount, and use percentages.', [
            self::lesson('Equivalent Fractions', 'Simplify and compare fractions.', ['Fractions and Parts', 'Number Sense'], [
                self::video('Same Value, Different Look', "Equivalent fractions have the same value, even though they look different. One half equals two quarters equals four eighths. To make an equivalent fraction, multiply the top and bottom by the same number. To simplify a fraction, divide the top and bottom by a common factor.\n\nTwelve sixteenths simplifies to three quarters, because both 12 and 16 divide by 4. To compare fractions with different bottom numbers, change them to a common denominator first.", 95),
                self::quiz('Which fraction is equivalent to 1/2?', ['2/3', '3/6', '2/5'], 1, '3/6 simplifies to 1/2.'),
                self::quiz('Simplify 8/12 as far as possible.', ['2/3', '4/6', '1/2'], 0, 'Divide the top and bottom by 4.'),
                self::project('Fraction Wall', 'Build a fraction wall and find equivalents.', ['Draw a long bar and label it 1 whole.', 'Under it, draw bars split into halves, thirds, quarters, sixths, and eighths, all the same total length.', 'Find three pairs of equivalent fractions by looking for pieces that line up.', 'Write the three pairs and explain how the wall shows they are equal.']),
            ], 12),

            self::lesson('Fractions, Decimals, Percentages', 'Convert between the three forms.', ['Fractions and Parts', 'Number Sense'], [
                self::video('Three Ways to Say the Same', "Fractions, decimals, and percentages are three ways of writing the same amount. One half is 0.5, which is 50 percent. One quarter is 0.25, or 25 percent. Three quarters is 0.75, or 75 percent. And one tenth is 0.1, or 10 percent.\n\nPercent means out of 100. To change a fraction to a decimal, divide the top by the bottom. To change a decimal to a percentage, multiply by 100. Knowing these famous matches helps you work fast.", 95),
                self::quiz('What is 3/4 as a decimal?', ['0.34', '0.5', '0.75'], 2, '3 ÷ 4 = 0.75.'),
                self::quiz('What is 0.2 as a percentage?', ['2%', '20%', '0.2%'], 1, '0.2 × 100 = 20%.'),
                self::project('Conversion Chart', 'Make a chart linking all three forms.', ['Draw a table with the columns Fraction, Decimal, and Percentage.', 'Fill in rows for 1/2, 1/4, 3/4, 1/5, and 1/10.', 'Check each row with a calculator.', 'Find one real place you have seen each percentage, such as a sale sign or a battery.']),
            ], 12),

            self::lesson('Percentages of Amounts', 'Use shortcuts to find percentages and discounts.', ['Number Sense', 'Problem Solving'], [
                self::video('Percent Shortcuts', "To find a percentage of an amount, use shortcuts. To find 10 percent, divide by 10. To find 50 percent, divide by 2. To find 25 percent, divide by 4. For other percentages, build them from these. For 30 percent of 80, find 10 percent, which is 8, and multiply by 3 to get 24.\n\nPercentages are used in discounts. A 20 percent discount on a 50 coin item takes off 10 percent twice, which is 5 plus 5, so 10 coins. The new price is 40 coins.", 95),
                self::quiz('What is 10% of 90?', ['19', '9', '0.9'], 1, 'Divide by 10.'),
                self::quiz('A jacket costs 60 coins and has 25% off. How much is taken off?', ['20', '25', '15'], 2, '25% is a quarter, and 60 ÷ 4 = 15.'),
                self::project('Sale Detective', 'Compare discounts to find the best deal.', ['With a grown-up, find three items on sale in a shop catalogue or website.', 'For each, work out how much is saved and the new price.', 'Which saving is the biggest in money? Which is the biggest as a percentage?', 'Write which deal is the best and why.']),
            ], 12),

            self::checkup('Module 2 Check-Up', 'Show what you know about fractions, decimals, and percentages.', ['Fractions and Parts', 'Number Sense'], [
                self::quiz('Which fraction is equal to 2/4?', ['1/4', '3/4', '1/2'], 2, '2/4 simplifies to 1/2.'),
                self::quiz('Write 0.5 as a percentage.', ['5%', '50%', '0.5%'], 1, '0.5 × 100 = 50%.'),
                self::quiz('What is 50% of 36?', ['18', '12', '72'], 0, 'Half of 36 is 18.'),
                self::quiz('What is 25% of 80?', ['25', '40', '20'], 2, 'A quarter of 80 is 20.'),
            ]),
        ]);
    }

    private function ratioAndAlgebra(): array
    {
        return self::module('Ratio and Algebra', 'Compare quantities with ratios, use letters for numbers, and solve equations.', [
            self::lesson('Ratio and Proportion', 'Compare quantities and scale recipes.', ['Number Sense', 'Problem Solving'], [
                self::video('Comparing Quantities', "A ratio compares two quantities. If a fruit punch uses 2 cups of juice for every 3 cups of water, the ratio of juice to water is 2 to 3, written 2:3. Ratios can be scaled up. To make a bigger batch, multiply both parts by the same number. Double the recipe gives 4 cups of juice to 6 cups of water.\n\nRatios can also be simplified, just like fractions. 6:9 simplifies to 2:3. Proportion means two ratios are equivalent. Ratios are used in recipes, maps, and mixing paint.", 95),
                self::quiz('A recipe uses 2 cups of rice for 3 people. How many cups for 9 people?', ['4', '6', '9'], 1, '9 people is 3 times as many, so 3 × 2 = 6 cups.'),
                self::quiz('Simplify the ratio 10:15.', ['5:10', '2:3', '1:2'], 1, 'Divide both parts by 5.'),
                self::aiChat('Recipe Ratios With Nova', 'Ask Nova to give you a recipe ratio problem and explain how you scaled it.', 'Ask Nova for a ratio problem about a recipe or paint mix. Solve it and explain how you scaled the numbers.', self::NOVA . ' Give a ratio word problem about recipes or paint and ask the learner to explain how they scaled it.'),
            ], 12),

            self::lesson('Variables and Expressions', 'Use letters to describe numbers and rules.', ['Variables and Data', 'Mathematical Reasoning'], [
                self::video('Letters for Numbers', "In algebra, we use letters called variables to stand for numbers we do not know yet, or numbers that can change. An expression is a maths phrase made of numbers, variables, and operations. For example, 3n means 3 times n, and n plus 5 means five more than n.\n\nIf n is 4, then 3n is 12, and n plus 5 is 9. Substituting a number for a variable means replacing the letter with the number and then calculating. Algebra lets us describe patterns and rules that work for every number.", 95),
                self::quiz('If n = 6, what is 3n + 2?', ['20', '18', '12'], 0, '3 × 6 = 18, then + 2 = 20.'),
                self::quiz('Which expression means seven more than x?', ['7x', 'x + 7', 'x − 7'], 1, 'More than means add.'),
                self::project('Matchstick Rules', 'Find an algebra rule from a pattern.', ['Use matchsticks or toothpicks to make a row of 1 square. Count the sticks (4).', 'Make 2 squares joined in a row and count (7), then 3 squares and count (10).', 'Find the pattern and write a rule for n squares using the letter n.', 'Use your rule to predict the sticks for 10 squares, then check by building it if you can.']),
            ], 12),

            self::lesson('Solving Equations', 'Keep both sides balanced to find the unknown.', ['Variables and Data', 'Mathematical Reasoning', 'Problem Solving'], [
                self::video('Keep It Balanced', "An equation says two things are equal, like a balanced scale. To solve an equation, find the value of the variable that makes it true. The golden rule is: do the same to both sides to keep it balanced.\n\nTake x plus 5 equals 12. Subtract 5 from both sides, and x equals 7. For 3x equals 21, divide both sides by 3, and x equals 7. For a two-step equation like 2x plus 3 equals 11, undo the adding first. Subtract 3 to get 2x equals 8. Then divide by 2 to get x equals 4. Always check by putting your answer back in.", 100),
                self::quiz('Solve: x + 9 = 15', ['6', '24', '9'], 0, 'Subtract 9 from both sides.'),
                self::quiz('Solve: 2x + 3 = 11', ['7', '4', '5'], 1, '2x = 8, so x = 4.'),
                self::aiChat('Equation Coach', 'Ask Nova for two equations to solve and explain each step.', 'Ask Nova for two equations to solve, one with one step and one with two steps. Explain each step you take and how you check your answer.', self::NOVA . ' Give one-step and two-step equations, ask the learner to explain each step, and encourage checking by substitution.'),
            ], 12),

            self::checkup('Module 3 Check-Up', 'Show what you know about ratio and algebra.', ['Variables and Data', 'Mathematical Reasoning'], [
                self::quiz('Simplify the ratio 6:8.', ['3:4', '2:3', '6:4'], 0, 'Divide both parts by 2.'),
                self::quiz('If y = 5, what is 2y − 1?', ['10', '9', '11'], 1, '2 × 5 = 10, then − 1 = 9.'),
                self::quiz('Solve: x − 4 = 10', ['6', '14', '40'], 1, 'Add 4 to both sides.'),
                self::quiz('Solve: 3x = 27', ['9', '24', '81'], 0, 'Divide both sides by 3.'),
            ]),
        ]);
    }

    private function geometryAndData(): array
    {
        return self::module('Geometry and Data', 'Find area and perimeter, work with angles, and make sense of data.', [
            self::lesson('Area and Perimeter', 'Measure the space inside and around shapes.', ['Measurement and Data', 'Shapes and Spatial Reasoning'], [
                self::video('Around and Inside', "Perimeter is the distance around the outside of a shape. Area is the amount of flat space inside it. For a rectangle, perimeter is 2 times the length plus 2 times the width, and area is length times width.\n\nA rectangle 8 metres long and 5 metres wide has a perimeter of 26 metres, because 8 plus 5 plus 8 plus 5 is 26. Its area is 40 square metres. The area of a triangle is half of the base times the height. Area is measured in square units. Always check which one the question wants.", 95),
                self::quiz('A rectangle is 7 cm long and 3 cm wide. What is its area?', ['10 cm²', '20 cm²', '21 cm²'], 2, '7 × 3 = 21.'),
                self::quiz('What is the perimeter of the same rectangle, 7 cm by 3 cm?', ['20 cm', '21 cm', '10 cm'], 0, '7 + 3 + 7 + 3 = 20.'),
                self::project('Room Designer', 'Design a room and calculate its measurements.', ['Draw a rectangle on squared paper to be a room, 10 squares long and 8 squares wide.', 'Work out its perimeter and its area.', 'Mark where a door and a window go, then draw a rectangle rug and work out its area.', 'How much of the floor is not covered by the rug?']),
            ], 12),

            self::lesson('Angles', 'Measure turns and use angle facts.', ['Shapes and Spatial Reasoning', 'Mathematical Reasoning'], [
                self::video('Measuring Turns', "An angle measures a turn, in degrees. A full turn is 360 degrees. A right angle is 90 degrees, like the corner of a book. A straight line is 180 degrees. Angles less than 90 are acute, those between 90 and 180 are obtuse, and those more than 180 are reflex.\n\nTwo key facts: angles on a straight line add up to 180 degrees, and the angles inside a triangle add up to 180 degrees. So if two angles in a triangle are 50 and 60, the third is 180 minus 110, which is 70 degrees.", 95),
                self::quiz('The angles inside a triangle add up to...', ['90°', '180°', '360°'], 1, 'Every triangle has angles that total 180°.'),
                self::quiz('Two angles of a triangle are 50° and 60°. What is the third?', ['60°', '70°', '80°'], 1, '180 − 50 − 60 = 70.'),
                self::project('Angle Hunt', 'Hunt for angles and measure them.', ['Find five angles around you, such as a book corner, open scissors, or clock hands.', 'Use a corner of paper as a right-angle checker. Classify each angle as acute, right, or obtuse.', 'Draw a triangle, then measure its three angles with a protractor if you have one.', 'Add the angles. How close to 180° is the total?']),
            ], 12),

            self::lesson('Averages and Probability', 'Summarise data and describe chance.', ['Measurement and Data', 'Mathematical Reasoning'], [
                self::video('Make Sense of Data', "Data can be summarised with averages. The mean is the total divided by how many values there are. The median is the middle value when the numbers are in order. The mode is the value that appears most often.\n\nTake the numbers 3, 5, 5, 8, and 9. The mean is 30 divided by 5, which is 6. The median is 5, the middle one. The mode is also 5. Probability measures how likely something is, from 0, which is impossible, to 1, which is certain. The chance of rolling a 3 on a fair dice is 1 out of 6.", 100),
                self::quiz('Find the mean of 4, 6, 8, 10, and 12.', ['8', '10', '6'], 0, 'The total is 40, and 40 ÷ 5 = 8.'),
                self::quiz('What is the mode of 2, 3, 3, 4, 7, 3, 9?', ['4', '3', '7'], 1, '3 appears most often.'),
                self::project('Survey and Summarise', 'Collect data and describe it.', ['Ask ten people a number question, such as how many hours they slept last night.', 'Write the numbers in order.', 'Calculate the mean, the median, and the mode.', 'Draw a bar chart and write two sentences about what the data shows.']),
            ], 12),

            self::checkup('Module 4 Check-Up', 'Show what you know about geometry and data.', ['Measurement and Data', 'Shapes and Spatial Reasoning'], [
                self::quiz('What is the perimeter of a square with side 6 cm?', ['12 cm', '24 cm', '36 cm'], 1, '4 × 6 = 24.'),
                self::quiz('A right angle measures...', ['180°', '45°', '90°'], 2, 'A right angle is 90°.'),
                self::quiz('What is the median of 2, 5, and 9?', ['5', '9', '2'], 0, 'The middle value is 5.'),
                self::quiz('A fair coin is flipped. What is the probability of heads?', ['1/4', '1/2', '1'], 1, 'There are two equally likely outcomes.'),
            ]),
        ]);
    }

    private function finalQuest(): array
    {
        return self::module('Final Quest: Capstone', 'Run your own maths investigation, then take the final test.', [
            self::lesson('Capstone: Maths in the Real World', 'Use several ideas to solve a real problem.', ['Problem Solving', 'Mathematical Reasoning', 'Number Sense'], [
                self::video('Capstone Brief', "Time for your capstone. Choose a real situation, like planning a party, designing a garden, or running a small business, and use at least four ideas from this course. For example, you could use percentages, ratio, area, averages, and equations.\n\nDefine the problem, collect or invent the numbers, solve it step by step, and check your answers. Then explain your thinking, because explaining is what real mathematicians do. Show every step so that someone else can follow your reasoning.", 90),
                self::project('My Maths Investigation', 'Plan and solve a real-world maths problem.', ['Choose a real situation and write the problem as a question.', 'List the numbers and information you will use.', 'Use at least four ideas from the course, such as percentages, ratio, area, averages, or an equation.', 'Show every step of your working.', 'Check your answers by estimating or using the opposite operation, and write a conclusion.']),
                self::aiChat('Explain It to Nova', 'Explain your investigation to Nova and respond to one question about your reasoning.', 'Tell Nova about your investigation. Which maths ideas did you use? How did you check your answers?', self::NOVA . ' Ask which ideas were used and how answers were checked, and ask one probing question.'),
            ], 15),

            self::lesson('Final Test: Maths Masters', 'Answer ten questions to prove you are a Maths Master!', ['Number Sense', 'Mathematical Reasoning'], [
                self::quiz('Which is the smallest number?', ['-3', '-12', '0'], 1, '-12 is furthest left.'),
                self::quiz('Which is a prime number?', ['39', '41', '45'], 1, '41 has only two factors.'),
                self::quiz('12 − 2 × 3 = ?', ['6', '30', '18'], 0, 'Multiply first: 2 × 3 = 6, then 12 − 6 = 6.'),
                self::quiz('Simplify 15/20.', ['1/2', '5/6', '3/4'], 2, 'Divide both by 5.'),
                self::quiz('What is 20% of 150?', ['20', '30', '15'], 1, '10% is 15, so 20% is 30.'),
                self::quiz('Simplify the ratio 12:18 as far as possible.', ['6:9', '3:4', '2:3'], 2, 'Divide both parts by 6.'),
                self::quiz('Solve: 4x − 3 = 17', ['5', '3.5', '20'], 0, '4x = 20, so x = 5.'),
                self::quiz('A rectangle is 9 m by 4 m. What is its area?', ['36 m²', '26 m²', '13 m²'], 0, '9 × 4 = 36.'),
                self::quiz('The angles inside a triangle add up to...', ['90°', '360°', '180°'], 2, 'A triangle always has 180°.'),
                self::quiz('What is the mean of 5, 7, 9, 11, and 13?', ['7', '9', '11'], 1, 'The total is 45, and 45 ÷ 5 = 9.'),
            ], 15),
        ]);
    }
}