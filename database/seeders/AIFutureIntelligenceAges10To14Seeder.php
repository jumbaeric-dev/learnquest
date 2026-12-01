<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class AIFutureIntelligenceAges10To14Seeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a friendly learning buddy for learners aged 10 to 14. Be clear, honest, and encouraging, keep answers short, and say when you are not sure. Always be honest that you are an AI and can make mistakes. Do not write complete homework for the learner; give hints and feedback instead.';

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
                'AI Innovators: How Intelligent Systems Work',
                'Understand how AI really works: narrow AI, machine learning, training and testing, data bias, language models, prompt engineering, deepfakes, privacy, and responsible use. Then pitch your own AI project.',
                '10-14',
                [$this->foundations(), $this->machineLearning(), $this->languageAndGenerativeAi(), $this->ethicsAndSafety(), $this->finalQuest()]
            ),
        ];
    }

    private function foundations(): array
    {
        return self::module('Foundations of AI', 'Learn what AI is, how it differs from rule-based software, and where it is used.', [
            self::lesson('What AI Is (and Is Not)', 'Separate real AI from science fiction.', ['AI Literacy', 'Critical Thinking'], [
                self::video('Narrow AI', "Artificial intelligence is the science of building computer systems that perform tasks that normally need human intelligence, such as recognising speech, translating languages, or recommending videos. Every AI in use today is narrow AI: it is good at one specific job and cannot do others. A chess AI cannot write a poem, and a photo tagger cannot drive a car. The robots with human-like minds in films are science fiction, not real. AI is a tool built by people, trained on data, and used for goals that people choose.", 95),
                self::quiz('What is narrow AI?', ['AI that can do any job a human can', 'AI that is good at one specific job', 'AI that only works at night'], 1, 'Narrow AI is built for specific tasks.'),
                self::quiz('Which statement about today\'s AI is most accurate?', ['It has feelings and wants like a person', 'It understands everything it says', 'It is a tool trained on data for specific tasks'], 2, 'Today\'s AI is a trained tool.'),
                self::challenge('AI Audit', 'List ten technologies you use or see each week. Decide which ones use AI and which do not, and explain your reasoning. Pick two borderline cases and say what extra information you would need to decide.', 'medium'),
            ], 12),

            self::lesson('Rules vs Learning', 'Compare hand-written rules with machine learning.', ['AI Literacy', 'Machine Learning Basics'], [
                self::video('Two Ways to Build Smart Software', "There are two main ways to build software that seems smart. In rule-based systems, programmers write explicit if-then rules, such as: if the email contains free money, mark it as spam. This works for simple jobs but breaks when situations are messy. In machine learning, we give the computer many labelled examples and let it find patterns itself. A spam filter can learn from thousands of emails that people marked as spam or not spam. Machine learning handles messy tasks better, but it depends on good data and can be hard to explain.", 100),
                self::quiz('A spam filter learns from thousands of emails marked spam or not spam. Which approach is this?', ['Rule-based programming', 'Machine learning', 'Random guessing'], 1, 'Learning from labelled examples is machine learning.'),
                self::quiz('What is one weakness of machine learning?', ['It needs no data at all', 'It can never handle messy tasks', 'It depends on good data and can be hard to explain'], 2, 'It depends on good data.'),
                self::challenge('Rules or Examples?', 'Choose a task, like recognising a handwritten number 8. Try to write explicit rules a computer could follow. How many rules do you need? Where do the rules fail? Explain why showing examples could work better.', 'medium'),
            ], 12),

            self::lesson('AI in the World', 'Explore real uses of AI and the questions each one raises.', ['AI Literacy', 'Critical Thinking'], [
                self::video('AI at Work', "AI is already helping in many fields. In healthcare, it can help doctors spot patterns in medical scans. In farming, it helps check crops from the air. In science, it helps analyse huge amounts of data. In daily life, it powers maps, translation, and recommendations. But every use raises questions. Who checks the results? Whose data was used? Who benefits, and who could be left out? Thoughtful innovators ask these questions before they build.", 90),
                self::quiz('Which is a good question to ask about a new AI tool?', ['How can I keep it secret?', 'Whose data was used, and who might be left out?', 'Does anyone need to check it?'], 1, 'Asking whose data was used and who is left out reveals risks.'),
                self::quiz('In healthcare, AI is best described as...', ['A replacement for all doctors', 'A toy for patients', 'A tool that helps doctors, who still make the decisions'], 2, 'AI helps, and people decide.'),
                self::challenge('AI Impact Map', 'Pick one AI application (maps, medicine, translation, or farming). Make a map with three benefits, three risks, and three questions you would ask before using it. Which risk worries you most, and what could reduce it?', 'medium'),
            ], 12),
        ]);
    }

    private function machineLearning(): array
    {
        return self::module('Machine Learning', 'Understand training, testing, data quality, bias, and the main kinds of learning tasks.', [
            self::lesson('Training and Testing', 'See how models learn, and how we know they really learned.', ['Machine Learning Basics', 'Data Awareness'], [
                self::video('Train, Test, Improve', "A machine learning model learns in stages. First comes training: the model studies labelled examples and adjusts itself to make fewer mistakes. Then comes testing: we check the model on new examples it has never seen, to measure accuracy, the percentage it gets right. If a model scores 95 percent on its training data but only 60 percent on new data, it has memorised instead of learned. This is called overfitting. Good models do well on new data, not only on the examples they practised.", 95),
                self::quiz('A model gets 98% on its training data but only 55% on new data. What is the likely problem?', ['Perfect learning', 'Too much testing', 'Overfitting'], 2, 'That gap is overfitting.'),
                self::quiz('Why do we test a model on new examples?', ['To see if it learned the pattern, not just memorised', 'To make training faster', 'To remove all data'], 0, 'New examples show whether it really learned.'),
                self::challenge('Memorise or Learn?', 'Make 10 flashcards of simple word problems. Study 5 by memorising the answers, and learn the method for the other 5. Then try 5 brand-new problems. Which approach did better? Relate this to training and testing an AI.', 'medium'),
            ], 12),

            self::lesson('Data Quality and Bias', 'Learn how poor or unfair data leads to poor or unfair AI.', ['Data Awareness', 'AI Limitations and Bias Awareness'], [
                self::video('Garbage In, Garbage Out', "A model is only as good as its data. If the data is messy, wrong, or missing groups of people, the model will be too. This is called garbage in, garbage out. Bias happens when training data does not fairly represent everyone. If a face recognition system is trained mostly on one group, it can perform worse for others, which can cause real harm. Fixing bias means collecting more representative data, testing on different groups, and keeping humans in the loop.", 95),
                self::quiz('What does garbage in, garbage out mean?', ['Rubbish should go in the bin', 'Poor quality data leads to poor quality results', 'More data is always bad'], 1, 'Bad data gives bad results.'),
                self::quiz('Which step helps reduce bias?', ['Using only one kind of example', 'Never checking results', 'Testing on many different groups of people'], 2, 'Testing on different groups finds bias.'),
                self::challenge('Spot the Biased Sample', 'A school survey asks only the football team what lunch the whole school should have. Explain why the data is biased. Design a fairer way to collect the data, then explain how the same idea applies to training data for an AI.', 'medium'),
            ], 12),

            self::lesson('Classification and Prediction', 'Learn the two main families of machine learning tasks.', ['Machine Learning Basics', 'Computational Thinking'], [
                self::video('Labels and Numbers', "Many machine learning tasks fall into two families. Classification sorts things into categories, like deciding whether a photo shows a cat or a dog, or whether an email is spam. Number prediction, called regression, estimates a quantity, like tomorrow's temperature or a house price. Models learn from labelled examples, which is called supervised learning. Neural networks are one popular type of model. They are built from layers of simple connected units that each detect small patterns, and together they can recognise complex ones like faces or words.", 100),
                self::quiz('Deciding whether an email is spam or not spam is an example of...', ['Classification', 'Predicting a house price', 'Drawing'], 0, 'Sorting into categories is classification.'),
                self::quiz('Estimating tomorrow\'s temperature in degrees is an example of...', ['Classification into two groups', 'Predicting a number', 'Counting letters'], 1, 'Estimating a quantity is number prediction.'),
                self::challenge('Classify or Predict?', 'List six AI tasks (for example, translating, sorting photos, forecasting rain, or recommending songs). Mark each as classification, number prediction, or something else, and explain why. Then describe the labelled examples you would need to train one of them.', 'medium'),
            ], 12),
        ]);
    }

    private function languageAndGenerativeAi(): array
    {
        return self::module('Language and Generative AI', 'Understand chatbots, write strong prompts, and judge what is real.', [
            self::lesson('How Chatbots Work', 'Learn how language models predict text and why they can be wrong.', ['AI Literacy', 'Machine Learning Basics'], [
                self::video('Predicting the Next Word', "Chatbots like Nova are built on large language models. A language model is trained on huge amounts of text to predict which word is likely to come next. Repeating that prediction again and again produces sentences, paragraphs, and stories. This is why chatbots sound fluent. But predicting likely words is not the same as knowing facts. A model can produce a confident answer that is wrong, known as a hallucination. It does not truly understand or have experiences. So always verify important information.", 95),
                self::quiz('What is a language model mainly trained to do?', ['Store every fact perfectly', 'Feel emotions', 'Predict which word is likely to come next'], 2, 'It predicts likely next words.'),
                self::quiz('What is a hallucination in AI?', ['A dream the chatbot has', 'A confident answer that is false or made up', 'A broken screen'], 1, 'A hallucination is a confident but false answer.'),
                self::aiChat('Question Nova', 'Ask Nova how it works and test whether it admits what it does not know.', 'Ask Nova: How do you decide what words to say? Then ask it something very obscure and see if it admits when it is unsure.', self::NOVA . ' Explain simply that you predict text and that you can be wrong.'),
            ], 12),

            self::lesson('Prompt Engineering', 'Write prompts that get clear, useful results.', ['Prompting Skills', 'Creative Thinking'], [
                self::video('Writing Better Prompts', "Prompt engineering means writing instructions that get useful results from an AI. A strong prompt often has four parts. Role: who the AI should act as, like a friendly science tutor. Task: exactly what you want. Context: details the AI needs, such as your grade level or topic. Format: how the answer should look, like three bullet points or a short table. You can also give an example of the style you want. If the first answer is not right, refine the prompt and try again. Treat it like a conversation, and always check the answer.", 100),
                self::quiz('Which is NOT usually a part of a strong prompt?', ['Role', 'Task', 'A secret password'], 2, 'Never put passwords in a prompt.'),
                self::quiz('The first answer is not quite right. What is the best next move?', ['Give up on the tool', 'Refine the prompt with clearer details', 'Believe it anyway'], 1, 'Refine the prompt and try again.'),
                self::challenge('Prompt Lab', 'Pick a topic you are studying. Write a weak prompt, then rewrite it with role, task, context, and format. With a grown-up\'s OK, try both with Nova and compare the answers. Which parts of the prompt made the biggest difference?', 'medium'),
            ], 12),

            self::lesson('Generative AI: Real or Fake?', 'Learn how AI makes content and how to check what you see.', ['Evidence and Information Literacy', 'Media and Misinformation Awareness'], [
                self::video('Made by AI', "Generative AI creates new content, like images, music, text, and video, by learning patterns from existing examples. It can be wonderful for creativity. But it can also make deepfakes, fake images or videos that look real, and it raises questions about copyright and credit. How do you stay smart? Check the source. Look for odd details, like strange hands or garbled text. Search to see if trusted outlets report the same thing. Ask: who made this, and why? And label AI-made work honestly when you share it.", 95),
                self::quiz('What is a deepfake?', ['A very deep swimming pool', 'A fake image or video made to look real', 'A password'], 1, 'A deepfake is made to look real but is fake.'),
                self::quiz('You see a shocking video online. What should you do first?', ['Share it with everyone', 'Assume it must be true', 'Check the source and look for trusted reports'], 2, 'Check before you believe or share.'),
                self::challenge('Source Detective', 'With a grown-up, find a surprising picture or claim online. Investigate: who posted it, can you find it from a trusted source, and are there signs it was edited or AI-made? Write a short verdict (real, fake, or not sure) and explain why.', 'medium'),
            ], 12),
        ]);
    }

    private function ethicsAndSafety(): array
    {
        return self::module('Ethics, Privacy, and Safety', 'Protect your data, use AI responsibly, and think about the future.', [
            self::lesson('Privacy and Your Data', 'Understand your digital footprint and how to protect it.', ['Online Privacy and Security', 'Data Awareness'], [
                self::video('Your Digital Footprint', "Every time you use an app, you leave data behind: what you search, watch, and click. This is your digital footprint. Companies may use data to personalise your experience, and some also use it to train AI or show adverts. Before sharing information, ask: do I need to share this? Who will see it? Can I take it back? Protect yourself with strong unique passwords and privacy settings, and never put personal details such as your address, school, or photos into AI tools or public posts without a trusted adult's guidance.", 95),
                self::quiz('What is a digital footprint?', ['A shoe print on a keyboard', 'The trail of data you leave when you use online services', 'A type of virus'], 1, 'It is the data trail you leave online.'),
                self::quiz('Which is the safest thing to type into an AI chatbot?', ['Your home address', 'Your passwords', 'A question about how volcanoes work'], 2, 'General questions are safe; personal details are not.'),
                self::challenge('Privacy Check-Up', 'With a grown-up, review the privacy settings of one app or game you use. Write what data it collects, what you can turn off, and one change you will make. Then write a checklist of five habits that protect your data.', 'medium'),
            ], 12),

            self::lesson('AI Safety and Responsible Use', 'Use AI honestly, kindly, and in ways that help you learn.', ['Responsible AI Use', 'Critical Thinking'], [
                self::video('Use AI Wisely', "Using AI responsibly means using it to help you think, not to think for you. Be honest: if AI helped with schoolwork, follow your teacher's rules and say how you used it. Learning happens when you do the thinking, so ask AI to explain, quiz you, or give feedback, rather than copying answers. Protect privacy. Check facts. Be kind, and never use AI to bully, trick, or impersonate people. And if something online feels wrong or unsafe, tell a trusted adult. Responsible users shape how AI is used in the future.", 95),
                self::quiz('Which is a responsible way to use AI for homework?', ['Copy the answer without reading it', 'Ask it to explain an idea, then do the work yourself', 'Hide that you used it when the rules say to share'], 1, 'Use AI to understand, then do your own thinking.'),
                self::quiz('A classmate asks you to use AI to make a fake, mean picture of someone. What should you do?', ['Make it quickly', 'Post it for a joke', 'Refuse, and tell a trusted adult if it continues'], 2, 'Never use AI to hurt or trick people.'),
                self::project('My Responsible AI Pledge', 'Write your own promises for using AI well.', ['Write five promises about how you will use AI, covering honesty, privacy, kindness, checking facts, and learning.', 'Make your pledge into a short poster.', 'Share it with a family member or teacher and ask what they would add.']),
            ], 12),

            self::lesson('AI, Jobs, and the Future', 'Think about how AI will change work and who shapes the future.', ['AI Literacy', 'Critical Thinking', 'Creative Thinking'], [
                self::video('Shaping the Future', "AI is changing how people work. Some tasks, especially repetitive ones, can be done faster by machines, and new jobs appear too, like AI trainers, data analysts, and ethics reviewers. Skills that stay valuable include creativity, teamwork, empathy, curiosity, and learning how to learn. Human oversight matters: people must decide goals, review results, and take responsibility. The future of AI is not decided by machines. It is shaped by the choices people make. You could be one of the people who makes those choices.", 90),
                self::quiz('Which skills are likely to stay valuable as AI grows?', ['Only memorising lists of facts', 'Creativity, teamwork, empathy, and curiosity', 'Avoiding all technology'], 1, 'Human skills stay valuable.'),
                self::quiz('Who is responsible for how AI is used?', ['Only the AI itself', 'Nobody', 'The people who build, choose, and use it'], 2, 'People are responsible.'),
                self::challenge('Future Job Designer', 'Invent a job that might exist in 15 years because of AI. Write its title, what the person does, which human skills it needs, and one ethical rule the worker must follow. Present your job to someone at home.', 'medium'),
            ], 12),
        ]);
    }

    private function finalQuest(): array
    {
        return self::module('Final Quest: Capstone', 'Pitch an AI project, then take the final test.', [
            self::lesson('Capstone: Pitch an AI Project', 'Design a responsible AI project and pitch it.', ['AI Literacy', 'Responsible AI Use', 'Creative Thinking'], [
                self::video('Capstone Brief', "It is capstone time! Design an AI project that solves a real problem. Your pitch should answer these questions. What problem does it solve, and for whom? What data would it learn from, and is that data fair and private? How will you test it, and what accuracy are you aiming for? What could go wrong, and how will humans stay in charge? And how will you explain it honestly to its users? Strong innovators plan for benefits and risks together.", 90),
                self::project('My AI Project Pitch', 'Plan a responsible AI project on paper.', ['Describe the problem and who it helps.', 'List the data it needs and how you will keep that data fair and private.', 'Write how you will test it and the accuracy you are aiming for.', 'List two risks and how humans will stay in charge.', 'Write a short pitch paragraph explaining it honestly to users.']),
                self::aiChat('Pitch to Nova', 'Pitch your AI project to Nova and answer one tough question about fairness or safety.', 'Tell Nova your AI project pitch. Ask: What risk have I missed? How could I make it fairer?', self::NOVA . ' Ask one tough but friendly question about fairness, privacy, or safety.'),
            ], 15),

            self::lesson('Final Test: AI Innovators', 'Answer ten questions to prove you are an AI Innovator!', ['AI Literacy', 'Responsible AI Use'], [
                self::quiz('What is narrow AI?', ['AI that can do everything', 'AI that handles one specific kind of task', 'AI with human feelings'], 1, 'Narrow AI does specific tasks.'),
                self::quiz('Which approach lets a computer find patterns from many labelled examples?', ['Writing every rule by hand', 'Random guessing', 'Machine learning'], 2, 'That is machine learning.'),
                self::quiz('A model scores 99% on training data and 50% on new data. This suggests...', ['Overfitting', 'Excellent learning', 'A broken keyboard'], 0, 'It memorised instead of learned.'),
                self::quiz('Which step helps reduce bias in AI?', ['Skipping checks', 'Testing on many different groups', 'Using one type of example'], 1, 'Testing on different groups reveals bias.'),
                self::quiz('A large language model is mainly trained to...', ['Run a robot body', 'Recognise your face', 'Predict the next word'], 2, 'It predicts likely next words.'),
                self::quiz('A confident chatbot answer that is actually false is called...', ['A hallucination', 'A prompt', 'A password'], 0, 'That is a hallucination.'),
                self::quiz('Which is part of a strong prompt?', ['A random emoji', 'Role, task, context, and format', 'Only the word help'], 1, 'Good prompts are clear and specific.'),
                self::quiz('Which is private information to protect?', ['The capital of France', 'A fact about frogs', 'Your home address'], 2, 'Addresses are private.'),
                self::quiz('What is a deepfake?', ['A fake image or video made to look real', 'A deep ocean map', 'A type of battery'], 0, 'A deepfake looks real but is fake.'),
                self::quiz('Who stays responsible for decisions made with AI?', ['The AI alone', 'The people who use and build it', 'Nobody'], 1, 'People stay responsible.'),
            ], 15),
        ]);
    }
}