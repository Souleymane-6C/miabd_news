-- =====================================================================
--  MGLSI News — Base de données (v1)
--  À importer via phpMyAdmin ou :
--    C:\xampp\mysql\bin\mysql.exe -u root < database\mglsi_news.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS mglsi_news
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mglsi_news;

-- Garantit la bonne interprétation des accents (é, à, ç…) à l'import
SET NAMES utf8mb4;

-- On supprime dans le bon ordre (Article dépend de Categorie)
DROP TABLE IF EXISTS Article;
DROP TABLE IF EXISTS Categorie;

CREATE TABLE Categorie(
    id      INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE Article(
    id               INT PRIMARY KEY AUTO_INCREMENT,
    titre            VARCHAR(255) NOT NULL,
    contenu          TEXT NOT NULL,
    dateCreation     DATETIME DEFAULT CURRENT_TIMESTAMP,
    dateModification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    categorie        INT,
    CONSTRAINT fk_categorie_article
        FOREIGN KEY (categorie) REFERENCES Categorie(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Catégories
-- ---------------------------------------------------------------------
INSERT INTO Categorie(id, libelle) VALUES
    (1, 'Sport'),
    (2, 'Santé'),
    (3, 'Education'),
    (4, 'Politique'),
    (5, 'Économie');

-- ---------------------------------------------------------------------
--  Articles (contenu réel — Sénégal & Monde)
-- ---------------------------------------------------------------------
INSERT INTO Article (titre, contenu, categorie, dateCreation) VALUES
(
 'Le Sénégal sacré champion d''Afrique de football',
 'Portée par une génération dorée, l''équipe nationale du Sénégal a inscrit son nom au palmarès de la Coupe d''Afrique des Nations en battant l''Égypte lors d''une finale à suspense décidée aux tirs au but. Sadio Mané, capitaine et symbole de cette équipe, a transformé le penalty décisif sous les yeux de milliers de supporters massés à Dakar.

Ce premier titre continental, longtemps attendu, récompense des années de travail et de constance. Des rues de la Médina à la Place de la Nation, la fête a gagné tout le pays : klaxons, drapeaux vert-jaune-rouge et chants ont rythmé une nuit historique.

Au-delà du trophée, cette victoire consacre un projet sportif de long terme et inspire toute une jeunesse qui rêve désormais de porter, à son tour, le maillot des Lions de la Teranga.',
 1, '2026-02-06 22:30:00'
),
(
 'La CAN s''ouvre dans une ferveur populaire exceptionnelle',
 'La Coupe d''Afrique des Nations a débuté sous un soleil éclatant, réunissant les meilleures sélections du continent. Dès le match d''ouverture, les stades flambant neufs ont affiché complet, témoignant de l''engouement pour la plus grande compétition de football africaine.

Cette édition met l''accent sur les infrastructures modernes, la couverture médiatique numérique et l''accueil des supporters venus de tout le continent. Les organisateurs saluent une logistique maîtrisée et une affluence record dès les premières journées.

Les regards se tournent désormais vers les favoris, mais l''histoire de la CAN rappelle qu''aucun résultat n''est joué d''avance : les surprises font partie de l''âme de cette compétition.',
 1, '2026-01-13 18:00:00'
),
(
 'Basket : les Lionnes en route vers l''AfroBasket',
 'L''équipe nationale féminine de basket-ball intensifie sa préparation en vue de l''AfroBasket. Après plusieurs stages de cohésion et des matchs amicaux de haut niveau, le staff technique affiche des ambitions claires : viser le podium continental.

La sélection s''appuie sur un mélange d''expérience et de jeunes talents formés dans les centres locaux et à l''étranger. La discipline collective et l''intensité défensive seront les clés de la compétition.',
 1, '2026-05-20 15:00:00'
),
(
 'Santé : une vaste campagne de vaccination lancée à travers le pays',
 'Les autorités sanitaires ont lancé une campagne nationale de vaccination visant à renforcer la couverture vaccinale des enfants et à prévenir les maladies évitables. Des équipes mobiles se déploient jusque dans les zones rurales les plus reculées.

Cette initiative, menée en partenariat avec les structures de santé communautaires, met l''accent sur la sensibilisation des familles. Les professionnels de santé rappellent que la vaccination reste l''un des moyens les plus efficaces et les plus économiques de protéger les populations.

Un dispositif de suivi numérique permet cette année de mieux tracer les doses administrées et d''assurer la continuité des soins.',
 2, '2026-03-11 09:00:00'
),
(
 'Nutrition : lutter contre le diabète par l''alimentation',
 'Face à la progression du diabète, les nutritionnistes appellent à repenser les habitudes alimentaires. Réduire les sucres ajoutés, privilégier les céréales complètes, les légumes locaux et l''activité physique régulière font partie des recommandations essentielles.

Des ateliers de sensibilisation sont organisés dans les quartiers pour apprendre à composer des repas équilibrés à partir de produits accessibles. L''objectif : faire de la prévention un réflexe quotidien plutôt qu''une contrainte.',
 2, '2026-04-02 11:30:00'
),
(
 'Inauguration d''un nouvel Espace Numérique Ouvert à l''UVS',
 'L''Université Virtuelle du Sénégal (UVS) a inauguré un nouvel Espace Numérique Ouvert (ENO), destiné à rapprocher l''enseignement supérieur des étudiants de l''intérieur du pays. Équipé de salles informatiques, d''une connexion haut débit et d''espaces de travail collaboratif, ce centre offre un accès concret au savoir numérique.

Ces espaces permettent aux étudiants de suivre leurs cours en ligne dans de bonnes conditions, de passer leurs examens et de bénéficier d''un accompagnement pédagogique de proximité.

Le développement des ENO illustre une stratégie d''inclusion numérique visant à démocratiser l''accès à l''université, quelle que soit la localisation géographique des apprenants.',
 3, '2026-02-18 10:00:00'
),
(
 'Le numérique s''invite dans les salles de classe',
 'De plus en plus d''établissements intègrent les outils numériques dans leurs méthodes pédagogiques. Tableaux interactifs, ressources en ligne et plateformes d''apprentissage transforment progressivement la relation entre enseignants et élèves.

Les experts insistent toutefois sur l''importance de la formation des enseignants et de la réduction de la fracture numérique, afin que ces innovations profitent réellement à tous les élèves.',
 3, '2026-05-05 08:30:00'
),
(
 'Élection présidentielle : un scrutin salué pour son calme',
 'Le scrutin présidentiel s''est déroulé dans le calme et la transparence, salués par les observateurs nationaux et internationaux. La forte participation témoigne de la vitalité démocratique et de l''attachement des citoyens au processus électoral.

Les bureaux de vote ont ouvert à l''heure et le dépouillement s''est effectué sous le regard des représentants des différents candidats. Les résultats provisoires ont été communiqués progressivement, dans le respect des procédures.

Cette élection confirme la maturité des institutions et la volonté partagée de consolider l''État de droit.',
 4, '2026-03-24 20:00:00'
),
(
 'Coopération régionale : un sommet pour l''intégration africaine',
 'Les chefs d''État de la sous-région se sont réunis pour un sommet consacré à l''intégration économique et à la libre circulation. Au menu des discussions : commerce, sécurité, énergie et infrastructures partagées.

Les participants ont réaffirmé leur engagement en faveur d''une coopération renforcée, condition d''un développement durable et d''une stabilité régionale.',
 4, '2026-06-15 14:00:00'
),
(
 'Pétrole et gaz : le Sénégal entre dans l''ère de la production',
 'Avec le démarrage de l''exploitation de ses champs pétroliers et gaziers offshore, le Sénégal amorce un tournant économique majeur. Les premières cargaisons marquent l''entrée du pays dans le club des nations productrices d''hydrocarbures.

Les autorités promettent une gestion transparente des revenus, avec un accent mis sur les infrastructures, l''éducation et la santé. Les économistes appellent à la prudence pour éviter la dépendance à une seule ressource et à investir dans la diversification.

L''enjeu est désormais de transformer cette manne en développement durable et en création d''emplois pour la jeunesse.',
 5, '2026-01-28 12:00:00'
),
(
 'Entrepreneuriat : la French Tech locale attire les investisseurs',
 'L''écosystème des start-up connaît une croissance remarquable, porté par une jeunesse connectée et créative. Fintech, agritech et e-commerce figurent parmi les secteurs les plus dynamiques, attirant de plus en plus d''investisseurs.

Des incubateurs et des espaces de coworking fleurissent dans les grandes villes, offrant mentorat et financement aux porteurs de projets. Le défi reste l''accès au capital et l''accompagnement dans la durée pour transformer les idées en entreprises pérennes.',
 5, '2026-04-19 16:45:00'
);
