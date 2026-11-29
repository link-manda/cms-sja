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
                    'meta_title' => 'Kost Perintis Utama | Residencia de Alquiler en Bali',
                    'meta_description' => 'Construcción de residencia de alquiler (kost) de dos plantas en Bali por PT Sistem Jaya Abadi, con aparcamiento cubierto, balcón común y acabados tropicales.',
                    'description' => implode("\n\n", [
                        'Diseñado para alquiler de larga estancia en Bali, Kost Perintis Utama es un edificio residencial (kost) de dos plantas que combina habitaciones privadas compactas con zonas comunes amplias y funcionales. La distribución prioriza una convivencia tranquila y una gestión sencilla para el propietario.',
                        'La fachada combina muros de revoco blanco, carpintería de madera y barandillas metálicas en negro mate. En el frente, un patio pavimentado y un pequeño santuario balinés definen la llegada, mientras una marquesina cubierta separa con claridad el aparcamiento de coches y motos del paso peatonal.',
                        'Cada unidad cuenta con acceso protegido y contador eléctrico individual, con las líneas de fontanería y electricidad agrupadas en registros accesibles. Los aleros profundos, los pavimentos cerámicos vidriados y la ventilación cruzada mantienen los pasillos frescos y luminosos durante todo el año, y la planta superior incorpora un salón de balcón con bancos de madera y barandilla de vidrio.',
                        'En la planta baja, un vestíbulo con columnas de piedra natural, sofás de madera y un panel balinés tallado articula el espacio común. El drenaje integrado, la vegetación perimetral y las maderas tratadas reducen el mantenimiento sin molestar a los inquilinos.',
                    ]),
                ],
                'kost-cendrawasih' => [
                    'title' => 'Kost Cendrawasih',
                    'meta_title' => 'Kost Cendrawasih Benoa | Construcción Residencial Bali',
                    'meta_description' => 'Residencia de alquiler de una planta en Benoa, Bali, construida por PT Sistem Jaya Abadi con pabellón balinés, zócalo de piedra, jardín y aparcamiento.',
                    'description' => implode("\n\n", [
                        'Ubicado en Jalan Cendrawasih, en Benoa (Kuta Selatan), Kost Cendrawasih es una residencia de alquiler de una planta que une habitaciones prácticas con el carácter arquitectónico tradicional de Bali. Un patio central pavimentado enlaza la hilera de estancias con un jardín frondoso y un pabellón balinés abierto.',
                        'Los muros de revoco blanco, la carpintería de madera y los paneles tallados sobre las puertas conectan la obra con la artesanía local. Un zócalo de piedra natural protege la base frente a las salpicaduras de lluvia y la humedad del terreno, mientras la puerta de entrada con pilares de piedra, hojas de madera oscura y cubierta tallada crea un límite privado desde la calle.',
                        'Las habitaciones se retranquean tras un porche cubierto que ofrece una transición sombreada entre lo privado y lo común. Los aleros amplios y la alineación de ventanas favorecen la ventilación cruzada, y el pabellón sombreado sirve de punto de encuentro para comer, conversar o trabajar.',
                        'El aparcamiento de motocicletas queda apartado del recorrido principal. Los pavimentos resistentes, el drenaje resuelto en el patio y la jardinería de bajo consumo simplifican la explotación diaria del inmueble.',
                    ]),
                ],
                'karang-graha-homestay' => [
                    'title' => 'Karang Graha Homestay',
                    'meta_title' => 'Karang Graha Homestay Benoa | Alojamiento en Bali',
                    'meta_description' => 'Alojamiento boutique de dos plantas en Benoa, Bali, construido por PT Sistem Jaya Abadi en torno a una piscina central con balcones, recepción y madera tallada.',
                    'description' => implode("\n\n", [
                        'Karang Graha Homestay es un alojamiento boutique de dos plantas en Benoa, Kuta Selatan, articulado alrededor de una piscina central y un patio ajardinado. Pensado para estancias cortas cerca de Nusa Dua y la playa de Benoa, el conjunto prioriza la calma y la privacidad de los huéspedes.',
                        'El volumen rodea la piscina para proteger visualmente el interior frente a las parcelas vecinas sin restar luz natural ni brisa. Muros blancos, columnas de piedra, barandillas de madera oscura y cerramientos acristalados de suelo a techo definen un ambiente tropical sereno, con habitaciones en ambos niveles abiertas a terrazas o balcones con vistas al agua.',
                        'El acceso se resuelve mediante un pórtico de madera tallada bajo cubierta tradicional flanqueado por jardineras decorativas. En el interior, los suelos pulidos, la madera cálida y una recepción situada junto a la entrada agilizan el registro diario sin perturbar el patio.',
                        'El borde de la piscina combina piedra natural, madera tratada frente a la humedad y parterres compactos. El drenaje queda integrado en el pavimento de la terraza, y tanto el aparcamiento como los accesos de servicio permanecen separados de los recorridos de los huéspedes.',
                    ]),
                ],
                'kost-gandamayu' => [
                    'title' => 'Kost Gandamayu',
                    'meta_title' => 'Kost Gandamayu Benoa | Obra Residencial 2 Plantas Bali',
                    'meta_description' => 'Residencia de alquiler de dos plantas en construcción en Benoa, Bali, por PT Sistem Jaya Abadi: estructura de hormigón armado, celosías, pasillos y balcones.',
                    'description' => implode("\n\n", [
                        'Actualmente en fase de acabados en Benoa, Kuta Selatan, Kost Gandamayu es una residencia de alquiler de dos plantas concebida para durar con un mantenimiento mínimo. Su fachada combina revoco blanco, cubierta de teja cerámica naranja, puertas y ventanas de madera, barandillas metálicas negras y un balcón corrido sombreado en la planta superior.',
                        'La obra emplea pórticos de hormigón armado, cerramiento de ladrillo y losa de cubierta de hormigón pensados para resistir el ambiente costero del sur de Bali. Una escalera exterior da acceso directo al nivel superior, mientras la planta baja se abre a un patio pavimentado con muro perimetral, portón y aparcamiento para motocicletas.',
                        'En los pasillos comunes, los revestimientos cerámicos y los bloques decorativos de celosía aportan luminosidad, ventilación continua y limpieza sencilla. Cada estancia dispone de contador individual, con las instalaciones eléctricas y de fontanería concentradas para facilitar el mantenimiento.',
                        'La selección de materiales prioriza la durabilidad: pavimentos cerámicos vidriados, acero lacado al horno, madera sellada frente a la intemperie y aleros profundos contra el sol y la lluvia. Los trabajos actuales se centran en el paisajismo y los remates finales antes de la entrega.',
                    ]),
                ],
                'kost-bukit-hijau-jimbaran' => [
                    'title' => 'Kost Bukit Hijau Jimbaran',
                    'meta_title' => 'Kost Bukit Hijau Jimbaran | Construcción en Bali',
                    'meta_description' => 'Obra residencial de dos plantas y doble bloque en Jimbaran, Bali, por PT Sistem Jaya Abadi, con estructura de hormigón armado, patio central y pasillos.',
                    'description' => implode("\n\n", [
                        'Situado cerca de la playa de Jimbaran y de la Universidad Udayana, en Kuta Selatan, Kost Bukit Hijau Jimbaran es un proyecto residencial de dos plantas organizado en dos bloques paralelos frente a un patio central luminoso. Pasillos abiertos y una escalera exterior de hormigón conectan ambas alas de manera directa.',
                        'La planificación de obra priorizó completar el pórtico de hormigón armado, el ladrillo, la losa de cubierta y las zonas húmedas antes de iniciar los acabados interiores, protegiendo carpinterías y revestimientos de las lluvias tropicales. Actualmente se instalan puertas y marcos de madera junto con pavimento cerámico de gran formato en ambos niveles.',
                        'Un eje central de circulación y un patio de servicio separan los dos bloques para que el mantenimiento, las entregas y el tránsito diario de los residentes no interfieran entre sí. En la planta superior, un balcón compartido se asoma al patio y lleva luz natural al núcleo del edificio.',
                        'Los muros revocados, los suelos de hormigón, la carpintería de madera y las barandillas lacadas se complementan con aleros profundos para ventilación cruzada. Continúan en marcha los acabados de fachada, la jardinería y la puerta de acceso.',
                    ]),
                ],
                'kos-d-mundeh' => [
                    'title' => 'Kos D-Mundeh',
                    'meta_title' => 'Kos D-Mundeh Benoa | Residencia Llave en Mano en Bali',
                    'meta_description' => 'Residencia de alquiler de dos plantas llave en mano en Benoa, Bali, por PT Sistem Jaya Abadi: habitaciones con aire acondicionado, balcones y aparcamiento.',
                    'description' => implode("\n\n", [
                        'Entregado llave en mano y actualmente en pleno funcionamiento en Benoa, Kuta Selatan, Kos D-Mundeh es un edificio residencial de alquiler de dos plantas con aire acondicionado y estética contemporánea. Su fachada de revoco gris y barandillas de acero negro contrasta con el acceso vallado, flanqueado por estatuas balinesas y una zona de entrada pavimentada.',
                        'Ambas plantas disponen las habitaciones a lo largo de pasillos abiertos para combinar ventilación natural con climatización individual. Cada estancia cuenta con puerta de madera, ventana, equipo de aire acondicionado y contador propio, y el piso superior se abre a un balcón continuo con jardineras.',
                        'En la planta baja, una marquesina metálica ligera resguarda el aparcamiento de motos separado del paso residencial. El adoquinado gris, la vegetación perimetral, el muro de cierre y la puerta de acero garantizan orden, seguridad y fácil mantenimiento.',
                        'PT Sistem Jaya Abadi coordinó el proyecto completo bajo un único equipo, abarcando estructura, acabados arquitectónicos, instalaciones eléctricas y de fontanería y paisajismo exterior listo para operar desde el primer día.',
                    ]),
                ],
                'kost-kedaung' => [
                    'title' => 'Kost Kedaung',
                    'meta_title' => 'Kost Kedaung Benoa | Residencia en U en Bali',
                    'meta_description' => 'Residencia de alquiler en U de dos plantas en construcción en Benoa, Bali, por PT Sistem Jaya Abadi, con puertas de vidrio, muebles de madera y celosías.',
                    'description' => implode("\n\n", [
                        'Organizado en torno a un patio en forma de U en Benoa, Kuta Selatan, Kost Kedaung es un proyecto residencial de dos plantas que combina luminosidad generosa con materiales preparados para el clima costero. Los revocos en tonos crema y melocotón, la cubierta inclinada de teja cerámica y las grandes puertas de vidrio aportan una imagen cálida y actual.',
                        'La planta baja se abre directamente al patio mediante puertas acristaladas de altura completa, mientras el nivel superior recorre un pasillo cubierto con barandilla de acero negro. Columnas revestidas de piedra natural, paneles decorativos de celosía, apliques de pared y un santuario balinés en la entrada aportan identidad local.',
                        'Las habitaciones se equipan para estancias prolongadas con revestimientos cerámicos de gran formato, armarios de madera, escritorios y pequeñas cocinas. Las zonas húmedas y bajantes se agrupan para simplificar las revisiones, manteniendo libre de tránsito el patio central.',
                        'Con la estructura de hormigón armado, la cubierta y el acristalamiento finalizados, la obra avanza ahora en la pavimentación del patio, la vegetación tropical y los acabados finales resistentes al aire marino.',
                    ]),
                ],
                'guest-house-perintis' => [
                    'title' => 'Guest House Perintis',
                    'meta_title' => 'Guest House Perintis Bali | Construcción Hotelera Bali',
                    'meta_description' => 'Casa de huéspedes de dos plantas en construcción en Bali por PT Sistem Jaya Abadi: tejado a cuatro aguas, terrazas superiores, celosías y hormigón armado.',
                    'description' => implode("\n\n", [
                        'En construcción en la zona de Perintis Utama, Bali, Guest House Perintis es una casa de huéspedes de dos plantas centrada en amplias terrazas superiores y una llegada clara y acogedora. Su estructura de hormigón armado, cerramientos revocados y tejado a cuatro aguas de teja cerámica dibujan una silueta tropical sólida.',
                        'En la planta superior, las habitaciones se retranquean tras una terraza corrida que aporta sombra constante y espacio exterior privado. La planta baja se articula en torno a un patio de entrada y una zona cubierta de llegada para facilitar la recepción de viajeros.',
                        'Las amplias ventanas y las celosías perforadas protegen la intimidad de los huéspedes sin bloquear la ventilación cruzada. Con la estructura, la albañilería y la cubierta levantadas, avanzan el tejado, los revocos, el acristalamiento y la preinstalación eléctrica y sanitaria.',
                        'Los pavimentos cerámicos, las puertas de madera maciza, la cerrajería lacada, el portón y la jardinería se ejecutan dentro de la misma fase para permitir una puesta en marcha inmediata tras la entrega.',
                    ]),
                ],
                'kedaung-homestay' => [
                    'title' => 'Kedaung Homestay',
                    'meta_title' => 'Kedaung Homestay Benoa | Alojamiento Boutique en Bali',
                    'meta_description' => 'Alojamiento boutique de una planta y cubierta plana en construcción en Benoa, Bali, por PT Sistem Jaya Abadi, con patio ajardinado en U y celosías.',
                    'description' => implode("\n\n", [
                        'Ubicado en una zona tranquila de Benoa, Kuta Selatan, Kedaung Homestay es un alojamiento boutique de una planta y cubierta plana dispuesto en U abierta alrededor de un jardín central. Los árboles existentes en la parcela se han conservado desde el inicio para aportar sombra natural y frescura desde el primer día.',
                        'Las habitaciones recorren el perímetro del patio tras un pasillo cubierto que conecta la entrada, la zona común y cada dormitorio. Los huecos acristalados amplios y las celosías del acceso equilibran privacidad, luz natural y ventilación tropical.',
                        'La estructura principal, compuesta por pórticos de hormigón armado, fábrica de ladrillo y losa plana de hormigón, ya está completada. Los trabajos actuales abarcan revocos, acristalamiento e instalaciones ocultas de fontanería y electricidad.',
                        'Con muros revocados, suelos cerámicos, puertas de madera y carpintería metálica tratada, el proyecto ofrecerá un alojamiento sereno y de fácil mantenimiento a pocos minutos de la playa de Benoa y Nusa Dua.',
                    ]),
                ],
            ],
            'ru' => [
                'kost-perintis-utama' => [
                    'title' => 'Kost Perintis Utama',
                    'meta_title' => 'Kost Perintis Utama | Строительство коста на Бали',
                    'meta_description' => 'Завершённый двухэтажный доходный дом (кост) на Бали от PT Sistem Jaya Abadi: крытая парковка, общий балкон, удобные инженерные узлы и тропическая отделка.',
                    'description' => implode("\n\n", [
                        'Kost Perintis Utama — завершённый двухэтажный кост (доходный дом для долгосрочной аренды) на Бали, объединяющий компактные приватные комнаты и просторные общие зоны. Планировка рассчитана на спокойное повседневное проживание и удобную эксплуатацию для владельца.',
                        'Фасад сочетает белую штукатурку, деревянные двери и окна и матовые чёрные стальные ограждения. У входа расположены мощёный двор и небольшой балийский алтарь, а крытый навес для автомобиля и байков чётко отделён от пешеходной дорожки жильцов.',
                        'Каждая комната имеет защищённый вход и индивидуальный электросчётчик, а сантехнические и электрические линии сведены в доступные сервисные узлы. Глубокие свесы крыши, глазурованная плитка и сквозная вентиляция сохраняют коридоры светлыми и прохладными круглый год. На верхнем этаже обустроен общий балкон-лаунж с деревянной мебелью и стеклянным ограждением.',
                        'Вестибюль первого этажа оформлен каменными колоннами, деревянными диванами и резной балийской панелью. Продуманный дренаж, озеленение по периметру и влагостойкая древесина упрощают обслуживание здания без неудобств для жильцов.',
                    ]),
                ],
                'kost-cendrawasih' => [
                    'title' => 'Kost Cendrawasih',
                    'meta_title' => 'Kost Cendrawasih в Беноа | Доходный дом на Бали',
                    'meta_description' => 'Одноэтажный кост в Беноа, Бали, построенный PT Sistem Jaya Abadi: традиционный балийский павильон, каменный цоколь, сад и крытая парковка для байков.',
                    'description' => implode("\n\n", [
                        'Расположенный на улице Jalan Cendrawasih в Беноа (Кута Селатан), Kost Cendrawasih представляет собой одноэтажный кост, где практичные комнаты для аренды сочетаются с традиционной балийской архитектурой. Мощёный внутренний двор связывает ряд комнат с зелёным садом и открытым балийским павильоном.',
                        'Белые штукатурные стены, деревянные проёмы и резные наличники органично вписывают здание в местный контекст. Цоколь из натурального камня защищает нижнюю часть стен от брызг дождя и сырости, а входные ворота с каменными столбами, тёмным деревом и резной кровлей создают приватную границу со стороны улицы.',
                        'Комнаты смещены вглубь за крытую галерею, формируя тенистый переход между личным и общим пространством. Глубокие свесы и продуманное расположение окон обеспечивают сквозную вентиляцию, а тенистый павильон служит местом для отдыха, обедов и спокойной работы.',
                        'Парковка для байков вынесена в сторону от главной дорожки. Износостойкая плитка, встроенный дренаж двора и неприхотливые тропические растения делают объект экономичным и простым в обслуживании.',
                    ]),
                ],
                'karang-graha-homestay' => [
                    'title' => 'Karang Graha Homestay',
                    'meta_title' => 'Karang Graha Homestay Беноа | Мини-отель на Бали',
                    'meta_description' => 'Двухэтажный бутик-хоумстей с бассейном в Беноа, Бали, от PT Sistem Jaya Abadi: номера с балконами, ресепшн, терраса из камня и резное дерево.',
                    'description' => implode("\n\n", [
                        'Karang Graha Homestay — двухэтажный бутик-хоумстей в Беноа, Кута Селатан, выстроенный вокруг центрального бассейна и зелёного внутреннего двора. Объект ориентирован на краткосрочное размещение рядом с Нуса-Дуа и пляжем Беноа, где главная ценность — тишина и приватность гостей.',
                        'Корпуса охватывают бассейн по периметру, закрывая двор от соседних построек и сохраняя открытость к солнцу и морскому бризу. Белые стены, каменные колонны, тёмные деревянные перила и панорамное остекление формируют спокойную тропическую эстетику, а каждый номер на обоих этажах выходит на тенистую террасу или балкон с видом на воду.',
                        'Вход выделен резным деревянным порталом под традиционной кровлей и декоративными кашпо. Внутри полированная плитка, тёплое дерево и стойка ресепшн рядом со входом позволяют удобно принимать гостей, не нарушая спокойствие у бассейна.',
                        'Терраса бассейна отделана натуральным камнем, влагостойкой древесиной и компактными цветниками. Дренаж встроен в уровень мощения, а парковка и служебные проходы полностью отделены от гостевых маршрутов.',
                    ]),
                ],
                'kost-gandamayu' => [
                    'title' => 'Kost Gandamayu',
                    'meta_title' => 'Kost Gandamayu Беноа | Строительство коста на Бали',
                    'meta_description' => 'Строящийся двухэтажный кост в Беноа, Бали, от PT Sistem Jaya Abadi: железобетонный каркас, плиточные коридоры, вентиляционные ростеры и балконы.',
                    'description' => implode("\n\n", [
                        'Находящийся на стадии чистовой отделки в Беноа (Кута Селатан), Kost Gandamayu — двухэтажный доходный дом (кост), спроектированный для долговечной эксплуатации с минимальными затратами на уход. Белый фасад сочетается с терракотовой черепичной крышей, деревянными дверями, чёрными стальными перилами и тенистым балконом второго этажа.',
                        'Несущая часть выполнена из монолитного железобетонного каркаса, кирпичного заполнения и бетонной плиты перекрытия с учётом прибрежного климата Южного Бали. Наружная лестница ведёт на второй уровень, а комнаты первого этажа выходят в мощёный двор с ограждением по периметру, воротами и парковкой для байков.',
                        'Общие коридоры отделаны керамической плиткой и декоративными вентиляционными блоками (ростерами), которые обеспечивают постоянный приток воздуха и лёгкую уборку. В каждой комнате предусмотрен отдельный счётчик, а электрика и сантехника сгруппированы для быстрого сервиса.',
                        'Материалы подобраны с прицелом на долгий срок службы: глазурованная плитка, сталь с порошковым покрытием, защищённая древесина и глубокие свесы крыши от тропических ливней. Сейчас завершаются работы по озеленению и финальной отделке.',
                    ]),
                ],
                'kost-bukit-hijau-jimbaran' => [
                    'title' => 'Kost Bukit Hijau Jimbaran',
                    'meta_title' => 'Kost Bukit Hijau Джимбаран | Строительство на Бали',
                    'meta_description' => 'Строящийся двухэтажный кост из двух корпусов в Джимбаране, Бали, от PT Sistem Jaya Abadi: монолитный каркас, внутренний двор и открытые галереи.',
                    'description' => implode("\n\n", [
                        'Расположенный рядом с пляжем Джимбаран и университетом Удаяна в Кута Селатан, Kost Bukit Hijau Jimbaran — строящийся двухэтажный кост из двух параллельных корпусов вокруг светлого внутреннего двора. Оба крыла объединены открытыми галереями и наружной бетонной лестницей.',
                        'График строительства выстроен так, чтобы полностью завершить железобетонный каркас, кладку, кровельную плиту и влажные зоны до старта интерьерных работ — это защищает отделку от тропических дождей. Сейчас на обоих этажах монтируются деревянные двери, оконные рамы и крупноформатная плитка в коридорах.',
                        'Центральная ось движения и служебный двор разделяют жилые корпуса, поэтому доставка, обслуживание и потоки жильцов не пересекаются. На верхнем этаже общий балкон выходит во двор и наполняет центр здания естественным светом.',
                        'Штукатурные стены, бетонные полы, деревянные элементы и ограждения с порошковым покрытием дополняются глубокими свесами для естественной вентиляции. На площадке продолжаются отделка фасадов, озеленение и монтаж входных ворот.',
                    ]),
                ],
                'kos-d-mundeh' => [
                    'title' => 'Kos D-Mundeh',
                    'meta_title' => 'Kos D-Mundeh Беноа | Кост под ключ на Бали',
                    'meta_description' => 'Готовый двухэтажный кост под ключ с кондиционерами в Беноа, Бали, от PT Sistem Jaya Abadi: охраняемый вход, балконы и крытая парковка.',
                    'description' => implode("\n\n", [
                        'Сданный под ключ и уже заселённый в Беноа (Кута Селатан), Kos D-Mundeh — современный двухэтажный кост с кондиционированными комнатами. Лаконичный серый фасад и чёрные стальные перила сочетаются с закрытым въездом, оформленным парными балийскими статуями и аккуратной мощёной площадкой.',
                        'На обоих уровнях комнаты расположены вдоль открытых коридоров, совмещая естественное проветривание с индивидуальным кондиционированием. В каждом юните установлены деревянные двери и окна, кондиционер и собственный счётчик, а второй этаж выходит на длинный балкон с растениями.',
                        'На первом этаже лёгкий металлический навес защищает парковку для байков, отделённую от жилого прохода. Серая брусчатка, озеленение по краям, капитальное ограждение и стальные ворота обеспечивают порядок, безопасность и простоту ухода.',
                        'PT Sistem Jaya Abadi выполнила весь проект под ключ силами одной команды — от конструктива и архитектурной отделки до электрики, сантехники и благоустройства участка с готовностью к немедленной сдаче в аренду.',
                    ]),
                ],
                'kost-kedaung' => [
                    'title' => 'Kost Kedaung',
                    'meta_title' => 'Kost Kedaung Беноа | П-образный кост на Бали',
                    'meta_description' => 'Строящийся двухэтажный кост с П-образным двором в Беноа, Бали, от PT Sistem Jaya Abadi: панорамные двери, меблировка из дерева, мини-кухни и ростеры.',
                    'description' => implode("\n\n", [
                        'Построенный вокруг П-образного внутреннего двора в Беноа (Кута Селатан), Kost Kedaung — двухэтажный доходный дом, где максимум дневного света сочетается с материалами, стойкими к прибрежному климату. Тёплые кремово-персиковые фасады, скатная черепичная крыша и высокие стеклянные двери создают более жилую и светлую атмосферу, чем в типовых костах.',
                        'Номера первого этажа выходят прямо во двор через панорамные раздвижные двери, а верхний уровень огибает крытая галерея с чёрными стальными перилами. Каменная облицовка колонн, декоративные вентиляционные блоки (ростеры), настенные светильники и балийский алтарь у входа придают объекту узнаваемый местный характер.',
                        'Интерьеры подготовлены для комфортного длительного проживания: крупноформатная настенная плитка, деревянные шкафы, рабочие столы и компактные мини-кухни. Влажные зоны и стояки сгруппированы для удобного сервиса, оставляя центральный двор свободным и тихим.',
                        'Железобетонный каркас, кровля и остекление уже готовы. Сейчас ведутся мощение двора, высадка тропических растений и финальная отделка материалами, рассчитанными на морской воздух Южного Бали.',
                    ]),
                ],
                'guest-house-perintis' => [
                    'title' => 'Guest House Perintis',
                    'meta_title' => 'Guest House Perintis Бали | Строительство гестхауса',
                    'meta_description' => 'Строительство двухэтажного гестхауса на Бали от PT Sistem Jaya Abadi: вальмовая черепичная крыша, широкие террасы, ростеры и монолитный каркас.',
                    'description' => implode("\n\n", [
                        'Строящийся в районе Perintis Utama на Бали, Guest House Perintis — двухэтажный гостевой дом с просторными верхними террасами и удобной входной группой. Монолитный железобетонный каркас, оштукатуренные стены и вальмовая крыша из глиняной черепицы формируют надёжный тропический силуэт.',
                        'На втором этаже гостевые комнаты утоплены за широкой сквозной террасой, обеспечивая каждому номеру тень и личную зону отдыха на свежем воздухе. Первый этаж организован вокруг входного дворика и крытой зоны подъезда для комфортного заезда гостей.',
                        'Большие оконные проёмы и перфорированные блоки-ростеры сохраняют приватность номеров, пропуская естественную сквозную вентиляцию. Каркас, кладка и стропильная система готовы; сейчас идут укладка черепицы, штукатурные работы, остекление и черновая разводка инженерных систем (MEP).',
                        'Керамическая плитка, двери из массива, металл с порошковым покрытием, входные ворота и озеленение входят в единый этап строительства, чтобы гестхаус был готов к запуску сразу после сдачи.',
                    ]),
                ],
                'kedaung-homestay' => [
                    'title' => 'Kedaung Homestay',
                    'meta_title' => 'Kedaung Homestay Беноа | Бутик-хоумстей на Бали',
                    'meta_description' => 'Одноэтажный бутик-хоумстей с плоской кровлей в Беноа, Бали, от PT Sistem Jaya Abadi: П-образный сад, монолитный каркас и фасад с ростерами.',
                    'description' => implode("\n\n", [
                        'Расположенный в тихом квартале Беноа (Кута Селатан), Kedaung Homestay — одноэтажный бутик-хоумстей с плоской кровлей и открытой П-образной планировкой вокруг зелёного сада. Взрослые деревья на участке сохранены с самого начала стройки, чтобы готовый объект сразу получил естественную тень и живую зелень.',
                        'Гостевые номера расположены вдоль сада за крытой галереей, объединяющей вход, общую лаунж-зону и приватные комнаты. Большое остекление и декоративные вентиляционные ростеры у входа сочетают приватность с естественным светом и тропическим воздухообменом.',
                        'Монолитный конструктив — железобетонный каркас, кирпичная кладка и плоская бетонная плита кровли — полностью завершён. На текущей стадии выполняются штукатурка стен, монтаж остекления и скрытая прокладка электрики и сантехники.',
                        'Сочетание оштукатуренных стен, керамической плитки, деревянных дверей и защищённого металла обеспечит долговечность и простоту управления камерным садовым хоумстеем в нескольких минутах от пляжа Беноа и Нуса-Дуа.',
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
