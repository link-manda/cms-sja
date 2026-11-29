<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSpanishRussianSeeder extends Seeder
{
    public function run(): void
    {
        $translations = [
            'es' => [
                'kost-perintis-utama' => [
                    'title' => 'Kost Perintis Utama',
                    'meta_title' => 'Kost Perintis Utama | Casa de huéspedes en Bali',
                    'meta_description' => 'Casa de huéspedes de dos plantas de PT Sistem Jaya Abadi con aparcamiento cubierto, balcones compartidos, patio ajardinado y acabados tropicales duraderos.',
                    'description' => implode("\n\n", [
                        'Una casa de huéspedes de dos plantas en Bali, diseñada para inquilinos de larga estancia que buscan un lugar tranquilo y bien gestionado para vivir. El edificio combina habitaciones privadas compactas, amplios pasillos compartidos y zonas exteriores que facilitan la vida diaria.',
                        'La fachada utiliza muros de revoque blanco, puertas y ventanas de madera y barandillas metálicas negras. Un patio pavimentado y un pequeño santuario balinés dan al acceso una identidad clara. Una marquesina cubierta proporciona aparcamiento para motocicletas y un coche, separado del recorrido peatonal.',
                        'Cada habitación dispone de su propio contador y una entrada protegida. Los azulejos vidriados, los aleros profundos y la ventilación cruzada mantienen los pasillos luminosos y cómodos en el clima tropical. En la planta superior, un salón de balcón compartido con asientos de madera y barandilla de vidrio ofrece un espacio exterior para los residentes.',
                        'El vestíbulo de la planta baja utiliza sofás de madera, columnas de piedra y un panel balinés tallado como zona principal de reunión. La vegetación, el drenaje y el acceso de servicio se integran en la distribución para que el edificio pueda mantenerse sin molestar a los inquilinos.',
                        'La distribución de las habitaciones mantiene compactos los espacios privados y ofrece a cada inquilino una entrada, una ventana y un punto de contador claros. Los pasillos compartidos son suficientemente amplios para la circulación, las entregas y el mantenimiento rutinario. Las instalaciones de fontanería y electricidad se agrupan para facilitar el servicio, mientras que la marquesina de aparcamiento queda separada del paso residencial.',
                        'Los acabados duraderos incluyen muros de revoque, pavimentos de azulejo, metal con recubrimiento en polvo y madera resistente a la putrefacción. La vegetación suaviza las zonas pavimentadas y ayuda a gestionar la escorrentía, mientras que el santuario y el vestíbulo dan a la propiedad una identidad reconocible para inquilinos y visitantes.',
                    ]),
                ],
                'kost-cendrawasih' => [
                    'title' => 'Kost Cendrawasih',
                    'meta_title' => 'Kost Cendrawasih, Benoa | Casa de huéspedes de SJA',
                    'meta_description' => 'Casa de huéspedes de una planta en Benoa, Bali, de PT Sistem Jaya Abadi, con pabellón balinés, patio ajardinado y aparcamiento cubierto para motocicletas.',
                    'description' => implode("\n\n", [
                        'Una casa de huéspedes de una planta en Jalan Cendrawasih, Benoa, Kuta Selatan. El proyecto combina una hilera de habitaciones de alquiler con un patio compartido, un pabellón balinés tradicional y un jardín.',
                        'El edificio tiene muros de revoque blanco, puertas y ventanas de madera y un zócalo de piedra. Los paneles tallados sobre las puertas y una puerta tradicional con tejado vinculan el nuevo edificio con el lenguaje arquitectónico local. Un patio pavimentado conecta las habitaciones, el pabellón y la entrada.',
                        'Cada habitación se abre a un pasillo cubierto. Los aleros profundos y la ventilación cruzada mantienen cómodos los pasillos y las habitaciones, mientras que el jardín y el pabellón ofrecen espacio exterior sombreado. Las motocicletas aparcan dentro del recinto, separadas del pasillo principal.',
                        'La puerta de entrada utiliza pilares de piedra, puertas de madera oscura y un tejado tallado. En el interior, las zonas comunes están acabadas con azulejos duraderos y vegetación de bajo mantenimiento, lo que hace que la propiedad sea práctica de operar y fácil de mantener.',
                        'Las hileras de habitaciones se retranquean respecto al patio, creando una transición sombreada entre el espacio privado y el compartido. Las ventanas y puertas están posicionadas para la ventilación cruzada, y el zócalo de piedra protege los muros inferiores de las salpicaduras y la humedad. El pabellón proporciona una sala exterior sombreada para reuniones, comidas o trabajo tranquilo.',
                        'La puerta y el muro perimetral crean un umbral claro desde la calle. En el interior, la pavimentación, la vegetación y el drenaje están detallados para el uso diario, con espacio para motocicletas lejos de las habitaciones. El resultado es una pequeña propiedad de alquiler fácil de supervisar, limpiar y mantener.',
                    ]),
                ],
                'karang-graha-homestay' => [
                    'title' => 'Karang Graha Homestay',
                    'meta_title' => 'Karang Graha Homestay, Benoa | PT Sistem Jaya Abadi',
                    'meta_description' => 'Homestay de dos plantas en Benoa, Bali, de PT Sistem Jaya Abadi, construido alrededor de una piscina con balcones, vegetación tropical y detalles de madera tallada.',
                    'description' => implode("\n\n", [
                        'Un homestay de dos plantas en Benoa, Kuta Selatan, organizado alrededor de una piscina central y un patio ajardinado. El proyecto incluye habitaciones de huéspedes, balcones, recepción y zonas exteriores compartidas para estancias cortas.',
                        'El edificio forma un patio protegido alrededor de la piscina. Los muros blancos, las barandillas de madera oscura, las columnas de piedra y los acristalamientos de altura completa crean un carácter tropical sereno. Las habitaciones de ambas plantas se abren a terrazas o balcones, con asientos de madera y vistas al agua.',
                        'La entrada utiliza un marco de puerta de madera tallada, un tejado tradicional y un par de jardineras escultóricas. En el interior, el vestíbulo y las zonas de circulación están acabados con azulejos pulidos y madera cálida, con detalles tallados y un letrero claro de recepción.',
                        'La terraza de la piscina está delimitada por piedra y vegetación, con tumbonas y un pequeño jardín. Las zonas de servicio, el aparcamiento y el drenaje se mantienen separados de los recorridos de los huéspedes, para que el patio permanezca tranquilo y despejado.',
                        'Las habitaciones de huéspedes se distribuyen en dos plantas alrededor de la piscina, con terrazas y balcones sombreados que dan a cada habitación una extensión exterior. La distribución separa la circulación de los huéspedes del acceso de servicio, y la recepción está cerca de la entrada para el registro y las operaciones diarias.',
                        'La piscina y el patio son el foco del proyecto. Los bordes de piedra, los macizos de plantas y un jardín compacto ocultan los edificios vecinos mientras mantienen el espacio abierto al cielo. En las zonas húmedas se utilizan azulejos duraderos y madera tratada, y el drenaje se integra en el diseño de la terraza.',
                    ]),
                ],
                'kost-gandamayu' => [
                    'title' => 'Kost Gandamayu',
                    'meta_title' => 'Kost Gandamayu, Benoa | Casa de huéspedes de SJA',
                    'meta_description' => 'Casa de huéspedes de dos plantas en construcción en Benoa, Bali, de PT Sistem Jaya Abadi, con pasillos de azulejo, carpintería de madera, balcones y patio cubierto.',
                    'description' => implode("\n\n", [
                        'Una casa de huéspedes de dos plantas en construcción en Benoa, Kuta Selatan. El edificio utiliza una fachada de revoque blanco, tejados de teja de arcilla naranja, ventanas y puertas de madera y barandillas metálicas negras, con un balcón sombreado en la planta superior.',
                        'La distribución sitúa una hilera de habitaciones de alquiler alrededor de un patio pavimentado. Los pasillos amplios, los revestimientos de azulejo y los paneles decorativos de celosía dan a las zonas comunes una superficie duradera y fácil de limpiar. Cada habitación tiene puerta de madera, ventana y contador individual, con instalaciones eléctricas y de fontanería agrupadas para facilitar el servicio.',
                        'La estructura se construye con un marco de concreto reforzado, relleno de ladrillo y losa de cubierta de concreto. Una escalera exterior da acceso directo a la planta superior, mientras que las habitaciones de la planta baja se abren al patio. El recinto también incluye muro perimetral, puerta de entrada y espacio para aparcar motocicletas.',
                        'La paleta de materiales es deliberadamente de bajo mantenimiento: pavimentos de azulejo, muros de revoque, acero con recubrimiento en polvo y madera sellada. Los aleros profundos protegen las aberturas del sol y la lluvia, y la orientación del patio favorece la luz natural en los pasillos compartidos.',
                        'Los trabajos de paisajismo y acabados avanzan alrededor del edificio. Una vez terminada, la propiedad ofrecerá habitaciones de larga estancia con ventilación cruzada, espacio exterior sombreado y una separación clara entre la circulación de los residentes y el acceso de servicio.',
                    ]),
                ],
                'kost-bukit-hijau-jimbaran' => [
                    'title' => 'Kost Bukit Hijau Jimbaran',
                    'meta_title' => 'Kost Bukit Hijau, Jimbaran | Casa de huéspedes de SJA',
                    'meta_description' => 'Casa de huéspedes de dos plantas en construcción en Jimbaran, Bali, de PT Sistem Jaya Abadi, con estructura de concreto, pasillos de azulejo, puertas de madera y patio central.',
                    'description' => implode("\n\n", [
                        'Una casa de huéspedes de dos plantas en construcción en Jimbaran, Kuta Selatan. El proyecto se organiza alrededor de un patio central, con dos bloques de habitaciones paralelos conectados por pasillos abiertos y una escalera exterior.',
                        'La estructura utiliza un marco de concreto reforzado con relleno de ladrillo y muros de revoque. Se están instalando puertas y marcos de ventana de madera, y los pasillos están acabados con azulejos de gran formato. La losa de cubierta y las aberturas de la planta superior están colocadas, mientras continúan los trabajos de acabado en fachada e interiores.',
                        'Cada habitación de alquiler se abre a un pasillo cubierto. La distribución separa los dos bloques con un patio de servicio y un eje de circulación central, lo que permite que las entregas, el mantenimiento y el movimiento de los residentes funcionen de forma independiente. La planta superior incluye una zona de balcón compartida con vistas al patio.',
                        'La paleta de materiales combina muros de revoque, suelos de concreto, carpintería de madera y barandillas con recubrimiento en polvo. Los aleros profundos y la ventilación cruzada están diseñados para las condiciones tropicales, y el patio lleva luz natural al centro de la planta. El paisajismo y los trabajos finales de entrada aún están en curso.',
                        'La secuencia de construcción prioriza la estructura, la cubierta y las zonas húmedas antes de los acabados, de modo que el edificio queda protegido de la lluvia durante el equipamiento interior. Los servicios se coordinan con la distribución de las habitaciones para simplificar el mantenimiento futuro.',
                    ]),
                ],
                'kos-d-mundeh' => [
                    'title' => 'Kos D-Mundeh',
                    'meta_title' => 'Kos D-Mundeh, Benoa | Casa de huéspedes de SJA',
                    'meta_description' => 'Casa de huéspedes de dos plantas terminada en Benoa, Bali, de PT Sistem Jaya Abadi, con habitaciones con aire acondicionado, balcones, aparcamiento cubierto y entrada con puerta.',
                    'description' => implode("\n\n", [
                        'Una casa de huéspedes de dos plantas terminada en Benoa, Kuta Selatan. El edificio tiene una fachada de revoque gris, barandillas de acero negro, habitaciones con aire acondicionado y una entrada con puerta y estatuas emparejadas, además de un patio pavimentado.',
                        'La distribución coloca las habitaciones a lo largo de un pasillo abierto en ambas plantas. Cada habitación tiene puerta de madera, ventana, unidad de aire acondicionado y contador individual. Las habitaciones superiores se abren a un balcón continuo con macetas, mientras que la planta baja conecta directamente con la zona de aparcamiento pavimentada.',
                        'Una marquesina ligera proporciona aparcamiento cubierto para motocicletas, separado del paso de los residentes. El patio está pavimentado con bloques grises y delimitado por vegetación, lo que da a la propiedad una entrada limpia y de bajo mantenimiento. Un muro perimetral y una puerta de acero proporcionan seguridad y un umbral claro desde la calle.',
                        'El edificio está ahora ocupado. Los azulejos duraderos, los muros de revoque, el acero con recubrimiento en polvo y la vegetación tropical mantienen la propiedad práctica de operar, mientras que los balcones y pasillos abiertos proporcionan ventilación y espacio exterior a los inquilinos.',
                        'El proyecto se entregó como casa de huéspedes llave en mano, con trabajos estructurales, acabados arquitectónicos, instalaciones eléctricas y de fontanería y paisajismo exterior coordinados por un solo equipo.',
                    ]),
                ],
                'kost-kedaung' => [
                    'title' => 'Kost Kedaung',
                    'meta_title' => 'Kost Kedaung, Benoa | Casa de huéspedes de SJA',
                    'meta_description' => 'Casa de huéspedes de dos plantas en construcción en Benoa, Bali, de PT Sistem Jaya Abadi, con patio en U, puertas de vidrio, pasillos de azulejo y habitaciones con acabados de madera.',
                    'description' => implode("\n\n", [
                        'Una casa de huéspedes de dos plantas en construcción en Benoa, Kuta Selatan. El edificio forma un patio en forma de U con un balcón continuo, grandes puertas de vidrio, acabados de pared en crema y melocotón y un tejado inclinado de teja naranja.',
                        'La planta baja se abre al patio mediante puertas de vidrio de altura completa, mientras que la planta superior utiliza una barandilla de acero negro y un pasillo cubierto. Los paneles decorativos de celosía, las columnas revestidas de piedra y las lámparas de pared dan a la fachada un carácter tropical distintivo. Un santuario balinés tallado se encuentra en la zona de entrada.',
                        'Las habitaciones están acabadas con azulejos de gran formato, armarios de madera, escritorios y pequeñas cocinas. Las zonas húmedas y los puntos de servicio se agrupan para facilitar el mantenimiento, y la distribución de los pasillos mantiene la circulación de los residentes separada del patio.',
                        'La estructura, el tejado y los acristalamientos están colocados. Los trabajos actuales se centran en la pavimentación del patio, el paisajismo y los acabados finales. Una vez terminada, la planta en U proporcionará espacio exterior protegido, ventilación cruzada y una zona central de reunión clara para los inquilinos.',
                        'La paleta de materiales combina azulejos cerámicos, muros de revoque, piedra natural, madera y metal negro, seleccionados por su durabilidad en un clima costero.',
                    ]),
                ],
                'guest-house-perintis' => [
                    'title' => 'Guest House Perintis',
                    'meta_title' => 'Guest House Perintis, Bali | PT Sistem Jaya Abadi',
                    'meta_description' => 'Casa de huéspedes de dos plantas en construcción en Bali por PT Sistem Jaya Abadi, con tejado a cuatro aguas, celosías, terrazas abiertas y estructura de concreto reforzado.',
                    'description' => implode("\n\n", [
                        'Una casa de huéspedes de dos plantas en construcción en la zona de Perintis Utama, Bali. El edificio utiliza un marco de concreto reforzado, muros de revoque, un tejado a cuatro aguas de teja de arcilla y amplias terrazas abiertas en la planta superior.',
                        'La fachada combina grandes aberturas de ventana, pantallas de celosía y aleros profundos. La planta superior se retranquea detrás de una terraza continua, dando a las habitaciones sombra y acceso exterior. La planta baja se organiza alrededor de un patio de entrada y una zona de descenso cubierta.',
                        'La estructura se construye con marco de concreto, relleno de ladrillo y tejado inclinado. Los andamios y el almacenamiento de materiales ocupan el patio frontal mientras se completan el tejado, los acabados de pared y los acristalamientos. Las instalaciones se están preparando antes de los acabados finales.',
                        'La paleta de materiales combina muros de revoque, azulejos cerámicos, puertas de madera y metal con recubrimiento en polvo. Los paneles de celosía proporcionan privacidad y ventilación cruzada sin cerrar la fachada. El paisajismo y la puerta de entrada forman parte de la misma fase de construcción.',
                        'Una vez terminada, la propiedad funcionará como casa de huéspedes con una secuencia de llegada clara, terrazas sombreadas y una relación directa entre las habitaciones y las zonas exteriores.',
                    ]),
                ],
                'kedaung-homestay' => [
                    'title' => 'Kedaung Homestay',
                    'meta_title' => 'Kedaung Homestay, Benoa | PT Sistem Jaya Abadi',
                    'meta_description' => 'Homestay de una planta en construcción en Benoa, Bali, de PT Sistem Jaya Abadi, con patio en U, estructura de concreto, celosías y vegetación tropical.',
                    'description' => implode("\n\n", [
                        'Un homestay de una planta en construcción en Benoa, Kuta Selatan. El edificio forma una U poco profunda alrededor de un patio ajardinado, con tejado plano, muros de concreto y pantallas de celosía en la entrada.',
                        'La distribución coloca las habitaciones de huéspedes a lo largo del borde del patio, con un pasillo cubierto que conecta la entrada, las zonas comunes y las habitaciones. Las grandes aberturas y los paneles de celosía proporcionan ventilación cruzada y privacidad mientras mantienen los interiores conectados al jardín.',
                        'La estructura se construye con un marco de concreto reforzado, relleno de ladrillo y losa de cubierta de concreto. La estructura está completa y los trabajos actuales incluyen acabados de pared, acristalamiento, fontanería e instalación eléctrica. El almacenamiento de materiales y el acceso a la obra se mantienen dentro del patio durante la construcción.',
                        'La paleta de materiales combina muros de revoque, azulejos cerámicos, puertas de madera y metal pintado. Se conservan los árboles existentes alrededor del solar, y el patio está diseñado para llevar luz natural y vegetación al centro de la planta.',
                        'Una vez terminado, el homestay ofrecerá una pequeña colección de habitaciones de huéspedes, una zona común sombreada y un entorno de jardín tranquilo cerca de Benoa.',
                    ]),
                ],
            ],
            'ru' => [
                'kost-perintis-utama' => [
                    'title' => 'Kost Perintis Utama',
                    'meta_title' => 'Kost Perintis Utama | Гостевой дом на Бали',
                    'meta_description' => 'Двухэтажный гостевой дом от PT Sistem Jaya Abadi с крытой парковкой, общими балконами, озеленённым двором и долговечной тропической отделкой.',
                    'description' => implode("\n\n", [
                        'Двухэтажный гостевой дом на Бали, рассчитанный на долгосрочных жильцов, которым нужно тихое и хорошо управляемое жильё. В здании сочетаются компактные частные комнаты, широкие общие коридоры и открытые зоны для повседневной жизни.',
                        'Фасад выполнен из белой штукатурки, деревянных дверей и окон, а также чёрных металлических ограждений. Мощёный двор и небольшой балийский алтарь придают входу ясную идентичность. Крытый навес предназначен для парковки мотоциклов и автомобиля и отделён от пешеходного маршрута.',
                        'В каждой комнате есть свой счётчик и защищённый вход. Глазурованная плитка, глубокие свесы крыши и сквозная вентиляция поддерживают коридоры светлыми и комфортными в тропическом климате. На верхнем уровне общая балконная гостиная с деревянной мебелью и стеклянным ограждением служит жильцам дополнительной открытой зоной.',
                        'Вестибюль первого этажа с деревянными диванами, каменными колоннами и резной балийской панелью является главным местом встреч. Озеленение, дренаж и служебный доступ встроены в планировку, чтобы здание можно было обслуживать, не беспокоя жильцов.',
                        'Планировка комнат сохраняет частные пространства компактными и даёт каждому жильцу понятный вход, окно и точку счётчика. Общие коридоры достаточно широки для передвижения, доставки и регулярного обслуживания. Сантехнические и электрические коммуникации сгруппированы для удобства сервиса, а парковочный навес отделён от жилой дорожки.',
                        'Долговечная отделка включает штукатурные стены, плиточные полы, металл с порошковым покрытием и древесину, устойчивую к гниению. Озеленение смягчает мощёные зоны и помогает управлять стоками, а алтарь и вестибюль придают объекту узнаваемую идентичность для жильцов и гостей.',
                    ]),
                ],
                'kost-cendrawasih' => [
                    'title' => 'Kost Cendrawasih',
                    'meta_title' => 'Kost Cendrawasih, Benoa | Гостевой дом от SJA',
                    'meta_description' => 'Одноэтажный гостевой дом в Беноа, Бали, от PT Sistem Jaya Abadi: балийский павильон, озеленённый двор и крытая парковка для мотоциклов.',
                    'description' => implode("\n\n", [
                        'Одноэтажный гостевой дом на Джалан Чендравасих в Беноа, Кута Селатан. Проект объединяет ряд комнат в аренду, общий двор, традиционный балийский павильон и озеленённый сад.',
                        'У здания белые штукатурные стены, деревянные двери и окна и каменный цоколь. Резные панели над дверями и традиционные ворота с крышей связывают новое здание с местным архитектурным языком. Мощёный двор соединяет комнаты, павильон и вход.',
                        'Каждая комната выходит на крытую галерею. Глубокие свесы крыши и сквозная вентиляция поддерживают комфорт в галереях и комнатах, а сад и павильон дают жильцам тенистое открытое пространство. Мотоциклы паркуются на территории, отдельно от главной дорожки.',
                        'Входные ворота выполнены с каменными столбами, тёмными деревянными дверями и резной крышей. Внутри общие зоны отделаны долговечной плиткой, а неприхотливые растения делают объект удобным в эксплуатации и обслуживании.',
                        'Ряды комнат отодвинуты от двора, создавая тенистый переход между частным и общим пространством. Окна и двери расположены для сквозной вентиляции, а каменный цоколь защищает нижнюю часть стен от брызг и влаги. Павильон служит тенистой открытой комнатой для встреч, еды или спокойной работы.',
                        'Ворота и стена по периметру создают чёткую границу от улицы. Внутри мощение, озеленение и дренаж рассчитаны на ежедневное использование, а место для мотоциклов удалено от комнат. В результате получился небольшой арендный объект, который легко контролировать, убирать и обслуживать.',
                    ]),
                ],
                'karang-graha-homestay' => [
                    'title' => 'Karang Graha Homestay',
                    'meta_title' => 'Karang Graha Homestay, Benoa | PT Sistem Jaya Abadi',
                    'meta_description' => 'Двухэтажный гостевой дом в Беноа, Бали, от PT Sistem Jaya Abadi: двор с бассейном, гостевые балконы, тропические растения и резные деревянные детали.',
                    'description' => implode("\n\n", [
                        'Двухэтажный гостевой дом в Беноа, Кута Селатан, организованный вокруг центрального бассейна и озеленённого двора. Проект включает гостевые комнаты, балконы, стойку регистрации и общие открытые зоны для коротких проживаний.',
                        'Здание образует защищённый двор вокруг бассейна. Белые стены, тёмные деревянные ограждения, каменные колонны и остекление на всю высоту создают спокойный тропический характер. Комнаты на обоих уровнях выходят на террасы или балконы с деревянной мебелью и видом на воду.',
                        'Вход оформлен резной деревянной рамой, традиционной крышей и парой скульптурных кашпо. Внутри вестибюль и зоны циркуляции отделаны полированной плиткой и тёплым деревом, с резными деталями и понятной вывеской стойки регистрации.',
                        'Терраса бассейна обрамлена камнем и растениями, здесь есть шезлонги и небольшой сад. Служебные зоны, парковка и дренаж отделены от гостевых маршрутов, поэтому двор остаётся тихим и свободным.',
                        'Гостевые комнаты расположены на двух уровнях вокруг бассейна, с тенистыми террасами и балконами, которые дают каждой комнате дополнительное открытое пространство. Планировка разделяет гостевые потоки и служебный доступ, а стойка регистрации находится рядом со входом для заселения и повседневной работы.',
                        'Бассейн и двор — главный акцент проекта. Каменные края, клумбы и компактный сад закрывают соседние здания, сохраняя открытость пространства к небу. Во влажных зонах используется долговечная плитка и обработанная древесина, а дренаж встроен в дизайн террасы.',
                    ]),
                ],
                'kost-gandamayu' => [
                    'title' => 'Kost Gandamayu',
                    'meta_title' => 'Kost Gandamayu, Benoa | Гостевой дом от SJA',
                    'meta_description' => 'Двухэтажный гостевой дом в стадии строительства в Беноа, Бали, от PT Sistem Jaya Abadi: плиточные коридоры, деревянные элементы, балконы и крытый двор.',
                    'description' => implode("\n\n", [
                        'Двухэтажный гостевой дом в стадии строительства в Беноа, Кута Селатан. Здание имеет белый штукатурный фасад, оранжевую черепичную крышу, деревянные окна и двери, чёрные металлические ограждения и тенистый балкон на верхнем этаже.',
                        'Планировка размещает ряд комнат в аренду вокруг мощёного двора. Широкие коридоры, плиточная отделка стен и декоративные ветрозащитные панели делают общие зоны долговечными и удобными для уборки. В каждой комнате есть деревянная дверь, окно и индивидуальный счётчик, а электрические и сантехнические коммуникации сгруппированы для удобства обслуживания.',
                        'Конструкция выполнена из железобетонного каркаса, кирпичного заполнения и бетонной плиты крыши. Наружная лестница обеспечивает прямой доступ на верхний уровень, а комнаты первого этажа выходят во двор. На участке также есть стена по периметру, входные ворота и место для парковки мотоциклов.',
                        'Палитра материалов намеренно выбрана с расчётом на низкое обслуживание: плиточные полы, штукатурные стены, сталь с порошковым покрытием и защищённая древесина. Глубокие свесы крыши защищают проёмы от солнца и дождя, а ориентация двора обеспечивает естественное освещение общих коридоров.',
                        'Работы по озеленению и отделке продолжаются вокруг здания. После завершения объект предложит комнаты для длительного проживания со сквозной вентиляцией, тенистым открытым пространством и чётким разделением жилых и служебных потоков.',
                    ]),
                ],
                'kost-bukit-hijau-jimbaran' => [
                    'title' => 'Kost Bukit Hijau Jimbaran',
                    'meta_title' => 'Kost Bukit Hijau, Jimbaran | Гостевой дом от SJA',
                    'meta_description' => 'Двухэтажный гостевой дом в стадии строительства в Джимбаране, Бали, от PT Sistem Jaya Abadi: бетонный каркас, плиточные коридоры, деревянные двери и внутренний двор.',
                    'description' => implode("\n\n", [
                        'Двухэтажный гостевой дом в стадии строительства в Джимбаране, Кута Селатан. Проект организован вокруг центрального двора: два параллельных блока комнат соединены открытыми коридорами и наружной лестницей.',
                        'Конструкция выполнена из железобетонного каркаса с кирпичным заполнением и штукатурными стенами. Устанавливаются деревянные двери и оконные рамы, коридоры отделываются крупноформатной плиткой. Плита крыши и проёмы верхнего уровня уже на месте, а отделочные работы продолжаются по фасаду и интерьерам.',
                        'Каждая комната в аренду выходит на крытую галерею. Планировка разделяет два блока служебным двором и центральной осью циркуляции, позволяя доставке, обслуживанию и передвижению жильцов работать независимо. На верхнем уровне есть общая балконная зона с видом на двор.',
                        'Палитра материалов объединяет штукатурные стены, бетонные полы, деревянные столярные изделия и ограждения с порошковым покрытием. Глубокие свесы и сквозная вентиляция рассчитаны на тропические условия, а двор приносит дневной свет в центр плана. Озеленение и финальные работы у входа ещё продолжаются.',
                        'Последовательность строительства отдаёт приоритет каркасу, крыше и влажным зонам перед отделкой, поэтому здание защищено от дождя во время внутренней отделки. Инженерные системы согласованы с планировкой комнат, чтобы упростить будущее обслуживание.',
                    ]),
                ],
                'kos-d-mundeh' => [
                    'title' => 'Kos D-Mundeh',
                    'meta_title' => 'Kos D-Mundeh, Benoa | Гостевой дом от SJA',
                    'meta_description' => 'Завершённый двухэтажный гостевой дом в Беноа, Бали, от PT Sistem Jaya Abadi: комнаты с кондиционерами, балконы, крытая парковка и вход с воротами.',
                    'description' => implode("\n\n", [
                        'Завершённый двухэтажный гостевой дом в Беноа, Кута Селатан. Здание имеет серый штукатурный фасад, чёрные стальные ограждения, комнаты с кондиционерами и вход с воротами, парными статуями и мощёной площадкой.',
                        'Планировка размещает комнаты вдоль открытого коридора на обоих уровнях. В каждой комнате есть деревянная дверь, окно, кондиционер и индивидуальный счётчик. Верхние комнаты выходят на непрерывный балкон с растениями в горшках, а первый этаж напрямую связан с мощёной парковкой.',
                        'Лёгкий навес обеспечивает крытую парковку для мотоциклов, отделённую от пешеходной дорожки жильцов. Площадка перед домом вымощена серыми блоками и обрамлена растениями, что придаёт объекту чистый и неприхотливый вход. Стена по периметру и стальные ворота обеспечивают безопасность и чёткую границу от улицы.',
                        'Здание уже заселено. Долговечная плитка, штукатурные стены, сталь с порошковым покрытием и тропические растения делают объект практичным в эксплуатации, а балконы и открытые коридоры обеспечивают жильцам вентиляцию и открытое пространство.',
                        'Проект был сдан как гостевой дом под ключ: конструктивные работы, архитектурная отделка, электрические и сантехнические системы, а также внешнее озеленение были скоординированы одной командой.',
                    ]),
                ],
                'kost-kedaung' => [
                    'title' => 'Kost Kedaung',
                    'meta_title' => 'Kost Kedaung, Benoa | Гостевой дом от SJA',
                    'meta_description' => 'Двухэтажный гостевой дом в стадии строительства в Беноа, Бали, от PT Sistem Jaya Abadi: П-образный двор, стеклянные двери, плиточные коридоры и комнаты с деревянной отделкой.',
                    'description' => implode("\n\n", [
                        'Двухэтажный гостевой дом в стадии строительства в Беноа, Кута Селатан. Здание образует П-образный двор с непрерывным балконом, большими стеклянными дверями, кремовыми и персиковыми стенами и скатной оранжевой черепичной крышей.',
                        'Первый этаж открывается во двор через стеклянные двери на всю высоту, а верхний уровень использует чёрное стальное ограждение и крытый коридор. Декоративные ветрозащитные панели, колонны с каменной облицовкой и настенные фонари придают фасаду выразительный тропический характер. В зоне входа установлен резной балийский алтарь.',
                        'Комнаты отделаны крупноформатной настенной плиткой, деревянными шкафами, столами и компактными кухонными зонами. Влажные зоны и точки обслуживания сгруппированы для удобства, а планировка коридоров отделяет жилые потоки от двора.',
                        'Каркас, крыша и остекление уже установлены. Сейчас основные работы сосредоточены на мощении двора, озеленении и финальной отделке. После завершения П-образная планировка обеспечит защищённое открытое пространство, сквозную вентиляцию и понятную центральную зону встреч для жильцов.',
                        'Палитра материалов объединяет керамическую плитку, штукатурные стены, натуральный камень, дерево и чёрный металл, выбранные за долговечность в прибрежном климате.',
                    ]),
                ],
                'guest-house-perintis' => [
                    'title' => 'Guest House Perintis',
                    'meta_title' => 'Guest House Perintis, Бали | PT Sistem Jaya Abadi',
                    'meta_description' => 'Двухэтажный гостевой дом в стадии строительства на Бали от PT Sistem Jaya Abadi: вальмовая черепичная крыша, ветрозащитные панели, открытые террасы и железобетонный каркас.',
                    'description' => implode("\n\n", [
                        'Двухэтажный гостевой дом в стадии строительства в районе Perintis Utama на Бали. Здание выполнено из железобетонного каркаса, штукатурных стен, вальмовой черепичной крыши и широких открытых террас на верхнем уровне.',
                        'Фасад сочетает большие оконные проёмы, ветрозащитные панели и глубокие свесы крыши. Верхний этаж отодвинут за непрерывную террасу, давая гостевым комнатам тень и выход на улицу. Первый этаж организован вокруг входного двора и крытой зоны высадки.',
                        'Конструкция выполнена из бетонного каркаса, кирпичного заполнения и скатной крыши. Строительные леса и складирование материалов занимают передний двор, пока завершаются черепица, отделка стен и остекление. Инженерные системы прокладываются перед финальной отделкой.',
                        'Палитра материалов объединяет штукатурные стены, керамическую плитку, деревянные двери и металл с порошковым покрытием. Ветрозащитные панели обеспечивают приватность и сквозную вентиляцию, не закрывая фасад. Озеленение и входные ворота входят в ту же строительную фазу.',
                        'После завершения объект будет работать как гостевой дом с понятной последовательностью прибытия, тенистыми террасами и прямой связью между комнатами и открытыми зонами.',
                    ]),
                ],
                'kedaung-homestay' => [
                    'title' => 'Kedaung Homestay',
                    'meta_title' => 'Kedaung Homestay, Benoa | PT Sistem Jaya Abadi',
                    'meta_description' => 'Одноэтажный гостевой дом в стадии строительства в Беноа, Бали, от PT Sistem Jaya Abadi: П-образный двор, бетонный каркас, ветрозащитные панели и тропические растения.',
                    'description' => implode("\n\n", [
                        'Одноэтажный гостевой дом в стадии строительства в Беноа, Кута Селатан. Здание образует неглубокую П-образную форму вокруг озеленённого двора, с плоской крышей, бетонными стенами и ветрозащитными панелями у входа.',
                        'Планировка размещает гостевые комнаты вдоль края двора, а крытая галерея соединяет вход, общие зоны и комнаты. Большие проёмы и ветрозащитные панели обеспечивают сквозную вентиляцию и приватность, сохраняя связь интерьеров с садом.',
                        'Конструкция выполнена из железобетонного каркаса, кирпичного заполнения и бетонной плиты крыши. Каркас готов, сейчас выполняются отделка стен, остекление, сантехника и электрика. Складирование материалов и доступ на площадку организованы внутри двора на время строительства.',
                        'Палитра материалов объединяет штукатурные стены, керамическую плитку, деревянные двери и окрашенный металл. Существующие деревья сохранены вокруг участка, а двор спроектирован так, чтобы приносить дневной свет и зелень в центр плана.',
                        'После завершения гостевой дом предложит небольшое количество комнат, тенистую общую зону и тихое садовое окружение рядом с Беноа.',
                    ]),
                ],
            ],
        ];

        foreach ($translations as $locale => $projects) {
            foreach ($projects as $slug => $translation) {
                $project = Project::where('slug', $slug)->first();

                if (! $project) {
                    continue;
                }

                $project->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $translation
                );
            }
        }
    }
}
