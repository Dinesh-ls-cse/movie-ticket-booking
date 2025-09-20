<?php
// movie-details.php
// This file dynamically loads movie data

// Get the movie name from the URL
$movieName = isset($_GET['movie']) ? $_GET['movie'] : '';
$theaterId = isset($_GET['theater']) ? $_GET['theater'] : '';

// Debug line to check what's being received (you can remove this in production)
// echo "Debug: Movie name received: " . htmlspecialchars($movieName);

// In a real application, you would fetch movie data from a database
// For now, we'll use a simple array to demonstrate
function getMovieData($movieName) {
    // Movie database (in a real app, this would come from MySQL)
    $movieDatabase = [
        "GOAT" => [
            "title" => "GOAT (The Greatest of All Time)",
            "language" => "Tamil",
            "genre" => "Action, Sci-Fi",
            "rating" => "9.9/10",
            "duration" => "2h 30min",
            "releaseDate" => "Coming Soon",
            "poster" => "images/goat.jpg",
            "description" => "GOAT is a high-concept action sci-fi film featuring Vijay in dual roles. The story revolves around futuristic technology, time travel, and an emotional bond between past and future generations. Packed with action, drama, and stunning visuals, GOAT promises to be a cinematic spectacle.",
            "trailer" => "https://youtu.be/jxCRlebiebw?si=43VIT-3Men0qN7kl",
            "director" => "Venkat Prabhu",
            "music" => "Yuvan Shankar Raja",
            "cinematography" => "Siddhartha Nuni",
            "production" => "AGS Entertainment",
            "cast" => [
                [
                    "name" => "Vijay",
                    "role" => "Dual Role",
                    "image" => "images/cast/vijay.jpg"
                ],
                [
                    "name" => "Meenakshi Chaudhary",
                    "role" => "Female Lead",
                    "image" => "images/cast/meenakshi.jpg"
                ],
                [
                    "name" => "Prashanth",
                    "role" => "Supporting Role",
                    "image" => "images/cast/prashanth.jpg"
                ],
                [
                    "name" => "Prabhu Deva",
                    "role" => "Supporting Role",
                    "image" => "images/cast/prabhu_deva.jpg"
                ],
                [
                    "name" => "Sneha",
                    "role" => "Supporting Role",
                    "image" => "images/cast/sneha.jpg"
                ]
            ]
        ],
        "Good Bad Ugly" => [
            "title" => "Good Bad Ugly",
            "language" => "Tamil, Telugu, Hindi",
            "genre" => "Action, Drama, Thriller",
            "rating" => "8.6/10",
            "duration" => "2h 20min",
            "releaseDate" => "10 Apr, 2025",
            "poster" => "images/goodbadugly.jpg",
            "description" => "Good Bad Ugly is a Tamil movie starring Ajith Kumar and Trisha Krishnan in prominent roles. It is written and directed by Adhik Ravichandran.",
            "trailer" => "https://youtu.be/c9zWcnNR2q0?si=lhVxJgr9vR9mwJvb",
            "director" => "Adhik Ravichandran",
            "music" => "G. V. Prakash Kumar",
            "cinematography" => "TBA",
            "production" => "Naveen Yerneni, Ravi Shankar Yalamanchili",
            "cast" => [
                [
                    "name" => "Ajith Kumar",
                    "role" => "Actor",
                    "image" => "images/cast/ajith_kumar.jpg"
                ],
                [
                    "name" => "Trisha Krishnan",
                    "role" => "Actor",
                    "image" => "images/cast/trisha_krishnan.jpg"
                ],
                [
                    "name" => "Arjun Das",
                    "role" => "Actor",
                    "image" => "images/cast/arjun_das.jpg"
                ],
                [
                    "name" => "Sunil",
                    "role" => "Actor",
                    "image" => "images/cast/sunil.jpg"
                ],
                [
                    "name" => "Jackie Shroff",
                    "role" => "Actor",
                    "image" => "images/cast/jackie_shroff.jpg"
                ],
                [
                    "name" => "Sayaji Shinde",
                    "role" => "Actor",
                    "image" => "images/cast/sayaji_shinde.jpg"
                ]
            ]
        ],
        "Vettaiyan" => [
            "title" => "Vettaiyan",
            "language" => "Tamil",
            "genre" => "Action, Drama",
            "rating" => "8.5/10",
            "duration" => "2h 45min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/vettaiyan.jpg",
            "description" => "Vettaiyan is an action-packed drama featuring Rajinikanth in the lead role. The film follows the story of a veteran police officer who takes on a dangerous mission to bring down a powerful criminal syndicate.",
            "trailer" => "https://youtu.be/zPqMbwmGC1U?si=gFoRpFrEab_1iRiS",
            "director" => "T.J. Gnanavel",
            "music" => "Anirudh Ravichander",
            "cinematography" => "S.R. Kathir",
            "production" => "Lyca Productions",
            "cast" => [
                [
                    "name" => "Rajinikanth",
                    "role" => "Lead Actor",
                    "image" => "images/cast/rajinikanth.jpg"
                ],
                [
                    "name" => "Amitabh Bachchan",
                    "role" => "Supporting Actor",
                    "image" => "images/cast/amitabh.jpg"
                ],
                [
                    "name" => "Fahadh Faasil",
                    "role" => "Antagonist",
                    "image" => "images/cast/fahadh.jpg"
                ],
                [
                    "name" => "Manju Warrier",
                    "role" => "Lead Actress",
                    "image" => "images/cast/manju.jpg"
                ],
                [
                    "name" => "Ritika Singh",
                    "role" => "Supporting Actress",
                    "image" => "images/cast/ritika.jpg"
                ]
            ]
        ],
        "Deadpool & Wolverine" => [
            "title" => "Deadpool & Wolverine",
            "language" => "English",
            "genre" => "Action, Comedy, Superhero",
            "rating" => "9.0/10",
            "duration" => "2h 7min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/deadpool-wolverine-comics-.jpg",
            "description" => "Wade Wilson aka Deadpool teams up with Wolverine in this action-packed, comedy-filled superhero adventure. The duo embarks on a journey across the multiverse, facing old enemies and making new allies along the way.",
            "trailer" => "https://youtu.be/73_1biulkYk?si=UtGiaGYh6A0rl34l",
            "director" => "Shawn Levy",
            "music" => "Rob Simonsen",
            "cinematography" => "Kris Kachikis",
            "production" => "Marvel Studios",
            "cast" => [
                [
                    "name" => "Ryan Reynolds",
                    "role" => "Deadpool",
                    "image" => "images/cast/ryan_reynolds.jpg"
                ],
                [
                    "name" => "Hugh Jackman",
                    "role" => "Wolverine",
                    "image" => "images/cast/hugh_jackman.jpg"
                ],
                [
                    "name" => "Emma Corrin",
                    "role" => "Cassandra Nova",
                    "image" => "images/cast/emma_corrin.jpg"
                ],
                [
                    "name" => "Morena Baccarin",
                    "role" => "Vanessa",
                    "image" => "images/cast/morena_baccarin.jpg"
                ],
                [
                    "name" => "Matthew Macfadyen",
                    "role" => "Mr. Paradox",
                    "image" => "images/cast/matthew_macfadyen.jpg"
                ]
            ]
        ],
        "Kalki 2898 AD" => [
            "title" => "Kalki 2898 AD",
            "language" => "Telugu",
            "genre" => "Sci-Fi, Action",
            "rating" => "8.7/10",
            "duration" => "2h 55min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/kalki.jpg",
            "description" => "Set in the year 2898 AD, this epic sci-fi action film explores a post-apocalyptic world where humanity struggles for survival. The story revolves around the prophesied return of Lord Vishnu's final avatar, Kalki, who is destined to end the age of darkness.",
            "trailer" => "https://youtu.be/y1-w1kUGuz8?si=NCXmTTp4Y7LL7AFV",
            "director" => "Nag Ashwin",
            "music" => "Santhosh Narayanan",
            "cinematography" => "Djordje Stojiljkovic",
            "production" => "Vyjayanthi Movies",
            "cast" => [
                [
                    "name" => "Prabhas",
                    "role" => "Bhairava",
                    "image" => "images/cast/prabhas.jpg"
                ],
                [
                    "name" => "Amitabh Bachchan",
                    "role" => "Ashwatthama",
                    "image" => "images/cast/amitabh.jpg"
                ],
                [
                    "name" => "Deepika Padukone",
                    "role" => "Sumathi",
                    "image" => "images/cast/deepika.jpg"
                ],
                [
                    "name" => "Kamal Haasan",
                    "role" => "Supreme Yaskin",
                    "image" => "images/cast/kamal.jpg"
                ],
                [
                    "name" => "Disha Patani",
                    "role" => "Roxie",
                    "image" => "images/cast/disha.jpg"
                ]
            ]
        ],
        "Manjummel Boys" => [
            "title" => "Manjummel Boys",
            "language" => "Malayalam",
            "genre" => "Adventure, Thriller",
            "rating" => "8.3/10",
            "duration" => "2h 15min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/Manjummel Boys.jpg",
            "description" => "Based on true events, Manjummel Boys follows a group of friends from Kerala who embark on a vacation to Kodaikanal, Tamil Nadu. Their trip takes a terrifying turn when one of them gets trapped in the notorious Guna Caves, leading to a nail-biting rescue mission.",
            "trailer" => "https://youtu.be/id848Ww1YLo?si=jC3yXVgob1bwHktu",
            "director" => "Chidambaram",
            "music" => "Sushin Shyam",
            "cinematography" => "Shyju Khalid",
            "production" => "Parava Films",
            "cast" => [
                [
                    "name" => "Soubin Shahir",
                    "role" => "Sathyan",
                    "image" => "images/cast/soubin.jpg"
                ],
                [
                    "name" => "Sreenath Bhasi",
                    "role" => "Subhash",
                    "image" => "images/cast/sreenath.jpg"
                ],
                [
                    "name" => "Balu Varghese",
                    "role" => "Sixen",
                    "image" => "images/cast/balu.jpeg"
                ],
                [
                    "name" => "Ganapathi",
                    "role" => "Krishnanunni",
                    "image" => "images/cast/ganapathi.jpg"
                ],
                [
                    "name" => "Jean Paul Lal",
                    "role" => "Siby",
                    "image" => "images/cast/jean.jpeg"
                ]
            ]
        ],
        "Indian 2" => [
            "title" => "Indian 2",
            "language" => "Tamil",
            "genre" => "Action, Thriller",
            "rating" => "7.9/10",
            "duration" => "2h 40min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/indian-2.jpg",
            "description" => "The sequel to the 1996 blockbuster 'Indian', this film continues the story of Senapathy, a freedom fighter turned vigilante who returns to fight corruption in modern-day India. With new threats and challenges, Senapathy must adapt his methods while staying true to his principles.",
            "trailer" => "https://youtu.be/3bvBUT5pQYY?si=w5ISR4rUvr-raeHI",
            "director" => "S. Shankar",
            "music" => "Anirudh Ravichander",
            "cinematography" => "Ravi Varman",
            "production" => "Lyca Productions",
            "cast" => [
                [
                    "name" => "Kamal Haasan",
                    "role" => "Senapathy",
                    "image" => "images/cast/kamal.jpg"
                ],
                [
                    "name" => "Kajal Aggarwal",
                    "role" => "Siddharth's Wife",
                    "image" => "images/cast/kajal.jpg"
                ],
                [
                    "name" => "Siddharth",
                    "role" => "Investigative Officer",
                    "image" => "images/cast/siddharth.jpg"
                ],
                [
                    "name" => "Rakul Preet Singh",
                    "role" => "Supporting Role",
                    "image" => "images/cast/rakul.jpg"
                ],
                [
                    "name" => "Priya Bhavani Shankar",
                    "role" => "Supporting Role",
                    "image" => "images/cast/priya.jpg"
                ]
            ]
        ],
        "Maharaja" => [
            "title" => "Maharaja",
            "language" => "Tamil",
            "genre" => "Comedy, Drama",
            "rating" => "8.1/10",
            "duration" => "2h 35min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/Maharaja.jpg",
            "description" => "Maharaja follows the story of a barber who embarks on a quest to find his missing pet, leading him into a web of crime and corruption. As he delves deeper, he uncovers shocking truths that challenge his understanding of justice and morality.",
            "trailer" => "https://youtu.be/z37hCm4eges?si=mUuoqBIbA3hyEa7L",
            "director" => "Nithilan Swaminathan",
            "music" => "G.V. Prakash Kumar",
            "cinematography" => "Dinesh Purushothaman",
            "production" => "Dream Warrior Pictures",
            "cast" => [
                [
                    "name" => "Vijay Sethupathi",
                    "role" => "Maharaja",
                    "image" => "images/cast/vijaysethupathi.jpg"
                ],
                [
                    "name" => "Anurag Kashyap",
                    "role" => "Antagonist",
                    "image" => "images/cast/anurag.jpg"
                ],
                [
                    "name" => "Mamta Mohandas",
                    "role" => "Supporting Role",
                    "image" => "images/cast/mamta.jpg"
                ],
                [
                    "name" => "Natarajan Subramaniam",
                    "role" => "Supporting Role",
                    "image" => "images/cast/natarajan.jpg"
                ],
                [
                    "name" => "Abhirami",
                    "role" => "Supporting Role",
                    "image" => "images/cast/abhirami.jpg"
                ]
            ]
        ],
        "Siren" => [
            "title" => "Siren",
            "language" => "Tamil",
            "genre" => "Thriller, Action",
            "rating" => "7.8/10",
            "duration" => "2h 20min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/siren.jpg",
            "description" => "Siren is a gripping thriller that follows a man who becomes entangled in a dangerous game of cat and mouse after witnessing a crime. As he tries to protect his family, he must navigate a complex web of deceit and betrayal.",
            "trailer" => "https://youtu.be/ATmYzgRQphU?si=sv2fjPHK5JnrL3hU",
            "director" => "Antony Bhagyaraj",
            "music" => "G.V. Prakash Kumar",
            "cinematography" => "Aravind Singh",
            "production" => "Sathya Jyothi Films",
            "cast" => [
                [
                    "name" => "Jayam Ravi",
                    "role" => "Lead Actor",
                    "image" => "images/cast/jayamravi.jpg"
                ],
                [
                    "name" => "Anupama Parameswaran",
                    "role" => "Lead Actress",
                    "image" => "images/cast/anupama.jpg"
                ],
                [
                    "name" => "Yogi Babu",
                    "role" => "Supporting Role",
                    "image" => "images/cast/yogibabu.jpg"
                ],
                [
                    "name" => "Samuthirakani",
                    "role" => "Antagonist",
                    "image" => "images/cast/samuthirakani.jpg"
                ],
                [
                    "name" => "Tulasi",
                    "role" => "Supporting Role",
                    "image" => "images/cast/tulasi.jpg"
                ]
            ]
        ],
        "A Quiet Place: Day One" => [
            "title" => "A Quiet Place: Day One",
            "language" => "English",
            "genre" => "Horror, Thriller",
            "rating" => "7.5/10",
            "duration" => "1h 55min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/a-quiet-place-day-one.jpg",
            "description" => "A prequel to the hit horror franchise, A Quiet Place: Day One chronicles the beginning of the alien invasion that forced humanity into silence. Set in New York City, the film follows a woman's desperate struggle to survive as the world descends into chaos.",
            "trailer" => "https://youtu.be/gjx-iHGXk9Q?si=d1oMAKBzbPD-cEV2",
            "director" => "Michael Sarnoski",
            "music" => "Jóhann Jóhannsson",
            "cinematography" => "Patrick Scola",
            "production" => "Platinum Dunes",
            "cast" => [
                [
                    "name" => "Lupita Nyong'o",
                    "role" => "Sam",
                    "image" => "images/cast/lupita.jpg"
                ],
                [
                    "name" => "Joseph Quinn",
                    "role" => "Eric",
                    "image" => "images/cast/joseph.jpg"
                ],
                [
                    "name" => "Alex Wolff",
                    "role" => "Supporting Role",
                    "image" => "images/cast/alex.jpg"
                ],
                [
                    "name" => "Djimon Hounsou",
                    "role" => "Supporting Role",
                    "image" => "images/cast/djimon.jpg"
                ],
                [
                    "name" => "Patti Harrison",
                    "role" => "Supporting Role",
                    "image" => "images/cast/patti.jpg"
                ]
            ]
        ],
        "Inside Out 2" => [
            "title" => "Inside Out 2",
            "language" => "English",
            "genre" => "Animation, Comedy",
            "rating" => "8.7/10",
            "duration" => "1h 45min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/Inside Out 2.jpg",
            "description" => "Inside Out 2 continues the journey inside Riley's mind as she enters adolescence. As new emotions join the team, including Anxiety, Envy, and Embarrassment, Joy and the original emotions must learn to navigate this complex new emotional landscape.",
            "trailer" => "https://youtu.be/LEjhY15eCx0?si=DPi9fvAcfs1rthbM",
            "director" => "Kelsey Mann",
            "music" => "Andrea Datzman",
            "cinematography" => "Animation",
            "production" => "Pixar Animation Studios",
            "cast" => [
                [
                    "name" => "Amy Poehler",
                    "role" => "Joy (voice)",
                    "image" => "images/cast/amy.jpg"
                ],
                [
                    "name" => "Maya Hawke",
                    "role" => "Anxiety (voice)",
                    "image" => "images/cast/maya.jpg"
                ],
                [
                    "name" => "Phyllis Smith",
                    "role" => "Sadness (voice)",
                    "image" => "images/cast/phyllis.jpg"
                ],
                [
                    "name" => "Lewis Black",
                    "role" => "Anger (voice)",
                    "image" => "images/cast/lewis.jpg"
                ],
                [
                    "name" => "Tony Hale",
                    "role" => "Fear (voice)",
                    "image" => "images/cast/tony.jpg"
                ]
            ]
        ],        
        "Bad Boys: Ride or Die" => [
            "title" => "Bad Boys: Ride or Die",
            "language" => "English",
            "genre" => "Action, Comedy",
            "rating" => "7.6/10",
            "duration" => "2h 5min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/Bad Boys.jpg",
            "description" => "The Bad Boys Mike Lowrey and Marcus Burnett are back for another high-octane adventure. When their former captain is implicated in a crime, the duo goes rogue to clear his name, facing dangerous enemies and explosive situations along the way.",
            "trailer" => "https://youtu.be/hRFY_Fesa9Q?si=2ZT5sygyl3ZJrFg0",
            "director" => "Adil El Arbi, Bilall Fallah",
            "music" => "Lorne Balfe",
            "cinematography" => "Robrecht Heyvaert",
            "production" => "Columbia Pictures",
            "cast" => [
                [
                    "name" => "Will Smith",
                    "role" => "Mike Lowrey",
                    "image" => "images/cast/will.jpg"
                ],
                [
                    "name" => "Martin Lawrence",
                    "role" => "Marcus Burnett",
                    "image" => "images/cast/martin.jpg"
                ],
                [
                    "name" => "Vanessa Hudgens",
                    "role" => "Kelly",
                    "image" => "images/cast/vanessa.jpg"
                ],
                [
                    "name" => "Alexander Ludwig",
                    "role" => "Dorn",
                    "image" => "images/cast/ludwig.jpg"
                ],
                [
                    "name" => "Paola Núñez",
                    "role" => "Rita",
                    "image" => "images/cast/paola.jpg"
                ]
            ]
        ],
        "Tillu Square" => [
            "title" => "Tillu Square",
            "language" => "Telugu",
            "genre" => "Comedy, Drama",
            "rating" => "7.8/10",
            "duration" => "2h 10min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/Tillu Square.jpg",
            "description" => "The sequel to DJ Tillu follows the misadventures of the titular character as he navigates love, crime, and comedy. With his unique style and witty one-liners, Tillu finds himself in increasingly complicated situations that test his street smarts.",
            "trailer" => "https://youtu.be/roX7EqczsUs?si=1tzSKCK0VkrhVT0Z",
            "director" => "Mallik Ram",
            "music" => "Ram Miriyala",
            "cinematography" => "Sai Prakash",
            "production" => "Sithara Entertainments",
            "cast" => [
                [
                    "name" => "Siddhu Jonnalagadda",
                    "role" => "DJ Tillu",
                    "image" => "images/cast/siddhu.jpg"
                ],
                [
                    "name" => "Anupama Parameswaran",
                    "role" => "Female Lead",
                    "image" => "images/cast/anupama.jpg"
                ],
                [
                    "name" => "Prince Cecil",
                    "role" => "Supporting Role",
                    "image" => "images/cast/prince.jpg"
                ],
                [
                    "name" => "Muralidhar Goud",
                    "role" => "Supporting Role",
                    "image" => "images/cast/muralidhar.png"
                ],
                [
                    "name" => "Praneeth Reddy",
                    "role" => "Supporting Role",
                    "image" => "images/cast/praneeth.jpeg"
                ]
            ]
        ],
        "Baby" => [
            "title" => "Baby",
            "language" => "Telugu",
            "genre" => "Romance, Drama",
            "rating" => "8.2/10",
            "duration" => "2h 15min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/baby.jpg",
            "description" => "Baby is a coming-of-age romantic drama that explores the complexities of young love and the challenges of growing up in a conservative society. The film follows the journey of a young couple as they navigate societal expectations and personal desires.",
            "trailer" => "https://youtu.be/_npN4uwDMLk?si=7L5F1ARqmbaV8Q-E",
            "director" => "Sai Rajesh",
            "music" => "Vijay Bulganin",
            "cinematography" => "Sai Sriram",
            "production" => "Mass Movie Makers",
            "cast" => [
                [
                    "name" => "Anand Deverakonda",
                    "role" => "Anand",
                    "image" => "images/cast/anand.jpg"
                ],
                [
                    "name" => "Vaishnavi Chaitanya",
                    "role" => "Vaishnavi",
                    "image" => "images/cast/vaishnavi.jpg"
                ],
                [
                    "name" => "Viraj Ashwin",
                    "role" => "Supporting Role",
                    "image" => "images/cast/viraj.jpg"
                ],
                [
                    "name" => "Nagendra Babu",
                    "role" => "Supporting Role",
                    "image" => "images/cast/nagendra.jpg"
                ],
                [
                    "name" => "Lirisha",
                    "role" => "Supporting Role",
                    "image" => "images/cast/lirisha.jpg"
                ]
            ]
        ],
        "Premalu" => [
            "title" => "Premalu",
            "language" => "Malayalam",
            "genre" => "Romance, Comedy",
            "rating" => "8.0/10",
            "duration" => "2h 20min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/premalu.jpg",
            "description" => "Premalu is a heartwarming romantic comedy that follows the journey of two young individuals who meet in Hyderabad and develop a deep connection. The film explores the nuances of modern relationships with humor and sensitivity.",
            "trailer" => "https://youtu.be/rR_2ti4l3nM?si=McY7y3dAzl1M5EOD",
            "director" => "Girish A.D.",
            "music" => "Vishnu Vijay",
            "cinematography" => "Appu Prabhakar",
            "production" => "Bhavana Studios",
            "cast" => [
                [
                    "name" => "Naslen K. Gafoor",
                    "role" => "Sachin",
                    "image" => "images/cast/naslen.jpg"
                ],
                [
                    "name" => "Mamitha Baiju",
                    "role" => "Reenu",
                    "image" => "images/cast/mamitha.jpg"
                ],
                [
                    "name" => "Sangeeth Prathap",
                    "role" => "Supporting Role",
                    "image" => "images/cast/sangeeth.jpg"
                ],
                [
                    "name" => "Akhila Bhargavan",
                    "role" => "Supporting Role",
                    "image" => "images/cast/akhila.jpg"
                ],
                [
                    "name" => "Shyam Mohan",
                    "role" => "Supporting Role",
                    "image" => "images/cast/shyam.jpg"
                ]
            ]
        ],
        "Stree 2" => [
            "title" => "Stree 2",
            "language" => "Hindi",
            "genre" => "Horror, Comedy",
            "rating" => "8.4/10",
            "duration" => "2h 25min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/stree 2.jpg",
            "description" => "The sequel to the hit horror-comedy Stree returns to the haunted town of Chanderi, where a new supernatural threat emerges. The film combines scares with laughs as the protagonists face off against dark forces while uncovering more mysteries about the legendary Stree.",
            "trailer" => "https://youtu.be/KVnheXywIbY?si=WmXGTwiyBEcdo5ct",
            "director" => "Amar Kaushik",
            "music" => "Sachin-Jigar",
            "cinematography" => "Amalendu Chaudhary",
            "production" => "Maddock Films",
            "cast" => [
                [
                    "name" => "Rajkummar Rao",
                    "role" => "Vicky",
                    "image" => "images/cast/rajkummar.jpg"
                ],
                [
                    "name" => "Shraddha Kapoor",
                    "role" => "Stree",
                    "image" => "images/cast/shraddha.jpg"
                ],
                [
                    "name" => "Pankaj Tripathi",
                    "role" => "Rudra",
                    "image" => "images/cast/pankaj.jpg"
                ],
                [
                    "name" => "Aparshakti Khurana",
                    "role" => "Bittu",
                    "image" => "images/cast/aparshakti.jpg"
                ],
                [
                    "name" => "Abhishek Banerjee",
                    "role" => "Jana",
                    "image" => "images/cast/abhishek.jpeg"
                ]
            ]
        ],
        "Fighter" => [
            "title" => "Fighter",
            "language" => "Hindi",
            "genre" => "Action, Drama",
            "rating" => "7.7/10",
            "duration" => "2h 40min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/fighter.jpg",
            "description" => "Fighter is a high-octane action drama that follows the journey of Indian Air Force pilots as they undertake a dangerous mission to protect their nation. The film combines aerial combat sequences with emotional storytelling, highlighting the sacrifices made by military personnel.",
            "trailer" => "https://youtu.be/6amIq_mP4xM?si=ZlHEVx5BToQH8tOZ",
            "director" => "Siddharth Anand",
            "music" => "Vishal-Shekhar",
            "cinematography" => "Satchith Paulose",
            "production" => "Viacom18 Studios",
            "cast" => [
                [
                    "name" => "Hrithik Roshan",
                    "role" => "Patty",
                    "image" => "images/cast/hrithik.jpg"
                ],
                [
                    "name" => "Deepika Padukone",
                    "role" => "Minni",
                    "image" => "images/cast/deepika.jpg"
                ],
                [
                    "name" => "Anil Kapoor",
                    "role" => "Rocky",
                    "image" => "images/cast/anil.jpg"
                ],
                [
                    "name" => "Karan Singh Grover",
                    "role" => "Taj",
                    "image" => "images/cast/karan.jpg"
                ],
                [
                    "name" => "Akshay Oberoi",
                    "role" => "Bash",
                    "image" => "images/cast/akshay.jpg"
                ]
            ]
        ],
        "Kaatera" => [
            "title" => "Kaatera",
            "language" => "Kannada",
            "genre" => "Action, Drama",
            "rating" => "7.9/10",
            "duration" => "2h 30min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/kaatera.jpg",
            "description" => "Set in the 1970s, Kaatera is a period drama that follows a farmer's fight against injustice and oppression. The film highlights the struggles of rural communities and the exploitation they face at the hands of powerful landlords and corrupt officials.",
            "trailer" => "https://youtu.be/L1KYlnMRtqc?si=Qe7yzaYDf7rUVhI2",
            "director" => "Tharun Sudhir",
            "music" => "V. Harikrishna",
            "cinematography" => "Sudhakar S. Raj",
            "production" => "Rockline Productions",
            "cast" => [
                [
                    "name" => "Darshan",
                    "role" => "Kaatera",
                    "image" => "images/cast/darshan.jpg"
                ],
                [
                    "name" => "Aradhana Ram",
                    "role" => "Female Lead",
                    "image" => "images/cast/aradhana.avif"
                ],
                [
                    "name" => "Jagapathi Babu",
                    "role" => "Antagonist",
                    "image" => "images/cast/jagapathi.jpg"
                ],
                [
                    "name" => "Kumar Govind",
                    "role" => "Supporting Role",
                    "image" => "images/cast/kumar.jpg"
                ],
                [
                    "name" => "Vaijanath Biradar",
                    "role" => "Supporting Role",
                    "image" => "images/cast/vaijanath.webp"
                ]
            ]
        ],
        "Bagheera" => [
            "title" => "Bagheera",
            "language" => "Kannada",
            "genre" => "Action, Thriller",
            "rating" => "7.5/10",
            "duration" => "2h 20min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/bagheera.jpg",
            "description" => "Bagheera follows the story of a vigilante who takes on the criminal underworld to fight for justice. Donning a mask and adopting the persona of the mythical black panther, the protagonist becomes a symbol of hope for the oppressed while evading both criminals and law enforcement.",
            "trailer" => "https://youtu.be/CEfYokG1SF8?si=SBkXDicaic8yi84s",
            "director" => "Dr. Suri",
            "music" => "B. Ajaneesh Loknath",
            "cinematography" => "Satya Hegde",
            "production" => "Hombale Films",
            "cast" => [
                [
                    "name" => "Sriimurali",
                    "role" => "Bagheera",
                    "image" => "images/cast/sriimurali.jpg"
                ],
                [
                    "name" => "Rukmini Vasanth",
                    "role" => "Female Lead",
                    "image" => "images/cast/rukmini.jpg"
                ],
                [
                    "name" => "Prakash Raj",
                    "role" => "Supporting Role",
                    "image" => "images/cast/prakash.jpg"
                ],
                [
                    "name" => "Achyuth Kumar",
                    "role" => "Supporting Role",
                    "image" => "images/cast/achyuth.jpg"
                ],
                [
                    "name" => "Rangayana Raghu",
                    "role" => "Supporting Role",
                    "image" => "images/cast/rangayana.jpg"
                ]
            ]
        ]
    ];

    // Return movie data if found, otherwise return default data
    if (isset($movieDatabase[$movieName])) {
        return $movieDatabase[$movieName];
    } else {
        // Return default data if movie not found
        return [
            "title" => $movieName,
            "language" => "Multiple Languages",
            "genre" => "Various Genres",
            "rating" => "8.0/10",
            "duration" => "2h 30min",
            "releaseDate" => "In Theaters Now",
            "poster" => "images/placeholder.jpg",
            "description" => "Experience this exciting film on the big screen! Book your tickets now to enjoy state-of-the-art visuals and immersive sound in the comfort of our theaters.",
            "cast" => [
                ["name" => "Lead Actor", "role" => "Protagonist", "image" => "images/cast/placeholder.jpg"],
                ["name" => "Supporting Actor", "role" => "Supporting Role", "image" => "images/cast/placeholder.jpg"],
                ["name" => "Lead Actress", "role" => "Female Lead", "image" => "images/cast/placeholder.jpg"],
                ["name" => "Character Actor", "role" => "Antagonist", "image" => "images/cast/placeholder.jpg"]
            ]
        ];
    }
}

