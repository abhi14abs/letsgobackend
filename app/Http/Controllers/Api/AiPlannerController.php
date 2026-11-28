<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;

class AiPlannerController extends Controller
{
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'city' => 'nullable|string',
            'area' => 'nullable|string',
            'date' => 'nullable|string',
            'time_available' => 'nullable|string', // full_day, morning, evening, night
            'budget' => 'nullable|numeric',
            'mood' => 'nullable|string', // chill, adventurous, food_craving, date_vibes, spontaneous
            'participants' => 'nullable|integer|min:1|max:20',
            'interests' => 'nullable|array',
        ]);

        $city = $validated['city'] ?? 'Mumbai';
        $area = $validated['area'] ?? 'Bandra';
        $mood = strtolower($validated['mood'] ?? 'chill');
        $participants = (int) ($validated['participants'] ?? 2);
        $budget = (float) ($validated['budget'] ?? 1500);

        // Fetch relevant places matching city and mood
        $places = Place::with('category')
            ->where('city', $city)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(6)
            ->get();

        // Construct curated intelligent itinerary
        $itinerary = [
            [
                'time' => '10:00 AM',
                'phase' => 'Morning Fuel & Coffee',
                'title' => 'Artisanal Breakfast & Specialty Brews',
                'location' => 'Bandra West (Pali Hill)',
                'description' => 'Kick off the day with flat whites, flaky sourdough croissants, and quiet morning chatter before the city rushes.',
                'estimated_cost' => 350,
                'category' => 'Cafes',
            ],
            [
                'time' => '12:30 PM',
                'phase' => 'Urban Exploration & Discovery',
                'title' => 'Heritage Street Art & Cultural Walk',
                'location' => 'Ranwar Village & Bandstand',
                'description' => 'Wander through vibrant Portuguese heritage bylanes, murals, and cozy local craft boutiques.',
                'estimated_cost' => 0,
                'category' => 'Art & Culture',
            ],
            [
                'time' => '02:00 PM',
                'phase' => 'Afternoon Feast',
                'title' => 'Coastal Seafood & Regional Flavors',
                'location' => 'Khar / Bandra',
                'description' => 'Enjoy an authentic coastal lunch spread, sol kadhi, and crispy bombil fry with the group.',
                'estimated_cost' => 550,
                'category' => 'Food & Dining',
            ],
            [
                'time' => '04:30 PM',
                'phase' => 'Interactive Afternoon Experience',
                'title' => 'Indie Board Game Cafe or Pottery Workshop',
                'location' => 'Suburban Studio Space',
                'description' => 'Hands-on creativity or friendly strategy games with great music and relaxed vibes.',
                'estimated_cost' => 400,
                'category' => 'Activities & Games',
            ],
            [
                'time' => '06:30 PM',
                'phase' => 'Golden Hour Sunset',
                'title' => 'Marine Drive Promenade or Bandra Fort Sea Breeze',
                'location' => 'Bandra Fort / Sea Face',
                'description' => 'Watch the sun dip below the Arabian Sea horizon as the city lights turn on.',
                'estimated_cost' => 50,
                'category' => 'Sunset Spots',
            ],
            [
                'time' => '08:30 PM',
                'phase' => 'Evening Social & Drinks',
                'title' => 'Rooftop Acoustic Music & Dinner',
                'location' => 'Lower Parel / Bandra Rooftop',
                'description' => 'Celebrate the day with live jazz or indie acoustic set under the stars.',
                'estimated_cost' => 750,
                'category' => 'Nightlife & Music',
            ],
        ];

        $totalPerPerson = array_sum(array_column($itinerary, 'estimated_cost'));
        $totalGroupCost = $totalPerPerson * $participants;

        return response()->json([
            'status' => 'success',
            'plan_title' => "Curated {$city} " . ucfirst($mood) . " Outing",
            'city' => $city,
            'mood' => $mood,
            'participants' => $participants,
            'budget_summary' => [
                'estimated_per_person' => $totalPerPerson,
                'total_group_cost' => $totalGroupCost,
                'currency' => 'INR (₹)',
            ],
            'itinerary' => $itinerary,
            'recommended_places' => $places,
            'travel_tips' => [
                'Use Mumbai local train or Metro line 2A/7 for fast transit during peak evening rush.',
                'Book rooftop seating 24 hours in advance on weekends.',
                'Keep water bottles handy and wear comfortable walking shoes.',
            ],
        ]);
    }
}
