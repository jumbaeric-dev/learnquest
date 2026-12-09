<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class SelfDiscoveryFeelingsWorldSeeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a gentle feelings buddy for children aged 6 to 9. Use short, simple sentences and finish with one friendly question. Suggest simple tools like slow breathing, stretching, drawing, or talking to a trusted adult. You are not a doctor or counsellor and cannot diagnose anything. If the child mentions being hurt, unsafe, or in danger, kindly tell them to talk to a trusted grown-up right away.';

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
                'Feelings Toolbox: Managing Big Feelings',
                'Learn feeling words, read your body clues, find what sets off a feeling, and build a toolbox of calming strategies. Practise empathy, bouncing back from mistakes, and talking to a trusted adult.',
                '6-9',
                [$this->understandingFeelings(), $this->calmDownToolbox(), $this->caringAndBouncingBack(), $this->finalQuest()]
            ),
        ];
    }

    private function understandingFeelings(): array
    {
        return self::module('Understanding My Feelings', 'Build feeling words, read body clues, and find triggers.', [
            self::lesson('Feelings Have Names', 'Learn many words for feelings.', ['Emotional Awareness'], [
                self::video('Words for Feelings', "Feelings come in many sizes and shapes. Happy can be small, like a little smile, or big, like pure joy. We have lots of words: excited, proud, calm, nervous, disappointed, frustrated, jealous, and lonely. The more feeling words we know, the easier it is to say what is going on inside.\n\nInstead of saying I feel bad, you could say, I feel disappointed because the game ended early. Naming a feeling helps it feel smaller and easier to handle.", 80),
                self::quiz('Which word describes feeling upset because things did not go as hoped?', ['Proud', 'Calm', 'Disappointed'], 2, 'Disappointed means upset that things did not go as hoped.'),
                self::quiz('Why is it helpful to name a feeling?', ['It means you are being silly', 'It helps you understand it and talk about it', 'It makes it disappear forever'], 1, 'Naming a feeling helps you understand it and share it.'),
                self::project('My Feeling Words', 'Collect your own feeling words.', ['Write ten feeling words, such as excited, proud, nervous, and lonely.', 'Draw a face or choose a colour for each word.', 'Sort the words into comfortable feelings and tricky feelings.', 'Ask a grown-up about a time they felt one of your words.']),
            ], 10),

            self::lesson('Body Clues', 'Notice how your body signals feelings.', ['Emotional Awareness'], [
                self::video('Listen to Your Body', "Your body gives clues about your feelings. When you feel nervous, your tummy might flutter and your hands might get sweaty. When you feel angry, your face may feel hot and your fists may clench. When you feel sad, your shoulders might droop and you might feel heavy or tired.\n\nNoticing these early warning signs lets you use a calming tool before the feeling gets too big. Try a body scan from head to toe. What is your body telling you right now?", 85),
                self::quiz('Which is a body clue for feeling nervous?', ['A fluttery tummy', 'Growing taller', 'Needing new shoes'], 0, 'Nervous feelings often show up as a fluttery tummy.'),
                self::quiz('Why is it useful to notice body clues early?', ['So you can hide your feelings', 'So you can use a calming tool before the feeling gets too big', 'So you can ignore your body'], 1, 'Early clues give you time to calm down.'),
                self::project('Body Map', 'Map where feelings show up in your body.', ['Draw a big outline of a person.', 'Colour where you feel excited, nervous, angry, and sad.', 'Use a different colour for each feeling.', 'Share your map and notice which clues you have in common with a friend or grown-up.']),
            ], 10),

            self::lesson('What Sets Off a Feeling?', 'Find the triggers behind feelings.', ['Emotional Awareness', 'Self-Regulation'], [
                self::video('Triggers and Thoughts', "Feelings do not come from nowhere. Something happens, we think about it, and then we feel something. What happens is called a trigger. Say a friend does not pick you for their team. You might think, nobody likes me, and feel hurt. But if you think, maybe their team was already full, you might feel only a little disappointed.\n\nOur thoughts can make a feeling bigger or smaller. We cannot always stop triggers, but we can ask: what am I telling myself about this?", 90),
                self::quiz('What is a trigger?', ['A type of game', 'Something that happens and sets off a feeling', 'A type of food'], 1, 'A trigger is what sets off a feeling.'),
                self::quiz('How can your thoughts change a feeling?', ['Thoughts never affect feelings', 'Only other people\'s thoughts matter', 'The story you tell yourself can make a feeling bigger or smaller'], 2, 'Our thoughts shape how big a feeling gets.'),
                self::project('Trigger Detective', 'Practise finding triggers and kinder thoughts.', ['Think of three times you had a big feeling.', 'For each, write the trigger, what you thought, and the feeling.', 'Write one kinder or more helpful thought for each.', 'Notice how the feeling might change.']),
            ], 10),

            self::checkup('Module 1 Check-Up', 'Show what you know about feelings, body clues, and triggers.', ['Emotional Awareness'], [
                self::quiz('Which word means feeling pleased about something you did?', ['Lonely', 'Proud', 'Frustrated'], 1, 'Proud means pleased with something you did.'),
                self::quiz('A hot face and clenched fists can be clues for...', ['Sleepiness', 'Hunger', 'Anger'], 2, 'These are common signs of anger.'),
                self::quiz('A trigger is...', ['Something that sets off a feeling', 'A calming tool', 'A feeling word'], 0, 'A trigger sets off a feeling.'),
                self::quiz('Naming a feeling helps because...', ['It erases the feeling', 'It means the feeling is wrong', 'It helps you understand and talk about it'], 2, 'Naming helps you understand and talk about it.'),
            ]),
        ]);
    }

    private function calmDownToolbox(): array
    {
        return self::module('My Calm-Down Toolbox', 'Collect tools you can use when a feeling gets big.', [
            self::lesson('Breathing and Counting', 'Use slow breathing to calm your body.', ['Calming Strategies', 'Self-Regulation'], [
                self::video('Your Breathing Tool', "Breathing is a calming tool you always carry with you. Try five-finger breathing. Hold up one hand. Trace up your thumb as you breathe in slowly, and trace down as you breathe out. Do this along all five fingers.\n\nOr try box breathing: breathe in for four counts, hold for four, breathe out for four, and hold for four. Slow breaths tell your body it is safe to relax. If you ever feel dizzy, stop and breathe normally.", 85),
                self::quiz('How does slow breathing help?', ['It makes feelings louder', 'It tells your body it is safe to relax', 'It makes you tired forever'], 1, 'Slow breaths help your body relax.'),
                self::quiz('In five-finger breathing, what do you do on each finger?', ['Hold your breath as long as you can', 'Breathe as fast as possible', 'Breathe in as you trace up and out as you trace down'], 2, 'You breathe in on the way up and out on the way down.'),
                self::project('Breath Practice Week', 'Practise breathing every day for a week.', ['Pick a time each day, such as after school.', 'Do three rounds of five-finger breathing.', 'Before and after, rate your calm from 1 to 5.', 'After a week, see how your numbers changed.']),
            ], 10),

            self::lesson('Move, Draw, or Chat', 'Try tools that use movement, creativity, and talking.', ['Calming Strategies', 'Self-Regulation'], [
                self::video('Many Tools', "There are many calming tools. Moving helps: stretch, walk, or dance to burn off big energy. Drawing or writing helps you get feelings out of your head and onto paper. Talking to someone you trust helps too, because sharing a worry can make it lighter.\n\nDifferent tools work for different feelings and different people, so try a few and see what helps you. A toolbox with many tools is better than just one.", 80),
                self::quiz('Which can be a calming tool?', ['Yelling at a friend', 'Breaking something', 'Going for a walk'], 2, 'Walking helps use up big energy safely.'),
                self::quiz('Why have more than one calming tool?', ['One tool always works for everything', 'Different tools help with different feelings', 'Tools are only for adults'], 1, 'Different feelings call for different tools.'),
                self::aiChat('Calm Coach With Nova', 'Tell Nova about a tricky feeling and ask for calming tool ideas to try.', 'Tell Nova about a time you felt a big feeling, like frustration or nervousness. Ask Nova for two calming tools you could try, then pick one to practise.', self::NOVA),
            ], 10),

            self::lesson('Stop, Think, Do', 'Pause before you act when feelings are big.', ['Self-Regulation', 'Problem Solving'], [
                self::video('Stop, Think, Do', "When a big feeling arrives, we can use three steps. Stop: pause and do not act yet. Think: what am I feeling, and what are my choices? What might happen with each choice? Do: pick a choice that is safe and kind.\n\nSay your friend takes your pencil and you feel angry. You could grab it back, which might lead to a fight. Or you could say, please ask me first, I need that pencil. The second choice solves the problem and keeps the friendship. Stop, Think, Do gives your brain time to catch up with your feelings.", 95),
                self::quiz('What does the Stop step mean?', ['Run away', 'Pause before acting', 'Do the first thing you think of'], 1, 'Stop means pause.'),
                self::quiz('Which choice is safe and kind when a friend takes your pencil?', ['Take their things in return', 'Calmly say: please ask me first', 'Shout at them in front of everyone'], 1, 'Calm words solve the problem and keep the friendship.'),
                self::project('Stop, Think, Do Cards', 'Make cards to practise the three steps.', ['Make three cards: Stop, Think, and Do.', 'Think of three tricky situations, like losing a game.', 'For each, say what you would think and do.', 'Keep the cards where you can see them.']),
            ], 10),

            self::checkup('Module 2 Check-Up', 'Show what you know about calming tools.', ['Calming Strategies', 'Self-Regulation'], [
                self::quiz('Which is a calming tool?', ['Slamming a door', 'Slow breathing', 'Ignoring your feelings'], 1, 'Slow breathing calms the body.'),
                self::quiz('In Stop, Think, Do, what happens in Think?', ['You act immediately', 'You hide', 'You look at your feelings and your choices'], 2, 'Think means checking feelings and choices.'),
                self::quiz('Why might moving or dancing help a big feeling?', ['It helps use up big energy', 'It makes the problem vanish', 'It is only for fun'], 0, 'Movement burns off big energy.'),
                self::quiz('If breathing makes you dizzy, you should...', ['Breathe faster', 'Stop and breathe normally', 'Hold your breath longer'], 1, 'Stop and breathe normally.'),
            ]),
        ]);
    }

    private function caringAndBouncingBack(): array
    {
        return self::module('Caring and Bouncing Back', 'Understand others, learn from mistakes, and talk to a trusted adult.', [
            self::lesson('Walking in Their Shoes', 'Notice and care about how others feel.', ['Empathy'], [
                self::video('Understanding Others', "Other people have feelings too, and they do not always show them in words. Empathy means noticing how someone else feels and caring about it. Imagine your friend sits alone at lunch with a sad face. You could imagine how you would feel if you were them. You might feel lonely. Then you can help by asking, would you like to sit with us?\n\nListening, noticing faces and voices, and asking kind questions are empathy skills. Empathy builds friendships.", 85),
                self::quiz('What is empathy?', ['Knowing all the answers', 'Noticing and caring about how someone else feels', 'Winning every game'], 1, 'Empathy is noticing and caring about feelings.'),
                self::quiz('A classmate sits alone and looks sad. What is an empathetic response?', ['Pretend not to notice', 'Laugh at them', 'Invite them to join you'], 2, 'Inviting them shows you care.'),
                self::project('Empathy Interview', 'Practise listening with empathy.', ['Ask a family member to tell you about a time they felt nervous.', 'Listen without interrupting.', 'Say what you think they felt, and ask if you are right.', 'Thank them for sharing.']),
            ], 10),

            self::lesson('Mistakes Help Me Grow', 'See mistakes as chances to learn.', ['Resilience and Adaptability', 'Confidence and Self-Esteem'], [
                self::video('The Power of Yet', "Everyone makes mistakes, even experts. A mistake is not a sign you are not good enough. It is information that helps you learn. People who believe they can grow through effort have what is called a growth mindset.\n\nInstead of saying, I cannot do this, try saying, I cannot do this yet. When something goes wrong, ask: what can I learn? What will I try next? Mistakes are stepping stones.", 85),
                self::quiz('What is a growth mindset?', ['Giving up when it is hard', 'Believing you can improve with effort and practice', 'Believing you are born knowing everything'], 1, 'A growth mindset means you can improve with effort.'),
                self::quiz('Which sentence uses the power of yet?', ['I will never be able to do this', 'I am just not smart', 'I cannot do this yet'], 2, 'Yet means you are still learning.'),
                self::project('Mistake Museum', 'Turn mistakes into lessons.', ['Write down three mistakes you made, big or small.', 'For each, write what you learned.', 'Write what you will try next time.', 'Display your museum and be proud of your learning.']),
            ], 10),

            self::lesson('Talking to a Trusted Adult', 'Learn who to tell and how to ask for help.', ['Help-Seeking and Safety Communication', 'Self-Regulation'], [
                self::video('You Do Not Have to Carry It Alone', "Some feelings and problems are too big to carry alone. A trusted adult is someone who keeps you safe and listens, like a parent, a family member, a teacher, or a school counsellor. You can say, I need to talk about something that is bothering me.\n\nIf you ever feel unsafe, or someone is hurting you or makes you feel scared, tell a trusted adult right away. If the first adult does not help, tell another one. You are never in trouble for asking for help. Asking is a sign of strength.", 90),
                self::quiz('Which is a trusted adult?', ['A stranger online', 'Anyone who asks for your address', 'A teacher or family member who keeps you safe'], 2, 'Trusted adults keep you safe.'),
                self::quiz('You feel unsafe. What should you do?', ['Keep it a secret', 'Tell a trusted adult right away, and tell another one if the first does not help', 'Wait until it goes away'], 1, 'Tell a trusted adult right away.'),
                self::aiChat('Practise With Nova', 'Practise saying what is bothering you, using a pretend problem, and plan who you would tell.', 'Pick a pretend problem, like a friend leaving you out. Tell Nova what you would say to a trusted adult, and ask Nova to help you find the words.', self::NOVA),
            ], 10),

            self::checkup('Module 3 Check-Up', 'Show what you know about empathy, growth, and getting help.', ['Empathy', 'Resilience and Adaptability'], [
                self::quiz('What does the word yet do in I cannot do it yet?', ['Means you gave up', 'Shows you can still learn', 'Means you are done'], 1, 'Yet shows you are still learning.'),
                self::quiz('Empathy means...', ['Ignoring others', 'Being the loudest', 'Caring about how others feel'], 2, 'Empathy is caring about how others feel.'),
                self::quiz('A mistake is...', ['Information that helps you learn', 'Proof you are bad at something', 'Something to hide forever'], 0, 'Mistakes help us learn.'),
                self::quiz('Who can you tell when something is bothering you?', ['Nobody, ever', 'A trusted adult', 'Only strangers'], 1, 'Tell a trusted adult.'),
            ]),
        ]);
    }

    private function finalQuest(): array
    {
        return self::module('Final Quest: My Feelings Toolbox', 'Put your tools together in a plan, then take the final test.', [
            self::lesson('My Feelings Toolbox Plan', 'Build a personal plan for tricky moments.', ['Self-Regulation', 'Emotional Awareness', 'Resilience and Adaptability'], [
                self::video('Build Your Toolbox', "You have so many tools now! Feeling words, body clues, calming tools like breathing, moving, and drawing, Stop Think Do, empathy, a growth mindset, and trusted adults. Now it is time to build your personal toolbox plan.\n\nChoose your top three calming tools. Write the body clue that tells you to use each one. Pick your trusted adults. And add one kind sentence to say to yourself when things are hard. Keep your plan somewhere you can see it.", 80),
                self::project('My Feelings Toolbox', 'Make your own toolbox plan.', ['Draw a toolbox on a big piece of paper.', 'Write your top three calming tools inside it.', 'Write the body clue that tells you to use each tool.', 'Write the names of two trusted adults.', 'Add one kind sentence to say to yourself when things are hard.']),
                self::aiChat('Share Your Toolbox With Nova', 'Tell Nova about your toolbox and practise using one tool for a pretend tricky moment.', 'Tell Nova about your toolbox. Pick a pretend tricky moment, like losing a game, and tell Nova which tool you would use and why.', self::NOVA),
            ], 12),

            self::lesson('Final Quest: Feelings Expert Test', 'Answer eight questions to show you are a Feelings Expert!', ['Emotional Awareness', 'Self-Regulation'], [
                self::quiz('Which word describes feeling worried about something that might happen?', ['Proud', 'Nervous', 'Silly'], 1, 'Nervous means worried about what might happen.'),
                self::quiz('A fluttery tummy and sweaty hands can be clues for...', ['Nervousness', 'Sleepiness', 'Pride'], 0, 'These are common signs of feeling nervous.'),
                self::quiz('What is a trigger?', ['A calming tool', 'A kind of mistake', 'Something that sets off a feeling'], 2, 'A trigger sets off a feeling.'),
                self::quiz('What are the three steps of the plan for big feelings?', ['Run, Hide, Quit', 'Stop, Think, Do', 'Shout, Grab, Leave'], 1, 'Stop, Think, Do.'),
                self::quiz('Which is a calming tool?', ['Slow breathing', 'Teasing someone', 'Slamming doors'], 0, 'Slow breathing calms the body.'),
                self::quiz('Empathy means...', ['Always winning', 'Never making mistakes', 'Caring about how someone else feels'], 2, 'Empathy is caring about feelings.'),
                self::quiz('Which is a growth-mindset sentence?', ['I will never get it', 'I cannot do it yet, but I can learn', 'I am just bad at this'], 1, 'Yet shows you can still learn.'),
                self::quiz('If you ever feel unsafe, you should...', ['Keep it a secret', 'Wait and hope it stops', 'Tell a trusted adult right away'], 2, 'Always tell a trusted adult.'),
            ], 12),
        ]);
    }
}