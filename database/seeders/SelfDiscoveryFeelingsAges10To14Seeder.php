<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class SelfDiscoveryFeelingsAges10To14Seeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a supportive coach for learners aged 10 to 14. Be warm, honest, and practical, keep answers short, and ask one follow-up question. Suggest strategies like breathing, movement, creative outlets, problem-solving, and talking to a trusted adult. You are not a therapist and cannot diagnose or treat anything. If the learner mentions being in danger or at risk of harm, respond with care and urge them to talk to a trusted adult or a local emergency or helpline service right away.';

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
                'Mind and Feelings: Emotional Skills for Real Life',
                'Understand emotions as signals, find precise words for feelings, spot unhelpful thoughts, manage stress, build a coping toolkit, practise resilience and kind self-talk, and learn how to ask for support.',
                '10-14',
                [$this->understandingEmotions(), $this->managingEmotions(), $this->resilienceAndConnection(), $this->finalQuest()]
            ),
        ];
    }

    private function understandingEmotions(): array
    {
        return self::module('Understanding Emotions', 'Read emotions as information, name them precisely, and see how thoughts shape feelings.', [
            self::lesson('Emotions Are Information', 'See emotions as useful signals.', ['Emotional Awareness'], [
                self::video('Reading the Signals', "Emotions are signals from your brain and body about what is happening and what matters to you. Fear warns us of possible danger. Anger can signal that something feels unfair or that a boundary was crossed. Sadness can signal loss and tell us we need comfort. Joy shows us what we value.\n\nNo emotion is good or bad. They are all normal and useful information. What matters is how we respond. Emotions also vary in intensity: annoyed is small anger, and furious is big anger. Learning to read your signals is the first step of emotional intelligence.", 95),
                self::quiz('What is the best description of emotions?', ['Mistakes we should always hide', 'Signals that give us information about what is happening and what matters to us', 'Only a sign of weakness'], 1, 'Emotions are useful signals.'),
                self::quiz('Anger can sometimes signal that...', ['You are a bad person', 'You must act on it immediately', 'Something feels unfair or a boundary was crossed'], 2, 'Anger often points to unfairness or a crossed boundary.'),
                self::project('Emotion Log', 'Track your emotions for three days.', ['For three days, note three emotions you felt each day.', 'For each, write the situation, where you felt it in your body, and its intensity from 1 to 10.', 'Write what you think each emotion was telling you.', 'Look for patterns after three days.']),
            ], 12),

            self::lesson('Finding the Right Word', 'Build a richer emotional vocabulary.', ['Emotional Awareness'], [
                self::video('Emotional Vocabulary', "Saying I feel bad or stressed covers a lot of ground. Researchers talk about emotional granularity, which is the ability to describe feelings precisely. Instead of upset, you might be disappointed, embarrassed, overwhelmed, or left out. Each needs a different response.\n\nDisappointment may need a new plan. Feeling left out may need a conversation with a friend. A feelings wheel groups emotions from big categories, like sad, into more specific ones, like lonely or guilty. The more precisely you name a feeling, the easier it often is to work out what to do.", 95),
                self::quiz('What is emotional granularity?', ['Feeling nothing', 'Describing your feelings precisely', 'Hiding emotions'], 1, 'It means describing feelings precisely.'),
                self::quiz('Why does a precise word like overwhelmed help more than bad?', ['It makes you feel worse', 'It has no effect', 'It points to what you may need to do next'], 2, 'Precise words point to what you need.'),
                self::project('Feelings Wheel', 'Build your own feelings wheel.', ['Draw a circle with six core emotions in the middle, such as happy, sad, angry, scared, surprised, and disgusted.', 'Around each, add three more precise words.', 'Circle three words you use often.', 'Write one new word you will try to use this week.']),
            ], 12),

            self::lesson('Thoughts, Feelings, Actions', 'Understand how thinking shapes feelings and behaviour.', ['Emotional Awareness', 'Self-Regulation'], [
                self::video('The Thought Connection', "Thoughts, feelings, and actions are connected. Imagine you send a message and nobody replies. If you think, they are ignoring me, you may feel hurt and send angry messages. If you think, they are probably busy, you may feel fine and wait. The event is the same, but the thought changes the feeling and the action.\n\nSome unhelpful thinking patterns are catastrophising, which means imagining the worst, mind reading, which means assuming you know what others think, and all-or-nothing thinking. You can challenge a thought by asking: what is the evidence? Is there another way to see it?", 100),
                self::quiz('A friend does not reply to your message. Which thought is most likely to lead to a calm response?', ['They are ignoring me forever', 'I must have done something terrible', 'They are probably busy'], 2, 'A balanced thought leads to a calmer response.'),
                self::quiz('What is catastrophising?', ['Planning ahead sensibly', 'Imagining the worst possible outcome', 'Solving a problem calmly'], 1, 'Catastrophising means imagining the worst.'),
                self::project('Thought Challenger', 'Practise challenging unhelpful thoughts.', ['Write three worried thoughts you have had.', 'For each, write the evidence for it and against it.', 'Write a more balanced thought.', 'Note how the feeling changes with the new thought.']),
            ], 12),

            self::checkup('Module 1 Check-Up', 'Show what you know about understanding emotions.', ['Emotional Awareness'], [
                self::quiz('Which is a more precise word than bad?', ['Okay', 'Stuff', 'Disappointed'], 2, 'Disappointed is more specific.'),
                self::quiz('Emotions are best seen as...', ['Enemies', 'Information', 'Proof of weakness'], 1, 'Emotions carry information.'),
                self::quiz('Mind reading in unhelpful thinking means...', ['Assuming you know what others think', 'Reading a book', 'Asking someone how they feel'], 0, 'Mind reading means assuming what others think.'),
                self::quiz('To challenge a worrying thought, ask...', ['How can I avoid thinking?', 'Who can I blame?', 'What is the evidence?'], 2, 'Check the evidence.'),
            ]),
        ]);
    }

    private function managingEmotions(): array
    {
        return self::module('Managing Emotions', 'Understand stress, build a coping toolkit, and respond instead of react.', [
            self::lesson('Stress and Your Body', 'Learn how the stress response works.', ['Self-Regulation', 'Calming Strategies'], [
                self::video('The Stress Response', "Stress is the body's response to demands or threats. When your brain senses a challenge, it releases hormones like adrenaline. Your heart beats faster, you breathe quicker, and your muscles tense. This fight-or-flight response is useful in real danger, but it can also switch on before a test or an argument.\n\nA little stress can help you focus, but long-lasting stress can leave you tired and irritable. Sleep, movement, healthy food, and time with people you trust all help your body recover. Slow breathing, with longer out-breaths, helps signal your body to calm down.", 100),
                self::quiz('What happens in the body during the stress response?', ['The body shuts down completely', 'Heart rate and breathing speed up', 'Nothing changes'], 1, 'Heart rate and breathing speed up.'),
                self::quiz('Which habit helps the body recover from stress?', ['Skipping sleep to study all night', 'Avoiding all people', 'Enough sleep and regular movement'], 2, 'Sleep and movement help recovery.'),
                self::project('Stress Signals Chart', 'Map your stress signals and recovery habits.', ['List five situations that make you feel stressed.', 'For each, write the body signals you notice.', 'List three habits that help you recover, such as sleep, movement, or time outdoors.', 'Pick one habit to improve for a week and track it.']),
            ], 12),

            self::lesson('Your Coping Toolkit', 'Choose healthy coping strategies that fit the situation.', ['Calming Strategies', 'Resilience and Adaptability'], [
                self::video('Coping That Works', "A coping strategy is something you do to handle a tough feeling. Helpful strategies fit the situation. Breathing and relaxing help when your body is wound up. Movement burns off tension. Creative outlets like drawing, music, or writing let feelings out. Problem-solving helps when something can be fixed. Talking to someone helps when you feel stuck or alone.\n\nBe careful with avoidance, like constantly distracting yourself or bottling things up. A short break can help, but if you never face a problem, it usually grows. Strong toolkits mix several strategies.", 100),
                self::quiz('Which coping strategy fits when you feel wound up and tense?', ['Bottling it up for months', 'Slow breathing or a short walk', 'Ignoring sleep'], 1, 'Breathing and movement help tension.'),
                self::quiz('Why can only avoiding a problem make it worse?', ['Avoiding always solves problems', 'Problems disappear when ignored', 'The problem often stays and may grow'], 2, 'Problems usually stay until they are faced.'),
                self::aiChat('Build a Toolkit With Nova', 'Describe a stressful situation to Nova and choose three coping strategies that fit it.', 'Describe a pretend or past stressful situation, like a big test. Ask Nova for three coping strategies that match it, then say which one you would try first and why.', self::NOVA),
            ], 12),

            self::lesson('Pause and Respond', 'Choose your response instead of reacting automatically.', ['Self-Regulation', 'Problem Solving'], [
                self::video('The Gap', "A reaction is automatic and quick. A response is chosen. Between a trigger and your behaviour there is a gap, and you can make that gap bigger with a pause. Take a breath, name the emotion, and ask what you want to happen.\n\nThen communicate clearly with an I-statement. Instead of You always ignore me, try, I feel left out when I am not included, and I would like us to plan together. I-statements describe your feeling and need without blaming. They make it easier for the other person to listen.", 95),
                self::quiz('What is the difference between reacting and responding?', ['They are exactly the same', 'A reaction is always planned', 'A response is chosen after a pause'], 2, 'A response is chosen after a pause.'),
                self::quiz('Which is an I-statement?', ['You never include me', 'I feel left out when I am not included', 'Everyone always ignores me'], 1, 'I-statements describe your own feeling.'),
                self::project('Rewrite It', 'Turn blaming messages into I-statements.', ['Write three blaming messages, such as You never listen.', 'Rewrite each as an I-statement with a feeling and a need.', 'Practise saying them aloud with a friend or family member.', 'Notice how they sound different.']),
            ], 12),

            self::checkup('Module 2 Check-Up', 'Show what you know about managing emotions.', ['Self-Regulation', 'Calming Strategies'], [
                self::quiz('What does the stress response do to your breathing?', ['Stops it', 'Speeds it up', 'Makes it permanently slow'], 1, 'Breathing speeds up.'),
                self::quiz('A strong coping toolkit usually...', ['Uses only one strategy', 'Uses none', 'Mixes several strategies'], 2, 'Mixing strategies works best.'),
                self::quiz('An I-statement avoids...', ['Feelings', 'Blaming', 'Asking'], 1, 'I-statements avoid blame.'),
                self::quiz('Which helps you respond rather than react?', ['Taking a pause and a breath', 'Replying instantly while angry', 'Sending a message in capital letters'], 0, 'A pause creates room to choose.'),
            ]),
        ]);
    }

    private function resilienceAndConnection(): array
    {
        return self::module('Resilience and Connection', 'Build kind self-talk, bounce back from setbacks, and ask for support.', [
            self::lesson('Your Inner Voice', 'Notice harsh self-talk and rewrite it fairly.', ['Confidence and Self-Esteem', 'Resilience and Adaptability'], [
                self::video('Self-Talk', "Everyone has an inner voice that comments on what we do. Sometimes it is encouraging, and sometimes it is harsh: I always mess up, I am so stupid. Harsh self-talk makes it harder to try again.\n\nSelf-compassion means talking to yourself the way you would talk to a good friend. Notice the harsh thought, check the evidence, and rewrite it kindly and honestly. Instead of I always fail, try, that did not go well, and I can learn from it. Kind self-talk is not lying to yourself. It is being fair and realistic.", 95),
                self::quiz('What is self-compassion?', ['Ignoring all your mistakes', 'Talking to yourself kindly, like you would to a good friend', 'Believing you are perfect'], 1, 'It means treating yourself kindly and fairly.'),
                self::quiz('Which is a fairer, kinder rewrite of I always fail?', ['I will never try again', 'Nobody else ever fails', 'That did not go well, and I can learn from it'], 2, 'It is honest and helpful.'),
                self::project('Inner Voice Makeover', 'Rewrite harsh self-talk.', ['Write five harsh things your inner voice has said.', 'Check the evidence for each one.', 'Rewrite each in a fair, kind way, as a good friend would.', 'Pick your favourite rewrite and put it where you will see it.']),
            ], 12),

            self::lesson('Bouncing Back', 'Build resilience after setbacks.', ['Resilience and Adaptability'], [
                self::video('Resilience', "Resilience is the ability to adapt and recover after setbacks. Resilient people still feel disappointed, but they keep going. Habits that build resilience include seeing setbacks as temporary, breaking problems into smaller steps, learning from what happened, and leaning on people who support you.\n\nA useful routine after a setback is: feel it, name it, learn from it, plan the next step. Athletes, scientists, and artists all experience many failures on the way to success. Each failure carries lessons.", 90),
                self::quiz('What is resilience?', ['Never feeling disappointed', 'Avoiding anything difficult', 'Adapting and recovering after a setback'], 2, 'Resilience is recovering and adapting.'),
                self::quiz('Which routine fits bouncing back after a setback?', ['Blame everyone and quit', 'Feel it, name it, learn from it, plan the next step', 'Pretend nothing happened'], 1, 'This routine helps you move forward.'),
                self::aiChat('Plan a Comeback With Nova', 'Tell Nova about a setback and make a plan for the next step.', 'Tell Nova about a real or pretend setback, like a bad test result. Ask Nova to help you feel it, name it, learn from it, and plan your next step.', self::NOVA),
            ], 12),

            self::lesson('Asking for Support', 'Learn how to ask for help and support a friend.', ['Help-Seeking and Safety Communication', 'Empathy'], [
                self::video('You Are Not Alone', "Asking for support is a skill. Choose a trusted person, such as a parent, relative, teacher, or school counsellor, and a calm time. Start simply: I have been feeling really stressed, and I would like to talk. You do not need perfect words.\n\nIf a friend tells you they are struggling, listen, thank them for trusting you, and encourage them to talk to a trusted adult. You do not have to solve it alone. If you or a friend ever feels unsafe, tell a trusted adult immediately, or contact your local emergency or helpline service. Getting help early makes things easier.", 105),
                self::quiz('A good way to start asking for support is...', ['Say nothing and hope people notice', 'Post vague hints online and wait', 'I have been feeling stressed, and I would like to talk'], 2, 'A simple, direct sentence is enough.'),
                self::quiz('A friend tells you they are really struggling. What helps most?', ['Promise to keep it secret no matter what', 'Listen, thank them, and encourage them to talk to a trusted adult', 'Tell them to just cheer up'], 1, 'Listen and encourage them to involve a trusted adult.'),
                self::project('My Support Map', 'Map the people who can support you.', ['Draw three circles: family, school, and community.', 'Write the names of trusted people in each circle.', 'Next to each name, write what kind of support they offer.', 'Write the sentence you would use to start a conversation.']),
            ], 12),

            self::checkup('Module 3 Check-Up', 'Show what you know about resilience and support.', ['Resilience and Adaptability', 'Help-Seeking and Safety Communication'], [
                self::quiz('Harsh self-talk usually...', ['Always motivates', 'Has no effect', 'Makes it harder to try again'], 2, 'Harsh self-talk often discourages trying again.'),
                self::quiz('Resilient people...', ['Never feel sad', 'Still feel disappointed but keep going', 'Never ask for help'], 1, 'They keep going despite disappointment.'),
                self::quiz('If you ever feel unsafe, you should...', ['Tell a trusted adult as soon as you can', 'Keep it to yourself', 'Wait a few weeks'], 0, 'Tell a trusted adult.'),
                self::quiz('Asking for support is...', ['Always a burden', 'Only for adults', 'A skill and a sign of strength'], 2, 'Asking for support is a skill.'),
            ]),
        ]);
    }

    private function finalQuest(): array
    {
        return self::module('Final Quest: My Wellbeing Plan', 'Build a personal plan, then take the final test.', [
            self::lesson('Capstone: My Wellbeing Plan', 'Combine your tools into a plan you can use.', ['Self-Regulation', 'Emotional Awareness', 'Resilience and Adaptability'], [
                self::video('Capstone Brief', "Time for your capstone: a personal wellbeing plan. It is a one-page guide for stressful times. Include your early warning signs, the precise words for feelings you often have, three coping strategies that fit different situations, a kinder self-talk sentence, and the trusted people you can contact.\n\nAdd one daily habit that supports your wellbeing, like sleep, movement, or time outdoors. Review your plan regularly, because what works can change as you grow.", 85),
                self::project('My Wellbeing Plan', 'Write a one-page personal wellbeing plan.', ['Write your early warning signs, in your body and in your thoughts.', 'List three precise feeling words you often use.', 'Choose three coping strategies for different situations.', 'Write a kind self-talk sentence you believe.', 'List two or three trusted people and one daily habit that supports you.']),
                self::aiChat('Review Your Plan With Nova', 'Share your plan with Nova and ask for one idea to improve it.', 'Tell Nova about your wellbeing plan. Ask: What is missing? Which tool would help most in a tough week?', self::NOVA),
            ], 15),

            self::lesson('Final Test: Mind and Feelings', 'Answer ten questions to show you understand your emotions!', ['Emotional Awareness', 'Self-Regulation'], [
                self::quiz('Emotions are best described as...', ['Mistakes', 'Signals that give information', 'Weaknesses'], 1, 'Emotions are signals.'),
                self::quiz('Which is the most precise feeling word?', ['Bad', 'Off', 'Overwhelmed'], 2, 'Overwhelmed is specific.'),
                self::quiz('Catastrophising means...', ['Planning ahead', 'Staying calm', 'Imagining the worst possible outcome'], 2, 'It means imagining the worst.'),
                self::quiz('During the stress response, the body...', ['Falls asleep', 'Speeds up heart rate and breathing', 'Stops working'], 1, 'Heart rate and breathing speed up.'),
                self::quiz('Which habit helps the body recover from stress?', ['Sleep and movement', 'Skipping sleep', 'Avoiding everyone'], 0, 'Sleep and movement help recovery.'),
                self::quiz('A response differs from a reaction because it is...', ['Automatic', 'Always angry', 'Chosen after a pause'], 2, 'A response is chosen.'),
                self::quiz('Which is an I-statement?', ['You never help me', 'I feel nervous about the test and would like some help', 'Everyone ignores me'], 1, 'I-statements describe your own feeling and need.'),
                self::quiz('Kind self-talk is...', ['Lying to yourself', 'Only for winners', 'Fair and realistic'], 2, 'It is fair and realistic.'),
                self::quiz('Resilience means...', ['Recovering and adapting after setbacks', 'Never failing', 'Doing everything alone'], 0, 'Resilience is recovering and adapting.'),
                self::quiz('If you feel unsafe or overwhelmed, you should...', ['Keep it hidden', 'Tell a trusted adult as soon as you can', 'Wait it out alone'], 1, 'Tell a trusted adult.'),
            ], 15),
        ]);
    }
}