// Get movie data
$movie = getMovieData($movieName);

// Get theaters data
function getTheaters() {
    return [
        [
            "name" => "PVR Cinemas - Phoenix MarketCity",
            "amenities" => [
                ["icon" => "fas fa-utensils", "name" => "Food"],
                ["icon" => "fas fa-couch", "name" => "Recliner"],
                ["icon" => "fas fa-parking", "name" => "Parking"]
            ],
            "showtimes" => [
                ["time" => "10:30 AM", "format" => "2D"],
                ["time" => "1:45 PM", "format" => "2D"],
                ["time" => "4:30 PM", "format" => "IMAX", "premium" => true],
                ["time" => "7:15 PM", "format" => "2D"],
                ["time" => "10:00 PM", "format" => "2D"]
            ]
        ],
        [
            "name" => "INOX - Chennai Citi Centre",
            "amenities" => [
                ["icon" => "fas fa-parking", "name" => "Parking"],
                ["icon" => "fas fa-utensils", "name" => "Food"]
            ],
            "showtimes" => [
                ["time" => "11:15 AM", "format" => "2D"],
                ["time" => "2:30 PM", "format" => "2D"],
                ["time" => "5:45 PM", "format" => "2D"],
                ["time" => "9:00 PM", "format" => "4DX", "premium" => true]
            ]
        ],
        [
            "name" => "Cinepolis - Forum Vijaya Mall",
            "amenities" => [
                ["icon" => "fas fa-parking", "name" => "Parking"],
                ["icon" => "fas fa-utensils", "name" => "Food"],
                ["icon" => "fas fa-couch", "name" => "Recliner"],
                ["icon" => "fas fa-volume-up", "name" => "Dolby Atmos"]
            ],
            "showtimes" => [
                ["time" => "10:00 AM", "format" => "2D"],
                ["time" => "1:00 PM", "format" => "2D"],
                ["time" => "4:00 PM", "format" => "IMAX", "premium" => true],
                ["time" => "7:00 PM", "format" => "2D"],
                ["time" => "10:00 PM", "format" => "4DX", "premium" => true]
            ]
        ],
        [
            "name" => "Luxe Cinemas - Velachery",
            "amenities" => [
                ["icon" => "fas fa-parking", "name" => "Parking"],
                ["icon" => "fas fa-utensils", "name" => "Food"],
                ["icon" => "fas fa-couch", "name" => "Recliner"],
                ["icon" => "fas fa-volume-up", "name" => "Dolby Atmos"]
            ],
            "showtimes" => [
                ["time" => "9:30 AM", "format" => "2D"],
                ["time" => "12:45 PM", "format" => "2D"],
                ["time" => "3:30 PM", "format" => "IMAX", "premium" => true],
                ["time" => "6:15 PM", "format" => "2D"],
                ["time" => "9:30 PM", "format" => "4DX", "premium" => true]
            ]
        ],
        [
            "name" => "Fun Cinemas - Prozone Mall",
            "amenities" => [
                ["icon" => "fas fa-parking", "name" => "Parking"],
                ["icon" => "fas fa-utensils", "name" => "Food"],
                ["icon" => "fas fa-couch", "name" => "Recliner"]
            ],
            "showtimes" => [
                ["time" => "10:15 AM", "format" => "2D"],
                ["time" => "1:30 PM", "format" => "2D"],
                ["time" => "4:45 PM", "format" => "2D"],
                ["time" => "8:00 PM", "format" => "2D"]
            ]
        ],
        [
            "name" => "INOX - Race Course",
            "amenities" => [
                ["icon" => "fas fa-parking", "name" => "Parking"],
                ["icon" => "fas fa-utensils", "name" => "Food"],
                ["icon" => "fas fa-volume-up", "name" => "Dolby Atmos"]
            ],
            "showtimes" => [
                ["time" => "11:00 AM", "format" => "2D"],
                ["time" => "2:15 PM", "format" => "2D"],
                ["time" => "5:30 PM", "format" => "2D"],
                ["time" => "8:45 PM", "format" => "2D"]
            ]
        ]
    ];
}

