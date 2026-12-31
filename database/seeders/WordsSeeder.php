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
                'example_es' => 'Por favor, ten lista tu tarjeta de embarque en la puerta.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Hoy casi siempre se muestra desde el teléfono, pero el nombre se mantuvo igual.',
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
                    'fun_fact' => 'Proviene del phrasal verb "carry on" (llevar consigo al subir al avión).',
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
                'example_es' => 'Ver fotos de viajes siempre despierta mis ganas de viajar.',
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
                'example_es' => 'Necesitamos terminar el prototipo antes de la fecha límite del viernes.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En el siglo XIX era una línea física en prisiones que no se podía cruzar.',
                ],
            ],
            [
                'category_slug' => 'work-tech',
                'term_en' => 'Feedback',
                'translation_es' => 'Comentarios / retroalimentación',
                'phonetic' => '/ˈfiːdbæk/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Thanks for your honest feedback on my pull request.',
                'example_es' => 'Gracias por tus comentarios sinceros sobre mi pull request.',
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
                'example_es' => 'La consulta a la base de datos se convirtió en el principal cuello de botella de la aplicación.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Metáfora directa del cuello estrecho de una botella que frena el flujo.',
                ],
            ],
            [
                'category_slug' => 'work-tech',
                'term_en' => 'Trade-off',
                'translation_es' => 'Compensación / equilibrio entre ventajas y desventajas',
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
                'example_es' => 'Nuestra reunión diaria comienza a las nueve.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Una "stand-up meeting" se llama así porque se hacía de pie para que fuera breve.',
                ],
            ],

            // =========================================================================
            // TEMAS: Vida Cotidiana (daily-life)
            // =========================================================================
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Groceries',
                'translation_es' => 'Compras del supermercado / comestibles',
                'phonetic' => '/ˈɡroʊsəriz/',
                'cefr_level' => 'A1',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'I need to pick up some groceries on my way home.',
                'example_es' => 'Necesito comprar algunos comestibles de camino a casa.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Casi siempre se usa en plural; "grocery store" es el supermercado o tienda de comestibles.',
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
                'example_es' => 'Lavar los platos es la tarea doméstica que menos me gusta.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'También se usa en commits de Git ("chore:") para tareas de mantenimiento del proyecto.',
                ],
            ],
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Commute',
                'translation_es' => 'Trayecto diario al trabajo o estudio',
                'phonetic' => '/kəˈmjuːt/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'I listen to English podcasts during my morning commute.',
                'example_es' => 'Escucho podcasts en inglés durante mi trayecto matutino al trabajo.',
                'metadata' => [
                    'part_of_speech' => 'noun / verb',
                    'fun_fact' => 'No existe una sola palabra equivalente exacta en español; funciona como verbo y sustantivo.',
                ],
            ],
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Clutter',
                'translation_es' => 'Desorden / acumulación de objetos',
                'phonetic' => '/ˈklʌtər/',
                'cefr_level' => 'B2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Clearing the clutter off my desk helps me focus.',
                'example_es' => 'Quitar el desorden de mi escritorio me ayuda a concentrarme.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'De aquí deriva "declutter", muy popular para hablar de ordenar y deshacerse de lo que sobra.',
                ],
            ],
            [
                'category_slug' => 'daily-life',
                'term_en' => 'Ubiquitous',
                'translation_es' => 'Omnipresente / que está en todas partes',
                'phonetic' => '/juːˈbɪkwɪtəs/',
                'cefr_level' => 'C1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Smartphones have become ubiquitous in modern daily life.',
                'example_es' => 'Los teléfonos inteligentes se han vuelto omnipresentes en la vida diaria actual.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Proviene del latín "ubique" (en todas partes), igual que "ubicuo" en español.',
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
                'example_es' => 'Estoy muy agradecido por todo tu apoyo.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Atención a la ortografía: se escribe "grateful" (no "greatful").',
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
                'translation_es' => 'Resiliente / que se recupera con facilidad',
                'phonetic' => '/rɪˈzɪljənt/',
                'cefr_level' => 'B2',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Kids are often much more resilient than we think.',
                'example_es' => 'Los niños suelen ser mucho más resilientes de lo que pensamos.',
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
                    'fun_fact' => 'Proviene del griego "ephemeros", que significa literalmente "que dura un solo día".',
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
                'example_es' => 'Por fin entendí por qué ocurría el error.',
                'metadata' => [
                    'part_of_speech' => 'phrasal verb',
                    'fun_fact' => 'Es separable: se puede decir "figure out the issue" o "figure it out".',
                ],
            ],
            [
                'category_slug' => 'phrasal-verbs',
                'term_en' => 'Put off',
                'translation_es' => 'Posponer / aplazar',
                'phonetic' => '/pʊt ɔːf/',
                'cefr_level' => 'B1',
                'country_code' => null,
                'accent_code' => 'en-US',
                'example_en' => 'Stop putting off your English practice until tomorrow.',
                'example_es' => 'Deja de posponer tu práctica de inglés para mañana.',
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
                'example_es' => '¡Tomemos un café esta semana para ponernos al día!',
                'metadata' => [
                    'part_of_speech' => 'phrasal verb',
                    'fun_fact' => 'Sirve tanto para conversar con alguien a quien no ves hace tiempo como para alcanzar al resto en trabajo o estudio.',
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
                'example_es' => 'Me topé con una gran expresión mientras veía una serie.',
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
                'example_es' => 'Hoy estoy muy ocupado, ¿podemos dejar la cena para otro día?',
                'metadata' => [
                    'uk_equivalent' => 'Postpone for another time',
                    'fun_fact' => 'Nació en el béisbol estadounidense en el siglo XIX: era el cupón que entregaban si el partido se suspendía por lluvia.',
                ],
            ],
            [
                'category_slug' => 'english-us',
                'term_en' => 'Bummer',
                'translation_es' => 'Qué lástima / qué pena',
                'phonetic' => '/ˈbʌmər/',
                'cefr_level' => 'B1',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'The concert got canceled? Oh, what a bummer!',
                'example_es' => '¿Se canceló el concierto? ¡Oh, qué lástima!',
                'metadata' => [
                    'uk_equivalent' => 'What a shame / Gutted',
                    'fun_fact' => 'Muy cotidiano en Estados Unidos para expresar decepción de manera informal.',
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
                'example_es' => 'Ese café helado me costó solo tres dólares.',
                'metadata' => [
                    'uk_equivalent' => 'Quid (para libras)',
                    'fun_fact' => 'Proviene de "buckskin" (piel de ciervo), usada como moneda de intercambio en la época colonial.',
                ],
            ],
            [
                'category_slug' => 'english-us',
                'term_en' => 'Hang out',
                'translation_es' => 'Pasar el rato / reunirse',
                'phonetic' => '/hæŋ aʊt/',
                'cefr_level' => 'A2',
                'country_code' => 'US',
                'accent_code' => 'en-US',
                'example_en' => 'Do you want to hang out at the park this afternoon?',
                'example_es' => '¿Quieres pasar el rato en el parque esta tarde?',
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
                'translation_es' => 'Gracias / salud / adiós (informal)',
                'phonetic' => '/tʃɪəz/',
                'cefr_level' => 'A2',
                'country_code' => 'GB',
                'accent_code' => 'en-GB',
                'example_en' => 'Cheers for helping me carry these bags, mate.',
                'example_es' => 'Gracias por ayudarme a llevar estas bolsas, amigo.',
                'metadata' => [
                    'us_equivalent' => 'Thanks / Bye',
                    'fun_fact' => 'En Reino Unido no solo sirve para brindar: se usa constantemente como "gracias" o despedida en correos.',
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
                'example_es' => 'Había una fila enorme afuera de la panadería esta mañana.',
                'metadata' => [
                    'us_equivalent' => 'Line',
                    'fun_fact' => 'Aunque tiene cinco letras, se pronuncia igual que la letra "Q": las últimas cuatro son mudas.',
                ],
            ],
            [
                'category_slug' => 'english-gb',
                'term_en' => 'Gutted',
                'translation_es' => 'Desolado / muy decepcionado',
                'phonetic' => '/ˈɡʌtɪd/',
                'cefr_level' => 'B2',
                'country_code' => 'GB',
                'accent_code' => 'en-GB',
                'example_en' => 'I was gutted when our team lost in the last minute.',
                'example_es' => 'Me sentí muy decepcionado cuando nuestro equipo perdió en el último minuto.',
                'metadata' => [
                    'us_equivalent' => 'Devastated / Bummed out',
                    'fun_fact' => 'Expresión británica clásica muy común al hablar de deportes o malas noticias.',
                ],
            ],
            [
                'category_slug' => 'english-gb',
                'term_en' => 'Cheeky',
                'translation_es' => 'Atrevido / pícaro / descarado con gracia',
                'phonetic' => '/ˈtʃiːki/',
                'cefr_level' => 'B2',
                'country_code' => 'GB',
                'accent_code' => 'en-GB',
                'example_en' => 'Fancy a cheeky Nando\'s after work?',
                'example_es' => '¿Te apetece darnos un gusto y comer algo rico después del trabajo?',
                'metadata' => [
                    'us_equivalent' => 'Sassy / Playfully bold',
                    'fun_fact' => 'En Reino Unido se usa con humor para referirse a un capricho espontáneo, como "a cheeky pint".',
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
                'example_es' => '¡Nos vemos esta tarde en la playa!',
                'metadata' => [
                    'us_equivalent' => 'Afternoon',
                    'fun_fact' => 'En Australia es muy habitual acortar palabras y terminarlas en "-o" (arvo, servo, bottle-o).',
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
                'translation_es' => 'No hay problema / de nada / no te preocupes',
                'phonetic' => '/noʊ ˈwʌriz/',
                'cefr_level' => 'A1',
                'country_code' => 'AU',
                'accent_code' => 'en-AU',
                'example_en' => 'Thanks for sending the file! — No worries, mate.',
                'example_es' => '¡Gracias por enviar el archivo! — No hay problema, amigo.',
                'metadata' => [
                    'us_equivalent' => 'You\'re welcome / No problem',
                    'fun_fact' => 'Nació en Australia en los años 60 y hoy se utiliza en todo el mundo angloparlante.',
                ],
            ],
            [
                'category_slug' => 'english-au',
                'term_en' => 'Heaps',
                'translation_es' => 'Muchísimo / un montón',
                'phonetic' => '/hiːps/',
                'cefr_level' => 'B1',
                'country_code' => 'AU',
                'accent_code' => 'en-AU',
                'example_en' => 'Thanks heaps for showing us around Melbourne.',
                'example_es' => 'Muchas gracias por mostrarnos Melbourne.',
                'metadata' => [
                    'us_equivalent' => 'A lot / Tons',
                    'fun_fact' => 'En Australia se usa incluso antes de adjetivos: "heaps good" (muy bueno).',
                ],
            ],

            // =========================================================================
            // MUNDO: Inglés de Irlanda (english-ie)
            // =========================================================================
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Craic',
                'translation_es' => 'Diversión / buen ambiente / novedades',
                'phonetic' => '/kræk/',
                'cefr_level' => 'B2',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'What\'s the craic? Haven\'t seen you in ages!',
                'example_es' => '¿Qué tal? ¿Qué hay de nuevo? ¡Hace muchísimo que no te veo!',
                'metadata' => [
                    'us_equivalent' => 'Fun / What\'s up?',
                    'fun_fact' => 'Se pronuncia "crack" y es probablemente la palabra más icónica del inglés irlandés.',
                ],
            ],
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Grand',
                'translation_es' => 'Bien / perfecto / sin problema',
                'phonetic' => '/ɡrænd/',
                'cefr_level' => 'B1',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'Don\'t worry about being five minutes late, you\'re grand.',
                'example_es' => 'No te preocupes por llegar cinco minutos tarde, no pasa nada.',
                'metadata' => [
                    'us_equivalent' => 'Fine / All good',
                    'fun_fact' => 'En Irlanda "grand" no significa lujoso, sino simplemente "bien" o "sin inconvenientes".',
                ],
            ],
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Deadly',
                'translation_es' => 'Genial / fantástico / increíble',
                'phonetic' => '/ˈdedli/',
                'cefr_level' => 'B2',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'That live band at the pub was absolutely deadly!',
                'example_es' => '¡Esa banda en vivo en el pub fue fantástica!',
                'metadata' => [
                    'us_equivalent' => 'Awesome / Amazing',
                    'fun_fact' => 'Muy típico de Dublín: aunque literalmente es "mortal", en el habla informal irlandesa es completamente positivo.',
                ],
            ],
            [
                'category_slug' => 'english-ie',
                'term_en' => 'Eejit',
                'translation_es' => 'Tonto / despistado (en tono afectuoso)',
                'phonetic' => '/ˈiːdʒɪt/',
                'cefr_level' => 'B2',
                'country_code' => 'IE',
                'accent_code' => 'en-IE',
                'example_en' => 'I left my keys inside the house like a complete eejit.',
                'example_es' => 'Me dejé las llaves dentro de casa como un completo despistado.',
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
                'example_es' => 'Toma tu gorro de lana, afuera hace diez grados bajo cero.',
                'metadata' => [
                    'us_equivalent' => 'Beanie',
                    'fun_fact' => 'Proviene del francés canadiense y es la forma estándar en todo Canadá.',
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
                'example_es' => '¿Puedo pedir un café mediano con doble crema y doble azúcar, por favor?',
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
                'example_es' => '¿Tienes una moneda de un dólar para el carrito del supermercado?',
                'metadata' => [
                    'us_equivalent' => 'One-dollar coin',
                    'fun_fact' => 'Se llama así por el ave acuática ("loon") grabada en la moneda; la de 2 dólares se llama "toonie".',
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
                'example_es' => 'Disculpe, ¿dónde está el baño más cercano?',
                'metadata' => [
                    'us_equivalent' => 'Restroom',
                    'fun_fact' => 'Mientras en Estados Unidos dicen "restroom" y en Reino Unido "toilets/loo", en Canadá los letreros siempre dicen "Washroom".',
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
                    'fun_fact' => 'En inglés existe la frase "It\'s all Greek to me" para decir "no entiendo nada en absoluto".',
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
                    'fun_fact' => 'Atención a la acentuación: "Ja-PAN" lleva el acento al final, igual que "Japa-NESE".',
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
                'example_es' => 'Los pierogi polacos son deliciosos.',
                'metadata' => [
                    'demonym' => 'Polish',
                    'demonym_es' => 'polaco / polaca',
                    'demonym_phonetic' => '/ˈpoʊlɪʃ/',
                    'capital' => 'Warsaw',
                    'fun_fact' => 'Con mayúscula "Polish" (/ˈpoʊlɪʃ/) es polaco; con minúscula "polish" (/ˈpɒlɪʃ/) es pulir o lustrar.',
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
                'example_es' => 'La historia del antiguo Egipto fascina a viajeros de todo el mundo.',
                'metadata' => [
                    'demonym' => 'Egyptian',
                    'demonym_es' => 'egipcio / egipcia',
                    'demonym_phonetic' => '/ɪˈdʒɪpʃən/',
                    'capital' => 'Cairo',
                    'fun_fact' => 'Observa cómo cambia la primera vocal: "E-gypt" empieza con /iː/, pero "E-gyp-tian" empieza con /ɪ/.',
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
                    'fun_fact' => 'En inglés se escribe con "z" sonora (/z/) y una sola "l" en "Brazilian".',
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
