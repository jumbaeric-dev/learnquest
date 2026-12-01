<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class AIFutureIntelligenceWorldSeeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a friendly learning buddy for children aged 6 to 9. Answer in two or three short, simple sentences and finish with one friendly question. Always be honest that you are an AI and can make mistakes.';

    protected function worldSlug(): string
    {
        return 'ai-future-intelligence';
    }

    /**
     * Add https video links here, keyed by the video activity title,
     * or paste them into the Video URL field in Filament.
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
                'AI Explorers: Meet Smart Machines',
                'Discover what artificial intelligence is, how machines learn from examples, why AI sometimes makes mistakes, and how to use AI safely, kindly, and smartly.',
                '6-9',
                [
                    $this->whatIsAi(),
                    $this->howMachinesLearn(),
                    $this->whenAiGetsItWrong(),
                    $this->talkingWithAi(),
                    $this->finalQuest(),
                ]
            ),
        ];
    }

    private function whatIsAi(): array
    {
        return self::module(
            'What Is AI?',
            'Spot AI in everyday life, learn how it differs from normal programs, and see how people and machines work best together.',
            [
                self::lesson(
                    'Smart Machines Around Us',
                    'Find out what AI is and where you meet it every day.',
                    ['AI Literacy', 'Curiosity and Questioning'],
                    [
                        self::video(
                            'Spot the Smart Machine',
                            "Hello, explorers! Have you ever asked a voice assistant to play a song, or seen a map app find the fastest way home? Those are examples of artificial intelligence, or AI for short. AI is a computer system that can do tasks that usually need human thinking, like understanding speech, recognising pictures, or making suggestions.\n\nAI is all around us. A video app suggests shows you might like. A phone camera finds faces to focus on. A translation app turns one language into another.\n\nBut AI is not magic, and it is not alive. It is a tool made by people. Today we will become AI spotters and find the smart machines hiding in everyday life!",
                            90
                        ),
                        self::quiz(
                            'What does AI stand for?',
                            ['Always Inside', 'Artificial Intelligence', 'Awesome Internet'],
                            1,
                            'AI stands for artificial intelligence.'
                        ),
                        self::quiz(
                            'Which of these uses AI?',
                            ['A paper clip', 'A wooden chair', 'A map app that finds the fastest route'],
                            2,
                            'A map app uses AI to suggest routes.'
                        ),
                        self::project(
                            'AI Spotter',
                            'Go on an AI hunt at home or school with a grown-up.',
                            [
                                'Look for five things that might use AI, such as a voice assistant, a phone camera, a video app, a map app, or a translation app.',
                                'For each one, write what job the AI does.',
                                'Write how it helps people.',
                                'Remember: a toaster is not AI. It follows one fixed rule and never learns.',
                            ]
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'AI or Normal Program?',
                    'Learn how AI learning from examples differs from programs that follow exact rules.',
                    ['AI Literacy', 'Computational Thinking'],
                    [
                        self::video(
                            'Rules or Learning?',
                            "Remember programs from coding? A normal program follows the exact steps a programmer wrote. A calculator always follows the same rules to add numbers.\n\nAI is different. Instead of writing every rule, people show the computer lots of examples, and the computer finds patterns by itself. This is called machine learning. To spot a cat in a photo, nobody writes rules about whiskers and ears. We show the computer thousands of cat photos, and it learns what cats usually look like.\n\nSo normal programs follow rules, and AI learns patterns from examples. Let's see if you can tell them apart!",
                            85
                        ),
                        self::quiz(
                            'How does an AI learn to spot cats in photos?',
                            ['By being told every single rule', 'By looking at lots of example photos', 'By sleeping'],
                            1,
                            'It learns patterns from many examples.'
                        ),
                        self::quiz(
                            'What is machine learning?',
                            ['Machines going to a classroom', 'A robot that cooks', 'Computers finding patterns in lots of examples'],
                            2,
                            'Machine learning means finding patterns in examples.'
                        ),
                        self::aiChat(
                            'Ask Nova How It Learns',
                            'Ask Nova how computers learn from examples.',
                            'Ask Nova: How do computers learn from examples? Can you explain it using cats and dogs?',
                            self::NOVA . ' Explain machine learning using simple animal examples.'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'People and Machines',
                    'Discover what AI is good at, what people are good at, and why teamwork works.',
                    ['AI Literacy', 'Critical Thinking'],
                    [
                        self::video(
                            'Better Together',
                            "AI is amazing at some jobs. It can look through millions of photos very fast, and it never gets tired. But people are amazing at other things! You can feel happy, sad, or brave. You can be kind, tell a joke, make up a new game, and understand how a friend feels. AI does not feel anything. It has no real feelings, hobbies, or family.\n\nThe best idea is teamwork. A doctor and an AI tool can work together. The AI helps look at scans, and the doctor decides how to care for the patient.\n\nMachines are great helpers, and people stay in charge. Let's find out who is best at what!",
                            85
                        ),
                        self::quiz(
                            'Which is something people do better than AI?',
                            ['Searching millions of photos quickly', 'Understanding how a friend truly feels', 'Working without getting tired'],
                            1,
                            'People understand and share real feelings.'
                        ),
                        self::quiz(
                            'Who should stay in charge of important decisions?',
                            ['Nobody', 'Only the machine', 'People, with machines as helpers'],
                            2,
                            'People stay in charge and use AI as a helper.'
                        ),
                        self::project(
                            'Me and My AI Helper',
                            'Compare what AI and people are good at.',
                            [
                                'Draw a chart with two columns: Good at for AI, and Good at for people.',
                                'Add at least four ideas to each column.',
                                'Circle one job where people and AI could work as a team.',
                                'Share your chart with someone at home.',
                            ]
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 1 Check-Up',
                    'Show what you know about AI, programs, and people.',
                    ['AI Literacy'],
                    [
                        self::quiz(
                            'What is AI?',
                            ['A computer system that can do tasks that usually need human thinking', 'A kind of paper', 'A type of fruit'],
                            0,
                            'AI does tasks that usually need human thinking.'
                        ),
                        self::quiz(
                            'Which one uses AI?',
                            ['A pencil', 'A voice assistant', 'A cup'],
                            1,
                            'A voice assistant uses AI.'
                        ),
                        self::quiz(
                            'Normal programs follow exact rules. How does AI learn?',
                            ['By magic', 'By wishing', 'From examples and patterns'],
                            2,
                            'AI finds patterns in examples.'
                        ),
                        self::quiz(
                            'Does AI have real feelings like people do?',
                            ['No, it is a tool made by people', 'Yes, exactly like a person', 'Yes, but only at night'],
                            0,
                            'AI is a tool and has no real feelings.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function howMachinesLearn(): array
    {
        return self::module(
            'How Machines Learn',
            'See how AI is trained with examples, why data matters, and how patterns lead to predictions.',
            [
                self::lesson(
                    'Learning From Examples',
                    'Train an AI to tell cats from dogs.',
                    ['Machine Learning Basics', 'AI Literacy'],
                    [
                        self::video(
                            'Cat or Dog?',
                            "Let's train an AI! Imagine we want it to tell cats from dogs. First, we gather lots of photos and label each one: this is a cat, this is a dog. These examples are called training data. The computer studies the photos and looks for patterns, like pointy ears or long snouts.\n\nAfter training, we test it with a new photo it has never seen. If it says cat and it is a cat, hooray! If it gets it wrong, we can give it more and better examples.\n\nThe more good, different examples an AI sees, the better it usually learns, just like you get better at reading with lots of practice!",
                            90
                        ),
                        self::quiz(
                            'What do we call the examples an AI learns from?',
                            ['A game score', 'Training data', 'A recipe book'],
                            1,
                            'Examples used to teach an AI are training data.'
                        ),
                        self::quiz(
                            'After training, how do we test an AI?',
                            ['Show it a new photo it has never seen', 'Ask it to dance', 'Switch it off'],
                            0,
                            'We test it on examples it has not seen before.'
                        ),
                        self::project(
                            'Be the AI Trainer',
                            'Act out how an AI learns from examples.',
                            [
                                'Draw five fruit cards and five not-fruit cards, such as a shoe or a cup.',
                                'Show the cards one by one to a friend who has not seen them, saying fruit or not fruit.',
                                'Test your friend with three new cards.',
                                'Talk about how they did and what examples would help them learn better.',
                            ]
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Data: Food for AI',
                    'Learn what data is and why variety matters.',
                    ['Data Awareness', 'AI Literacy'],
                    [
                        self::video(
                            'What Is Data?',
                            "Data is information. Numbers, words, pictures, and sounds can all be data. Your height is data. A photo of your dog is data. The list of songs you like is data.\n\nAI needs data to learn, a bit like you need food to grow. But the kind of data matters. If an AI only sees photos of dogs in sunny parks, it may get confused by a dog indoors at night. Good data is accurate and has lots of variety.\n\nAnd remember, data about people can be private. Before sharing it, always ask a trusted grown-up. Let's explore data!",
                            80
                        ),
                        self::quiz(
                            'Which of these is data?',
                            ['A cold wind', 'A table showing how tall five plants are', 'A sleepy yawn'],
                            1,
                            'A table of measurements is data.'
                        ),
                        self::quiz(
                            'Why does an AI need many different examples?',
                            ['So it feels busy', 'So it can sleep', 'So it can handle lots of different situations'],
                            2,
                            'Variety helps AI handle many situations.'
                        ),
                        self::project(
                            'Data Detectives',
                            'Collect and read your own data.',
                            [
                                'Ask five people at home or school what their favourite fruit is.',
                                'Make a tally chart or bar chart of the answers.',
                                'Write down the pattern you see.',
                                'Talk about what an AI might learn from this data, and what should stay private.',
                            ]
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Patterns and Predictions',
                    'Spot patterns and make predictions like an AI does.',
                    ['Machine Learning Basics', 'Computational Thinking'],
                    [
                        self::video(
                            'Finding the Pattern',
                            "Patterns are things that repeat in a predictable way. Look: red, blue, red, blue, red. What comes next? Blue! You found the pattern and made a prediction.\n\nAI does this too, but with huge amounts of data. A weather app looks at patterns in past weather to predict tomorrow's weather. A video app looks at patterns in what you watched to predict what you might enjoy.\n\nPredictions are not promises. They can be wrong, because patterns can change. That is why smart people check AI predictions. Let's practise spotting patterns!",
                            80
                        ),
                        self::quiz(
                            'What comes next? Circle, square, circle, square, circle, ...',
                            ['Triangle', 'Circle', 'Square'],
                            2,
                            'The pattern repeats circle, square.'
                        ),
                        self::quiz(
                            'What is a prediction?',
                            ['A promise that is always true', 'A guess about what will happen, based on patterns', 'A kind of snack'],
                            1,
                            'A prediction is a guess based on patterns, and it can be wrong.'
                        ),
                        self::project(
                            'Pattern Predictor',
                            'Make a pattern and see if someone can predict it.',
                            [
                                'Make a pattern with coloured objects, or with claps and stomps. Repeat it at least four times.',
                                'Ask someone to predict the next three steps.',
                                'Now change the pattern to trick them.',
                                'Talk about what happens to predictions when a pattern changes.',
                            ]
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 2 Check-Up',
                    'Show what you know about training, data, and patterns.',
                    ['Machine Learning Basics', 'Data Awareness'],
                    [
                        self::quiz(
                            'What are the examples used to teach an AI called?',
                            ['Pocket money', 'Training data', 'Game points'],
                            1,
                            'They are called training data.'
                        ),
                        self::quiz(
                            'Why is it good for an AI to see many different examples?',
                            ['It gets sleepy', 'It forgets everything', 'It can handle more situations'],
                            2,
                            'Variety helps AI handle more situations.'
                        ),
                        self::quiz(
                            'Red, blue, red, blue, red. What comes next?',
                            ['Red', 'Blue', 'Green'],
                            1,
                            'The pattern repeats red, blue.'
                        ),
                        self::quiz(
                            'A weather app predicts rain. What is a prediction?',
                            ['A guess based on patterns that can be wrong', 'A promise that is always right', 'A secret'],
                            0,
                            'Predictions are guesses based on patterns.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function whenAiGetsItWrong(): array
    {
        return self::module(
            'When AI Gets It Wrong',
            'Learn that AI makes mistakes, can be unfair, and always needs to be checked.',
            [
                self::lesson(
                    'AI Makes Mistakes',
                    'Find out why AI is not perfect.',
                    ['AI Limitations and Bias Awareness', 'Critical Thinking'],
                    [
                        self::video(
                            'Oops, AI!',
                            "AI can be very helpful, but it is not perfect. A photo app might call a fluffy cloud a sheep. A chatbot might give an answer that sounds sure and confident, but is wrong. It might even make up facts!\n\nWhy? Because AI finds patterns, it does not truly understand the world like people do. It can only use what it learned from its data, and the data might be missing something.\n\nThat is why we never trust AI blindly. If an answer matters, we check it with a trusted grown-up, a book, or a reliable website. Smart explorers always ask: is this right?",
                            80
                        ),
                        self::quiz(
                            'Why can AI make mistakes?',
                            ['It is always tired', 'It finds patterns from data and does not truly understand the world', 'It has too many legs'],
                            1,
                            'AI uses patterns from its data and can miss things.'
                        ),
                        self::quiz(
                            'A chatbot gives an answer that sounds very sure. What should you do if it matters?',
                            ['Check it with a trusted grown-up or a reliable source', 'Believe it without checking', 'Ignore every grown-up'],
                            0,
                            'Important answers should always be checked.'
                        ),
                        self::aiChat(
                            'Test Nova Kindly',
                            'Ask Nova two questions and notice whether its answers are correct and honest.',
                            'Ask Nova a question you already know the answer to, like how many days are in a week. Then ask a tricky question. Did Nova say when it was not sure? What does that teach you about checking answers?',
                            self::NOVA . ' Say clearly when you are not sure and suggest asking a grown-up for tricky questions.'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Fair and Unfair AI',
                    'Learn how missing examples make AI unfair, and how to fix it.',
                    ['AI Limitations and Bias Awareness', 'Empathy'],
                    [
                        self::video(
                            'Fair Play for AI',
                            "Imagine we teach an AI what an apple is, but we only show it red apples. Then we show it a green apple. The AI says, not an apple! That is unfair to green apples. The AI was missing examples. This kind of unfairness is called bias.\n\nBias can happen when the training data leaves some people or things out. A voice assistant trained mostly on one accent may not understand other accents well. That is not fair to the people who speak differently.\n\nThe fix is better, more varied data, and people checking carefully. Fairness matters because AI is used by everyone. Let's be fair-play detectives!",
                            90
                        ),
                        self::quiz(
                            'An AI only saw red apples. It says a green apple is not an apple. What went wrong?',
                            ['Green apples are not real', 'The AI was hungry', 'It was missing examples of green apples'],
                            2,
                            'It never saw green apples, so it was unfair to them.'
                        ),
                        self::quiz(
                            'How can we make an AI fairer?',
                            ['Show it only one kind of example', 'Teach it with varied examples of many kinds of people and things', 'Never check what it does'],
                            1,
                            'Varied examples and careful checking help.'
                        ),
                        self::project(
                            'Fair Data Plan',
                            'Plan fair examples for teaching an AI to spot a happy face.',
                            [
                                'List five different kinds of happy faces, such as different ages, skin tones, hairstyles, and drawing styles.',
                                'Draw six different happy faces.',
                                'Explain why variety makes the AI fairer.',
                                'Share your faces with someone at home.',
                            ]
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Check, Do Not Just Trust',
                    'Learn the Check Three Times rule for AI answers and pictures.',
                    ['Critical Thinking', 'Evidence and Information Literacy'],
                    [
                        self::video(
                            'Check It Out',
                            "When AI tells you something, use the Check Three Times rule. One: ask yourself, does this make sense? Two: look for the answer in a second place, like a book, a teacher, or a trusted website. Three: ask a trusted grown-up if it is important.\n\nAI can also create pictures, voices, and stories that look real but are made up. A picture of a cat flying a rocket might be AI-made. If something looks surprising or too good to be true, stop and check!\n\nBeing a careful checker does not mean AI is bad. It means you are being smart, just like a scientist who tests an idea before believing it.",
                            85
                        ),
                        self::quiz(
                            'What is the Check Three Times rule?',
                            ['Never check anything', 'Check once and always believe it', 'Check if it makes sense, look in a second place, and ask a trusted grown-up if it matters'],
                            2,
                            'Check it three ways before you trust it.'
                        ),
                        self::quiz(
                            'You see a picture of a cat flying a rocket. What is a smart thing to think?',
                            ['It must be real', 'It might be made by AI, so I should check', 'Cats do this all the time'],
                            1,
                            'Surprising pictures might be AI-made, so check them.'
                        ),
                        self::project(
                            'Fact or Fake Hunt',
                            'Practise checking surprising facts with a grown-up.',
                            [
                                'Find three surprising facts from a book, a website, or a chatbot.',
                                'Check each fact in a second place.',
                                'Write true, false, or not sure next to each one.',
                                'Tell a grown-up which check was the trickiest.',
                            ]
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 3 Check-Up',
                    'Show what you know about AI mistakes, fairness, and checking.',
                    ['AI Limitations and Bias Awareness', 'Critical Thinking'],
                    [
                        self::quiz(
                            'Why can AI make mistakes?',
                            ['It is lazy', 'It forgets everything every minute', 'It learns patterns from data and may miss things'],
                            2,
                            'AI learns from data and can miss things.'
                        ),
                        self::quiz(
                            'What is bias in AI?',
                            ['A type of battery', 'Unfairness caused by missing or one-sided examples', 'A fast computer'],
                            1,
                            'Bias is unfairness from missing or one-sided data.'
                        ),
                        self::quiz(
                            'What should you do with an important AI answer?',
                            ['Check it in a second place and ask a trusted grown-up', 'Believe it straight away', 'Hide it'],
                            0,
                            'Check important answers.'
                        ),
                        self::quiz(
                            'How can we make AI fairer?',
                            ['Use only one kind of example', 'Stop people from checking', 'Use varied examples and check carefully'],
                            2,
                            'Variety and checking make AI fairer.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function talkingWithAi(): array
    {
        return self::module(
            'Talking With AI Safely',
            'Understand chatbots, write clear prompts, and follow four safety rules.',
            [
                self::lesson(
                    'Chatbots and Assistants',
                    'Learn what a chatbot is and what it is not.',
                    ['AI Literacy', 'Responsible AI Use'],
                    [
                        self::video(
                            'Who Is Nova?',
                            "A chatbot is a computer program you can talk or type to. A voice assistant is a chatbot you can speak to. In LearnQuest, your learning buddy Nova is a chatbot powered by AI.\n\nChatbots can answer questions, explain ideas, and help you practise. But remember some important truths. A chatbot is a program, not a person. It does not have feelings, a family, or a body. It can make mistakes. And it does not replace real friends, family, and teachers.\n\nWhen something is serious, or you feel upset or unsafe, talk to a trusted grown-up. Let's chat with Nova the smart way!",
                            85
                        ),
                        self::quiz(
                            'What is a chatbot?',
                            ['A real person hiding in your phone', 'A computer program you can talk or type to', 'A pet robot dog'],
                            1,
                            'A chatbot is a computer program.'
                        ),
                        self::quiz(
                            'Who should you talk to if you feel upset or unsafe?',
                            ['Only a chatbot', 'Nobody', 'A trusted grown-up'],
                            2,
                            'Always talk to a trusted grown-up.'
                        ),
                        self::aiChat(
                            'Interview Nova',
                            'Ask Nova three questions about what it is and what it cannot do.',
                            'Ask Nova: Are you a person? What can you help me with? What should I ask a grown-up instead?',
                            self::NOVA . ' Explain that you are an AI chatbot, not a person, and what a grown-up should help with instead.'
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'Prompt Power',
                    'Learn how clear prompts get better answers from AI.',
                    ['Prompting Skills', 'Creative Thinking'],
                    [
                        self::video(
                            'Ask It Clearly',
                            "A prompt is the question or instruction you give to an AI. A good prompt gets a better answer! Compare two prompts. First: tell me about dogs. That is very big and vague. Second: tell me three fun facts about puppies for a seven-year-old, in short sentences. That is clear and specific.\n\nHere is a recipe for a strong prompt. Say what you want. Say who it is for. Say how long it should be, or what style. Add details that matter.\n\nIf the answer is not right, try again with a clearer prompt. And always be polite, and keep private details to yourself. Let's practise prompt power!",
                            85
                        ),
                        self::quiz(
                            'What is a prompt?',
                            ['A prize for winning a game', 'The question or instruction you give to an AI', 'A sleepy time'],
                            1,
                            'A prompt is what you ask or tell an AI.'
                        ),
                        self::quiz(
                            'Which prompt is clearer?',
                            ['Animals', 'Tell me about animals', 'Tell me three fun facts about pandas in short sentences for a seven-year-old'],
                            2,
                            'It says what, who for, and how.'
                        ),
                        self::project(
                            'Prompt Makeover',
                            'Turn vague prompts into clear ones.',
                            [
                                'Improve this prompt: Tell me about space.',
                                'Improve this prompt: Help me with a story.',
                                'Improve this prompt: Draw a thing.',
                                'For each one, add who it is for, how long it should be, and one detail that matters.',
                                'With a grown-up\'s OK, try your best prompt with Nova and see if the answer is better.',
                            ]
                        ),
                    ],
                    10
                ),

                self::lesson(
                    'AI Safety Rules',
                    'Learn four rules for using AI safely, kindly, and honestly.',
                    ['Responsible AI Use', 'Online Privacy and Security'],
                    [
                        self::video(
                            'Stay Safe With AI',
                            "Using AI is fun, and it is smart to follow safety rules. Rule one: keep private things private. Never tell an AI or any website your full name, address, school, phone number, or passwords, and never send photos of yourself unless a trusted grown-up says it is OK.\n\nRule two: be kind. Do not use AI to be mean to others or to trick people.\n\nRule three: be honest. If AI helped with your work, say so, and do your own thinking too.\n\nRule four: tell a trusted grown-up if something feels weird, scary, or confusing. You are never in trouble for asking for help. Follow these four rules and you are an AI safety champion!",
                            95
                        ),
                        self::quiz(
                            'Which is private information you should not share with an AI?',
                            ['Your favourite colour', 'Your favourite animal', 'Your home address'],
                            2,
                            'Your address is private.'
                        ),
                        self::quiz(
                            'An AI answer feels scary or confusing. What should you do?',
                            ['Keep it a secret', 'Tell a trusted grown-up', 'Ask the AI to keep it secret'],
                            1,
                            'Always tell a trusted grown-up.'
                        ),
                        self::project(
                            'My AI Safety Poster',
                            'Make a poster of the four AI safety rules.',
                            [
                                'Write the four rules: keep private things private, be kind, be honest, and tell a trusted grown-up.',
                                'Add a picture for each rule.',
                                'Put your poster near where you use LearnQuest.',
                                'Explain the rules to someone at home.',
                            ]
                        ),
                    ],
                    10
                ),

                self::checkup(
                    'Module 4 Check-Up',
                    'Show what you know about chatbots, prompts, and safety.',
                    ['Responsible AI Use', 'Prompting Skills'],
                    [
                        self::quiz(
                            'A chatbot is...',
                            ['A real person in a box', 'A pet that barks', 'A computer program, not a person'],
                            2,
                            'A chatbot is a program.'
                        ),
                        self::quiz(
                            'Which prompt is clearer?',
                            ['Tell me about stuff', 'Give me three tips for brushing teeth for a six-year-old', 'Teeth'],
                            1,
                            'It says what you want and who it is for.'
                        ),
                        self::quiz(
                            'Which should you never share with an AI?',
                            ['Your favourite food', 'A fact about space', 'Your password'],
                            2,
                            'Passwords are private.'
                        ),
                        self::quiz(
                            'If an AI says something that scares you, you should...',
                            ['Tell a trusted grown-up', 'Hide it', 'Keep chatting'],
                            0,
                            'Tell a trusted grown-up.'
                        ),
                    ]
                ),
            ]
        );
    }

    private function finalQuest(): array
    {
        return self::module(
            'Final Quest: Your AI Helper',
            'Design your own fair and safe AI helper, then take the final test.',
            [
                self::lesson(
                    'Design a Helper AI',
                    'Invent an AI helper on paper and think about fairness and safety.',
                    ['AI Literacy', 'Creative Thinking', 'Responsible AI Use'],
                    [
                        self::video(
                            'Invent an AI Helper',
                            "You know so much about AI now! It is time to invent your own AI helper, on paper. First, choose a problem it could help with, like a robot that helps sort recycling or an app that helps you learn spelling. Next, decide what data it would need to learn from, and make sure the data is varied and fair. Then think: what could go wrong? Could it make mistakes? Could it be unfair? Finally, add a safety rule, like keeping private information safe and having a grown-up check important answers.\n\nGreat inventors think about helping people, being fair, and staying safe. Ready to design?",
                            95
                        ),
                        self::project(
                            'My AI Helper Design',
                            'Design your own AI helper on paper.',
                            [
                                'Give your AI helper a name and say what problem it solves.',
                                'List three kinds of data it would learn from.',
                                'Write two things that could go wrong.',
                                'Write one way to make it fair, and one safety rule.',
                                'Draw your AI helper.',
                            ]
                        ),
                        self::aiChat(
                            'Pitch Your Helper to Nova',
                            'Describe your AI helper to Nova and answer one question about fairness or safety.',
                            'Tell Nova about your AI helper. What problem does it solve? How will you keep it fair and safe?',
                            self::NOVA . ' Celebrate the child\'s idea and ask one thoughtful question about fairness or safety.'
                        ),
                    ],
                    12
                ),

                self::lesson(
                    'Final Quest: AI Explorer Test',
                    'Answer eight questions to show you are an AI Explorer!',
                    ['AI Literacy', 'Responsible AI Use'],
                    [
                        self::quiz(
                            'What does AI stand for?',
                            ['Amazing Internet', 'Always Interesting', 'Artificial Intelligence'],
                            2,
                            'AI stands for artificial intelligence.'
                        ),
                        self::quiz(
                            'How does a machine learning AI learn?',
                            ['From magic', 'From examples and patterns in data', 'By being switched off'],
                            1,
                            'It finds patterns in examples.'
                        ),
                        self::quiz(
                            'An AI only saw red apples and says a green apple is not an apple. What is this an example of?',
                            ['A perfect answer', 'A new fruit', 'Bias from missing examples'],
                            2,
                            'Missing examples cause bias.'
                        ),
                        self::quiz(
                            'What should you do with an important answer from AI?',
                            ['Check it in a second place and ask a trusted grown-up', 'Believe it straight away', 'Never ask anyone'],
                            0,
                            'Check important answers.'
                        ),
                        self::quiz(
                            'What is a prompt?',
                            ['A kind of battery', 'The question or instruction you give to an AI', 'A bedtime story'],
                            1,
                            'A prompt is your question or instruction.'
                        ),
                        self::quiz(
                            'Which is private information?',
                            ['The weather', 'Your favourite colour', 'Your password'],
                            2,
                            'Passwords are private.'
                        ),
                        self::quiz(
                            'Who is best at feeling kind and understanding a friend\'s feelings?',
                            ['People', 'AI', 'A toaster'],
                            0,
                            'People understand real feelings.'
                        ),
                        self::quiz(
                            'What should you do if an AI chat makes you feel upset or unsafe?',
                            ['Keep chatting', 'Tell a trusted grown-up', 'Hide it'],
                            1,
                            'Tell a trusted grown-up.'
                        ),
                    ],
                    12
                ),
            ]
        );
    }
}