$theaters = getTheaters();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($movie['title']); ?> | CinemaHub</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       /* Movie Details Page */
.movie-details-container {
  padding-bottom: 2rem;
  color: white;
  font-family: Arial, sans-serif;
}

.movie-backdrop {
  position: relative;
  height: 500px;
  overflow: hidden;
}

.movie-backdrop img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.backdrop-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.8));
}

.movie-info {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
  margin-top: -150px;
  padding: 0 5%;
  position: relative;
  z-index: 2;
}

.movie-poster-large {
  width: 300px;
  height: 450px;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
}

.movie-poster-large img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.movie-info-content {
  flex: 1;
  padding-top: 1rem;
  min-width: 280px;
}

.movie-info-content h1 {
  font-size: 2.8rem;
  margin-bottom: 1rem;
  line-height: 1.2;
  word-break: break-word;
}

.movie-meta {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1rem;
  font-size: 1rem;
  color: #ffd700;
}

.movie-attributes {
  display: flex;
  flex-wrap: wrap;
  gap: 0.6rem;
  margin-bottom: 1.5rem;
  font-size: 1rem;
  color: #f0f0f0;
}

.movie-actions-large {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.btn-trailer {
  background-color: #ff4d4d;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 5px;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn-trailer:hover {
  background-color: #cc0000;
}

.movie-content {
  padding: 2rem 5%;
  background-color: #fff;
  margin-top: 2rem;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  color: black;
}

.movie-about h2,
.movie-cast h2 {
  font-size: 1.5rem;
  margin-bottom: 1rem;
  color: #333;
}

.movie-about p {
  margin-bottom: 1.5rem;
  line-height: 1.8;
}

.movie-crew {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
  margin-bottom: 2rem;
}

.crew-member h3 {
  font-size: 1rem;
  color: #666;
  margin-bottom: 0.3rem;
}

.movie-cast {
  margin-top: 2rem;
}

.cast-container {
  display: flex;
  gap: 1.5rem;
  overflow-x: auto;
  padding-bottom: 1rem;
}

.cast-container::-webkit-scrollbar {
  height: 6px;
}

.cast-container::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.cast-container::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 10px;
}

