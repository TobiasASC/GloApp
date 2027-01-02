<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Word;
use Illuminate\Database\Seeder;

class PeopleWordsSeeder extends Seeder
{
    /**
     * Carga 50 palabras del tema "Personas" (niveles A1 a C2).
     */
    public function run(): void
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'people'],
            [
                'name' => 'Personas',
                'type' => 'topic',
                'icon' => '👥',
            ]
        );

        $words = [
            // =========================================================================
            // NIVEL A1 (14 palabras — familia directa, roles y personas básicas)
            // =========================================================================
            [
                'term_en' => 'Mother',
                'translation_es' => 'Madre / mamá',
                'phonetic' => '/ˈmʌðər/',
                'cefr_level' => 'A1',
                'example_en' => 'My mother taught me how to cook pasta from scratch.',
                'example_es' => 'Mi madre me enseñó a cocinar pasta casera.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En el trato diario se dice "Mom" en EE. UU. y "Mum" en Reino Unido y Australia.',
                ],
            ],
            [
                'term_en' => 'Father',
                'translation_es' => 'Padre / papá',
                'phonetic' => '/ˈfɑːðər/',
                'cefr_level' => 'A1',
                'example_en' => 'His father works as an architect downtown.',
                'example_es' => 'Su padre trabaja como arquitecto en el centro.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Su forma cariñosa habitual es "Dad", y en plural "forefathers" significa antepasados.',
                ],
            ],
            [
                'term_en' => 'Brother',
                'translation_es' => 'Hermano',
                'phonetic' => '/ˈbrʌðər/',
                'cefr_level' => 'A1',
                'example_en' => 'My younger brother just moved into his first apartment.',
                'example_es' => 'Mi hermano menor acaba de mudarse a su primer departamento.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés no se usa "brothers" para referirse a hermanos y hermanas juntos: para eso existe "siblings".',
                ],
            ],
            [
                'term_en' => 'Sister',
                'translation_es' => 'Hermana',
                'phonetic' => '/ˈsɪstər/',
                'cefr_level' => 'A1',
                'example_en' => 'I call my sister every Sunday afternoon.',
                'example_es' => 'Llamo a mi hermana todos los domingos por la tarde.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés informal se acorta a "sis", igual que "brother" a "bro".',
                ],
            ],
            [
                'term_en' => 'Son',
                'translation_es' => 'Hijo',
                'phonetic' => '/sʌn/',
                'cefr_level' => 'A1',
                'example_en' => 'Their son started learning piano at age six.',
                'example_es' => 'Su hijo empezó a aprender piano a los seis años.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Se pronuncia exactamente igual que "sun" (sol): /sʌn/.',
                ],
            ],
            [
                'term_en' => 'Daughter',
                'translation_es' => 'Hija',
                'phonetic' => '/ˈdɔːtər/',
                'cefr_level' => 'A1',
                'example_en' => 'Her daughter loves reading science fiction novels.',
                'example_es' => 'A su hija le encanta leer novelas de ciencia ficción.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Las letras "gh" son mudas y la palabra rima con "water" en inglés estadounidense.',
                ],
            ],
            [
                'term_en' => 'Baby',
                'translation_es' => 'Bebé',
                'phonetic' => '/ˈbeɪbi/',
                'cefr_level' => 'A1',
                'example_en' => 'Please speak softly because the baby just fell asleep.',
                'example_es' => 'Por favor habla bajito porque el bebé se acaba de dormir.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Para un recién nacido de pocos días o semanas se usa el compuesto "newborn".',
                ],
            ],
            [
                'term_en' => 'Child',
                'translation_es' => 'Niño/a',
                'phonetic' => '/tʃaɪld/',
                'cefr_level' => 'A1',
                'example_en' => 'As a child, I spent every summer at my grandparents\' house.',
                'example_es' => 'De niño pasaba todos los veranos en la casa de mis abuelos.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Tiene plural irregular y cambia la vocal: un "child" (/tʃaɪld/), varios "children" (/ˈtʃɪldrən/).',
                ],
            ],
            [
                'term_en' => 'Friend',
                'translation_es' => 'Amigo/a',
                'phonetic' => '/frend/',
                'cefr_level' => 'A1',
                'example_en' => 'A close friend helped me prepare for the move.',
                'example_es' => 'Un amigo cercano me ayudó a preparar la mudanza.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Aunque se escribe "ie", la "i" no suena: se pronuncia /frend/.',
                ],
            ],
            [
                'term_en' => 'Neighbor',
                'translation_es' => 'Vecino/a',
                'phonetic' => '/ˈneɪbər/',
                'cefr_level' => 'A1',
                'example_en' => 'Our neighbor watered our plants while we were away.',
                'example_es' => 'Nuestro vecino regó las plantas mientras estuvimos de viaje.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'uk_equivalent' => 'Neighbour',
                    'fun_fact' => 'En inglés británico, australiano y canadiense se escribe con "u": "neighbour".',
                ],
            ],
            [
                'term_en' => 'Teacher',
                'translation_es' => 'Profesor/a / docente',
                'phonetic' => '/ˈtiːtʃər/',
                'cefr_level' => 'A1',
                'example_en' => 'A great teacher makes difficult topics feel approachable.',
                'example_es' => 'Un buen docente hace que los temas difíciles parezcan accesibles.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En la universidad suele usarse "professor" o "lecturer", mientras que "teacher" domina en escuela e idiomas.',
                ],
            ],
            [
                'term_en' => 'Boss',
                'translation_es' => 'Jefe/a',
                'phonetic' => '/bɔːs/',
                'cefr_level' => 'A1',
                'example_en' => 'My boss gave the team Friday afternoon off.',
                'example_es' => 'Mi jefe le dio al equipo la tarde del viernes libre.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Proviene del neerlandés "baas" (maestro/amo), adoptado en Nueva York en el siglo XVII.',
                ],
            ],
            [
                'term_en' => 'Man',
                'translation_es' => 'Hombre',
                'phonetic' => '/mæn/',
                'cefr_level' => 'A1',
                'example_en' => 'The man at the counter recommended the house coffee.',
                'example_es' => 'El hombre del mostrador recomendó el café de la casa.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Su plural irregular es "men" (/men/), nunca "mans".',
                ],
            ],
            [
                'term_en' => 'Woman',
                'translation_es' => 'Mujer',
                'phonetic' => '/ˈwʊmən/',
                'cefr_level' => 'A1',
                'example_en' => 'She is the first woman to lead the research center.',
                'example_es' => 'Es la primera mujer en dirigir el centro de investigación.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Trampa de pronunciación: en plural ("women") cambia la primera vocal, no la segunda: /ˈwɪmɪn/.',
                ],
            ],

            // =========================================================================
            // NIVEL A2 (12 palabras — familia extendida y vínculos cotidianos)
            // =========================================================================
            [
                'term_en' => 'Parent',
                'translation_es' => 'Padre o madre',
                'phonetic' => '/ˈperənt/',
                'cefr_level' => 'A2',
                'example_en' => 'Both parents attended the school concert.',
                'example_es' => 'Ambos padres asistieron al concierto de la escuela.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Falso amigo clásico: "parents" son únicamente padre y madre, no "parientes" (eso es "relatives").',
                ],
            ],
            [
                'term_en' => 'Cousin',
                'translation_es' => 'Primo/a',
                'phonetic' => '/ˈkʌzən/',
                'cefr_level' => 'A2',
                'example_en' => 'My cousin is visiting from Córdoba next week.',
                'example_es' => 'Mi primo viene de visita desde Córdoba la próxima semana.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Sirve tanto para masculino como para femenino; la "o" no suena y la "s" suena como /z/.',
                ],
            ],
            [
                'term_en' => 'Aunt',
                'translation_es' => 'Tía',
                'phonetic' => '/ænt/',
                'cefr_level' => 'A2',
                'example_en' => 'My aunt makes the best homemade empanadas.',
                'example_es' => 'Mi tía hace las mejores empanadas caseras.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Tiene dos pronunciaciones correctas: /ænt/ (igual que "ant", muy común en EE. UU.) y /ɑːnt/ (en UK y partes de EE. UU.).',
                ],
            ],
            [
                'term_en' => 'Uncle',
                'translation_es' => 'Tío',
                'phonetic' => '/ˈʌŋkəl/',
                'cefr_level' => 'A2',
                'example_en' => 'My uncle taught me how to play chess.',
                'example_es' => 'Mi tío me enseñó a jugar al ajedrez.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés británico existe la expresión informal "Bob\'s your uncle!" para decir "¡y listo, así de fácil!".',
                ],
            ],
            [
                'term_en' => 'Grandparent',
                'translation_es' => 'Abuelo/a',
                'phonetic' => '/ˈɡrænperənt/',
                'cefr_level' => 'A2',
                'example_en' => 'Spending time with your grandparents creates lasting memories.',
                'example_es' => 'Pasar tiempo con tus abuelos crea recuerdos duraderos.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En el habla cotidiana se suele decir "grandma" / "nana" y "grandpa" / "granddad".',
                ],
            ],
            [
                'term_en' => 'Husband',
                'translation_es' => 'Esposo / marido',
                'phonetic' => '/ˈhʌzbənd/',
                'cefr_level' => 'A2',
                'example_en' => 'Her husband is learning Spanish before their trip.',
                'example_es' => 'Su esposo está aprendiendo español antes de su viaje.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Su raíz nórdica antigua ("húsbóndi") significaba literalmente "dueño o administrador de la casa".',
                ],
            ],
            [
                'term_en' => 'Wife',
                'translation_es' => 'Esposa',
                'phonetic' => '/waɪf/',
                'cefr_level' => 'A2',
                'example_en' => 'He surprised his wife with concert tickets for their anniversary.',
                'example_es' => 'Sorprendió a su esposa con entradas de concierto por su aniversario.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En plural cambia la "f" por "v": "wives" (/waɪvz/), igual que "knife → knives" y "life → lives".',
                ],
            ],
            [
                'term_en' => 'Teenager',
                'translation_es' => 'Adolescente',
                'phonetic' => '/ˈtiːneɪdʒər/',
                'cefr_level' => 'A2',
                'example_en' => 'Many teenagers discover their favorite music through playlists.',
                'example_es' => 'Muchos adolescentes descubren su música favorita mediante listas de reproducción.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Se llama así porque abarca exactamente las edades terminadas en "-teen": de 13 (thirteen) a 19 (nineteen).',
                ],
            ],
            [
                'term_en' => 'Adult',
                'translation_es' => 'Adulto/a',
                'phonetic' => '/əˈdʌlt/',
                'cefr_level' => 'A2',
                'example_en' => 'Learning a new language as an adult is totally possible.',
                'example_es' => 'Aprender un idioma nuevo siendo adulto es totalmente posible.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Se aceptan dos acentuaciones: /əˈdʌlt/ (muy común en EE. UU.) y /ˈædʌlt/ (frecuente en UK).',
                ],
            ],
            [
                'term_en' => 'Stranger',
                'translation_es' => 'Desconocido/a / extraño/a',
                'phonetic' => '/ˈstreɪndʒər/',
                'cefr_level' => 'A2',
                'example_en' => 'A kind stranger returned the wallet I dropped on the bus.',
                'example_es' => 'Un desconocido amable me devolvió la billetera que se me cayó en el colectivo.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'No confundir con "foreigner" (extranjero): un "stranger" es simplemente alguien a quien no conoces.',
                ],
            ],
            [
                'term_en' => 'Guest',
                'translation_es' => 'Invitado/a / huésped',
                'phonetic' => '/ɡest/',
                'cefr_level' => 'A2',
                'example_en' => 'Please make yourself at home — be our guest!',
                'example_es' => 'Por favor ponte cómodo, ¡estás en tu casa!',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La "u" es muda (/ɡest/) y sirve tanto para invitados en una casa o evento como para huéspedes de hotel.',
                ],
            ],
            [
                'term_en' => 'Coworker',
                'translation_es' => 'Compañero/a de trabajo',
                'phonetic' => '/ˈkoʊˌwɜːrkər/',
                'cefr_level' => 'A2',
                'example_en' => 'I usually grab lunch with a coworker across the street.',
                'example_es' => 'Suelo almorzar con un compañero de trabajo cruzando la calle.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'uk_equivalent' => 'Colleague',
                    'fun_fact' => 'En EE. UU. es el término diario por excelencia; en Reino Unido y contextos más formales se prefiere "colleague".',
                ],
            ],

            // =========================================================================
            // NIVEL B1 (10 palabras — parentesco específico, convivencia y rasgos)
            // =========================================================================
            [
                'term_en' => 'Sibling',
                'translation_es' => 'Hermano/a (sin distinguir género)',
                'phonetic' => '/ˈsɪblɪŋ/',
                'cefr_level' => 'B1',
                'example_en' => 'Do you have any siblings, or are you an only child?',
                'example_es' => '¿Tienes hermanos o eres hijo único?',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Es una de las palabras más prácticas del inglés porque engloba hermanos y hermanas sin especificar género.',
                ],
            ],
            [
                'term_en' => 'Relative',
                'translation_es' => 'Pariente / familiar',
                'phonetic' => '/ˈrelətɪv/',
                'cefr_level' => 'B1',
                'example_en' => 'We invited all our relatives to celebrate New Year\'s Eve.',
                'example_es' => 'Invitamos a todos nuestros familiares a celebrar Año Nuevo.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Es la traducción correcta de "pariente" (a diferencia de "parent", que solo significa padre o madre).',
                ],
            ],
            [
                'term_en' => 'Nephew',
                'translation_es' => 'Sobrino',
                'phonetic' => '/ˈnefjuː/',
                'cefr_level' => 'B1',
                'example_en' => 'My nephew just learned how to ride a bike without training wheels.',
                'example_es' => 'Mi sobrino acaba de aprender a andar en bicicleta sin rueditas.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En inglés estadounidense se pronuncia /ˈnefjuː/, mientras que algunos hablantes británicos dicen /ˈnevjuː/.',
                ],
            ],
            [
                'term_en' => 'Niece',
                'translation_es' => 'Sobrina',
                'phonetic' => '/niːs/',
                'cefr_level' => 'B1',
                'example_en' => 'I bought a drawing kit for my niece\'s birthday.',
                'example_es' => 'Compré un set de dibujo para el cumpleaños de mi sobrina.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Es homófona de la ciudad francesa de Niza en inglés ("Nice"): ambas se pronuncian /niːs/.',
                ],
            ],
            [
                'term_en' => 'Roommate',
                'translation_es' => 'Compañero/a de cuarto o departamento',
                'phonetic' => '/ˈruːmmeɪt/',
                'cefr_level' => 'B1',
                'example_en' => 'My roommate and I split the rent and groceries evenly.',
                'example_es' => 'Mi compañero de departamento y yo dividimos el alquiler y las compras por igual.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'uk_equivalent' => 'Flatmate',
                    'fun_fact' => 'En EE. UU. se usa incluso si cada uno tiene su propio dormitorio dentro del mismo departamento.',
                ],
            ],
            [
                'term_en' => 'Partner',
                'translation_es' => 'Pareja / socio/a',
                'phonetic' => '/ˈpɑːrtnər/',
                'cefr_level' => 'B1',
                'example_en' => 'She and her partner opened a small coffee shop together.',
                'example_es' => 'Ella y su pareja abrieron juntos una pequeña cafetería.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Sirve tanto para una relación sentimental (neutro e inclusivo) como para socios de negocios o compañeros de estudio.',
                ],
            ],
            [
                'term_en' => 'Fiancé',
                'translation_es' => 'Prometido/a',
                'phonetic' => '/fiˌɑːnˈseɪ/',
                'cefr_level' => 'B1',
                'example_en' => 'They are planning a small wedding with her fiancé\'s family.',
                'example_es' => 'Están planeando una boda íntima con la familia de su prometido.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Préstamo del francés: tradicionalmente "fiancé" es para el hombre y "fiancée" (con doble "e") para la mujer, aunque suenan igual.',
                ],
            ],
            [
                'term_en' => 'Elderly',
                'translation_es' => 'Mayor / de la tercera edad',
                'phonetic' => '/ˈeldərli/',
                'cefr_level' => 'B1',
                'example_en' => 'He offered his seat on the train to an elderly passenger.',
                'example_es' => 'Le ofreció su asiento en el tren a una pasajera mayor.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Es una forma mucho más respetuosa que "old" para hablar de personas mayores.',
                ],
            ],
            [
                'term_en' => 'Reliable',
                'translation_es' => 'Confiable / de fiar',
                'phonetic' => '/rɪˈlaɪəbəl/',
                'cefr_level' => 'B1',
                'example_en' => 'She is the most reliable person on the team — she never misses a deadline.',
                'example_es' => 'Es la persona más confiable del equipo: nunca falla con un plazo.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Viene del verbo "rely on" (confiar en / contar con alguien).',
                ],
            ],
            [
                'term_en' => 'Stubborn',
                'translation_es' => 'Terco/a / obstinado/a',
                'phonetic' => '/ˈstʌbərn/',
                'cefr_level' => 'B1',
                'example_en' => 'He can be a bit stubborn once he makes up his mind.',
                'example_es' => 'Puede ser un poco terco una vez que toma una decisión.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'También se usa para cosas difíciles de quitar, como "a stubborn stain" (una mancha rebelde).',
                ],
            ],

            // =========================================================================
            // NIVEL B2 (8 palabras — vínculos precisos y personalidad)
            // =========================================================================
            [
                'term_en' => 'Acquaintance',
                'translation_es' => 'Conocido/a',
                'phonetic' => '/əˈkweɪntəns/',
                'cefr_level' => 'B2',
                'example_en' => 'He\'s not a close friend, just an acquaintance from university.',
                'example_es' => 'No es un amigo cercano, solo un conocido de la universidad.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'La letra "c" antes de la "q" refuerza el sonido /kw/: /əˈkweɪntəns/.',
                ],
            ],
            [
                'term_en' => 'In-laws',
                'translation_es' => 'Familia política (suegros y cuñados)',
                'phonetic' => '/ˈɪn lɔːz/',
                'cefr_level' => 'B2',
                'example_en' => 'We\'re spending the holidays with my in-laws this year.',
                'example_es' => 'Este año pasamos las fiestas con mi familia política.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Agrupa a "mother-in-law" (suegra), "father-in-law" (suegro), "brother-in-law" y "sister-in-law" (cuñados).',
                ],
            ],
            [
                'term_en' => 'Godparent',
                'translation_es' => 'Padrino / madrina',
                'phonetic' => '/ˈɡɑːdperənt/',
                'cefr_level' => 'B2',
                'example_en' => 'They asked their best friends to be their daughter\'s godparents.',
                'example_es' => 'Les pidieron a sus mejores amigos que fueran los padrinos de su hija.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Las formas específicas son "godfather" (padrino) y "godmother" (madrina), y el ahijado/a es "godchild".',
                ],
            ],
            [
                'term_en' => 'Toddler',
                'translation_es' => 'Niño/a pequeño/a (de 1 a 3 años)',
                'phonetic' => '/ˈtɑːdlər/',
                'cefr_level' => 'B2',
                'example_en' => 'Keeping up with a curious toddler requires endless energy.',
                'example_es' => 'Seguirle el ritmo a un niño pequeño curioso requiere energía infinita.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Viene del verbo "to toddle" (caminar dando pasitos cortos e inestables).',
                ],
            ],
            [
                'term_en' => 'Extrovert',
                'translation_es' => 'Persona extrovertida',
                'phonetic' => '/ˈekstrəvɜːrt/',
                'cefr_level' => 'B2',
                'example_en' => 'As an extrovert, she recharges by spending time with people.',
                'example_es' => 'Como persona extrovertida, recarga energías pasando tiempo con gente.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Término popularizado por el psicólogo Carl Jung; en psicología también se ve escrito "extravert".',
                ],
            ],
            [
                'term_en' => 'Introvert',
                'translation_es' => 'Persona introvertida',
                'phonetic' => '/ˈɪntrəvɜːrt/',
                'cefr_level' => 'B2',
                'example_en' => 'Even though he is an introvert, he enjoys deep one-on-one conversations.',
                'example_es' => 'Aunque es introvertido, disfruta de las conversaciones profundas mano a mano.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'No es sinónimo de "shy" (tímido): un introvertido simplemente prefiere espacios tranquilos para recargar energía.',
                ],
            ],
            [
                'term_en' => 'Empathetic',
                'translation_es' => 'Empático/a',
                'phonetic' => '/ˌempəˈθetɪk/',
                'cefr_level' => 'B2',
                'example_en' => 'Good listeners tend to be patient and deeply empathetic.',
                'example_es' => 'Quienes saben escuchar suelen ser pacientes y profundamente empáticos.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Su sustantivo es "empathy" (ponerse en el lugar del otro), distinto de "sympathy" (sentir lástima o compasión).',
                ],
            ],
            [
                'term_en' => 'Outspoken',
                'translation_es' => 'Franco/a / directo/a al hablar',
                'phonetic' => '/ˌaʊtˈspoʊkən/',
                'cefr_level' => 'B2',
                'example_en' => 'She has always been an outspoken advocate for public education.',
                'example_es' => 'Siempre ha sido una defensora frontal de la educación pública.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Describe a alguien que expresa sus opiniones con claridad y sin filtros, incluso cuando no son populares.',
                ],
            ],

            // =========================================================================
            // NIVEL C1 (4 palabras — roles y rasgos avanzados)
            // =========================================================================
            [
                'term_en' => 'Confidant',
                'translation_es' => 'Confidente',
                'phonetic' => '/ˈkɑːnfɪdænt/',
                'cefr_level' => 'C1',
                'example_en' => 'Her older sister has always been her closest confidant.',
                'example_es' => 'Su hermana mayor siempre ha sido su confidente más cercana.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'No confundir con "confident" (seguro de sí mismo): "confidant" termina en "-ant" y nombra a la persona en quien confías tus secretos.',
                ],
            ],
            [
                'term_en' => 'Mentor',
                'translation_es' => 'Mentor/a / guía',
                'phonetic' => '/ˈmentɔːr/',
                'cefr_level' => 'C1',
                'example_en' => 'Having a supportive mentor made a huge difference in my career.',
                'example_es' => 'Tener un mentor que me apoyara marcó una gran diferencia en mi carrera.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'Viene de Méntor, el sabio amigo al que Odiseo confió la educación de su hijo en la Odisea de Homero.',
                ],
            ],
            [
                'term_en' => 'Charismatic',
                'translation_es' => 'Carismático/a',
                'phonetic' => '/ˌkærɪzˈmætɪk/',
                'cefr_level' => 'C1',
                'example_en' => 'The charismatic speaker held the entire audience\'s attention.',
                'example_es' => 'El orador carismático mantuvo la atención de todo el público.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'La "ch" inicial suena /k/ (/ˌkærɪzˈmætɪk/), por su origen griego ("kharisma", don o gracia).',
                ],
            ],
            [
                'term_en' => 'Bystander',
                'translation_es' => 'Espectador/a / transeúnte que presencia algo',
                'phonetic' => '/ˈbaɪstændər/',
                'cefr_level' => 'C1',
                'example_en' => 'Several bystanders stepped in to help the cyclist after the fall.',
                'example_es' => 'Varios transeúntes se acercaron a ayudar al ciclista tras la caída.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'En psicología existe el "bystander effect" (efecto espectador): cuanto más público hay, menos probable es que alguien intervenga primero.',
                ],
            ],

            // =========================================================================
            // NIVEL C2 (2 palabras — vocabulario preciso y literario)
            // =========================================================================
            [
                'term_en' => 'Kindred spirit',
                'translation_es' => 'Alma gemela / persona muy afín',
                'phonetic' => '/ˈkɪndrəd ˈspɪrɪt/',
                'cefr_level' => 'C2',
                'example_en' => 'Within ten minutes of talking, I knew I had found a kindred spirit.',
                'example_es' => 'A los diez minutos de hablar, supe que había encontrado un alma afín.',
                'metadata' => [
                    'part_of_speech' => 'noun',
                    'fun_fact' => 'No implica romance necesariamente: se usa sobre todo para amistades con una conexión intelectual o creativa inmediata.',
                ],
            ],
            [
                'term_en' => 'Gregarious',
                'translation_es' => 'Gregario/a / muy sociable',
                'phonetic' => '/ɡrɪˈɡeriəs/',
                'cefr_level' => 'C2',
                'example_en' => 'She\'s naturally gregarious and makes friends wherever she travels.',
                'example_es' => 'Es naturalmente muy sociable y hace amigos dondequiera que viaja.',
                'metadata' => [
                    'part_of_speech' => 'adjective',
                    'fun_fact' => 'Deriva del latín "grex" (rebaño o grupo); describe a quienes disfrutan genuinamente de estar rodeados de gente.',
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
