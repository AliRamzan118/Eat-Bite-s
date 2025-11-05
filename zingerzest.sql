-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 28, 2025 at 01:09 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zingerzest`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_category`
--

CREATE TABLE `add_category` (
  `id` int(111) NOT NULL,
  `title` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` varchar(5) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_category`
--

INSERT INTO `add_category` (`id`, `title`, `slug`, `image`, `status`) VALUES
(13, 'Pizza', 'pizza', 'chickentikka.jpg', '1'),
(14, 'Burger', 'burger', 'mightyzinger.png', '1'),
(15, 'Roll', 'roll', 'kababishroll.png', '1'),
(16, 'Fries & Pasta', 'fries & pasta', 'specialpasta.png', '1'),
(17, 'Broast', 'broast', 'friedbroast.webp', '1'),
(18, 'Regular Deals', 'regular deal', 'regular_deal2.png', '1'),
(19, 'Friendly & Family Deal', 'friendly & family deal', 'f_deal7.png', '1'),
(20, 'Bavereges', 'bavereges', 'nextcola345ml.webp', '1');

-- --------------------------------------------------------

--
-- Table structure for table `add_subcategory`
--

CREATE TABLE `add_subcategory` (
  `id` int(111) NOT NULL,
  `title` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `parent_cat` int(111) NOT NULL,
  `status` varchar(5) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(111) NOT NULL,
  `product_id` int(111) NOT NULL,
  `quantity` varchar(3) NOT NULL,
  `user_id` int(111) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(111) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(20) NOT NULL,
  `number` varchar(15) NOT NULL,
  `problem` text NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `number`, `problem`, `created_at`) VALUES
(4, 'asdf ssss', 'ali@gmail.com', '03462406081', '121344', '2025-08-27 16:44:52');

-- --------------------------------------------------------

--
-- Table structure for table `index_slider`
--

CREATE TABLE `index_slider` (
  `id` int(111) NOT NULL,
  `title` longtext NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `index_slider`
--

INSERT INTO `index_slider` (`id`, `title`, `image`, `description`) VALUES
(2, '<strong>Welcome To <br> Eat & Bite\'s</strong>', 'bonefire.jpeg', 'Har bite mein hai asli zaiqa, har order mein hai bhookh ka ilaj.<br>Eat & Bite\'s . Multan\'s new flavor addiction!'),
(3, '<strong>Welcome To <br> Eat & Bite\'s</strong>', 'chickenburger.jpeg', 'Har bite mein hai asli zaiqa, har order mein hai bhookh ka ilaj.<br>Eat & Bite\'s. Multan\'s new flavor addiction!'),
(4, '<strong>Welcome To <br> Eat & Bite\'s</strong>', 'friedbroast.webp', 'Har bite mein hai asli zaiqa, har order mein hai bhookh ka ilaj.<br>Eat & Bite\'s. Multan\'s new flavor addiction!');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(111) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(22) NOT NULL,
  `mobile` varchar(14) NOT NULL,
  `sub_total` varchar(20) NOT NULL,
  `discount` varchar(20) NOT NULL,
  `grand_total` varchar(20) NOT NULL,
  `address` varchar(200) NOT NULL,
  `city` varchar(20) NOT NULL,
  `tracking_code` varchar(100) NOT NULL,
  `status` varchar(2) NOT NULL DEFAULT '0',
  `order_at` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `fname`, `lname`, `mobile`, `sub_total`, `discount`, `grand_total`, `address`, `city`, `tracking_code`, `status`, `order_at`) VALUES
(38, 'Ali', 'Ramzan', '03042199440', '529.00', '0', '529.00', 'chah jooty wala moza kuksan abad p/o sarai sidhu tehsil kabirwala, khanewal', 'qqw', 'ZZ-68A871402A660', '0', '2025-08-22 18:31:44'),
(39, 'Ali', 'Ramzan', '03042199440', '937.00', '0', '937.00', 'chah jooty wala moza kuksan abad p/o sarai sidhu tehsil kabirwala, khanewal', 'asd', 'ZZ-68A89E4C76C9A', '0', '2025-08-22 21:43:56'),
(40, 'Ali', 'Ramzan', '03042199440', '2,000.00', '0', '2,000.00', 'chah jooty wala moza kuksan abad p/o sarai sidhu tehsil kabirwala, khanewal', 'as', 'ZZ-68A8CB73B5A7F', '0', '2025-08-23 00:56:35'),
(41, 'zx', 'zxz', '03042199440', '28,183.00', '0', '28,183.00', 'xxzxxc', 'xxz', 'ZZ-68AC22FB36D3A', '0', '2025-08-25 13:46:51'),
(42, 'Ali', 'ass', '03042199440', '698.00', '0', '698.00', 'asdf', 'as', 'ZZ-68AEE20588D6E', '4', '2025-08-27 15:46:29'),
(43, 'Ali', 'Ramzan', '03042199440', '279.00', '0', '279.00', 'Ghulgust Multan', 'multan', 'ZZ-68AEEB911ED3E', '0', '2025-08-27 16:27:13');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(111) NOT NULL,
  `order_id` int(111) NOT NULL,
  `product_id` int(111) NOT NULL,
  `quantity` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`) VALUES
(48, 38, 27, '1'),
(49, 39, 25, '2'),
(50, 39, 26, '1'),
(51, 40, 58, '2'),
(52, 41, 31, '5'),
(53, 41, 33, '5'),
(54, 41, 35, '4'),
(55, 41, 36, '3'),
(56, 42, 44, '2'),
(57, 43, 25, '1');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(111) NOT NULL,
  `title` varchar(120) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `product_number` varchar(30) NOT NULL,
  `original_price` varchar(40) NOT NULL,
  `discount_price` varchar(100) NOT NULL,
  `total_discount` varchar(100) NOT NULL,
  `parent_cat` int(111) NOT NULL,
  `status` int(5) NOT NULL DEFAULT 1,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `slug`, `product_number`, `original_price`, `discount_price`, `total_discount`, `parent_cat`, `status`, `image`, `description`) VALUES
(19, 'Zinger Burger <br> 345 ml Drink', 'Deal 1', 'Deal 1', '349', '00', '349', 18, 1, 'regular_deal1.png', 'Indulge in our <strong> Regular Deal </strong> . the perfect combo for your hunger! \r\nEnjoy a crispy, juicy  <strong> Zinger Burger </strong>  made with fresh ingredients, paired with a refreshing <strong> 345ml chilled drink</strong>.\r\nThis deal is crafted to give you the right balance of taste and satisfaction at an unbeatable price.\r\nPerfect for lunch, dinner, or anytime you crave something delicious.\r\nA complete meal that’s light on the pocket but heavy on taste!'),
(20, '2 Zinger Burger + 1 Fries <br>2 345 ml Drink', 'Deal 2', 'Deal 2', '849', '00', '849', 18, 1, 'regular_deal2.png', 'Double the taste, double the fun! \r\nOur Special Deal brings you <strong> 2 Zinger Burgers </strong> , <strong>1 fries</strong>, and <strong>2 refreshing 345ml drinks</strong> . perfect for sharing or enjoying all by yourself.\r\nCrispy, juicy, and bursting with flavor, this combo is made to satisfy your cravings.\r\nA complete meal that’s big on taste and easy on the pocket.\r\nGrab this deal today and make every bite unforgettable!'),
(21, 'Loaded Large  Fries <br> 345 ml Drink', 'Deal 3', 'Deal 3', '429', '00', '429', 18, 1, 'regular_deal3.png', ' Treat yourself with our <strong>Loaded Large Fries</strong> topped with irresistible flavors, \r\n    served hot and crispy to perfection.   \r\n    Pair it with a <strong>345ml chilled drink</strong> for the ultimate snacking experience.   \r\n    This combo is <strong>perfect for sharing</strong> or enjoying all by yourself.  \r\n    A deal that’s <strong>big on taste</strong> and <strong>light on pocket</strong>  made just for you!  '),
(22, 'Chicken Burger <br>   345 ml Drink', 'Deal 4', 'Deal 4', '269', '00', '269', 18, 1, 'regular_deal4.png', ' Enjoy our delicious <strong>Chicken Burger</strong> packed with flavor and freshness, \r\n    served with a <strong>345ml chilled drink</strong> to keep you refreshed.   \r\n    A perfect combo that’s <strong>tasty, filling</strong>, and <strong>easy on the pocket</strong>.  \r\n    Ideal for lunch, dinner, or anytime you crave something satisfying!'),
(23, 'Mighty Zinger <br>   345 ml Drink', 'Deal 5', 'Deal 5', '479', '00', '479', 18, 1, 'regular_deal5.png', ' Take your hunger to the next level with our <strong>Mighty Zinger</strong>  \r\n    a big, bold, and flavorful burger that truly lives up to its name!   \r\n    Pair it with a <strong>345ml chilled drink</strong> for the ultimate refreshing combo.   \r\n    This deal is <strong>hearty, satisfying</strong>, and made for true burger lovers.  '),
(24, 'Flamming Pasta <br>   345 ml Drink', 'Deal 6', 'Deal 6', '479', '00', '479', 18, 1, 'regular_deal6.png', 'Spice up your day with our <strong>Flamming Pasta</strong> \r\n    rich, creamy, and loaded with bold flavors that set your taste buds on fire!   \r\n    Served with a <strong>345ml chilled drink</strong> to balance the heat and keep you refreshed.   \r\n    A combo that’s <strong>spicy, satisfying</strong>, and truly unforgettable.'),
(25, 'Paratha Roll <br>   345 ml Drink', 'Deal 7', 'Deal 7', '279', '00', '279', 18, 1, 'paratha&shapataroll.png', ' Enjoy the desi delight of our <strong>Paratha Roll</strong>  \r\n    stuffed with juicy, flavorful chicken wrapped in a soft paratha.   \r\n    Pair it with a <strong>345ml chilled drink</strong> for the perfect refreshing touch.   \r\n    A combo that’s <strong>filling, delicious</strong>, and <strong>easy on the pocket</strong> \r\n    made just for you!'),
(26, 'Shapata Roll <br>   345 ml Drink', 'Deal 8', 'Deal 8', '379', '00', '379', 18, 1, 'paratha&shapataroll.png', 'Savor the taste of our <strong>Shapata Roll</strong>  \r\n    a perfect blend of tender chicken, fresh veggies, and zesty sauces wrapped in soft bread.   \r\n    Pair it with a <strong>345ml chilled drink</strong> for the ultimate refreshing combo.   \r\n    A deal that’s <strong>flavor-packed, filling</strong>, and perfect for any time of the day!  '),
(27, 'Wings <small>B.B.Q , Peri Peri</small> <br>   345 ml Drink <br> 12 pieces', 'Deal 9', 'Deal 9', '529', '00', '529', 18, 1, 'regular_deal9.png', ' Treat yourself with our delicious <strong>12-piece Wings</strong>  \r\n    available in mouth-watering <strong>B.B.Q</strong> and <strong>Peri Peri</strong> flavors.   \r\n    Served hot and crispy with a <strong>345ml chilled drink</strong> to refresh your taste buds.  \r\n    A combo that’s <strong>perfect for sharing</strong>, or enjoying all by yourself!  '),
(28, 'Hot Shot <br>   345 ml Drink <br> 10 pcs', 'Deal 10', 'Deal 10', '429', '00', '429', 18, 1, 'regular_deal10.png', ' Enjoy our crispy and flavorful <strong>10-piece Hot Shots</strong>  \r\n    bite-sized chicken delights that are crunchy outside and juicy inside.   \r\n    Pair them with a <strong>345ml chilled drink</strong> for the perfect snacking combo.   \r\n    A deal that’s <strong>fun, tasty</strong>, and <strong>perfect for sharing</strong> with friends!  '),
(29, 'Nuggets <br>   345 ml Drink <br> 10 pcs', 'Deal 11', 'Deal 11', '479', '00', '479', 18, 1, 'regular_deal11.png', ' Bite into our golden, crispy <strong>10-piece Chicken Nuggets</strong>  \r\n    crunchy on the outside and tender on the inside.   \r\n    Served with a <strong>345ml chilled drink</strong> for the ultimate refreshing touch.  \r\n    A combo that’s <strong>light, tasty</strong>, and <strong>loved by all ages</strong>!  '),
(30, '1 Drum Piece <br> 1 Chicken Thai  <br>  345 ml Drink ', 'Deal 12', 'Deal 12', '479', '00', '479', 18, 1, 'regular_deal12.png', ' Enjoy the perfect fried chicken combo with <strong>1 juicy Drum Piece</strong> \r\n    and <strong>1 tender Chicken Thai</strong>, cooked to golden perfection.   \r\n    Pair it with a <strong>345ml chilled drink</strong> for a refreshing finish.   \r\n    A deal that’s <strong>crispy, flavorful</strong>, and <strong>just right to satisfy your cravings</strong>!  '),
(31, '5 Zinger Burger <br> 1 Large Fries  <br>  1 1.5 Ltr Drink ', 'Deal 1', 'Deal 1', '1599', '00', '1599', 19, 1, 'f_deal1.png', ' Make every moment special with our <strong>Friends & Family Deal</strong>!   \r\n    Enjoy <strong>5 crispy Zinger Burgers</strong>, a sharing-sized <strong>Large Fries</strong>,  \r\n    and a refreshing <strong>1.5 Ltr Drink</strong> to complete the feast.   \r\n    Perfect for <strong>family gatherings</strong>, <strong>hangouts with friends</strong>,  \r\n    or anytime you want to share the love of great food. '),
(32, '2 Medium Pizza <br> 1 Ltr Drink ', 'Deal 2', 'Deal 2', '1499', '00', '1499', 19, 1, 'f_deal2.png', ' Double the fun with our <strong>2 Medium Pizzas</strong>  baked to perfection with rich toppings and cheesy goodness.   \r\n    Pair them with a refreshing <strong>1 Ltr Drink</strong> to make your meal complete.   \r\n    A deal that’s <strong>perfect for sharing</strong> with friends or family and <strong>big on taste</strong>!  '),
(33, '2 Large Pizza <br> 1 1.5 Ltr Drink  ', 'Deal 3', 'Deal 3', '1999', '00', '1999', 19, 1, 'f_deal2.png', ' Go big with our <strong>2 Large Pizzas</strong>  loaded with cheesy layers, rich toppings, and baked to perfection.  \r\n    Complete the feast with a refreshing <strong>1.5 Ltr Drink</strong> to share with everyone.   \r\n    A deal that’s <strong>perfect for family dinners</strong>, <strong>friends’ hangouts</strong>, and every pizza lover’s craving!  '),
(34, '1 Large Pizza <br> 1 medium Pizza <br>1 Ltr Drink  ', 'Deal 4', 'Deal 4', '1699', '00', '1699', 19, 1, 'f_deal4.png', ' Enjoy the best of both sizes with our <strong>1 Large Pizza</strong> and <strong>1 Medium Pizza</strong>  \r\n    loaded with cheesy layers and delicious toppings.   \r\n    Pair them with a refreshing <strong>1 Ltr Drink</strong> to complete the perfect meal.   \r\n    A deal that’s <strong>ideal for sharing</strong> with friends or family and <strong>big on flavor</strong>!  '),
(35, ' 1 medium Pizza <br> 1 Zinger Burger <br> 1 Twister Roll +1 Ltr Drink  ', 'Deal 5', 'Deal 5', '1949', '00', '1949', 19, 1, 'f_deal5.png', '  Get the ultimate variety in one meal with our <strong>1 Medium Pizza</strong>,  \r\n    a crispy <strong>Zinger Burger</strong>, and a flavorful <strong>Twister Roll</strong>.   \r\n    Complete it with a refreshing <strong>1 Ltr Drink</strong> to share and enjoy.  \r\n    A combo that’s <strong>perfect for foodies</strong> who love <strong>taste, variety, and value</strong> in every bite!  '),
(36, ' 2 Small Pizza  <br>2 345 ml Drink ', 'Deal 6', 'Deal 6', '799', '00', '799', 19, 1, 'f_deal6.png', '  Double the joy with our <strong>2 Small Pizzas</strong>  loaded with cheesy goodness and your favorite toppings.   \r\n    Served with <strong>2 chilled 345ml Drinks</strong> to keep it perfectly refreshing.   \r\n    A deal that’s <strong>perfect for two</strong>, whether it’s a casual hangout or a light meal together!  '),
(37, '3 Zinger Burger  <br>2 Paratha Roll <br> 1 Ltr Drink ', 'Deal 7', 'Deal 7', '1779', '00', '1779', 19, 1, 'f_deal7.png', '  Enjoy the best of both worlds with <strong>3 crispy Zinger Burgers</strong>  and  \r\n    <strong>2 flavorful Paratha Rolls</strong>   a combo packed with taste and satisfaction.  \r\n    Complete the feast with a refreshing <strong>1 Ltr Drink</strong> to share.   \r\n    A deal that’s <strong>perfect for small gatherings</strong>, <strong>friends’ hangouts</strong>,  \r\n    or anyone who loves variety in every bite!'),
(38, '1 Medium Pizza  <br>1 Twister Roll <br> 6 Crispy Wings + 1 Ltr Drink ', 'Deal 8', 'Deal 8', '1299', '00', '1299', 19, 1, 'f_deal8.png', ' Treat yourself to the ultimate mix.  a cheesy <strong>1 Medium Pizza</strong> ,  \r\n    a flavorful <strong>Twister Roll</strong> , and <strong>6 crispy, golden Wings</strong> .  \r\n    Top it all off with a refreshing <strong>1 Ltr Drink</strong> to share.   \r\n    A combo that’s <strong>packed with taste, variety</strong>, and perfect for every food craving!  '),
(39, 'Zinger Burger', 'sale', '1', '299', '00', '299', 14, 1, 'zingerburger.jpg', 'Bite into our <strong>Zinger Burger</strong>  a crispy, golden-fried chicken fillet,  \r\n    layered with fresh lettuce, creamy mayo, and soft toasted buns.   \r\n    Juicy on the inside, crunchy on the outside . it’s the <strong>perfect burger</strong>  \r\n    for anyone craving <strong>flavor, crunch, and satisfaction</strong> in every bite!  '),
(40, 'Mighty Zinger', 'sale', '2', '449', '00', '449', 14, 1, 'mightyzinger.png', ' Experience the power of flavor with our <strong>Mighty Zinger</strong>   \r\n    double the crispy chicken fillets, layered with fresh lettuce, creamy mayo,  \r\n    and soft toasted buns.  \r\n    Big, bold, and bursting with taste. this burger is made for  \r\n    <strong>true hunger champions</strong> who want more in every bite!\r\n    for anyone craving <strong>flavor, crunch, and satisfaction</strong> in every bite!  '),
(41, 'Chicken Burger', 'sale', '3', '249', '00', '249', 14, 1, 'chickenburger.jpeg', ' Sink your teeth into our <strong>Chicken Burger</strong>   \r\n    a juicy, tender chicken fillet grilled to perfection,  \r\n    layered with crisp lettuce, creamy mayo, and soft fresh buns.   \r\n    A classic favorite that’s <strong>simple, delicious</strong>, and  \r\n    perfect for any time of the day! '),
(42, 'Paratha Roll', 'sale', '1', '249', '00', '249', 15, 1, 'paratharoll.jpg', 'Enjoy the desi delight of our <strong>Paratha Roll</strong>   \r\n    stuffed with juicy, flavorful chicken, fresh veggies, and zesty sauces,  \r\n    all wrapped in a soft and flaky paratha.   \r\n    A perfect street-style snack that’s <strong>filling, delicious</strong>,  \r\n    and guaranteed to satisfy your cravings!'),
(43, 'Twister Roll', 'sale', '2', '249', '00', '249', 15, 1, 'twisterroll.jpeg', ' Wrap up your cravings with our <strong>Twister Roll</strong>   \r\n    tender chicken strips, fresh veggies, and creamy sauces  \r\n    all rolled in a soft tortilla wrap.   \r\n    Light, tasty, and <strong>packed with flavor</strong>   \r\n    it’s the perfect on-the-go meal! '),
(44, 'Loaded Shapata Roll', 'sale', '3', '349', '00', '349', 15, 1, 'loadedshaptaroll.jpg', '  Treat yourself with our <strong>Loaded Shapata Roll</strong>   \r\n    packed with tender chicken, melted cheese, fresh veggies,  \r\n    and zesty sauces all wrapped in a soft bread roll.   \r\n    A flavor-loaded snack that’s <strong>filling, cheesy</strong>,  \r\n    and guaranteed to satisfy every craving!'),
(45, 'Kababish Roll', 'sale', '4', '249', '00', '249', 15, 1, 'kababishroll.png', '  Indulge in our flavorful <strong>Kababish Roll</strong>   \r\n    stuffed with tender, smoky kababs, fresh veggies,  \r\n    and spicy sauces all wrapped in a soft paratha.   \r\n    A desi favorite that’s <strong>juicy, spicy, and satisfying</strong>  \r\n    in every single bite!  '),
(46, 'Flamming Pasta', 'sale', '1', '449', '00', '449', 16, 1, 'flamingpasta.jpg', '  Turn up the heat with our <strong>Flamming Pasta</strong>   \r\n    a rich, creamy pasta tossed with spicy seasonings and tender chicken chunks.   \r\n    Loaded with bold flavors that are <strong>spicy, cheesy, and unforgettable</strong>.  \r\n    A perfect treat for pasta lovers who crave a little extra kick in every bite!  '),
(47, 'Special Pasta', 'sale', '2', '499', '00', '499', 16, 1, 'specialpasta.png', '  Delight your taste buds with our <strong>Special Pasta</strong>   \r\n    a perfect blend of creamy sauce, tender chicken, and rich flavors.   \r\n    Topped with melted cheese and seasonings, it’s <strong>cheesy, flavorful, and truly satisfying</strong>.  \r\n    A must-try for all pasta lovers looking for comfort in every bite!'),
(48, 'Loaded Bomber Fries', 'sale', '3', '399', '00', '399', 16, 1, 'loadedbomberfries.png', '  Get ready for a flavor blast with our <strong>Loaded Bomber Fries</strong>   \r\n    crispy golden fries topped with juicy chicken, melted cheese, and zesty sauces.   \r\n    Every bite is <strong>cheesy, crunchy, and full of flavor</strong> that will keep you coming back for more.  \r\n    The ultimate snack for true fries lovers!'),
(49, 'Large Fries', 'sale', '4', '249', '00', '249', 16, 1, 'largefries.png', '  Enjoy our crispy <strong>Large Fries</strong>   \r\n    golden, crunchy, and perfectly seasoned to satisfy your cravings.   \r\n    A <strong>shareable snack</strong> that’s tasty on its own or the perfect side with any meal!  \r\n    The ultimate snack for true fries lovers!'),
(50, 'Small Fries', 'sale', '5', '149', '00', '149', 16, 1, 'small fries.png', '  Snack smart with our <strong>Small Fries</strong>   \r\n    crispy, golden, and perfectly salted for a quick bite.   \r\n    A <strong>light and tasty treat</strong> that’s perfect anytime, anywhere!  '),
(51, 'Cheese Fries', 'sale', '6', '249', '00', '249', 16, 1, 'cheesefries.jpeg', ' Fall in love with our cheesy delight  <strong>Cheese Fries</strong>!  \r\n    Crispy golden fries topped with a generous layer of melted cheese that’s gooey, rich, and irresistible.  \r\n    Every bite is a perfect mix of <strong>crunch and creaminess</strong>, making it the ultimate comfort snack.  \r\n    Whether you enjoy them solo or as a side with your favorite meal, these fries are sure to  \r\n    <strong>melt your heart and satisfy your cravings</strong>. '),
(52, 'Fried Broast  <br>( <small>1 spicy thai , 1 spicy leg & <br> 1 Bread + Dip Sauce + fries </small>)', 'sale', '1', '499', '00', '499', 17, 1, 'friedbroast.webp', ' Taste the crispy perfection of our <strong>Fried Broast</strong>   \r\n    marinated in special spices, fried golden brown, and bursting with flavor in every bite.   \r\n    Juicy on the inside, crunchy on the outside . it’s a true favorite for all chicken lovers.  \r\n    Served hot and fresh, our broast is the <strong>perfect meal</strong> for lunch, dinner,  \r\n    or whenever you crave something <strong>crispy, juicy, and satisfying</strong>.  '),
(53, 'Fried Broast Half <br>( <small>2 spicy thai , 2 spicy leg & <br> 1 Bread + Dip Sauce + fries</small>)', 'sale', '2', '949', '00', '949', 17, 1, 'friedbroast.webp', ' Enjoy a hearty feast with our <strong>Fried Broast Half</strong>    \r\n    including <strong>2 spicy thai pieces</strong> and <strong>2 spicy leg pieces</strong>,  \r\n    cooked to crispy perfection with bold flavors.  \r\n    Served with fresh <strong>bread</strong>, creamy <strong>dip sauce</strong>,  \r\n    and a side of golden <strong>crispy fries</strong>  for the perfect combo.  \r\n    A complete meal that’s <strong>spicy, filling, and truly satisfying</strong> for every chicken lover!  \r\n    Served hot and fresh, our broast is the <strong>perfect meal</strong> for lunch, dinner,  \r\n    or whenever you crave something <strong>crispy, juicy, and satisfying</strong>.  '),
(54, 'Fried Broast Full <br>( <small> 4 spicy thai , 4 spicy leg & <br> 2 Bread + Dip Sauce + fries </small> )', 'sale', '3', '1749', '00', '1749', 17, 1, 'friedbroast.webp', ' Feast like a true chicken lover with our <strong>Fried Broast Full</strong>    \r\n    loaded with <strong>4 spicy thai pieces</strong> and <strong>4 spicy leg pieces</strong>,  \r\n    fried golden and bursting with flavor.  \r\n    Served with <strong>2 fresh breads</strong>, creamy <strong>dip sauce</strong>,  \r\n    and crispy <strong>fries</strong>  to complete the perfect meal.  \r\n    A family-sized combo that’s <strong>crispy, spicy, and absolutely satisfying</strong>   \r\n    made to share and enjoy together! '),
(55, 'Hot Shot', 'sale', '4', '399', '00', '399', 17, 1, 'hotshot.png', 'Spice up your snack time with our crispy <strong>Hot Shots</strong>   \r\n    bite-sized chicken chunks that are crunchy on the outside and juicy on the inside.  \r\n    Perfectly seasoned for that extra kick of flavor, they’re a <strong>fun, tasty, and shareable</strong> treat.  \r\n    Enjoy them as a quick snack or pair with your favorite meal for <strong>extra crunch & taste</strong>!  '),
(56, 'Chicken Tikka', 'small', 'Traditional Flavour', '400', '00', '400', 13, 1, 'chickentikka.jpg', ' Enjoy the desi twist with our <strong>Chicken Tikka Pizza</strong>    \r\n    loaded with spicy, tender chicken tikka chunks, creamy cheese, and rich sauces,  \r\n    all baked on a soft crust to perfection.  \r\n    A perfect fusion of <strong>traditional tikka flavors</strong> and <strong>classic cheesy pizza goodness</strong>  \r\n    that will keep you craving for more!'),
(57, 'Chicken Tikka', 'Medium', 'Traditional Flavour', '700', '00', '700', 13, 1, 'chickentikka.jpg', ' Enjoy the desi twist with our <strong>Chicken Tikka Pizza</strong>    \r\n    loaded with spicy, tender chicken tikka chunks, creamy cheese, and rich sauces,  \r\n    all baked on a soft crust to perfection.  \r\n    A perfect fusion of <strong>traditional tikka flavors</strong> and <strong>classic cheesy pizza goodness</strong>  \r\n    that will keep you craving for more!'),
(58, 'Chicken Tikka', 'Large', 'Traditional Flavour', '1000', '00', '1000', 13, 1, 'chickentikka.jpg', ' Enjoy the desi twist with our <strong>Chicken Tikka Pizza</strong>    \r\n    loaded with spicy, tender chicken tikka chunks, creamy cheese, and rich sauces,  \r\n    all baked on a soft crust to perfection.  \r\n    A perfect fusion of <strong>traditional tikka flavors</strong> and <strong>classic cheesy pizza goodness</strong>  \r\n    that will keep you craving for more!'),
(59, 'Loaded fajita', 'Large', 'Traditional Flavour', '1000', '00', '1000', 13, 1, 'loadedfajita.webp', '  Treat yourself with our <strong>Loaded Fajita Pizza</strong>    \r\n    topped with spicy fajita chicken, fresh veggies, creamy cheese,  \r\n    and a burst of flavorful sauces.  \r\n    Every slice is packed with <strong>zesty fajita taste</strong> and  \r\n    <strong>extra cheesy goodness</strong> that will satisfy your cravings in every bite!  '),
(60, 'Loaded fajita', 'Medium', 'Traditional Flavour', '700', '00', '700', 13, 1, 'loadedfajita.webp', '  Treat yourself with our <strong>Loaded Fajita Pizza</strong>    \r\n    topped with spicy fajita chicken, fresh veggies, creamy cheese,  \r\n    and a burst of flavorful sauces.  \r\n    Every slice is packed with <strong>zesty fajita taste</strong> and  \r\n    <strong>extra cheesy goodness</strong> that will satisfy your cravings in every bite!  '),
(61, 'Loaded fajita', 'Small', 'Traditional Flavour', '400', '00', '400', 13, 1, 'loadedfajita.webp', '  Treat yourself with our <strong>Loaded Fajita Pizza</strong>    \r\n    topped with spicy fajita chicken, fresh veggies, creamy cheese,  \r\n    and a burst of flavorful sauces.  \r\n    Every slice is packed with <strong>zesty fajita taste</strong> and  \r\n    <strong>extra cheesy goodness</strong> that will satisfy your cravings in every bite!  '),
(62, 'Chicken Supreme', 'Small', 'Traditional Flavour', '400', '00', '400', 13, 1, 'chickensupreme.png', '   Experience the ultimate flavor with our <strong>Chicken Supreme Pizza</strong>    \r\n    loaded with tender chicken chunks, crunchy veggies, rich sauces,  \r\n    and lots of gooey cheese.  \r\n    A true <strong>supreme blend of taste & toppings</strong> that makes every slice  \r\n    a deliciously satisfying treat!'),
(63, 'Chicken Supreme', 'Medium', 'Traditional Flavour', '700', '00', '700', 13, 1, 'chickensupreme.png', '   Experience the ultimate flavor with our <strong>Chicken Supreme Pizza</strong>    \r\n    loaded with tender chicken chunks, crunchy veggies, rich sauces,  \r\n    and lots of gooey cheese.  \r\n    A true <strong>supreme blend of taste & toppings</strong> that makes every slice  \r\n    a deliciously satisfying treat!'),
(64, 'Chicken Supreme', 'Large', 'Traditional Flavour', '1000', '00', '1000', 13, 1, 'chickensupreme.png', '   Experience the ultimate flavor with our <strong>Chicken Supreme Pizza</strong>    \r\n    loaded with tender chicken chunks, crunchy veggies, rich sauces,  \r\n    and lots of gooey cheese.  \r\n    A true <strong>supreme blend of taste & toppings</strong> that makes every slice  \r\n    a deliciously satisfying treat!'),
(65, 'Bone Fire', 'Large', 'Traditional Flavour', '1000', '00', '1000', 13, 1, 'bonefire.jpeg', '   Ignite your taste buds with our <strong>Bone Fire Pizza</strong>    \r\n    a fiery blend of spicy chicken, hot sauces, fresh veggies,  \r\n    and loads of melted cheese.  \r\n    Perfect for those who love a <strong>bold & sizzling flavor</strong>  \r\n    in every single bite!  '),
(66, 'Bone Fire', 'Medium', 'Traditional Flavour', '700', '00', '700', 13, 1, 'bonefire.jpeg', '   Ignite your taste buds with our <strong>Bone Fire Pizza</strong>    \r\n    a fiery blend of spicy chicken, hot sauces, fresh veggies,  \r\n    and loads of melted cheese.  \r\n    Perfect for those who love a <strong>bold & sizzling flavor</strong>  \r\n    in every single bite!  '),
(67, 'Bone Fire', 'Small', 'Traditional Flavour', '400', '00', '400', 13, 1, 'bonefire.jpeg', '   Ignite your taste buds with our <strong>Bone Fire Pizza</strong>    \r\n    a fiery blend of spicy chicken, hot sauces, fresh veggies,  \r\n    and loads of melted cheese.  \r\n    Perfect for those who love a <strong>bold & sizzling flavor</strong>  \r\n    in every single bite!  '),
(68, 'Malai Boti', 'Small', 'Special flavour', '450', '00', '450', 13, 1, 'malaiboti.jpeg', '   Indulge in the rich taste of our <strong>Malai Boti Pizza</strong>    \r\n    topped with tender malai boti chunks, creamy sauces,  \r\n    fresh veggies, and a layer of melting cheese.  \r\n    A <strong>smooth & flavorful delight</strong> that melts in your mouth  \r\n    with every slice!'),
(69, 'Malai Boti', 'Medium', 'Special flavour', '900', '00', '900', 13, 1, 'malaiboti.jpeg', '   Indulge in the rich taste of our <strong>Malai Boti Pizza</strong>    \r\n    topped with tender malai boti chunks, creamy sauces,  \r\n    fresh veggies, and a layer of melting cheese.  \r\n    A <strong>smooth & flavorful delight</strong> that melts in your mouth  \r\n    with every slice!'),
(70, 'Malai Boti', 'Large', 'Special flavour', '1150', '00', '1150', 13, 1, 'malaiboti.jpeg', '   Indulge in the rich taste of our <strong>Malai Boti Pizza</strong>    \r\n    topped with tender malai boti chunks, creamy sauces,  \r\n    fresh veggies, and a layer of melting cheese.  \r\n    A <strong>smooth & flavorful delight</strong> that melts in your mouth  \r\n    with every slice!'),
(71, 'Peri Peri Lover', 'Large', 'Special flavour', '1150', '00', '1150', 13, 1, 'periperilover.jpeg', '  Turn up the heat with our <strong>Peri Peri Lover Pizza</strong>    \r\n    loaded with juicy peri peri chicken, zesty sauces,  \r\n    crunchy veggies, and lots of cheesy goodness.  \r\n    Perfect for <strong>spice lovers</strong> who crave that  \r\n    extra kick in every bite!'),
(72, 'Peri Peri Lover', 'Medium', 'Special flavour', '900', '00', '900', 13, 1, 'periperilover.jpeg', '  Turn up the heat with our <strong>Peri Peri Lover Pizza</strong>    \r\n    loaded with juicy peri peri chicken, zesty sauces,  \r\n    crunchy veggies, and lots of cheesy goodness.  \r\n    Perfect for <strong>spice lovers</strong> who crave that  \r\n    extra kick in every bite!'),
(73, 'Peri Peri Lover', 'small', 'Special flavour', '450', '00', '450', 13, 1, 'periperilover.jpeg', '  Turn up the heat with our <strong>Peri Peri Lover Pizza</strong>    \r\n    loaded with juicy peri peri chicken, zesty sauces,  \r\n    crunchy veggies, and lots of cheesy goodness.  \r\n    Perfect for <strong>spice lovers</strong> who crave that  \r\n    extra kick in every bite!'),
(74, 'Shahi Special', 'small', 'Special flavour', '450', '00', '450', 13, 1, 'shahispecial.png', '  Experience royalty with our <strong>Shahi Special Pizza</strong>    \r\n    a rich blend of juicy chicken chunks, creamy sauces,  \r\n    fresh veggies, and a double layer of melting cheese.  \r\n    A <strong>truly royal feast</strong> that gives you the perfect  \r\n    balance of flavor, creaminess, and crunch in every slice!'),
(75, 'Shahi Special', 'Medium', 'Special flavour', '900', '00', '900', 13, 1, 'shahispecial.png', '  Experience royalty with our <strong>Shahi Special Pizza</strong>    \r\n    a rich blend of juicy chicken chunks, creamy sauces,  \r\n    fresh veggies, and a double layer of melting cheese.  \r\n    A <strong>truly royal feast</strong> that gives you the perfect  \r\n    balance of flavor, creaminess, and crunch in every slice!'),
(76, 'Shahi Special', 'Large', 'Special flavour', '1150', '00', '1150', 13, 1, 'shahispecial.png', '  Experience royalty with our <strong>Shahi Special Pizza</strong>    \r\n    a rich blend of juicy chicken chunks, creamy sauces,  \r\n    fresh veggies, and a double layer of melting cheese.  \r\n    A <strong>truly royal feast</strong> that gives you the perfect  \r\n    balance of flavor, creaminess, and crunch in every slice!'),
(77, 'Behari kabab', 'Medium', 'kabab special', '950', '00', '950', 13, 1, 'beharikabab.jpg', '  Indulge in the smoky flavors of our <strong>Behari Kabab Pizza</strong>   \r\n    topped with tender behari kabab chunks, onions,  \r\n    creamy sauces, and lots of cheese.  \r\n    A perfect desi twist for <strong>kabab lovers</strong>  \r\n    who crave bold and rich flavors in every bite! '),
(78, 'Behari kabab', 'Large', 'kabab special', '1250', '00', '1250', 13, 1, 'beharikabab.jpg', '  Indulge in the smoky flavors of our <strong>Behari Kabab Pizza</strong>   \r\n    topped with tender behari kabab chunks, onions,  \r\n    creamy sauces, and lots of cheese.  \r\n    A perfect desi twist for <strong>kabab lovers</strong>  \r\n    who crave bold and rich flavors in every bite! '),
(79, 'Crown Crust', 'Large', 'kabab special', '1250', '00', '1250', 13, 1, 'crowncrust.jpeg', '  Treat yourself like royalty with our <strong>Crown Crust Pizza</strong>  \r\n    a majestic creation loaded with juicy chicken, spicy toppings,  \r\n    fresh veggies, and oozing cheese, all baked to perfection.  \r\n    The <strong>unique crown-shaped crust</strong> makes every bite  \r\n    a royal experience you’ll never forget!'),
(80, 'Crown Crust', 'Medium', 'kabab special', '950', '00', '950', 13, 1, 'crowncrust.jpeg', '  Treat yourself like royalty with our <strong>Crown Crust Pizza</strong>   \r\n    a majestic creation loaded with juicy chicken, spicy toppings,  \r\n    fresh veggies, and oozing cheese, all baked to perfection.  \r\n    The <strong>unique crown-shaped crust</strong> makes every bite  \r\n    a royal experience you’ll never forget!'),
(81, 'Stuffed Crust', 'Medium', 'kabab special', '950', '00', '950', 13, 1, 'stuffedcrust.jpeg', '  Experience the ultimate cheesy delight with our  \r\n    <strong>Stuffed Crust Pizza</strong>   \r\n    loaded with premium toppings, rich sauces, and gooey mozzarella,  \r\n    all packed inside the crust for that <strong>extra cheesy surprise</strong>.  \r\n    Every bite is soft, cheesy, and absolutely irresistible!'),
(82, 'Stuffed Crust', 'Large', 'kabab special', '1250', '00', '1250', 13, 1, 'stuffedcrust.jpeg', '  Experience the ultimate cheesy delight with our  \r\n    <strong>Stuffed Crust Pizza</strong>   \r\n    loaded with premium toppings, rich sauces, and gooey mozzarella,  \r\n    all packed inside the crust for that <strong>extra cheesy surprise</strong>.  \r\n    Every bite is soft, cheesy, and absolutely irresistible!'),
(83, 'Dip Sauce', 'sale', 'sauce', '49', '00', '49', 13, 1, 'dipsauce.png', '  Add an extra kick to your meal with our  \r\n    <strong>Signature Dip Sauce</strong>    \r\n    rich, creamy, and bursting with flavor.  \r\n    Perfect for pairing with fries, broast, wings,  \r\n    or pizza crust, it turns every bite into a  \r\n    <strong>mouth-watering experience</strong> you\'ll crave again!'),
(84, 'Extra Cheese ', 'sale', 'cheese', '49', '00', '49', 13, 1, 'extracheese.jpeg', '  Double the taste, double the fun with our  \r\n    <strong>Extra Cheese</strong>  \r\n    gooey, melty, and irresistibly rich.  \r\n    Add it to your burger, fries, pizza, or pasta  \r\n    for that <strong>cheesy burst of flavor</strong>  \r\n    that makes every bite unforgettable!'),
(85, 'Soft Drink 345 ml', 'offer', '1', '70', '00', '70', 20, 1, 'nextcola345ml.webp', 'Refresh your meal with a chilled  \r\n    <strong>345 ml Soft Drink</strong>   \r\n    the perfect companion to every bite.  \r\n    Fizzy, cool, and full of flavor,  \r\n    it adds that <strong>refreshing spark</strong>  \r\n    to complete your food experience! '),
(86, 'Soft Drink 500 ml', 'offer', '2', '110', '00', '110', 20, 1, 'nextcola500ml.jpeg', 'Refresh your meal with a chilled  \r\n    <strong>500 ml Soft Drink</strong>    \r\n    the perfect companion to every bite.  \r\n    Fizzy, cool, and full of flavor,  \r\n    it adds that <strong>refreshing spark</strong>  \r\n    to complete your food experience! '),
(87, 'Soft Drink 1Ltr', 'offer', '3', '140', '00', '140', 20, 1, 'nextcola1ltr.webp', 'Refresh your meal with a chilled  \r\n    <strong>1Ltr Soft Drink</strong>   \r\n    the perfect companion to every bite.  \r\n    Fizzy, cool, and full of flavor,  \r\n    it adds that <strong>refreshing spark</strong>  \r\n    to complete your food experience! '),
(88, 'Soft Drink 1.5 Ltr', 'offer', '4', '190', '00', '190', 20, 1, 'nextcola1.5ltr.jpg', 'Refresh your meal with a chilled  \r\n    <strong>1.5Ltr Soft Drink</strong>    \r\n    the perfect companion to every bite.  \r\n    Fizzy, cool, and full of flavor,  \r\n    it adds that <strong>refreshing spark</strong>  \r\n    to complete your food experience! '),
(89, 'Small Water', 'offer', '5', '60', '00', '60', 20, 1, 'smallwater.jpeg', ' Stay fresh and hydrated with our  \r\n    <strong>Small Water Bottle</strong>    \r\n    pure, clean, and refreshing.  \r\n    A perfect choice to pair with any meal,  \r\n    keeping you <strong>light and energized</strong>  \r\n    throughout your day! '),
(90, 'Large Water', 'offer', '6', '100', '00', '100', 20, 1, 'largewater.jpeg', ' Stay fresh and hydrated with our  \r\n    <strong>Small Water Bottle</strong>    \r\n    pure, clean, and refreshing.  \r\n    A perfect choice to pair with any meal,  \r\n    keeping you <strong>light and energized</strong>  \r\n    throughout your day! '),
(91, 'Chicken Strips', 'offer', '4', '299', '00', '299', 17, 1, 'chickenstrips.png', ' Crunch into our <strong>Chicken Strips</strong>  tender fillets marinated in signature spices, \r\n    coated in a golden-crispy layer and fried to perfection.   \r\n    Juicy inside, crunchy outside for that <strong>irresistible bite</strong> every time.  \r\n    Perfect for snacking, sharing, or pairing with your favorite <strong>dip sauce</strong>!  '),
(92, 'Nuggets', 'offer', '5', '449', '00', '449', 17, 1, 'nuggets.png', ' Bite into our <strong>Golden Nuggets</strong>  crispy on the outside, soft and juicy on the inside.  \r\n    Made from tender chicken chunks, coated in a crunchy golden crust that kids and adults both love!   \r\n    Perfect for snacking, sharing, or enjoying with your favorite <strong>dip sauce</strong>.  '),
(93, 'Crispy Wings 12Pcs', 'offer', '6', '449', '00', '449', 17, 1, 'crispywings12pcs.png', 'Treat yourself to our <strong>Crispy Wings (12 Pcs)</strong>  the ultimate delight for true chicken lovers!   \r\n    Each wing is marinated with our special blend of herbs and spices, then fried to golden perfection, giving you the \r\n    perfect <em>crispy crunch</em> on the outside and tender juiciness on the inside.  \r\n    Served hot and fresh, these wings are perfect for sharing with friends or enjoying all by yourself.  \r\n    Pair them with our <strong>signature dip sauces</strong> to take the flavor to the next level.  \r\n    A feast of <span style=\"color: #ff6600; font-weight: 600;\">12 wings</span> that will leave you craving more!   '),
(94, 'Baked Wings (<small>B.B.Q , Peri Peri</small>)', 'offer', '7', '499', '00', '499', 17, 1, 'bakedwings.png', ' Enjoy our <strong>Baked Wings</strong> prepared in your choice of flavors  <em>B.B.Q</em> or <em>Peri Peri</em>.  \r\n    Perfectly marinated and oven-baked to lock in the flavor, these wings are juicy, tender, and healthier than fried options.  \r\n    The smoky BBQ offers a rich, savory taste, while the Peri Peri brings a spicy kick for those who love extra heat.  \r\n    A delicious treat that’s perfect for every mood and every gathering.'),
(95, 'Chicken Bites', 'offer', '8', '249', '00', '249', 17, 1, 'chickenbites.png', ' Treat yourself to our delicious <strong>Chicken Bites</strong>  tender, juicy chunks of chicken coated in a crispy golden crust.  \r\n    Bursting with flavor in every bite, these little delights are perfect for snacking, sharing with friends, or enjoying as a quick meal.  \r\n    Crispy on the outside and soft on the inside, our Chicken Bites are served fresh, hot, and absolutely irresistible.  \r\n    A perfect choice for both kids and adults alike!'),
(96, 'Drum Stick', 'offer', '9', '149', '00', '149', 17, 1, 'drumstick.png', '  Enjoy the juicy and flavorful <strong>Drum Stick</strong>  perfectly marinated chicken cooked to golden perfection.  \r\n    With its crispy outside and tender, succulent meat inside, every bite is packed with mouthwatering taste.  \r\n    A true classic that’s perfect for satisfying your cravings, whether as a quick snack or part of a hearty meal.  \r\n    Served hot, fresh, and full of irresistible flavor!');

-- --------------------------------------------------------

--
-- Table structure for table `product_comment`
--

CREATE TABLE `product_comment` (
  `id` int(111) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(15) NOT NULL,
  `comment` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `reply` text NOT NULL,
  `created_at` varchar(255) NOT NULL,
  `product_id` int(111) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_comment`
--

INSERT INTO `product_comment` (`id`, `name`, `email`, `comment`, `status`, `reply`, `created_at`, `product_id`) VALUES
(8, 'aas', 'ali@gmail.com', 'asasgg', 1, 'ok', '2025-08-27 15:54:58', 20);

-- --------------------------------------------------------

--
-- Table structure for table `team`
--

CREATE TABLE `team` (
  `id` int(111) NOT NULL,
  `name` varchar(40) NOT NULL,
  `job_position` varchar(40) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team`
--

INSERT INTO `team` (`id`, `name`, `job_position`, `description`, `image`) VALUES
(4, 'Ali Raza', 'Head Chef', 'The creative mind behind our signature zingers and cheesy pizzas. With 8+ years of experience, he brings taste to life. ', '___ Love on the road 🏁❤️ By & Edit @unlucky_m4 •….jpeg'),
(5, 'Hira Khan', 'Operations Manager', 'Manages kitchen workflow, staff coordination, and ensures every order is prepared and delivered smoothly and on time.', '___ Love on the road 🏁❤️ By & Edit @unlucky_m4 •….jpeg'),
(6, 'Usman Tariq', 'Delivery Coordinator', 'Handles delivery routes, assigns riders, and tracks orders to make sure your meal reaches hot and fresh every time', '___ Love on the road 🏁❤️ By & Edit @unlucky_m4 •….jpeg'),
(7, 'Sana Sheikh', 'Customer Support Lead', 'Responds to customer queries, handles feedback, and makes sure every customer feels heard and satisfied. ', '___ Love on the road 🏁❤️ By & Edit @unlucky_m4 •….jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `user_registration`
--

CREATE TABLE `user_registration` (
  `id` int(111) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` int(5) NOT NULL DEFAULT 1,
  `role` int(5) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_registration`
--

INSERT INTO `user_registration` (`id`, `name`, `email`, `password`, `image`, `status`, `role`) VALUES
(5, 'Ali', 'ali5@gmail.com', '$2y$10$8ue43SjxTzeWuxiO.DJydO0wXEH8FGcQjO4M5I9OUmMDfRu8K5sRi', 'DSC_0024.JPG', 1, 0),
(7, 'Ali Ramzann', 'ali@gmail.com', '$2y$10$kchj6CcKNY2b7990WasuhuIYYFUUIBqpDZzNrAW3XBxK4u1M3vDaK', 'DSC_0024.JPG', 1, 1),
(8, 'new', 'new@gmail.com', '$2y$10$xNKFjbEkSbKM3//8t3laHes/laO1mGghqbjSja6fnzlnLV9rERK7a', '___ Love on the road 🏁❤️ By & Edit @unlucky_m4 •….jpeg', 1, 0),
(9, 'Ak', 'ak@gmail.com', '$2y$10$dw0vA/NPfT7F5yXeirOQ.O1v/Id72y5XFXI5jQe.qJ7N5gOOYiJYC', '___ Love on the road 🏁❤️ By & Edit @unlucky_m4 •….jpeg', 1, 0),
(10, 'Ali Ramzan', 'a@gmail.com', '$2y$10$V2WX/aIda/bDUUzzI/cTQuNa2vHtY/JV.tcbAT2EUx96g2wPxIduC', 'DSC_0024.JPG', 1, 0),
(11, 'Umar', 'asadwe@gmail.com', '$2y$10$RNrMnri5ulPZTUbZpP6lvubRBZLfLFyJlyT864eL3KZYET9FWJgSe', 'DSC_0024.JPG', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(111) NOT NULL,
  `user_id` int(111) NOT NULL,
  `product_id` int(111) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`) VALUES
(76, 5, 25);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_category`
--
ALTER TABLE `add_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_subcategory`
--
ALTER TABLE `add_subcategory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_cat` (`parent_cat`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products` (`product_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `index_slider`
--
ALTER TABLE `index_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk-order` (`order_id`),
  ADD KEY `ordd` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products` (`parent_cat`);

--
-- Indexes for table `product_comment`
--
ALTER TABLE `product_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_registration`
--
ALTER TABLE `user_registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `fk` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_category`
--
ALTER TABLE `add_category`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `add_subcategory`
--
ALTER TABLE `add_subcategory`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `index_slider`
--
ALTER TABLE `index_slider`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `product_comment`
--
ALTER TABLE `product_comment`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `team`
--
ALTER TABLE `team`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_registration`
--
ALTER TABLE `user_registration`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `add_subcategory`
--
ALTER TABLE `add_subcategory`
  ADD CONSTRAINT `parent_cat` FOREIGN KEY (`parent_cat`) REFERENCES `add_category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk-order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ordd` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products` FOREIGN KEY (`parent_cat`) REFERENCES `add_category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_comment`
--
ALTER TABLE `product_comment`
  ADD CONSTRAINT `product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_id` FOREIGN KEY (`user_id`) REFERENCES `user_registration` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