.cast-container::-webkit-scrollbar-thumb:hover {
  background: #555;
}

.cast-member {
  text-align: center;
  min-width: 100px;
}

.cast-member img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 0.5rem;
}

.cast-member h4 {
  font-size: 0.9rem;
  margin-bottom: 0.2rem;
}

.cast-member p {
  font-size: 0.8rem;
  color: #666;
}


:root {
  --primary-color: #e91e63;
  --secondary-color: #212121;
  --border-color: #ddd;
  --bg-gray: #f5f5f5;
  --font-gray: #666;
}

/* Showtime Section Container */
.showtime-section {
  padding: 20px;
  font-family: Arial, sans-serif;
  background-color: #fff;
}

/* Section Heading */
.showtime-section h2 {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 20px;
  color: #222;
}

/* Date Selector Container */
.date-selector {
  display: flex;
  gap: 10px;
  overflow-x: auto;
  padding-bottom: 15px;
  margin-bottom: 30px;
}

/* Individual Date Item */
.date-item {
  min-width: 70px;
  text-align: center;
  padding: 10px 8px;
  border: 1px solid #ccc;
  border-radius: 10px;
  background-color: #f9f9f9;
  cursor: pointer;
  flex-shrink: 0;
  transition: background-color 0.3s, color 0.3s;
}

