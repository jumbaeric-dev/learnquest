<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class MoneyFinancialWisdomAges3To5Seeder extends WorldContentSeeder
{
    protected function worldSlug(): string
    {
        return 'money-financial-wisdom';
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
                'Little Savers: First Steps With Money',
                'A play-based first look at money for ages 3 to 5, best enjoyed with a grown-up. Children learn what money is, the difference between needs and wants, and how to save, share, and take care of money.',
                '3-5',
                [$this->whatIsMoney(), $this->needsAndWants(), $this->saveShareSpend(), $this->showWhatYouKnow()]
            ),
        ];
    }

    private function whatIsMoney(): array
    {
        return self::module('What Is Money?', 'Meet coins and notes, go shopping, and find out where money comes from.', [
            self::lesson('Coins and Notes', 'Learn that money helps us buy things.', ['Money Awareness'], [
                self::video('Money Helps Us Buy', "Hello, little saver! Money helps us buy things we need and want. Money comes as coins and notes. Coins are small and round. Notes are flat, like paper. Each coin and note has a number that tells how much it is worth. When we give money to a shop, we get something in return, like a banana or a book!", 50),
                self::quiz('Which one is a coin?', ['🪙', '🍌', '📕'], 0, 'A coin is small, round money.'),
                self::quiz('What do we give a shop to buy something?', ['🌧️ Rain', '💰 Money', '🍃 A leaf'], 1, 'We give money.'),
                self::project('Coin Sort', 'Sort coins with a grown-up watching. Coins are never for mouths.', ['Ask a grown-up for some coins, or make paper coins.', 'Sort them into piles that look the same.', 'Point to the number on each coin.', 'Count how many are in each pile.']),
            ], 6),

            self::lesson('Shopping Time', 'Learn how shopping works.', ['Money Awareness'], [
                self::video('At the Shop', "Let's go shopping! At the shop we choose what we want, and we give money to the shopkeeper. The shopkeeper gives us our things, and sometimes gives back some money called change. Let's say please and thank you! Let's pretend to play shop at home.", 50),
                self::quiz('Who do we give money to at a shop?', ['🐱 A cat', '🧑‍💼 The shopkeeper'], 1, 'The shopkeeper takes the money.'),
                self::quiz('What do we say when someone helps us?', ['🙏 Thank you', '😠 Give me!'], 0, 'We say thank you.'),
                self::project('Play Shop', 'Set up a pretend shop at home.', ['Choose five toys or snacks to sell.', 'Make price tags with 1, 2, or 3 coins.', 'Take turns being the shopkeeper and the customer.', 'Say please and thank you.']),
            ], 6),

            self::lesson('Where Money Comes From', 'Learn that people work to earn money.', ['Earning and Work'], [
                self::video('People Work', "Grown-ups earn money by working. A baker bakes bread. A teacher helps children learn. A driver drives a bus. A farmer grows food. When people do useful jobs, they earn money, and they use it to buy food, homes, and clothes. What job would you like when you grow up?", 50),
                self::quiz('Which person is working?', ['🧑‍🍳 A baker making bread', '🐶 A dog sleeping'], 0, 'The baker is doing a job.'),
                self::quiz('Why do grown-ups work?', ['🎈 Only to play', '💰 To earn money for things we need'], 1, 'Work earns money for needs.'),
                self::project('Job Dress-Up', 'Dress up for a job and play.', ['Choose a job, like baker, doctor, or driver.', 'Find things to dress up, like a hat or an apron.', 'Act out what the person does.', 'Tell your grown-up how this job helps people.']),
            ], 6),

            self::checkup('Module 1 Check-Up', 'Show what you know about money.', ['Money Awareness', 'Earning and Work'], [
                self::quiz('Money comes as...', ['🪙 Coins and notes', '🍎 Apples'], 0, 'Money comes as coins and notes.'),
                self::quiz('In a shop we give money and get...', ['😴 A nap', '🛍️ Something to take home'], 1, 'We get what we buy.'),
                self::quiz('Which is a job?', ['🧑‍🏫 Teacher', '🧸 Teddy bear'], 0, 'A teacher has a job.'),
                self::quiz('What is it called when the shopkeeper gives some money back?', ['🌳 A tree', '🪙 Change'], 1, 'It is called change.'),
            ]),
        ]);
    }

    private function needsAndWants(): array
    {
        return self::module('Needs and Wants', 'Tell the difference between things we need and things we want.', [
            self::lesson('Things We Need', 'Learn what we need to be safe and healthy.', ['Needs and Wants'], [
                self::video('Needs Keep Us Safe', "Needs are things we must have to be safe and healthy. We need water to drink. We need food to eat. We need a home to sleep in, and clothes to keep us warm. Needs come first! Can you point to something you need?", 45),
                self::quiz('Which do we NEED?', ['🥛 Water', '🎮 A video game'], 0, 'We need water.'),
                self::quiz('Which is a need?', ['🍬 Lots of candy', '🏠 A safe home'], 1, 'A safe home is a need.'),
                self::project('Needs Hunt', 'Hunt for needs at home.', ['Walk around your home with a grown-up.', 'Find something that gives us water or food.', 'Find something that keeps us warm.', 'Point to each need and say its name.']),
            ], 6),

            self::lesson('Things We Want', 'Learn that wants are fun but not must-haves.', ['Needs and Wants'], [
                self::video('Wants Are Fun', "Wants are things that are nice to have, but we can be safe and healthy without them. Toys, treats, and games are wants. Wants are fun, and it is okay to want things! But needs come first. Let's sort things: is it a need or a want?", 45),
                self::quiz('Which is a WANT?', ['🧸 A toy', '🥦 Healthy food'], 0, 'A toy is a want.'),
                self::quiz('Do we always get what we want?', ['❌ No, not always', '✅ Yes, always'], 0, 'We cannot always have what we want.'),
                self::project('Need or Want Sort', 'Sort pictures into needs and wants.', ['Draw two boxes: Needs and Wants.', 'Cut or draw pictures of water, a toy, a coat, and a sweet.', 'Put each picture in the right box.', 'Tell your grown-up why.']),
            ], 6),

            self::lesson('Choosing', 'Learn that we sometimes choose one thing.', ['Needs and Wants', 'Decision Making'], [
                self::video('Choose One', "We cannot have everything, so we choose. If you have one coin, you can pick a sticker or a small ball, but not both. Choosing one means not choosing the other. Take a breath, think, and choose what you like best. It is okay to take your time!", 50),
                self::quiz('You have one coin. A sticker costs one coin and a ball costs one coin. Can you buy both?', ['✅ Yes', '❌ No, only one'], 1, 'One coin buys only one.'),
                self::quiz('Before choosing, we should...', ['🤔 Stop and think', '🏃 Grab it fast'], 0, 'We stop and think.'),
                self::project('Pick One', 'Practise choosing one thing.', ['Lay out two small treats or toys.', 'Pretend you can only pick one.', 'Say why you chose it.', 'Try again with two different things.']),
            ], 6),

            self::checkup('Module 2 Check-Up', 'Show what you know about needs and wants.', ['Needs and Wants'], [
                self::quiz('Which is a need?', ['🪁 A kite', '🍎 Food'], 1, 'Food is a need.'),
                self::quiz('Which is a want?', ['🎈 A balloon', '💧 Water'], 0, 'A balloon is a want.'),
                self::quiz('Needs come...', ['🥇 First', '🏁 Last'], 0, 'Needs come first.'),
                self::quiz('When we cannot buy both, we...', ['😭 Take both', '🤔 Choose one'], 1, 'We choose one.'),
            ]),
        ]);
    }

    private function saveShareSpend(): array
    {
        return self::module('Save, Share, and Take Care', 'Save coins, share with others, and keep money safe.', [
            self::lesson('Saving in a Piggy Bank', 'Learn that saving means keeping money for later.', ['Saving and Budgeting'], [
                self::video('Piggy Bank Fun', "Saving means keeping some money for later. A piggy bank is a fun place to keep coins. Every time we put a coin in, our savings grow. When we have enough, we can buy something special! Saving takes patience, and waiting can be worth it.", 50),
                self::quiz('What is a piggy bank for?', ['🐷 Saving coins', '🍕 Making pizza'], 0, 'A piggy bank holds savings.'),
                self::quiz('Saving means keeping some money for...', ['🛑 Never', '⏳ Later'], 1, 'Saving is for later.'),
                self::project('Decorate a Piggy Bank', 'Make a savings jar.', ['Find a clean jar or a box with a grown-up.', 'Decorate it with stickers and drawings.', 'Put in one pretend coin each day.', 'Count your coins after a week.']),
            ], 6),

            self::lesson('Sharing and Giving', 'Learn that sharing helps others.', ['Generosity and Sharing'], [
                self::video('Sharing Is Caring', "Sharing is giving some of what we have to others. We can share a snack, a toy, or our time. Sometimes people give coins to help others, like at a food drive. Giving makes us feel warm and happy inside, and it helps our friends.", 50),
                self::quiz('Which one is sharing?', ['🤝 Giving a friend half your snack', '🙈 Hiding your snack'], 0, 'Sharing means giving some.'),
                self::quiz('Sharing makes friends feel...', ['😠 Angry', '😊 Happy'], 1, 'Sharing makes friends happy.'),
                self::project('Share Basket', 'Fill a basket to share.', ['Choose two toys you could share with a friend.', 'Put them in a basket.', 'Practise saying, would you like a turn?', 'Share and see how it feels.']),
            ], 6),

            self::lesson('Taking Care of Money', 'Learn to keep money safe.', ['Financial Responsibility'], [
                self::video('Keep It Safe', "Money is special, so we take care of it. We keep it in a safe place, like a purse or a piggy bank. We do not leave it on the floor, and we do not take it from others. We ask a grown-up before we spend. And if we lose some, we tell a grown-up. Taking care of money is a big-kid job!", 50),
                self::quiz('Where can we keep coins safe?', ['👛 In a purse or piggy bank', '🌧️ Outside in the rain'], 0, 'A purse or piggy bank is safe.'),
                self::quiz('Before spending money, we ask...', ['🐟 A fish', '🧑 A grown-up'], 1, 'We ask a grown-up.'),
                self::project('Safe Place for Coins', 'Pick a safe place for coins.', ['Find a purse, a box, or a jar.', 'Put your pretend coins inside.', 'Choose a safe place to keep it.', 'Tell your grown-up where it lives.']),
            ], 6),

            self::checkup('Module 3 Check-Up', 'Show what you know about saving, sharing, and care.', ['Saving and Budgeting', 'Generosity and Sharing'], [
                self::quiz('Saving means...', ['🗑️ Throwing money away', '⏳ Keeping money for later'], 1, 'Saving is keeping money for later.'),
                self::quiz('Which one is sharing?', ['🎁 Giving a friend a turn', '🙅 Keeping everything'], 0, 'Giving a turn is sharing.'),
                self::quiz('Where do we keep coins safe?', ['🛝 Playground slide', '🐷 Piggy bank'], 1, 'A piggy bank keeps coins safe.'),
                self::quiz('Who do we ask before spending?', ['🧑 A grown-up', '🦆 A duck'], 0, 'We ask a grown-up.'),
            ]),
        ]);
    }

    private function showWhatYouKnow(): array
    {
        return self::module('Show What You Know', 'A celebration of everything you learned.', [
            self::lesson('Show What You Know', 'Answer five questions and celebrate being a Little Saver!', ['Money Awareness', 'Needs and Wants'], [
                self::quiz('Which one is a coin?', ['🍎', '🪙'], 1, 'A coin is money.'),
                self::quiz('Which is a need?', ['💧 Water', '🎮 A game'], 0, 'Water is a need.'),
                self::quiz('Which is a want?', ['🥦 Vegetables', '🧸 A toy'], 1, 'A toy is a want.'),
                self::quiz('A piggy bank helps us...', ['🐷 Save', '🌀 Spin'], 0, 'A piggy bank helps us save.'),
                self::quiz('We can share by...', ['🙅 Grabbing', '🤝 Giving a friend a turn'], 1, 'Giving a turn is sharing.'),
                self::project('Money Party', 'Celebrate with a pretend shop.', ['Set up your pretend shop with a grown-up.', 'Use coins to buy a snack and say thank you.', 'Put one coin in your piggy bank and one in a share basket. You are a Little Saver!']),
            ], 8),
        ]);
    }
}