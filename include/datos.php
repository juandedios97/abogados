<?php
// ============================================================
//  DATOS DE LOMBANA SERVICES SL
//  Todo el contenido que se repite en la web está aquí:
//  cambia un dato en este archivo y se actualiza en todas las páginas.
// ============================================================

$empresa = [
    'nombre'    => 'Lombana Services SL',
    'eslogan'   => 'Tu defensa, mi compromiso.',
    'lema'      => 'La justicia no es un lujo, es tu derecho. Estoy aquí para defenderlo.',
    'web'       => 'www.lombanaservices.com',
    'email'     => 'secretaria@lombanaservices.com',
    'email2'    => 'yolandamonabang@live.com',
    'telefonos' => ['+240 222 273 326', '+240 550 273 326', '+240 555 273 326', '+34 633 398 586'],
    'whatsapp'  => '240222273326',          // sin + ni espacios
    'direccion' => 'Guinea Ecuatorial',     // PENDIENTE: dirección exacta de la oficina
    'ciudades'  => 'Malabo · Bata · Ebibeyin',
    'horario'   => '',                      // PENDIENTE: p. ej. 'Lunes - Viernes 8:00 - 16:00'
];

$servicios = [
    'asesoramiento-juridico' => [
        'titulo'  => 'Asesoramiento jurídico',
        'icono'   => 'fa-balance-scale',
        'imagen'  => 'images/lombana/juridico.jpg',
        'resumen' => 'Defensa y asesoramiento eficaz en Derecho Público y Privado ante los principales órganos jurisdiccionales del país.',
        'texto'   => [
            'Con una sólida trayectoria en la resolución de más de un centenar de expedientes en los principales órganos jurisdiccionales del país, incluyendo Malabo, Bata y Ebibeyin, nos hemos posicionado como un referente en el ámbito legal.',
            'Nuestra especialización abarca una amplia gama de disciplinas del Derecho Público y Privado, garantizando a nuestros clientes una defensa y un asesoramiento eficaz en cada uno de los procesos.',
        ],
        'puntos'  => ['Representación y defensa en tribunales', 'Asesoramiento a empresas y particulares', 'Derecho Público y Privado', 'Presencia en Malabo, Bata y Ebibeyin'],
    ],
    'transito-aduana' => [
        'titulo'  => 'Tránsito de aduana',
        'icono'   => 'fa-ship',
        'imagen'  => '',
        'resumen' => 'Facilitamos el tránsito y la gestión aduanera de sus mercancías en Guinea Ecuatorial, de forma ágil y conforme a la normativa.',
        'texto'   => [
            'Trabajamos para facilitar el tránsito y la gestión aduanera de las mercancías de nuestros clientes, reduciendo tiempos y evitando incidencias en frontera.',
            'Nos encargamos de la documentación y los trámites necesarios para que sus operaciones de comercio internacional se desarrollen con seguridad jurídica.',
        ],
        'puntos'  => ['Gestión de trámites aduaneros', 'Documentación de importación y exportación', 'Seguimiento del despacho de mercancías', 'Cumplimiento de la normativa vigente'],
    ],
    'exportacion-importacion-betun' => [
        'titulo'  => 'Exportación e importación de betún y sustancias bituminosas',
        'icono'   => 'fa-industry',
        'imagen'  => 'images/lombana/betun.jpg',
        'resumen' => 'Optimizamos los procesos de exportación e importación de betún y productos bituminosos para empresas de todos los tamaños.',
        'texto'   => [
            'Acompañamos a las empresas en la exportación e importación de betún y sustancias bituminosas, optimizando cada fase del proceso.',
            'Combinamos nuestro conocimiento del comercio internacional, la logística y el marco jurídico para que cada operación sea eficiente y segura.',
        ],
        'puntos'  => ['Operaciones de exportación e importación', 'Coordinación logística del suministro', 'Soporte jurídico y contractual', 'Empresas de todos los tamaños'],
    ],
    'mantenimiento-espacios-verdes' => [
        'titulo'  => 'Mantenimiento de espacios verdes',
        'icono'   => 'fa-leaf',
        'imagen'  => '',
        'resumen' => 'Cuidado y mantenimiento de jardines y zonas verdes para empresas, instituciones y particulares.',
        'texto'   => [
            'Ofrecemos servicios de mantenimiento de espacios verdes para empresas, instituciones y particulares.',
            'Nos ocupamos de que sus jardines y zonas verdes estén siempre cuidados, con un servicio fiable y adaptado a cada espacio.',
        ],
        'puntos'  => ['Mantenimiento periódico', 'Jardines y zonas verdes', 'Empresas, instituciones y particulares', 'Servicio adaptado a cada espacio'],
    ],
    'logistica' => [
        'titulo'  => 'Logística en general',
        'icono'   => 'fa-truck',
        'imagen'  => '',
        'resumen' => 'Soluciones logísticas integrales para mover su mercancía con eficiencia, dentro y fuera de Guinea Ecuatorial.',
        'texto'   => [
            'Ofrecemos soluciones integrales en el ámbito de la logística para que sus productos lleguen a su destino a tiempo y en buenas condiciones.',
            'Coordinamos transporte, almacenaje y gestión documental, integrando la parte logística con el tránsito aduanero y el asesoramiento empresarial.',
        ],
        'puntos'  => ['Coordinación de transporte', 'Gestión integral de envíos', 'Integración con trámites de aduana', 'Asesoramiento empresarial'],
    ],
];

// ---- Equipo ----
// PENDIENTE: nombres y cargos de los otros dos (la chica de rosa y el chico de traje azul de la foto de grupo).
$equipo = [
    ['nombre' => 'Yolanda Monabang Mba Nkara', 'cargo' => 'Gerente', 'foto' => 'images/lombana/gerente.jpg'],
    ['nombre' => 'Nombre Apellido', 'cargo' => 'Cargo', 'foto' => 'images/lombana/miembro-2.jpg'],
    ['nombre' => 'Nombre Apellido', 'cargo' => 'Cargo', 'foto' => 'images/lombana/miembro-3.jpg'],
];

function e($t) { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
function tel_link($t) { return 'tel:' . preg_replace('/[^0-9+]/', '', $t); }
