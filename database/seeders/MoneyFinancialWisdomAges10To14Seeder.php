<?php

namespace Database\Seeders;

use Database\Seeders\Support\WorldContentSeeder;

class MoneyFinancialWisdomAges10To14Seeder extends WorldContentSeeder
{
    private const NOVA = 'You are Nova, a friendly money coach for learners aged 10 to 14. Explain simply, check arithmetic carefully, and say that you give educational information, not financial advice. Do not recommend specific products, banks, or investments. Be honest that you can make mistakes, and encourage the learner to involve a trusted adult for real money decisions.';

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
                'Money Masters: Budgeting, Banking, and Smart Choices',
                'Take charge of your money. Learn about income and trade-offs, budgeting, SMART savings goals, compound interest, banks and cards, unit prices, advertising, scams, giving, business, and investing risk.',
                '10-14',
                [
                    $this->earningAndValue(),
                    $this->savingAndBanking(),
                    $this->smartSpending(),
                    $this->givingBusinessFuture(),
                    $this->finalQuest(),
                ]
            ),
        ];
    }

    private function earningAndValue(): array
    {
        return self::module('Earning, Trade-offs, and Budgets', 'Understand income, opportunity cost, and how to plan with a budget.', [
            self::lesson('Income, Work, and Value', 'See where income comes from and why value matters.', ['Earning and Work', 'Money Awareness'], [
                self::video('Where Income Comes From', "Income is money you receive. Adults earn income from jobs, selling things, or running businesses. At your age, income might be an allowance, gifts, or small jobs and chores. In general, people earn more when they offer skills that are in demand, take on more responsibility, or create products others value.\n\nWages are paid for time, such as per hour. A salary is a fixed amount per month or year. Understanding where income comes from helps you see money as the result of value created, not just something that appears.", 95),
                self::quiz('What is income?', ['Money you owe', 'Money you receive, such as from work or selling something', 'Money you have spent'], 1, 'Income is money you receive.'),
                self::quiz('What is the difference between a wage and a salary?', ['They are exactly the same', 'A wage is only for adults', 'A wage is paid for time worked, often per hour, and a salary is a fixed amount per month or year'], 2, 'Wages follow hours worked, and salaries are fixed.'),
                self::project('Value Detective', 'Investigate how work creates value.', ['Ask a trusted adult about their job, or a job you admire.', 'Write what value the job creates for other people.', 'List the skills it needs and how the person is paid.', 'Pick five more jobs and write one skill each requires.']),
            ], 12),

            self::lesson('Trade-offs and Opportunity Cost', 'Think about what you give up when you choose.', ['Decision Making', 'Needs and Wants'], [
                self::video('What You Give Up', "Every choice has a cost, and not only the price. The opportunity cost of a choice is the next best thing you give up. If you spend 20 coins on a game, the opportunity cost might be the headphones you could have bought instead. Time has opportunity cost too: an hour on a game is an hour not spent on homework or sport.\n\nGood decision-makers list their options, compare benefits and costs, and choose what fits their goals. Needs come before wants, but wants matter too, so choose them deliberately.", 95),
                self::quiz('What is opportunity cost?', ['The price on the label', 'Money you save', 'The next best thing you give up when you choose'], 2, 'It is the next best option you give up.'),
                self::quiz('You have 30 coins and can buy a book (30) or a cap (30). You buy the book. What is the opportunity cost?', ['The book', 'The cap you could have bought', 'Nothing'], 1, 'You gave up the cap.'),
                self::project('Decision Table', 'Make a real decision with a table.', ['Pick a real decision, such as how to spend a gift of money.', 'Draw a table with columns for options, benefits, and costs.', 'Write the opportunity cost of each option.', 'Decide, then write how it felt a week later.']),
            ], 12),

            self::lesson('Budgeting', 'Plan your money with a simple budget.', ['Saving and Budgeting', 'Number Sense'], [
                self::video('Make a Budget', "A budget is a plan for your money. Start with income, the money coming in. Then list expenses, the money going out. Expenses can be fixed, like a monthly subscription, or flexible, like snacks. A balanced budget means expenses are no more than income.\n\nOne example guide is the 50/30/20 rule: about half for needs, thirty percent for wants, and twenty percent for saving. It is only a starting point, and you can adjust it. Tracking your spending for a few weeks shows where your money really goes.", 100),
                self::quiz('Income is 100 coins a month. Expenses are 70 coins. How much is left to save?', ['170', '30', '7'], 1, '100 - 70 = 30.'),
                self::quiz('What is a fixed expense?', ['Money you receive', 'A cost that changes every day', 'A cost that stays about the same each month, like a subscription'], 2, 'Fixed expenses stay about the same.'),
                self::aiChat('Budget Buddy With Nova', 'Describe a pretend monthly income and expenses to Nova and check if your budget balances.', 'Make up a monthly income and a list of expenses. Tell Nova your numbers and ask it to check whether the budget balances and where you could save more.', self::NOVA),
            ], 12),

            self::checkup('Module 1 Check-Up', 'Show what you know about income, trade-offs, and budgets.', ['Money Awareness', 'Saving and Budgeting'], [
                self::quiz('Which is an example of income?', ['A phone bill', 'A shopping receipt', 'Allowance from family'], 2, 'Allowance is money received.'),
                self::quiz('Opportunity cost is...', ['Always the price', 'The next best option you give up', 'Always zero'], 1, 'It is the next best option you give up.'),
                self::quiz('A balanced budget means...', ['Expenses are no more than income', 'Expenses are double income', 'You have no income'], 0, 'Expenses do not exceed income.'),
                self::quiz('Income is 80 coins and expenses are 55 coins. How much is left?', ['15', '135', '25'], 2, '80 - 55 = 25.'),
            ]),
        ]);
    }

    private function savingAndBanking(): array
    {
        return self::module('Saving and Banking', 'Set goals, understand interest, and learn how banks and cards work.', [
            self::lesson('SMART Savings Goals', 'Turn wishes into goals you can reach.', ['Saving and Budgeting', 'Number Sense'], [
                self::video('Goals That Work', "Goals work better when they are SMART: specific, measurable, achievable, relevant, and time-bound. Save money is vague. Save 120 coins for a bike helmet in 6 months is SMART. Then break it down: 120 divided by 6 months is 20 coins a month. You can track progress with a chart.\n\nIf your goal is very big, set a smaller milestone first. An emergency fund, a small amount set aside for surprises, is also a smart goal for adults and teens alike.", 95),
                self::quiz('Which is a SMART goal?', ['Get rich', 'Save some money someday', 'Save 120 coins for a helmet in 6 months'], 2, 'It is specific, measurable, and time-bound.'),
                self::quiz('To save 120 coins in 6 months, how much per month?', ['24', '20', '60'], 1, '120 ÷ 6 = 20.'),
                self::project('My SMART Goal', 'Plan a real savings goal.', ['Write a SMART goal with an amount, a purpose, and a deadline.', 'Work out how much to save each month.', 'Draw a progress chart you can colour in.', 'Write two obstacles and how you would handle each.']),
            ], 12),

            self::lesson('Interest: Simple and Compound', 'See how money can grow, and how debt can grow too.', ['Number Sense', 'Saving and Budgeting', 'Mathematical Reasoning'], [
                self::video('Money That Grows', "Interest is money paid for letting someone use your money, like a bank using your savings, or money you pay when you borrow. With simple interest, you earn interest only on the original amount. 100 coins at 10 percent a year earns 10 coins each year, so after 2 years you have 120.\n\nWith compound interest, you earn interest on the interest too. After year one you have 110. In year two, 10 percent of 110 is 11, so you have 121. Over a long time, compound interest grows faster and faster, which is why starting early matters. The same idea works against you when you borrow.", 110),
                self::quiz('Simple interest: 200 coins at 5% a year. How much interest in one year?', ['5', '20', '10'], 2, '5% of 200 is 10.'),
                self::quiz('What makes compound interest different from simple interest?', ['It never grows', 'You earn interest on the interest as well', 'It is only for banks'], 1, 'Interest is earned on previous interest too.'),
                self::aiChat('Interest Coach With Nova', 'Work out what 100 coins becomes after 3 years at 10 percent compound interest, and have Nova check each year.', 'Calculate what 100 coins becomes after 3 years at 10 percent compound interest. Tell Nova your working for each year and ask it to check your steps.', self::NOVA),
            ], 12),

            self::lesson('Banks, Cards, and Digital Money', 'Understand accounts, debit, credit, and fees.', ['Financial Responsibility', 'Money Awareness'], [
                self::video('How Money Moves', "Most money today moves digitally. A bank holds your money in an account, and you can deposit or withdraw. A debit card spends your own money straight from your account. A credit card lets you borrow money to pay later, and if you do not repay in full, you pay interest, so debts can grow.\n\nMobile payments and online transfers are convenient, but they need strong passwords and care. Always check fees, because small charges add up. And if you borrow, borrow only what you can repay.", 100),
                self::quiz('What is the difference between a debit card and a credit card?', ['They are exactly the same', 'Credit cards never charge interest', 'Debit spends your own money, while credit borrows money you must repay'], 2, 'Credit means borrowing.'),
                self::quiz('Why can unpaid credit card debt grow?', ['Banks forget it', 'Interest is charged on what you owe', 'Debts shrink on their own'], 1, 'Interest is added to what you owe.'),
                self::project('Compare Accounts', 'Compare two bank accounts with a grown-up.', ['With a grown-up, find information about two bank accounts for young people.', 'Write down the fees, the interest rate, and the features of each.', 'Decide which would suit you best and why.', 'Write two questions you would ask the bank.']),
            ], 12),

            self::checkup('Module 2 Check-Up', 'Show what you know about goals, interest, and banking.', ['Saving and Budgeting', 'Financial Responsibility'], [
                self::quiz('Which goal is SMART?', ['Save more', 'Be rich later', 'Save 60 coins in 3 months for a book'], 2, 'It has an amount, a purpose, and a deadline.'),
                self::quiz('100 coins at 10% compound interest for 2 years becomes...', ['110', '120', '121'], 2, '100 → 110 → 121.'),
                self::quiz('A credit card means you...', ['Spend only your own money', 'Borrow money you must repay', 'Never owe anything'], 1, 'Credit is borrowing.'),
                self::quiz('Why check fees?', ['Fees never matter', 'Fees are always zero', 'Small charges add up'], 2, 'Fees add up over time.'),
            ]),
        ]);
    }

    private function smartSpending(): array
    {
        return self::module('Smart Spending and Staying Secure', 'Compare value, resist sales tricks, and spot scams.', [
            self::lesson('Unit Price and Best Value', 'Compare products fairly with unit prices.', ['Spending Decisions', 'Number Sense'], [
                self::video('Best Value', "The lowest price is not always the best value. Unit price compares cost per amount. Say a 500 gram box of cereal costs 10 coins, and a 750 gram box costs 13.5 coins. The first costs 10 divided by 500, which is 0.02 coins per gram. The second costs 13.5 divided by 750, which is 0.018 coins per gram. The bigger box is better value, if you will actually use it.\n\nAlso consider quality, how long it lasts, and whether you really need it.", 100),
                self::quiz('A 2 litre bottle costs 6 coins. What is the price per litre?', ['12', '4', '3'], 2, '6 ÷ 2 = 3.'),
                self::quiz('Why might the bigger pack not be better value?', ['Bigger is always worse', 'You might not use it all before it spoils', 'Price per unit never matters'], 1, 'Wasted food is wasted money.'),
                self::project('Unit Price Challenge', 'Compare unit prices in a real shop or website.', ['With a grown-up, pick three products that come in two sizes.', 'Work out the price per unit of each size.', 'Decide which size is better value.', 'Write one case where the bigger size is not the better choice.']),
            ], 12),

            self::lesson('Advertising and Impulse Buys', 'Notice sales tactics and slow down before spending.', ['Spending Decisions', 'Critical Thinking'], [
                self::video('Spot the Sales Tricks', "Advertisers study how to make us want things. Common tactics include limited-time offers, which create pressure to hurry, celebrity or influencer endorsements, free trials that become paid subscriptions, and clever pricing like 9.99 instead of 10.\n\nAn impulse buy is something you buy without planning, often because of a feeling. A helpful habit is the 24-hour rule: wait a day before buying a non-essential item. If you still want it, and it fits your budget, it is more likely a good choice. Always ask: who benefits from me buying this?", 105),
                self::quiz('What is an impulse buy?', ['Something you saved for', 'Something bought without planning, often on a feeling', 'Something on your shopping list'], 1, 'Impulse buys are unplanned.'),
                self::quiz('How can the 24-hour rule help?', ['It makes everything cheaper', 'It forces you to buy it', 'It gives you time to decide if you really still want it'], 2, 'Waiting gives time to think.'),
                self::project('Ad Analyser', 'Take apart three adverts.', ['Pick three adverts from magazines, TV, or the internet.', 'For each, write the tactic used and what claim it makes.', 'Write what the advert does not tell you.', 'Rewrite one advert in an honest way.']),
            ], 12),

            self::lesson('Spotting Scams and Staying Secure', 'Learn the red flags of scams and how to respond.', ['Online Privacy and Security', 'Financial Responsibility', 'Critical Thinking'], [
                self::video('Scam Red Flags', "Scammers try to trick people into giving money or secrets. Watch for red flags. Pressure to act now. Messages saying you won a prize you never entered. Requests for passwords, PINs, or one-time codes. Offers that sound too good to be true. And links from people you do not know.\n\nPhishing messages pretend to come from a real company to steal information. To protect yourself: never share codes or passwords, do not click suspicious links, check the sender through another route, use strong unique passwords, and tell a trusted adult. If you do get tricked, tell someone quickly. It is not your fault, and acting fast can reduce harm.", 115),
                self::quiz('A text says you won a prize and asks for your family\'s bank code. This is most likely...', ['A real prize', 'A gift from the bank', 'A scam'], 2, 'Prizes never need your secret codes.'),
                self::quiz('What should you never share, even with someone who sounds official?', ['Your favourite colour', 'One-time codes and passwords', 'What day it is'], 1, 'Codes and passwords are secret.'),
                self::aiChat('Scam Spotting With Nova', 'Ask Nova for a pretend scam message and explain the red flags you notice.', 'Ask Nova for a pretend scam message, not a real one. Find the red flags, say what you would do, and ask Nova to tell you if you missed any.', self::NOVA),
            ], 12),

            self::checkup('Module 3 Check-Up', 'Show what you know about value, advertising, and scams.', ['Spending Decisions', 'Online Privacy and Security'], [
                self::quiz('A 1 litre juice costs 4 coins and a 2 litre juice costs 7 coins. Which is the lower price per litre?', ['The 1 litre bottle (4 per litre)', 'The 2 litre bottle (3.5 per litre)', 'They are equal'], 1, '7 ÷ 2 = 3.5.'),
                self::quiz('A limited-time offer is designed to...', ['Help you save time forever', 'Give you more choices', 'Create pressure to buy quickly'], 2, 'It creates urgency.'),
                self::quiz('Which is a scam red flag?', ['A receipt from a shop you visited', 'Pressure to act now and asking for passwords', 'A bill from a service you use'], 1, 'Urgency and password requests are red flags.'),
                self::quiz('If you get tricked by a scam, you should...', ['Hide it', 'Send more money', 'Tell a trusted adult quickly'], 2, 'Acting fast can reduce harm.'),
            ]),
        ]);
    }

    private function givingBusinessFuture(): array
    {
        return self::module('Giving, Business, and Investing', 'Use money with purpose, understand profit, and learn how investing works.', [
            self::lesson('Giving and Ethical Choices', 'Use money and time to make a difference.', ['Generosity and Sharing', 'Critical Thinking'], [
                self::video('Money With Purpose', "Money can be used for more than buying things for ourselves. Giving to causes you care about, volunteering time, and supporting fair businesses are ways to use money with purpose. Ethical spending means thinking about how products are made, such as fair pay for workers and care for the environment.\n\nYou cannot make a perfect choice every time, but you can ask questions and choose better when you can. Giving does not have to be big. Regular small gifts and giving your time add up. And check that a charity is genuine before you donate.", 100),
                self::quiz('What does ethical spending involve?', ['Always buying the cheapest thing', 'Never buying anything', 'Thinking about how products are made and who is affected'], 2, 'Ethical spending considers people and the planet.'),
                self::quiz('Besides money, what else can you give to a cause?', ['Nothing else', 'Your time and skills', 'Only objects'], 1, 'Time and skills matter too.'),
                self::project('Cause Research', 'Plan how you could help a cause.', ['Choose a cause you care about.', 'With a grown-up, research two organisations that work on it.', 'Check that each one is genuine.', 'Plan how you could help with time or money.']),
            ], 12),

            self::lesson('Business Basics', 'Learn revenue, costs, and profit.', ['Earning and Work', 'Problem Solving', 'Number Sense'], [
                self::video('Be a Mini Entrepreneur', "A business sells a product or service for more than it costs to make. Revenue is the money coming in from sales. Costs are the money spent to make and sell. Profit equals revenue minus costs.\n\nSuppose you make bracelets. Materials cost 3 coins each and you sell them for 8 coins. The profit on each bracelet is 5 coins. If you sell 12 bracelets, revenue is 96 coins, costs are 36 coins, and profit is 60 coins. Good businesses solve a real problem, know their customers, price fairly, and keep records. And remember to count your own time as a cost!", 105),
                self::quiz('Profit equals...', ['Revenue plus costs', 'Costs minus revenue', 'Revenue minus costs'], 2, 'Profit is revenue minus costs.'),
                self::quiz('You sell 10 cards at 4 coins each. Each card costs 1 coin to make. What is the profit?', ['40', '30', '10'], 1, 'Revenue is 40, costs are 10, so profit is 30.'),
                self::project('Business Plan Sketch', 'Sketch a small business on paper.', ['Describe the problem your business solves and who the customers are.', 'List your costs for making 20 items.', 'Set a price and work out revenue and profit for selling all 20.', 'Write one risk and how you would handle it.']),
            ], 12),

            self::lesson('Investing Basics and Risk', 'Learn the big ideas of investing. This is for learning only and is not financial advice.', ['Financial Responsibility', 'Money Awareness'], [
                self::video('Investing: The Big Ideas', "Investing means putting money into something, like a business or a fund, hoping it grows over time. Unlike a savings account, the value of an investment can go up or down, so there is risk. Usually, higher possible returns come with higher risk.\n\nDiversification means not putting all your money in one place, so one loss does not wipe you out. Time matters too, because longer periods allow growth to build. This lesson is for learning only and is not financial advice. Real investing involves rules and risks, and young people should always involve a trusted adult.", 105),
                self::quiz('What is a key difference between a savings account and an investment?', ['Savings accounts always lose value', 'Investments are always safe', 'An investment\'s value can go up or down'], 2, 'Investments carry risk.'),
                self::quiz('What does diversification mean?', ['Putting everything in one place', 'Spreading money across different things so one loss hurts less', 'Never saving'], 1, 'It spreads out risk.'),
                self::project('Pretend Portfolio', 'Practise diversification with pretend money and a dice.', ['Pretend you have 100 coins and four pretend businesses: a cookie stall, a bike repair shop, a fair stall, and a garden.', 'Version A: put all 100 coins in one business. Version B: put 25 coins in each.', 'Each week, roll a dice for each business: 1 or 2 loses 20 percent, 3 or 4 stays the same, and 5 or 6 gains 20 percent.', 'After four weeks, compare Version A and Version B. What did spreading the risk change?']),
            ], 12),

            self::checkup('Module 4 Check-Up', 'Show what you know about giving, business, and investing.', ['Generosity and Sharing', 'Financial Responsibility'], [
                self::quiz('Ethical spending means...', ['Ignoring all prices', 'Considering how products are made', 'Buying anything'], 1, 'Ethical spending looks at how products are made.'),
                self::quiz('Revenue is 50 coins and costs are 20 coins. What is the profit?', ['70', '20', '30'], 2, '50 - 20 = 30.'),
                self::quiz('Diversification helps by...', ['Reducing the damage of one loss', 'Guaranteeing profit', 'Removing all risk'], 0, 'It spreads out risk.'),
                self::quiz('Before donating to a charity, you should...', ['Ignore it', 'Give your passwords', 'Check it is genuine'], 2, 'Check that it is genuine.'),
            ]),
        ]);
    }

    private function finalQuest(): array
    {
        return self::module('Final Quest: Capstone', 'Build your own money plan, then take the final test.', [
            self::lesson('Capstone: My Money Plan', 'Combine budgeting, goals, giving, and safety in one plan.', ['Saving and Budgeting', 'Decision Making', 'Financial Responsibility'], [
                self::video('Capstone Brief', "Time for your capstone: your Money Plan. Start with your income, real or imagined. Build a budget with needs, wants, and saving. Set a SMART savings goal and work out how many months it will take. Add a giving plan.\n\nThen choose one money skill from the course to put into action, like tracking your spending, comparing unit prices, using the 24-hour rule, or planning a small business. Finally, list three scam red flags you will watch for. A plan on paper is the first step toward good money habits.", 95),
                self::project('My Money Plan', 'Write your one-page Money Plan.', ['Write your monthly income, real or imagined.', 'Make a budget with needs, wants, and saving, and check it balances.', 'Write a SMART savings goal and how many months it will take.', 'Add a giving plan, and one money skill you will practise.', 'List three scam red flags you will watch for.']),
                self::aiChat('Review Your Plan With Nova', 'Share your Money Plan with Nova and ask for one improvement idea.', 'Tell Nova about your Money Plan. Ask: What am I missing? Is my budget realistic?', self::NOVA),
            ], 15),

            self::lesson('Final Test: Money Masters', 'Answer ten questions to prove you are a Money Master!', ['Money Awareness', 'Financial Responsibility'], [
                self::quiz('What is income?', ['Money you owe', 'Money you receive', 'Money you lost'], 1, 'Income is money you receive.'),
                self::quiz('Opportunity cost is...', ['The tax on a product', 'A type of coin', 'The next best thing you give up'], 2, 'It is the next best option you give up.'),
                self::quiz('Income is 90 coins and expenses are 60 coins. How much is left to save?', ['30', '150', '6'], 0, '90 - 60 = 30.'),
                self::quiz('Which is a SMART goal?', ['Be rich', 'Save 200 coins for a bike in 8 months', 'Save when I feel like it'], 1, 'It is specific and time-bound.'),
                self::quiz('100 coins at 10% compound interest for 2 years becomes...', ['110', '120', '121'], 2, '100 → 110 → 121.'),
                self::quiz('A 3 litre pack costs 9 coins. What is the price per litre?', ['6', '3', '27'], 1, '9 ÷ 3 = 3.'),
                self::quiz('The 24-hour rule helps you to...', ['Buy faster', 'Spend more', 'Avoid impulse buys'], 2, 'Waiting helps you avoid impulse buys.'),
                self::quiz('Which is a scam red flag?', ['A receipt for something you bought', 'Asking for one-time codes under pressure', 'A bill you expected'], 1, 'Pressure and secret codes are red flags.'),
                self::quiz('Profit equals...', ['Revenue minus costs', 'Revenue plus costs', 'Costs only'], 0, 'Profit is revenue minus costs.'),
                self::quiz('Diversification means...', ['Putting all your money in one place', 'Spending everything', 'Not putting all your money in one place'], 2, 'It spreads out risk.'),
            ], 15),
        ]);
    }
}