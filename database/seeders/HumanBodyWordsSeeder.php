<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Word;
use Illuminate\Database\Seeder;

class HumanBodyWordsSeeder extends Seeder
{
    /**
     * Carga 50 palabras del tema "Cuerpo humano" (niveles A1 a C2).
     */
    public function run(): void
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'human-body'],
            [
                'name' => 'Cuerpo humano',
                'type' => 'topic',
                'icon' => '🧍',
            ]
        );

        $words = [
            // =========================================================================
            // NIVEL A1 (19 palabras — anatomía general esencial)
            // =========================================================================
            [
                'term_en' => 'Head',
                'translation_es' => 'Cabeza',
                'phonetic' => '/hed/',
                'cefr_level' => 'A1',
                'example_en' => 'Wear a hat to protect your head from the sun.',
                'example_es' => 'Usa un sombrero para proteger tu cabeza del sol.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'También se usa como verbo informal para decir "dirigirse a": "I\'m heading home".',
                ],
            ],
            [
                'term_en' => 'Eye',
                'translation_es' => 'Ojo',
                'phonetic' => '/aɪ/',
                'cefr_level' => 'A1',
                'example_en' => 'She has bright green eyes.',
                'example_es' => 'Ella tiene ojos verdes brillantes.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Se pronuncia exactamente igual que el pronombre "I" (yo): /aɪ/.',
                ],
            ],
            [
                'term_en' => 'Ear',
                'translation_es' => 'Oreja / oído',
                'phonetic' => '/ɪr/',
                'cefr_level' => 'A1',
                'example_en' => 'He whispered the secret into my ear.',
                'example_es' => 'Me susurró el secreto al oído.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La expresión "I\'m all ears" significa "soy todo oídos".',
                ],
            ],
            [
                'term_en' => 'Nose',
                'translation_es' => 'Nariz',
                'phonetic' => '/noʊz/',
                'cefr_level' => 'A1',
                'example_en' => 'My nose gets red when it is freezing outside.',
                'example_es' => 'Se me pone roja la nariz cuando hace muchísimo frío afuera.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés, "to be nosy" describe a una persona curiosa o entrometida.',
                ],
            ],
            [
                'term_en' => 'Mouth',
                'translation_es' => 'Boca',
                'phonetic' => '/maʊθ/',
                'cefr_level' => 'A1',
                'example_en' => 'Try not to talk with your mouth full.',
                'example_es' => 'Intenta no hablar con la boca llena.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Al pasar al plural "mouths", la terminación cambia de sonido /θ/ a /ðz/.',
                ],
            ],
            [
                'term_en' => 'Lip',
                'translation_es' => 'Labio',
                'phonetic' => '/lɪp/',
                'cefr_level' => 'A1',
                'example_en' => 'Use lip balm when the wind dries your lips.',
                'example_es' => 'Usa bálsamo labial cuando el viento te reseca los labios.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La frase "my lips are sealed" significa "no diré ni una palabra".',
                ],
            ],
            [
                'term_en' => 'Tooth',
                'translation_es' => 'Diente',
                'phonetic' => '/tuːθ/',
                'cefr_level' => 'A1',
                'example_en' => 'Remember to brush your teeth before going to bed.',
                'example_es' => 'Recuerda cepillarte los dientes antes de ir a dormir.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Tiene plural irregular: un "tooth" (diente), varios "teeth" (dientes).',
                ],
            ],
            [
                'term_en' => 'Neck',
                'translation_es' => 'Cuello',
                'phonetic' => '/nek/',
                'cefr_level' => 'A1',
                'example_en' => 'I slept awkwardly and woke up with a stiff neck.',
                'example_es' => 'Dormí en mala postura y me desperté con el cuello rígido.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'De aquí viene "necklace" (collar) y "necktie" (corbata).',
                ],
            ],
            [
                'term_en' => 'Shoulder',
                'translation_es' => 'Hombro',
                'phonetic' => '/ˈʃoʊldər/',
                'cefr_level' => 'A1',
                'example_en' => 'She carried a heavy backpack over one shoulder.',
                'example_es' => 'Llevaba una mochila pesada sobre un hombro.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En autopistas, "the shoulder" es la banquina o arcén al costado del camino.',
                ],
            ],
            [
                'term_en' => 'Arm',
                'translation_es' => 'Brazo',
                'phonetic' => '/ɑːrm/',
                'cefr_level' => 'A1',
                'example_en' => 'He broke his left arm playing soccer.',
                'example_es' => 'Se fracturó el brazo izquierdo jugando al fútbol.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés se distingue bien entre "arm" (brazo) y "hand" (mano), igual que en español.',
                ],
            ],
            [
                'term_en' => 'Hand',
                'translation_es' => 'Mano',
                'phonetic' => '/hænd/',
                'cefr_level' => 'A1',
                'example_en' => 'Could you give me a hand with these boxes?',
                'example_es' => '¿Podrías darme una mano con estas cajas?',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'También se usa para las agujas de un reloj ("hour hand", "minute hand").',
                ],
            ],
            [
                'term_en' => 'Finger',
                'translation_es' => 'Dedo (de la mano)',
                'phonetic' => '/ˈfɪŋɡər/',
                'cefr_level' => 'A1',
                'example_en' => 'Keep your fingers crossed for the interview!',
                'example_es' => '¡Cruza los dedos para la entrevista!',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Solo se usa para los dedos de la mano; los dedos del pie se llaman "toes".',
                ],
            ],
            [
                'term_en' => 'Back',
                'translation_es' => 'Espalda',
                'phonetic' => '/bæk/',
                'cefr_level' => 'A1',
                'example_en' => 'Sitting all day can hurt your lower back.',
                'example_es' => 'Estar sentado todo el día puede doler en la espalda baja.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La expresión "I\'ve got your back" significa "te respaldo" o "cuentas conmigo".',
                ],
            ],
            [
                'term_en' => 'Heart',
                'translation_es' => 'Corazón',
                'phonetic' => '/hɑːrt/',
                'cefr_level' => 'A1',
                'example_en' => 'My heart was beating fast before the presentation.',
                'example_es' => 'Mi corazón latía rápido antes de la presentación.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => '"To learn something by heart" significa aprender algo de memoria.',
                ],
            ],
            [
                'term_en' => 'Stomach',
                'translation_es' => 'Estómago',
                'phonetic' => '/ˈstʌmək/',
                'cefr_level' => 'A1',
                'example_en' => 'Never drink strong coffee on an empty stomach.',
                'example_es' => 'Nunca tomes café fuerte con el estómago vacío.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Aunque termina en "-ch", se pronuncia con sonido /k/ (/ˈstʌmək/).',
                ],
            ],
            [
                'term_en' => 'Leg',
                'translation_es' => 'Pierna',
                'phonetic' => '/leɡ/',
                'cefr_level' => 'A1',
                'example_en' => 'Let\'s stop and stretch our legs after driving for two hours.',
                'example_es' => 'Paremos a estirar las piernas después de manejar dos horas.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En teatro, "Break a leg!" es una forma tradicional de desear buena suerte.',
                ],
            ],
            [
                'term_en' => 'Knee',
                'translation_es' => 'Rodilla',
                'phonetic' => '/niː/',
                'cefr_level' => 'A1',
                'example_en' => 'He hurt his knee while running downhill.',
                'example_es' => 'Se lastimó la rodilla corriendo cuesta abajo.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La letra "k" inicial es muda, igual que en "knife" y "know".',
                ],
            ],
            [
                'term_en' => 'Foot',
                'translation_es' => 'Pie',
                'phonetic' => '/fʊt/',
                'cefr_level' => 'A1',
                'example_en' => 'I walked so much today that my feet are sore.',
                'example_es' => 'Caminé tanto hoy que me duelen los pies.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Tiene plural irregular: un "foot" (pie), dos "feet" (pies).',
                ],
            ],
            [
                'term_en' => 'Skin',
                'translation_es' => 'Piel',
                'phonetic' => '/skɪn/',
                'cefr_level' => 'A1',
                'example_en' => 'Drinking enough water helps keep your skin healthy.',
                'example_es' => 'Tomar suficiente agua ayuda a mantener tu piel saludable.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La piel es el órgano más grande del cuerpo humano y en inglés es incontable ("skin", no "a skin").',
                ],
            ],

            // =========================================================================
            // NIVEL A2 (15 palabras — partes cotidianas y detalles frecuentes)
            // =========================================================================
            [
                'term_en' => 'Forehead',
                'translation_es' => 'Frente',
                'phonetic' => '/ˈfɔːrhed/',
                'cefr_level' => 'A2',
                'example_en' => 'She touched his forehead to check if he had a fever.',
                'example_es' => 'Le tocó la frente para ver si tenía fiebre.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Literalmente une "fore" (delante) y "head" (cabeza).',
                ],
            ],
            [
                'term_en' => 'Eyebrow',
                'translation_es' => 'Ceja',
                'phonetic' => '/ˈaɪbraʊ/',
                'cefr_level' => 'A2',
                'example_en' => 'He raised an eyebrow when he heard the price.',
                'example_es' => 'Levantó una ceja cuando escuchó el precio.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => '"To raise eyebrows" es una expresión común que significa causar sorpresa o desconfianza.',
                ],
            ],
            [
                'term_en' => 'Cheek',
                'translation_es' => 'Mejilla',
                'phonetic' => '/tʃiːk/',
                'cefr_level' => 'A2',
                'example_en' => 'In Argentina, people greet each other with a kiss on the cheek.',
                'example_es' => 'En Argentina la gente se saluda con un beso en la mejilla.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La expresión "tongue-in-cheek" describe un comentario irónico o dicho medio en broma.',
                ],
            ],
            [
                'term_en' => 'Chin',
                'translation_es' => 'Mentón / barbilla',
                'phonetic' => '/tʃɪn/',
                'cefr_level' => 'A2',
                'example_en' => 'Keep your chin up, things will get better soon.',
                'example_es' => 'Arriba ese ánimo, las cosas mejorarán pronto.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => '"Chin up!" es una frase muy común para animar a alguien en un momento difícil.',
                ],
            ],
            [
                'term_en' => 'Tongue',
                'translation_es' => 'Lengua',
                'phonetic' => '/tʌŋ/',
                'cefr_level' => 'A2',
                'example_en' => 'I burned my tongue because the soup was too hot.',
                'example_es' => 'Me quemé la lengua porque la sopa estaba demasiado caliente.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Su pronunciación /tʌŋ/ ignora la "u" y la "e" finales; además, "mother tongue" significa lengua materna.',
                ],
            ],
            [
                'term_en' => 'Chest',
                'translation_es' => 'Pecho / tórax',
                'phonetic' => '/tʃest/',
                'cefr_level' => 'A2',
                'example_en' => 'Take a deep breath and let your chest expand.',
                'example_es' => 'Respira profundo y deja que se expanda el pecho.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => '"To get something off your chest" significa desahogarse contando algo que te preocupaba.',
                ],
            ],
            [
                'term_en' => 'Elbow',
                'translation_es' => 'Codo',
                'phonetic' => '/ˈelboʊ/',
                'cefr_level' => 'A2',
                'example_en' => 'Please keep your elbows off the dinner table.',
                'example_es' => 'Por favor, no apoyes los codos sobre la mesa.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => '"Elbow room" significa espacio suficiente para moverse con comodidad.',
                ],
            ],
            [
                'term_en' => 'Wrist',
                'translation_es' => 'Muñeca (de la mano)',
                'phonetic' => '/rɪst/',
                'cefr_level' => 'A2',
                'example_en' => 'She wears a silver watch on her left wrist.',
                'example_es' => 'Ella usa un reloj plateado en la muñeca izquierda.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La "w" inicial es muda, igual que en "write" y "wrong".',
                ],
            ],
            [
                'term_en' => 'Thumb',
                'translation_es' => 'Pulgar',
                'phonetic' => '/θʌm/',
                'cefr_level' => 'A2',
                'example_en' => 'Give me a thumbs-up if you can hear me clearly.',
                'example_es' => 'Hazme un pulgar arriba si me escuchas con claridad.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La "b" final es muda; además, "rule of thumb" significa regla práctica o aproximada.',
                ],
            ],
            [
                'term_en' => 'Nail',
                'translation_es' => 'Uña',
                'phonetic' => '/neɪl/',
                'cefr_level' => 'A2',
                'example_en' => 'He tends to bite his nails when he feels nervous.',
                'example_es' => 'Suele morderse las uñas cuando se siente nervioso.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'También significa "clavo"; si quieres ser específico, puedes decir "fingernail" o "toenail".',
                ],
            ],
            [
                'term_en' => 'Waist',
                'translation_es' => 'Cintura',
                'phonetic' => '/weɪst/',
                'cefr_level' => 'A2',
                'example_en' => 'These trousers fit nicely around the waist.',
                'example_es' => 'Estos pantalones calzan bien en la cintura.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Suena exactamente igual que "waste" (desperdicio): /weɪst/.',
                ],
            ],
            [
                'term_en' => 'Ankle',
                'translation_es' => 'Tobillo',
                'phonetic' => '/ˈæŋkəl/',
                'cefr_level' => 'A2',
                'example_en' => 'She twisted her ankle stepping off the curb.',
                'example_es' => 'Se torció el tobillo al bajar de la acera.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En salud y deporte suele combinarse con el verbo "sprain": "to sprain an ankle" (esguinzarse el tobillo).',
                ],
            ],
            [
                'term_en' => 'Toe',
                'translation_es' => 'Dedo del pie',
                'phonetic' => '/toʊ/',
                'cefr_level' => 'A2',
                'example_en' => 'I stubbed my toe on the edge of the bed.',
                'example_es' => 'Me golpeé el dedo del pie con el borde de la cama.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => '"To keep someone on their toes" significa mantener a alguien atento y alerta.',
                ],
            ],
            [
                'term_en' => 'Bone',
                'translation_es' => 'Hueso',
                'phonetic' => '/boʊn/',
                'cefr_level' => 'A2',
                'example_en' => 'Calcium helps keep your bones strong.',
                'example_es' => 'El calcio ayuda a mantener los huesos fuertes.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'El cuerpo humano adulto tiene 206 huesos, y más de la mitad están en las manos y los pies.',
                ],
            ],
            [
                'term_en' => 'Blood',
                'translation_es' => 'Sangre',
                'phonetic' => '/blʌd/',
                'cefr_level' => 'A2',
                'example_en' => 'The doctor ordered a routine blood test.',
                'example_es' => 'El médico indicó un análisis de sangre de rutina.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'A pesar de escribirse con "oo", no rima con "food": se pronuncia /blʌd/, igual que "flood".',
                ],
            ],

            // =========================================================================
            // NIVEL B1 (7 palabras — órganos, articulaciones y detalles precisos)
            // =========================================================================
            [
                'term_en' => 'Eyelash',
                'translation_es' => 'Pestaña',
                'phonetic' => '/ˈaɪlæʃ/',
                'cefr_level' => 'B1',
                'example_en' => 'Wait, you have an eyelash on your cheek — make a wish!',
                'example_es' => 'Espera, tienes una pestaña en la mejilla, ¡pide un deseo!',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En conversación cotidiana suele acortarse simplemente a "lashes".',
                ],
            ],
            [
                'term_en' => 'Jaw',
                'translation_es' => 'Mandíbula',
                'phonetic' => '/dʒɔː/',
                'cefr_level' => 'B1',
                'example_en' => 'My jaw dropped when I saw the view from the mountain.',
                'example_es' => 'Me quedé boquiabierto cuando vi la vista desde la montaña.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'El adjetivo "jaw-dropping" describe algo tan impresionante que te deja sin palabras.',
                ],
            ],
            [
                'term_en' => 'Spine',
                'translation_es' => 'Columna vertebral',
                'phonetic' => '/spaɪn/',
                'cefr_level' => 'B1',
                'example_en' => 'Good posture protects your spine over the years.',
                'example_es' => 'Una buena postura protege tu columna vertebral con los años.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'También se usa para el lomo de un libro y, en sentido figurado, para la valentía ("a chill down my spine").',
                ],
            ],
            [
                'term_en' => 'Lung',
                'translation_es' => 'Pulmón',
                'phonetic' => '/lʌŋ/',
                'cefr_level' => 'B1',
                'example_en' => 'Fresh mountain air felt amazing in my lungs.',
                'example_es' => 'El aire fresco de la montaña se sintió increíble en mis pulmones.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Gritar "at the top of your lungs" significa gritar a todo pulmón.',
                ],
            ],
            [
                'term_en' => 'Vein',
                'translation_es' => 'Vena',
                'phonetic' => '/veɪn/',
                'cefr_level' => 'B1',
                'example_en' => 'Veins carry blood back toward the heart.',
                'example_es' => 'Las venas llevan la sangre de regreso hacia el corazón.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Es homófona de "vain" (vanidoso/en vano) y "vane" (veleta): todas suenan /veɪn/.',
                ],
            ],
            [
                'term_en' => 'Hip',
                'translation_es' => 'Cadera',
                'phonetic' => '/hɪp/',
                'cefr_level' => 'B1',
                'example_en' => 'Place your hands on your hips and rotate slowly.',
                'example_es' => 'Coloca las manos en las caderas y gira despacio.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La expresión "joined at the hip" describe a dos personas inseparables.',
                ],
            ],
            [
                'term_en' => 'Heel',
                'translation_es' => 'Talón',
                'phonetic' => '/hiːl/',
                'cefr_level' => 'B1',
                'example_en' => 'These new shoes are rubbing against my heel.',
                'example_es' => 'Estos zapatos nuevos me rozan el talón.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'De la mitología griega viene "Achilles\' heel" (talón de Aquiles), un punto débil.',
                ],
            ],

            // =========================================================================
            // NIVEL B2 (4 palabras — cuerpo, salud y reacciones físicas)
            // =========================================================================
            [
                'term_en' => 'Knuckle',
                'translation_es' => 'Nudillo',
                'phonetic' => '/ˈnʌkəl/',
                'cefr_level' => 'B2',
                'example_en' => 'He nervously cracked his knuckles before speaking.',
                'example_es' => 'Se tronó los nudillos con nervios antes de hablar.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'El phrasal verb "knuckle down" significa ponerse a trabajar o estudiar en serio.',
                ],
            ],
            [
                'term_en' => 'Ribcage',
                'translation_es' => 'Caja torácica',
                'phonetic' => '/ˈrɪbkeɪdʒ/',
                'cefr_level' => 'B2',
                'example_en' => 'The ribcage protects vital organs like the heart and lungs.',
                'example_es' => 'La caja torácica protege órganos vitales como el corazón y los pulmones.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Combina literalmente "rib" (costilla) y "cage" (jaula).',
                ],
            ],
            [
                'term_en' => 'Immune system',
                'translation_es' => 'Sistema inmunológico',
                'phonetic' => '/ɪˈmjuːn ˈsɪstəm/',
                'cefr_level' => 'B2',
                'example_en' => 'Good sleep and balanced nutrition support your immune system.',
                'example_es' => 'Dormir bien y alimentarse de forma equilibrada fortalecen tu sistema inmunológico.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'El adjetivo "immune" también se usa fuera de la medicina: "immune to criticism" (inmune a las críticas).',
                ],
            ],
            [
                'term_en' => 'Goosebumps',
                'translation_es' => 'Piel de gallina',
                'phonetic' => '/ˈɡuːsbʌmps/',
                'cefr_level' => 'B2',
                'example_en' => 'That live guitar solo gave me goosebumps.',
                'example_es' => 'Ese solo de guitarra en vivo me puso la piel de gallina.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'uk_equivalent' => 'Goose pimples',
                    'fun_fact' => 'En inglés se compara con la piel de un ganso ("goose"), mientras que en español decimos piel de gallina.',
                ],
            ],

            // =========================================================================
            // NIVEL C1 (3 palabras — anatomía y fisiología avanzada)
            // =========================================================================
            [
                'term_en' => 'Collarbone',
                'translation_es' => 'Clavícula',
                'phonetic' => '/ˈkɑːlərboʊn/',
                'cefr_level' => 'C1',
                'example_en' => 'The cyclist broke his collarbone in the crash.',
                'example_es' => 'El ciclista se fracturó la clavícula en la caída.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Es el nombre cotidiano del hueso; en contextos médicos también se usa "clavicle".',
                ],
            ],
            [
                'term_en' => 'Diaphragm',
                'translation_es' => 'Diafragma',
                'phonetic' => '/ˈdaɪəfræm/',
                'cefr_level' => 'C1',
                'example_en' => 'Singers train to breathe deeply using their diaphragm.',
                'example_es' => 'Los cantantes entrenan para respirar profundo usando el diafragma.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La letra "g" es completamente muda: se pronuncia /ˈdaɪəfræm/.',
                ],
            ],
            [
                'term_en' => 'Adrenaline',
                'translation_es' => 'Adrenalina',
                'phonetic' => '/əˈdrenəlɪn/',
                'cefr_level' => 'C1',
                'example_en' => 'A rush of adrenaline kept her focused during the race.',
                'example_es' => 'Una descarga de adrenalina la mantuvo concentrada durante la carrera.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'El término médico equivalente más usado en EE. UU. es "epinephrine", pero en el habla diaria siempre se dice "adrenaline".',
                ],
            ],

            // =========================================================================
            // NIVEL C2 (2 palabras — vocabulario preciso y literario)
            // =========================================================================
            [
                'term_en' => 'Nape',
                'translation_es' => 'Nuca',
                'phonetic' => '/neɪp/',
                'cefr_level' => 'C2',
                'example_en' => 'She felt a cold breeze on the nape of her neck.',
                'example_es' => 'Sintió una brisa fría en la nuca.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Casi siempre aparece en la combinación natural "the nape of the neck".',
                ],
            ],
            [
                'term_en' => 'Dexterity',
                'translation_es' => 'Destreza manual / agilidad motriz',
                'phonetic' => '/dekˈsterəti/',
                'cefr_level' => 'C2',
                'example_en' => 'Playing the violin requires remarkable finger dexterity.',
                'example_es' => 'Tocar el violín requiere una notable destreza en los dedos.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Proviene del latín "dexter" (derecho/hábil), misma raíz que "ambidextrous".',
                ],
            ],
        ];

        foreach ($words as $wordData) {
            Word::query()->updateOrCreate(
                [
                    'category_id' => $category->id,
                    'term_en' => $wordData['term_en'],
                ],
                [
                    'translation_es' => $wordData['translation_es'],
                    'phonetic' => $wordData['phonetic'],
                    'cefr_level' => $wordData['cefr_level'],
                    'country_code' => null,
                    'accent_code' => 'en-US',
                    'example_en' => $wordData['example_en'],
                    'example_es' => $wordData['example_es'],
                    'metadata' => $wordData['metadata'],
                ]
            );
        }
    }
}
