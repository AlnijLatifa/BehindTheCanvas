-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 07:06 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `behindthecanvas`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--


-- --------------------------------------------------------

--
-- Table structure for table `artists`
--

CREATE TABLE `artists` (
  `artist_id` int(11) NOT NULL,
  `artist_name` varchar(150) NOT NULL,
  `biography` text NOT NULL,
  `art_style` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artists`
--

INSERT INTO `artists` (`artist_id`, `artist_name`, `biography`, `art_style`, `image`) VALUES
(1, 'Jacques-Louis David', '', 'Neoclassicism', NULL),
(2, 'Vincent van Gogh', '', 'Post-Impressionism', NULL),
(3, 'Jan Matejko', '', 'Romanticism', NULL),
(4, 'Gustav Klimt', '', 'Symbolism', NULL),
(5, 'Leonardo da Vinci', '', 'Renaissance', NULL),
(6, 'Guido Reni', '', 'Baroque', NULL),
(7, 'Paul Delaroche', '', 'Romanticism', NULL),
(8, 'Edvard Munch', 'Edvard Munch was a Norwegian painter whose work expressed human emotions and influenced the development of Expressionism.', 'Expressionism', NULL),
(9, 'Johannes Vermeer', 'Johannes Vermeer was a Dutch painter known for his scenes of everyday life and his careful use of light.', 'Baroque', NULL),
(10, 'Salvador Dalí', 'Salvador Dalí was an artist known for his Surrealist works and unusual artistic ideas.', 'Surrealism', NULL),
(11, 'Sandro Botticelli', 'Sandro Botticelli was an Italian painter of the Renaissance who created religious and mythological paintings.', 'Renaissance', NULL),
(12, 'René Magritte', 'René Magritte was a Belgian Surrealist painter famous for placing ordinary objects in unexpected contexts to challenge how viewers perceive reality.', 'Surrealism', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Post-Impressionism'),
(2, 'Symbolism'),
(3, 'Romanticism'),
(4, 'Neoclassicism'),
(5, 'Renaissance'),
(6, 'Baroque'),
(7, 'Expressionism'),
(8, 'Surrealism');

-- --------------------------------------------------------

--
-- Table structure for table `museums`
--

CREATE TABLE `museums` (
  `museum_id` int(11) NOT NULL,
  `museum_name` varchar(150) NOT NULL,
  `city` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paintings`
--

CREATE TABLE `paintings` (
  `painting_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `year` varchar(50) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `story` text DEFAULT NULL,
  `hidden_meanings` text DEFAULT NULL,
  `mysteries` text DEFAULT NULL,
  `colors` text DEFAULT NULL,
  `symbols` text DEFAULT NULL,
  `clothing` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `artist_id` int(11) NOT NULL,
  `museum_id` int(11) DEFAULT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paintings`
--

INSERT INTO `paintings` (`painting_id`, `title`, `year`, `image`, `story`, `hidden_meanings`, `mysteries`, `colors`, `symbols`, `clothing`, `is_featured`, `artist_id`, `museum_id`, `category_id`) VALUES
(1, 'Achilles Mourning Patroclus', '1778', 'images/achilles-patroclus.jpg', 'Achilles and Patroclus are characters from ancient Greek mythology. They were close companions during the Trojan War. When Patroclus died, Achilles felt deep sadness and anger. His death changed Achilles and made him return to battle. This story shows that even the strongest heroes can feel pain and loss.', 'Achilles: His sadness shows that heroes are also human and have emotions.\nPatroclus: His death represents loss, loyalty, and the pain of losing someone close.\nBody Language: Their poses show sadness, care, and emotional connection.\nClassical Clothing: The ancient Greek style connects the painting to mythology and history.\nWarm Colors: They create a dramatic and emotional atmosphere.', 'Was the relationship between Achilles and Patroclus only friendship? Historians and readers have different opinions. Some see them as close friends, while others believe their relationship was romantic.\nWhy was Patroclus so important to Achilles? His death changed Achilles emotionally and became a major turning point in the Trojan War.\nDid Achilles really exist? There is no clear historical proof that Achilles was a real person. He is mainly known as a hero from Greek mythology.', NULL, NULL, NULL, 1, 1, NULL, 4),
(2, 'The Starry Night', '1889', 'images/starry-night.jpg', 'Vincent van Gogh painted The Starry Night in 1889 while staying at an asylum in Saint-Remy, France. The painting was inspired by the view from his room, but he also added details from his imagination. He created a powerful night sky filled with movement, bright stars, and a quiet village. The painting reflects his feelings and his personal view of the world.', 'Swirling Sky: The moving shapes create a feeling of energy and strong emotions.\nBright Stars: They represent light and hope in the darkness.\nCypress Tree: It connects the earth to the sky and is sometimes linked to death and eternity.\nQuiet Village: It creates a contrast with the moving sky above it.\nBlue and Yellow Colors: The contrast makes the night look alive and emotional.', 'Does the painting show a real view? Not completely. Van Gogh changed some details and added things from his imagination.\nWhy does the sky look like it is moving? His brushstrokes and curved lines create a strong feeling of movement.\nWhat do the stars really mean? There is no confirmed meaning. Some people connect them with hope, faith, or Van Gogh’s emotions.', NULL, NULL, NULL, 1, 2, NULL, 1),
(3, 'Stańczyk', '1862', 'images/Ztanczyk.jpg', 'The painting shows Stańczyk, a famous Polish court jester. In 1514, Poland lost the city of Smolensk to Muscovy. During a royal party, Stańczyk sits alone after reading the bad news in a letter. While he understands how serious the situation is, the people in the background continue celebrating. Jan Matejko painted this scene in 1862 to express his worries about the future of Poland.', 'The Sad Jester: He is supposed to make people laugh, but he is the only person who understands the seriousness of the situation.\nRed Clothing: The bright red color makes him stand out from the dark room.\nThe Letter: It represents the bad news about the loss of Smolensk.\nThe Fallen Jester Stick: It shows that he has forgotten his role as an entertainer because of his sadness.\nThe People in the Background: They represent people who ignore important problems.\nThe Window and Comet: They add a feeling of danger and uncertainty.', 'Was Stańczyk really sitting alone during this event? There is no clear historical evidence that this exact scene happened. Matejko created it as a historical interpretation.\nWhy does Stańczyk look like the artist? Matejko used his own facial features for Stańczyk, possibly connecting his personal feelings with the character.\nWhy does the letter have a different date from the historical event? The letter shows 1533, although Smolensk was lost in 1514. The reason for this difference is still discussed.\nIs Stańczyk sad about one city or the whole country? Many viewers believe his sadness represents the future problems and suffering of Poland.', NULL, NULL, NULL, 1, 3, NULL, 3),
(4, 'The Kiss', '1907–1908', 'images/the-kiss.jpg', 'The Kiss is one of the most famous paintings by Austrian artist Gustav Klimt. He created it between 1907 and 1908 during his Golden Period. The painting shows a couple embracing on a field of flowers. Their bodies are covered in beautiful golden patterns inspired by Byzantine art. The painting celebrates love, intimacy, and human connection.', 'The Embrace: It represents love, intimacy, and emotional connection.\nGold Patterns: They create a feeling of beauty, luxury, and timelessness.\nThe Man and Woman: Their different patterns may represent the connection between two different personalities.\nFlowers: They symbolize beauty, nature, and the growth of love.\nThe Kneeling Woman: Her closed eyes and relaxed position suggest trust and emotional surrender.\nThe Golden Background: It makes the moment feel dreamlike and outside of ordinary time.', 'Who are the people in the painting? Their identities are not officially confirmed. Some believe the woman was inspired by Emilie Flöge, a close companion of Klimt.\nWhy did Klimt use so much gold? He was inspired by Byzantine mosaics and their beautiful golden decorations.\nWhat does the painting represent? Many people interpret it as a celebration of love, intimacy, and human connection.\nWhy are the patterns different on the couple? Some interpretations suggest that the patterns represent differences between masculine and feminine identities.\nWhat is Klimt’s Golden Period? It was a period when he used gold leaf and decorative patterns in several of his famous artworks.', NULL, NULL, NULL, 1, 4, NULL, 2),
(5, 'Mona Lisa', 'c. 1503–1519', 'images/monalisa.jpeg', 'The Mona Lisa is one of the most famous paintings in the world. Leonardo da Vinci painted it during the Italian Renaissance. The woman in the portrait is widely believed to be Lisa Gherardini, the wife of a wealthy merchant. Leonardo worked on the painting for several years. It became famous because of her mysterious smile, realistic appearance, and beautiful background.', 'The Mysterious Smile: Her expression is difficult to understand. Some people see happiness, while others see sadness or calmness.\nHer Eyes: They seem to follow the viewer, creating a feeling of connection.\nThe Background: The mountains, roads, and water create a dreamlike landscape.\nHer Clothing: Her simple dark clothing reflects the fashion of the Renaissance period.\nSfumato Technique: Leonardo used soft shading to blend colors and create realistic features.\nHer Hands: Their relaxed position creates a feeling of calmness and elegance.', 'Why is her smile so mysterious? The soft painting technique makes her expression difficult to read.\nIs the woman really Lisa Gherardini? Most historians agree with this identification, but some details of the painting’s history are still discussed.\nWhy did Leonardo keep the painting for so long? The exact reason is not fully known. He continued working on it over several years.\nIs she smiling or not? There is no final answer. Her expression can look different depending on how and where you look at it.\nWhy is the painting so famous? Its artistic technique, history, and mysterious expression made it one of the most recognized artworks in the world.', NULL, NULL, NULL, 0, 5, NULL, 5),
(6, 'The Abduction of Helen', '17th century', 'images/abduction-of-helen.jpeg', 'The Abduction of Helen is a painting by the Italian artist Guido Reni. It depicts the mythological story of Helen of Troy being taken away to Troy. According to Greek mythology, Helen was the wife of Menelaus, the king of Sparta. Her abduction led to the Trojan War, one of the most famous events in Greek mythology.', 'Helen: She is the central figure of the story and represents beauty and desire.\nThe Soldiers: They represent the force and conflict involved in Helen’s abduction.\nThe Group of Figures: Their different gestures and expressions create a sense of movement and drama.\nThe Angels: They add a mythological and dramatic atmosphere to the scene.\nThe Colors: The contrast between light and dark creates depth and emphasizes the figures.', 'Who was Helen of Troy? She was a legendary figure in Greek mythology, known for her beauty.\nWhy was Helen taken to Troy? According to the myth, Paris took Helen to Troy, which led to the Trojan War.\nWas Helen a real historical person? Her historical existence has not been confirmed.\nWhat happened after Helen was taken to Troy? Her abduction became the cause of the Trojan War in Greek mythology.\nWho painted The Abduction of Helen? It was painted by the Italian artist Guido Reni.', NULL, NULL, NULL, 1, 6, NULL, 6),
(7, 'The Execution of Lady Jane Grey', '1833', 'images/execution-of-lady-jane-grey.jpeg', 'The Execution of Lady Jane Grey is a painting by the French artist Paul Delaroche, created in 1833. It depicts the final moments of Lady Jane Grey, who was proclaimed Queen of England in 1553 but ruled for only nine days. She was later sentenced to death and executed at the Tower of London in 1554.', 'Lady Jane Grey: Her blindfold represents her inability to see the execution block and emphasizes her vulnerability.\nThe Execution Block: It symbolizes her tragic fate and the loss of her short reign.\nThe Woman in the Background: Her emotional reaction highlights the tragedy of the scene.\nThe Executioner: His presence represents the authority carrying out the sentence.\nThe White Dress: It contrasts with the dark surroundings and draws attention to Lady Jane Grey.', 'Who was Lady Jane Grey? She was Queen of England for nine days in 1553.\nWhy was she executed? She was accused of treason after the political struggle over the English throne.\nWhen was she executed? She was executed in February 1554.\nWhere did the execution take place? At the Tower of London.\nWho painted this artwork? The French artist Paul Delaroche painted it in 1833.', NULL, NULL, NULL, 1, 7, NULL, 3),
(8, 'Sunflowers', '1888', 'images/painting_6b0c8510e2b0b.jpg', 'Van Gogh painted this version of sunflowers in Arles,france', 'The sunflowers represent gratitude in Van Gogh’s work', 'why did Van Gogh paint serverl version of sunflowers', 'yellow,orange, green', 'sunflowers', '', 1, 2, NULL, 1),
(10, 'The Scream', '1893', 'images/painting_6b0c9dc1c6afc.jpg', 'Edvard Munch created The Scream in 1893. The painting was inspired by an experience he had while walking with two friends at sunset. The sky turned red, and Munch felt a strong sense of fear and anxiety. He described feeling a scream passing through nature', 'The painting is often interpreted as an expression of anxiety, loneliness, and emotional distress. The distorted landscape reflects the intense feelings of the central figure rather than showing nature realistically', 'Is the figure screaming or covering its ears to block a scream coming from nature? The identity of the figure and the exact inspiration behind the red sky remain subjects of discussion', 'Red and orange dominate the sky, while dark blue and black appear in the landscape. The contrast creates a disturbing atmosphere and may suggest fear and tension', 'The open mouth and hands covering the ears may represent fear and anxiety. The curved lines suggest emotional disturbance, while the two distant figures may suggest isolation', 'The central figure wears a simple, dark garment with few visible details. This keeps the viewer\'s attention on the figure\'s face, hands, and emotional expression', 1, 8, NULL, 7),
(11, 'Girl with a Pearl Earring', '1665', 'images/painting_6b0c9fbd9c176.jpg', 'Johannes Vermeer painted Girl with a Pearl Earring around 1665. The painting is a tronie, a type of artwork that represents a character rather than a specific person. It shows a young woman looking over her shoulder, wearing a blue and yellow headscarf and a large earring', 'The girl\'s direct gaze and slightly open lips create a sense of intimacy and mystery. The simple composition allows the viewer to focus on her expression and imagine her thoughts', 'Who was the girl in the painting? Her identity remains unknown. Another mystery concerns the earring itself, which may be an imitation pearl because of its unusual size. Scientific research also revealed tiny eyelashes that are difficult to see with the naked eye', 'Blue and yellow dominate the headscarf, while the dark background emphasizes the girl\'s face. Vermeer used ultramarine pigment for the blue fabric and soft transitions of light to create a natural appearance', 'The large earring is the main visual detail and may suggest elegance. The unusual headscarf gives the figure an exotic appearance. However, the exact symbolic meaning of these elements is not confirmed', 'The girl wears a yellow-brown jacket, a white collar, and a blue and yellow headscarf. This type of headscarf was not typical everyday clothing for Dutch women during Vermeer\'s time. It was used as part of the character\'s costume', 1, 9, NULL, 6),
(12, 'The Son of Man', '1964', 'images/son-of-man.jpg', 'René Magritte painted The Son of Man in 1964 as a self-portrait. It shows a man in an overcoat and bowler hat standing in front of a low wall overlooking the sea, with a floating green apple covering most of his face. Magritte explained that everything we see hides another thing, and humans always want to see what is hidden behind what is visible.', 'The Floating Green Apple: Represents the barrier between what is visible and what is hidden.\nThe Hidden Face: Reflects human curiosity and the desire to uncover secrets behind ordinary appearances.\nThe Calm Sea and Sky: Contrast the ordinary figure with a surreal atmosphere.', 'Why did Magritte cover his face with an apple? He wanted to explore the tension between what is visible and what remains hidden.\nIs it a self-portrait? Yes, Magritte began it as a self-portrait before obscuring his face.\nWhy is the left arm bending backward? Magritte subtly painted the elbow facing the wrong way as an extra surrealist detail.', 'Muted grays, deep black, and soft coastal blues dominate the scene, making the bright green apple stand out sharply.', 'The green apple symbolizes temptation and unseen mystery, while the bowler hat represents ordinary modern life.', 'A formal black overcoat, white shirt, red tie, and classic bowler hat.', 1, 12, NULL, 8),
(13, 'The Persistence of Memory', '1931', 'images/persistence-of-memory.jpg', 'Salvador Dalí painted The Persistence of Memory in 1931 at age 27. The small canvas depicts a dreamlike coastal landscape in Catalonia where pocket watches melt softly over a tree branch, a rectangular block, and a sleeping creature. Inspired by Camembert cheese melting in the sun, Dalí turned everyday timepieces into a meditation on dreams and memory.', 'Melting Pocket Watches: Suggest that time is flexible and loses its rigid power inside dreams.\nThe Sleeping Figure: Represents Dalí himself in a dream state.\nThe Ants on the Orange Watch: Symbolize decay and the passage of time.', 'What is the strange creature in the center? Art historians identify it as an abstract self-portrait of Dalí with closed eyes.\nWhy are the watches melting? Dalí was inspired after watching Camembert cheese melt in warm sunlight.\nWhere is the landscape located? The cliffs are inspired by the coast of Catalonia in Spain.', 'Warm golden browns and sunset yellows contrast with cool sky blues and deep shadows.', 'Pocket watches symbolize obsession with measuring time, ants symbolize decay, and the dead olive tree represents fading tradition.', 'No clothed human figures appear; the central dream-figure is draped like a soft melting form.', 1, 10, NULL, 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`artist_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `museums`
--
ALTER TABLE `museums`
  ADD PRIMARY KEY (`museum_id`);

--
-- Indexes for table `paintings`
--
ALTER TABLE `paintings`
  ADD PRIMARY KEY (`painting_id`),
  ADD KEY `fk_painting_artist` (`artist_id`),
  ADD KEY `fk_painting_museum` (`museum_id`),
  ADD KEY `fk_painting_category` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `artists`
--
ALTER TABLE `artists`
  MODIFY `artist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `museums`
--
ALTER TABLE `museums`
  MODIFY `museum_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `paintings`
--
ALTER TABLE `paintings`
  MODIFY `painting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `paintings`
--
ALTER TABLE `paintings`
  ADD CONSTRAINT `fk_painting_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`artist_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_painting_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_painting_museum` FOREIGN KEY (`museum_id`) REFERENCES `museums` (`museum_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
