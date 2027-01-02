<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Word;
use Illuminate\Database\Seeder;

class EmotionsWordsSeeder extends Seeder
{
    /**
     * Carga 50 palabras del tema "Emociones" (niveles A1 a C2).
     */
    public function run(): void
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'emotions'],
            [
                'name' => 'Emociones',
                'type' => 'topic',
                'icon' => '😊',
            ]
        );

        $words = [
            // =========================================================================
            // NIVEL A1 (12 palabras — emociones básicas)
            // =========================================================================
            [
                'term_en' => 'Happy',
                'translation_es' => 'Feliz / contento/a',
                'phonetic' => '/ˈhæpi/',
                'cefr_level' => 'A1',
                'example_en' => 'I am so happy to see you again.',
                'example_es' => 'Estoy muy feliz de volver a verte.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Proviene del inglés antiguo "hap" (suerte), la misma raíz de "happen" (suceder).',
                ],
            ],
            [
                'term_en' => 'Sad',
                'translation_es' => 'Triste',
                'phonetic' => '/sæd/',
                'cefr_level' => 'A1',
                'example_en' => 'That movie had a really sad ending.',
                'example_es' => 'Esa película tuvo un final muy triste.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'En inglés antiguo significaba "lleno" o "satisfecho", y con los siglos pasó a significar "pesado de ánimo".',
                ],
            ],
            [
                'term_en' => 'Angry',
                'translation_es' => 'Enojado/a',
                'phonetic' => '/ˈæŋɡri/',
                'cefr_level' => 'A1',
                'example_en' => 'Try not to send messages when you are angry.',
                'example_es' => 'Intenta no enviar mensajes cuando estés enojado.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Se suele usar "angry with" o "angry at" con personas, y "angry about" con situaciones.',
                ],
            ],
            [
                'term_en' => 'Tired',
                'translation_es' => 'Cansado/a',
                'phonetic' => '/ˈtaɪərd/',
                'cefr_level' => 'A1',
                'example_en' => 'She felt tired after working ten hours straight.',
                'example_es' => 'Se sintió cansada después de trabajar diez horas seguidas.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'No confundir con "tiring" (agotador): las personas se sienten "tired", las actividades son "tiring".',
                ],
            ],
            [
                'term_en' => 'Scared',
                'translation_es' => 'Asustado/a',
                'phonetic' => '/skerd/',
                'cefr_level' => 'A1',
                'example_en' => 'My dog gets scared whenever there are fireworks.',
                'example_es' => 'Mi perro se asusta cada vez que hay fuegos artificiales.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Para decir "tener miedo de algo" se usa la preposición "of": "scared of heights".',
                ],
            ],
            [
                'term_en' => 'Excited',
                'translation_es' => 'Emocionado/a / entusiasmado/a',
                'phonetic' => '/ɪkˈsaɪtɪd/',
                'cefr_level' => 'A1',
                'example_en' => 'We are really excited about our trip next month.',
                'example_es' => 'Estamos muy entusiasmados por nuestro viaje del próximo mes.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Es un falso amigo frecuente: en inglés cotidiano significa entusiasmado/ilusionado, casi nunca con connotación sexual.',
                ],
            ],
            [
                'term_en' => 'Bored',
                'translation_es' => 'Aburrido/a',
                'phonetic' => '/bɔːrd/',
                'cefr_level' => 'A1',
                'example_en' => 'I get bored quickly when I have to wait in line.',
                'example_es' => 'Me aburro rápido cuando tengo que esperar en una fila.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Atención a "-ed" vs "-ing": "I\'m bored" (estoy aburrido) no es lo mismo que "I\'m boring" (soy aburrido).',
                ],
            ],
            [
                'term_en' => 'Surprised',
                'translation_es' => 'Sorprendido/a',
                'phonetic' => '/sərˈpraɪzd/',
                'cefr_level' => 'A1',
                'example_en' => 'I was surprised by how warm the weather was.',
                'example_es' => 'Me sorprendió lo cálido que estaba el clima.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'En conversación rápida, la primera "r" de "surprised" suele suavizarse mucho.',
                ],
            ],
            [
                'term_en' => 'Worried',
                'translation_es' => 'Preocupado/a',
                'phonetic' => '/ˈwɜːrid/',
                'cefr_level' => 'A1',
                'example_en' => 'Don\'t be worried, everything is going to work out.',
                'example_es' => 'No te preocupes, todo va a salir bien.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Siempre va acompañado de "about" cuando mencionas el motivo: "worried about the exam".',
                ],
            ],
            [
                'term_en' => 'Calm',
                'translation_es' => 'Tranquilo/a / calmado/a',
                'phonetic' => '/kɑːm/',
                'cefr_level' => 'A1',
                'example_en' => 'Take a deep breath and stay calm.',
                'example_es' => 'Respira profundo y mantén la calma.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'La letra "l" es muda en la pronunciación estándar: se dice /kɑːm/, igual que en "palm".',
                ],
            ],
            [
                'term_en' => 'Shy',
                'translation_es' => 'Tímido/a',
                'phonetic' => '/ʃaɪ/',
                'cefr_level' => 'A1',
                'example_en' => 'He used to be shy, but now he loves speaking in public.',
                'example_es' => 'Antes era tímido, pero ahora le encanta hablar en público.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'El phrasal verb "shy away from" significa evitar algo por inseguridad o cautela.',
                ],
            ],
            [
                'term_en' => 'Proud',
                'translation_es' => 'Orgulloso/a',
                'phonetic' => '/praʊd/',
                'cefr_level' => 'A1',
                'example_en' => 'You should be really proud of your progress.',
                'example_es' => 'Deberías estar muy orgulloso de tu progreso.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Se construye con "of": "proud of you"; su sustantivo relacionado es "pride" (orgullo).',
                ],
            ],

            // =========================================================================
            // NIVEL A2 (12 palabras — estados cotidianos)
            // =========================================================================
            [
                'term_en' => 'Nervous',
                'translation_es' => 'Nervioso/a',
                'phonetic' => '/ˈnɜːrvəs/',
                'cefr_level' => 'A2',
                'example_en' => 'I always feel a bit nervous before a job interview.',
                'example_es' => 'Siempre me siento un poco nervioso antes de una entrevista laboral.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'En inglés suele combinarse con "about": "nervous about flying" (nervioso por volar).',
                ],
            ],
            [
                'term_en' => 'Confused',
                'translation_es' => 'Confundido/a',
                'phonetic' => '/kənˈfjuːzd/',
                'cefr_level' => 'A2',
                'example_en' => 'I\'m a little confused about which train we need to take.',
                'example_es' => 'Estoy un poco confundido sobre qué tren debemos tomar.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Recuerda la regla: si algo es difícil de entender es "confusing", y tú te sientes "confused".',
                ],
            ],
            [
                'term_en' => 'Lonely',
                'translation_es' => 'Solo/a (sensación de soledad)',
                'phonetic' => '/ˈloʊnli/',
                'cefr_level' => 'A2',
                'example_en' => 'Moving to a new city can feel lonely at first.',
                'example_es' => 'Mudarse a una ciudad nueva puede sentirse solitario al principio.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Diferencia clave: "alone" es el hecho físico de estar sin compañía; "lonely" es el sentimiento de soledad.',
                ],
            ],
            [
                'term_en' => 'Jealous',
                'translation_es' => 'Celoso/a',
                'phonetic' => '/ˈdʒeləs/',
                'cefr_level' => 'A2',
                'example_en' => 'Don\'t be jealous, you\'ll get your turn soon too.',
                'example_es' => 'No te pongas celoso, pronto te tocará a ti también.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'En inglés coloquial se usa a menudo de forma amistosa para decir "¡qué envidia sana!": "I\'m so jealous!".',
                ],
            ],
            [
                'term_en' => 'Upset',
                'translation_es' => 'Molesto/a / disgustado/a',
                'phonetic' => '/ʌpˈset/',
                'cefr_level' => 'A2',
                'example_en' => 'She was upset because nobody remembered to call her.',
                'example_es' => 'Estaba disgustada porque nadie se acordó de llamarla.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Cubre tanto tristeza como enojo leve; además, "an upset stomach" significa malestar estomacal.',
                ],
            ],
            [
                'term_en' => 'Glad',
                'translation_es' => 'Contento/a / alegre',
                'phonetic' => '/ɡlæd/',
                'cefr_level' => 'A2',
                'example_en' => 'I\'m really glad we decided to come today.',
                'example_es' => 'Me alegro mucho de que hayamos decidido venir hoy.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'A diferencia de "happy", casi nunca se coloca antes de un sustantivo (se dice "I\'m glad", no "a glad person").',
                ],
            ],
            [
                'term_en' => 'Afraid',
                'translation_es' => 'Temeroso/a / con miedo',
                'phonetic' => '/əˈfreɪd/',
                'cefr_level' => 'A2',
                'example_en' => 'Don\'t be afraid to make mistakes when speaking English.',
                'example_es' => 'No tengas miedo de cometer errores al hablar inglés.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'La frase "I\'m afraid..." también sirve como forma cortés de dar una mala noticia: "I\'m afraid we\'re out of coffee".',
                ],
            ],
            [
                'term_en' => 'Sleepy',
                'translation_es' => 'Con sueño / somnoliento/a',
                'phonetic' => '/ˈsliːpi/',
                'cefr_level' => 'A2',
                'example_en' => 'A heavy lunch always makes me feel sleepy.',
                'example_es' => 'Un almuerzo pesado siempre me da sueño.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'También se usa para describir pueblos muy tranquilos: "a sleepy coastal town".',
                ],
            ],
            [
                'term_en' => 'Cheerful',
                'translation_es' => 'Alegre / animado/a',
                'phonetic' => '/ˈtʃɪrfəl/',
                'cefr_level' => 'A2',
                'example_en' => 'The barista greeted everyone with a cheerful smile.',
                'example_es' => 'El barista saludó a todos con una sonrisa alegre.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Viene de "cheer" (ánimo/alegría), misma raíz del phrasal verb "cheer up" (animarse).',
                ],
            ],
            [
                'term_en' => 'Frightened',
                'translation_es' => 'Espantado/a / asustado/a',
                'phonetic' => '/ˈfraɪtənd/',
                'cefr_level' => 'A2',
                'example_en' => 'The loud thunder left the children frightened.',
                'example_es' => 'El trueno fuerte dejó a los niños asustados.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Es un poco más formal o intenso que "scared"; la "gh" en el medio es muda.',
                ],
            ],
            [
                'term_en' => 'Pleased',
                'translation_es' => 'Satisfecho/a / complacido/a',
                'phonetic' => '/pliːzd/',
                'cefr_level' => 'A2',
                'example_en' => 'We are very pleased with the final result.',
                'example_es' => 'Estamos muy satisfechos con el resultado final.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'En saludos corteses, "Pleased to meet you" es un equivalente elegante de "Nice to meet you".',
                ],
            ],
            [
                'term_en' => 'Stressed',
                'translation_es' => 'Estresado/a',
                'phonetic' => '/strest/',
                'cefr_level' => 'A2',
                'example_en' => 'Going for a short walk helps when I feel stressed.',
                'example_es' => 'Salir a caminar un rato ayuda cuando me siento estresado.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'En inglés cotidiano suele reforzarse como "stressed out" para expresar estrés acumulado.',
                ],
            ],

            // =========================================================================
            // NIVEL B1 (10 palabras — matices frecuentes)
            // =========================================================================
            [
                'term_en' => 'Anxious',
                'translation_es' => 'Ansioso/a',
                'phonetic' => '/ˈæŋkʃəs/',
                'cefr_level' => 'B1',
                'example_en' => 'He felt anxious while waiting for the medical results.',
                'example_es' => 'Se sintió ansioso mientras esperaba los resultados médicos.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Atención: casi siempre expresa preocupación o inquietud; si quieres decir "con muchas ganas", es mejor usar "eager".',
                ],
            ],
            [
                'term_en' => 'Disappointed',
                'translation_es' => 'Decepcionado/a',
                'phonetic' => '/ˌdɪsəˈpɔɪntɪd/',
                'cefr_level' => 'B1',
                'example_en' => 'Fans were disappointed when the concert was canceled.',
                'example_es' => 'Los fans quedaron decepcionados cuando se canceló el concierto.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Cuidado con la ortografía: lleva una sola "s" y doble "p" (dis-ap-pointed).',
                ],
            ],
            [
                'term_en' => 'Embarrassed',
                'translation_es' => 'Avergonzado/a',
                'phonetic' => '/ɪmˈbærəst/',
                'cefr_level' => 'B1',
                'example_en' => 'I felt so embarrassed when I forgot her name.',
                'example_es' => 'Me sentí muy avergonzado cuando olvidé su nombre.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Falso amigo clásico: no significa "embarazada" (eso es "pregnant"). Lleva doble "r" y doble "s".',
                ],
            ],
            [
                'term_en' => 'Relieved',
                'translation_es' => 'Aliviado/a',
                'phonetic' => '/rɪˈliːvd/',
                'cefr_level' => 'B1',
                'example_en' => 'I was so relieved when I finally found my passport.',
                'example_es' => 'Sentí un gran alivio cuando por fin encontré mi pasaporte.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Su sustantivo es "relief" (alivio), muy usado en la exclamación "What a relief!" (¡Qué alivio!).',
                ],
            ],
            [
                'term_en' => 'Frustrated',
                'translation_es' => 'Frustrado/a',
                'phonetic' => '/ˈfrʌstreɪtɪd/',
                'cefr_level' => 'B1',
                'example_en' => 'She got frustrated after trying the same password five times.',
                'example_es' => 'Se frustró después de probar la misma contraseña cinco veces.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Mucha gente omite la primera "r" al hablar rápido, pero la pronunciación estándar conserva ambas: /ˈfrʌstreɪtɪd/.',
                ],
            ],
            [
                'term_en' => 'Guilty',
                'translation_es' => 'Culpable',
                'phonetic' => '/ˈɡɪlti/',
                'cefr_level' => 'B1',
                'example_en' => 'I felt guilty for eating the last slice of cake.',
                'example_es' => 'Me sentí culpable por comerme la última porción de torta.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'La expresión "guilty pleasure" describe un gusto que disfrutas mucho aunque te dé un poco de vergüenza admitirlo.',
                ],
            ],
            [
                'term_en' => 'Hopeful',
                'translation_es' => 'Esperanzado/a',
                'phonetic' => '/ˈhoʊpfəl/',
                'cefr_level' => 'B1',
                'example_en' => 'Despite the rain, we remained hopeful about the weekend.',
                'example_es' => 'A pesar de la lluvia, seguimos esperanzados con el fin de semana.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Su antónimo directo cambia el sufijo a "-less": "hopeless" (sin esperanza).',
                ],
            ],
            [
                'term_en' => 'Homesick',
                'translation_es' => 'Con nostalgia de casa / extrañando su hogar',
                'phonetic' => '/ˈhoʊmsɪk/',
                'cefr_level' => 'B1',
                'example_en' => 'After three months abroad, he started feeling homesick.',
                'example_es' => 'Después de tres meses en el exterior, empezó a extrañar su hogar.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'El inglés resume en una sola palabra ("home" + "sick") la tristeza de estar lejos de casa o del país propio.',
                ],
            ],
            [
                'term_en' => 'Annoyed',
                'translation_es' => 'Irritado/a / fastidiado/a',
                'phonetic' => '/əˈnɔɪd/',
                'cefr_level' => 'B1',
                'example_en' => 'He looked annoyed by the constant notifications.',
                'example_es' => 'Se veía fastidiado por las notificaciones constantes.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Es menos intenso que "angry": ideal para molestias cotidianas como el ruido o el tráfico.',
                ],
            ],
            [
                'term_en' => 'Delighted',
                'translation_es' => 'Encantado/a',
                'phonetic' => '/dɪˈlaɪtɪd/',
                'cefr_level' => 'B1',
                'example_en' => 'We would be delighted to host you next Friday.',
                'example_es' => 'Estaríamos encantados de recibirte el próximo viernes.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Es un adjetivo "extremo" (como "freezing" o "exhausted"): se combina con "absolutely" o "really", no con "very".',
                ],
            ],

            // =========================================================================
            // NIVEL B2 (8 palabras — intensidad y precisión)
            // =========================================================================
            [
                'term_en' => 'Furious',
                'translation_es' => 'Furioso/a',
                'phonetic' => '/ˈfjʊriəs/',
                'cefr_level' => 'B2',
                'example_en' => 'The passengers were furious after the airline lost their bags.',
                'example_es' => 'Los pasajeros estaban furiosos después de que la aerolínea perdiera sus valijas.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Equivale a "extremely angry"; por ser un adjetivo extremo, suena más natural decir "absolutely furious".',
                ],
            ],
            [
                'term_en' => 'Terrified',
                'translation_es' => 'Aterrado/a',
                'phonetic' => '/ˈterɪfaɪd/',
                'cefr_level' => 'B2',
                'example_en' => 'She used to be terrified of spiders as a kid.',
                'example_es' => 'De niña le tenía pánico a las arañas.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Representa el grado más alto en la escala del miedo: scared → frightened → terrified.',
                ],
            ],
            [
                'term_en' => 'Thrilled',
                'translation_es' => 'Fascinado/a / muy entusiasmado/a',
                'phonetic' => '/θrɪld/',
                'cefr_level' => 'B2',
                'example_en' => 'I\'m thrilled to announce that we launched the app today!',
                'example_es' => '¡Me entusiasma muchísimo anunciar que lanzamos la app hoy!',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Es muy habitual en anuncios positivos y mensajes profesionales donde "happy" queda demasiado simple.',
                ],
            ],
            [
                'term_en' => 'Ashamed',
                'translation_es' => 'Avergonzado/a (por culpa o arrepentimiento)',
                'phonetic' => '/əˈʃeɪmd/',
                'cefr_level' => 'B2',
                'example_en' => 'He felt ashamed of how rudely he had spoken.',
                'example_es' => 'Se sintió avergonzado por lo grosero que había hablado.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'A diferencia de "embarrassed" (bochorno social), "ashamed" implica culpa moral o arrepentimiento profundo.',
                ],
            ],
            [
                'term_en' => 'Envious',
                'translation_es' => 'Envidioso/a',
                'phonetic' => '/ˈenviəs/',
                'cefr_level' => 'B2',
                'example_en' => 'Try to admire others\' success without feeling envious.',
                'example_es' => 'Intenta admirar el éxito de los demás sin sentir envidia.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Técnicamente, "envious" es desear lo que otro tiene, mientras que "jealous" es temer perder lo que ya es tuyo.',
                ],
            ],
            [
                'term_en' => 'Heartbroken',
                'translation_es' => 'Con el corazón roto / desconsolado/a',
                'phonetic' => '/ˈhɑːrtˌbroʊkən/',
                'cefr_level' => 'B2',
                'example_en' => 'They were heartbroken when their old family bakery closed.',
                'example_es' => 'Quedaron desconsolados cuando cerró su antigua panadería familiar.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'No se limita a rupturas amorosas: se usa ante cualquier pérdida o decepción muy profunda.',
                ],
            ],
            [
                'term_en' => 'Miserable',
                'translation_es' => 'Desdichado/a / muy triste',
                'phonetic' => '/ˈmɪzərəbəl/',
                'cefr_level' => 'B2',
                'example_en' => 'Having a cold during vacation made me feel miserable.',
                'example_es' => 'Resfriarme durante las vacaciones me hizo sentir fatal.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'En inglés británico también se usa mucho para el mal tiempo: "miserable weather" (clima horrible).',
                ],
            ],
            [
                'term_en' => 'Content',
                'translation_es' => 'Satisfecho/a / en paz',
                'phonetic' => '/kənˈtent/',
                'cefr_level' => 'B2',
                'example_en' => 'She felt completely content reading by the window.',
                'example_es' => 'Se sentía completamente en paz leyendo junto a la ventana.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Cambia de significado según el acento: /kənˈtent/ (adjetivo: satisfecho) vs /ˈkɑːntent/ (sustantivo: contenido).',
                ],
            ],

            // =========================================================================
            // NIVEL C1 (5 palabras — emociones complejas)
            // =========================================================================
            [
                'term_en' => 'Nostalgic',
                'translation_es' => 'Nostálgico/a',
                'phonetic' => '/nɑːˈstældʒɪk/',
                'cefr_level' => 'C1',
                'example_en' => 'Hearing that song from the 2000s made everyone nostalgic.',
                'example_es' => 'Escuchar esa canción de los 2000 puso nostálgicos a todos.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Proviene del griego "nostos" (regreso a casa) y "algos" (dolor).',
                ],
            ],
            [
                'term_en' => 'Elated',
                'translation_es' => 'Eufórico/a / radiante de alegría',
                'phonetic' => '/ɪˈleɪtɪd/',
                'cefr_level' => 'C1',
                'example_en' => 'The whole team was elated after winning the championship.',
                'example_es' => 'Todo el equipo estaba radiante de alegría tras ganar el campeonato.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Deriva del latín "elatus" (elevado), como si la alegría te hiciera flotar.',
                ],
            ],
            [
                'term_en' => 'Apprehensive',
                'translation_es' => 'Aprensivo/a / inquieto/a por lo que viene',
                'phonetic' => '/ˌæprɪˈhensɪv/',
                'cefr_level' => 'C1',
                'example_en' => 'Many residents felt apprehensive about the upcoming storm.',
                'example_es' => 'Muchos vecinos se sentían inquietos por la tormenta que se acercaba.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Es más sutil y formal que "nervous": expresa temor anticipado ante un cambio o riesgo futuro.',
                ],
            ],
            [
                'term_en' => 'Bittersweet',
                'translation_es' => 'Agridulce',
                'phonetic' => '/ˌbɪtərˈswiːt/',
                'cefr_level' => 'C1',
                'example_en' => 'Graduating from university was a bittersweet moment.',
                'example_es' => 'Graduarse de la universidad fue un momento agridulce.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Une "bitter" (amargo) y "sweet" (dulce) para describir felicidad mezclada con tristeza o despedida.',
                ],
            ],
            [
                'term_en' => 'Indifferent',
                'translation_es' => 'Indiferente',
                'phonetic' => '/ɪnˈdɪfrənt/',
                'cefr_level' => 'C1',
                'example_en' => 'He seemed completely indifferent to the outcome of the match.',
                'example_es' => 'Parecía completamente indiferente al resultado del partido.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Se usa con la preposición "to": "indifferent to criticism" (indiferente a las críticas).',
                ],
            ],

            // =========================================================================
            // NIVEL C2 (3 palabras — matices avanzados y literarios)
            // =========================================================================
            [
                'term_en' => 'Wistful',
                'translation_es' => 'Añorante / con nostalgia melancólica',
                'phonetic' => '/ˈwɪstfəl/',
                'cefr_level' => 'C2',
                'example_en' => 'She gave a wistful smile while looking at her childhood photos.',
                'example_es' => 'Esbozó una sonrisa melancólica al mirar sus fotos de la infancia.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Combina añoranza suave con la conciencia de que aquello que se recuerda ya no puede volver.',
                ],
            ],
            [
                'term_en' => 'Despondent',
                'translation_es' => 'Abatido/a / desalentado/a',
                'phonetic' => '/dɪˈspɑːndənt/',
                'cefr_level' => 'C2',
                'example_en' => 'After months of rejections, he began to grow despondent.',
                'example_es' => 'Tras meses de rechazos, empezó a sentirse abatido.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Proviene del latín "despondere" (perder el ánimo o renunciar); describe un desánimo mucho más profundo que "sad".',
                ],
            ],
            [
                'term_en' => 'Jubilant',
                'translation_es' => 'Jubiloso/a / exultante',
                'phonetic' => '/ˈdʒuːbɪlənt/',
                'cefr_level' => 'C2',
                'example_en' => 'Jubilant crowds filled the main square after the victory.',
                'example_es' => 'Multitudes exultantes llenaron la plaza principal tras la victoria.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Viene del latín "jubilare" (gritar de alegría); suele describir celebraciones grandes y colectivas.',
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