/* Text Styles for Day, Date, and Month */
.date-item .day {
  font-size: 14px;
  color: #666;
  display: block;
}

.date-item .date {
  font-size: 18px;
  font-weight: bold;
  color: #333;
  display: block;
}

.date-item .month {
  font-size: 14px;
  color: #999;
  display: block;
}

/* Active Date Styling */
.date-item.active {
  background-color: #e91e63;
  color: #fff;
}

.date-item.active .day,
.date-item.active .date,
.date-item.active .month {
  color: #fff;
}

/* Hover Effect */
.date-item:hover {
  background-color: #e91e63;
  color: #fff;
}

/* Theater List */
.theater-list {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

/* Theater Item Box */
.theater-item {
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 15px;
  background-color: #fefefe;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

/* Theater Title */
.theater-info h3 {
  margin: 0 0 10px 0;
  font-size: 20px;
  color: #333;
}

/* Amenities Inside Theater */
.theater-amenities {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  font-size: 14px;
  color: #666;
}

/* Showtime List Container */
.showtime-list {
  margin-top: 15px;
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}

/* Showtime Button */
.showtime {
  display: inline-flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-width: 80px;
  padding: 8px 10px;
  border: 1px solid #999;
  border-radius: 6px;
  text-decoration: none;
  color: #000;
  background-color: #fff;
  font-size: 14px;
  transition: 0.3s;
}

/* Hover State */
.showtime:hover {
  background-color: #e0f7fa;
  border-color: #00acc1;
}

/* Premium Showtime Highlight */
.showtime.premium {
  color: #8e24aa;
  font-weight: bold;
  border-color: #8e24aa;
}

/* Showtime Format (e.g., 2D/3D) */
.showtime .format {
  font-size: 12px;
  color: #666;
}

/* Responsive Design */
@media (max-width: 768px) {
  .date-selector {
    gap: 8px;
  }

  .theater-item {
    padding: 10px;
  }

  .showtime {
    min-width: 70px;
    padding: 6px 8px;
    font-size: 13px;
  }

  .showtime .format {
    font-size: 11px;
  }
}
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <h1>CinemaHub</h1>
            </div>
            <div class="nav-links">
                <a href="index.html">Home</a>
                <a href="movies.html" class="active">Movies</a>
                <a href="theaters.html">Theaters</a>
                <a href="offers.html">Offers</a>
                <a href="gift-cards.html">Gift Cards</a>
            </div>
            <div class="search-container">
                <input type="text" placeholder="Search for Movies, Events, Plays, Sports">
                <button><i class="fas fa-search"></i></button>
            </div>
            <div class="user-actions">
                <div class="location-selector" id="headerLocationSelector">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="currentLocation">Chennai</span>
                    <i class="fas fa-chevron-down"></i>
                    <div class="location-dropdown" id="locationDropdown">
                        <div class="location-dropdown-item" data-district="Chennai">Chennai</div>
                        <div class="location-dropdown-item" data-district="Coimbatore">Coimbatore</div>
                        <div class="location-dropdown-item" data-district="Madurai">Madurai</div>
                        <div class="location-dropdown-item" data-district="Salem">Salem</div>
                        <div class="location-dropdown-item" data-district="Tiruchirappalli">Tiruchirappalli</div>
                        <div class="location-dropdown-item" data-district="Tirunelveli">Tirunelveli</div>
                        <div class="location-dropdown-item" data-district="Vellore">Vellore</div>
                        <div class="location-dropdown-item" data-district="Thanjavur">Thanjavur</div>
                        <div class="location-dropdown-item" data-district="Erode">Erode</div>
                        <div class="location-dropdown-item" data-district="Thoothukudi">Thoothukudi</div>
                    </div>
                </div>
                <button class="btn-login">Sign In</button>
                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>
    </header>

    <div class="movie-details-container">
        <div class="movie-backdrop">
            <img src="<?php echo htmlspecialchars($movie['poster']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?> Backdrop">
            <div class="backdrop-overlay"></div>
        </div>

        <div class="movie-info">
            <div class="movie-poster-large">
                <img src="<?php echo htmlspecialchars($movie['poster']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?> Poster">
            </div>
            <div class="movie-info-content">
                <h1><?php echo htmlspecialchars($movie['title']); ?></h1>
                <div class="movie-meta">
                    <div class="movie-rating">
                        <i class="fas fa-star"></i>
                        <span><?php echo htmlspecialchars($movie['rating']); ?></span>
                    </div>
                    <span><?php echo htmlspecialchars($movie['duration']); ?></span>
                    <span>•</span>
                    <span><?php echo htmlspecialchars($movie['language']); ?></span>
                    <span>•</span>
                    <span>U/A</span>
                </div>
                <div class="movie-attributes">
                    <?php 
                    $genres = explode(", ", $movie['genre']);
                    echo htmlspecialchars($genres[0]);
                    for ($i = 1; $i < count($genres); $i++) {
                        echo '<span>•</span>' . htmlspecialchars($genres[$i]);
                    }
                    ?>
                </div>
                <div class="movie-actions-large">
                    
                    <a href="<?php echo htmlspecialchars($movie['trailer'] ?? '#'); ?>" class="btn-trailer" target="_blank">
                        <i class="fas fa-play"></i>
                        Watch Trailer
                    </a>
                </div>
            </div>
        </div>

        <div class="movie-content">
            <div class="movie-about">
                <h2>About the Movie</h2>
                <p><?php echo htmlspecialchars($movie['description']); ?></p>
                <div class="movie-crew">
                    <?php if (isset($movie['director'])): ?>
                    <div class="crew-member">
                        <h3>Director</h3>
                        <p><?php echo htmlspecialchars($movie['director']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($movie['music'])): ?>
                    <div class="crew-member">
                        <h3>Music</h3>
                        <p><?php echo htmlspecialchars($movie['music']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($movie['cinematography'])): ?>
                    <div class="crew-member">
                        <h3>Cinematography</h3>
                        <p><?php echo htmlspecialchars($movie['cinematography']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($movie['production'])): ?>
                    <div class="crew-member">
                        <h3>Production</h3>
                        <p><?php echo htmlspecialchars($movie['production']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="movie-cast">
                <h2>Cast</h2>
                <div class="cast-container">
                <?php
                    if (isset($movie['cast']) && is_array($movie['cast'])):
                        foreach ($movie['cast'] as $cast):
                ?>
                    <div class="cast-member">
                        <img src="<?php echo htmlspecialchars($cast['image']); ?>" alt="<?php echo htmlspecialchars($cast['name']); ?>">
                        <h4><?php echo htmlspecialchars($cast['name']); ?></h4>
                        <p><?php echo htmlspecialchars($cast['role']); ?></p>
                    </div>
                <?php 
                    endforeach;
                    endif;
                ?>
                </div>
            </div>
        </div>

<div class="showtime-section">
  <h2>Showtimes</h2>

  <div class="date-selector">
    <?php
      $days = [];
      $today = new DateTime();
      for ($i = 0; $i < 7; $i++) {
          $dayObj = clone $today;
          $dayObj->modify("+$i day");
      
          $days[] = [
              'day' => $i === 0 ? 'Today' : $dayObj->format('D'),
              'date' => $dayObj->format('j'),
              'month' => $dayObj->format('M'),
              'fullDate' => $dayObj->format('Y-m-d'), // optional, in case you need full date format
          ];
      }      
      foreach ($days as $index => $day): 
    ?>
      <div class="date-item <?php echo $index === 0 ? 'active' : ''; ?>">
        <span class="day"><?php echo $day['day']; ?></span>
        <span class="date"><?php echo $day['date']; ?></span>
        <span class="month"><?php echo $day['month']; ?></span>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="theater-list">
    <?php foreach ($theaters as $theater): ?>
      <div class="theater-item">
        <div class="theater-info">
          <h3><?php echo htmlspecialchars($theater['name']); ?></h3>
          <div class="theater-amenities">
            <?php foreach ($theater['amenities'] as $amenity): ?>
              <span><i class="<?php echo htmlspecialchars($amenity['icon']); ?>"></i> <?php echo htmlspecialchars($amenity['name']); ?></span>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="showtime-list">
                        <?php if (!empty($theater['showtimes']) && is_array($theater['showtimes'])): ?>
                            <?php foreach ($theater['showtimes'] as $showtime): ?>
                                <?php if (!empty($movie['title']) && !empty($theater['name']) && !empty($showtime['time']) && !empty($showtime['format'])): ?>
                                    <?php 
                                    // Get the current date from the active date selector
                                    $activeDate = $days[0]['date'] . ' ' . $days[0]['month']; 
                                    ?>
                                    <!-- IMPORTANT CHANGE: Make sure we're passing the exact movie title -->
                                    <a href="seat-selection.php?movie=<?php echo urlencode($movie['title']); ?>&theater=<?php echo urlencode($theater['name']); ?>&date=<?php echo urlencode($activeDate); ?>&time=<?php echo urlencode($showtime['time']); ?>&format=<?php echo urlencode($showtime['format']); ?>" 
                                        class="showtime<?php echo !empty($showtime['premium']) ? ' premium' : ''; ?>">
                                            <span class="time"><?php echo htmlspecialchars($showtime['time']); ?></span>
                                            <small class="format"><?php echo htmlspecialchars($showtime['format']); ?></small>
                                    </a>
                                <?php else: ?>
                                    <p class="error">Missing showtime data.</p>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="error">No showtimes available.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Sign In</h2>
            <form id="loginForm">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" required>
                </div>
                <button type="submit" class="btn-submit">Sign In</button>
            </form>
            <p>Don't have an account? <a href="#" id="showRegister">Register</a></p>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Register</h2>
            <form id="registerForm">
                <div class="form-group">
                    <label for="regName">Name</label>
                    <input type="text" id="regName" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" required>
                </div>
                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" required>
                </div>
                <div class="form-group">
                    <label for="regConfirmPassword">Confirm Password</label>
                    <input type="password" id="regConfirmPassword" required>
                </div>
                <button type="submit" class="btn-submit">Register</button>
            </form>
            <p>Already have an account? <a href="#" id="showLogin">Sign In</a></p>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>CinemaHub</h3>
                <p>Book movie tickets for the latest movies in your city. Experience the best movie booking website.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Genres</h3>
                <ul>
                    <li><a href="#">Action</a></li>
                    <li><a href="#">Comedy</a></li>
                    <li><a href="#">Drama</a></li>
                    <li><a href="#">Horror</a></li>
                    <li><a href="#">Sci-Fi</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Subscribe to Newsletter</h3>
                <form class="newsletter-form">
                    <input type="email" placeholder="Your Email Address">
                    <button type="submit">Subscribe</button>
                </form>
                <p>Get the latest updates on new releases and offers.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 CinemaHub. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
  // Add this script at the end of the file, before the closing </body> tag
  document.addEventListener('DOMContentLoaded', function() {
    // Date selector functionality
    const dateItems = document.querySelectorAll('.date-item');
    dateItems.forEach(item => {
      item.addEventListener('click', function() {
        // Remove active class from all date items
        dateItems.forEach(d => d.classList.remove('active'));
        
        // Add active class to clicked date item
        this.classList.add('active');
        
        // Update all showtime links with the new date
        const dateText = this.querySelector('.date').textContent;
        const monthText = this.querySelector('.month').textContent;
        const newDate = dateText + ' ' + monthText;
        
        const showtimeLinks = document.querySelectorAll('.showtime');
        showtimeLinks.forEach(link => {
          const url = new URL(link.href);
          url.searchParams.set('date', newDate);
          link.href = url.toString();
        });
      });
    });
  });
</script>
</body>
</html>
