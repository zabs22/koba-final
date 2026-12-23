<?php

/*
|--------------------------------------------------------------------------
| The branches' printed menus
|--------------------------------------------------------------------------
| Transcribed from the menus each branch prints:
|   atlas    "Koba - Atlas Regular Food & Drink Menu" (food and drinks)
|   peacock  "Koba - Peacock food menu" (breakfast and lunch)
| Prices are ETB and include 15% VAT and 10% service charge.
|
| One source for two pages:
|   - the QR menu: php artisan db:seed --class=BranchMenuSeeder puts each dish on its own
|     branch's menu at that branch's price (Database\Seeders\BranchMenuSeeder);
|   - the website's Menu page, which lists the dishes with where they are served.
|
| Each item: [name, price, dietary marks, description]. Marks, as printed on the menus:
| d dairy · f fasting · n nuts · s seafood · v vegetarian.
| A dish with the same name in the same category at two branches is one QR menu item
| with a price for each branch.
*/

return [

    'marks' => [
        'd' => 'dairy',
        'f' => 'fasting',
        'n' => 'nuts',
        's' => 'seafood',
        'v' => 'vegetarian',
    ],

    // QR menu categories, in menu order. 'site' is the Menu page tab the dishes appear under.
    'categories' => [
        'Breakfast' => ['order' => 10, 'site' => 'breakfast', 'description' => 'Served daily from 7:00 am to 11:30 am.'],
        'Starters & Sides' => ['order' => 11, 'site' => 'starters', 'description' => null],
        'Salads' => ['order' => 12, 'site' => 'starters', 'description' => null],
        'Sandwiches' => ['order' => 13, 'site' => 'sandwiches', 'description' => null],
        'Lunch' => ['order' => 14, 'site' => 'dishes', 'description' => null],
        'Pasta & Italian' => ['order' => 15, 'site' => 'dishes', 'description' => null],
        'Chicken' => ['order' => 16, 'site' => 'dishes', 'description' => null],
        'Beef' => ['order' => 17, 'site' => 'dishes', 'description' => null],
        'Seafood' => ['order' => 18, 'site' => 'dishes', 'description' => null],
        'Vegetarian & Fasting' => ['order' => 19, 'site' => 'dishes', 'description' => null],
        // Cakes & Slices and Pastries (from the photo shoot) come next, at 20 and 21.
        'Hot Drinks' => ['order' => 30, 'site' => 'drinks', 'description' => 'Almond (contains nuts), oat or soy milk on request.'],
        'Cold Coffee' => ['order' => 31, 'site' => 'drinks', 'description' => null],
        'Iced Tea' => ['order' => 32, 'site' => 'drinks', 'description' => null],
        'Frappuccino' => ['order' => 33, 'site' => 'drinks', 'description' => null],
        'Special Beverages' => ['order' => 34, 'site' => 'drinks', 'description' => null],
        'Fresh Juices' => ['order' => 35, 'site' => 'drinks', 'description' => null],
        'Milkshakes' => ['order' => 36, 'site' => 'drinks', 'description' => null],
        'Mojitos & Lemonade' => ['order' => 37, 'site' => 'drinks', 'description' => null],
        'Soft Drinks & Water' => ['order' => 38, 'site' => 'drinks', 'description' => null],
        'Kids’ Drinks' => ['order' => 39, 'site' => 'drinks', 'description' => null],
    ],

    'branches' => [

        'atlas' => [
            'Breakfast' => [
                ['Eggs Benedict', 850, 'd', 'Pasteurized poached eggs, beef ham and hollandaise on a freshly baked English muffin, served with citrus salad.'],
                ['Vegetable Omelet', 850, 'v', 'Tomato, onion, bell peppers and chilies, served with homemade hash browns.'],
                ['Cheese & Tomato Omelet', 850, 'd', 'Served with homemade hash browns.'],
                ['Plain Omelet', 750, '', 'Served with homemade hash browns.'],
                ['Fried Egg', 750, '', 'Served with homemade hash browns.'],
                ['Scrambled Eggs', 850, '', 'Tomato, onion, bell peppers and chilies.'],
                ['Spinach Omelet', 900, 'd', 'Provolone cheese, spinach, tomato and hummus, served with toast bread.'],
                ['Special Scrambled Egg', 1300, '', 'Habesha egg with beef sausage, broccoli, butter croissant, hash browns, salt and pepper.'],
                ['Chechebsa', 750, '', null],
                ['Teff Chechebsa', 850, '', null],
                ['Chechebsa with Fried Habesha Egg', 950, 'd', null],
                ['Teff Chechebsa with Fried Habesha Egg', 950, 'd', null],
                ['Ful Medames', 850, '', 'Arabic-style ful medames served with chopped onion, tomato, chili and awaze.'],
                ['Kinche', 750, '', null],
                ['Waffles, Fruit & Sour Cream', 890, 'd', 'With fresh grapes, bananas, strawberry syrup and chocolate syrup.'],
                ['Cinnamon Waffle', 780, 'd', 'With chocolate syrup, strawberry and sour cream.'],
                ['Waffle with Ice Cream', 1200, 'd', 'With two different scoops of ice cream.'],
                ['Teff Waffle with Ice Cream', 1300, 'd', 'With strawberry syrup, chocolate syrup and two scoops of ice cream.'],
                ['Buttermilk Pancakes', 950, 'd', 'Fluffy buttermilk pancakes.'],
                ['Chocolate Chip Pancakes', 1100, 'd', 'Fluffy pancakes with chocolate chips.'],
                ['Croissant Sandwich', 1100, '', 'Sliced avocado, tomato, lettuce, beef mortadella, salt and pepper.'],
                ['French Toast', 950, 'd', 'Brioche bread, berry compote and caster sugar.'],
                ['Beef, Egg & Avocado Toast', 990, '', 'Habesha egg, avocado, beef, hummus, salt, black pepper and oil.'],
                ['Hummus Toast with Spinach & Soft-Boiled Egg', 950, '', null],
            ],
            'Starters & Sides' => [
                ['Vegetable Soup', 650, 'f', 'Warm, hearty soup made with assorted vegetables.'],
                ['Garden Salad', 460, 'f', 'Fresh lettuce, tomato and cucumber with a light dressing.'],
                ['Citrus Side Salad', 460, 'vf', 'A refreshing citrus-based mini salad.'],
                ['Sautéed Vegetables', 560, 'f', 'Lightly sautéed mixed vegetables.'],
                ['Egg Fried Rice', 650, '', 'Fragrant rice stir-fried with eggs and mild seasoning.'],
                ['French Fries', 300, 'f', 'Crispy golden fries, served fresh.'],
            ],
            'Salads' => [
                ['Summer Salad', 1200, 'v', 'Fresh strawberries, cucumber, cherry tomato, feta, mint, basil, carrot and onion with strawberry dressing.'],
                ['Cobb Salad', 2100, '', 'Grilled chicken, boiled egg, beef mortadella, lettuce and avocado with red wine dressing.'],
                ['Citrus Salad', 995, 'vf', 'Orange, cherry tomatoes, cucumber, carrot, onion, lettuce, celery and parsley with citrus dressing.'],
                ['Mediterranean Salad', 1400, 'vf', 'Grilled Mediterranean vegetables, rucola, lettuce, hummus and toasted focaccia.'],
                ['Tuna Salad', 1500, 's', 'Tuna, sweet corn, boiled egg, lettuce, tomato, cucumber and olives.'],
                ['Greek Salad', 1200, 'vd', 'Cucumber, tomato, onion, feta, olives, basil, hummus and tzatziki.'],
            ],
            'Sandwiches' => [
                ['Mediterranean Sandwich', 950, 'fnv', 'Grilled vegetables, hummus and pesto dressing.'],
                ['Caprese Sandwich', 950, 'd', 'Tomato, mozzarella, basil pesto and mayonnaise.'],
                ['Cheese Melt', 950, 'd', 'Eggplant, sun-dried tomato, hummus and melted cheese.'],
                ['Nile Perch Sandwich', 2500, 'sd', 'Teriyaki Nile perch, sesame, rucola and teriyaki sauce. A fasting option with hummus is available.'],
                ['Tuna Sandwich', 1500, 'sf', 'Tuna, sweet corn, lettuce, tomato, onion, olives and hummus.'],
                ['Chicken & Avocado Sandwich', 1800, 'd', 'Grilled chicken, avocado and lemon vinaigrette mayonnaise.'],
                ['Avocado Sandwich', 850, 'vf', 'Avocado, onion, tomato and chili.'],
                ['Avocado Toast', 950, 'vf', 'Mashed avocado, chili, onion, tomato and sesame seed on toast bread.'],
                ['KOBA Croissant Sandwich', 950, 'd', 'Butter croissant with omelet, tomato, lettuce, onion, cheese and optional mayonnaise.'],
                ['KOBA Croissant with Habesha Egg', 1080, 'd', 'Croissant with Habesha egg, cheese, tomato and lettuce.'],
                ['Beef Mortadella Croissant', 1100, 'd', 'Croissant with beef ham, lettuce and optional mayonnaise.'],
                ['Steak Sandwich', 1990, '', 'Beef fillet with brown sauce, lettuce, onion and tomato.'],
                ['Cheese Steak Sandwich', 2200, 'd', 'Beef fillet with brown sauce, cheese, lettuce, onion and tomato.'],
            ],
            'Pasta & Italian' => [
                ['Lasagne', 1900, 'd', 'Beef lasagne cooked with rich ratatouille vegetables.'],
                ['Tagliatelle Meatballs', 1900, 'd', 'Fresh tagliatelle with tomato sauce and meatballs, topped with Parmigiano.'],
                ['Baked Penne & Cheese', 1900, 'd', 'Penne baked in a rich cheese sauce, served with focaccia.'],
                ['Spaghetti with Tomato', 1100, '', 'Fresh tomato sauce with garlic and ginger pesto.'],
                ['Spaghetti with Pesto', 1350, 'nf', 'Basil, olive oil, peanut, garlic, lemon and pepper pesto.'],
                ['Hoisin-Style Spaghetti', 1250, '', 'Chinese-style vegetable mix with fasting spaghetti and a flavour of sesame seed.'],
                ['Marry Me Spaghetti', 2900, '', 'Creamy spaghetti with tender chicken.'],
            ],
            'Chicken' => [
                ['Honey Garlic Chicken', 2800, 'd', 'Grilled, marinated chicken served on egg fried rice.'],
                ['Kung Pao Chicken', 2500, 'n', 'Stir-fried vegetables, chili and a sweet, rich sauce, served with steamed rice.'],
                ['Chicken Nuggets', 2200, '', 'Crispy chicken nuggets served with French fries.'],
                ['Chicken Lollipops', 2300, '', 'Marinated southern-style chicken lollipops served with fries.'],
            ],
            'Beef' => [
                ['Beef Bourguignon', 2050, 'd', 'Slow-cooked beef stew with carrots and mashed potato.'],
                ['Burger Sliders', 1400, 'd', 'Three ribeye sliders (classic, cheese and teriyaki) served with French fries.'],
                ['Beef Bulgogi', 2700, '', 'Korean-style marinated beef served with rice.'],
            ],
            'Seafood' => [
                ['Thai Nile Perch', 3200, 'sf', 'Nile perch cooked with aromatic Thai seasoning and a citrusy sauce.'],
                ['Mediterranean Nile Perch', 3200, 'sdn', 'Pan-grilled with a buttery lemon-herb sauce and cherry tomatoes.'],
                ['Oriental Stir-Fry Shrimp', 2800, 's', 'Shrimp with light fried rice, topped with a basted egg.'],
                ['Smoked Salmon', 3800, 's', 'Salmon with avocado, tomato and egg.'],
                ['Smoked Salmon Salad', 4800, 's', 'Salmon, avocado, egg, cucumber, tomato and lettuce with red wine dressing.'],
                ['Grilled Salmon with Pineapple Sauce', 4500, 's', 'Salmon marinated with lemongrass, coriander and spices, served with garlic rice.'],
            ],
            'Vegetarian & Fasting' => [
                ['Cauliflower Steak with Habesha Risotto', 1200, 'vf', 'Kimchi-marinated cauliflower with tahini and bulgur wheat risotto.'],
                ['Eggplant Lasagne', 1350, 'vf', 'Layered pasta, roasted eggplant and tomato sauce.'],
                ['Vegetable Curry', 1250, 'v', 'Indian curry with mixed vegetables, served with steamed rice.'],
                ['Cauliflower Manchurian', 1200, 'v', 'Crispy cauliflower in Manchurian sauce with steamed rice.'],
            ],
            'Hot Drinks' => [
                ['Espresso Single', 200, '', null],
                ['Espresso Double', 250, '', null],
                ['Espresso Lungo', 250, '', null],
                ['Macchiato Single', 220, '', null],
                ['Macchiato Double', 275, '', null],
                ['Cortado', 240, '', null],
                ['Flat White', 190, '', null],
                ['Café Latte', 320, '', null],
                ['Cappuccino', 320, '', null],
                ['Americano', 210, '', null],
                ['Caramel Macchiato', 360, '', null],
                ['Vanilla Latte', 380, '', null],
                ['Mocha', 390, '', null],
                ['Coffee and Tea Espress', 180, '', null],
                ['Curevat', 350, '', null],
                ['Hot Chocolate', 420, '', null],
                ['Milk', 280, '', null],
            ],
            'Cold Coffee' => [
                ['Iced Americano', 220, '', null],
                ['Iced Latte', 400, '', null],
                ['Iced Mocha', 400, '', null],
                ['Iced Vanilla Latte', 400, '', null],
                ['Iced Caramel Latte', 400, '', null],
            ],
            'Iced Tea' => [
                ['Black Iced Tea', 130, '', null],
                ['Green Iced Tea', 130, '', null],
                ['Cinnamon Iced Tea', 180, '', null],
                ['Ginger Iced Tea', 160, '', null],
            ],
            'Frappuccino' => [
                ['Coffee Frappuccino', 700, '', null],
                ['Caramel Frappuccino', 700, '', null],
                ['Mocha Frappuccino', 700, '', null],
            ],
            'Special Beverages' => [
                ['Affogato', 550, '', null],
                ['Chai Latte', 660, '', null],
                ['Cold Chai Latte', 700, '', null],
                ['Honey Ginger Latte', 390, '', null],
                ['Hot Ball Chocolate', 750, '', null],
                ['Homemade Ginger Ale', 380, '', null],
                ['Green Detox', 450, '', null],
                ['Red Detox', 350, '', null],
            ],
            'Fresh Juices' => [
                ['Orange Juice', 990, '', null],
                ['Apple Juice', 1200, '', null],
                ['Carrot Juice', 500, '', null],
                ['Mango Juice', 500, '', null],
                ['Papaya Juice', 500, '', null],
                ['Avocado Juice', 650, '', null],
                ['Pineapple Juice', 650, '', null],
                ['Watermelon Juice', 500, '', null],
                ['Strawberry Juice', 600, '', null],
            ],
            'Milkshakes' => [
                ['Strawberry Milkshake', 700, '', null],
                ['Oreo Milkshake', 700, '', null],
                ['Banana Milkshake', 600, '', null],
                ['Caramel Milkshake', 700, '', null],
                ['Vanilla Milkshake', 700, '', null],
                ['Chocolate Milkshake', 700, '', null],
            ],
            'Mojitos & Lemonade' => [
                ['Strawberry Mojito', 450, '', null],
                ['Classic Mojito', 350, '', null],
                ['Cinnamon Mojito', 350, '', null],
                ['Ginger Mojito', 350, '', null],
                ['Fresh Mint Lemonade', 330, '', null],
            ],
            'Soft Drinks & Water' => [
                ['Soft Drink', 120, '', null],
                ['Ambo', 120, '', null],
                ['Water (half litre)', 120, '', null],
            ],
            'Kids’ Drinks' => [
                ['Babyccino', 330, '', null],
                ['Kids’ Hot Chocolate', 380, '', null],
                ['Vanilla Milk', 320, '', null],
            ],
        ],

        'peacock' => [
            'Breakfast' => [
                ['Oatmeal', 900, 'd', 'Freshly prepared oats with fresh milk, jungle honey, sliced banana and raisins.'],
                ['Avocado on Toast', 950, '', 'Crunchy toasted brown or white bread spread with avocado salsa, olive oil, sesame seed, salt and pepper.'],
                ['Avocado & Egg on Toast', 550, '', 'Crunchy toasted brown or white bread spread with avocado salsa, boiled egg, olive oil, sesame seed and crushed pepper.'],
                ['Cereals', 3500, '', 'Crunchy muesli, cornflakes, All-Bran or granola, served with cold or hot fresh milk and fruit, or plain yogurt.'],
                ['Farm or Local Egg, Any Style', 850, '', 'Omelet, scrambled, poached, eggs Benedict (with hollandaise sauce) or a 10-minute soft-boiled egg, served with toasted bread or a bread roll.'],
                ['Fluffy Pancakes or Waffles', 890, '', 'Served with marinated fruit compote, ice cream and pancake syrup.'],
                ['French Croissant Sandwich', 950, '', 'Fresh sliced avocado, cheddar cheese, crispy lettuce and a slice of beef mortadella.'],
                ['Hummus & Spinach on Toast', 950, '', 'Traditional hummus and spinach with a Mediterranean touch, on crispy bread or oat bread.'],
                ['Ful Medames', 850, '', 'Arabic-style ful medames served with chopped onion, tomato, chili and awaze.'],
                ['Chicken & Avocado Sandwich', 1800, '', 'Grilled chicken, avocado and lemon vinaigrette mayonnaise.'],
            ],
            'Lunch' => [
                ['Lasagne', 1900, 'd', 'Beef lasagne cooked with rich ratatouille vegetables.'],
            ],
        ],
    ],
];
