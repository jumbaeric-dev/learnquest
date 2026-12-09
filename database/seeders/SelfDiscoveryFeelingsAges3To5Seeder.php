<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class SelfDiscoveryFeelingsAges3To5Seeder extends WorldContentSeeder
{
    protected function worldSlug(): string
    {
        return 'self-discovery';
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
                'Feelings Friends: Tools for Big and Small Feelings',
                'A gentle, play-based course for ages 3 to 5, best enjoyed with a grown-up. Children name feelings, notice them in their bodies, try calm-down tools, ask for help, and practise being kind.',
                '3-5',
                [$this->feelingsFaces(), $this->calmDownTools(), $this->kindHearts(), $this->showWhatYouKnow()]
            ),
        ];
    }

    private function feelingsFaces(): array
    {
        return self::module('Feelings Faces', 'Name feelings, find them in your body, and learn that all feelings are okay.', [
            self::lesson('Happy, Sad, Angry, Scared', 'Learn the names of four big feelings.', ['Emotional Awareness'], [
                self::video('Feelings Faces', "Hello, little friend! We all have feelings. Feeling happy makes us smile. Feeling sad makes us want a hug. Feeling angry makes our faces scrunch up. Feeling scared makes our hearts go thump. Every feeling has a name, and naming a feeling helps us feel better. Let's make happy, sad, angry, and scared faces!", 50),
                self::quiz('Which face shows HAPPY?', ['😠', '😊', '😢'], 1, 'A smile shows happy.'),
                self::quiz('Which face shows SAD?', ['😢', '😊', '😠'], 0, 'This face is sad.'),
                self::project('Feelings Face Game', 'Make feelings faces with a grown-up.', ['Look in a mirror and make a happy face.', 'Now make a sad face, an angry face, and a scared face.', 'Ask your grown-up to guess each feeling.', 'Swap! Guess your grown-up\'s faces.']),
            ], 6),

            self::lesson('Feelings in My Body', 'Notice how feelings show up in your body.', ['Emotional Awareness'], [
                self::video('Body Clues', "Feelings show up in our bodies. When we are excited, we might feel bouncy. When we are nervous, we might get butterflies in our tummy. When we are angry, our face might feel hot. When we are scared, our heart might beat fast. Let's notice! Put your hand on your heart. Can you feel it going thump, thump?", 50),
                self::quiz('A fast, thumping heart might mean you feel...', ['😴 Very sleepy', '😨 Scared or excited'], 1, 'Big feelings can make our hearts beat fast.'),
                self::quiz('Where can you feel your heartbeat?', ['❤️ In your chest', '🦶 Only in your toe'], 0, 'Put your hand on your chest.'),
                self::project('Body Clues Drawing', 'Draw where feelings live in your body.', ['Draw a big outline of a person.', 'Use a colour to show where you feel happy.', 'Use another colour to show where you feel nervous or scared.', 'Tell your grown-up what your drawing shows.']),
            ], 6),

            self::lesson('All Feelings Are Okay', 'Learn that every feeling is okay, and we choose what to do.', ['Emotional Awareness', 'Self-Regulation'], [
                self::video('Feelings Come and Go', "All feelings are okay. Happy, sad, angry, and scared feelings all come to visit. Feelings are like weather: they come and they go. But what we do with a feeling matters. If we feel angry, it is okay to feel angry, but it is not okay to hit. We can use words or take calm breaths. We can say, I feel angry!", 55),
                self::quiz('Is it okay to feel angry?', ['✅ Yes, all feelings are okay', '❌ No, never'], 0, 'Every feeling is okay.'),
                self::quiz('If you feel angry, what can you do?', ['👊 Hit someone', '🗣️ Use words and take calm breaths'], 1, 'We use words and calm breaths.'),
                self::project('Feelings Weather Report', 'Draw the weather of your feelings today.', ['Draw a sun, a cloud, a rain cloud, or a storm.', 'Pick the one that matches how you feel today.', 'Tell your grown-up why.', 'Remember: feelings change, just like weather.']),
            ], 6),

            self::checkup('Module 1 Check-Up', 'Show what you know about feelings.', ['Emotional Awareness'], [
                self::quiz('Which face shows SCARED?', ['😊', '😴', '😨'], 2, 'This face is scared.'),
                self::quiz('Feelings are like weather. They...', ['🌦️ Come and go', '🪨 Stay forever'], 0, 'Feelings change.'),
                self::quiz('A fast thumping heart can be a clue for a...', ['🍎 Hungry tummy', '💓 Big feeling'], 1, 'Big feelings show up in our bodies.'),
                self::quiz('It is okay to feel angry. What should we NOT do?', ['🗣️ Use words', '👊 Hit others', '🌬️ Take breaths'], 1, 'We do not hit.'),
            ]),
        ]);
    }

    private function calmDownTools(): array
    {
        return self::module('Calm-Down Tools', 'Try breathing, a calm place, and asking for help when a feeling is big.', [
            self::lesson('Belly Breathing', 'Calm down with slow tummy breaths.', ['Self-Regulation', 'Calming Strategies'], [
                self::video('Balloon Breaths', "Here is a calm-down tool: belly breathing. Put your hand on your tummy. Breathe in through your nose and watch your tummy get big, like a balloon. Breathe out slowly through your mouth and watch the balloon get small. Try it three times: in, big balloon; out, small balloon. Belly breathing helps our bodies slow down.", 55),
                self::quiz('When you breathe in, what happens to your tummy?', ['🎈 It gets big like a balloon', '🕳️ It gets tiny and flat'], 0, 'Our tummy grows like a balloon.'),
                self::quiz('Belly breathing helps our bodies...', ['🏃 Go faster', '🐢 Slow down and feel calmer'], 1, 'Slow breaths help us feel calm.'),
                self::project('Teddy Breaths', 'Breathe with a teddy on your tummy.', ['Lie down and put a soft toy on your tummy.', 'Breathe in slowly and watch the toy rise.', 'Breathe out slowly and watch it sink.', 'Do five slow breaths.']),
            ], 6),

            self::lesson('My Calm Place', 'Make a cosy place to rest when feelings are big.', ['Self-Regulation', 'Calming Strategies'], [
                self::video('Cuddles and Quiet', "Another calm-down tool is a quiet place. A calm corner can have a soft blanket, a teddy to hug, and a book. When a big feeling comes, we can go there to rest. We can hug a teddy, listen to quiet music, or look at pictures. When we feel calmer, we can come back and play.", 50),
                self::quiz('What can go in a calm corner?', ['🧸 A soft teddy and a blanket', '📢 A loud drum'], 0, 'Soft, quiet things help.'),
                self::quiz('When can we go to the calm corner?', ['🏆 Only when we win', '💥 When a big feeling comes'], 1, 'The calm corner is for big feelings.'),
                self::project('Make a Calm Corner', 'Build a calm corner with a grown-up.', ['Pick a cosy spot with a grown-up.', 'Add a soft blanket and a teddy.', 'Add a picture book or a quiet toy.', 'Visit your calm corner and take three belly breaths.']),
            ], 6),

            self::lesson('Asking for Help', 'Use words to ask a trusted grown-up for help.', ['Help-Seeking and Safety Communication', 'Self-Regulation'], [
                self::video('Use Your Words', "Sometimes a big feeling is too big to handle alone. That is when we ask for help! We can say: I need help, please. Or: I need a hug. Trusted grown-ups, like family or teachers, want to help. Asking for help is brave and smart. Who are your helpers? Let's name three!", 50),
                self::quiz('You feel too sad to calm down. What can you do?', ['🙋 Ask a trusted grown-up for help', '🙈 Hide and say nothing'], 0, 'We ask for help.'),
                self::quiz('Is asking for help brave?', ['❌ No', '✅ Yes, very brave'], 1, 'Asking for help is brave.'),
                self::project('Help Words Practice', 'Practise asking for help.', ['Name three grown-ups who can help you.', 'Practise saying: I need help, please.', 'Practise saying: I need a hug.', 'Pretend with a teddy that has a big feeling and help it.']),
            ], 6),

            self::checkup('Module 2 Check-Up', 'Show what you know about calm-down tools.', ['Self-Regulation', 'Calming Strategies'], [
                self::quiz('Belly breathing: when we breathe in, our tummy gets...', ['🕳️ Flat', '🎈 Big'], 1, 'Our tummy gets big.'),
                self::quiz('A calm corner has...', ['🧸 Soft things', '🎺 Loud things'], 0, 'Soft, quiet things.'),
                self::quiz('Who can help with big feelings?', ['🧊 A fridge', '🧑 A trusted grown-up'], 1, 'A trusted grown-up can help.'),
                self::quiz('What can you say when a feeling is too big?', ['💬 I need help, please', '🤐 Nothing'], 0, 'Use your words.'),
            ]),
        ]);
    }

    private function kindHearts(): array
    {
        return self::module('Kind Hearts', 'Notice how friends feel, use kind words, and say sorry.', [
            self::lesson('Reading Faces', 'Notice how friends feel.', ['Empathy'], [
                self::video('Friends Have Feelings Too', "Friends have feelings too! We can look at their faces. A smile can mean happy. A frown can mean sad. Tears can mean sad or hurt. When we notice a friend's feeling, we can be kind. We can ask, are you okay? Let's look at faces and guess the feeling.", 50),
                self::quiz('Your friend is crying. How might they feel?', ['😢 Sad or hurt', '😆 Super silly'], 0, 'Tears can mean sad or hurt.'),
                self::quiz('What can you ask a sad friend?', ['🏃 Race you!', '❓ Are you okay?'], 1, 'Asking shows you care.'),
                self::project('Face Detective', 'Guess feelings from faces.', ['Look at faces in a picture book with a grown-up.', 'Point to a face and guess the feeling.', 'Say what you could do to help if they felt sad.', 'Make a face and let your grown-up guess.']),
            ], 6),

            self::lesson('Kind Words and Helping', 'Use kind words and kind actions.', ['Empathy'], [
                self::video('Kindness Feels Good', "Kind words can make someone feel warm inside. Please. Thank you. You can play with us. Kind actions help too, like sharing a toy, giving a hug if they want one, or helping tidy up. When we are kind, we feel good and our friends feel good too.", 50),
                self::quiz('Which is a kind word?', ['😠 Go away', '🙏 Thank you'], 1, 'Thank you is kind.'),
                self::quiz('Your friend drops their crayons. What kind thing can you do?', ['🖍️ Help pick them up', '👀 Walk past'], 0, 'Helping is kind.'),
                self::project('Kindness Jar', 'Fill a kindness jar.', ['Find a jar or a box.', 'Each time you do something kind, put in a paper star or a button.', 'Tell your grown-up what you did.', 'Count your stars at the end of the day.']),
            ], 6),

            self::lesson('Saying Sorry', 'Say sorry and help make things better.', ['Empathy', 'Self-Regulation'], [
                self::video('Sorry and Fix It', "Everyone makes mistakes. Sometimes we hurt a friend by accident, or when we are upset. When that happens, we can say sorry. We can look at them, say, I am sorry, and ask, how can I help? We can fix what we broke, share, or give a hug if they want one. Saying sorry shows we care.", 55),
                self::quiz('You bumped into a friend and they fell. What can you say?', ['🙁 I am sorry. Are you okay?', '😤 It was your fault'], 0, 'Say sorry and check they are okay.'),
                self::quiz('Saying sorry shows that we...', ['🙄 Do not care', '🤝 Care'], 1, 'Sorry shows we care.'),
                self::project('Sorry and Fix It', 'Practise saying sorry with teddies.', ['Pretend one teddy knocks over another teddy\'s tower.', 'Practise saying, I am sorry.', 'Ask, how can I help?', 'Rebuild the tower together.']),
            ], 6),

            self::checkup('Module 3 Check-Up', 'Show what you know about kindness.', ['Empathy'], [
                self::quiz('A friend is sad. What can you do?', ['🤗 Ask if they are okay', '😆 Laugh at them'], 0, 'Ask kindly.'),
                self::quiz('Which is kind?', ['🙅 Taking a toy', '🎁 Sharing a toy'], 1, 'Sharing is kind.'),
                self::quiz('After you hurt a friend, you can say...', ['😶 Nothing', '🙁 I am sorry'], 1, 'Say sorry.'),
                self::quiz('Faces can show...', ['💡 Feelings', '🧱 Bricks'], 0, 'Faces show feelings.'),
            ]),
        ]);
    }

    private function showWhatYouKnow(): array
    {
        return self::module('Show What You Know', 'A celebration of everything you learned.', [
            self::lesson('Show What You Know', 'Answer five questions and celebrate being a Feelings Friend!', ['Emotional Awareness', 'Self-Regulation'], [
                self::quiz('Which face is SAD?', ['😊', '😢', '😠'], 1, 'This face is sad.'),
                self::quiz('It is okay to feel...', ['❌ Only happy', '✅ All feelings'], 1, 'All feelings are okay.'),
                self::quiz('Belly breathing helps us feel...', ['😌 Calmer', '😤 Angrier'], 0, 'Slow breaths calm us.'),
                self::quiz('When a feeling is too big, we...', ['🙈 Hide', '🙋 Ask a trusted grown-up'], 1, 'We ask for help.'),
                self::quiz('We can be kind by...', ['🙅 Grabbing', '🎁 Sharing and helping'], 1, 'Sharing and helping are kind.'),
                self::project('Feelings Friends Party', 'Celebrate with your family.', ['Show your family your happy, sad, angry, and scared faces.', 'Teach them belly breathing.', 'Give everyone a kind word. You are a Feelings Friend!']),
            ], 8),
        ]);
    }
}