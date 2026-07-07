<?php
/**
 * Contenu rédactionnel officiel de ARAILD
 * Source : Fiche de présentation de ARAILD
 * Centralise les textes réels afin d'éviter toute duplication et tout faux contenu.
 */

return [
    'sigle' => 'ARAILD',
    'nom_complet' => "Action pour la Recherche et l'Appui aux Initiatives Locales de Développement",
    'slogan_fr' => 'Rejoignez-nous pour bâtir des communautés autonomes et prospères !',
    'slogan_en' => 'With ARAILD, we believe in the strength of solidarity.',
    'creation' => [
        'date_creation' => '10 septembre 2018',
        'date_legalisation' => '13 mai 2019',
        'lieu_legalisation' => 'Préfecture du Département de la Mifi, Cameroun',
        'texte' => "Créée le 10 septembre 2018, l'association Action pour la Recherche et l'Appui aux Initiatives Locales de Développement (ARAILD) a été légalisée le 13 mai 2019 à la préfecture du Département de la Mifi, Cameroun, conformément à la loi n° 90/053 du 19 décembre 1990. Elle est apolitique, laïque et à but non lucratif.",
        'recepisse' => 'N° 044/RDA/F35/SAAJP du 13 Mai 2019',
        'nui' => 'M051914415422D',
    ],
    'vision' => "Une société inclusive, résiliente et équitable où chaque communauté locale dispose des moyens de son propre développement.",
    'mission' => "L'identification et l'appui des actions locales pouvant contribuer à l'épanouissement de l'homme dans la perspective d'un développement durable.",
    'objectifs' => [
        "Contribuer à la réduction de la pauvreté et à l'autonomie des populations vulnérables.",
        "Renforcer l'accès aux soins, à l'éducation et à la protection des populations à risque.",
        "Renforcer la résilience des communautés face aux défis environnementaux.",
        "Favoriser une gouvernance locale participative et des alliances durables.",
    ],
    'valeurs' => [
        ['nom' => 'Solidarité', 'icone' => 'fa-hands-holding-child', 'texte' => "Nous agissons aux côtés des communautés, dans un esprit d'entraide et de partage, pour construire ensemble des solutions durables."],
        ['nom' => 'Équité', 'icone' => 'fa-scale-balanced', 'texte' => "Nous veillons à ce que chaque personne, sans distinction, bénéficie d'un accès juste aux opportunités et aux ressources."],
        ['nom' => 'Responsabilité', 'icone' => 'fa-hand-holding-heart', 'texte' => "Nous rendons compte de nos actions avec transparence auprès des communautés et de nos partenaires."],
        ['nom' => 'Innovation', 'icone' => 'fa-lightbulb', 'texte' => "Nous encourageons des approches créatives et adaptées pour répondre efficacement aux défis locaux."],
        ['nom' => 'Engagement communautaire', 'icone' => 'fa-people-group', 'texte' => "Nous plaçons les communautés locales au cœur de chaque initiative, de la conception à l'évaluation."],
    ],
    'gouvernance' => [
        ['nom' => 'Assemblée Générale', 'description' => 'Organe suprême de décision.'],
        ['nom' => "Conseil d'Administration", 'description' => "Organe d'orientation stratégique de l'organisation."],
        ['nom' => 'Direction Exécutive', 'description' => 'Responsable de la gestion quotidienne et de la coordination des activités.'],
        ['nom' => 'Commissions et Cellules Techniques', 'description' => 'Structures opérationnelles en charge des programmes et projets.'],
    ],
    'partenariats_texte' => "L'ARAILD collabore avec divers partenaires nationaux et internationaux, notamment les collectivités locales, les ONG, les institutions académiques et les bailleurs de fonds, afin de maximiser l'impact de ses actions.",
    'perspectives_texte' => "L'ARAILD aspire à renforcer son ancrage local et à développer des programmes novateurs adaptés aux besoins des communautés, tout en consolidant ses mécanismes de suivi et d'évaluation pour une meilleure efficacité.",
    'axes' => [
        [
            'slug' => 'autonomisation-economique',
            'numero' => 1,
            'titre' => 'Autonomisation économique, développement inclusif et sécurité alimentaire',
            'titre_court' => 'Autonomisation économique',
            'icone' => 'fa-seedling',
            'image' => 'axe-1-autonomisation.jpg',
            'objectif' => "Contribuer à la réduction de la pauvreté, à l'autonomie des populations vulnérables, et à l'amélioration de la sécurité alimentaire et nutritionnelle, en particulier pour les femmes, les jeunes et les personnes handicapées, à travers des initiatives économiques durables et résilientes.",
            'activites' => [
                "Mise en place et renforcement des Associations Villageoises d'Épargne et de Crédit (AVEC).",
                "Appui aux Activités Génératrices de Revenus (AGR) et aux coopératives.",
                "Formation en entrepreneuriat rural et développement de compétences techniques.",
                "Promotion de l'agriculture durable, de la transformation locale et des circuits courts pour garantir la disponibilité alimentaire et réduire les pertes post-récolte.",
                "Facilitation de l'accès aux marchés et aux opportunités économiques.",
                "Mise en œuvre de programmes de renforcement de la sécurité alimentaire et nutritionnelle, y compris l'appui à la production vivrière, la diversification alimentaire et l'éducation nutritionnelle.",
            ],
        ],
        [
            'slug' => 'sante-communautaire',
            'numero' => 2,
            'titre' => 'Accès équitable aux services sociaux fondamentaux (Santé, Éducation et Protection)',
            'titre_court' => 'Santé communautaire',
            'icone' => 'fa-heart-pulse',
            'image' => 'axe-2-sante.jpg',
            'objectif' => "Renforcer l'accès aux soins de santé, à une éducation de qualité et à la protection sociale pour les populations à risque et vulnérables.",
            'activites' => [
                "Promotion de la santé communautaire et des pratiques de prévention (hygiène, nutrition, santé reproductive).",
                "Alphabétisation, formation professionnelle et développement de compétences essentielles.",
                "Promotion de l'éducation inclusive pour les enfants en situation de handicap et autres groupes marginalisés.",
                "Appui à la mise en place et au renforcement des mutuelles sociales communautaires.",
            ],
        ],
        [
            'slug' => 'resilience-ecologique',
            'numero' => 3,
            'titre' => 'Résilience climatique et gestion durable des ressources',
            'titre_court' => 'Résilience écologique',
            'icone' => 'fa-leaf',
            'image' => 'axe-3-resilience.jpg',
            'objectif' => "Renforcer la résilience des communautés face aux défis environnementaux et promouvoir une gestion durable des ressources naturelles pour un développement écologique.",
            'activites' => [
                "Mise en œuvre de programmes de reboisement participatif et de gestion durable des forêts.",
                "Éducation environnementale et sensibilisation aux changements climatiques.",
                "Promotion des pratiques agroécologiques et de l'agriculture résiliente au climat.",
                "Promotion des énergies renouvelables et de solutions énergétiques durables.",
                "Gestion intégrée des déchets et assainissement.",
            ],
        ],
        [
            'slug' => 'gouvernance-locale',
            'numero' => 4,
            'titre' => 'Gouvernance participative et consolidation de la paix',
            'titre_court' => 'Gouvernance locale',
            'icone' => 'fa-people-roof',
            'image' => 'axe-4-gouvernance.jpg',
            'objectif' => "Favoriser une gouvernance locale participative, renforcer les alliances durables et promouvoir la cohésion sociale et la prévention des conflits.",
            'activites' => [
                "Appui aux Collectivités Territoriales Décentralisées (CTD) dans les processus de développement local et de décentralisation.",
                "Mise en place de dialogues communautaires et de cadres de concertation pour le développement local.",
                "Renforcement des capacités des Organisations de la Société Civile (OSC) et des leaders locaux.",
                "Mécanismes de prévention et de résolution pacifique des conflits communautaires.",
                "Développement de partenariats multi-acteurs (gouvernement, société civile, secteur privé, bailleurs de fonds).",
            ],
        ],
    ],
    'impact' => [
        ['valeur' => 115, 'label' => 'Causeries éducatives', 'icone' => 'fa-comments'],
        ['valeur' => 560, 'label' => 'Personnes sensibilisées', 'icone' => 'fa-people-group'],
        ['valeur' => 222, 'label' => 'Consultations gratuites', 'icone' => 'fa-stethoscope'],
        ['valeur' => 21, 'label' => 'Personnes formées', 'icone' => 'fa-graduation-cap'],
    ],
    'contacts' => [
        'siege' => [
            'nom' => 'Siège social',
            'adresse' => 'Entrée CCO, Bafoussam - Cameroun',
            'bp' => 'B.P. 1346 Bafoussam',
            'tel' => '+237 676 460 158',
        ],
        'antennes' => [
            ['ville' => 'Yaoundé', 'adresse' => 'Mvog-Ada, face Collège Notre-Dame des Victoires', 'tel' => '+237 697 372 993'],
            ['ville' => 'Bamenda', 'adresse' => 'Mile Six, Nkwen', 'tel' => '+237 653 960 097'],
            ['ville' => 'Dschang', 'adresse' => "À côté de la Pharmacie de l'Unité", 'tel' => '+237 650 708 330'],
        ],
    ],
];
