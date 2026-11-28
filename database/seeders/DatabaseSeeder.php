<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Collection;
use App\Models\CollectionItem;
use App\Models\Event;
use App\Models\Notification;
use App\Models\Place;
use App\Models\Plan;
use App\Models\PlanParticipant;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'name' => 'Let\'sGo Admin',
            'username' => 'letsgo_admin',
            'email' => 'admin@letsgo.app',
            'password' => Hash::make('password123'),
            'city' => 'Mumbai',
            'role' => 'admin',
            'is_verified' => true,
            'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=300&auto=format&fit=crop&q=80',
            'bio' => 'Curating the best real-life experiences in Mumbai.',
            'budget_preference' => 'flexible',
            'interests' => ['Cafes', 'Rooftops', 'Live Music', 'Art & Culture'],
        ]);

        $aarav = User::create([
            'name' => 'Aarav Mehta',
            'username' => 'aarav_m',
            'email' => 'aarav@example.com',
            'password' => Hash::make('password123'),
            'city' => 'Mumbai',
            'role' => 'user',
            'is_verified' => true,
            'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&auto=format&fit=crop&q=80',
            'bio' => 'Architect by day, sunset chaser & street photographer by evening. Always up for a Marine Drive walk.',
            'budget_preference' => 'moderate',
            'interests' => ['Sunset Spots', 'Photography', 'Cafes', 'Architecture'],
        ]);

        $riya = User::create([
            'name' => 'Riya Sen',
            'username' => 'riya_explores',
            'email' => 'riya@example.com',
            'password' => Hash::make('password123'),
            'city' => 'Mumbai',
            'role' => 'user',
            'is_verified' => true,
            'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=300&auto=format&fit=crop&q=80',
            'bio' => 'Foodie & coffee enthusiast. Exploring every specialty roastery and brunch joint in Bandra & Lower Parel.',
            'budget_preference' => 'moderate',
            'interests' => ['Cafes', 'Food Walks', 'Board Games', 'Live Music'],
        ]);

        $dev = User::create([
            'name' => 'Dev Patel',
            'username' => 'dev_trekker',
            'email' => 'dev@example.com',
            'password' => Hash::make('password123'),
            'city' => 'Mumbai',
            'role' => 'user',
            'is_verified' => true,
            'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300&auto=format&fit=crop&q=80',
            'bio' => 'Weekend trail runner and trekker. Kanheri caves, SGNP, and Sahyadris are my second home.',
            'budget_preference' => 'budget-friendly',
            'interests' => ['Trekking & Nature', 'Fitness', 'Adventure', 'Cycling'],
        ]);

        $ananya = User::create([
            'name' => 'Ananya Iyer',
            'username' => 'ananya_i',
            'email' => 'ananya@example.com',
            'password' => Hash::make('password123'),
            'city' => 'Mumbai',
            'role' => 'user',
            'is_verified' => false,
            'avatar_url' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=300&auto=format&fit=crop&q=80',
            'bio' => 'Art gallery hopping, pottery lover, indie movies, and discovering quiet reading corners.',
            'budget_preference' => 'budget-friendly',
            'interests' => ['Art & Culture', 'Workshops', 'Cafes', 'Books'],
        ]);

        // 2. Create Categories
        $categoriesData = [
            ['name' => 'Cafes & Roasteries', 'slug' => 'cafes', 'icon' => 'Coffee', 'color' => '#FF5A36', 'description' => 'Specialty coffee, brunch spots, artisanal bakeries, and quiet work nooks.'],
            ['name' => 'Rooftops & Lounges', 'slug' => 'rooftops', 'icon' => 'Sparkles', 'color' => '#173F35', 'description' => 'Skyline views, sea breezes, craft cocktails, and sunset vibes.'],
            ['name' => 'Live Music & Gigs', 'slug' => 'live-music', 'icon' => 'Music', 'color' => '#F4C95D', 'description' => 'Acoustic sets, indie concerts, jazz nights, and live performances.'],
            ['name' => 'Standup Comedy', 'slug' => 'comedy', 'icon' => 'Smile', 'color' => '#FF5A36', 'description' => 'Open mics, hilarious stand-up comedy shows, and improv nights.'],
            ['name' => 'Food Walks & Street Food', 'slug' => 'food-walks', 'icon' => 'Utensils', 'color' => '#E07A5F', 'description' => 'Iconic khau gallis, coastal seafood feasts, and regional culinary trails.'],
            ['name' => 'Art & Culture', 'slug' => 'art-culture', 'icon' => 'Palette', 'color' => '#3D5A80', 'description' => 'Art galleries, heritage walks, museums, and photography trails.'],
            ['name' => 'Trekking & Nature', 'slug' => 'trekking-nature', 'icon' => 'Mountain', 'color' => '#2A9D8F', 'description' => 'National park trails, hill hikes, waterfalls, and nature walks.'],
            ['name' => 'Sunset Spots', 'slug' => 'sunset-spots', 'icon' => 'Sun', 'color' => '#F4A261', 'description' => 'Sea promenades, rocky beaches, and coastal golden-hour locations.'],
            ['name' => 'Workshops & Crafts', 'slug' => 'workshops', 'icon' => 'Wrench', 'color' => '#8D99AE', 'description' => 'Pottery, painting, mixology, cooking, and creative hands-on masterclasses.'],
            ['name' => 'Board Games & Gaming', 'slug' => 'board-games', 'icon' => 'Gamepad2', 'color' => '#6D597A', 'description' => 'Board game cafes, VR arenas, trivia nights, and social games.'],
            ['name' => 'Sports & Fitness', 'slug' => 'sports-fitness', 'icon' => 'Activity', 'color' => '#457B9D', 'description' => 'Badminton turf games, box cricket, cycling clubs, and morning runs.'],
            ['name' => 'Hidden Gems', 'slug' => 'hidden-gems', 'icon' => 'Compass', 'color' => '#E76F51', 'description' => 'Under-the-radar spots and authentic local neighborhood favorites.'],
        ];

        $categories = [];
        foreach ($categoriesData as $idx => $cat) {
            $categories[$cat['slug']] = Category::create([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'icon' => $cat['icon'],
                'color' => $cat['color'],
                'description' => $cat['description'],
                'display_order' => $idx,
                'is_active' => true,
            ]);
        }

        // 3. Create Places (Mumbai Sample Data)
        $placesData = [
            [
                'name' => 'Subko Specialty Coffee Roasters & Craft Bakehouse',
                'slug' => 'subko-specialty-coffee-bandra',
                'category_id' => $categories['cafes']->id,
                'subcategory' => 'Specialty Coffee Roastery',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'address' => '21A, Chapel Road, Ranwar, Bandra West, Mumbai 400050',
                'latitude' => 19.0556,
                'longitude' => 72.8296,
                'cover_image' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800&auto=format&fit=crop&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&auto=format&fit=crop&q=80',
                ],
                'description' => 'A cult favorite specialty roastery tucked away in the heritage lanes of Ranwar Village. Famous for single-origin Indian coffees, decadent craft sourdough bakes, and vibrant creative community atmosphere.',
                'estimated_cost' => 500,
                'price_range' => 2,
                'rating' => 4.8,
                'review_count' => 124,
                'opening_hours' => ['weekday' => '7:30 AM - 10:00 PM', 'weekend' => '7:30 AM - 10:30 PM'],
                'website' => 'https://subko.coffee',
                'contact_phone' => '+91 91360 22002',
                'tags' => ['coffee', 'bakery', 'chill', 'wifi', 'heritage', 'bandra'],
                'facilities' => ['Free WiFi', 'Outdoor Seating', 'Pet Friendly', 'Air Conditioned', 'Vegan Options'],
                'best_time_to_visit' => 'Weekday mornings or golden hour afternoons',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Prithvi Cafe & Open Air Theatre Courtyard',
                'slug' => 'prithvi-cafe-juhu',
                'category_id' => $categories['cafes']->id,
                'subcategory' => 'Cultural Cafe & Theatre',
                'city' => 'Mumbai',
                'area' => 'Juhu',
                'address' => '20 Janki Kutir, Juhu Church Road, Juhu, Mumbai 400049',
                'latitude' => 19.1065,
                'longitude' => 72.8258,
                'cover_image' => 'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?w=800&auto=format&fit=crop&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&auto=format&fit=crop&q=80',
                ],
                'description' => 'Mumbai\'s most celebrated open-air cultural cafe nestled under fairy-lit trees. Known for steaming Kullad Chai, Irish Coffee, stuffed parathas, and post-theatre conversations with artists and writers.',
                'estimated_cost' => 350,
                'price_range' => 1,
                'rating' => 4.7,
                'review_count' => 310,
                'opening_hours' => ['weekday' => '10:00 AM - 11:00 PM', 'weekend' => '10:00 AM - 11:30 PM'],
                'website' => 'https://prithvitheatre.org',
                'contact_phone' => '+91 22 2614 9546',
                'tags' => ['chai', 'theatre', 'chill', 'budget', 'outdoor', 'culture'],
                'facilities' => ['Outdoor Courtyard', 'Live Plays', 'Wheelchair Accessible', 'Great Ambience'],
                'best_time_to_visit' => 'Evenings around 6:00 PM before theatre shows',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Asilo High-Rise Skyline Rooftop',
                'slug' => 'asilo-rooftop-lower-parel',
                'category_id' => $categories['rooftops']->id,
                'subcategory' => 'Sky Lounge & Cocktails',
                'city' => 'Mumbai',
                'area' => 'Lower Parel',
                'address' => '40th Floor, The St. Regis, 462 Senapati Bapat Marg, Lower Parel, Mumbai 400013',
                'latitude' => 18.9934,
                'longitude' => 72.8250,
                'cover_image' => 'https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=800&auto=format&fit=crop&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1572116469696-31de0f17cc34?w=800&auto=format&fit=crop&q=80',
                ],
                'description' => 'Perched on the 40th floor, Asilo offers breathtaking panoramic views of the Mumbai skyline and Arabian Sea. An iconic evening spot for artisanal cocktails, Mediterranean grills, and late-night music.',
                'estimated_cost' => 2500,
                'price_range' => 4,
                'rating' => 4.6,
                'review_count' => 98,
                'opening_hours' => ['everyday' => '5:30 PM - 1:30 AM'],
                'website' => 'https://stregis.com/asilo',
                'contact_phone' => '+91 22 6162 8000',
                'tags' => ['rooftop', 'luxury', 'skyline', 'date vibes', 'cocktails', 'nightlife'],
                'facilities' => ['Panoramic Sea View', 'Valet Parking', 'Cocktail Bar', 'Live DJ'],
                'best_time_to_visit' => 'Golden hour around 6:15 PM for sunset cocktails',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Marine Drive Promenade & Queen\'s Necklace',
                'slug' => 'marine-drive-promenade-colaba',
                'category_id' => $categories['sunset-spots']->id,
                'subcategory' => 'Coastal Sea Promenade',
                'city' => 'Mumbai',
                'area' => 'Colaba',
                'address' => 'Netaji Subhash Chandra Bose Road, Churchgate / Marine Lines, Mumbai 400020',
                'latitude' => 18.9438,
                'longitude' => 72.8234,
                'cover_image' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=800&auto=format&fit=crop&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1567157577867-05ccb1388e66?w=800&auto=format&fit=crop&q=80',
                ],
                'description' => 'The pulsating soul of Mumbai. A 3.6 km arc of curved promenade along the Arabian Sea. Perfect for late-night talks, spontaneous guitar jams, cutting chai with friends, and watching the city lights shimmer like a necklace of pearls.',
                'estimated_cost' => 50,
                'price_range' => 1,
                'rating' => 4.9,
                'review_count' => 840,
                'opening_hours' => ['open' => '24 Hours Daily'],
                'tags' => ['sunset', 'walks', 'free', 'chill', 'nightlife', 'budget', 'spontaneous'],
                'facilities' => ['Pedestrian Walking Track', 'Sea View', 'Public Benches', 'Street Vendors'],
                'best_time_to_visit' => 'Sunset (5:45 PM - 7:00 PM) or late night breeze',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Bandra Castella de Aguada (Bandra Fort)',
                'slug' => 'bandra-fort-lands-end',
                'category_id' => $categories['sunset-spots']->id,
                'subcategory' => 'Historic Fort & Coastal Amphitheatre',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'address' => 'Byramji Jeejeebhoy Road, Bandstand, Bandra West, Mumbai 400050',
                'latitude' => 19.0434,
                'longitude' => 72.8194,
                'cover_image' => 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?w=800&auto=format&fit=crop&q=80',
                'images' => [],
                'description' => 'Built by the Portuguese in 1640 at Land\'s End. Overlooks the dramatic Bandra-Worli Sea Link and crashing waves. Features landscaped stone amphitheatre seating for relaxing sunsets and conversations.',
                'estimated_cost' => 0,
                'price_range' => 1,
                'rating' => 4.6,
                'review_count' => 215,
                'opening_hours' => ['open' => '6:00 AM - 7:30 PM'],
                'tags' => ['sunset', 'heritage', 'sea-view', 'free', 'chill', 'bandra'],
                'facilities' => ['Garden Walkways', 'Sea Link View', 'Amphitheatre', 'Historic Ruins'],
                'best_time_to_visit' => '5:30 PM to 6:45 PM',
                'is_featured' => false,
                'is_verified' => true,
            ],
            [
                'name' => 'Sanjay Gandhi National Park & Kanheri Trail',
                'slug' => 'sanjay-gandhi-national-park-borivali',
                'category_id' => $categories['trekking-nature']->id,
                'subcategory' => 'Wilderness Reserve & Ancient Caves',
                'city' => 'Mumbai',
                'area' => 'Andheri',
                'address' => 'Western Express Highway, Borivali East, Mumbai 400066',
                'latitude' => 19.2288,
                'longitude' => 72.9182,
                'cover_image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?w=800&auto=format&fit=crop&q=80',
                'images' => [],
                'description' => 'A unique 104 sq km tropical forest inside city limits. Home to leopards, bird species, and the 2,000-year-old Buddhist Kanheri Caves carved directly into basalt rock. Perfect for weekend cycle rides and morning nature treks.',
                'estimated_cost' => 150,
                'price_range' => 1,
                'rating' => 4.7,
                'review_count' => 410,
                'opening_hours' => ['open' => '7:30 AM - 5:30 PM (Closed Mondays)'],
                'tags' => ['trekking', 'nature', 'cycling', 'adventure', 'wildlife', 'caves'],
                'facilities' => ['Bicycle Rental', 'Walking Trails', 'Cave Exploration', 'Toy Train'],
                'best_time_to_visit' => 'Early mornings on Saturday or Sunday',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'The Bombay Canteen',
                'slug' => 'the-bombay-canteen-lower-parel',
                'category_id' => $categories['food-walks']->id,
                'subcategory' => 'Contemporary Regional Dining',
                'city' => 'Mumbai',
                'area' => 'Lower Parel',
                'address' => 'Unit 1, Process House, S.B. Road, Kamala Mills, Lower Parel, Mumbai 400013',
                'latitude' => 18.9950,
                'longitude' => 72.8245,
                'cover_image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&auto=format&fit=crop&q=80',
                'images' => [],
                'description' => 'A love letter to India\'s regional culinary heritage, reimagined with contemporary flair. Vibrant decor, inventive cocktails like Canteen Gimlet, and must-try seasonal plates in Kamala Mills.',
                'estimated_cost' => 1400,
                'price_range' => 3,
                'rating' => 4.8,
                'review_count' => 190,
                'opening_hours' => ['lunch' => '12:00 PM - 3:30 PM', 'dinner' => '7:00 PM - 1:00 AM'],
                'tags' => ['dining', 'cocktails', 'foodie', 'modern indian', 'social'],
                'facilities' => ['Bar Seating', 'Valet Parking', 'Reservations Available'],
                'best_time_to_visit' => 'Weekend dinners or Sunday brunch',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Doolally Taproom & Board Game Den',
                'slug' => 'doolally-taproom-khar',
                'category_id' => $categories['board-games']->id,
                'subcategory' => 'Craft Microbrewery & Game Cafe',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'address' => 'Rajkutir, 3rd Road, Ram Krishna Nagar, Khar West, Mumbai 400052',
                'latitude' => 19.0700,
                'longitude' => 72.8360,
                'cover_image' => 'https://images.unsplash.com/photo-1610890716171-6b1bb98ffd09?w=800&auto=format&fit=crop&q=80',
                'images' => [],
                'description' => 'India\'s first microbrewery outpost in Mumbai. Unwind with Apple Cider, Belgian Wit, and over 100 classic & modern board games like Catan, Codenames, and Ticket to Ride in a welcoming pet-friendly hub.',
                'estimated_cost' => 800,
                'price_range' => 2,
                'rating' => 4.6,
                'review_count' => 155,
                'opening_hours' => ['hours' => '11:00 AM - 1:00 AM Daily'],
                'tags' => ['board-games', 'craft-beer', 'pet-friendly', 'chill', 'socialize'],
                'facilities' => ['Huge Board Game Library', 'Pet Friendly', 'Free WiFi', 'Apple Cider on Tap'],
                'best_time_to_visit' => 'Saturday afternoon from 3:00 PM to 7:00 PM',
                'is_featured' => false,
                'is_verified' => true,
            ],
            [
                'name' => 'Kala Ghoda Art Precinct & Heritage Quarter',
                'slug' => 'kala-ghoda-art-precinct-fort',
                'category_id' => $categories['art-culture']->id,
                'subcategory' => 'Historic Art & Design District',
                'city' => 'Mumbai',
                'area' => 'Fort',
                'address' => 'Kala Ghoda, Fort, South Mumbai, Mumbai 400001',
                'latitude' => 18.9288,
                'longitude' => 72.8315,
                'cover_image' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=800&auto=format&fit=crop&q=80',
                'images' => [],
                'description' => 'The creative heart of historic Bombay. Victorian gothic architecture, the Jehangir Art Gallery, indie designer boutiques, quaint bookshops, and vintage Irani cafes all within walking distance.',
                'estimated_cost' => 250,
                'price_range' => 1,
                'rating' => 4.8,
                'review_count' => 320,
                'opening_hours' => ['open' => '10:00 AM - 8:00 PM Daily'],
                'tags' => ['art', 'galleries', 'heritage', 'walks', 'culture', 'photography'],
                'facilities' => ['Art Galleries', 'Heritage Buildings', 'Bookstores', 'Boutique Cafes'],
                'best_time_to_visit' => 'Saturday mornings around 10:30 AM',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Powai Lake Promenade & Breeze Sky Lounge',
                'slug' => 'powai-lake-promenade-powai',
                'category_id' => $categories['sunset-spots']->id,
                'subcategory' => 'Lakefront Boardwalk & Lounge',
                'city' => 'Mumbai',
                'area' => 'Powai',
                'address' => 'Central Avenue, Hiranandani Gardens, Powai, Mumbai 400076',
                'latitude' => 19.1206,
                'longitude' => 72.9056,
                'cover_image' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&auto=format&fit=crop&q=80',
                'images' => [],
                'description' => 'Peaceful lakefront boulevard surrounded by neoclassical architecture in Hiranandani. Relax by the water watching migratory birds, followed by rooftop Mediterranean tapas with lake vistas at Breeze.',
                'estimated_cost' => 600,
                'price_range' => 2,
                'rating' => 4.5,
                'review_count' => 110,
                'opening_hours' => ['hours' => '6:00 AM - 11:30 PM'],
                'tags' => ['lake', 'walk', 'chill', 'sunset', 'powai', 'date vibes'],
                'facilities' => ['Lakefront Walkway', 'Jogging Track', 'Rooftop Dining Nearby', 'Street Cafes'],
                'best_time_to_visit' => 'Sunset (5:30 PM) onwards',
                'is_featured' => false,
                'is_verified' => true,
            ],
        ];

        $places = [];
        foreach ($placesData as $p) {
            $p['created_by'] = $admin->id;
            $places[] = Place::create($p);
        }

        // 4. Create Events (Real upcoming Mumbai experiences)
        $eventsData = [
            [
                'name' => 'Mumbai Sunset Coastal Cycling Tour',
                'slug' => 'mumbai-sunset-coastal-cycling',
                'category_id' => $categories['sports-fitness']->id,
                'organizer_name' => 'Midnight & Twilight Riders Club',
                'organizer_verified' => true,
                'venue_name' => 'Gateway of India Promenade',
                'address' => 'Apollo Bunder, Colaba, Mumbai 400001',
                'city' => 'Mumbai',
                'area' => 'Colaba',
                'latitude' => 18.9220,
                'longitude' => 72.8347,
                'start_datetime' => Carbon::tomorrow()->setTime(17, 30),
                'end_datetime' => Carbon::tomorrow()->setTime(20, 30),
                'ticket_price' => 499,
                'is_free' => false,
                'booking_url' => 'https://letsgo.app/events/cycling-mumbai',
                'cover_image' => 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=800&auto=format&fit=crop&q=80',
                'max_attendees' => 25,
                'current_attendees' => 19,
                'tags' => ['cycling', 'sunset', 'colaba', 'fitness', 'sea breeze', 'social'],
                'status' => 'published',
                'is_featured' => true,
                'description' => 'Ride high-grade geared bicycles along empty South Mumbai coastal boulevards, from Gateway of India through vintage Colaba bylanes to Marine Drive for golden hour. Includes safety helmet, geared bike, refreshments, and guide.',
            ],
            [
                'name' => 'Bandra Street Art & Heritage Exploration Walk',
                'slug' => 'bandra-street-art-heritage-walk',
                'category_id' => $categories['art-culture']->id,
                'organizer_name' => 'Bombay Walkers Collective',
                'organizer_verified' => true,
                'venue_name' => 'Ranwar Village Square',
                'address' => 'Chapel Road & Waroda Road, Ranwar, Bandra West, Mumbai 400050',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'latitude' => 19.0560,
                'longitude' => 72.8300,
                'start_datetime' => Carbon::now()->next(Carbon::SATURDAY)->setTime(16, 0),
                'end_datetime' => Carbon::now()->next(Carbon::SATURDAY)->setTime(18, 30),
                'ticket_price' => 350,
                'is_free' => false,
                'booking_url' => 'https://letsgo.app/events/bandra-art-walk',
                'cover_image' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=800&auto=format&fit=crop&q=80',
                'max_attendees' => 20,
                'current_attendees' => 14,
                'tags' => ['art', 'bandra', 'photography', 'culture', 'heritage', 'walk'],
                'status' => 'published',
                'is_featured' => true,
                'description' => 'Discover the story behind iconic murals, Portuguese architecture, Bollywood street portraits, and secret heritage passages in Ranwar & Chimbai villages, ending with freshly brewed filter coffee.',
            ],
            [
                'name' => 'Underground Indie Standup Comedy Show',
                'slug' => 'underground-indie-standup-comedy',
                'category_id' => $categories['comedy']->id,
                'organizer_name' => 'The Habitat Comedy Collective',
                'organizer_verified' => true,
                'venue_name' => 'The Habitat - Khar',
                'address' => '1st Floor, Hotel Unicontinental, 3rd Road, Khar West, Mumbai 400052',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'latitude' => 19.0712,
                'longitude' => 72.8365,
                'start_datetime' => Carbon::now()->next(Carbon::SUNDAY)->setTime(20, 0),
                'end_datetime' => Carbon::now()->next(Carbon::SUNDAY)->setTime(22, 0),
                'ticket_price' => 399,
                'is_free' => false,
                'booking_url' => 'https://letsgo.app/events/habitat-comedy',
                'cover_image' => 'https://images.unsplash.com/photo-1514306191717-452ec28c7814?w=800&auto=format&fit=crop&q=80',
                'max_attendees' => 60,
                'current_attendees' => 48,
                'tags' => ['comedy', 'standup', 'humor', 'nightlife', 'weekend fun'],
                'status' => 'published',
                'is_featured' => true,
                'description' => 'A curated lineup of 5 hilarious Mumbai stand-up comics testing new material and crowd interactions. Expect raw, witty, relatable urban observations and non-stop laughter.',
            ],
            [
                'name' => 'Handmade Wheel Pottery & Terracotta Workshop',
                'slug' => 'handmade-pottery-workshop-khar',
                'category_id' => $categories['workshops']->id,
                'organizer_name' => 'The Clay Studio & Arts',
                'organizer_verified' => true,
                'venue_name' => 'The Clay Room',
                'address' => 'Plot 44, 14th Road, Khar West, Mumbai 400052',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'latitude' => 19.0680,
                'longitude' => 72.8330,
                'start_datetime' => Carbon::now()->next(Carbon::SATURDAY)->setTime(11, 0),
                'end_datetime' => Carbon::now()->next(Carbon::SATURDAY)->setTime(13, 30),
                'ticket_price' => 850,
                'is_free' => false,
                'booking_url' => 'https://letsgo.app/events/clay-workshop',
                'cover_image' => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=800&auto=format&fit=crop&q=80',
                'max_attendees' => 12,
                'current_attendees' => 8,
                'tags' => ['pottery', 'craft', 'workshop', 'creative', 'art'],
                'status' => 'published',
                'is_featured' => false,
                'description' => 'Get your hands dirty with clay! Learn wheel throwing basics, hand-building pinching techniques, and glaze preparation. Take home your own handcrafted ceramic mug or bowl.',
            ],
            [
                'name' => 'Sunset Acoustic Sessions & Stargazing by the Bay',
                'slug' => 'sunset-acoustic-sessions-bay',
                'category_id' => $categories['live-music']->id,
                'organizer_name' => 'Unplugged Mumbai Gigs',
                'organizer_verified' => true,
                'venue_name' => 'Versova Rock Beach Promenade',
                'address' => 'Picnic Point, Versova Village, Andheri West, Mumbai 400061',
                'city' => 'Mumbai',
                'area' => 'Versova',
                'latitude' => 19.1350,
                'longitude' => 72.8120,
                'start_datetime' => Carbon::now()->setTime(18, 0),
                'end_datetime' => Carbon::now()->setTime(21, 0),
                'ticket_price' => 0,
                'is_free' => true,
                'booking_url' => null,
                'cover_image' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800&auto=format&fit=crop&q=80',
                'max_attendees' => 40,
                'current_attendees' => 31,
                'tags' => ['free', 'live music', 'acoustic', 'sunset', 'beach', 'chill'],
                'status' => 'published',
                'is_featured' => true,
                'description' => 'A free community acoustic gathering on the rocky beach. Local indie artists playing folk, acoustic Hindi indie, and soulful covers while watching the sunset over the Arabian Sea.',
            ],
        ];

        foreach ($eventsData as $ev) {
            $ev['created_by'] = $admin->id;
            Event::create($ev);
        }

        // 5. Create Social Plans ("Let'sGo Together" Outings)
        $plansData = [
            [
                'title' => 'Golden Hour Walk & Irani Chai at Marine Drive',
                'slug' => 'golden-hour-walk-marine-drive',
                'category_id' => $categories['sunset-spots']->id,
                'host_id' => $aarav->id,
                'date' => Carbon::tomorrow()->toDateString(),
                'start_time' => '05:30 PM',
                'end_time' => '08:00 PM',
                'venue_name' => 'Opposite Pizza By The Bay / Marine Drive Promenade',
                'address' => 'Marine Drive, Churchgate, Mumbai 400020',
                'city' => 'Mumbai',
                'area' => 'Colaba',
                'latitude' => 18.9320,
                'longitude' => 72.8230,
                'estimated_budget' => 200,
                'min_participants' => 3,
                'max_participants' => 8,
                'current_participants' => 4,
                'is_public' => true,
                'requires_approval' => true,
                'status' => 'active',
                'cover_image' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=800&auto=format&fit=crop&q=80',
                'safety_notes' => 'We meet directly in front of Pizza by the Bay promenade. Always stay in public view. Please be on time at 5:30 sharp.',
                'tags' => ['Sunset', 'Chai', 'Marine Drive', 'Photography', 'Chill'],
                'description' => 'Looking to unwind after a hectic work week? Let\'s meet by the promenade to catch the sunset breeze, chat about city life and architecture, and then grab hot Irani chai & bun maska nearby.',
                'itinerary' => [
                    ['time' => '05:30 PM', 'activity' => 'Meetup at Pizza by the Bay Promenade', 'cost' => 0],
                    ['time' => '06:15 PM', 'activity' => 'Golden Hour Sunset & Photography', 'cost' => 0],
                    ['time' => '07:15 PM', 'activity' => 'Irani Bun Maska & Chai at Stadium Tea Stall', 'cost' => 150],
                ],
            ],
            [
                'title' => 'Bandra Hidden Cafes & Book Swap Hangout',
                'slug' => 'bandra-hidden-cafes-book-swap',
                'category_id' => $categories['cafes']->id,
                'host_id' => $riya->id,
                'date' => Carbon::now()->next(Carbon::SATURDAY)->toDateString(),
                'start_time' => '10:30 AM',
                'end_time' => '01:30 PM',
                'venue_name' => 'Subko Coffee Courtyard',
                'address' => 'Chapel Road, Ranwar, Bandra West, Mumbai 400050',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'latitude' => 19.0556,
                'longitude' => 72.8296,
                'estimated_budget' => 450,
                'min_participants' => 2,
                'max_participants' => 6,
                'current_participants' => 3,
                'is_public' => true,
                'requires_approval' => false,
                'status' => 'active',
                'cover_image' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800&auto=format&fit=crop&q=80',
                'safety_notes' => 'Meet in the open courtyard of the cafe. Feel free to bring any 1-2 books you loved recently to exchange!',
                'tags' => ['Books', 'Specialty Coffee', 'Bandra', 'Brunch', 'Conversations'],
                'description' => 'Calling all fellow bookworms and coffee lovers! Bring a book you\'d like to recommend or swap. We\'ll sip delicious pourovers, share favorite reads, and explore the quaint Ranwar lanes.',
                'itinerary' => [
                    ['time' => '10:30 AM', 'activity' => 'Coffee & pastry order at Subko', 'cost' => 350],
                    ['time' => '11:15 AM', 'activity' => 'Book discussions & swaps', 'cost' => 0],
                    ['time' => '12:45 PM', 'activity' => 'Short stroll through Ranwar street art', 'cost' => 0],
                ],
            ],
            [
                'title' => 'Sunday Morning Kanheri Caves Trail & Bird Watching',
                'slug' => 'sunday-morning-kanheri-trail',
                'category_id' => $categories['trekking-nature']->id,
                'host_id' => $dev->id,
                'date' => Carbon::now()->next(Carbon::SUNDAY)->toDateString(),
                'start_time' => '07:00 AM',
                'end_time' => '11:30 AM',
                'venue_name' => 'SGNP Main Entry Gate (Borivali)',
                'address' => 'Western Express Hwy, Borivali East, Mumbai 400066',
                'city' => 'Mumbai',
                'area' => 'Andheri',
                'latitude' => 19.2288,
                'longitude' => 72.9182,
                'estimated_budget' => 250,
                'min_participants' => 4,
                'max_participants' => 12,
                'current_participants' => 7,
                'is_public' => true,
                'requires_approval' => true,
                'status' => 'active',
                'cover_image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?w=800&auto=format&fit=crop&q=80',
                'safety_notes' => 'Carry at least 1.5L water, good walking shoes, and avoid plastic packaging. We will walk as a single cohesive group.',
                'tags' => ['Nature', 'Trek', 'National Park', 'Morning', 'Fresh Air'],
                'description' => 'Escape the concrete jungle! We\'ll take the shaded 5km trail up to the ancient basalt Kanheri Caves, enjoy mountain mist, spot spotted deer, and breathe fresh morning air together.',
                'itinerary' => [
                    ['time' => '07:00 AM', 'activity' => 'Regroup at SGNP gate & ticket entry', 'cost' => 85],
                    ['time' => '07:30 AM', 'activity' => 'Brisk walk/cycle towards Kanheri foothills', 'cost' => 50],
                    ['time' => '09:00 AM', 'activity' => 'Explore Cave 3 & panoramic viewpoint', 'cost' => 0],
                    ['time' => '10:30 AM', 'activity' => 'Descent & breakfast stalls', 'cost' => 100],
                ],
            ],
            [
                'title' => 'Settlers of Catan & Craft Cider Night in Khar',
                'slug' => 'catan-and-cider-night-khar',
                'category_id' => $categories['board-games']->id,
                'host_id' => $riya->id,
                'date' => Carbon::now()->addDays(3)->toDateString(),
                'start_time' => '07:30 PM',
                'end_time' => '10:30 PM',
                'venue_name' => 'Doolally Taproom',
                'address' => '3rd Road, Khar West, Mumbai 400052',
                'city' => 'Mumbai',
                'area' => 'Bandra',
                'latitude' => 19.0700,
                'longitude' => 72.8360,
                'estimated_budget' => 700,
                'min_participants' => 4,
                'max_participants' => 6,
                'current_participants' => 4,
                'is_public' => true,
                'requires_approval' => false,
                'status' => 'full',
                'cover_image' => 'https://images.unsplash.com/photo-1610890716171-6b1bb98ffd09?w=800&auto=format&fit=crop&q=80',
                'safety_notes' => 'Held inside the taproom. Beginners welcome! Rules will be explained before starting.',
                'tags' => ['Board Games', 'Catan', 'Social', 'Cider', 'Evening'],
                'description' => 'Whether you are a seasoned trading master or never played Catan before, come join our friendly table! We\'ll pair intense sheep-for-wheat trades with crisp apple ciders.',
                'itinerary' => [
                    ['time' => '07:30 PM', 'activity' => 'Table setup & welcome drinks', 'cost' => 350],
                    ['time' => '08:00 PM', 'activity' => 'Game 1 kick-off', 'cost' => 0],
                    ['time' => '09:30 PM', 'activity' => 'Snacks & rapid second round', 'cost' => 350],
                ],
            ],
        ];

        foreach ($plansData as $pl) {
            $createdPlan = Plan::create($pl);

            // Host is always approved participant
            PlanParticipant::create([
                'plan_id' => $createdPlan->id,
                'user_id' => $createdPlan->host_id,
                'status' => 'approved',
                'role' => 'host',
                'note' => 'Plan host and initiator.',
            ]);

            // Add sample participants
            if ($createdPlan->id === 1) {
                // Marine Drive walk
                PlanParticipant::create(['plan_id' => $createdPlan->id, 'user_id' => $riya->id, 'status' => 'approved', 'role' => 'member', 'note' => 'I love Marine drive sunsets! Count me in.']);
                PlanParticipant::create(['plan_id' => $createdPlan->id, 'user_id' => $ananya->id, 'status' => 'approved', 'role' => 'member', 'note' => 'Would love to join for the chai!']);
                PlanParticipant::create(['plan_id' => $createdPlan->id, 'user_id' => $dev->id, 'status' => 'pending', 'role' => 'member', 'note' => 'Hey Aarav! Can I tag along?']);
            } elseif ($createdPlan->id === 2) {
                PlanParticipant::create(['plan_id' => $createdPlan->id, 'user_id' => $aarav->id, 'status' => 'approved', 'role' => 'member', 'note' => 'Bringing a Murakami novel!']);
                PlanParticipant::create(['plan_id' => $createdPlan->id, 'user_id' => $ananya->id, 'status' => 'approved', 'role' => 'member', 'note' => 'Can\'t wait for Subko coffee.']);
            }
        }

        // 6. Create Reviews
        Review::create([
            'user_id' => $aarav->id,
            'reviewable_type' => 'place',
            'reviewable_id' => 1, // Subko
            'rating' => 5,
            'comment' => 'The pour-over here is genuinely world-class. The Ranwar village heritage vibe gives it so much character. Perfect spot to read on a weekday morning.',
        ]);

        Review::create([
            'user_id' => $riya->id,
            'reviewable_type' => 'place',
            'reviewable_id' => 2, // Prithvi Cafe
            'rating' => 5,
            'comment' => 'Irreplaceable Bombay magic. Sitting under the trees with a hot kullad chai while theatre artists rehearse is an emotion every Mumbaikar cherishes.',
        ]);

        Review::create([
            'user_id' => $dev->id,
            'reviewable_type' => 'place',
            'reviewable_id' => 6, // SGNP
            'rating' => 5,
            'comment' => 'Best green escape from the city noise. Renting a cycle at 7:30 AM and pedaling up to Kanheri caves is the best way to spend a Sunday morning.',
        ]);

        // 7. Create User Collections
        $c1 = Collection::create([
            'user_id' => $aarav->id,
            'title' => 'My Favorite South Bombay Sunset Points',
            'slug' => 'south-bombay-sunset-points',
            'description' => 'The best sea-breeze perches along the coast.',
            'is_public' => true,
        ]);

        CollectionItem::create(['collection_id' => $c1->id, 'item_type' => 'place', 'item_id' => 4]); // Marine drive
        CollectionItem::create(['collection_id' => $c1->id, 'item_type' => 'place', 'item_id' => 5]); // Bandra fort

        $c2 = Collection::create([
            'user_id' => $riya->id,
            'title' => 'Artisanal Cafes with Character',
            'slug' => 'artisanal-cafes-with-character',
            'description' => 'Unconventional coffee spaces with incredible ambience.',
            'is_public' => true,
        ]);

        CollectionItem::create(['collection_id' => $c2->id, 'item_type' => 'place', 'item_id' => 1]); // Subko
        CollectionItem::create(['collection_id' => $c2->id, 'item_type' => 'place', 'item_id' => 2]); // Prithvi

        // 8. Create Notifications
        Notification::create([
            'user_id' => $aarav->id,
            'type' => 'join_request',
            'title' => 'New join request from Dev Patel',
            'message' => 'Dev Patel requested to join "Golden Hour Walk & Irani Chai at Marine Drive".',
            'action_url' => '/plans/1',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $riya->id,
            'type' => 'participant_joined',
            'title' => 'Aarav joined your plan!',
            'message' => 'Aarav joined "Bandra Hidden Cafes & Book Swap Hangout".',
            'action_url' => '/plans/2',
            'is_read' => true,
        ]);

        // 9. Sample Report for Admin Moderation
        Report::create([
            'reporter_id' => $riya->id,
            'reportable_type' => 'place',
            'reportable_id' => 3,
            'reason' => 'Timing update required',
            'details' => 'The rooftop timings changed from 5:00 PM to 5:30 PM on Sundays.',
            'status' => 'pending',
            'admin_notes' => 'Verify with venue website before publishing update.',
        ]);
    }
}
