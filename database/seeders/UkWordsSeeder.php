<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Word;
use Illuminate\Database\Seeder;

class UkWordsSeeder extends Seeder
{
    /**
     * Carga un lote ampliado de palabras y expresiones del inglés británico (en-GB).
     */
    public function run(): void
    {
        $ukCategory = Category::query()->firstOrCreate(
            ['slug' => 'english-gb'],
            [
                'name' => 'Inglés del Reino Unido',
                'type' => 'dialect',
                'icon' => '🇬🇧',
            ]
        );

        $words = [
            [
                'term_en' => 'Loo',
                'translation_es' => 'Baño (informal)',
                'phonetic' => '/luː/',
                'cefr_level' => 'A2',
                'example_en' => 'Excuse me, I\'m just going to pop to the loo.',
                'example_es' => 'Disculpá, voy un segundito al baño.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Restroom / Bathroom',
                    'fun_fact' => 'Es la forma más común y educada en charlas cotidianas en Reino Unido.',
                ],
            ],
            [
                'term_en' => 'Flat',
                'translation_es' => 'Departamento',
                'phonetic' => '/flæt/',
                'cefr_level' => 'A1',
                'example_en' => 'She rents a cosy two-bedroom flat in Manchester.',
                'example_es' => 'Alquila un departamento re acogedor de dos habitaciones en Manchester.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Apartment',
                    'fun_fact' => 'De ahí también sale "flatmate" (compañero/a de departamento), equivalente a "roommate".',
                ],
            ],
            [
                'term_en' => 'Lift',
                'translation_es' => 'Ascensor',
                'phonetic' => '/lɪft/',
                'cefr_level' => 'A1',
                'example_en' => 'The lift is out of order, so we\'ll have to take the stairs.',
                'example_es' => 'El ascensor no anda, así que vamos a tener que subir por escalera.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Elevator',
                    'fun_fact' => 'También significa "llevar en auto": "Can I give you a lift home?" (¿Te alcanzo a casa?).',
                ],
            ],
            [
                'term_en' => 'Tube',
                'translation_es' => 'Subte de Londres (Underground)',
                'phonetic' => '/tjuːb/',
                'cefr_level' => 'A2',
                'example_en' => 'Taking the Tube is the fastest way to cross London.',
                'example_es' => 'Tomarse el subte es la forma más rápida de cruzar Londres.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Subway',
                    'fun_fact' => 'Se le dice así por los túneles cilíndricos profundos del London Underground; "subway" en UK suele ser un paso peatonal subterráneo.',
                ],
            ],
            [
                'term_en' => 'Quid',
                'translation_es' => 'Libra esterlina (informal)',
                'phonetic' => '/kwɪd/',
                'cefr_level' => 'B1',
                'example_en' => 'That second-hand jacket only cost me twenty quid.',
                'example_es' => 'Esa campera usada me salió solo veinte libras.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Buck (para dólares)',
                    'fun_fact' => 'Nunca lleva "s" en plural: se dice "five quid" o "ten quid", jamás "quids".',
                ],
            ],
            [
                'term_en' => 'Mate',
                'translation_es' => 'Amigo / che / compañero',
                'phonetic' => '/meɪt/',
                'cefr_level' => 'A2',
                'example_en' => 'Alright, mate? Long time no see!',
                'example_es' => '¿Todo bien, che? ¡Hace mil que no nos vemos!',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Buddy / Dude',
                    'fun_fact' => 'Se usa tanto en Reino Unido como en Australia, y sirve con amigos o desconocidos buena onda.',
                ],
            ],
            [
                'term_en' => 'Bloke',
                'translation_es' => 'Tipo / chabón / hombre',
                'phonetic' => '/bləʊk/',
                'cefr_level' => 'B1',
                'example_en' => 'He\'s a really friendly bloke once you get to know him.',
                'example_es' => 'Es un tipo re macanudo una vez que lo conocés.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Guy',
                    'fun_fact' => 'Un clásico del inglés británico coloquial, totalmente neutro e informal.',
                ],
            ],
            [
                'term_en' => 'Dodgy',
                'translation_es' => 'Turbio / dudoso / trucho',
                'phonetic' => '/ˈdɒdʒi/',
                'cefr_level' => 'B2',
                'example_en' => 'That website looks a bit dodgy — I wouldn\'t enter my card details.',
                'example_es' => 'Ese sitio se ve medio turbio, yo no pondría los datos de la tarjeta.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'us_equivalent' => 'Sketchy / Shady',
                    'fun_fact' => 'Sirve para todo lo sospechoso o de mala calidad: comida en mal estado ("dodgy takeaway"), un barrio o un plan raro.',
                ],
            ],
            [
                'term_en' => 'Knackered',
                'translation_es' => 'Fusilado / muerto de cansancio',
                'phonetic' => '/ˈnækəd/',
                'cefr_level' => 'B2',
                'example_en' => 'I\'ve been walking around Edinburgh all day and I\'m completely knackered.',
                'example_es' => 'Estuve caminando por Edimburgo todo el día y estoy completamente fusilado.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'us_equivalent' => 'Exhausted / Beat',
                    'fun_fact' => 'La "k" inicial es muda, igual que en "knife" o "know". También se usa para objetos rotos o gastados.',
                ],
            ],
            [
                'term_en' => 'Chuffed',
                'translation_es' => 'Chocho / re contento',
                'phonetic' => '/tʃʌft/',
                'cefr_level' => 'B2',
                'example_en' => 'She was dead chuffed when she passed her driving test.',
                'example_es' => 'Quedó chocha cuando aprobó el examen de manejo.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'us_equivalent' => 'Thrilled / Really pleased',
                    'fun_fact' => 'A veces se intensifica como "chuffed to bits" (contentísimo/a).',
                ],
            ],
            [
                'term_en' => 'Faff',
                'translation_es' => 'Dar vueltas / perder tiempo con pavadas',
                'phonetic' => '/fæf/',
                'cefr_level' => 'C1',
                'example_en' => 'Stop faffing about or we\'re going to miss the train!',
                'example_es' => '¡Dejá de dar vueltas porque vamos a perder el tren!',
                'metadata' => [
                    'part_of_speech' => 'verb / noun',
                    'us_equivalent' => 'Mess around / Hassle',
                    'fun_fact' => 'Como sustantivo ("a right faff") describe un trámite molesto o innecesariamente complicado.',
                ],
            ],
            [
                'term_en' => 'Brolly',
                'translation_es' => 'Paraguas (informal)',
                'phonetic' => '/ˈbrɒli/',
                'cefr_level' => 'B1',
                'example_en' => 'Don\'t forget your brolly, it looks like it\'s about to pour.',
                'example_es' => 'No te olvides el paraguas, parece que está por diluviar.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Umbrella',
                    'fun_fact' => 'Diminutivo afectuoso de "umbrella", indispensable con el clima británico.',
                ],
            ],
            [
                'term_en' => 'Fortnight',
                'translation_es' => 'Quincena / dos semanas',
                'phonetic' => '/ˈfɔːtnaɪt/',
                'cefr_level' => 'B1',
                'example_en' => 'We\'re heading to Cornwall for a fortnight in August.',
                'example_es' => 'Nos vamos a Cornualles una quincena en agosto.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Two weeks',
                    'fun_fact' => 'Viene del inglés antiguo "fourteen nights" (catorce noches). Sigue siendo de uso cotidiano en UK.',
                ],
            ],
            [
                'term_en' => 'Rubbish',
                'translation_es' => 'Basura / pavada',
                'phonetic' => '/ˈrʌbɪʃ/',
                'cefr_level' => 'A2',
                'example_en' => 'Could you take the rubbish out before bed?',
                'example_es' => '¿Podés sacar la basura antes de acostarte?',
                'metadata' => [
                    'part_of_speech' => 'noun / adjective',
                    'us_equivalent' => 'Trash / Garbage / Nonsense',
                    'fun_fact' => 'También se usa como adjetivo para decir que algo es malísimo: "I\'m rubbish at singing" (Soy un desastre cantando).',
                ],
            ],
            [
                'term_en' => 'Takeaway',
                'translation_es' => 'Comida para llevar / delivery',
                'phonetic' => '/ˈteɪkəweɪ/',
                'cefr_level' => 'A2',
                'example_en' => 'I\'m too tired to cook — shall we order a curry takeaway?',
                'example_es' => 'Estoy muy cansado para cocinar, ¿pedimos comida india para llevar?',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'Takeout',
                    'fun_fact' => 'En EE. UU. "takeaway" suele significar la "conclusión clave" de una charla, pero en UK es casi siempre comida para llevar.',
                ],
            ],
            [
                'term_en' => 'Uni',
                'translation_es' => 'Facultad / universidad',
                'phonetic' => '/ˈjuːni/',
                'cefr_level' => 'A2',
                'example_en' => 'We met in our first year at uni in Bristol.',
                'example_es' => 'Nos conocimos en primer año de la facu en Bristol.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'us_equivalent' => 'College',
                    'fun_fact' => 'En Reino Unido "college" suele referirse a los últimos años previos a la universidad, no a la universidad en sí.',
                ],
            ],
            [
                'term_en' => 'Skint',
                'translation_es' => 'Seco / sin un mango',
                'phonetic' => '/skɪnt/',
                'cefr_level' => 'B2',
                'example_en' => 'I\'m completely skint until payday next Friday.',
                'example_es' => 'Estoy sin un mango hasta cobrar el viernes que viene.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'us_equivalent' => 'Broke',
                    'fun_fact' => 'Slang británico muy usado entre estudiantes y a fin de mes.',
                ],
            ],
            [
                'term_en' => 'Fancy',
                'translation_es' => 'Tener ganas de / pintar / gustar',
                'phonetic' => '/ˈfænsi/',
                'cefr_level' => 'B1',
                'example_en' => 'Do you fancy a cup of tea while we review this?',
                'example_es' => '¿Te pinta un té mientras revisamos esto?',
                'metadata' => [
                    'part_of_speech' => 'verb',
                    'us_equivalent' => 'Feel like / Have a crush on',
                    'fun_fact' => 'Con una persona ("I fancy him") significa "me gusta" en sentido romántico.',
                ],
            ],
            [
                'term_en' => 'Gobsmacked',
                'translation_es' => 'Boquiabierto / helado / atónito',
                'phonetic' => '/ˈɡɒbsmækt/',
                'cefr_level' => 'C1',
                'example_en' => 'I was utterly gobsmacked when they announced my name as the winner.',
                'example_es' => 'Quedé helado cuando anunciaron mi nombre como ganador.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'us_equivalent' => 'Flabbergasted / Blown away',
                    'fun_fact' => '"Gob" es slang británico para "boca": literalmente sería "como si te pegaran en la boca de la sorpresa".',
                ],
            ],
            [
                'term_en' => 'Sorted',
                'translation_es' => 'Resuelto / todo listo / arreglado',
                'phonetic' => '/ˈsɔːtɪd/',
                'cefr_level' => 'B1',
                'example_en' => 'The tickets and hotel are booked, so we\'re all sorted for the trip.',
                'example_es' => 'Los pasajes y el hotel ya están reservados, así que tenemos todo resuelto para el viaje.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'us_equivalent' => 'All set / Taken care of',
                    'fun_fact' => 'También se usa solo como exclamación ("Sorted!") equivalente a "¡Listo!" o "¡Hecho!".',
                ],
            ],
        ];

        foreach ($words as $wordData) {
            Word::query()->updateOrCreate(
                [
                    'category_id' => $ukCategory->id,
                    'term_en' => $wordData['term_en'],
                ],
                [
                    'translation_es' => $wordData['translation_es'],
                    'phonetic' => $wordData['phonetic'],
                    'cefr_level' => $wordData['cefr_level'],
                    'country_code' => 'GB',
                    'accent_code' => 'en-GB',
                    'example_en' => $wordData['example_en'],
                    'example_es' => $wordData['example_es'],
                    'metadata' => $wordData['metadata'],
                ]
            );
        }
    }
}
