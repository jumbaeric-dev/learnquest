<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class AIFutureIntelligenceAges3To5Seeder extends WorldContentSeeder
{
    protected function worldSlug(): string
    {
        return 'ai-future-intelligence';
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
                'Little Explorers: Smart Helpers',
                'A gentle, play-based first look at smart machines for ages 3 to 5, best enjoyed with a grown-up. Children learn what smart helpers are, how they learn from examples, and how to stay safe and kind.',
                '3-5',
                [$this->smartHelpers(), $this->teachingAHelper(), $this->safeAndKind(), $this->showWhatYouKnow()]
            ),
        ];
    }

    private function smartHelpers(): array
    {
        return self::module('Smart Helpers Around Us', 'Meet smart helpers and learn how they are different from people.', [
            self::lesson('What Is a Smart Helper?', 'Learn that smart helpers are machines made by people.', ['AI Literacy'], [
                self::video('Smart Helpers', "Hello, little explorer! Some machines can do smart jobs. A phone can hear you say play a song, and then it plays music! A smart helper is a machine that helps us. It is not alive, and it is not a real person. People make smart helpers. Can you think of a helper that talks, like a voice on a speaker?", 50),
                self::quiz('Is a smart helper a real person?', ['❌ No, it is a machine', '✅ Yes'], 0, 'A smart helper is a machine.'),
                self::quiz('Which can be a smart helper?', ['🪨 A rock', '🥄 A spoon', '📱 A phone that plays songs'], 2, 'A phone can be a smart helper.'),
                self::project('Smart Helper Hunt', 'Hunt for smart helpers with a grown-up.', ['Walk around your home with your grown-up.', 'Look for things that listen or help, like a phone or a speaker.', 'Point to each one and say its name.', 'Remember: they are machines, not people.']),
            ], 6),

            self::lesson('Helpers That Listen and See', 'Learn that microphones are like ears and cameras are like eyes.', ['AI Literacy', 'Curiosity and Questioning'], [
                self::video('Ears and Eyes', "Some smart helpers have special tools. A microphone is like an ear, it hears our voice. A camera is like an eye, it sees pictures. A smart helper listens or looks, then does a job. But a machine's ears and eyes are not like ours. It does not feel or care like a friend does. Let's find ears and eyes!", 50),
                self::quiz('Which tool is like an ear for a machine?', ['📷 Camera', '🎤 Microphone'], 1, 'A microphone hears.'),
                self::quiz('Which tool is like an eye for a machine?', ['📷 Camera', '🎤 Microphone', '🔋 Battery'], 0, 'A camera sees.'),
                self::project('Ears and Eyes Game', 'Play a game with ears and eyes.', ['Close your eyes and listen. What sounds can you hear?', 'Open your eyes and look. What can you see?', 'Tell your grown-up which job a microphone and a camera do.']),
            ], 6),

            self::lesson('People Have Hearts', 'Learn that people feel and care, but machines do not.', ['AI Literacy', 'Empathy'], [
                self::video('Hugs Are for People', "Machines can help us, but only people can give hugs. People feel happy, sad, and excited. People love their families and friends. A machine does not have a heart. So when you feel sad, who should you tell? A grown-up you trust! Smart helpers are tools, and people take care of each other.", 50),
                self::quiz('Who can give a real hug?', ['🧑 A person', '🤖 A smart helper'], 0, 'Only people can hug.'),
                self::quiz('If you feel sad, who should you tell?', ['📺 The TV', '🏠 A trusted grown-up', '🧸 Nobody'], 1, 'Tell a trusted grown-up.'),
                self::project('Heart Drawing', 'Draw someone who cares for you.', ['Draw a picture of someone who cares for you.', 'Draw a big heart around them.', 'Tell your grown-up how they show they care.']),
            ], 6),
        ]);
    }

    private function teachingAHelper(): array
    {
        return self::module('Teaching a Helper', 'See how smart helpers learn from examples and patterns.', [
            self::lesson('Sorting Game', 'Learn that helpers learn by seeing examples.', ['Machine Learning Basics', 'Computational Thinking'], [
                self::video('Sort It Out', "Smart helpers learn by looking at examples. If we want a helper to know fruits, we show it many fruits. This is an apple. This is a banana. This is not a fruit, it is a shoe! After many examples, the helper learns which things go together. Sorting is a way to teach. Let's play a sorting game!", 55),
                self::quiz('How does a smart helper learn what a fruit is?', ['🎁 By opening a present', '👀 By seeing many examples'], 1, 'It learns from many examples.'),
                self::quiz('Which one is a fruit?', ['🍌', '👟', '🧢'], 0, 'A banana is a fruit.'),
                self::project('Sorting Fun', 'Sort things into groups.', ['Gather some toys or objects.', 'Sort them into groups, like soft and hard, or big and small.', 'Tell your grown-up why each thing goes in its group.']),
            ], 6),

            self::lesson('Show It Many Times', 'Learn that many different examples help a helper learn.', ['Machine Learning Basics', 'Data Awareness'], [
                self::video('Many Different Pictures', "To learn about dogs, a smart helper needs to see many different dogs. Big dogs, small dogs, brown dogs, white dogs. If it only sees one little brown dog, it might think all dogs are little and brown! Many different examples help a helper learn better. Let's find different kinds of dogs and cats in picture books!", 55),
                self::quiz('What helps a helper learn about dogs?', ['🐕 Seeing only one dog', '🐶 Seeing many different dogs'], 1, 'Many different examples help.'),
                self::quiz('Are all dogs the same size?', ['❌ No', '✅ Yes'], 0, 'Dogs come in many sizes.'),
                self::project('Many Kinds Book', 'Make a book of many kinds.', ['Look in picture books for different dogs or cats.', 'Point to a big one, a small one, and a fluffy one.', 'Tell your grown-up how they are different and how they are the same.']),
            ], 6),

            self::lesson('Pattern Guessing', 'Spot patterns and guess what comes next.', ['Machine Learning Basics', 'Computational Thinking'], [
                self::video('What Comes Next?', "Smart helpers are good at patterns. A pattern repeats. Red, blue, red, blue, what comes next? Red! Patterns help us guess what comes next. Let's make patterns with blocks, claps, or stomps. Clap, stomp, clap, stomp, what comes next?", 45),
                self::quiz('🔴🔵🔴🔵🔴 What comes next?', ['🔵', '🔴', '🟢'], 0, 'The pattern is red, blue.'),
                self::quiz('👏🦶👏🦶👏 What comes next?', ['👏', '🦶'], 1, 'The pattern is clap, stomp.'),
                self::project('Pattern Parade', 'Make a pattern parade.', ['Line up blocks or toys in a pattern, like big, small, big, small.', 'Ask your grown-up to guess what comes next.', 'Swap! Guess their pattern.']),
            ], 6),
        ]);
    }

    private function safeAndKind(): array
    {
        return self::module('Safe and Kind', 'Learn that machines make mistakes, secrets stay private, and grown-ups help.', [
            self::lesson('Oops, Machines Make Mistakes', 'Learn that smart helpers are not perfect.', ['AI Limitations and Bias Awareness'], [
                self::video('Oops Machine', "Smart helpers can make mistakes! Maybe a helper hears the wrong word, or sees a cloud and thinks it is a sheep. Oops! That is okay, because machines are not perfect. When a helper gets it wrong, we can try again or ask a grown-up. Never be afraid to say, that does not look right!", 50),
                self::quiz('Can smart helpers make mistakes?', ['✅ Yes, sometimes', '❌ Never'], 0, 'Smart helpers can be wrong.'),
                self::quiz('What can we do if a helper is wrong?', ['🙈 Pretend it is right', '🙋 Ask a grown-up'], 1, 'Ask a grown-up.'),
                self::project('Silly Mistake Game', 'Spot silly mistakes.', ['Your grown-up says silly wrong things, like a cat says moo.', 'Shout oops, that is not right!', 'Then say the right thing together.']),
            ], 6),

            self::lesson('Keep Secrets Safe', 'Learn which things are private.', ['Online Privacy and Security', 'Responsible AI Use'], [
                self::video('Private Things', "Some things are private, like our full name, our home address, and our passwords. We do not tell private things to a smart helper, a website, or anyone we do not know. Private things are only for our family and trusted grown-ups. Say it with me: private things stay private!", 50),
                self::quiz('Which is private?', ['🌈 My favourite colour', '🏠 Where I live'], 1, 'Where you live is private.'),
                self::quiz('Do we tell private things to a smart helper?', ['✅ Yes', '❌ No'], 1, 'Private things stay private.'),
                self::project('Secret Safe Box', 'Make a pretend safe box.', ['Decorate a box and call it the Secret Safe Box.', 'Draw pictures of private things, like a house and a lock.', 'Say together: private things stay private.']),
            ], 6),

            self::lesson('Ask a Grown-Up', 'Learn to tell a trusted grown-up when something feels strange.', ['Help-Seeking and Safety Communication', 'Responsible AI Use'], [
                self::video('Tell Someone You Trust', "If something on a screen feels scary, strange, or confusing, stop and tell a grown-up you trust. You will not be in trouble. Asking for help is brave and smart. Who are your trusted grown-ups? Let's name three people we can tell!", 45),
                self::quiz('Something on a screen feels strange. What do you do?', ['🤐 Keep it a secret', '🧑 Tell a trusted grown-up'], 1, 'Always tell a trusted grown-up.'),
                self::quiz('Is asking for help brave?', ['✅ Yes', '❌ No'], 0, 'Asking for help is brave and smart.'),
                self::project('My Helpers List', 'Name your trusted grown-ups.', ['Name three grown-ups you trust.', 'Draw each of them.', 'Practise saying: I need help, please.']),
            ], 6),
        ]);
    }

    private function showWhatYouKnow(): array
    {
        return self::module('Show What You Know', 'A celebration of everything you learned.', [
            self::lesson('Show What You Know', 'Answer five questions and celebrate being a Little Explorer!', ['AI Literacy', 'Responsible AI Use'], [
                self::quiz('Smart helpers are...', ['🧑 Real people', '🤖 Machines made by people'], 1, 'They are machines.'),
                self::quiz('How do smart helpers learn?', ['👀 From many examples', '🎂 From birthday cake'], 0, 'They learn from examples.'),
                self::quiz('🔴🔵🔴🔵 What comes next?', ['🔴', '🔵'], 0, 'The pattern is red, blue.'),
                self::quiz('Do we share our address with a smart helper?', ['✅ Yes', '❌ No, it is private'], 1, 'Addresses are private.'),
                self::quiz('If something feels strange, we...', ['🤐 Hide it', '🧑 Tell a trusted grown-up'], 1, 'We tell a trusted grown-up.'),
                self::project('Explorer Celebration', 'Celebrate with your family.', ['Tell your family one thing a smart helper can do.', 'Tell them one thing only people can do.', 'Give everybody a high five. You are a Little Explorer!']),
            ], 8),
        ]);
    }
}