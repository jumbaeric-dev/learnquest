<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class CodingRoboticsEngineeringAges10To14Seeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a friendly learning buddy for learners aged 10 to 14. Be clear, honest, and encouraging, keep answers short, and say when you are not sure. Do not write complete homework or full programs for the learner; give hints and feedback instead.';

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
                'Code Creators: Programming Foundations',
                'Learn the ideas behind every programming language: algorithms, binary, variables, data types, conditions, loops, functions, debugging, and project design. Written in plain pseudocode, so it works with any language you try later.',
                '10-14',
                [$this->howComputersThink(), $this->variablesAndData(), $this->controlFlow(), $this->functionsAndDesign(), $this->finalQuest()]
            ),
        ];
    }

    private function howComputersThink(): array
    {
        return self::module('How Computers Think', 'Plan algorithms, understand binary, and write pseudocode.', [
            self::lesson('Algorithms and Flowcharts', 'Design clear step-by-step procedures and draw them as flowcharts.', ['Algorithms and Sequencing', 'Computational Thinking'], [
                self::video('Thinking in Algorithms', "An algorithm is a precise, step-by-step procedure for solving a problem. Good algorithms are clear, ordered, and finite, which means they eventually end. Programmers often draw flowcharts first: ovals for start and end, rectangles for actions, and diamonds for yes-or-no decisions. Before you write a single line of code, plan the algorithm. A recipe, a bus route, and a morning routine are all algorithms. Today you will learn to design them like an engineer.", 90),
                self::quiz('In a flowchart, which shape usually shows a yes-or-no decision?', ['Oval', 'Rectangle', 'Diamond'], 2, 'Diamonds show decisions.'),
                self::quiz('Which is NOT a feature of a good algorithm?', ['Clear steps', 'Steps in a useful order', 'It never ends'], 2, 'A good algorithm is finite.'),
                self::challenge('Flowchart a Routine', 'Choose a routine such as making toast. Draw a flowchart with a start, at least four action steps, and one decision diamond (for example, is the toast brown enough?). Test it by following it exactly. Where did it get confusing?', 'medium'),
            ], 12),

            self::lesson('Binary: The Language of Computers', 'See how computers store numbers and data with only 0 and 1.', ['Coding Fundamentals', 'Data Awareness'], [
                self::video('Zeros and Ones', "Computers store everything as bits, tiny switches that are either off, 0, or on, 1. A group of bits can represent numbers, letters, colours, and sounds. Binary is a number system with only two digits. Place values double as you move left: 1, 2, 4, 8, 16. So binary 101 means 4 plus 0 plus 1, which is 5. And binary 1000 is 8. Counting in binary is a great way to see how computers represent data.", 90),
                self::quiz('What is binary 110 in ordinary numbers?', ['5', '6', '7'], 1, '4 + 2 + 0 = 6.'),
                self::quiz('How many different digits does binary use?', ['Ten', 'Eight', 'Two'], 2, 'Binary uses only 0 and 1.'),
                self::challenge('Binary Bracelet', 'Write your age in binary using the place values 16, 8, 4, 2, and 1. Then write the numbers 1 to 10 in binary and look for a pattern. Check each answer by adding the place values.', 'medium'),
            ], 12),

            self::lesson('Writing Pseudocode', 'Plan programs in clear, structured plain language.', ['Algorithms and Sequencing', 'Coding Fundamentals'], [
                self::video('Plan Before You Code', "Pseudocode is a way to write algorithm steps in plain, structured language before using a real programming language. A computer does not run it, but it helps you think clearly. For example: SET total to 0, REPEAT 3 times: ADD 5 to total, then DISPLAY total. Can you work out what it displays? Total starts at 0, then becomes 5, 10, and 15. It displays 15. Good pseudocode is short, ordered, and unambiguous.", 90),
                self::quiz('What is pseudocode?', ['A programming language only computers understand', 'Plain-language steps used to plan an algorithm', 'A type of computer virus'], 1, 'Pseudocode plans an algorithm in plain language.'),
                self::quiz('SET total to 0; REPEAT 3 times: ADD 5 to total; DISPLAY total. What is displayed?', ['5', '15', '3'], 1, '0 + 5 + 5 + 5 = 15.'),
                self::challenge('Pseudocode a Game', 'Write pseudocode for a simple guessing game where the computer picks a number from 1 to 10 and you get three guesses. Include a repeat and an if. Trade with a friend and trace through each other\'s pseudocode to find any bugs.', 'medium'),
            ], 12),
        ]);
    }

    private function variablesAndData(): array
    {
        return self::module('Variables and Data', 'Store, change, and combine data with variables, data types, and operators.', [
            self::lesson('Variables', 'Store values in named boxes and update them.', ['Variables and Data', 'Coding Fundamentals'], [
                self::video('Boxes With Names', "A variable is a named place in memory that stores a value. Think of a labelled box. The label is the variable name, and the thing inside is the value. In code, score = 10 puts 10 in the box called score. Later you can change it: score = score + 5 makes score become 15. The right side is worked out first, then the result is stored back in the box. Good variable names describe what they hold, like player_name or lives_left.", 90),
                self::quiz('score = 10; score = score + 5. What is score now?', ['10', '5', '15'], 2, '10 + 5 = 15.'),
                self::quiz('Which is the best variable name for the number of lives a player has?', ['x', 'lives_left', 'thing1'], 1, 'Good names describe the value.'),
                self::challenge('Trace the Variables', 'Trace this program by hand with a table: a = 4; b = 7; a = a + b; b = a - 3. Write the values of a and b after each line. Then change the starting numbers and predict the results before checking.', 'medium'),
            ], 12),

            self::lesson('Data Types', 'Tell numbers, text, and true/false values apart.', ['Variables and Data', 'Coding Fundamentals'], [
                self::video('Numbers, Text, and Truth', "Variables can hold different types of data. Numbers, like 42 or 3.5. Text, called strings, like hello, written in quotes. And booleans, which are either True or False. Types matter. Adding two numbers, 2 plus 3, gives 5. But adding two strings joins them: cat plus dog gives catdog. And the text 5 in quotes is not the same as the number 5. Knowing the type tells you what you can do with a value.", 90),
                self::quiz('Which data type is either True or False?', ['String', 'Boolean', 'Number'], 1, 'Booleans are True or False.'),
                self::quiz('In many languages, what does joining the strings cat and dog produce?', ['catdog', 'cat dog (a space is added automatically)', 'An error every time'], 0, 'Joining strings glues them together.'),
                self::challenge('Sort the Data', 'Write down ten pieces of information about yourself or a game character, such as age, name, has a pet, and score. Decide the data type of each (number, string, or boolean) and explain your choice. Then write them as variables.', 'medium'),
            ], 12),

            self::lesson('Operators and Expressions', 'Calculate with arithmetic and the remainder operator.', ['Variables and Data', 'Problem Solving'], [
                self::video('Computing With Code', "Operators are symbols that act on values. Plus, minus, star for multiply, and slash for divide are arithmetic operators. A special one is the remainder operator, often written with a percent sign. 7 percent 3 is 1, because 7 divided by 3 is 2 with 1 left over. Remainders are great for checking if a number is even: if n percent 2 equals 0, n is even. Order of operations still applies. Multiplication happens before addition, so 2 plus 3 times 4 is 14.", 95),
                self::quiz('What is 17 % 5 (the remainder when 17 is divided by 5)?', ['3', '2', '4'], 1, '17 = 3 x 5 + 2.'),
                self::quiz('What is the value of 2 + 3 * 4?', ['20', '14', '24'], 1, 'Multiply first: 3 x 4 = 12, then add 2.'),
                self::challenge('Even or Odd Detective', 'Use the remainder operator to work out whether each number is even or odd without dividing: 18, 25, 40, 77, and 100. Write the expression for each (like 18 % 2) and its result. Then invent a rule using remainders to find multiples of 5.', 'medium'),
            ], 12),
        ]);
    }

    private function controlFlow(): array
    {
        return self::module('Control Flow', 'Make programs decide and repeat with conditions and loops.', [
            self::lesson('Conditions', 'Use comparisons and logic to choose what runs.', ['Conditions and Logic', 'Coding Fundamentals'], [
                self::video('If and Else in Code', "A condition is a question that is either True or False. Comparison operators build conditions: equals equals, not equals, greater than, and less than. In code: if score is greater than 10, print You win, else print Keep trying. Only one branch runs. You can also combine conditions with and, or, and not. For example, age greater than 9 and age less than 15 is only true when both parts are true.", 90),
                self::quiz('score = 8. Which condition is True?', ['score > 10', 'score < 10', 'score == 10'], 1, '8 is less than 10.'),
                self::quiz('age = 12. Is (age > 9 and age < 15) True or False?', ['True', 'False', 'It causes an error'], 0, 'Both parts are true.'),
                self::challenge('Ticket Machine', 'Write pseudocode for a ticket machine that charges 2 coins for children under 12, 4 coins for ages 12 to 64, and 3 coins for ages 65 and over. Test it with the ages 5, 12, 64, and 65. Did every age get exactly one price?', 'medium'),
            ], 12),

            self::lesson('Loops', 'Repeat code with for loops and while loops.', ['Loops and Repetition', 'Coding Fundamentals'], [
                self::video('Loops That Count', "A for loop repeats a block a set number of times, and a while loop repeats as long as a condition stays true. For example: for i from 1 to 3, print i. It prints 1, then 2, then 3. A loop needs a way to end. If a while loop's condition never becomes false, it runs forever. That is an infinite loop, a classic bug. Tracing a loop means following each pass and writing down the variable values.", 90),
                self::quiz('total = 0; for i from 1 to 4: total = total + i. What is total at the end?', ['8', '10', '4'], 1, '1 + 2 + 3 + 4 = 10.'),
                self::quiz('What is an infinite loop?', ['A loop that runs once', 'A very fast loop', 'A loop that never ends because its condition never becomes false'], 2, 'It never stops running.'),
                self::challenge('Trace the Loop', 'Trace this pseudocode with a table: count = 10; while count > 4: count = count - 3. Record count after each pass. How many times does the loop run, and what is the final value?', 'medium'),
            ], 12),

            self::lesson('Loops Meet Conditions', 'Combine loops and conditions to solve a classic puzzle.', ['Loops and Repetition', 'Conditions and Logic', 'Problem Solving'], [
                self::video('FizzBuzz Thinking', "Real programs often put conditions inside loops. A famous practice puzzle goes like this: count from 1 to 15. If a number is divisible by 3, print Fizz. If it is divisible by 5, print Buzz. If it is divisible by both 3 and 5, print FizzBuzz. Otherwise print the number. To check divisibility, use the remainder operator. Check the both-case first, or Fizz and Buzz would catch it too early! The order of conditions matters.", 95),
                self::quiz('In the FizzBuzz puzzle, what should be printed for 15?', ['Fizz', 'Buzz', 'FizzBuzz'], 2, '15 is divisible by both 3 and 5.'),
                self::quiz('In the puzzle, what should be printed for 10?', ['Buzz', 'Fizz', '10'], 0, '10 is divisible by 5 but not 3.'),
                self::challenge('Write Your Own FizzBuzz', 'Change the puzzle: use 2 and 7 with the words Ping and Pong, and print PingPong when both apply. Write the pseudocode, then list the output for the numbers 1 to 14. Which number prints PingPong?', 'medium'),
            ], 12),
        ]);
    }

    private function functionsAndDesign(): array
    {
        return self::module('Functions, Debugging, and Design', 'Reuse code with functions, hunt bugs methodically, and plan a project.', [
            self::lesson('Functions', 'Package code into reusable, named blocks.', ['Functions and Reuse', 'Coding Fundamentals'], [
                self::video('Build Your Own Commands', "A function is a named block of code that does a job. You define it once and use it many times. Functions can take inputs, called parameters, and send back a result. For example, define double(n) that returns n times 2. Then double(4) gives 8 and double(10) gives 20. Functions make programs shorter, easier to read, and easier to fix, because a change in one place updates everywhere it is used. This idea is called reuse.", 90),
                self::quiz('double(n) returns n * 2. What is double(7)?', ['9', '14', '27'], 1, '7 x 2 = 14.'),
                self::quiz('What is a parameter?', ['A bug in a program', 'An input a function receives', 'A kind of loop'], 1, 'Parameters are inputs to a function.'),
                self::challenge('Design a Function', 'Describe a function called area(width, height) that returns the area of a rectangle. Write its pseudocode, then use it to find the areas of three rectangles you choose. Why is it better to write the function once than to repeat the calculation?', 'medium'),
            ], 12),

            self::lesson('Debugging Strategies', 'Find and fix bugs with a repeatable method.', ['Debugging and Testing', 'Problem Solving'], [
                self::video('Hunt the Bug', "Debugging is a skill you can practise. First, reproduce the bug so you know exactly when it happens. Second, trace the code by hand, or add print statements to see values as the program runs. Third, narrow it down: which line first gives a wrong value? Fourth, fix one thing at a time, then test again. A famous technique is rubber duck debugging: explain your code line by line to a rubber duck, or a friend, and the mistake often shows itself. Bugs are normal, and good debuggers are patient.", 95),
                self::quiz('What is the best first step when you find a bug?', ['Delete everything and start over', 'Reproduce it so you know exactly when it happens', 'Ignore it'], 1, 'Reproduce the bug first.'),
                self::quiz('What is rubber duck debugging?', ['Explaining your code step by step to find the mistake', 'A game with a toy duck', 'Replacing your computer'], 0, 'Explaining line by line reveals mistakes.'),
                self::challenge('Debug This', 'This program should add the numbers 1 to 5: total = 0; for i from 1 to 5: total = i. Find the bug, explain what total ends up as, and write the corrected line. Then write a bug of your own for a friend to find.', 'medium'),
            ], 12),

            self::lesson('Design a Project', 'Break big ideas into parts you can build and test.', ['Engineering Design', 'Computational Thinking'], [
                self::video('Break It Down', "Big projects feel easier when you decompose them: break them into small parts. Say you want to build a quiz game. The parts might be: store the questions, ask one question, check the answer, keep the score, and show the final result. Then plan the order, build one part at a time, and test each part before adding the next. Programmers also write down requirements, what the program must do, so they know when it is finished. Good design saves hours of debugging.", 90),
                self::quiz('What does decomposing a problem mean?', ['Making it bigger', 'Deleting it', 'Breaking it into smaller, easier parts'], 2, 'Decomposing means splitting into parts.'),
                self::quiz('Why test each part before adding the next?', ['To make it slower', 'So bugs are found early and are easier to fix', 'Testing is never needed'], 1, 'Early testing keeps bugs easy to find.'),
                self::challenge('Decompose It', 'Pick a program you would love to make, such as a quiz, a pet simulator, or a maze. List its parts (at least five). Put the parts in a build order and say how you would test each one. Write two requirements that tell you when the program is finished.', 'medium'),
            ], 12),
        ]);
    }

    private function finalQuest(): array
    {
        return self::module('Final Quest: Capstone', 'Plan a complete program, then take the final test.', [
            self::lesson('Capstone: Plan Your Program', 'Plan a complete program using everything you have learned.', ['Engineering Design', 'Computational Thinking', 'Problem Solving'], [
                self::video('Capstone Brief', "It is time for your capstone! You will plan a complete program using everything you have learned: variables to store data, conditions to make decisions, loops to repeat, and functions to reuse code. Start with the problem and the users, then write requirements. Decompose the program into parts, write pseudocode, and design tests. You do not have to build it today. Planning like this is what professional engineers do before they write a single line of code.", 90),
                self::project('My Program Plan', 'Plan a program on paper like a professional engineer.', ['Describe the problem and who the program is for.', 'Write three requirements that say what it must do.', 'List the parts of the program in build order.', 'Write pseudocode that uses a variable, a condition, a loop, and a function.', 'Design three tests with the result you expect from each.']),
                self::aiChat('Review Your Plan With Nova', 'Share your program plan with Nova and ask for one improvement idea.', 'Tell Nova about your program plan. Ask: What could go wrong? What test should I add?', self::NOVA . ' Give one specific, useful suggestion and one follow-up question.'),
            ], 15),

            self::lesson('Final Test: Code Creators', 'Answer ten questions to prove you are a Code Creator!', ['Coding Fundamentals', 'Computational Thinking'], [
                self::quiz('Which flowchart shape shows a decision?', ['Rectangle', 'Diamond', 'Oval'], 1, 'Diamonds show decisions.'),
                self::quiz('What is binary 101 in ordinary numbers?', ['3', '5', '7'], 1, '4 + 0 + 1 = 5.'),
                self::quiz('x = 6; x = x * 2. What is x?', ['12', '8', '62'], 0, '6 x 2 = 12.'),
                self::quiz('Which of these is a boolean value?', ['42', 'hello', 'True'], 2, 'Booleans are True or False.'),
                self::quiz('What is 14 % 4?', ['3', '2', '4'], 1, '14 = 3 x 4 + 2.'),
                self::quiz('total = 0; for i from 1 to 3: total = total + i. What is total at the end?', ['3', '9', '6'], 2, '1 + 2 + 3 = 6.'),
                self::quiz('What happens if a while loop\'s condition never becomes False?', ['It runs forever (an infinite loop)', 'It stops after ten times', 'The computer turns off'], 0, 'That is an infinite loop.'),
                self::quiz('triple(n) returns n * 3. What is triple(5)?', ['8', '15', '35'], 1, '5 x 3 = 15.'),
                self::quiz('What is the best first step when you find a bug?', ['Add more features', 'Delete the program', 'Reproduce it so you know when it happens'], 2, 'Reproduce the bug first.'),
                self::quiz('Why decompose a big problem?', ['It makes smaller, easier parts to build and test', 'It makes the program longer for no reason', 'It removes the need for planning'], 0, 'Small parts are easier to build and test.'),
            ], 15),
        ]);
    }
}