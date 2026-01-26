export interface Project {
  id: string;
  title: string;
  description: string;
  longDescription: string;
  technologies: string[];
  category: "mobile" | "desktop" | "research";
  impact: string;
  image?: string;
  github?: string;
  demo?: string;
  featured: boolean;
}

export const projects: Project[] = [
  {
    id: "alerte-medicale",
    title: "Application d'Alerte Médicale Communautaire",
    description: "Système d'alerte géolocalisée pour urgences médicales à Lubumbashi",
    longDescription: "Application mobile permettant aux citoyens de signaler des urgences médicales en temps réel avec géolocalisation précise. Le système alerte automatiquement les services d'urgence et la communauté proche pour une intervention rapide. Impact direct sur la santé publique à Lubumbashi.",
    technologies: ["Android", "Kotlin", "Firebase", "Google Maps API", "Géolocalisation"],
    category: "mobile",
    impact: "Amélioration de la réponse aux urgences médicales dans la communauté de Lubumbashi",
    featured: true
  },
  {
    id: "paiement-academique",
    title: "Plateforme de Paiement Académique Multiservice",
    description: "Solution de paiement mobile intégrée au Mobile Money pour frais académiques",
    longDescription: "Application mobile complète permettant aux étudiants de payer leurs frais académiques via Mobile Money (Airtel Money, M-Pesa, Orange Money). Interface sécurisée avec historique des transactions, notifications en temps réel et gestion multi-services (frais de scolarité, restauration, bibliothèque).",
    technologies: ["Android", "Java", "Mobile Money API", "SQLite", "Sécurité des paiements"],
    category: "mobile",
    impact: "Simplification des paiements académiques pour des milliers d'étudiants en RDC",
    featured: true
  },
  {
    id: "chiffrement-fichiers",
    title: "Logiciel de Chiffrement de Fichiers",
    description: "Application desktop C++ avec interface graphique pour sécuriser les données",
    longDescription: "Logiciel développé en C++ avec interface graphique permettant le chiffrement et déchiffrement sécurisé de fichiers. Implémentation d'algorithmes de cryptographie moderne avec gestion de clés et interface utilisateur intuitive.",
    technologies: ["C++", "Qt/GTK", "Cryptographie", "Interface graphique"],
    category: "desktop",
    impact: "Protection des données sensibles pour utilisateurs individuels et organisations",
    featured: false
  },
  {
    id: "detection-visages",
    title: "Application de Détection de Visages",
    description: "Détection en temps réel via caméra avec Machine Learning",
    longDescription: "Application Android utilisant des modèles de Machine Learning pour détecter et reconnaître les visages en temps réel via la caméra du téléphone. Optimisée pour fonctionner sur des appareils avec ressources limitées.",
    technologies: ["Android", "Kotlin", "ML Kit", "TensorFlow Lite", "Camera API"],
    category: "mobile",
    impact: "Démonstration de l'intégration d'IA dans des applications mobiles accessibles",
    featured: false
  },
  {
    id: "android-owner",
    title: "Android Owner - Sécurité Mobile",
    description: "Système de blocage et localisation de téléphones volés",
    longDescription: "Solution de sécurité mobile permettant aux propriétaires de bloquer à distance et localiser leurs téléphones en cas de vol. Vision de créer un système de sécurité adapté au contexte local de la RDC.",
    technologies: ["Android", "Kotlin", "Géolocalisation", "Firebase Cloud Messaging", "Sécurité"],
    category: "mobile",
    impact: "Réduction du vol de téléphones et récupération d'appareils perdus",
    featured: true
  }
];
