<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Word;
use Illuminate\Database\Seeder;

class WordsSeeder extends Seeder
{
    /**
     * Carga el lote inicial de palabras, dialectos/slang y países con gentilicios.
     */
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id', 'slug');

        $words = [
            // =========================================================================
            // TEMAS: Viajes y Aeropuerto (travel)
            // =========================================================================
            [
                'category_slug' => 'travel',
                'term_en' => 'Boarding pass',
                'translation_es' => 'Tarjeta de embarque',
                'phonetic' => '/ˈbɔːrdɪŋ pæs/',
                'cefr_level' => 'A1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Please have your boarding pass ready at the gate.',
                'example_es' => 'Por favor, tené tu tarjeta de embarque lista en la puerta.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Hoy casi siempre se muestra desde el celular, pero el nombre quedó igual.',
                ],
            ],
            [
                'category_slug' => 'travel',
                'term_en' => 'Layover',
                'translation_es' => 'Escala (en un vuelo)',
                'phonetic' => '/ˈleɪˌoʊvər/',
                'cefr_level' => 'B1',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'We have a four-hour layover in Madrid.',
                'example_es' => 'Tenemos una escala de cuatro horas en Madrid.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'uk_equivalent' => 'Stopover',
                    'fun_fact' => 'En inglés británico suele usarse más "stopover" para escalas largas.',
                ],
            ],
            [
                'category_slug' => 'travel',
                'term_en' => 'Carry-on',
                'translation_es' => 'Equipaje de mano',
                'phonetic' => '/ˈkæri ɑːn/',
                'cefr_level' => 'A2',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'I prefer to travel with just a carry-on bag.',
                'example_es' => 'Prefiero viajar solo con un equipaje de mano.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'uk_equivalent' => 'Hand luggage',
                    'fun_fact' => 'Viene del phrasal verb "carry on" (llevar encima al subir al avión).',
                ],
            ],
            [
                'category_slug' => 'travel',
                'term_en' => 'Itinerary',
                'translation_es' => 'Itinerario / recorrido de viaje',
                'phonetic' => '/aɪˈtɪnəreri/',
                'cefr_level' => 'B2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Our itinerary includes three cities in ten days.',
                'example_es' => 'Nuestro itinerario incluye tres ciudades en diez días.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés británico suele pronunciarse con una sílaba menos: /aɪˈtɪnərəri/.',
                ],
            ],
            [
                'category_slug' => 'travel',
                'term_en' => 'Wanderlust',
                'translation_es' => 'Pasión intensa por viajar',
                'phonetic' => '/ˈwɑːndərlʌst/',
                'cefr_level' => 'C1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Looking at travel photos always triggers my wanderlust.',
                'example_es' => 'Ver fotos de viajes siempre me despierta las ganas de viajar.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Es un préstamo del alemán ("wandern" = caminar/recorrer + "Lust" = deseo).',
                ],
            ],

            // =========================================================================
            // TEMAS: Trabajo y Tech (work-tech)
            // =========================================================================
            [
                'category_slug' => 'work-tech',
                'term_en' => 'Deadline',
                'translation_es' => 'Fecha límite / plazo de entrega',
                'phonetic' => '/ˈdedlaɪn/',
                'cefr_level' => 'A2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'We need to finish the prototype before Friday\'s deadline.',
                'example_es' => 'Tenemos que terminar el prototipo antes de la fecha límite del viernes.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En el siglo XIX era una línea física en prisiones que no se podía cruzar.',
                ],
            ],
            [
                'category_slug' => 'work-tech',
                'term_en' => 'Feedback',
                'translation_es' => 'Devolución / retroalimentación',
                'phonetic' => '/ˈfiːdbæk/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Thanks for your honest feedback on my pull request.',
                'example_es' => 'Gracias por tu devolución sincera en mi pull request.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés es incontable: se dice "some feedback", nunca "feedbacks".',
                ],
            ],
            [
                'category_slug' => 'work-tech',
                'term_en' => 'Bottleneck',
                'translation_es' => 'Cuello de botella',
                'phonetic' => '/ˈbɑːtlnek/',
                'cefr_level' => 'B2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'The database query became the main bottleneck of the app.',
                'example_es' => 'La consulta a la base de datos se volvió el principal cuello de botella de la app.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Metáfora directa del cuello angosto de una botella que frena el flujo.',
                ],
            ],
            [
                'category_slug' => 'work-tech',
                'term_en' => 'Trade-off',
                'translation_es' => 'Concesión / equilibrio entre pros y contras',
                'phonetic' => '/ˈtreɪd ɔːf/',
                'cefr_level' => 'C1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Every architectural choice involves a trade-off between speed and simplicity.',
                'example_es' => 'Cada decisión de arquitectura implica un equilibrio entre velocidad y simplicidad.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Muy usado en entrevistas técnicas cuando te piden justificar una decisión.',
                ],
            ],
            [
                'category_slug' => 'work-tech',
                'term_en' => 'Meeting',
                'translation_es' => 'Reunión',
                'phonetic' => '/ˈmiːtɪŋ/',
                'cefr_level' => 'A1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Our daily stand-up meeting starts at nine.',
                'example_es' => 'Nuestra reunión diaria empieza a las nueve.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Una "stand-up meeting" se llama así porque se hacía de pie para que fuera corta.',
                ],
            ],

            // =========================================================================
            // TEMAS: Vida Cotidiana (daily-life)
            // =========================================================================
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Groceries',
                'translation_es' => 'Compras del supermercado / víveres',
                'phonetic' => '/ˈɡroʊsəriz/',
                'cefr_level' => 'A1',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'I need to pick up some groceries on my way home.',
                'example_es' => 'Tengo que pasar a comprar cosas del súper volviendo a casa.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Casi siempre se usa en plural; "grocery store" es el supermercado o almacén.',
                ],
            ],
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Chore',
                'translation_es' => 'Tarea doméstica / quehacer',
                'phonetic' => '/tʃɔːr/',
                'cefr_level' => 'A2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Washing the dishes is my least favorite household chore.',
                'example_es' => 'Lavar los platos es la tarea de la casa que menos me gusta.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'También se usa en commits de Git ("chore:") para mantenimiento del proyecto.',
                ],
            ],
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Commute',
                'translation_es' => 'Viaje diario al trabajo o estudio',
                'phonetic' => '/kəˈmjuːt/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'I listen to English podcasts during my morning commute.',
                'example_es' => 'Escucho podcasts en inglés durante mi viaje de la mañana al trabajo.',
                'metadata' => [
                    'part_of_speech' => 'noun / verb',
                    'fun_fact' => 'No existe una sola palabra equivalente exacta en español; sirve como verbo y sustantivo.',
                ],
            ],
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Clutter',
                'translation_es' => 'Desorden / acumulación de cosas',
                'phonetic' => '/ˈklʌtər/',
                'cefr_level' => 'B2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Clearing the clutter off my desk helps me focus.',
                'example_es' => 'Sacar el desorden de mi escritorio me ayuda a concentrarme.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'De acá sale "declutter", muy popular para hablar de ordenar y tirar lo que sobra.',
                ],
            ],
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Ubiquitous',
                'translation_es' => 'Omnipresente / que está en todos lados',
                'phonetic' => '/juːˈbɪkwɪtəs/',
                'cefr_level' => 'C1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Smartphones have become ubiquitous in modern daily life.',
                'example_es' => 'Los celulares se volvieron omnipresentes en la vida diaria actual.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Viene del latín "ubique" (en todas partes), igual que "ubicuo" en español.',
                ],
            ],

            // =========================================================================
            // TEMAS: Emociones y Personalidad (emotions-personality)
            // =========================================================================
            [
                'category_slug' => 'emotions-personality',
                'term_en' => 'Grateful',
                'translation_es' => 'Agradecido/a',
                'phonetic' => '/ˈɡreɪtfəl/',
                'cefr_level' => 'A2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'I am really grateful for all your support.',
                'example_es' => 'Estoy re agradecido por todo tu apoyo.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Ojo con la ortografía: se escribe "grateful" (no "greatful").',
                ],
            ],
            [
                'category_slug' => 'emotions-personality',
                'term_en' => 'Overwhelmed',
                'translation_es' => 'Abrumado/a / desbordado/a',
                'phonetic' => '/ˌoʊvərˈwelmd/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'She felt overwhelmed by the amount of new information.',
                'example_es' => 'Se sintió abrumada por la cantidad de información nueva.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'También puede usarse en sentido positivo, por ejemplo "overwhelmed with joy".',
                ],
            ],
            [
                'category_slug' => 'emotions-personality',
                'term_en' => 'Resilient',
                'translation_es' => 'Resiliente / que se repone rápido',
                'phonetic' => '/rɪˈzɪljənt/',
                'cefr_level' => 'B2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Kids are often much more resilient than we think.',
                'example_es' => 'Los chicos suelen ser mucho más resilientes de lo que pensamos.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Originalmente describía materiales capaces de recuperar su forma tras doblarse.',
                ],
            ],
            [
                'category_slug' => 'emotions-personality',
                'term_en' => 'Ephemeral',
                'translation_es' => 'Efímero / pasajero',
                'phonetic' => '/ɪˈfemərəl/',
                'cefr_level' => 'C1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Social media trends are usually ephemeral.',
                'example_es' => 'Las tendencias en redes sociales suelen ser efímeras.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Viene del griego "ephemeros", que significa literalmente "que dura un solo día".',
                ],
            ],

            // =========================================================================
            // TEMAS: Expresiones y Phrasal Verbs (phrasal-verbs)
            // =========================================================================
            [
                'category_slug' => 'phrasal-verbs',
                'term_en' => 'Figure out',
                'translation_es' => 'Descifrar / entender / resolver',
                'phonetic' => '/ˈfɪɡjər aʊt/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'I finally figured out why the bug was happening.',
                'example_es' => 'Por fin entendí por qué estaba pasando el bug.',
                'metadata' => [
                    'part_of_speech' => 'phrasal verb',
                    'fun_fact' => 'Es separable: podés decir "figure out the issue" o "figure it out".',
                ],
            ],
            [
                'category_slug' => 'phrasal-verbs',
                'term_en' => 'Put off',
                'translation_es' => 'Posponer / patear para después',
                'phonetic' => '/pʊt ɔːf/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Stop putting off your English practice until tomorrow.',
                'example_es' => 'Dejá de patear tu práctica de inglés para mañana.',
                'metadata' => [
                    'part_of_speech' => 'phrasal verb',
                    'fun_fact' => 'Cuando va seguido de otro verbo, ese verbo siempre lleva "-ing" (putting off studying).',
                ],
            ],
            [
                'category_slug' => 'phrasal-verbs',
                'term_en' => 'Catch up',
                'translation_es' => 'Ponerse al día',
                'phonetic' => '/kætʃ ʌp/',
                'cefr_level' => 'A2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Let\'s grab a coffee this week and catch up!',
                'example_es' => '¡Tomemos un café esta semana y pongámonos al día!',
                'metadata' => [
                    'part_of_speech' => 'phrasal verb',
                    'fun_fact' => 'Sirve tanto para charlar con alguien que no ves hace tiempo como para alcanzar al resto en trabajo o estudio.',
                ],
            ],
            [
                'category_slug' => 'phrasal-verbs',
                'term_en' => 'Come across',
                'translation_es' => 'Toparse con / encontrar por casualidad',
                'phonetic' => '/kʌm əˈkrɔːs/',
                'cefr_level' => 'B2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'I came across a great idiom while watching a series.',
                'example_es' => 'Me topé con una gran expresión mirando una serie.',
                'metadata' => [
                    'part_of_speech' => 'phrasal verb',
                    'fun_fact' => 'Con personas también significa "dar una impresión": "He comes across as friendly".',
                ],
            ],

            // =========================================================================
            // MUNDO: Inglés de Estados Unidos (english-us)
            // =========================================================================
            [
                'category_slug' => 'english-us',
                'term_en' => 'Rain check',
                'translation_es' => 'Dejarlo para otra ocasión',
                'phonetic' => '/ˈreɪn tʃek/',
                'cefr_level' => 'B2',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'I\'m swamped today, can I take a rain check on dinner?',
                'example_es' => 'Estoy a mil hoy, ¿te puedo dejar la cena para otro día?',
                'metadata' => [
                    'uk_equivalent' => 'Postpone for another time',
                    'fun_fact' => 'Nació en el béisbol estadounidense en el siglo XIX: era el cupón que daban si se suspendía por lluvia.',
                ],
            ],
            [
                'category_slug' => 'english-us',
                'term_en' => 'Bummer',
                'translation_es' => 'Qué bajón / qué garrón',
                'phonetic' => '/ˈbʌmər/',
                'cefr_level' => 'B1',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'The concert got canceled? Oh, what a bummer!',
                'example_es' => '¿Se canceló el recital? ¡Uy, qué bajón!',
                'metadata' => [
                    'uk_equivalent' => 'What a shame / Gutted',
                    'fun_fact' => 'Muy cotidiano en EE. UU. para expresar decepción sin sonar dramático.',
                ],
            ],
            [
                'category_slug' => 'english-us',
                'term_en' => 'Buck',
                'translation_es' => 'Dólar (informal)',
                'phonetic' => '/bʌk/',
                'cefr_level' => 'A2',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'That iced coffee only cost me three bucks.',
                'example_es' => 'Ese café helado me salió solo tres dólares.',
                'metadata' => [
                    'uk_equivalent' => 'Quid (para libras)',
                    'fun_fact' => 'Viene de "buckskin" (piel de ciervo), usada como moneda de intercambio en la época colonial.',
                ],
            ],
            [
                'category_slug' => 'english-us',
                'term_en' => 'Hang out',
                'translation_es' => 'Pasar el rato / juntarse',
                'phonetic' => '/hæŋ aʊt/',
                'cefr_level' => 'A2',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'Do you want to hang out at the park this afternoon?',
                'example_es' => '¿Querés juntarte a pasar el rato en el parque hoy a la tarde?',
                'metadata' => [
                    'uk_equivalent' => 'Chill / Meet up',
                    'fun_fact' => 'Una de las expresiones más usadas en el inglés hablado estadounidense.',
                ],
            ],

            // =========================================================================
            // MUNDO: Inglés del Reino Unido (english-gb)
            // =========================================================================
            [
                'category_slug' => 'english-gb',
                'term_en' => 'Cheers',
                'translation_es' => 'Gracias / salud / chau (informal)',
                'phonetic' => '/tʃɪəz/',
                'cefr_level' => 'A2',
                'country_code' => 'GB',
                'accent_code' => 'en-GB',
                'example_en' => 'Cheers for helping me carry these bags, mate.',
                'example_es' => 'Gracias por ayudarme a llevar estas bolsas, che.',
                'metadata' => [
                    'us_equivalent' => 'Thanks / Bye',
                    'fun_fact' => 'En Reino Unido no solo es para brindar: se usa todo el tiempo como "gracias" o cierre de mail.',
                ],
            ],
            [
                'category_slug' => 'english-gb',
                'term_en' => 'Queue',
                'translation_es' => 'Fila / cola (de personas)',
                'phonetic' => '/kjuː/',
                'cefr_level' => 'B1',
                'country_code' => 'GB',
                'accent_code' => 'en-GB',
                'example_en' => 'There was a huge queue outside the bakery this morning.',
                'example_es' => 'Había una fila enorme afuera de la panadería hoy a la mañana.',
                'metadata' => [
                    'us_equivalent' => 'Line',
                    'fun_fact' => 'Aunque tiene cinco letras, se pronuncia igual que la letra "Q": las últimas cuatro son mudas.',
                ],
            ],
            [
                'category_slug' => 'english-gb',
                'term_en' => 'Gutted',
                'translation_es' => 'Destrozado / re bajoneado',
                'phonetic' => '/ˈɡʌtɪd/',
                'cefr_level' => 'B2',
                'country_code' => 'GB',
                'accent_code' => 'en-GB',
                'example_en' => 'I was gutted when our team lost in the last minute.',
                'example_es' => 'Quedé re bajoneado cuando nuestro equipo perdió en el último minuto.',
                'metadata' => [
                    'us_equivalent' => 'Devastated / Bummed out',
                    'fun_fact' => 'Slang británico clásico muy común hablando de fútbol o malas noticias.',
                ],
            ],
            [
                'category_slug' => 'english-gb',
                'term_en' => 'Cheeky',
                'translation_es' => 'Caradura / pícaro / atrevido con gracia',
                'phonetic' => '/ˈtʃiːki/',
                'cefr_level' => 'B2',
                'country_code' => 'GB',
                'accent_code' => 'en-GB',
                'example_en' => 'Fancy a cheeky Nando\'s after work?',
                'example_es' => '¿Te pinta escaparnos a comer algo rico después del laburo?',
                'metadata' => [
                    'us_equivalent' => 'Sassy / Playfully bold',
                    'fun_fact' => 'En UK se usa con humor para darse un gustito espontáneo, como "a cheeky pint".',
                ],
            ],

            // =========================================================================
            // MUNDO: Inglés de Australia (english-au)
            // =========================================================================
            [
                'category_slug' => 'english-au',
                'term_en' => 'Arvo',
                'translation_es' => 'Tarde (parte del día)',
                'phonetic' => '/ˈɑːvoʊ/',
                'cefr_level' => 'B1',
                'country_code' => 'AU',
                'accent_code' => 'en-AU',
                'example_en' => 'See you this arvo at the beach!',
                'example_es' => '¡Nos vemos hoy a la tarde en la playa!',
                'metadata' => [
                    'us_equivalent' => 'Afternoon',
                    'fun_fact' => 'A los australianos les encanta acortar palabras y terminarlas en "-o" (arvo, servo, bottle-o).',
                ],
            ],
            [
                'category_slug' => 'english-au',
                'term_en' => 'Brekkie',
                'translation_es' => 'Desayuno',
                'phonetic' => '/ˈbreki/',
                'cefr_level' => 'A2',
                'country_code' => 'AU',
                'accent_code' => 'en-AU',
                'example_en' => 'Let\'s grab some brekkie before heading out.',
                'example_es' => 'Desayunemos algo antes de salir.',
                'metadata' => [
                    'us_equivalent' => 'Breakfast',
                    'fun_fact' => 'También es muy popular en Nueva Zelanda y en menús de cafeterías australianas.',
                ],
            ],
            [
                'category_slug' => 'english-au',
                'term_en' => 'No worries',
                'translation_es' => 'No pasa nada / de nada / tranqui',
                'phonetic' => '/noʊ ˈwʌriz/',
                'cefr_level' => 'A1',
                'country_code' => 'AU',
                'accent_code' => 'en-AU',
                'example_en' => 'Thanks for sending the file! — No worries, mate.',
                'example_es' => '¡Gracias por mandar el archivo! — Tranqui, no pasa nada.',
                'metadata' => [
                    'us_equivalent' => 'You\'re welcome / No problem',
                    'fun_fact' => 'Nació en Australia en los años 60 y hoy se expandió por todo el mundo angloparlante.',
                ],
            ],
            [
                'category_slug' => 'english-au',
                'term_en' => 'Heaps',
                'translation_es' => 'Un montón / muchísimo',
                'phonetic' => '/hiːps/',
                'cefr_level' => 'B1',
                'country_code' => 'AU',
                'accent_code' => 'en-AU',
                'example_en' => 'Thanks heaps for showing us around Melbourne.',
                'example_es' => 'Mil gracias por mostrarnos Melbourne.',
                'metadata' => [
                    'us_equivalent' => 'A lot / Tons',
                    'fun_fact' => 'En Australia se usa incluso antes de adjetivos: "heaps good" (buenísimo).',
                ],
            ],

            // =========================================================================
            // MUNDO: Inglés de Irlanda (english-ie)
            // =========================================================================
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Craic',
                'translation_es' => 'Buena onda / diversión / novedades',
                'phonetic' => '/kræk/',
                'cefr_level' => 'B2',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'What\'s the craic? Haven\'t seen you in ages!',
                'example_es' => '¿Cómo andás? ¿Qué contás? ¡Hace mil que no te veo!',
                'metadata' => [
                    'us_equivalent' => 'Fun / What\'s up?',
                    'fun_fact' => 'Se pronuncia "crack" y es probablemente la palabra más icónica del inglés irlandés.',
                ],
            ],
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Grand',
                'translation_es' => 'Todo bien / bárbaro / sin drama',
                'phonetic' => '/ɡrænd/',
                'cefr_level' => 'B1',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'Don\'t worry about being five minutes late, you\'re grand.',
                'example_es' => 'No te preocupes por llegar cinco minutos tarde, está todo bien.',
                'metadata' => [
                    'us_equivalent' => 'Fine / All good',
                    'fun_fact' => 'En Irlanda "grand" no significa lujoso, sino simplemente "bien" o "tranqui".',
                ],
            ],
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Deadly',
                'translation_es' => 'Genial / tremendo / zarpado',
                'phonetic' => '/ˈdedli/',
                'cefr_level' => 'B2',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'That live band at the pub was absolutely deadly!',
                'example_es' => '¡Esa banda en vivo en el pub estuvo tremenda!',
                'metadata' => [
                    'us_equivalent' => 'Awesome / Amazing',
                    'fun_fact' => 'Muy típico de Dublín: aunque literalmente es "mortal", en slang irlandés es 100% positivo.',
                ],
            ],
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Eejit',
                'translation_es' => 'Salame / tonto (en tono cariñoso)',
                'phonetic' => '/ˈiːdʒɪt/',
                'cefr_level' => 'B2',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'I left my keys inside the house like a complete eejit.',
                'example_es' => 'Me dejé las llaves adentro de casa como un salame.',
                'metadata' => [
                    'us_equivalent' => 'Idiot / Silly person',
                    'fun_fact' => 'Es una adaptación fonética irlandesa de "idiot", pero mucho más suave y humorística.',
                ],
            ],

            // =========================================================================
            // MUNDO: Inglés de Canadá (english-ca)
            // =========================================================================
            [
                'category_slug' => 'english-ca',
                'term_en' => 'Toque',
                'translation_es' => 'Gorro de lana',
                'phonetic' => '/tuːk/',
                'cefr_level' => 'B1',
                'country_code' => 'CA',
                'accent_code' => 'en-CA',
                'example_en' => 'Grab your toque, it\'s minus ten outside.',
                'example_es' => 'Agarrá tu gorro de lana, hace diez bajo cero afuera.',
                'metadata' => [
                    'us_equivalent' => 'Beanie',
                    'fun_fact' => 'Viene del francés canadiense y es la forma estándar en todo Canadá.',
                ],
            ],
            [
                'category_slug' => 'english-ca',
                'term_en' => 'Double-double',
                'translation_es' => 'Café con dos de crema y dos de azúcar',
                'phonetic' => '/ˌdʌbəl ˈdʌbəl/',
                'cefr_level' => 'A2',
                'country_code' => 'CA',
                'accent_code' => 'en-CA',
                'example_en' => 'Can I get a medium double-double, please?',
                'example_es' => '¿Me das un café mediano con doble crema y doble azúcar, por favor?',
                'metadata' => [
                    'us_equivalent' => 'Coffee with two creams and two sugars',
                    'fun_fact' => 'Tan famoso en Canadá (nacido en Tim Hortons) que entró al diccionario Canadian Oxford.',
                ],
            ],
            [
                'category_slug' => 'english-ca',
                'term_en' => 'Loonie',
                'translation_es' => 'Moneda de 1 dólar canadiense',
                'phonetic' => '/ˈluːni/',
                'cefr_level' => 'B1',
                'country_code' => 'CA',
                'accent_code' => 'en-CA',
                'example_en' => 'Do you have a loonie for the shopping cart?',
                'example_es' => '¿Tenés una moneda de un dólar para el carrito del súper?',
                'metadata' => [
                    'us_equivalent' => 'One-dollar coin',
                    'fun_fact' => 'Se llama así por el ave acuática ("loon") dibujada en la moneda; la de 2 dólares se llama "toonie".',
                ],
            ],
            [
                'category_slug' => 'english-ca',
                'term_en' => 'Washroom',
                'translation_es' => 'Baño (en lugares públicos)',
                'phonetic' => '/ˈwɑːʃruːm/',
                'cefr_level' => 'A1',
                'country_code' => 'CA',
                'accent_code' => 'en-CA',
                'example_en' => 'Excuse me, where is the nearest washroom?',
                'example_es' => 'Disculpá, ¿dónde queda el baño más cercano?',
                'metadata' => [
                    'us_equivalent' => 'Restroom',
                    'fun_fact' => 'Mientras en EE. UU. dicen "restroom" y en UK "toilets/loo", en Canadá siempre vas a ver carteles de "Washroom".',
                ],
            ],

            // =========================================================================
            // MUNDO: Países y Gentilicios (countries-demonyms)
            // =========================================================================
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Netherlands',
                'translation_es' => 'Países Bajos',
                'phonetic' => '/ˈneðərləndz/',
                'cefr_level' => 'A2',
                'country_code' => 'NL',
                'accent_code' => 'en-GB',
                'example_en' => 'My coworker is Dutch and grew up in the Netherlands.',
                'example_es' => 'Mi compañero de trabajo es neerlandés y creció en los Países Bajos.',
                'metadata' => [
                    'demonym' => 'Dutch',
                    'demonym_es' => 'neerlandés / holandés',
                    'demonym_phonetic' => '/dʌtʃ/',
                    'capital' => 'Amsterdam',
                    'fun_fact' => 'Uno de los gentilicios que más confunde: el país es "the Netherlands", pero la persona y el idioma son "Dutch".',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Switzerland',
                'translation_es' => 'Suiza',
                'phonetic' => '/ˈswɪtsərlənd/',
                'cefr_level' => 'A2',
                'country_code' => 'CH',
                'accent_code' => 'en-GB',
                'example_en' => 'Swiss watches are famous around the world.',
                'example_es' => 'Los relojes suizos son famosos en todo el mundo.',
                'metadata' => [
                    'demonym' => 'Swiss',
                    'demonym_es' => 'suizo / suiza',
                    'demonym_phonetic' => '/swɪs/',
                    'capital' => 'Bern',
                    'fun_fact' => '"Swiss" sirve igual para singular y plural, y no existe un idioma "Swiss": hablan alemán, francés, italiano y romanche.',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Germany',
                'translation_es' => 'Alemania',
                'phonetic' => '/ˈdʒɜːrməni/',
                'cefr_level' => 'A1',
                'country_code' => 'DE',
                'accent_code' => 'en-US',
                'example_en' => 'She moved to Germany to study engineering.',
                'example_es' => 'Se mudó a Alemania para estudiar ingeniería.',
                'metadata' => [
                    'demonym' => 'German',
                    'demonym_es' => 'alemán / alemana',
                    'demonym_phonetic' => '/ˈdʒɜːrmən/',
                    'capital' => 'Berlin',
                    'fun_fact' => 'En su propio idioma el país se llama "Deutschland", por eso su código ISO es DE.',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Greece',
                'translation_es' => 'Grecia',
                'phonetic' => '/ɡriːs/',
                'cefr_level' => 'A2',
                'country_code' => 'GR',
                'accent_code' => 'en-GB',
                'example_en' => 'We tried authentic Greek food during our trip to Greece.',
                'example_es' => 'Probamos comida griega auténtica durante nuestro viaje a Grecia.',
                'metadata' => [
                    'demonym' => 'Greek',
                    'demonym_es' => 'griego / griega',
                    'demonym_phonetic' => '/ɡriːk/',
                    'capital' => 'Athens',
                    'fun_fact' => 'En inglés existe la frase "It\'s all Greek to me" para decir "no entiendo ni medio".',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Japan',
                'translation_es' => 'Japón',
                'phonetic' => '/dʒəˈpæn/',
                'cefr_level' => 'A1',
                'country_code' => 'JP',
                'accent_code' => 'en-US',
                'example_en' => 'Japanese trains are known for being remarkably punctual.',
                'example_es' => 'Los trenes japoneses son conocidos por ser increíblemente puntuales.',
                'metadata' => [
                    'demonym' => 'Japanese',
                    'demonym_es' => 'japonés / japonesa',
                    'demonym_phonetic' => '/ˌdʒæpəˈniːz/',
                    'capital' => 'Tokyo',
                    'fun_fact' => 'Cuidado con la acentuación: "Ja-PAN" lleva el acento al final, igual que "Japa-NESE".',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Sweden',
                'translation_es' => 'Suecia',
                'phonetic' => '/ˈswiːdən/',
                'cefr_level' => 'A2',
                'country_code' => 'SE',
                'accent_code' => 'en-GB',
                'example_en' => 'Spotify is a Swedish company founded in Stockholm.',
                'example_es' => 'Spotify es una empresa sueca fundada en Estocolmo.',
                'metadata' => [
                    'demonym' => 'Swedish',
                    'demonym_es' => 'sueco / sueca',
                    'demonym_phonetic' => '/ˈswiːdɪʃ/',
                    'capital' => 'Stockholm',
                    'fun_fact' => 'No confundir "Sweden / Swedish" (Suecia) con "Switzerland / Swiss" (Suiza).',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Poland',
                'translation_es' => 'Polonia',
                'phonetic' => '/ˈpoʊlənd/',
                'cefr_level' => 'A2',
                'country_code' => 'PL',
                'accent_code' => 'en-GB',
                'example_en' => 'Polish dumplings called pierogi are delicious.',
                'example_es' => 'Los pierogi polacos son riquísimos.',
                'metadata' => [
                    'demonym' => 'Polish',
                    'demonym_es' => 'polaco / polaca',
                    'demonym_phonetic' => '/ˈpoʊlɪʃ/',
                    'capital' => 'Warsaw',
                    'fun_fact' => 'Con mayúscula "Polish" (/ˈpoʊlɪʃ/) es polaco; con minúscula "polish" (/ˈpɒlɪʃ/) es lustrar o pulir.',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Thailand',
                'translation_es' => 'Tailandia',
                'phonetic' => '/ˈtaɪlænd/',
                'cefr_level' => 'A2',
                'country_code' => 'TH',
                'accent_code' => 'en-US',
                'example_en' => 'Thai street food is famous for balancing sweet, sour, and spicy flavors.',
                'example_es' => 'La comida callejera tailandesa es famosa por equilibrar lo dulce, ácido y picante.',
                'metadata' => [
                    'demonym' => 'Thai',
                    'demonym_es' => 'tailandés / tailandesa',
                    'demonym_phonetic' => '/taɪ/',
                    'capital' => 'Bangkok',
                    'fun_fact' => 'La "th" de Thailand y Thai se pronuncia como una "t" común (/taɪ/), no como la "th" de "think".',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Egypt',
                'translation_es' => 'Egipto',
                'phonetic' => '/ˈiːdʒɪpt/',
                'cefr_level' => 'A2',
                'country_code' => 'EG',
                'accent_code' => 'en-GB',
                'example_en' => 'Ancient Egyptian history fascinates travelers from everywhere.',
                'example_es' => 'La historia del antiguo Egipto fascina a viajeros de todos lados.',
                'metadata' => [
                    'demonym' => 'Egyptian',
                    'demonym_es' => 'egipcio / egipcia',
                    'demonym_phonetic' => '/ɪˈdʒɪpʃən/',
                    'capital' => 'Cairo',
                    'fun_fact' => 'Fijate cómo cambia la primera vocal: "E-gypt" empieza con /iː/, pero "E-gyp-tian" empieza con /ɪ/.',
                ],
            ],
            [
                'category_slug' => 'countries-demonyms',
                'term_en' => 'Brazil',
                'translation_es' => 'Brasil',
                'phonetic' => '/brəˈzɪl/',
                'cefr_level' => 'A1',
                'country_code' => 'BR',
                'accent_code' => 'en-US',
                'example_en' => 'Brazilian music had a huge influence on jazz.',
                'example_es' => 'La música brasileña tuvo una influencia enorme en el jazz.',
                'metadata' => [
                    'demonym' => 'Brazilian',
                    'demonym_es' => 'brasileño / brasileña',
                    'demonym_phonetic' => '/brəˈzɪljən/',
                    'capital' => 'Brasília',
                    'fun_fact' => 'En inglés va con "z" vibrante (/z/) y una sola "l" en "Brazilian".',
                ],
            ],
        ];

        foreach ($words as $wordData) {
            $categoryId = $categoryIds[$wordData['category_slug']] ?? null;

            if ($categoryId === null) {
                continue;
            }

            Word::query()->updateOrCreate(
                [
                    'category_id' => $categoryId,
                    'term_en' => $wordData['term_en'],
                ],
                [
                    'translation_es' => $wordData['translation_es'],
                    'phonetic' => $wordData['phonetic'],
                    'cefr_level' => $wordData['cefr_level'],
                    'country_code' => $wordData['country_code'],
                    'accent_code' => $wordData['accent_code'],
                    'example_en' => $wordData['example_en'],
                    'example_es' => $wordData['example_es'],
                    'metadata' => $wordData['metadata'],
                ]
            );
        }
    }
}
