<?php

namespace Database\Seeders;

use App\Models\CampusArea;
use App\Models\Species;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TreeReferenceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['FOR', 'College of Forestry'], ['ADMIN', 'Administration Area'], ['AGRI', 'Agriculture Area'],
            ['ENG', 'Engineering Area'], ['OVAL', 'NVSU Oval'], ['STUDENT', 'Student Center'],
            ['LIVESTOCK', 'Livestock Area'], ['ENTRANCE', 'Main Entrance'], ['OPEN', 'Open Field'],
        ] as [$code, $name]) {
            CampusArea::updateOrCreate(['code' => $code], ['name' => $name, 'slug' => Str::slug($name), 'is_active' => true]);
        }

        foreach ($this->speciesDetails() as $scientific => $details) {
            Species::updateOrCreate(['scientific_name' => $scientific], $details);
        }
    }

    /**
     * Reference and trivia content for every seeded species.
     *
     * traditional_name is left out where no distinct older term is established.
     * The name elders use for a tree is local knowledge that belongs to the
     * forestry staff, not something to be guessed at here.
     *
     * @return array<string, array<string, bool|string>>
     */
    private function speciesDetails(): array
    {
        return [
            'Pterocarpus indicus' => [
                'common_name' => 'Narra',
                'family_name' => 'Fabaceae',
                'conservation_status' => 'least_concern',
                'is_active' => true,
                'local_name' => 'Narra',
                'traditional_name' => 'Asana',
                'classification' => 'Hardwood',
                'origin' => 'Native to the Philippines and Southeast Asia',
                'typical_lifespan' => 'More than 100 years',
                'description' => 'The Philippine national tree, valued for its durable reddish hardwood and broad, shading canopy. It sheds its leaves briefly before flowering, then covers the ground with yellow blossoms after the first heavy rains.',
                'educational_value' => 'A living example of how a legume feeds the soil it grows in, and a reference point for lessons on Philippine hardwoods and conservation.',
                'wildlife_supported' => 'Sunbirds and orioles feed and shelter in the canopy, bees work the yellow flowers in large numbers, and fruit bats pass through at night.',
                'environmental_benefits' => 'As a legume it returns nitrogen to the soil and enriches the ground around it. The wide canopy cools the walkways below, the roots hold soil against erosion on sloping ground, and the dense foliage filters dust and noise.',
            ],
            'Acacia mangium' => [
                'common_name' => 'Acacia',
                'family_name' => 'Fabaceae',
                'conservation_status' => 'least_concern',
                'is_active' => true,
                'classification' => 'Fast-growing hardwood',
                'origin' => 'Native to northern Australia, Papua New Guinea and eastern Indonesia. Widely planted in the Philippines for reforestation.',
                'typical_lifespan' => 'Around 30 to 50 years',
                'description' => 'A fast-growing legume introduced for reforestation and timber. What look like its leaves are flattened leaf stalks called phyllodes, which is why the crown stays green through dry spells.',
                'educational_value' => 'Useful for discussing why fast-growing introduced species are chosen to rehabilitate bare land, and the trade-offs that come with them.',
                'wildlife_supported' => 'Bees forage heavily on the cream-coloured flower spikes, and birds take the seeds from the coiled pods. The dense crown gives cover to small birds.',
                'environmental_benefits' => 'Fixes nitrogen and rebuilds thin or degraded soil quickly. Provides shade within a few years of planting and serves as a windbreak along open ground.',
            ],
            'Swietenia macrophylla' => [
                'common_name' => 'Mahogany',
                'family_name' => 'Meliaceae',
                'conservation_status' => 'vulnerable',
                'is_active' => true,
                'classification' => 'Hardwood',
                'origin' => 'Native to Central and South America. Introduced to the Philippines and widely planted.',
                'typical_lifespan' => 'More than 100 years',
                'description' => 'A tall timber tree with a straight trunk and large woody fruit capsules that split open while still on the branch, releasing winged seeds that spin as they fall.',
                'educational_value' => 'A useful case study in reforestation choices: prized for timber, yet it supports fewer native animals and insects than a native tree of the same size.',
                'wildlife_supported' => 'Supports noticeably less wildlife than native hardwoods. Birds perch and nest in the upper branches, but few native insects feed on its leaves.',
                'environmental_benefits' => 'Gives deep shade and holds soil on slopes. Its heavy shade and slow-rotting leaf litter suppress undergrowth, so native plants struggle beneath a dense stand.',
            ],
            'Annona muricata' => [
                'common_name' => 'Guyabano',
                'family_name' => 'Annonaceae',
                'conservation_status' => 'least_concern',
                'is_active' => true,
                'local_name' => 'Guyabano',
                'classification' => 'Fruit tree',
                'origin' => 'Native to tropical America. Long naturalised in the Philippines.',
                'typical_lifespan' => 'Around 20 to 30 years',
                'description' => 'A small fruit tree with glossy leaves and large green spiny fruit that grows straight from the trunk and older branches as often as from the twigs.',
                'educational_value' => 'Shows how a small fruit tree earns its place on campus through food and shade rather than timber, and how its leaves feature in traditional household remedies.',
                'wildlife_supported' => 'Beetles rather than bees pollinate the thick cream flowers. Fruit bats and birds feed on ripe fruit left on the tree.',
                'environmental_benefits' => 'Provides fruit and light shade in a small footprint, which suits planting near buildings and walkways where a large canopy would not fit.',
            ],
            'Pithecellobium dulce' => [
                'common_name' => 'Camachile',
                'family_name' => 'Fabaceae',
                'conservation_status' => 'least_concern',
                'is_active' => true,
                'local_name' => 'Kamatsile',
                'classification' => 'Legume',
                'origin' => 'Native to Mexico and Central America. Brought to the Philippines during the galleon trade and now naturalised.',
                'typical_lifespan' => 'Around 50 years',
                'description' => 'A thorny, drought-hardy legume with coiled pods that open to show pink or white pulp around black seeds. It holds its leaves through the dry season when many trees nearby are bare.',
                'educational_value' => 'An example of a species introduced centuries ago that has become part of everyday Philippine life, down to children eating the pods.',
                'wildlife_supported' => 'Birds and fruit bats take the ripe pods, bees work the pale flower heads, and small birds nest among the thorny branches where larger animals cannot reach.',
                'environmental_benefits' => 'Fixes nitrogen and tolerates poor, dry soil. Often grown as a living fence, and the roots bind loose ground along paths and boundaries.',
            ],
            'Mangifera indica' => [
                'common_name' => 'Manggahan',
                'family_name' => 'Anacardiaceae',
                'conservation_status' => 'data_deficient',
                'is_active' => true,
                'local_name' => 'Mangga',
                'classification' => 'Fruit tree',
                'origin' => 'Native to South Asia. Grown in the Philippines for centuries.',
                'typical_lifespan' => 'More than 100 years',
                'description' => 'A long-lived evergreen with a dense rounded crown. New leaves flush copper-red before turning green, and the tree carries sprays of small flowers well before any fruit shows.',
                'educational_value' => 'A familiar tree for teaching flowering and fruiting cycles, since the same tree can be observed through every stage within one school year.',
                'wildlife_supported' => 'Fruit bats feed at night and orioles and parakeets take ripening fruit by day. Flies and bees pollinate the flower sprays, and the dense crown is a favoured roost.',
                'environmental_benefits' => 'The evergreen canopy gives deep year-round shade and acts as a windbreak. Fruit feeds both people and wildlife without the tree needing replacement for decades.',
            ],
            'Plumeria rubra' => [
                'common_name' => 'Kalachuchi',
                'family_name' => 'Apocynaceae',
                'conservation_status' => 'least_concern',
                'is_active' => true,
                'local_name' => 'Kalatsutsi',
                'classification' => 'Ornamental',
                'origin' => 'Native to Central America. Introduced to the Philippines and widely planted.',
                'typical_lifespan' => 'Around 50 years',
                'description' => 'A small ornamental tree with thick, blunt branches and fragrant five-petalled flowers. It drops its leaves in the dry season and often flowers on bare branches.',
                'educational_value' => 'Its flowers are a striking lesson in deception: they are strongly scented but hold no nectar, so the moths that pollinate them get nothing in return.',
                'wildlife_supported' => 'Hawk moths pollinate the flowers after dark, drawn by scent alone. Few other animals feed on it, as the milky sap deters most insects.',
                'environmental_benefits' => 'Tolerates heat and drought with little care and gives light shade in small spaces. Note that the milky sap irritates skin and eyes, so plantings near children need thought.',
            ],
            'Terminalia catappa' => [
                'common_name' => 'Talisay',
                'family_name' => 'Combretaceae',
                'conservation_status' => 'least_concern',
                'is_active' => true,
                'local_name' => 'Talisay',
                'classification' => 'Native shade tree',
                'origin' => 'Native to Southeast Asia and the Pacific, including the Philippines',
                'typical_lifespan' => 'Around 80 years',
                'description' => 'A native shade tree whose branches grow in distinct horizontal tiers, giving it a layered, pagoda-like shape. Its large leaves turn red and gold before falling, twice a year.',
                'educational_value' => 'The tiered branching makes it one of the easiest trees to identify from a distance, and a clear illustration of how a crown shape captures as much light as possible.',
                'wildlife_supported' => 'Fruit bats carry the almond-like seeds away from the parent tree, and birds nest in the sheltered gaps between the branch tiers.',
                'environmental_benefits' => 'The tiered canopy casts wide, even shade over open ground. It tolerates salt and coastal wind, and the heavy seasonal leaf fall returns steady litter to the soil.',
            ],
        ];
    }
}
